@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('content')
<h1>Dashboard</h1>
<p>Pengajuan menunggu: {{ $pendingCount }} · Disetujui: {{ $approvedCount }}</p>
<p><a href="{{ route('dosen.leaves.create') }}">Buat pengajuan izin</a></p>
<h2>Pengajuan terbaru</h2>
<table><thead><tr><th>Kategori</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>
@forelse($recentRequests as $leave)
    <tr><td>{{ $leave->category->name }}</td><td>{{ $leave->start_date->format('d M Y') }} – {{ $leave->end_date->format('d M Y') }}</td><td>{{ str_replace('_', ' ', $leave->status) }}</td></tr>
@empty
    <tr><td colspan="3">Belum ada pengajuan.</td></tr>
@endforelse
</tbody></table>
@endsection
