@extends('layouts.app')

@section('content')
<div class="judul-baris">
    <h1>Dompet</h1>
    <a class="btn" href="{{ route('dompet.create') }}">Tambah dompet</a>
</div>

@if ($daftar->isEmpty())
    <p class="kosong">Belum ada dompet. <a href="{{ route('dompet.create') }}">Tambah dompet</a></p>
@else
    <div class="tabel-bungkus">
        <table>
            <thead>
            <tr>
                <th scope="col">Nama</th>
                <th scope="col" class="angka">Saldo awal</th>
                <th scope="col" class="angka">Saldo saat ini</th>
                <th scope="col">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($daftar as $d)
                <tr>
                    <td>{{ $d['nama'] }}</td>
                    <td class="angka">Rp {{ number_format($d['saldo_awal'], 0, ',', '.') }}</td>
                    <td class="angka">Rp {{ number_format($d['saldo'], 0, ',', '.') }}</td>
                    <td class="aksi">
                        <a href="{{ route('dompet.edit', $d['id']) }}">Ubah</a>
                        <form method="post" action="{{ route('dompet.destroy', $d['id']) }}" onsubmit="return confirm('Hapus dompet ini?');">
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
