@extends('layouts.app')

@section('title', 'Presensi Kegiatan')

@section('content')
<header class="page-head">
    <div>
        <h1>Presensi kegiatan</h1>
        <p class="page-meta">
            <span>{{ $event->title }}</span>
            <span class="mono">{{ $event->starts_at->format('d M Y, H:i') }} · {{ $event->location ?: 'Lokasi belum diisi' }}</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.events.index') }}">Kembali ke kegiatan</a>
    </div>
</header>

<div class="record">
    <section class="record-main">
        <div class="record-head">
            <h2>Daftar presensi</h2>
            <span class="ref">{{ $event->attendances->count() }} pegawai tercatat</span>
        </div>
        <table>
            <caption class="visually-hidden">Presensi pegawai pada kegiatan ini</caption>
            <thead>
                <tr>
                    <th scope="col">Pegawai</th>
                    <th scope="col">Status</th>
                    <th scope="col">Waktu dicatat</th>
                    <th scope="col">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($event->attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->user->name }}</td>
                        <td><x-status :value="$attendance->attendance_status" /></td>
                        <td class="ref">{{ $attendance->checked_in_at?->format('d M Y, H:i') ?? '—' }}</td>
                        <td class="muted">{{ $attendance->notes ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="4">
                            <strong>Belum ada presensi kegiatan.</strong>
                            <span>Catat kehadiran pegawai melalui formulir di samping.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <aside class="record-side">
        <h2>Catat presensi</h2>
        <form method="post" action="{{ route('admin.events.attendance.store', $event) }}">
            @csrf
            <div class="field">
                <label for="user_id">Pegawai</label>
                <select id="user_id" name="user_id" required>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->employee_number ?: 'tanpa NIP' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="attendance_status">Status</label>
                <select id="attendance_status" name="attendance_status" required>
                    @foreach(['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes"></textarea>
            </div>

            <div class="form-actions">
                <button class="btn btn--primary" type="submit">Simpan presensi</button>
            </div>
        </form>
    </aside>
</div>
@endsection
