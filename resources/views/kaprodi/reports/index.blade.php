@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('content')
<header class="page-head">
    <div>
        <h1>Laporan bulanan</h1>
        <p class="page-meta">
            <span>Presensi dan pengajuan izin program studi</span>
            <span class="mono">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->locale('id')->translatedFormat('F Y') }}</span>
        </p>
    </div>
</header>

<form class="filter-bar" method="get">
    <div class="field">
        <label for="month">Bulan laporan</label>
        <input id="month" type="month" name="month" value="{{ $month }}">
    </div>
    <button class="btn" type="submit">Tampilkan</button>
</form>

<div class="section-head">
    <h2>Presensi</h2>
    <p>{{ $attendanceLogs->count() }} baris</p>
</div>

<div class="register">
    <table>
        <caption class="visually-hidden">Presensi pegawai pada bulan laporan</caption>
        <thead>
            <tr>
                <th scope="col">Tanggal</th>
                <th scope="col">Pegawai</th>
                <th scope="col">Status</th>
                <th scope="col">Masuk</th>
                <th scope="col">Pulang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendanceLogs as $log)
                <tr>
                    <td class="num">{{ $log->attendance_date->format('d M Y') }}</td>
                    <td>{{ $log->user->name }}</td>
                    <td><x-status :value="$log->status" /></td>
                    <td class="ref">{{ $log->check_in ?: '—' }}</td>
                    <td class="ref">{{ $log->check_out ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="5">
                        <strong>Tidak ada data presensi.</strong>
                        <span>Impor berkas fingerprint atau pilih bulan lain.</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="section-head">
    <h2>Pengajuan izin</h2>
    <p>{{ $leaveRequests->count() }} pengajuan</p>
</div>

<div class="register">
    <table>
        <caption class="visually-hidden">Pengajuan izin pada bulan laporan</caption>
        <thead>
            <tr>
                <th scope="col">Ref.</th>
                <th scope="col">Pegawai</th>
                <th scope="col">Kategori</th>
                <th scope="col">Periode</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaveRequests as $leave)
                <tr>
                    <td class="ref">IZN-{{ str_pad($leave->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $leave->user->name }}</td>
                    <td>{{ $leave->category->name }}</td>
                    <td class="num">{{ $leave->start_date->format('d M') }}–{{ $leave->end_date->format('d M Y') }}</td>
                    <td><x-status :value="$leave->status" /></td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="5">
                        <strong>Tidak ada pengajuan.</strong>
                        <span>Belum ada pengajuan izin pada bulan ini.</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
