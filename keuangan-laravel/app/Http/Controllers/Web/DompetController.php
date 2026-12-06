<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Dompet;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DompetController extends Controller
{
    public function __construct(private LaporanService $laporan)
    {
    }

    public function index()
    {
        return view('dompet.index', [
            'judul' => 'Dompet',
            'daftar' => $this->laporan->dompetDenganSaldo(),
        ]);
    }

    public function create()
    {
        return view('dompet.form', [
            'judul' => 'Tambah dompet',
            'dompet' => new Dompet(['saldo_awal' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:dompet,nama'],
            'saldo_awal' => ['nullable', 'numeric', 'min:0'],
        ]);

        Dompet::create([
            'nama' => $validated['nama'],
            'saldo_awal' => $validated['saldo_awal'] ?? 0,
        ]);

        return redirect()->route('dompet.index')->with('sukses', 'Dompet berhasil ditambahkan.');
    }

    public function edit(Dompet $dompet)
    {
        return view('dompet.form', [
            'judul' => 'Ubah dompet',
            'dompet' => $dompet,
        ]);
    }

    public function update(Request $request, Dompet $dompet)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50', Rule::unique('dompet', 'nama')->ignore($dompet->id)],
            'saldo_awal' => ['nullable', 'numeric', 'min:0'],
        ]);

        $dompet->update([
            'nama' => $validated['nama'],
            'saldo_awal' => $validated['saldo_awal'] ?? 0,
        ]);

        return redirect()->route('dompet.index')->with('sukses', 'Dompet berhasil diperbarui.');
    }

    public function destroy(Dompet $dompet)
    {
        if ($dompet->transaksi()->exists()) {
            return redirect()->route('dompet.index')->with('galat', 'Dompet masih dipakai transaksi sehingga tidak dapat dihapus.');
        }

        $dompet->delete();

        return redirect()->route('dompet.index')->with('sukses', 'Dompet berhasil dihapus.');
    }
}
