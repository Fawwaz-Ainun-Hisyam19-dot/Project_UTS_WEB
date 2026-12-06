<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Dompet;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Services\BuktiTransaksiService;
use App\Services\LaporanService;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function __construct(
        private LaporanService $laporan,
        private BuktiTransaksiService $buktiService,
    ) {
    }

    public function index(Request $request)
    {
        $bulan = $request->query('bulan');
        $bulan = (is_string($bulan) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) ? $bulan : null;

        $query = Transaksi::with(['kategori', 'dompet'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($bulan !== null) {
            $query->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$bulan]);
        }

        return view('transaksi.index', [
            'judul' => 'Transaksi',
            'bulan' => $bulan,
            'daftar' => $query->get(),
            'total' => $this->laporan->totalTransaksi($bulan),
        ]);
    }

    public function create()
    {
        return view('transaksi.form', [
            'judul' => 'Tambah transaksi',
            'transaksi' => new Transaksi(['tanggal' => date('Y-m-d')]),
            'daftarKategori' => Kategori::orderBy('tipe')->orderBy('nama')->get(),
            'daftarDompet' => Dompet::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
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

        Transaksi::create([
            'kategori_id' => $validated['kategori_id'],
            'dompet_id' => $validated['dompet_id'],
            'nominal' => $validated['nominal'],
            'tanggal' => $validated['tanggal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'bukti_transaksi' => $buktiPath,
        ]);

        return redirect()->route('transaksi.index')->with('sukses', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Transaksi $transaksi)
    {
        return view('transaksi.form', [
            'judul' => 'Ubah transaksi',
            'transaksi' => $transaksi,
            'daftarKategori' => Kategori::orderBy('tipe')->orderBy('nama')->get(),
            'daftarDompet' => Dompet::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Transaksi $transaksi)
    {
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

        return redirect()->route('transaksi.index')->with('sukses', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $this->buktiService->hapus($transaksi->bukti_transaksi);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('sukses', 'Transaksi berhasil dihapus.');
    }
}
