<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index', [
            'judul' => 'Kategori',
            'daftar' => Kategori::orderBy('tipe')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('kategori.form', [
            'judul' => 'Tambah kategori',
            'kategori' => new Kategori(['tipe' => 'pengeluaran']),
        ]);
    }

    public function store(Request $request)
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

        Kategori::create($validated);

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.form', [
            'judul' => 'Ubah kategori',
            'kategori' => $kategori,
        ]);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori', 'nama')
                    ->ignore($kategori->id)
                    ->where(fn ($q) => $q->where('tipe', $request->input('tipe'))),
            ],
            'tipe' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
        ]);

        $kategori->update($validated);

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->transaksi()->exists()) {
            return redirect()->route('kategori.index')->with('galat', 'Kategori masih dipakai transaksi sehingga tidak dapat dihapus.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil dihapus.');
    }
}
