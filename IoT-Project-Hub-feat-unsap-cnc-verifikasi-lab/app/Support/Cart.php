<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Keranjang belanja, disimpan di hub_private.cart_items (database/supabase/13_keranjang.sql). */
class Cart
{
    private const TABLE = 'hub_private.cart_items';

    public static function ready(): bool
    {
        try {
            return Schema::hasTable(self::TABLE);
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    /** Kit & komponen yang bisa dibeli saat ini, dengan kunci "kit-1" / "component-3". */
    public static function catalog(): Collection
    {
        return DB::table('kits as k')->join('projects as p', 'p.id', '=', 'k.project_id')
            ->where('p.status', 'published')->where('k.price', '>', 0)->where('k.stock', '>', 0)
            ->select('k.*', 'p.title as project_title', DB::raw("'kit' as type"))->get()
            ->concat(DB::table('components')->where('price', '>', 0)->where('stock', '>', 0)
                ->select('*', DB::raw("'component' as type"))->get())
            ->keyBy(fn ($i) => $i->type . '-' . $i->id);
    }

    /** Isi keranjang. Barang yang habis/ditarik tetap tampil dengan available = false. */
    public static function items(string $owner): Collection
    {
        if (! self::ready()) return collect();

        $catalog = self::catalog();

        return DB::table(self::TABLE)->where('owner_id', $owner)->orderByDesc('added_at')->get()
            ->map(function ($row) use ($catalog) {
                $key = $row->type . '-' . $row->item_id;
                $product = $catalog->get($key)
                    ?? DB::table($row->type === 'kit' ? 'kits' : 'components')->where('id', $row->item_id)->first();
                if (! $product) return null;

                return (object) [
                    'key' => $key,
                    'type' => $row->type,
                    'id' => (int) $row->item_id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'stock' => (int) $product->stock,
                    'image' => trim((string) ($product->image_url ?? '')),
                    'available' => $catalog->has($key),
                    'qty' => $catalog->has($key) ? min((int) $row->qty, (int) $product->stock) : (int) $row->qty,
                ];
            })->filter()->values();
    }

    /** Jumlah jenis barang, untuk badge navbar. */
    public static function count(?string $owner): int
    {
        if (! $owner || ! self::ready()) return 0;

        try {
            return DB::table(self::TABLE)->where('owner_id', $owner)->count();
        } catch (\Throwable $e) {
            report($e);

            return 0;
        }
    }

    /** Tambah ke jumlah yang sudah ada, dibatasi stok. */
    public static function add(string $owner, string $type, int $id, int $qty, int $stock): void
    {
        $where = ['owner_id' => $owner, 'type' => $type, 'item_id' => $id];

        DB::transaction(function () use ($where, $qty, $stock) {
            $isNew = DB::table(self::TABLE)->insertOrIgnore($where + ['qty' => 1, 'added_at' => now()]) === 1;
            $current = $isNew ? 0 : (int) DB::table(self::TABLE)->where($where)->lockForUpdate()->value('qty');
            DB::table(self::TABLE)->where($where)->update(['qty' => max(1, min($stock, $current + $qty))]);
        });
    }

    public static function setQty(string $owner, string $type, int $id, int $qty): void
    {
        DB::table(self::TABLE)->where(['owner_id' => $owner, 'type' => $type, 'item_id' => $id])->update(['qty' => $qty]);
    }

    public static function remove(string $owner, string $type, int $id): void
    {
        DB::table(self::TABLE)->where(['owner_id' => $owner, 'type' => $type, 'item_id' => $id])->delete();
    }
}
