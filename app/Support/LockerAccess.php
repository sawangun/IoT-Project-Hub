<?php
namespace App\Support;

use Illuminate\Support\Facades\DB;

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

    /** Dipakai oleh scan QR maupun tombol remote. */
    public static function open(int $borrowing): bool
    {
        return DB::transaction(function () use ($borrowing) {
            $loan = DB::table('borrowings')->where('id', $borrowing)->lockForUpdate()->first();
            if (! $loan || $loan->status !== 'approved' || ! $loan->locker_id) return false;
            $used = DB::table('qr_tokens')->where('borrowing_id', $borrowing)->where('status', 'active')
                ->where('expires_at', '>', now())->update(['status' => 'used']);
            if (! $used) return false;
            DB::table('borrowings')->where('id', $borrowing)->update(['status' => 'active', 'picked_up_at' => now(), 'updated_at' => now()]);
            DB::table('lockers')->where('id', $loan->locker_id)->update(['door_status' => 'open', 'updated_at' => now()]);
            return true;
        });
    }
}
