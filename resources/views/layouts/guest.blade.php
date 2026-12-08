<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AttendFlow · Papan Informasi Prodi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-shell">
<header class="public-masthead">
    <div class="wrap">
        <div class="masthead-main">
            <div>
                <h1>AttendFlow</h1>
                <p>Program Studi Ilmu Komputer · UPI</p>
            </div>
            <div class="public-actions">
                <div class="masthead-date">
                    <strong>{{ now()->locale('id')->translatedFormat('l') }}</strong>
                    <span>{{ now()->locale('id')->translatedFormat('d F Y') }}</span>
                </div>
                <a class="btn" href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
    </div>
</header>

<main class="board">
    @yield('content')
</main>

<footer class="public-foot">
    <div class="wrap">
        <span>AttendFlow · Universitas Pendidikan Indonesia</span>
        <a href="{{ route('login') }}">Masuk ke akun prodi</a>
    </div>
</footer>
</body>
</html>
