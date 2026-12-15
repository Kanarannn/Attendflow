<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AttendFlow')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $user = auth()->user();
    $role = $user->role;
    $home = match ($role) {
        'admin' => route('admin.recap.index'),
        'kaprodi' => route('kaprodi.approvals.index'),
        default => route('dosen.dashboard'),
    };
    $roleLabel = match ($role) {
        'admin' => 'Administrator prodi',
        'kaprodi' => 'Ketua program studi',
        default => 'Dosen / tendik',
    };
    $areaLabel = match ($role) {
        'admin' => 'Administrasi program studi',
        'kaprodi' => 'Persetujuan dan laporan',
        default => 'Ruang dosen',
    };
    $isConsole = in_array($role, ['admin', 'kaprodi'], true);
    $groups = match ($role) {
        'admin' => [
            'Rekap & presensi' => [
                ['Rekap bulanan', 'admin.recap.*', 'admin.recap.index'],
                ['Presensi pegawai', 'admin.attendances.index', 'admin.attendances.index'],
                ['Impor fingerprint', 'admin.attendances.import', 'admin.attendances.import'],
            ],
            'Data prodi' => [
                ['Pegawai', 'admin.employees.*', 'admin.employees.index'],
                ['Kategori izin', 'admin.categories.*', 'admin.categories.index'],
                ['Kegiatan', 'admin.events.*', 'admin.events.index'],
                ['Pengumuman', 'admin.announcements.*', 'admin.announcements.index'],
            ],
        ],
        'kaprodi' => [
            'Keputusan' => [
                ['Antrian persetujuan', 'kaprodi.approvals.*', 'kaprodi.approvals.index'],
            ],
            'Laporan' => [
                ['Laporan bulanan', 'kaprodi.reports.*', 'kaprodi.reports.index'],
            ],
        ],
        default => [
            'Ringkasan' => [
                ['Dashboard', 'dosen.dashboard', 'dosen.dashboard'],
            ],
            'Izin & kegiatan' => [
                ['Pengajuan izin', 'dosen.leaves.*', 'dosen.leaves.index'],
                ['Kegiatan pengganti', 'dosen.replacements.*', 'dosen.replacements.index'],
            ],
        ],
    };
@endphp
<body class="app-body" data-role="{{ $role }}">
<a class="skip-link" href="#main">Langsung ke konten</a>
<div class="app-shell">
    <aside class="rail" data-rail>
        <div class="rail-top">
            <a class="rail-brand" href="{{ $home }}">
                <x-brand-mark />
                <span class="brand-copy">
                    <strong>AttendFlow</strong>
                    <span>Program Studi Ilmu Komputer · UPI</span>
                </span>
            </a>
            <button class="rail-toggle" type="button" data-rail-toggle aria-expanded="false" aria-controls="rail-nav">Menu</button>
        </div>

        <nav class="rail-nav" id="rail-nav" aria-label="Navigasi utama">
            @foreach($groups as $group => $items)
                <div class="nav-group">
                    <p>{{ $group }}</p>
                    <ul>
                        @foreach($items as [$label, $pattern, $route])
                            <li>
                                <a href="{{ route($route) }}" @class(['is-current' => request()->routeIs($pattern)]) @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <div class="rail-foot">
            <div class="rail-actions">
                <a href="{{ route('guest.index') }}">Papan publik</a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="workspace">
        <header class="topbar">
            <p class="topbar-area">{{ $areaLabel }}</p>
            <div class="topbar-meta">
                @include('partials.topbar-clock')
                <span class="topbar-user">
                    <strong>{{ $user->name }}</strong>
                    <span>{{ $roleLabel }}</span>
                </span>
                <a href="{{ route('guest.index') }}">Papan publik</a>
            </div>
        </header>

        <main class="content" id="main">
            @if(session('success'))
                <p class="notice" role="status"><strong>Tersimpan.</strong> {{ session('success') }}</p>
            @endif
            @if($errors->any())
                <div class="notice notice--error" role="alert">
                    <strong>Periksa kembali input.</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="app-foot">AttendFlow · Universitas Pendidikan Indonesia</footer>
    </div>
</div>
</body>
</html>
