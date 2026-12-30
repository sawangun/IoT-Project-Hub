<?php

namespace App\Http\Controllers;

use App\Support\Waitlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WaitlistController extends Controller
{
    private function profile(bool $extension = false): string
    {
        abort_unless($extension ? Waitlist::ready() : Waitlist::canSubscribe(), 503, 'Jalankan database/supabase/10_antrean_perpanjangan.sql terlebih dahulu.');
        $id = Waitlist::profileId();
        abort_unless($id, 403, 'Profil akun kampus belum terhubung.');

        return $id;
    }

    public function join(Request $request, int $project): RedirectResponse
    {
        $me = $this->profile();
        abort_unless(DB::table('projects')->where('id', $project)->where('status', 'published')->exists(), 404);
        $data = $request->validate([
            'mode' => ['required', 'in:notify,queue'],
            'activity_type' => ['nullable', 'required_if:mode,queue', 'in:tugas_akhir,praktikum,riset,eksplorasi'],
            'purpose' => ['nullable', 'required_if:mode,queue', 'string', 'min:10', 'max:1000'],
            'duration_days' => ['nullable', 'required_if:mode,queue', 'integer', 'min:1', 'max:30'],
        ], [
            'activity_type.required_if' => 'Pilih jenis kegiatan untuk masuk antrean.',
            'purpose.required_if' => 'Tulis keperluanmu untuk masuk antrean.',
            'purpose.min' => 'Keperluan minimal 10 karakter.',
            'duration_days.required_if' => 'Isi lama pinjam (1–30 hari).',
        ]);
        $queued = $data['mode'] === 'queue';
        $result = redirect()->to(route('projects.show', $project).'#antrean');
        if ($queued && Waitlist::holding($me, $project)) {
            return $result->withErrors(['queue' => 'Selesaikan peminjaman proyek ini sebelum masuk antrean.'])->withInput();
        }
        $values = [
            'mode' => $data['mode'],
            'activity_type' => $queued ? $data['activity_type'] : null,
            'purpose' => $queued ? $data['purpose'] : null,
            'duration_days' => $queued ? $data['duration_days'] : null,
            'updated_at' => now(),
        ];
        $status = DB::transaction(function () use ($me, $project, $values, $queued) {
            // Serialize requests even when the first subscription has no row to lock yet.
            DB::table('profiles')->where('id', $me)->lockForUpdate()->first();
            $units = DB::table('hardware_units')->where('project_id', $project)
                ->orderBy('id')->lockForUpdate()->pluck('status');
            if ($units->isEmpty()) return 'missing';
            if ($units->contains('available')) return 'available';

            $existing = DB::table('waitlists')->where('user_id', $me)->where('project_id', $project)
                ->where('status', 'waiting')->lockForUpdate()->first();
            if (! $existing) {
                DB::table('waitlists')->insert($values + ['user_id' => $me, 'project_id' => $project, 'status' => 'waiting', 'created_at' => now()]);
                return $values['mode'];
            }
            if ($existing->mode === 'queue') return 'queue';
            // Naik dari "beri tahu" ke antrean: urutan dihitung sejak masuk antrean.
            if ($queued && $existing->mode === 'notify') $values['created_at'] = now();
            DB::table('waitlists')->where('id', $existing->id)->update($values);
            return $values['mode'];
        });
        if ($status === 'available') {
            return $result->with('waitlist_message', 'Unit sudah tersedia. Kamu bisa langsung mengajukan peminjaman.');
        }
        if ($status === 'missing') {
            return $result->withErrors(['queue' => 'Proyek belum memiliki unit untuk dipinjam.']);
        }

        return $result->with('waitlist_message', $status === 'queue'
            ? 'Kamu masuk antrean. Kami beri notifikasi saat proyek dikembalikan.'
            : 'Kamu akan diberi notifikasi saat proyek dikembalikan.');
    }

    public function cancel(int $project): RedirectResponse
    {
        DB::table('waitlists')->where('user_id', $this->profile())->where('project_id', $project)
            ->where('status', 'waiting')->update(['status' => 'cancelled', 'updated_at' => now()]);

        return redirect()->to(route('projects.show', $project).'#antrean')->with('waitlist_message', 'Dibatalkan.');
    }

    public function extend(Request $request, int $borrowing): RedirectResponse
    {
        $me = $this->profile(true);
        $loan = DB::table('borrowings')->where('id', $borrowing)->where('user_id', $me)->first();
        abort_unless($loan, 404);
        abort_unless($loan->status === 'active', 422, 'Hanya peminjaman aktif yang bisa diperpanjang.');
        $due = Carbon::parse($loan->due_date)->startOfDay();
        abort_if($due->lt(today()), 422, 'Sudah melewati tenggat, tidak bisa diperpanjang.');

        $data = $request->validate([
            'new_due_date' => ['required', 'date', 'after:' . $due->toDateString(), 'before_or_equal:' . $due->copy()->addDays(30)->toDateString()],
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'new_due_date.after' => 'Tanggal baru harus setelah tenggat sekarang.',
            'new_due_date.before_or_equal' => 'Perpanjangan maksimal 30 hari dari tenggat sekarang.',
            'reason.min' => 'Alasan minimal 10 karakter.',
        ]);
        DB::transaction(function () use ($borrowing, $loan, $data) {
            $current = DB::table('borrowings')->where('id', $borrowing)->lockForUpdate()->first();
            abort_unless($current && $current->status === 'active' && !$current->return_photo_path,422);
            if (DB::table('borrowing_extensions')->where('borrowing_id', $borrowing)->where('status', 'pending')->exists()) return;
            DB::table('borrowing_extensions')->insert([
                'borrowing_id' => $borrowing, 'old_due_date' => $loan->due_date,
                'new_due_date' => $data['new_due_date'], 'reason' => $data['reason'],
                'status' => 'pending', 'created_at' => now(),
            ]);
        });

        return back()->with('extension_message', 'Permintaan perpanjangan dikirim, menunggu persetujuan admin.');
    }

    public function notifications(): View
    {
        $me = Waitlist::profileId();
        $items = $me ? DB::table('notifications')->where('user_id', $me)->orderByDesc('created_at')->orderByDesc('id')->limit(50)->get() : collect();
        if ($me) DB::table('notifications')->where('user_id', $me)->where('is_read', false)->update(['is_read' => true]);

        return view('user.notifications', compact('items'));
    }

    public function deleteNotification(Request $request, int $notification): RedirectResponse|JsonResponse
    {
        $me = Waitlist::profileId();
        abort_unless($me, 403);
        // Selalu dibatasi ke pemiliknya.
        DB::table('notifications')->where('id', $notification)->where('user_id', $me)->delete();

        // Dipanggil lewat fetch() setelah jeda "Urungkan" di halaman notifikasi.
        if ($request->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return back()->with('success', 'Notifikasi dihapus.');
    }

    public function clearNotifications(): RedirectResponse
    {
        $me = Waitlist::profileId();
        abort_unless($me, 403);
        DB::table('notifications')->where('user_id', $me)->delete();

        return back()->with('success', 'Semua notifikasi dihapus.');
    }
}
