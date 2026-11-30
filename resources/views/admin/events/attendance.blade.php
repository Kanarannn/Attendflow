@extends('layouts.app')

@section('title', 'Presensi Kegiatan')

@section('content')
<h1>Presensi: {{ $event->title }}</h1>
<p>{{ $event->starts_at->format('d M Y H:i') }} · {{ $event->location }}</p>
<form method="post" action="{{ route('admin.events.attendance.store', $event) }}">
    @csrf
    <label for="user_id">Pegawai</label>
    <select id="user_id" name="user_id" required>@foreach($employees as $employee)<option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->employee_number }})</option>@endforeach</select>
    <label for="attendance_status">Status</label>
    <select id="attendance_status" name="attendance_status" required>@foreach(['hadir', 'izin', 'sakit', 'alpa'] as $status)<option value="{{ $status }}">{{ ucfirst($status) }}</option>@endforeach</select>
    <label for="notes">Catatan</label>
    <textarea id="notes" name="notes"></textarea>
    <button type="submit">Simpan presensi</button>
</form>
<h2>Daftar presensi</h2>
<table><thead><tr><th>Pegawai</th><th>Status</th><th>Waktu dicatat</th><th>Catatan</th></tr></thead><tbody>
@forelse($event->attendances as $attendance)
    <tr><td>{{ $attendance->user->name }}</td><td>{{ $attendance->attendance_status }}</td><td>{{ $attendance->checked_in_at?->format('d M Y H:i') }}</td><td>{{ $attendance->notes }}</td></tr>
@empty
    <tr><td colspan="4">Belum ada presensi kegiatan.</td></tr>
@endforelse
</tbody></table>
<p><a href="{{ route('admin.events.index') }}">Kembali ke kegiatan</a></p>
@endsection
