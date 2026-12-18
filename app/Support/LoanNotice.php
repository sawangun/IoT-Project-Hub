<?php
namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Notifikasi perubahan status peminjaman tanpa dobel.
 *
 * Trigger Supabase `on_borrowing_status_change` sudah menulis satu notifikasi setiap status berubah.
 * Kode aplikasi tidak boleh menulis yang sama lagi, tetapi tetap harus menulisnya bila trigger belum
 * terpasang (mis. database lokal/tes). Pesan trigger dikenali lewat teksnya yang persis.
 */
class LoanNotice
{
    /** Teks yang ditulis trigger untuk setiap status (harus identik dengan 01_schema.sql). */
    public static function triggerMessage(string $status, int $id): ?string
    {
        return [
            'pending'   => "Pengajuan peminjaman #$id diterima dan menunggu persetujuan admin.",
            'approved'  => "Pengajuan peminjaman #$id disetujui. Gunakan QR untuk mengambil perangkat.",
            'active'    => "Perangkat peminjaman #$id sudah diambil. Jangan lupa kembalikan tepat waktu.",
            'overdue'   => "Peminjaman #$id melewati batas pengembalian. Segera kembalikan perangkat.",
            'returned'  => "Peminjaman #$id selesai. Terima kasih sudah mengembalikan perangkat.",
            'rejected'  => "Pengajuan peminjaman #$id ditolak admin.",
            'cancelled' => "Pengajuan peminjaman #$id dibatalkan.",
        ][$status] ?? null;
    }

    private static function triggerRows(string $userId, int $id, string $status)
    {
        $message = self::triggerMessage($status, $id);

        return DB::table('notifications')->where('user_id', $userId)->where('type', 'borrowing_status')
            ->where('message', $message)->where('created_at', '>=', now()->subMinutes(2));
    }

    /** Panggil SETELAH status disimpan: pastikan tepat satu notifikasi untuk perubahan ini. */
    public static function ensure(string $userId, int $id, string $status): void
    {
        if (! Schema::hasTable('notifications') || ! ($message = self::triggerMessage($status, $id))) return;
        if (self::triggerRows($userId, $id, $status)->exists()) return;
        DB::table('notifications')->insert([
            'user_id' => $userId, 'type' => 'borrowing_status', 'message' => $message,
            'is_read' => false, 'created_at' => now(),
        ]);
    }

    /** Ganti pesan umum trigger dengan pesan yang lebih jelas (hasilnya tetap satu notifikasi). */
    public static function replace(string $userId, int $id, string $status, string $message): void
    {
        if (! Schema::hasTable('notifications')) return;
        self::triggerRows($userId, $id, $status)->delete();
        DB::table('notifications')->insert([
            'user_id' => $userId, 'type' => 'borrowing_status', 'message' => $message,
            'is_read' => false, 'created_at' => now(),
        ]);
    }

    /** Buang pesan trigger yang menyesatkan pada kasus tertentu (mis. perpanjangan membuat status kembali "active"). */
    public static function suppress(string $userId, int $id, string $status): void
    {
        if (! Schema::hasTable('notifications') || ! self::triggerMessage($status, $id)) return;
        self::triggerRows($userId, $id, $status)->delete();
    }
}
