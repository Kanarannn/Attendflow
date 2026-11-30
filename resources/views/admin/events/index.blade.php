@extends('layouts.app')

@section('title', 'Kegiatan Prodi')

@section('content')
<h1>Kegiatan program studi</h1>
<p><a href="{{ route('admin.events.create') }}">Tambah kegiatan</a></p>
<table><thead><tr><th>Nama</th><th>Waktu</th><th>Lokasi</th><th>Status</th><th>Hadir</th><th>Aksi</th></tr></thead><tbody>
@forelse($events as $event)
    <tr><td>{{ $event->title }}</td><td>{{ $event->starts_at->format('d M Y H:i') }}–{{ $event->ends_at->format('H:i') }}</td><td>{{ $event->location }}</td><td>{{ $event->status }}</td><td>{{ $event->attendances_count }}</td>
        <td><a href="{{ route('admin.events.attendance', $event) }}">Presensi</a> · <a href="{{ route('admin.events.edit', $event) }}">Ubah</a><form method="post" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus kegiatan ini?')">@csrf @method('delete')<button>Hapus</button></form></td>
    </tr>
@empty
    <tr><td colspan="6">Belum ada kegiatan.</td></tr>
@endforelse
</tbody></table>
{{ $events->links() }}
@endsection
