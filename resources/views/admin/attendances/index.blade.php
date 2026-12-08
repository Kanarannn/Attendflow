@extends('layouts.app')

@section('title', 'Presensi Pegawai')

@section('content')
<header class="page-head">
    <div>
        <h1>Presensi pegawai</h1>
        <p class="page-meta">
            <span><strong>{{ $attendanceLogs->total() }}</strong> baris presensi</span>
            <span>Sumber data: impor fingerprint dan catatan kegiatan.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--primary" href="{{ route('admin.attendances.import') }}">Impor CSV fingerprint</a>
    </div>
</header>

<div class="register">
    <table>
        <caption class="visually-hidden">Daftar presensi pegawai</caption>
        <thead>
            <tr>
                <th scope="col">Tanggal</th>
                <th scope="col">Pegawai</th>
                <th scope="col">Masuk</th>
                <th scope="col">Pulang</th>
                <th scope="col">Status</th>
                <th scope="col" class="hide-sm">Sumber</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendanceLogs as $log)
                <tr>
                    <td class="num">{{ $log->attendance_date->format('d M Y') }}</td>
                    <td>{{ $log->user->name }}</td>
                    <td class="ref">{{ $log->check_in ?: '—' }}</td>
                    <td class="ref">{{ $log->check_out ?: '—' }}</td>
                    <td><x-status :value="$log->status" /></td>
                    <td class="muted hide-sm">{{ $log->source }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="6">
                        <strong>Belum ada data presensi.</strong>
                        <span>Impor berkas CSV dari mesin fingerprint untuk memulai.</span>
                        <a href="{{ route('admin.attendances.import') }}">Impor CSV fingerprint</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer class="table-foot">
        <p>Menampilkan {{ $attendanceLogs->firstItem() ?? 0 }}–{{ $attendanceLogs->lastItem() ?? 0 }} dari {{ $attendanceLogs->total() }}</p>
        @include('partials.pagination', ['paginator' => $attendanceLogs])
    </footer>
</div>
@endsection
