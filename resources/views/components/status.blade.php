@props(['value', 'large' => false])

@php
    $map = [
        'menunggu_kaprodi' => ['Menunggu', 'warn'],
        'disetujui' => ['Disetujui', 'ok'],
        'ditolak' => ['Ditolak', 'bad'],
        'hadir' => ['Hadir', 'ok'],
        'terlambat' => ['Terlambat', 'warn'],
        'izin' => ['Izin', 'info'],
        'sakit' => ['Sakit', 'warn'],
        'alpa' => ['Alpa', 'bad'],
        'scheduled' => ['Dijadwalkan', 'info'],
        'completed' => ['Selesai', 'ok'],
        'cancelled' => ['Dibatalkan', 'bad'],
        'aktif' => ['Aktif', 'ok'],
        'nonaktif' => ['Nonaktif', 'bad'],
        'terbit' => ['Terbit', 'ok'],
        'draf' => ['Draf', 'neutral'],
        'wajib' => ['Wajib', 'warn'],
        'opsional' => ['Opsional', 'neutral'],
    ];

    [$label, $tone] = $map[$value] ?? [str($value)->replace('_', ' ')->title(), 'neutral'];
@endphp

<span {{ $attributes->class(['stamp', 'stamp--'.$tone, 'stamp--large' => $large]) }}>{{ $label }}</span>
