<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Services\BuktiTransaksiService;
use App\Services\LaporanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function __construct(
        private LaporanService $laporan,
        private BuktiTransaksiService $buktiService,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $bulan = $request->query('bulan');
        $bulan = (is_string($bulan) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) ? $bulan : null;

        $query = Transaksi::with(['kategori:id,nama,tipe', 'dompet:id,nama'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($bulan !== null) {
            $query->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$bulan]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'bulan' => $bulan,
                'total' => $this->laporan->totalTransaksi($bulan),
                'transaksi' => $query->get(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'dompet_id' => ['required', 'integer', 'exists:dompet,id'],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_transaksi')) {
            $buktiPath = $this->buktiService->simpan($request->file('bukti_transaksi'));
        }

        $transaksi = Transaksi::create([
            'user_id' => auth('api')->id(),
            'kategori_id' => $validated['kategori_id'],
            'dompet_id' => $validated['dompet_id'],
            'nominal' => $validated['nominal'],
            'tanggal' => $validated['tanggal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'bukti_transaksi' => $buktiPath,
        ]);

        $transaksi->load(['kategori:id,nama,tipe', 'dompet:id,nama']);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil ditambahkan.',
            'data' => $transaksi,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $transaksi = Transaksi::with(['kategori:id,nama,tipe', 'dompet:id,nama'])->find($id);
        if (!$transaksi) {
            return response()->json(['success' => false, 'message' => 'Transaksi tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $transaksi,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $transaksi = Transaksi::find($id);
        if (!$transaksi) {
            return response()->json(['success' => false, 'message' => 'Transaksi tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'dompet_id' => ['required', 'integer', 'exists:dompet,id'],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ]);

        $buktiPath = $transaksi->bukti_transaksi;
        if ($request->hasFile('bukti_transaksi')) {
            $buktiPath = $this->buktiService->simpan($request->file('bukti_transaksi'), $transaksi->bukti_transaksi);
        }

        $transaksi->update([
            'kategori_id' => $validated['kategori_id'],
            'dompet_id' => $validated['dompet_id'],
            'nominal' => $validated['nominal'],
            'tanggal' => $validated['tanggal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'bukti_transaksi' => $buktiPath,
        ]);

        $transaksi->load(['kategori:id,nama,tipe', 'dompet:id,nama']);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil diperbarui.',
            'data' => $transaksi,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $transaksi = Transaksi::find($id);
        if (!$transaksi) {
            return response()->json(['success' => false, 'message' => 'Transaksi tidak ditemukan.'], 404);
        }

        $this->buktiService->hapus($transaksi->bukti_transaksi);
        $transaksi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dihapus.',
        ]);
    }
}
