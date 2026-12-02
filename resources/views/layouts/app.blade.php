<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AttendFlow')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php($isAdmin = auth()->check() && auth()->user()->role === 'admin')
<body class="{{ $isAdmin ? 'admin-mode' : 'legacy-mode' }}">
@if($isAdmin)
    <a class="skip-link" href="#admin-main">Langsung ke konten</a>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="brand-lockup">
                <a class="brand-name" href="{{ route('admin.employees.index') }}">AttendFlow</a>
                <p>Universitas Pendidikan Indonesia</p>
            </div>

            <details class="admin-mobile-menu">
                <summary>Menu</summary>
                <nav aria-label="Navigasi administrasi">
                    <a href="{{ route('admin.recap.index') }}" @class(['is-current' => request()->routeIs('admin.recap.*')])>Rekap bulanan</a>
                    <a href="{{ route('admin.employees.index') }}" @class(['is-current' => request()->routeIs('admin.employees.*')])>Pegawai</a>
                    <a href="{{ route('admin.categories.index') }}" @class(['is-current' => request()->routeIs('admin.categories.*')])>Kategori izin</a>
                    <a href="{{ route('admin.attendances.import') }}" @class(['is-current' => request()->routeIs('admin.attendances.*')])>Impor fingerprint</a>
                    <a href="{{ route('admin.events.index') }}" @class(['is-current' => request()->routeIs('admin.events.*')])>Event prodi</a>
                    <a href="{{ route('admin.announcements.index') }}" @class(['is-current' => request()->routeIs('admin.announcements.*')])>Pengumuman</a>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-button">Keluar</button>
                    </form>
                </nav>
            </details>

            <nav class="admin-desktop-menu" aria-label="Navigasi administrasi">
                <p class="nav-caption">Administrasi</p>
                <a href="{{ route('admin.recap.index') }}" @class(['is-current' => request()->routeIs('admin.recap.*')])>Rekap bulanan</a>
                <a href="{{ route('admin.employees.index') }}" @class(['is-current' => request()->routeIs('admin.employees.*')])>Pegawai</a>
                <a href="{{ route('admin.categories.index') }}" @class(['is-current' => request()->routeIs('admin.categories.*')])>Kategori izin</a>
                <a href="{{ route('admin.attendances.import') }}" @class(['is-current' => request()->routeIs('admin.attendances.*')])>Impor fingerprint</a>
                <a href="{{ route('admin.events.index') }}" @class(['is-current' => request()->routeIs('admin.events.*')])>Event prodi</a>
                <a href="{{ route('admin.announcements.index') }}" @class(['is-current' => request()->routeIs('admin.announcements.*')])>Pengumuman</a>
            </nav>

            <div class="admin-account">
                <p>{{ auth()->user()->name }}</p>
                <span>Administrator</span>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="admin-workspace">
            <header class="admin-topbar">
                <p>Administrasi program studi</p>
                <div class="admin-session">
                    <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    <span class="session-user">{{ auth()->user()->name }}</span>
                </div>
            </header>
            <main class="admin-main" id="admin-main">
@else
    <header>
        <nav class="legacy-nav">
            <a href="{{ route('guest.index') }}">AttendFlow</a>
            @auth
                @if(auth()->user()->role === 'dosen')
                    <a href="{{ route('dosen.dashboard') }}">Dashboard</a>
                    <a href="{{ route('dosen.leaves.index') }}">Pengajuan izin</a>
                    <a href="{{ route('dosen.replacements.index') }}">Kegiatan pengganti</a>
                @elseif(auth()->user()->role === 'kaprodi')
                    <a href="{{ route('kaprodi.approvals.index') }}">Persetujuan</a>
                    <a href="{{ route('kaprodi.reports.index') }}">Laporan</a>
                @endif
                <span>{{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
            @endauth
        </nav>
    </header>
    <main class="legacy-main">
@endif
        @if(session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif
        @if($errors->any())
            <div class="notice error" role="alert">
                <strong>Periksa kembali input:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
@if($isAdmin)
            <footer class="admin-footer">AttendFlow / Administrasi program studi</footer>
        </div>
    </div>
@else
    <footer class="legacy-footer">AttendFlow</footer>
@endif
</body>
</html>
