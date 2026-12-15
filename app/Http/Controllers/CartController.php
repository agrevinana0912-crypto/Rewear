<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Menampilkan keranjang milik User
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->ID_USER,
        ]);

        $cart->load('items.product');

        return view('user.keranjang', compact('cart'));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stok < 1) {
            return back()->with('error', 'Produk sedang habis.');
        }

        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->ID_USER,
        ]);

        return DB::transaction(function () use ($cart, $product, $validated) {
            $item = $cart->items()
                ->where('product_id', $product->id)
                ->first();

            $newQuantity = ($item ? $item->quantity : 0)
                + $validated['quantity'];

            if ($newQuantity > $product->stok) {
                return back()->with(
                    'error',
                    'Jumlah produk melebihi stok yang tersedia.'
                );
            }

            if ($item) {
                $item->update([
                    'quantity' => $newQuantity,
                ]);
            } else {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $validated['quantity'],
                ]);
            }

            return back()->with(
                'success',
                'Produk berhasil ditambahkan ke keranjang.'
            );
        });
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where(
            'user_id',
            $request->user()->ID_USER
        )->first();

        if (!$cart) {
            return back()->with('error', 'Keranjang tidak ditemukan.');
        }

        $item = $cart->items()
            ->with('product')
            ->where('id', $id)
            ->first();

        if (!$item) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        if ($validated['quantity'] > $item->product->stok) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok yang tersedia.'
            );
        }

        $item->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with(
            'success',
            'Jumlah produk berhasil diperbarui.'
        );
    }

    // Menghapus produk dari keranjang
    public function destroy(Request $request, $id)
    {
        $cart = Cart::where(
            'user_id',
            $request->user()->ID_USER
        )->first();

        if (!$cart) {
            return back()->with('error', 'Keranjang tidak ditemukan.');
        }

        $item = $cart->items()
            ->where('id', $id)
            ->first();

        if (!$item) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $item->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang.'
        );
    }
}
