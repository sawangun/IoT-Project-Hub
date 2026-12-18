<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Waitlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WaitlistApprovalController extends Controller
{
    private function ensureReady(): void
    {
        abort_unless(Waitlist::ready(), 503, 'Jalankan database/supabase/10_antrean_perpanjangan.sql terlebih dahulu.');
    }

    public function index(): View
    {
        $this->ensureReady();
        $queue = DB::table('waitlists as w')
            ->join('profiles as u', 'u.id', '=', 'w.user_id')
            ->join('projects as p', 'p.id', '=', 'w.project_id')
            ->where('w.status', 'waiting')->where('w.mode', 'queue')
            ->select('w.*', 'u.name', 'u.nim', 'p.title')
            ->orderBy('p.title')->orderBy('w.created_at')->orderBy('w.id')->get()->groupBy('project_id');
        $available = DB::table('hardware_units')->where('status', 'available')
            ->select('project_id', DB::raw('count(*) as total'))->groupBy('project_id')->pluck('total', 'project_id');
        $extensions = DB::table('borrowing_extensions as e')
            ->join('borrowings as b', 'b.id', '=', 'e.borrowing_id')
            ->join('profiles as u', 'u.id', '=', 'b.user_id')
            ->join('hardware_units as h', 'h.id', '=', 'b.unit_id')
            ->join('projects as p', 'p.id', '=', 'h.project_id')
            ->where('e.status', 'pending')->whereIn('b.status', ['active', 'overdue'])
            ->select('e.*', 'u.name', 'u.nim', 'p.title', 'h.serial_code', 'p.id as project_id')
            ->orderBy('e.created_at')->get();

        return view('admin.waitlist.index', compact('queue', 'available', 'extensions'));
    }

    /** Pilih satu orang dari antrean: peminjaman langsung disetujui + loker + QR. */
    public function select(int $entry): RedirectResponse
    {
        $this->ensureReady();
        DB::transaction(function () use ($entry) {
            $row = DB::table('waitlists')->where('id', $entry)->lockForUpdate()->first();
            abort_unless($row && $row->status === 'waiting' && $row->mode === 'queue', 404, 'Antrean sudah diproses.');
            $unit = DB::table('hardware_units')->where('project_id', $row->project_id)
                ->where('status', 'available')->orderBy('serial_code')->lockForUpdate()->first();
            abort_unless($unit, 422, 'Belum ada unit yang tersedia.');
            $values = [
                'user_id' => $row->user_id, 'unit_id' => $unit->id, 'status' => 'pending',
                'start_date' => now()->toDateString(),
                'due_date' => now()->addDays((int) $row->duration_days)->toDateString(),
                'purpose' => $row->purpose, 'activity_type' => $row->activity_type,
                'created_at' => now(), 'updated_at' => now(),
            ];
            $borrowingId = DB::table('borrowings')->insertGetId($values);
            // Pakai alur persetujuan yang sama; bila gagal (mis. loker penuh), semuanya batal.
            app(ApprovalController::class)->approveBorrowing($borrowingId);
            DB::table('waitlists')->where('id', $entry)->update(['status' => 'selected', 'borrowing_id' => $borrowingId, 'updated_at' => now()]);
        });

        return back()->with('success', 'Peminjam dipilih. Peminjaman disetujui dan tiket QR diterbitkan.');
    }

    public function approveExtension(int $extension): RedirectResponse
    {
        return $this->review($extension, true);
    }

    public function rejectExtension(int $extension): RedirectResponse
    {
        return $this->review($extension, false);
    }

    private function review(int $id, bool $approve): RedirectResponse
    {
        $this->ensureReady();
        DB::transaction(function () use ($id, $approve) {
            $ext = DB::table('borrowing_extensions')->where('id', $id)->lockForUpdate()->first();
            abort_unless($ext && $ext->status === 'pending', 404, 'Permintaan sudah diproses.');
            $loan = DB::table('borrowings')->where('id', $ext->borrowing_id)->lockForUpdate()->first();
            abort_unless($loan && in_array($loan->status, ['active', 'overdue'], true), 422, 'Peminjaman sudah tidak aktif.');
            DB::table('borrowing_extensions')->where('id', $id)->update([
                'status' => $approve ? 'approved' : 'rejected',
                'reviewed_by' => Waitlist::profileId(), 'reviewed_at' => now(),
            ]);
            $date = Carbon::parse($ext->new_due_date);
            if ($approve) {
                $update = ['due_date' => $date->toDateString(), 'updated_at' => now()];
                if ($loan->status === 'overdue' && $date->gte(today())) $update['status'] = 'active';
                DB::table('borrowings')->where('id', $loan->id)->update($update);
                // Overdue -> active karena perpanjangan bukan "perangkat diambil"; buang pesan trigger yang menyesatkan.
                if (isset($update['status'])) \App\Support\LoanNotice::suppress($loan->user_id, (int) $loan->id, 'active');
            }
            Waitlist::notify($loan->user_id, $approve
                ? "Perpanjangan peminjaman #{$loan->id} disetujui. Tenggat baru: {$date->format('d M Y')}."
                : "Perpanjangan peminjaman #{$loan->id} ditolak. Kembalikan sesuai tenggat semula.");
        });

        return back()->with('success', $approve ? 'Perpanjangan disetujui.' : 'Perpanjangan ditolak.');
    }
}
