<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\UserRewear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PesananApiController extends Controller
{
    // Menentukan pesanan yang boleh dilihat pengguna
    private function visibleOrders(UserRewear $user): Builder
    {
        $query = Pesanan::query();

        // Admin dapat melihat semua pesanan
        if ($user->ROLE === 'admin') {
            return $query;
        }

        // Seller hanya dapat melihat pesanan yang berisi produknya
        if ($user->ROLE === 'seller') {
            return $query->whereHas(
                'detailPesanan.produk',
                function ($productQuery) use ($user) {
                    $productQuery->where('ID_USER', $user->ID_USER);
                }
            );
        }

        // User hanya dapat melihat pesanan miliknya
        return $query->where('ID_USER', $user->ID_USER);
    }

    // Mengatur detail produk yang ditampilkan
    private function orderRelations(UserRewear $user): array
    {
        return [
            'userRewear',

            'detailPesanan' => function ($query) use ($user) {
                if ($user->ROLE === 'seller') {
                    $query->whereHas(
                        'produk',
                        function ($productQuery) use ($user) {
                            $productQuery->where(
                                'ID_USER',
                                $user->ID_USER
                            );
                        }
                    );
                }
            },

            'detailPesanan.produk',
        ];
    }

    // Memeriksa hak akses Seller dan Admin
    private function managerOnly(Request $request)
    {
        if (!in_array(
            $request->user()->ROLE,
            ['admin', 'seller'],
            true
        )) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya Seller dan Admin yang dapat mengelola pesanan.',
            ], 403);
        }

        return null;
    }

    // GET: Menampilkan daftar pesanan pengguna
    public function index(Request $request)
    {
        $user = $request->user();

        $pesanans = $this->visibleOrders($user)
            ->with($this->orderRelations($user))
            ->when(
                $request->filled('STATUS'),
                function ($query) use ($request) {
                    $query->where('STATUS', $request->STATUS);
                }
            )
            ->orderByDesc('ID_PESANAN')
            ->paginate(10);

        return response()->json([
            'message' => 'Daftar pesanan berhasil diambil.',
            'data' => $pesanans->items(),
            'meta' => [
                'current_page' => $pesanans->currentPage(),
                'last_page' => $pesanans->lastPage(),
                'per_page' => $pesanans->perPage(),
                'total' => $pesanans->total(),
            ],
        ], 200);
    }

    // POST: Membuat pesanan baru
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->ROLE !== 'user') {
            return response()->json([
                'message' => 'Hanya pengguna dengan role User yang dapat membuat pesanan.',
            ], 403);
        }

        $validated = $request->validate([
            'ID_PRODUK' => [
                'required',
                'integer',
                'exists:produk,ID_PRODUK',
            ],
            'JUMLAH' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $pesananId = DB::transaction(function () use ($validated, $user) {

            $produk = Produk::where(
                'ID_PRODUK',
                $validated['ID_PRODUK']
            )
            ->lockForUpdate()
            ->firstOrFail();

            $jumlah = $validated['JUMLAH'];

            if ($produk->STOK === null || $produk->STOK < $jumlah) {
                throw ValidationException::withMessages([
                    'JUMLAH' => [
                        'Stok produk tidak mencukupi.',
                    ],
                ]);
            }

            $totalHarga = $produk->HARGA * $jumlah;

            $pesanan = Pesanan::create([
                'ID_USER' => $user->ID_USER,
                'TANGGAL' => now()->toDateString(),
                'TOTAL_HARGA' => $totalHarga,
                'STATUS' => 'Diproses',
            ]);

            DetailPesanan::create([
                'ID_PESANAN' => $pesanan->ID_PESANAN,
                'ID_PRODUK' => $produk->ID_PRODUK,
                'JUMLAH' => $jumlah,
            ]);

            $produk->decrement('STOK', $jumlah);

            return $pesanan->ID_PESANAN;
        });

        $pesanan = Pesanan::with([
            'userRewear',
            'detailPesanan.produk',
        ])->findOrFail($pesananId);

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'data' => $pesanan,
        ], 201);
    }

    // GET: Menampilkan detail pesanan
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $pesanan = $this->visibleOrders($user)
            ->with($this->orderRelations($user))
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail pesanan berhasil diambil.',
            'data' => $pesanan,
        ], 200);
    }

    // GET: Daftar pesanan untuk dikelola Seller dan Admin
    public function manageIndex(Request $request)
    {
        if ($response = $this->managerOnly($request)) {
            return $response;
        }

        $user = $request->user();

        $pesanans = $this->visibleOrders($user)
            ->with($this->orderRelations($user))
            ->when(
                $request->filled('STATUS'),
                function ($query) use ($request) {
                    $query->where('STATUS', $request->STATUS);
                }
            )
            ->orderByDesc('ID_PESANAN')
            ->paginate(10);

        return response()->json([
            'message' => 'Daftar pesanan untuk dikelola berhasil diambil.',
            'data' => $pesanans->items(),
            'meta' => [
                'current_page' => $pesanans->currentPage(),
                'last_page' => $pesanans->lastPage(),
                'per_page' => $pesanans->perPage(),
                'total' => $pesanans->total(),
            ],
        ], 200);
    }

    // PATCH: Memperbarui status pesanan
    public function updateStatus(Request $request, $id)
    {
        if ($response = $this->managerOnly($request)) {
            return $response;
        }

        $user = $request->user();

        $allowedStatuses = $user->ROLE === 'admin'
            ? ['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan']
            : ['Diproses', 'Dikirim', 'Selesai'];

        $validated = $request->validate([
            'STATUS' => [
                'required',
                'string',
                Rule::in($allowedStatuses),
            ],
        ]);

        $pesanan = $this->visibleOrders($user)
            ->findOrFail($id);

        $pesanan->update([
            'STATUS' => $validated['STATUS'],
        ]);

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui.',
            'data' => $pesanan->fresh(),
        ], 200);
    }
}
