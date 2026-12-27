<?php

namespace App\Http\Controllers;

use App\Support\Cart;
use App\Support\Waitlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function owner(): string
    {
        $owner = Waitlist::profileId();
        abort_unless($owner, 403, 'Profil akun belum terhubung.');
        abort_unless(Cart::ready(), 503, 'Keranjang belum aktif. Jalankan database/supabase/13_keranjang.sql di Supabase.');

        return $owner;
    }

    public function index()
    {
        return view('user.cart', ['items' => Cart::items($this->owner())]);
    }

    public function store(Request $request)
    {
        $owner = $this->owner();
        $data = $request->validate([
            'type' => 'required|in:kit,component',
            'id' => 'required|integer|min:1',
            'qty' => 'sometimes|integer|min:1|max:9999',
        ]);
        $product = Cart::catalog()->get($data['type'] . '-' . $data['id']);
        abort_unless($product, 422, 'Barang ini sedang tidak tersedia.');

        Cart::add($owner, $data['type'], (int) $data['id'], (int) ($data['qty'] ?? 1), (int) $product->stock);
        $message = $product->name . ' masuk ke keranjang.';

        return $request->expectsJson()
            ? response()->json(['count' => Cart::count($owner), 'message' => $message])
            : back()->with('success', $message);
    }

    public function update(Request $request, string $type, int $id)
    {
        $owner = $this->owner();
        $qty = (int) $request->validate(['qty' => 'required|integer|min:1|max:9999'])['qty'];
        $product = Cart::catalog()->get("$type-$id");
        if (! $product) return back()->withErrors('Barang ini sedang tidak tersedia.');

        Cart::setQty($owner, $type, $id, min($qty, (int) $product->stock));

        return back();
    }

    public function destroy(string $type, int $id)
    {
        Cart::remove($this->owner(), $type, $id);

        return back()->with('success', 'Barang dihapus dari keranjang.');
    }
}
