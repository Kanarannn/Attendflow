@extends('layouts.guest')

@section('content')
<aside class="board-announcements" aria-labelledby="announcements-heading">
    <h2 id="announcements-heading">
        Pengumuman Resmi
        <span>{{ $announcements->count() }} terbit</span>
    </h2>

    @forelse($announcements as $announcement)
        <article class="entry">
            <div class="dateblock">
                <strong>{{ $announcement->published_at->format('d') }}</strong>
                <span>{{ $announcement->published_at->locale('id')->translatedFormat('M') }}</span>
                <small>{{ $announcement->published_at->format('Y') }}</small>
            </div>
            <div class="entry-body">
                <h3>{{ $announcement->title }}</h3>
                <p class="entry-meta">
                    <span>Diterbitkan {{ $announcement->published_at->locale('id')->translatedFormat('l, d F Y') }}</span>
                </p>
                <p>{{ $announcement->body }}</p>
            </div>
        </article>
    @empty
        <p class="board-note">Belum ada pengumuman yang diterbitkan. Papan ini diperbarui oleh sekretariat program studi.</p>
    @endforelse
</aside>

<section class="board-agenda" aria-labelledby="agenda-heading">
    <h2 id="agenda-heading">
        Agenda Prodi
        <span>{{ $events->count() }} kegiatan</span>
    </h2>

    @if($events->isEmpty())
        <p class="board-note">Belum ada kegiatan terjadwal. Periksa kembali papan ini untuk pembaruan.</p>
    @else
        <ul class="agenda">
            @foreach($events as $event)
                <li>
                    <div class="agenda-time">
                        {{ $event->starts_at->locale('id')->translatedFormat('d M') }}<br>
                        {{ $event->starts_at->format('H:i') }}–{{ $event->ends_at->format('H:i') }}
                    </div>
                    <div class="agenda-body">
                        <h3>{{ $event->title }}</h3>
                        @if($event->location)
                            <p>{{ $event->location }}</p>
                        @endif
                        @if($event->description)
                            <p>{{ $event->description }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>
@endsection
