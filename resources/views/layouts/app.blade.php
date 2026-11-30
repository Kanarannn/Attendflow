<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AttendFlow')</title>
    <style>
        body{font:16px/1.5 system-ui,sans-serif;max-width:1100px;margin:2rem auto;padding:0 1rem;color:#172033}
        nav{display:flex;gap:1rem;align-items:center;flex-wrap:wrap;border-bottom:1px solid #ddd;padding-bottom:1rem;margin-bottom:1.5rem}
        nav form{margin-left:auto} a{color:#1456a0} table{width:100%;border-collapse:collapse;margin:1rem 0}th,td{text-align:left;padding:.6rem;border-bottom:1px solid #ddd;vertical-align:top}
        label{display:block;margin:.8rem 0 .25rem}input,select,textarea,button{font:inherit;padding:.45rem;max-width:100%}textarea{width:100%;min-height:6rem}
        .notice{padding:.75rem;background:#edf6ed;margin:.75rem 0}.error{color:#a00}.actions{display:flex;gap:.5rem}.card{border:1px solid #ddd;padding:1rem;margin:1rem 0}
    </style>
</head>
<body>
<nav>
    <a href="{{ route('guest.index') }}">AttendFlow</a>
    @auth
        @if(auth()->user()->role === 'dosen')
            <a href="{{ route('dosen.dashboard') }}">Dashboard</a>
            <a href="{{ route('dosen.leaves.index') }}">Pengajuan izin</a>
            <a href="{{ route('dosen.replacements.index') }}">Kegiatan pengganti</a>
        @elseif(auth()->user()->role === 'kaprodi')
            <a href="{{ route('kaprodi.approvals.index') }}">Persetujuan</a>
            <a href="{{ route('kaprodi.reports.index') }}">Laporan</a>
        @elseif(auth()->user()->role === 'admin')
            <a href="{{ route('admin.employees.index') }}">Pegawai</a>
            <a href="{{ route('admin.categories.index') }}">Kategori</a>
            <a href="{{ route('admin.attendances.index') }}">Presensi</a>
            <a href="{{ route('admin.events.index') }}">Kegiatan</a>
            <a href="{{ route('admin.announcements.index') }}">Pengumuman</a>
            <a href="{{ route('admin.recap.index') }}">Rekap</a>
        @endif
        <span>{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
    @else
        <a href="{{ route('login') }}">Masuk</a>
    @endauth
</nav>
@if(session('success'))<p class="notice">{{ session('success') }}</p>@endif
@if($errors->any())
    <div class="notice error"><strong>Periksa kembali input:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<main>@yield('content')</main>
</body>
</html>
