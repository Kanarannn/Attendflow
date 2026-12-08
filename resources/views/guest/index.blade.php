@extends('layouts.guest')

@section('content')
<section class="board-replacements" aria-labelledby="replacements-heading">
    <h2 id="replacements-heading">
        Kelas Pengganti
        <span>{{ $replacementActivities->count() }} kelas</span>
    </h2>
    <p class="board-intro">Jadwal yang telah disetujui Kaprodi.</p>

    @if($replacementActivities->isEmpty())
        <p class="board-note">Belum ada kelas pengganti yang disetujui Kaprodi.</p>
    @else
        <ul class="agenda">
            @foreach($replacementActivities as $activity)
                <li>
                    <div class="agenda-time">
                        {{ $activity->activity_date->locale('id')->translatedFormat('d M Y') }}<br>
                        {{ substr($activity->start_time, 0, 5) }}–{{ substr($activity->end_time, 0, 5) }}
                    </div>
                    <div class="agenda-body">
                        <h3>{{ $activity->course_name }}</h3>
                        <p>Dosen: {{ $activity->leaveRequest->user->name }}</p>
                        @if($activity->location)
                            <p>{{ $activity->location }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>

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
