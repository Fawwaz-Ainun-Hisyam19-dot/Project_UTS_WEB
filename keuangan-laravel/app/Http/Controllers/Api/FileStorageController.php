<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Services\BuktiTransaksiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileStorageController extends Controller
{
    public function __construct(private BuktiTransaksiService $buktiService)
    {
    }

    public function index(): JsonResponse
    {
        $files = Storage::disk(BuktiTransaksiService::DISK)->files(BuktiTransaksiService::DIRECTORY);
        $daftar = array_map(fn (string $path) => $this->buktiService->info($path), $files);

        return response()->json([
            'success' => true,
            'data' => $daftar,
        ]);
    }

    public function upload(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
            'transaksi_id' => ['nullable', 'integer', 'exists:transaksi,id'],
        ]);

        $oldPath = null;
        $transaksi = null;
        if (!empty($validated['transaksi_id'])) {
            $transaksi = Transaksi::find($validated['transaksi_id']);
            $oldPath = $transaksi?->bukti_transaksi;
        }

        $path = $this->buktiService->simpan($request->file('file'), $oldPath);

        if ($transaksi) {
            $transaksi->update(['bukti_transaksi' => $path]);
        }

        return response()->json([
            'success' => true,
            'message' => 'File berhasil diupload ke storage.',
            'data' => [
                'file' => $this->buktiService->info($path),
                'transaksi_id' => $transaksi?->id,
            ],
        ], 201);
    }

    public function download(string $filename)
    {
        $safeName = basename($filename);
        $path = BuktiTransaksiService::DIRECTORY . '/' . $safeName;
        $disk = Storage::disk(BuktiTransaksiService::DISK);

        if (!$disk->exists($path)) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan di storage.',
            ], 404);
        }

        return $disk->download($path, $safeName);
    }

    public function destroy(string $filename): JsonResponse
    {
        $safeName = basename($filename);
        $path = BuktiTransaksiService::DIRECTORY . '/' . $safeName;

        if (!$this->buktiService->hapus($path)) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan di storage.',
            ], 404);
        }

        Transaksi::where('bukti_transaksi', $path)->update(['bukti_transaksi' => null]);

        return response()->json([
            'success' => true,
            'message' => 'File berhasil dihapus dari storage.',
        ]);
    }
}
