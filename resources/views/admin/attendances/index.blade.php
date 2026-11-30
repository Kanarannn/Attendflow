@extends('layouts.app')

@section('title', 'Presensi')

@section('content')
<h1>Presensi pegawai</h1>
<p><a href="{{ route('admin.attendances.import') }}">Impor CSV fingerprint</a></p>
<table><thead><tr><th>Tanggal</th><th>Pegawai</th><th>Masuk</th><th>Pulang</th><th>Status</th><th>Sumber</th></tr></thead><tbody>
@forelse($attendanceLogs as $log)
    <tr><td>{{ $log->attendance_date->format('d M Y') }}</td><td>{{ $log->user->name }}</td><td>{{ $log->check_in }}</td><td>{{ $log->check_out }}</td><td>{{ $log->status }}</td><td>{{ $log->source }}</td></tr>
@empty
    <tr><td colspan="6">Belum ada data presensi.</td></tr>
@endforelse
</tbody></table>
{{ $attendanceLogs->links() }}
@endsection
