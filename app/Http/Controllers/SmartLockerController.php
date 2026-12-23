<?php
namespace App\Http\Controllers;

use App\Support\LockerAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SmartLockerController extends Controller
{
    public function code(int $borrowing)
    {
        $profile = DB::table('profiles')->where('email', auth()->user()->email)->value('id');
        $secret = DB::table('borrowings as b')->join('qr_tokens as q', 'q.borrowing_id', '=', 'b.id')
            ->where('b.id', $borrowing)->where('b.user_id', $profile)->where('b.status', 'approved')
            ->where('q.status', 'active')->where('q.expires_at', '>', now())->value('q.token');
        abort_unless($secret, 404);
        return response()->json(['code' => LockerAccess::code($borrowing, $secret)])->header('Cache-Control', 'no-store');
    }

    public function remote(int $borrowing)
    {
        $lockerId = DB::table('borrowings')->where('id', $borrowing)->value('locker_id');

        return LockerAccess::open($borrowing)
            ? back()->with('success', 'Loker dibuka via remote.' . LockerAccess::offlineNote($lockerId))
            : back()->withErrors('Tidak bisa dibuka: tiket sudah dipakai, kedaluwarsa, atau loker belum ditentukan.');
    }

    public function door(Request $request, int $locker)
    {
        $door = $request->validate(['door' => ['required', 'in:open,closed']])['door'];
        abort_unless(config('locker.admin_free_control') || DB::table('borrowings')->where('locker_id', $locker)->whereIn('status', ['active', 'overdue'])->exists(), 403, 'Scan QR atau buka via remote dulu.');
        $admin = DB::table('profiles')->where('email', auth()->user()->email)->value('id');
        LockerAccess::setDoor($locker, $door, $admin, 'admin');
        return back()->with('success', ($door === 'open' ? 'Pintu dibuka.' : 'Pintu ditutup.') . LockerAccess::offlineNote($locker));
    }

    // ---- API perangkat (ESP32). Lihat PANDUAN_ESP32_LOKER.md ----------------------------------

    private function authorizeDevice(Request $request): void
    {
        $key = (string) config('locker.device_key');
        abort_unless($key !== '' && hash_equals($key, (string) $request->header('X-Device-Key')), 401);
    }

    /**
     * Di-polling alat tiap beberapa detik: "pintu seharusnya buka atau tutup?".
     * Sekaligus menjadi detak jantung (last_seen_at) dan jaring pengaman: pintu yang dibiarkan
     * `open` lebih lama dari auto_lock_seconds dikunci otomatis, walau alat tidak sempat melapor.
     */
    public function device(Request $request, string $code)
    {
        $this->authorizeDevice($request);
        $locker = DB::table('lockers')->where('code', $code)->first();
        abort_unless($locker, 404);

        $door = $locker->door_status;
        $autoLock = (int) config('locker.auto_lock_seconds');
        if ($door === 'open' && $autoLock > 0 && $locker->updated_at && Carbon::parse($locker->updated_at)->addSeconds($autoLock)->isPast()) {
            LockerAccess::setDoor($locker->id, 'closed', null, 'otomatis');
            $door = 'closed';
        }
        $this->heartbeat($locker);

        // Status peminjaman untuk LED & LCD di loker.
        $loans = DB::table('borrowings')->where('locker_id', $locker->id)
            ->whereIn('status', ['approved', 'active', 'overdue'])->pluck('status');
        $status = $loans->contains('active') || $loans->contains('overdue')
            ? 'dipinjam'
            : ($loans->contains('approved') ? 'menunggu' : 'tersedia');

        return response()->json([
            'door' => $door,
            'status' => $status,
            'unlock_seconds' => (int) config('locker.unlock_seconds'),
            'server_time' => now()->toIso8601String(),
        ])->header('Cache-Control', 'no-store');
    }

    /**
     * Alat melapor kondisi fisik pintu (reed switch): `closed` = tertutup & terkunci, `open` = terbuka.
     * Laporan `closed` menyamakan status server dengan kenyataan, sehingga pintu tidak "terbuka" selamanya.
     */
    public function deviceStatus(Request $request, string $code)
    {
        $this->authorizeDevice($request);
        $data = $request->validate(['door' => ['required', 'in:open,closed'], 'sensor' => ['nullable', 'in:online,error']]);
        $locker = DB::table('lockers')->where('code', $code)->first();
        abort_unless($locker, 404);

        $this->heartbeat($locker, $data['sensor'] ?? null);

        $door = $locker->door_status;
        if ($data['door'] === 'closed' && $door === 'open') {
            // Abaikan laporan "closed" yang tiba tepat setelah perintah buka (laporan lama yang masih di jalan).
            $settled = ! $locker->updated_at || Carbon::parse($locker->updated_at)->addSeconds(3)->isPast();
            if ($settled) {
                LockerAccess::setDoor($locker->id, 'closed', null, 'perangkat');
                $door = 'closed';
            }
        } elseif ($data['door'] === 'open' && $door === 'closed') {
            LockerAccess::log($locker->id, 'pintu loker terbuka tanpa perintah (perangkat)');
        }

        return response()->json(['door' => $door]);
    }

    private function heartbeat(object $locker, ?string $sensor = null): void
    {
        $update = [];
        if (LockerAccess::hasHeartbeat()) $update['last_seen_at'] = now();
        if ($sensor) $update['sensor_status'] = $sensor;
        elseif (($locker->sensor_status ?? null) === 'offline') $update['sensor_status'] = 'online';
        if ($update) DB::table('lockers')->where('id', $locker->id)->update($update);
    }
}
