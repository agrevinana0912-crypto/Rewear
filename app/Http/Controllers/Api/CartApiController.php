<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartApiController extends Controller
{
    // GET: Menampilkan keranjang User yang sedang login
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->ID_USER,
        ]);

        $cart->load('items.product');

        return response()->json([
            'message' => 'Keranjang berhasil diambil.',
            'data' => $cart,
        ], 200);
    }

    // POST: Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->ID_USER,
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stok < 1) {
            return response()->json([
                'message' => 'Produk sedang habis.',
            ], 422);
        }

        return DB::transaction(function () use ($cart, $product, $validated) {

            $item = $cart->items()
                ->where('product_id', $product->id)
                ->first();

            $newQuantity = ($item ? $item->quantity : 0)
                + $validated['quantity'];

            if ($newQuantity > $product->stok) {
                return response()->json([
                    'message' => 'Jumlah produk melebihi stok yang tersedia.',
                ], 422);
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

            $cart->load('items.product');

            return response()->json([
                'message' => 'Produk berhasil ditambahkan ke keranjang.',
                'data' => $cart,
            ], 201);
        });
    }

    // PATCH: Mengubah jumlah produk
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
            return response()->json([
                'message' => 'Keranjang tidak ditemukan.',
            ], 404);
        }

        $item = $cart->items()
            ->with('product')
            ->where('id', $id)
            ->first();

        if (!$item) {
            return response()->json([
                'message' => 'Produk tidak ditemukan di keranjang.',
            ], 404);
        }

        if ($validated['quantity'] > $item->product->stok) {
            return response()->json([
                'message' => 'Jumlah produk melebihi stok yang tersedia.',
            ], 422);
        }

        $item->update([
            'quantity' => $validated['quantity'],
        ]);

        $item->load('product');

        return response()->json([
            'message' => 'Jumlah produk berhasil diperbarui.',
            'data' => $item,
        ], 200);
    }

    // DELETE: Menghapus produk dari keranjang
    public function destroy(Request $request, $id)
    {
        $cart = Cart::where(
            'user_id',
            $request->user()->ID_USER
        )->first();

        if (!$cart) {
            return response()->json([
                'message' => 'Keranjang tidak ditemukan.',
            ], 404);
        }

        $item = $cart->items()
            ->where('id', $id)
            ->first();

        if (!$item) {
            return response()->json([
                'message' => 'Produk tidak ditemukan di keranjang.',
            ], 404);
        }

        $item->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus dari keranjang.',
        ], 200);
    }
}
