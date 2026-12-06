<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul ?? 'Keuangan' }} | Catatan Keuangan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="topbar">
    <div class="wrap topbar-isi">
        <a class="brand" href="{{ route('beranda') }}">Catatan Keuangan</a>
        <nav aria-label="Menu utama">
            <a href="{{ route('beranda') }}" @if(request()->routeIs('beranda')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('transaksi.index') }}" @if(request()->routeIs('transaksi.*')) aria-current="page" @endif>Transaksi</a>
            <a href="{{ route('kategori.index') }}" @if(request()->routeIs('kategori.*')) aria-current="page" @endif>Kategori</a>
            <a href="{{ route('dompet.index') }}" @if(request()->routeIs('dompet.*')) aria-current="page" @endif>Dompet</a>
        </nav>
    </div>
</header>
<main class="wrap">
    @if (session('sukses'))
        <div class="flash sukses" role="status">{{ session('sukses') }}</div>
    @endif
    @if (session('galat'))
        <div class="flash galat" role="status">{{ session('galat') }}</div>
    @endif

    @yield('content')
</main>
<footer class="wrap footer">
    <p>Catatan Keuangan — Laravel 10 + JWT Auth + File Storage</p>
</footer>
</body>
</html>
