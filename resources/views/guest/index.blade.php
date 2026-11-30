@extends('layouts.guest')

@section('content')
<h1>Informasi Program Studi</h1>
<h2>Pengumuman</h2>
@forelse($announcements as $announcement)
    <article class="card">
        <h3>{{ $announcement->title }}</h3>
        <p>{{ $announcement->body }}</p>
        <small>{{ $announcement->published_at->format('d M Y H:i') }}</small>
    </article>
@empty
    <p>Belum ada pengumuman yang diterbitkan.</p>
@endforelse
<h2>Kegiatan mendatang</h2>
@forelse($events as $event)
    <article class="card">
        <h3>{{ $event->title }}</h3>
        <p>{{ $event->description }}</p>
        <p>{{ $event->starts_at->format('d M Y H:i') }}–{{ $event->ends_at->format('d M Y H:i') }} · {{ $event->location }}</p>
    </article>
@empty
    <p>Tidak ada kegiatan mendatang.</p>
@endforelse
@endsection
