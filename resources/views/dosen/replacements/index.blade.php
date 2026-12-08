@extends('layouts.app')

@section('title', 'Kegiatan Pengganti')

@section('content')
<header class="page-head">
    <div>
        <h1>Kegiatan pengganti</h1>
        <p class="page-meta">
            <span><strong>{{ $activities->total() }}</strong> kegiatan tercatat</span>
            <span>Kegiatan terhubung ke pengajuan izin yang menunggu atau telah disetujui.</span>
        </p>
    </div>
</header>

<div class="register">
    <table>
        <caption class="visually-hidden">Daftar kegiatan pengganti Anda</caption>
        <thead>
            <tr>
                <th scope="col">Pengajuan</th>
                <th scope="col">Mata kuliah atau kegiatan</th>
                <th scope="col">Tanggal</th>
                <th scope="col">Waktu</th>
                <th scope="col" class="hide-sm">Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
                <tr>
                    <td class="ref">IZN-{{ str_pad($activity->leave_request_id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $activity->course_name }}</td>
                    <td class="num">{{ $activity->activity_date->format('d M Y') }}</td>
                    <td class="num">{{ substr($activity->start_time, 0, 5) }}–{{ substr($activity->end_time, 0, 5) }}</td>
                    <td class="hide-sm">{{ $activity->location ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="5">
                        <strong>Belum ada kegiatan pengganti.</strong>
                        <span>Catat kegiatan di bawah setelah Anda mengajukan izin.</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer class="table-foot">
        <p>Menampilkan {{ $activities->firstItem() ?? 0 }}–{{ $activities->lastItem() ?? 0 }} dari {{ $activities->total() }}</p>
        @include('partials.pagination', ['paginator' => $activities])
    </footer>
</div>

<div class="section-head">
    <h2>Catat kegiatan pada pengajuan menunggu</h2>
</div>

@if($leaveRequests->isEmpty())
    <p class="form-note">Tidak ada pengajuan yang menunggu. Kegiatan pengganti hanya dapat ditambahkan pada pengajuan yang belum diputuskan.</p>
@else
    <form class="sheet" method="post" action="{{ route('dosen.replacements.store') }}">
        @csrf
        <div class="form-grid">
            <div class="field field--wide">
                <label for="leave_request_id">Pengajuan</label>
                <select name="leave_request_id" id="leave_request_id" required>
                    @foreach($leaveRequests as $leave)
                        <option value="{{ $leave->id }}">IZN-{{ str_pad($leave->id, 3, '0', STR_PAD_LEFT) }} · {{ $leave->start_date->format('d M Y') }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field field--wide">
                <label for="course_name">Nama mata kuliah atau kegiatan</label>
                <input id="course_name" name="course_name" required>
            </div>

            <div class="field">
                <label for="activity_date">Tanggal</label>
                <input id="activity_date" type="date" name="activity_date" required>
            </div>

            <div class="field">
                <label for="location">Lokasi</label>
                <input id="location" name="location">
            </div>

            <div class="field">
                <label for="start_time">Jam mulai</label>
                <input id="start_time" type="time" name="start_time" required>
            </div>

            <div class="field">
                <label for="end_time">Jam selesai</label>
                <input id="end_time" type="time" name="end_time" required>
            </div>

            <div class="field field--wide">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes"></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn--primary" type="submit">Tambah kegiatan</button>
        </div>
    </form>
@endif
@endsection
