@extends('layouts.app')

@section('title', 'Persetujuan Pengajuan')

@section('content')
<h1>Pengajuan menunggu persetujuan</h1>
<table><thead><tr><th>Dosen/Tendik</th><th>Kategori</th><th>Periode</th><th></th></tr></thead><tbody>
@forelse($leaveRequests as $leave)
    <tr><td>{{ $leave->user->name }}</td><td>{{ $leave->category->name }}</td><td>{{ $leave->start_date->format('d M Y') }} – {{ $leave->end_date->format('d M Y') }}</td><td><a href="{{ route('kaprodi.approvals.show', $leave) }}">Tinjau</a></td></tr>
@empty
    <tr><td colspan="4">Tidak ada pengajuan yang menunggu.</td></tr>
@endforelse
</tbody></table>
{{ $leaveRequests->links() }}
@endsection
