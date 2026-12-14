<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;


class SellerPesananController extends Controller
{
    /**
     * Menampilkan pesanan yang memiliki produk milik Seller.
     */
    public function index()
    {
        $sellerId = Auth::id();

        $pesanans = Pesanan::query()
            ->whereHas('detailPesanan.produk', function ($query) use ($sellerId) {
                $query->where('ID_USER', $sellerId);
            })
            ->with([
                'userRewear',
                'detailPesanan' => function ($query) use ($sellerId) {
                    $query->whereHas('produk', function ($produkQuery) use ($sellerId) {
                        $produkQuery->where('ID_USER', $sellerId);
                    })->with('produk');
                },
            ])
            ->orderByDesc('ID_PESANAN')
            ->get();

        $totalPesanan = $pesanans->count();

        $totalProses = $pesanans
            ->where('STATUS', 'Diproses')
            ->count();

        $totalSelesai = $pesanans
            ->where('STATUS', 'Selesai')
            ->count();

        return view('orders.index', compact(
            'pesanans',
            'totalPesanan',
            'totalProses',
            'totalSelesai'
        ));
    }
}
