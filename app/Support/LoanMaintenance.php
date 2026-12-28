<?php
namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Perawatan berkala siklus peminjaman. Dijalankan scheduler lewat `peminjaman:rapikan`.
 *
 * 1. Tiket QR yang tidak diambil sampai kedaluwarsa dibatalkan, loker & unit dibebaskan.
 * 2. Peminjaman aktif yang lewat tenggat ditandai terlambat.
 *
 * Keduanya idempoten, jadi aman dijalankan berulang dan bersamaan dengan aksi admin.
 */
class LoanMaintenance
{
    /** @return int jumlah peminjaman yang dibatalkan karena tiketnya kedaluwarsa */
    public static function expireTickets(): int
    {
        // Hanya peminjaman yang PERNAH punya tiket dan kini tidak punya tiket aktif yang masih berlaku.
        // Peminjaman "approved" tanpa tiket sama sekali (mis. diubah manual) sengaja tidak disentuh.
        $ids = DB::table('borrowings as b')
            ->where('b.status', 'approved')
            ->whereExists(fn ($q) => $q->selectRaw('1')->from('qr_tokens as q')->whereColumn('q.borrowing_id', 'b.id'))
            ->whereNotExists(fn ($q) => $q->selectRaw('1')->from('qr_tokens as q')->whereColumn('q.borrowing_id', 'b.id')
                ->where('q.status', 'active')->where('q.expires_at', '>', now()))
            ->pluck('b.id');

        $cancelled = 0;
        foreach ($ids as $id) {
            try {
                $unitId = DB::transaction(fn () => self::cancelExpired((int) $id));
            } catch (\Throwable $e) {
                report($e);
                continue;
            }
            if ($unitId) {
                $cancelled++;
                Waitlist::announce($unitId); // beri tahu antrean setelah unit tersedia lagi
            }
        }

        return $cancelled;
    }

    /** @return int|null id unit yang dibebaskan, atau null bila tidak ada yang dibatalkan */
    private static function cancelExpired(int $id): ?int
    {
        $loan = DB::table('borrowings')->where('id', $id)->lockForUpdate()->first();
        if (! $loan || $loan->status !== 'approved') return null;
        // Admin mungkin menerbitkan ulang tiket sejak pengecekan awal.
        if (DB::table('qr_tokens')->where('borrowing_id', $id)->where('status', 'active')->where('expires_at', '>', now())->exists()) return null;

        DB::table('qr_tokens')->where('borrowing_id', $id)->where('status', 'active')->update(['status' => 'expired']);
        DB::table('borrowings')->where('id', $id)->update(['status' => 'cancelled', 'updated_at' => now()]);

        // Trigger Supabase biasanya sudah membebaskan unit & loker; dua baris ini jaring pengaman (idempoten).
        DB::table('hardware_units')->where('id', $loan->unit_id)->where('status', 'borrowed')->update(['status' => 'available']);
        if ($loan->locker_id) {
            DB::table('lockers')->where('id', $loan->locker_id)->where('status', 'occupied')
                ->update(['status' => 'available', 'updated_at' => now()]);
        }

        // Trigger menulis pesan umum "dibatalkan"; ganti dengan satu pesan yang menjelaskan alasannya.
        LoanNotice::replace($loan->user_id, $id, 'cancelled',
            "Tiket QR peminjaman #{$id} kedaluwarsa karena perangkat tidak diambil dalam 24 jam, jadi peminjaman dibatalkan. Kamu bisa mengajukan lagi kapan saja.");

        return (int) $loan->unit_id;
    }

    /** @return int jumlah peminjaman yang ditandai terlambat */
    public static function markOverdue(): int
    {
        // due_date berupa tanggal kalender; hitung "hari ini" menurut WIB, bukan UTC.
        // Notifikasi "melewati batas pengembalian" dikirim oleh trigger Supabase.
        return DB::table('borrowings')->where('status', 'active')
            // Bukti pengembalian sudah dikirim: tinggal menunggu admin, bukan terlambat.
            ->when(Schema::hasColumn('borrowings', 'return_photo_path'), fn ($q) => $q->whereNull('return_photo_path'))
            ->where('due_date', '<', now('Asia/Jakarta')->toDateString())
            ->update(['status' => 'overdue', 'updated_at' => now()]);
    }
}
