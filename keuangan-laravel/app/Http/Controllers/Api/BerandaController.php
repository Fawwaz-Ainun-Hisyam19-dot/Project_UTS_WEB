<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function __construct(private LaporanService $laporan)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $bulan = (string) $request->query('bulan', date('Y-m'));
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = date('Y-m');
        }

        return response()->json([
            'success' => true,
            'data' => $this->laporan->ringkasanBeranda($bulan),
        ]);
    }
}
