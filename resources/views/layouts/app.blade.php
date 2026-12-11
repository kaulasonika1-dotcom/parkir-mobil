<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') · Kaula auto </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="top">
    <a href="{{ route('dashboard') }}" class="brand">Kaula Auto <small>Pengelolaan Parkir Mobil di bengkel kami</small></a>
    <nav>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Ringkasan</a>
        <a href="{{ route('masuk') }}" class="{{ request()->routeIs('masuk') ? 'on' : '' }}">Kendaraan masuk</a>
        <a href="{{ route('keluar') }}" class="{{ request()->routeIs('keluar', 'struk') ? 'on' : '' }}">Kendaraan keluar</a>
        <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'on' : '' }}">Riwayat</a>
    </nav>
</header>

<main>
    @if (session('sukses'))
        <div class="msg ok" role="status">{{ session('sukses') }}</div>
    @endif
    @yield('isi')
</main>

<footer>Kaula Auto · Ujian Akhir Semester Pemrograman Web 2 · UIN STS Jambi</footer>
</body>
</html>
