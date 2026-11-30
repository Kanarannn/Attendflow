@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
<h1>Pengumuman publik</h1>
<p><a href="{{ route('admin.announcements.create') }}">Buat pengumuman</a></p>
<table><thead><tr><th>Judul</th><th>Terbit</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($announcements as $announcement)
    <tr><td>{{ $announcement->title }}</td><td>{{ $announcement->published_at?->format('d M Y H:i') ?? '—' }}</td><td>{{ $announcement->is_published ? 'Terbit' : 'Draf' }}</td>
        <td><a href="{{ route('admin.announcements.edit', $announcement) }}">Ubah</a><form method="post" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">@csrf @method('delete')<button>Hapus</button></form></td>
    </tr>
@empty
    <tr><td colspan="4">Belum ada pengumuman.</td></tr>
@endforelse
</tbody></table>
{{ $announcements->links() }}
@endsection
