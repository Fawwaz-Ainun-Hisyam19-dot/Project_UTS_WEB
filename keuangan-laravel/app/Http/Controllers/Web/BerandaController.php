<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;

class BerandaController extends Controller
{
    public function __construct(private LaporanService $laporan)
    {
    }

    public function index()
    {
        return view('beranda.index', [
            'judul' => 'Beranda',
            'ringkasan' => $this->laporan->ringkasanBeranda(date('Y-m')),
        ]);
    }
}
