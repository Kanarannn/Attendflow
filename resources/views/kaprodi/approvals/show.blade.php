@extends('layouts.app')

@section('title', 'Tinjau Pengajuan')

@section('content')
<header class="page-head">
    <div>
        <h1>Tinjau pengajuan</h1>
        <p class="page-meta">
            <span class="mono">IZN-{{ str_pad($leave->id, 3, '0', STR_PAD_LEFT) }}</span>
            <span>{{ $leave->user->name }} · {{ $leave->category->name }}</span>
        </p>
    </div>
    <div class="page-actions">
        <x-status :value="$leave->status" large />
    </div>
</header>

<div class="record">
    <section class="record-main" aria-labelledby="record-summary">
        <div class="record-head">
            <h2 id="record-summary">Ringkasan pengajuan</h2>
            <span class="ref">Diajukan {{ $leave->created_at->format('d M Y, H:i') }}</span>
        </div>
        <dl>
            <div>
                <dt>Pegawai</dt>
                <dd>{{ $leave->user->name }}</dd>
            </div>
            <div>
                <dt>NIP</dt>
                <dd>{{ $leave->user->employee_number ?: 'Belum diisi' }}</dd>
            </div>
            <div>
                <dt>Kategori</dt>
                <dd>{{ $leave->category->name }}</dd>
            </div>
            <div>
                <dt>Periode</dt>
                <dd>{{ $leave->start_date->format('d M Y') }} – {{ $leave->end_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt>Alasan</dt>
                <dd>{{ $leave->reason }}</dd>
            </div>
            <div>
                <dt>Lampiran</dt>
                <dd>
                    @if($leave->attachment_path)
                        <a href="{{ Storage::disk('public')->url($leave->attachment_path) }}" target="_blank" rel="noopener">Buka lampiran</a>
                    @else
                        <span class="muted">Tidak ada lampiran</span>
                    @endif
                </dd>
            </div>
            @if($leave->status !== 'menunggu_kaprodi')
                <div>
                    <dt>Keputusan</dt>
                    <dd><x-status :value="$leave->status" /></dd>
                </div>
                <div>
                    <dt>Catatan</dt>
                    <dd>{{ $leave->approval_note ?: '—' }}</dd>
                </div>
                <div>
                    <dt>Ditinjau oleh</dt>
                    <dd>{{ $leave->approver?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt>Waktu tinjau</dt>
                    <dd>{{ $leave->reviewed_at?->format('d M Y, H:i') ?? '—' }}</dd>
                </div>
            @endif
        </dl>
    </section>

    <aside class="record-side">
        <h2>Jadwal pengganti</h2>
        @forelse($leave->replacementActivities as $activity)
            <div class="replacement">
                <strong>{{ $activity->course_name }}</strong>
                <span>{{ $activity->activity_date->format('d M Y') }} · {{ substr($activity->start_time, 0, 5) }}–{{ substr($activity->end_time, 0, 5) }}</span>
                <span>{{ $activity->location ?: 'Lokasi belum diisi' }}</span>
            </div>
        @empty
            <p>Belum ada jadwal kegiatan pengganti.</p>
        @endforelse

        @if($leave->status === 'menunggu_kaprodi')
            <form class="decision-form" method="post" action="{{ route('kaprodi.approvals.update', $leave) }}">
                @csrf
                @method('patch')
                <div class="field">
                    <label for="approval_note">Catatan keputusan</label>
                    <textarea id="approval_note" name="approval_note">{{ old('approval_note') }}</textarea>
                    <span class="field-hint">Wajib diisi bila pengajuan ditolak.</span>
                </div>
                <div class="decision-actions">
                    <button class="btn btn--primary" type="submit" name="decision" value="disetujui">Setujui</button>
                    <button class="btn btn--danger" type="submit" name="decision" value="ditolak">Tolak</button>
                </div>
            </form>
        @endif
    </aside>
</div>
@endsection
