@extends('layouts.app')

@section('title', 'Rekapitulasi Bulanan')

@section('content')
<h1>Rekapitulasi bulanan</h1>
<form method="get"><label for="month">Bulan</label><input id="month" type="month" name="month" value="{{ $month }}"><button>Filter</button></form>
<p>Total presensi tercatat: {{ $attendanceCount }} · Total pengajuan izin: {{ $leaveCount }}</p>
<table><thead><tr><th>Pegawai</th><th>Role</th><th>Hari hadir</th><th>Pengajuan disetujui</th></tr></thead><tbody>
@forelse($employees as $employee)
    <tr><td>{{ $employee->name }}</td><td>{{ $employee->role }}</td><td>{{ $employee->attendance_count }}</td><td>{{ $employee->approved_leave_count }}</td></tr>
@empty
    <tr><td colspan="4">Belum ada data pegawai.</td></tr>
@endforelse
</tbody></table>
@endsection
