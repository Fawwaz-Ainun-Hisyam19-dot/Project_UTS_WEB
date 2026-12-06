@extends('layouts.app')

@section('content')
<h1>Catatan Keuangan</h1>
<p class="lead">Ringkasan keuanganmu untuk bulan {{ \Carbon\Carbon::createFromFormat('Y-m', $ringkasan['bulan'])->format('m/Y') }}.</p>

<div class="kartu-grid">
    <div class="kartu">
        <span class="kartu-label">Total saldo</span>
        <span class="kartu-nilai">Rp {{ number_format($ringkasan['saldo_total'], 0, ',', '.') }}</span>
    </div>
    <div class="kartu">
        <span class="kartu-label">Pemasukan bulan ini</span>
        <span class="kartu-nilai positif">Rp {{ number_format($ringkasan['pemasukan'], 0, ',', '.') }}</span>
    </div>
    <div class="kartu">
        <span class="kartu-label">Pengeluaran bulan ini</span>
        <span class="kartu-nilai negatif">Rp {{ number_format($ringkasan['pengeluaran'], 0, ',', '.') }}</span>
    </div>
</div>

<h2>Saldo per dompet</h2>
@if ($ringkasan['dompet']->isEmpty())
    <p class="kosong">Belum ada dompet. <a href="{{ route('dompet.create') }}">Tambah dompet pertama</a> untuk mulai mencatat.</p>
@else
    <div class="tabel-bungkus">
        <table>
            <thead><tr><th scope="col">Dompet</th><th scope="col" class="angka">Saldo</th></tr></thead>
            <tbody>
            @foreach ($ringkasan['dompet'] as $d)
                <tr>
                    <td>{{ $d['nama'] }}</td>
                    <td class="angka">Rp {{ number_format($d['saldo'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="judul-baris">
    <h2>Transaksi terbaru</h2>
    <a class="btn" href="{{ route('transaksi.create') }}">Tambah transaksi</a>
</div>
@if ($ringkasan['terbaru']->isEmpty())
    <p class="kosong">Belum ada transaksi. Catat pemasukan atau pengeluaran pertamamu.</p>
@else
    <div class="tabel-bungkus">
        <table>
            <thead>
            <tr>
                <th scope="col">Tanggal</th>
                <th scope="col">Kategori</th>
                <th scope="col">Dompet</th>
                <th scope="col">Bukti</th>
                <th scope="col" class="angka">Nominal</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($ringkasan['terbaru'] as $t)
                <tr>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $t->kategori->nama }}</td>
                    <td>{{ $t->dompet->nama }}</td>
                    <td>
                        @if ($t->bukti_url)
                            <a href="{{ $t->bukti_url }}" target="_blank" rel="noopener">Lihat bukti</a>
                        @else
                            <span class="catatan">-</span>
                        @endif
                    </td>
                    <td class="angka {{ $t->kategori->tipe === 'pemasukan' ? 'positif' : 'negatif' }}">
                        {{ $t->kategori->tipe === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($t->nominal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
