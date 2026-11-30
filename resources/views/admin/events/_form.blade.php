<label>Nama <input name="title" value="{{ old('title', $event->title ?? '') }}" required></label>
<label>Deskripsi <textarea name="description">{{ old('description', $event->description ?? '') }}</textarea></label>
<label>Mulai <input type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($event) ? $event->starts_at->format('Y-m-d\TH:i') : '') }}" required></label>
<label>Selesai <input type="datetime-local" name="ends_at" value="{{ old('ends_at', isset($event) ? $event->ends_at->format('Y-m-d\TH:i') : '') }}" required></label>
<label>Lokasi <input name="location" value="{{ old('location', $event->location ?? '') }}"></label>
<label>Status <select name="status" required>@foreach(['scheduled' => 'Dijadwalkan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $event->status ?? 'scheduled') === $value)>{{ $label }}</option>@endforeach</select></label>
