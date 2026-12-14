<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriApiController extends Controller
{
    // Memastikan pengguna yang mengakses adalah Admin
    private function adminOnly(Request $request)
    {
        if ($request->user()?->ROLE !== 'admin') {
            return response()->json([
                'message' => 'Akses ditolak. Hanya Admin yang dapat melakukan tindakan ini.',
            ], 403);
        }

        return null;
    }

    // GET: Menampilkan semua kategori
    public function index(Request $request)
    {
        $kategori = Kategori::when(
            $request->filled('search'),
            function ($query) use ($request) {
                $query->where(
                    'nama_kategori',
                    'like',
                    '%' . $request->search . '%'
                );
            }
        )
        ->latest()
        ->paginate(10);

        return response()->json([
            'message' => 'Daftar kategori berhasil diambil.',
            'data' => $kategori->items(),
            'meta' => [
                'current_page' => $kategori->currentPage(),
                'last_page' => $kategori->lastPage(),
                'per_page' => $kategori->perPage(),
                'total' => $kategori->total(),
            ],
        ], 200);
    }

    // POST: Menambahkan kategori baru
    public function store(Request $request)
    {
        if ($response = $this->adminOnly($request)) {
            return $response;
        }

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori = Kategori::create($validated);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan.',
            'data' => $kategori,
        ], 201);
    }

    // GET: Menampilkan detail kategori
    public function show($id)
    {
        $kategori = Kategori::findOrFail($id);

        return response()->json([
            'message' => 'Detail kategori berhasil diambil.',
            'data' => $kategori,
        ], 200);
    }

    // PUT/PATCH: Memperbarui kategori
    public function update(Request $request, $id)
    {
        if ($response = $this->adminOnly($request)) {
            return $response;
        }

        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($validated);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui.',
            'data' => $kategori->fresh(),
        ], 200);
    }

    // DELETE: Menghapus kategori
    public function destroy(Request $request, $id)
    {
        if ($response = $this->adminOnly($request)) {
            return $response;
        }

        $kategori = Kategori::findOrFail($id);

        $kategori->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus.',
        ], 200);
    }
}
