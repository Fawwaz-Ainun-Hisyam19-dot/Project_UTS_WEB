@extends('layouts.app')

@section('content')
<h1>{{ $judul }}</h1>

<form class="form" method="post" action="{{ $kategori->exists ? route('kategori.update', $kategori) : route('kategori.store') }}">
    @csrf
    @if ($kategori->exists)
        @method('PUT')
    @endif

    <div class="field">
        <label for="nama">Nama kategori</label>
        <input type="text" id="nama" name="nama" maxlength="50" value="{{ old('nama', $kategori->nama) }}" required @error('nama') aria-invalid="true" @enderror>
        @error('nama')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="field">
        <label for="tipe">Tipe</label>
        <select id="tipe" name="tipe" required @error('tipe') aria-invalid="true" @enderror>
            <option value="pemasukan" @selected(old('tipe', $kategori->tipe) === 'pemasukan')>Pemasukan</option>
            <option value="pengeluaran" @selected(old('tipe', $kategori->tipe) === 'pengeluaran')>Pengeluaran</option>
        </select>
        @error('tipe')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="form-aksi">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('kategori.index') }}">Batal</a>
    </div>
</form>
@endsection
