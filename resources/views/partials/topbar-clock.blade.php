@php
    $now = now()->locale('id');
@endphp

<div class="topbar-clock" role="group" aria-label="Waktu sekarang">
    <span data-clock-date>{{ $now->translatedFormat('l, d F Y') }}</span>
    <time datetime="{{ $now->toIso8601String() }}" data-clock-time>{{ $now->format('H.i.s') }}</time>
</div>
