@extends('layouts.app')

@section('title', 'Kegiatan Pengganti')

@section('content')
<h1>Kegiatan pengganti</h1>
<table><thead><tr><th>Pengajuan</th><th>Mata kuliah</th><th>Tanggal</th><th>Waktu</th><th>Lokasi</th></tr></thead><tbody>
@forelse($activities as $activity)
    <tr><td>#{{ $activity->leave_request_id }}</td><td>{{ $activity->course_name }}</td><td>{{ $activity->activity_date->format('d M Y') }}</td><td>{{ substr($activity->start_time, 0, 5) }}–{{ substr($activity->end_time, 0, 5) }}</td><td>{{ $activity->location }}</td></tr>
@empty
    <tr><td colspan="5">Belum ada kegiatan pengganti.</td></tr>
@endforelse
</tbody></table>
{{ $activities->links() }}
<h2>Tambah kegiatan pada pengajuan menunggu</h2>
<form method="post" action="{{ route('dosen.replacements.store') }}">
    @csrf
    <label for="leave_request_id">Pengajuan</label>
    <select name="leave_request_id" id="leave_request_id" required>@foreach($leaveRequests as $leave)<option value="{{ $leave->id }}">#{{ $leave->id }} · {{ $leave->start_date->format('d M Y') }}</option>@endforeach</select>
    <label>Nama mata kuliah/kegiatan <input name="course_name" required></label>
    <label>Tanggal <input type="date" name="activity_date" required></label>
    <label>Mulai <input type="time" name="start_time" required></label>
    <label>Selesai <input type="time" name="end_time" required></label>
    <label>Lokasi <input name="location"></label>
    <label>Catatan <textarea name="notes"></textarea></label>
    <button type="submit">Tambah</button>
</form>
@endsection
