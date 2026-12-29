<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Statistik nyata untuk kartu proyek, kit, dan komponen.
 * Semua method aman dipanggil walau tabel/kolom belum ada (hasilnya 0).
 */
class HubStats
{
    /** Status pesanan yang dianggap sudah benar-benar dibeli. */
    public const PAID_STATUSES = ['paid', 'processing', 'ready_pickup', 'completed'];

    /**
     * Tambahkan kolom saves_count (jumlah disimpan) dan views_count (jumlah dilihat)
     * ke query proyek. $alias = nama/alias tabel projects di query.
     */
    public static function withProjectStats(Builder $query, string $alias = 'projects'): Builder
    {
        if (Schema::hasTable('saved_projects')) {
            $query->selectSub(
                DB::table('saved_projects')->selectRaw('COUNT(*)')->whereColumn('saved_projects.project_id', $alias . '.id'),
                'saves_count'
            );
        } else {
            $query->selectRaw('0 as saves_count');
        }

        if (! Schema::hasColumn('projects', 'views_count')) {
            $query->selectRaw('0 as views_count');
        }

        return $query;
    }

    /** Jumlah proyek yang disimpan satu pengguna (untuk badge navbar & beranda). */
    public static function savedCountFor($userId): int
    {
        if (! $userId || ! Schema::hasTable('saved_projects') || ! Schema::hasTable('projects')) return 0;

        return (int) DB::table('saved_projects as sp')
            ->join('projects as p', 'p.id', '=', 'sp.project_id')
            ->where('sp.user_id', $userId)
            ->where('p.status', 'published')
            ->count();
    }

    /** Total simpan untuk satu proyek. */
    public static function projectSaveCount(int $projectId): int
    {
        return Schema::hasTable('saved_projects')
            ? (int) DB::table('saved_projects')->where('project_id', $projectId)->count()
            : 0;
    }

    /**
     * Berapa kali tiap kit / komponen dibeli = jumlah pesanan berbeda yang memuatnya.
     *
     * @return array<int,int> id => jumlah pembelian
     */
    public static function purchaseCounts(string $column): array
    {
        if (! in_array($column, ['kit_id', 'component_id'], true)
            || ! Schema::hasTable('order_items') || ! Schema::hasTable('orders')) {
            return [];
        }

        return DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->whereNotNull('oi.' . $column)
            ->whereIn('o.status', self::PAID_STATUSES)
            ->groupBy('oi.' . $column)
            ->selectRaw('oi.' . $column . ' as item_id, COUNT(DISTINCT oi.order_id) as total')
            ->pluck('total', 'item_id')
            ->map(fn ($n) => (int) $n)
            ->all();
    }
}
