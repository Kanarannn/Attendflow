<div class="form-grid">
    <div class="field field--wide">
        <label for="event-title">Nama kegiatan</label>
        <input id="event-title" name="title" value="{{ old('title', $event->title ?? '') }}" required>
    </div>

    <div class="field field--wide">
        <label for="event-description">Deskripsi</label>
        <textarea id="event-description" name="description">{{ old('description', $event->description ?? '') }}</textarea>
    </div>

    <div class="field">
        <label for="event-starts">Mulai</label>
        <input id="event-starts" type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($event) ? $event->starts_at->format('Y-m-d\TH:i') : '') }}" required>
    </div>

    <div class="field">
        <label for="event-ends">Selesai</label>
        <input id="event-ends" type="datetime-local" name="ends_at" value="{{ old('ends_at', isset($event) ? $event->ends_at->format('Y-m-d\TH:i') : '') }}" required>
    </div>

    <div class="field">
        <label for="event-location">Lokasi</label>
        <input id="event-location" name="location" value="{{ old('location', $event->location ?? '') }}">
    </div>

    <div class="field">
        <label for="event-status">Status</label>
        <select id="event-status" name="status" required>
            @foreach(['scheduled' => 'Dijadwalkan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $event->status ?? 'scheduled') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
