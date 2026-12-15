<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Memastikan produk hanya dapat diakses pemiliknya.
     */
    private function checkOwnership(Product $product): void
    {
        abort_unless(
            (int) $product->user_id === (int) Auth::id(),
            403,
            'Anda tidak memiliki akses ke produk ini.'
        );
    }

    /**
     * Menampilkan produk milik Seller yang sedang login.
     */
    public function index()
    {
        $products = Product::where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalProduk = $products->count();
        $produkReady = $products->where('stok', '>', 0)->count();
        $totalKategori = $products->pluck('kategori')
            ->filter()
            ->unique()
            ->count();
        $totalStok = $products->sum('stok');

        return view('products.index', compact(
            'products',
            'totalProduk',
            'totalStok',
            'produkReady',
            'totalKategori'
        ));
    }

    /**
     * Menampilkan form tambah produk.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Menyimpan produk baru milik Seller yang login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'ukuran' => 'nullable|string|max:50',
            'kondisi' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Pemilik produk selalu diambil dari akun yang login.
        $validated['user_id'] = Auth::id();

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(Product $product)
    {
        $this->checkOwnership($product);

        return view('products.show', compact('product'));
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(Product $product)
    {
        $this->checkOwnership($product);

        return view('products.edit', compact('product'));
    }

    /**
     * Memperbarui produk milik Seller.
     */
    public function update(Request $request, Product $product)
    {
        $this->checkOwnership($product);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'ukuran' => 'nullable|string|max:50',
            'kondisi' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoLama = $product->foto;

        // Foto lama tetap digunakan jika tidak ada foto baru.
        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('products', 'public');
        }

        $product->update($validated);

        // Hapus foto lama setelah foto baru berhasil disimpan.
        if (
            $request->hasFile('foto') &&
            $fotoLama &&
            Storage::disk('public')->exists($fotoLama)
        ) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk milik Seller.
     */
    public function destroy(Product $product)
    {
        $this->checkOwnership($product);

        if (
            $product->foto &&
            Storage::disk('public')->exists($product->foto)
        ) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
