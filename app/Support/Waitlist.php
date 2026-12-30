<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Antrean proyek dan notifikasi "unit sudah tersedia". */
class Waitlist
{
    public static function ready(): bool
    {
        return Schema::hasTable('waitlists') && Schema::hasTable('borrowing_extensions');
    }

    public static function canSubscribe(): bool
    {
        return Schema::hasTable('waitlists');
    }

    public static function holding(string $userId, int $project): bool
    {
        return DB::table('borrowings as b')->join('hardware_units as h', 'h.id', '=', 'b.unit_id')
            ->where('h.project_id', $project)->where('b.user_id', $userId)
            ->whereIn('b.status', ['approved', 'active', 'overdue'])->exists();
    }

    public static function profileId(): ?string
    {
        return auth()->id();
    }

    public static function hasAvailableUnit(int $project): bool
    {
        return DB::table('hardware_units')->where('project_id', $project)->where('status', 'available')->exists();
    }

    public static function notify(string $userId, string $message): void
    {
        DB::table('notifications')->insert([
            'user_id' => $userId, 'type' => 'system', 'message' => $message,
            'is_read' => false, 'created_at' => now(),
        ]);
    }

    /**
     * Panggil SETELAH status unit tersimpan. Tidak mengirim apa pun bila unit
     * masuk perawatan. Kegagalan di sini tidak boleh menggagalkan pengembalian.
     */
    public static function announce(?int $unitId): void
    {
        try {
            if (! $unitId || ! self::canSubscribe()) return;
            $unit = DB::table('hardware_units')->where('id', $unitId)->first();
            if (! $unit || $unit->status !== 'available') return;
            $title = DB::table('projects')->where('id', $unit->project_id)->value('title');

            DB::transaction(function () use ($unit, $title) {
                $rows = DB::table('waitlists')->where('project_id', $unit->project_id)
                    ->where('status', 'waiting')->lockForUpdate()->get();
                foreach ($rows as $row) {
                    $queued = $row->mode === 'queue';
                    self::notify($row->user_id, "Proyek \"{$title}\" sudah dikembalikan dan tersedia lagi."
                        . ($queued ? ' Kamu masih di antrean, menunggu dipilih admin.' : ' Ajukan peminjaman sebelum diambil orang lain.'));
                    // "Beri tahu saya" cukup sekali; antrean tetap menunggu.
                    if (! $queued) {
                        DB::table('waitlists')->where('id', $row->id)->update(['status' => 'notified', 'updated_at' => now()]);
                    }
                }
            });
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
