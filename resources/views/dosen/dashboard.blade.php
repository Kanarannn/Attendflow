@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('content')
<header class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p class="page-meta">
            <span>Ringkasan pengajuan Anda</span>
            <span class="mono">{{ now()->locale('id')->translatedFormat('d F Y') }}</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--primary" href="{{ route('dosen.leaves.create') }}">Buat pengajuan izin</a>
    </div>
</header>

<dl class="summary">
    <div>
        <dt>Menunggu keputusan Kaprodi</dt>
        <dd>{{ $pendingCount }} <span>pengajuan</span></dd>
    </div>
    <div>
        <dt>Disetujui</dt>
        <dd>{{ $approvedCount }} <span>pengajuan</span></dd>
    </div>
</dl>

<div class="section-head">
    <h2>Pengajuan terbaru</h2>
    <a href="{{ route('dosen.leaves.index') }}">Lihat semua pengajuan</a>
</div>

<div class="register">
    <table>
        <caption class="visually-hidden">Lima pengajuan izin terbaru</caption>
        <thead>
            <tr>
                <th scope="col">Ref.</th>
                <th scope="col">Kategori</th>
                <th scope="col">Periode</th>
                <th scope="col" class="hide-sm">Diajukan</th>
                <th scope="col">Status</th>
                <th scope="col" class="align-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentRequests as $leave)
                <tr>
                    <td class="ref">IZN-{{ str_pad($leave->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $leave->category->name }}</td>
                    <td class="num">{{ $leave->start_date->format('d M') }} – {{ $leave->end_date->format('d M Y') }}</td>
                    <td class="muted hide-sm">{{ $leave->created_at->format('d M Y') }}</td>
                    <td><x-status :value="$leave->status" /></td>
                    <td class="align-right">
                        <div class="actions">
                            @if($leave->status === 'menunggu_kaprodi')
                                <a class="text-link" href="{{ route('dosen.leaves.edit', $leave) }}">Ubah</a>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="6">
                        <strong>Belum ada pengajuan.</strong>
                        <span>Pengajuan izin pertama Anda akan tercatat di sini.</span>
                        <a href="{{ route('dosen.leaves.create') }}">Buat pengajuan izin</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
