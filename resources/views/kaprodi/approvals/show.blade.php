@extends('layouts.app')

@section('title', 'Tinjau Pengajuan')

@section('content')
<h1>Tinjau pengajuan #{{ $leave->id }}</h1>
<dl>
    <dt>Pegawai</dt><dd>{{ $leave->user->name }} ({{ $leave->user->employee_number }})</dd>
    <dt>Kategori</dt><dd>{{ $leave->category->name }}</dd>
    <dt>Periode</dt><dd>{{ $leave->start_date->format('d M Y') }} – {{ $leave->end_date->format('d M Y') }}</dd>
    <dt>Alasan</dt><dd>{{ $leave->reason }}</dd>
    <dt>Lampiran</dt><dd>@if($leave->attachment_path)<a href="{{ Storage::disk('public')->url($leave->attachment_path) }}" target="_blank" rel="noopener">Buka lampiran</a>@else Tidak ada @endif</dd>
</dl>
<h2>Jadwal pengganti</h2>
@forelse($leave->replacementActivities as $activity)
    <p>{{ $activity->course_name }} · {{ $activity->activity_date->format('d M Y') }} · {{ substr($activity->start_time, 0, 5) }}–{{ substr($activity->end_time, 0, 5) }} · {{ $activity->location }}</p>
@empty
    <p>Belum ada jadwal kegiatan pengganti.</p>
@endforelse
<form method="post" action="{{ route('kaprodi.approvals.update', $leave) }}">
    @csrf @method('patch')
    <label for="approval_note">Catatan keputusan</label>
    <textarea id="approval_note" name="approval_note">{{ old('approval_note') }}</textarea>
    <div class="actions">
        <button name="decision" value="disetujui">Setujui</button>
        <button name="decision" value="ditolak">Tolak</button>
    </div>
</form>
@endsection
