@php
    $weekStart = now()->startOfWeek();
    $weekDays = collect(range(0, 6))->map(fn ($offset) => $weekStart->copy()->addDays($offset));
@endphp

<div class="week-rail" aria-label="Pekan berjalan">
    @foreach ($weekDays as $day)
        <span @class(['week-day', 'is-today' => $day->isToday()])>
            <small>{{ $day->locale('id')->translatedFormat('D') }}</small>
            <strong>{{ $day->day }}</strong>
        </span>
    @endforeach
</div>
