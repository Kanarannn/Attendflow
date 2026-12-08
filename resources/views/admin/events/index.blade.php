@extends('layouts.app')

@section('title', 'Kegiatan Prodi')

@section('content')
<header class="page-head">
    <div>
        <h1>Kegiatan program studi</h1>
        <p class="page-meta">
            <span><strong>{{ $events->total() }}</strong> kegiatan tercatat</span>
            <span>Kegiatan terjadwal tampil di papan informasi publik.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--primary" href="{{ route('admin.events.create') }}">Tambah kegiatan</a>
    </div>
</header>

<div class="register">
    <table>
        <caption class="visually-hidden">Daftar kegiatan program studi</caption>
        <thead>
            <tr>
                <th scope="col">Ref.</th>
                <th scope="col">Nama</th>
                <th scope="col">Waktu</th>
                <th scope="col" class="hide-sm">Lokasi</th>
                <th scope="col">Status</th>
                <th scope="col">Hadir</th>
                <th scope="col" class="align-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
                <tr>
                    <td class="ref">EVT-{{ str_pad($event->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $event->title }}</td>
                    <td class="num">{{ $event->starts_at->format('d M Y, H:i') }}–{{ $event->ends_at->format('H:i') }}</td>
                    <td class="hide-sm">{{ $event->location ?: '—' }}</td>
                    <td><x-status :value="$event->status" /></td>
                    <td class="num">{{ $event->attendances_count }}</td>
                    <td class="align-right">
                        <div class="actions">
                            <a class="text-link" href="{{ route('admin.events.attendance', $event) }}">Presensi</a>
                            <a class="text-link" href="{{ route('admin.events.edit', $event) }}">Ubah</a>
                            <form method="post" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                                @csrf
                                @method('delete')
                                <button class="text-link text-link--danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="7">
                        <strong>Belum ada kegiatan.</strong>
                        <span>Tambahkan rapat, seminar, atau kegiatan prodi lainnya.</span>
                        <a href="{{ route('admin.events.create') }}">Tambah kegiatan</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer class="table-foot">
        <p>Menampilkan {{ $events->firstItem() ?? 0 }}–{{ $events->lastItem() ?? 0 }} dari {{ $events->total() }}</p>
        @include('partials.pagination', ['paginator' => $events])
    </footer>
</div>
@endsection
