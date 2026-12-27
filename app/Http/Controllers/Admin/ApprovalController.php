<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function projects(): View
    {
        $projects = DB::table('projects as p')
            ->leftJoin('profiles as u','u.id','=','p.creator_id')
            ->select('p.*','u.name as creator_name','u.email as creator_email')
            ->whereIn('p.status',['pending','rejected'])
            ->orderByDesc('p.created_at')->get();
        return view('admin.approvals.projects', compact('projects'));
    }

    public function approveProject(int $project): RedirectResponse
    {
        $updated = DB::table('projects')->where('id',$project)->where('status','pending')->update([
            'status'=>'published','reviewed_by'=>auth()->id(),'updated_at'=>now(),
        ]);
        abort_if(!$updated,404,'Proyek tidak ditemukan atau sudah diproses.');
        return back()->with('success','Proyek berhasil disetujui dan dipublikasikan.');
    }

    public function rejectProject(int $project): RedirectResponse
    {
        $updated = DB::table('projects')->where('id',$project)->where('status','pending')->update([
            'status'=>'rejected','reviewed_by'=>auth()->id(),'updated_at'=>now(),
        ]);
        abort_if(!$updated,404,'Proyek tidak ditemukan atau sudah diproses.');
        return back()->with('success','Proyek berhasil ditolak.');
    }

    public function borrowings(): View
    {
        $requests = collect();
        if (Schema::hasTable('borrowings')) {
            $requests = DB::table('borrowings as b')
                ->join('profiles as u', 'u.id', '=', 'b.user_id')
                ->join('hardware_units as hu', 'hu.id', '=', 'b.unit_id')
                ->join('projects as p', 'p.id', '=', 'hu.project_id')
                ->leftJoin('hub_private.loan_files as f','f.borrowing_id','=','b.id')
                ->select('b.*', 'u.name as borrower_name', 'u.nim', 'u.email', 'hu.serial_code', 'p.title as project_title', 'f.borrowing_id as submitted', DB::raw('case when f.letter is null then 0 else 1 end as has_letter'))
                ->orderByRaw("case when b.status = 'pending' then 0 else 1 end")
                ->orderByDesc('b.created_at')->get();
        }
        return view('admin.approvals.borrowings', compact('requests'));
    }

    public function approveBorrowing(int $borrowing): RedirectResponse
    {
        abort_unless(Schema::hasTable('borrowings') && Schema::hasTable('qr_tokens'), 503, 'Tabel peminjaman dan QR belum tersedia.');
        $adminId = DB::table('profiles')->where('email', auth()->user()->email)->value('id');
        DB::transaction(function () use ($borrowing, $adminId) {
            $loan = DB::table('borrowings')->where('id', $borrowing)->lockForUpdate()->first();
            abort_unless($loan && $loan->status === 'pending', 404, 'Pengajuan tidak ditemukan atau sudah diproses.');
            $owner = \App\Models\User::findOrFail($loan->user_id);
            abort_if($owner->role === 'umum',403);
            abort_unless(DB::table('hub_private.loan_files')->where('borrowing_id',$borrowing)->delete(),422,'Dokumen belum lengkap.');
            $unit = DB::table('hardware_units')->where('id', $loan->unit_id)->lockForUpdate()->first();
            abort_unless($unit && $unit->status === 'available', 422, 'Unit sudah tidak tersedia. Pengajuan ini tidak dapat disetujui.');
            $locker = Schema::hasTable('lockers') ? DB::table('lockers')->where('status', 'available')->when($loan->locker_id, fn($q,$id) => $q->where('id',$id))->orderBy('code')->lockForUpdate()->first() : null;
            abort_unless($locker, 422, 'Belum ada loker kosong.');
            $token = Str::random(64);
            $expires = now()->addHours(24);
            DB::table('borrowings')->where('id', $borrowing)->update([
                'status' => 'approved', 'approved_by' => $adminId,
                'locker_id' => $locker?->id, 'updated_at' => now(),
            ]);
            if (Schema::hasTable('hardware_units')) DB::table('hardware_units')->where('id', $loan->unit_id)->update(['status' => 'borrowed']);
            DB::table('qr_tokens')->insert([
                'borrowing_id' => $borrowing, 'token' => $token,
                'expires_at' => $expires, 'status' => 'active', 'created_at' => now(),
            ]);
            if ($locker && Schema::hasTable('lockers')) DB::table('lockers')->where('id', $locker->id)->update(['status' => 'occupied']);
            \App\Support\LoanNotice::ensure($loan->user_id, $borrowing, 'approved');
        });
        return back()->with('success', 'Pengajuan disetujui. Tiket QR telah diterbitkan dan dapat dilihat oleh peminjam.');
    }

    public function rejectBorrowing(int $borrowing): RedirectResponse
    {
        DB::transaction(function () use ($borrowing) {
            $loan = DB::table('borrowings')->where('id',$borrowing)->where('status','pending')->lockForUpdate()->first();
            abort_unless($loan,404);
            DB::table('borrowings')->where('id',$borrowing)->update(['status'=>'rejected','updated_at'=>now()]);
            DB::table('hub_private.loan_files')->where('borrowing_id',$borrowing)->delete();
            \App\Support\LoanNotice::ensure($loan->user_id,$borrowing,'rejected');
        });
        return back()->with('success','Pengajuan ditolak.');
    }

    public function document(int $borrowing, string $kind)
    {
        abort_unless(in_array($kind,['identity_file','letter'],true),404);
        $file = DB::table('hub_private.loan_files')->where('borrowing_id',$borrowing)->value($kind);
        abort_unless($file,404);
        $bytes = decrypt($file);
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        abort_unless(in_array($mime,['image/jpeg','image/png','application/pdf'],true),415);
        return response($bytes,200,['Content-Type'=>$mime,'Cache-Control'=>'private, no-store',
            'X-Content-Type-Options'=>'nosniff','Content-Security-Policy'=>"default-src 'none'; sandbox"]);
    }

    public function qrDetail(): View
    {
        return view('admin.qr.show');
    }

    public function scanPickup(\Illuminate\Http\Request $request): RedirectResponse
    {
        $token = $request->validate(['token' => ['required', 'string', 'max:255']])['token'];
        $id = \App\Support\LockerAccess::borrowingFromCode($token);
        if (! $id || ! \App\Support\LockerAccess::open($id)) {
            // Kiriman kedua dari tiket yang baru saja berhasil bukan kegagalan.
            $id = \App\Support\LockerAccess::justPickedUp($token);
        }
        $receipt = $id
            ? DB::table('borrowings as b')->join('profiles as p', 'p.id', '=', 'b.user_id')
                ->join('hardware_units as h', 'h.id', '=', 'b.unit_id')
                ->leftJoin('lockers as l', 'l.id', '=', 'b.locker_id')
                ->where('b.id', $id)->select('b.id', 'b.locker_id', 'l.code as locker_code', 'p.name', 'h.serial_code')->first()
            : null;
        if (! $receipt) {
            return redirect()->route('admin.qr.show')->with('error', 'Tiket tidak berlaku. Periksa apakah QR sudah dipakai, kedaluwarsa, atau peminjaman belum disetujui.');
        }

        return redirect()->route('admin.qr.show')->with([
            'success' => "Pengambilan #{$receipt->id} tercatat untuk {$receipt->name}, unit {$receipt->serial_code}.",
            'pickup' => (array) $receipt,
        ]);
    }
}
