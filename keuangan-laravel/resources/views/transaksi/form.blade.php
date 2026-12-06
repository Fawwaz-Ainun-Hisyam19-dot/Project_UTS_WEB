@extends('layouts.app')

@section('content')
<h1>{{ $judul }}</h1>

@if ($daftarKategori->isEmpty() || $daftarDompet->isEmpty())
    <p class="kosong">
        Sebelum mencatat transaksi, siapkan dulu
        @if ($daftarKategori->isEmpty()) <a href="{{ route('kategori.create') }}">kategori</a> @endif
        @if ($daftarKategori->isEmpty() && $daftarDompet->isEmpty()) dan @endif
        @if ($daftarDompet->isEmpty()) <a href="{{ route('dompet.create') }}">dompet</a> @endif.
    </p>
@else
<form class="form" method="post" enctype="multipart/form-data" action="{{ $transaksi->exists ? route('transaksi.update', $transaksi) : route('transaksi.store') }}">
    @csrf
    @if ($transaksi->exists)
        @method('PUT')
    @endif

    <div class="field">
        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" required @error('kategori_id') aria-invalid="true" @enderror>
            <option value="">Pilih kategori</option>
            @foreach (['pemasukan' => 'Pemasukan', 'pengeluaran' => 'Pengeluaran'] as $tipe => $label)
                <optgroup label="{{ $label }}">
                    @foreach ($daftarKategori as $k)
                        @if ($k->tipe === $tipe)
                            <option value="{{ $k->id }}" @selected((string) old('kategori_id', $transaksi->kategori_id) === (string) $k->id)>{{ $k->nama }}</option>
                        @endif
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        @error('kategori_id')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="field">
        <label for="dompet_id">Dompet</label>
        <select id="dompet_id" name="dompet_id" required @error('dompet_id') aria-invalid="true" @enderror>
            <option value="">Pilih dompet</option>
            @foreach ($daftarDompet as $d)
                <option value="{{ $d->id }}" @selected((string) old('dompet_id', $transaksi->dompet_id) === (string) $d->id)>{{ $d->nama }}</option>
            @endforeach
        </select>
        @error('dompet_id')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="field">
        <label for="nominal">Nominal (Rp)</label>
        <input type="text" inputmode="decimal" id="nominal" name="nominal" value="{{ old('nominal', $transaksi->nominal) }}" required @error('nominal') aria-invalid="true" @enderror>
        @error('nominal')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="field">
        <label for="tanggal">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $transaksi->tanggal ? $transaksi->tanggal->format('Y-m-d') : date('Y-m-d')) }}" required @error('tanggal') aria-invalid="true" @enderror>
        @error('tanggal')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="field">
        <label for="keterangan">Keterangan (opsional)</label>
        <input type="text" id="keterangan" name="keterangan" maxlength="255" value="{{ old('keterangan', $transaksi->keterangan) }}" @error('keterangan') aria-invalid="true" @enderror>
        @error('keterangan')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="field">
        <label for="bukti_transaksi">Bukti transaksi / struk (opsional: jpg, png, webp, pdf maks 2MB)</label>
        <input type="file" id="bukti_transaksi" name="bukti_transaksi" accept=".jpg,.jpeg,.png,.webp,.pdf" @error('bukti_transaksi') aria-invalid="true" @enderror>
        @if ($transaksi->bukti_url)
            <p class="catatan">Bukti saat ini: <a href="{{ $transaksi->bukti_url }}" target="_blank" rel="noopener">{{ basename($transaksi->bukti_transaksi) }}</a></p>
        @endif
        @error('bukti_transaksi')<p class="galat">{{ $message }}</p>@enderror
    </div>

    <div class="form-aksi">
        <button type="submit" class="btn">Simpan</button>
        <a href="{{ route('transaksi.index') }}">Batal</a>
    </div>
</form>
@endif
@endsection
