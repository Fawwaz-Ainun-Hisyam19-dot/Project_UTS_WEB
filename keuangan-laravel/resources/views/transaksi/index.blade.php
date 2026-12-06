@extends('layouts.app')

@section('content')
<div class="judul-baris">
    <h1>Transaksi</h1>
    <a class="btn" href="{{ route('transaksi.create') }}">Tambah transaksi</a>
</div>

<form class="filter" method="get" action="{{ route('transaksi.index') }}">
    <label for="bulan">Bulan</label>
    <input type="month" id="bulan" name="bulan" value="{{ $bulan }}">
    <button type="submit" class="btn btn-sekunder">Terapkan</button>
    @if ($bulan !== null)
        <a href="{{ route('transaksi.index') }}">Tampilkan semua</a>
    @endif
</form>

<div class="kartu-grid">
    <div class="kartu">
        <span class="kartu-label">Pemasukan{{ $bulan !== null ? '' : ' (semua)' }}</span>
        <span class="kartu-nilai positif">Rp {{ number_format($total['pemasukan'], 0, ',', '.') }}</span>
    </div>
    <div class="kartu">
        <span class="kartu-label">Pengeluaran{{ $bulan !== null ? '' : ' (semua)' }}</span>
        <span class="kartu-nilai negatif">Rp {{ number_format($total['pengeluaran'], 0, ',', '.') }}</span>
    </div>
</div>

@if ($daftar->isEmpty())
    <p class="kosong">
        {{ $bulan !== null ? 'Tidak ada transaksi pada bulan itu.' : 'Belum ada transaksi.' }}
        <a href="{{ route('transaksi.create') }}">Catat transaksi</a>
    </p>
@else
    <div class="tabel-bungkus">
        <table>
            <thead>
            <tr>
                <th scope="col">Tanggal</th>
                <th scope="col">Kategori</th>
                <th scope="col">Dompet</th>
                <th scope="col">Keterangan</th>
                <th scope="col">Bukti</th>
                <th scope="col" class="angka">Nominal</th>
                <th scope="col">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($daftar as $t)
                <tr>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $t->kategori->nama }}</td>
                    <td>{{ $t->dompet->nama }}</td>
                    <td>{{ $t->keterangan }}</td>
                    <td>
                        @if ($t->bukti_url)
                            <a href="{{ $t->bukti_url }}" target="_blank" rel="noopener">Lihat</a>
                        @else
                            <span class="catatan">-</span>
                        @endif
                    </td>
                    <td class="angka {{ $t->kategori->tipe === 'pemasukan' ? 'positif' : 'negatif' }}">
                        {{ $t->kategori->tipe === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($t->nominal, 0, ',', '.') }}
                    </td>
                    <td class="aksi">
                        <a href="{{ route('transaksi.edit', $t) }}">Ubah</a>
                        <form method="post" action="{{ route('transaksi.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-teks bahaya">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
