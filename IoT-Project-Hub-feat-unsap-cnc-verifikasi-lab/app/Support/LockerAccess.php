<?php
namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** QR dinamis (ganti tiap 30 detik, unik per peminjaman) dan pembukaan loker. */
class LockerAccess
{
    public static function code(int $borrowing, string $secret, ?int $slot = null): string
    {
        $slot ??= intdiv(time(), 30);
        return "LK1.$borrowing.$slot.".substr(hash_hmac('sha256', "OPEN|$borrowing|$slot", $secret), 0, 20);
    }

    public static function borrowingFromCode(string $code): ?int
    {
        if (! preg_match('/^LK1\.(\d+)\.(\d+)\.[a-f0-9]{20}$/', $code, $m)) return null;
        if (abs(intdiv(time(), 30) - (int) $m[2]) > 1) return null;
        $secret = DB::table('qr_tokens')->where('borrowing_id', $m[1])->where('status', 'active')->value('token');
        return $secret && hash_equals(self::code((int) $m[1], $secret, (int) $m[2]), $code) ? (int) $m[1] : null;
    }

    /**
     * Tiket yang SAMA terkirim dua kali (scan ulang / klik ganda) sesaat setelah berhasil.
     * Hanya untuk menampilkan hasil yang benar; tidak membuka pintu lagi.
     */
    public static function justPickedUp(string $code): ?int
    {
        if (! preg_match('/^LK1\.(\d+)\.(\d+)\.[a-f0-9]{20}$/', $code, $m)) return null;
        $secret = DB::table('qr_tokens')->where('borrowing_id', $m[1])->where('status', 'used')->orderByDesc('id')->value('token');
        if (! $secret || ! hash_equals(self::code((int) $m[1], $secret, (int) $m[2]), $code)) return null;
        $pickedUp = DB::table('borrowings')->where('id', $m[1])->where('status', 'active')->value('picked_up_at');

        return $pickedUp && Carbon::parse($pickedUp)->gt(now()->subMinutes(3)) ? (int) $m[1] : null;
    }

    /** Atur status pintu (yang dibaca ESP32) dan catat siapa yang melakukannya. */
    public static function setDoor(int $lockerId, string $door, ?string $actorProfileId = null, string $via = ''): void
    {
        DB::table('lockers')->where('id', $lockerId)->update(['door_status' => $door, 'updated_at' => now()]);
        self::log($lockerId, 'pintu loker ' . ($door === 'open' ? 'dibuka' : 'dikunci') . ($via !== '' ? " ($via)" : ''), $actorProfileId);
    }

    /** Catat aktivitas loker. Jangan dipanggil di dalam transaksi: kegagalan insert akan membatalkan transaksinya. */
    public static function log(int $lockerId, string $action, ?string $actorProfileId = null): void
    {
        try {
            DB::table('activity_logs')->insert(['user_id' => $actorProfileId, 'locker_id' => $lockerId, 'action' => $action, 'created_at' => now()]);
        } catch (\Throwable $e) {
            report($e); // log gagal tidak boleh menghalangi pintu
        }
    }

    /** Kunci pintu tanpa log (dipakai saat peminjaman selesai/dibatalkan). */
    public static function closeDoor(?int $lockerId): void
    {
        if ($lockerId) {
            DB::table('lockers')->where('id', $lockerId)->update(['door_status' => 'closed', 'updated_at' => now()]);
        }
    }

    /** Dipakai oleh scan QR maupun tombol remote. */
    public static function open(int $borrowing): bool
    {
        $lockerId = DB::transaction(function () use ($borrowing) {
            $loan = DB::table('borrowings')->where('id', $borrowing)->lockForUpdate()->first();
            if (! $loan || $loan->status !== 'approved' || ! $loan->locker_id) return null;
            $used = DB::table('qr_tokens')->where('borrowing_id', $borrowing)->where('status', 'active')
                ->where('expires_at', '>', now())->update(['status' => 'used']);
            if (! $used) return null;
            DB::table('borrowings')->where('id', $borrowing)->update(['status' => 'active', 'picked_up_at' => now(), 'updated_at' => now()]);
            DB::table('lockers')->where('id', $loan->locker_id)->update(['door_status' => 'open', 'updated_at' => now()]);
            return (int) $loan->locker_id;
        });
        if (! $lockerId) return false;

        self::log($lockerId, "pintu loker dibuka (pengambilan peminjaman #{$borrowing})");
        return true;
    }

    // ---- Perangkat (ESP32) --------------------------------------------------------------------

    /**
     * Kolom lockers.last_seen_at (11_esp32_loker.sql) belum tentu sudah dipasang; jangan sampai polling alat error.
     * Sengaja tidak di-cache di memori proses: setelah SQL dijalankan, fiturnya langsung aktif tanpa restart.
     */
    public static function hasHeartbeat(): bool
    {
        return Schema::hasColumn('lockers', 'last_seen_at');
    }

    public static function isOnline(object $locker): bool
    {
        $seen = $locker->last_seen_at ?? null;

        return $seen && Carbon::parse($seen)->gt(now()->subSeconds((int) config('locker.offline_after_seconds', 60)));
    }

    /** Tambahan pesan untuk admin bila perangkat loker belum terhubung. Kosong bila online atau fitur belum dipasang. */
    public static function offlineNote(?int $lockerId): string
    {
        if (! $lockerId || ! self::hasHeartbeat()) return '';
        $locker = DB::table('lockers')->where('id', $lockerId)->first();
        if (! $locker || self::isOnline($locker)) return '';
        $seen = $locker->last_seen_at ? ' (terakhir terlihat ' . Carbon::parse($locker->last_seen_at)->locale('id')->diffForHumans() . ')' : '';

        return " Perhatian: perangkat loker belum terhubung{$seen}, jadi pintu fisik baru bergerak setelah perangkat online.";
    }
}
