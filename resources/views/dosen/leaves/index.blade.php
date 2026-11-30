@extends('layouts.app')

@section('title', 'Pengajuan Izin')

@section('content')
<h1>Pengajuan izin</h1>
<p><a href="{{ route('dosen.leaves.create') }}">Buat pengajuan</a></p>
<table><thead><tr><th>Kategori</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($leaveRequests as $leave)
    <tr>
        <td>{{ $leave->category->name }}</td>
        <td>{{ $leave->start_date->format('d M Y') }} – {{ $leave->end_date->format('d M Y') }}</td>
        <td>{{ str_replace('_', ' ', $leave->status) }}</td>
        <td>
            @if($leave->status === 'menunggu_kaprodi')
                <a href="{{ route('dosen.leaves.edit', $leave) }}">Ubah</a>
                <form method="post" action="{{ route('dosen.leaves.destroy', $leave) }}" onsubmit="return confirm('Hapus pengajuan ini?')">@csrf @method('delete')<button>Hapus</button></form>
            @endif
        </td>
    </tr>
@empty
    <tr><td colspan="4">Belum ada pengajuan.</td></tr>
@endforelse
</tbody></table>
{{ $leaveRequests->links() }}
@endsection
