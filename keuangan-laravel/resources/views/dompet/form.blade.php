@extends('layouts.app')

@section('content')
<h1>{{ $judul }}</h1>

<form class="form" method="post" action="{{ $dompet->exists ? route('dompet.update', $dompet) : route('dompet.store') }}">
    @csrf
    @if ($dompet->exists)
        @method('PUT')
    @endif

    <div class="field">
        <label for="nama">Nama dompet</label>
        <input type="text" id="nama" name="nama" maxlength="50" value="{{ old('nama', $dompet->nama) }}" required @error('nama') aria-invalid="true" @enderror>
        @error('nama')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="field">
        <label for="saldo_awal">Saldo awal (Rp)</label>
        <input type="text" inputmode="decimal" id="saldo_awal" name="saldo_awal" value="{{ old('saldo_awal', $dompet->saldo_awal ?? 0) }}" @error('saldo_awal') aria-invalid="true" @enderror>
        @error('saldo_awal')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="form-aksi">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('dompet.index') }}">Batal</a>
    </div>
</form>
@endsection
