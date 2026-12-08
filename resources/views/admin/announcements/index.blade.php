@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
<header class="page-head">
    <div>
        <h1>Pengumuman publik</h1>
        <p class="page-meta">
            <span><strong>{{ $announcements->total() }}</strong> pengumuman</span>
            <span>Yang berstatus terbit tampil di papan informasi publik.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--primary" href="{{ route('admin.announcements.create') }}">Buat pengumuman</a>
    </div>
</header>

<div class="register">
    <table>
        <caption class="visually-hidden">Daftar pengumuman program studi</caption>
        <thead>
            <tr>
                <th scope="col">Judul</th>
                <th scope="col">Terbit</th>
                <th scope="col">Status</th>
                <th scope="col" class="align-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($announcements as $announcement)
                <tr>
                    <td>{{ $announcement->title }}</td>
                    <td class="num">{{ $announcement->published_at?->format('d M Y, H:i') ?? '—' }}</td>
                    <td><x-status :value="$announcement->is_published ? 'terbit' : 'draf'" /></td>
                    <td class="align-right">
                        <div class="actions">
                            <a class="text-link" href="{{ route('admin.announcements.edit', $announcement) }}">Ubah</a>
                            <form method="post" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('delete')
                                <button class="text-link text-link--danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="4">
                        <strong>Belum ada pengumuman.</strong>
                        <span>Buat pengumuman pertama untuk papan informasi publik.</span>
                        <a href="{{ route('admin.announcements.create') }}">Buat pengumuman</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer class="table-foot">
        <p>Menampilkan {{ $announcements->firstItem() ?? 0 }}–{{ $announcements->lastItem() ?? 0 }} dari {{ $announcements->total() }}</p>
        @include('partials.pagination', ['paginator' => $announcements])
    </footer>
</div>
@endsection
