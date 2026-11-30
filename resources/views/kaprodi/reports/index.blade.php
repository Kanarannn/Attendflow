@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('content')
<h1>Laporan bulanan</h1>
<form method="get"><label for="month">Bulan</label><input id="month" type="month" name="month" value="{{ $month }}"><button>Filter</button></form>
<h2>Presensi</h2>
<table><thead><tr><th>Tanggal</th><th>Pegawai</th><th>Status</th><th>Masuk</th><th>Pulang</th></tr></thead><tbody>
@forelse($attendanceLogs as $log)
    <tr><td>{{ $log->attendance_date->format('d M Y') }}</td><td>{{ $log->user->name }}</td><td>{{ $log->status }}</td><td>{{ $log->check_in }}</td><td>{{ $log->check_out }}</td></tr>
@empty
    <tr><td colspan="5">Tidak ada data presensi.</td></tr>
@endforelse
</tbody></table>
<h2>Pengajuan izin</h2>
<table><thead><tr><th>Pegawai</th><th>Kategori</th><th>Periode</th><th>Status</th></tr></thead><tbody>
@forelse($leaveRequests as $leave)
    <tr><td>{{ $leave->user->name }}</td><td>{{ $leave->category->name }}</td><td>{{ $leave->start_date->format('d M Y') }}–{{ $leave->end_date->format('d M Y') }}</td><td>{{ $leave->status }}</td></tr>
@empty
    <tr><td colspan="4">Tidak ada pengajuan.</td></tr>
@endforelse
</tbody></table>
@endsection
