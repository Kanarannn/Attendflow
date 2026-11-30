@extends('layouts.app')

@section('title', 'Kategori Izin')

@section('content')
<h1>Kategori izin</h1>
<p><a href="{{ route('admin.categories.create') }}">Tambah kategori</a></p>
<table><thead><tr><th>Nama</th><th>Lampiran wajib</th><th>Aktif</th><th>Dipakai</th><th>Aksi</th></tr></thead><tbody>
@forelse($categories as $category)
    <tr><td>{{ $category->name }}</td><td>{{ $category->requires_attachment ? 'Ya' : 'Tidak' }}</td><td>{{ $category->is_active ? 'Ya' : 'Tidak' }}</td><td>{{ $category->leave_requests_count }}</td>
        <td><a href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('delete')<button>Hapus</button></form>
        </td>
    </tr>
@empty
    <tr><td colspan="5">Belum ada kategori.</td></tr>
@endforelse
</tbody></table>
@endsection
