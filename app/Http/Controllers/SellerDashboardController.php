<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellerDashboardController extends Controller
{
    public function index()
    {
        $sellerId = Auth::id();

        // Statistik produk milik Seller
        $totalProduk = DB::table('products')
            ->where('user_id', $sellerId)
            ->count();

        $totalStok = DB::table('products')
            ->where('user_id', $sellerId)
            ->sum('stok');

        // Pesanan yang mengandung produk milik Seller
        $pesananQuery = Pesanan::query()
            ->whereHas('detailPesanan.produk', function ($query) use ($sellerId) {
                $query->where('ID_USER', $sellerId);
            });

        $totalPesanan = (clone $pesananQuery)->count();

        $pesananDiproses = (clone $pesananQuery)
            ->where('STATUS', 'Diproses')
            ->count();

        $pesananSelesai = (clone $pesananQuery)
            ->where('STATUS', 'Selesai')
            ->count();

        // Lima produk terbaru milik Seller
        $produkTerbaru = DB::table('products')
            ->where('user_id', $sellerId)
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Lima pesanan terbaru milik Seller
        $pesananTerbaru = (clone $pesananQuery)
            ->with([
                'userRewear',
                'detailPesanan' => function ($query) use ($sellerId) {
                    $query->whereHas('produk', function ($produkQuery) use ($sellerId) {
                        $produkQuery->where('ID_USER', $sellerId);
                    })->with('produk');
                },
            ])
            ->orderByDesc('ID_PESANAN')
            ->limit(5)
            ->get();

        return view('seller.dashboard', compact(
            'totalProduk',
            'totalStok',
            'totalPesanan',
            'pesananDiproses',
            'pesananSelesai',
            'produkTerbaru',
            'pesananTerbaru'
        ));
    }
}