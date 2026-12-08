@extends('layouts.app')

@section('title', 'Kategori Izin')

@section('content')
<header class="page-head">
    <div>
        <h1>Kategori izin</h1>
        <p class="page-meta">
            <span><strong>{{ $categories->count() }}</strong> kategori</span>
            <span>Kategori aktif tersedia saat dosen mengajukan izin.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--primary" href="{{ route('admin.categories.create') }}">Tambah kategori</a>
    </div>
</header>

<div class="register">
    <table>
        <caption class="visually-hidden">Daftar kategori izin</caption>
        <thead>
            <tr>
                <th scope="col">Nama</th>
                <th scope="col" class="hide-sm">Deskripsi</th>
                <th scope="col">Lampiran</th>
                <th scope="col">Status</th>
                <th scope="col">Dipakai</th>
                <th scope="col" class="align-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td class="muted hide-sm">{{ $category->description ?: '—' }}</td>
                    <td><x-status :value="$category->requires_attachment ? 'wajib' : 'opsional'" /></td>
                    <td><x-status :value="$category->is_active ? 'aktif' : 'nonaktif'" /></td>
                    <td class="num">{{ $category->leave_requests_count }}</td>
                    <td class="align-right">
                        <div class="actions">
                            <a class="text-link" href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('delete')
                                <button class="text-link text-link--danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="6">
                        <strong>Belum ada kategori.</strong>
                        <span>Tambahkan kategori seperti cuti tahunan, izin sakit, atau dinas luar.</span>
                        <a href="{{ route('admin.categories.create') }}">Tambah kategori</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
