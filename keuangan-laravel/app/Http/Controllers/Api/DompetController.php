<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dompet;
use App\Services\LaporanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DompetController extends Controller
{
    public function __construct(private LaporanService $laporan)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->laporan->dompetDenganSaldo(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:dompet,nama'],
            'saldo_awal' => ['nullable', 'numeric', 'min:0'],
        ]);

        $dompet = Dompet::create([
            'nama' => $validated['nama'],
            'saldo_awal' => $validated['saldo_awal'] ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dompet berhasil ditambahkan.',
            'data' => $dompet,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $dompet = $this->laporan->dompetDenganSaldo()->firstWhere('id', $id);
        if (!$dompet) {
            return response()->json(['success' => false, 'message' => 'Dompet tidak ditemukan.'], 404);
        }

        return response()->json(['success' => true, 'data' => $dompet]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $dompet = Dompet::find($id);
        if (!$dompet) {
            return response()->json(['success' => false, 'message' => 'Dompet tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50', Rule::unique('dompet', 'nama')->ignore($dompet->id)],
            'saldo_awal' => ['nullable', 'numeric', 'min:0'],
        ]);

        $dompet->update([
            'nama' => $validated['nama'],
            'saldo_awal' => $validated['saldo_awal'] ?? $dompet->saldo_awal,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dompet berhasil diperbarui.',
            'data' => $dompet,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $dompet = Dompet::find($id);
        if (!$dompet) {
            return response()->json(['success' => false, 'message' => 'Dompet tidak ditemukan.'], 404);
        }

        if ($dompet->transaksi()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Dompet masih dipakai transaksi sehingga tidak dapat dihapus.',
            ], 409);
        }

        $dompet->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dompet berhasil dihapus.',
        ]);
    }
}
