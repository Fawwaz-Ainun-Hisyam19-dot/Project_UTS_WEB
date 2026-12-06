@extends('layouts.app')

@section('content')
<div class="judul-baris">
    <h1>Kategori</h1>
    <a class="btn" href="{{ route('kategori.create') }}">Tambah kategori</a>
</div>

@if ($daftar->isEmpty())
    <p class="kosong">Belum ada kategori. <a href="{{ route('kategori.create') }}">Tambah kategori</a></p>
@else
    <div class="tabel-bungkus">
        <table>
            <thead>
            <tr>
                <th scope="col">Nama</th>
                <th scope="col">Tipe</th>
                <th scope="col">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($daftar as $k)
                <tr>
                    <td>{{ $k->nama }}</td>
                    <td><span class="lencana {{ $k->tipe }}">{{ ucfirst($k->tipe) }}</span></td>
                    <td class="aksi">
                        <a href="{{ route('kategori.edit', $k) }}">Ubah</a>
                        <form method="post" action="{{ route('kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?');">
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
