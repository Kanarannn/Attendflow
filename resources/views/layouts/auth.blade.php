<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk · AttendFlow')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="signin">
    <header class="signin-cover">
        <a class="rail-brand" href="{{ route('guest.index') }}">
            <span class="brand-copy">
                <strong>AttendFlow</strong>
                <span>Program Studi Ilmu Komputer · UPI</span>
            </span>
        </a>

        <div>
            <h1>Kehadiran, izin, dan kelas pengganti dalam satu catatan.</h1>
            <p>Ajukan izin, tinjau keputusan, dan tutup rekap bulanan dari satu tempat. Akun diberikan oleh administrator program studi.</p>
        </div>

        <div class="signin-cover-foot">
            <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
            <a href="{{ route('guest.index') }}">Papan informasi publik</a>
        </div>
    </header>

    <main class="signin-panel">
        <div class="signin-sheet">
            @yield('content')
        </div>
    </main>
    <footer class="signin-footer">
        AttendFlow · Universitas Pendidikan Indonesia
    </footer>
</body>
</html>
