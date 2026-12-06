<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(): JsonResponse
    {
        $daftar = Kategori::orderBy('tipe')->orderBy('nama')->get();

        return response()->json([
            'success' => true,
            'data' => $daftar,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori', 'nama')->where(fn ($q) => $q->where('tipe', $request->input('tipe'))),
            ],
            'tipe' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
        ]);

        $kategori = Kategori::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan.',
            'data' => $kategori,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return response()->json(['success' => false, 'message' => 'Kategori tidak ditemukan.'], 404);
        }

        return response()->json(['success' => true, 'data' => $kategori]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return response()->json(['success' => false, 'message' => 'Kategori tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori', 'nama')
                    ->ignore($kategori->id)
                    ->where(fn ($q) => $q->where('tipe', $request->input('tipe', $kategori->tipe))),
            ],
            'tipe' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
        ]);

        $kategori->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui.',
            'data' => $kategori,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return response()->json(['success' => false, 'message' => 'Kategori tidak ditemukan.'], 404);
        }

        if ($kategori->transaksi()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori masih dipakai transaksi sehingga tidak dapat dihapus.',
            ], 409);
        }

        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus.',
        ]);
    }
}
