<?php

namespace App\Services;

use App\Models\Dompet;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class LaporanService
{
    public function ringkasanBeranda(string $bulan): array
    {
        $daftarDompet = $this->dompetDenganSaldo();
        $saldoTotal = $daftarDompet->sum('saldo');
        $totalBulan = $this->totalTransaksi($bulan);

        $terbaru = Transaksi::with(['kategori:id,nama,tipe', 'dompet:id,nama'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return [
            'bulan' => $bulan,
            'saldo_total' => (float) $saldoTotal,
            'pemasukan' => $totalBulan['pemasukan'],
            'pengeluaran' => $totalBulan['pengeluaran'],
            'dompet' => $daftarDompet,
            'terbaru' => $terbaru,
        ];
    }

    public function dompetDenganSaldo()
    {
        $mutasiPerDompet = Transaksi::query()
            ->join('kategori', 'kategori.id', '=', 'transaksi.kategori_id')
            ->select(
                'transaksi.dompet_id',
                DB::raw("SUM(CASE WHEN kategori.tipe = 'pemasukan' THEN transaksi.nominal ELSE -transaksi.nominal END) AS mutasi")
            )
            ->groupBy('transaksi.dompet_id')
            ->pluck('mutasi', 'dompet_id');

        return Dompet::orderBy('nama')->get()->map(function (Dompet $dompet) use ($mutasiPerDompet) {
            $mutasi = (float) ($mutasiPerDompet[$dompet->id] ?? 0);
            $saldo = (float) $dompet->saldo_awal + $mutasi;

            return [
                'id' => $dompet->id,
                'nama' => $dompet->nama,
                'saldo_awal' => (float) $dompet->saldo_awal,
                'saldo' => $saldo,
            ];
        });
    }

    public function totalTransaksi(?string $bulan = null): array
    {
        $query = Transaksi::query()
            ->join('kategori', 'kategori.id', '=', 'transaksi.kategori_id');

        if ($bulan !== null && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $query->whereRaw("DATE_FORMAT(transaksi.tanggal, '%Y-%m') = ?", [$bulan]);
        }

        $row = $query->selectRaw("
            COALESCE(SUM(CASE WHEN kategori.tipe = 'pemasukan' THEN transaksi.nominal ELSE 0 END), 0) AS pemasukan,
            COALESCE(SUM(CASE WHEN kategori.tipe = 'pengeluaran' THEN transaksi.nominal ELSE 0 END), 0) AS pengeluaran
        ")->first();

        return [
            'pemasukan' => (float) ($row->pemasukan ?? 0),
            'pengeluaran' => (float) ($row->pengeluaran ?? 0),
        ];
    }
}
