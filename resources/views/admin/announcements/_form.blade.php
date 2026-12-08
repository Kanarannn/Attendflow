<div class="form-grid">
    <div class="field field--wide">
        <label for="announcement-title">Judul</label>
        <input id="announcement-title" name="title" value="{{ old('title', $announcement->title ?? '') }}" required>
    </div>

    <div class="field field--wide">
        <label for="announcement-body">Isi pengumuman</label>
        <textarea id="announcement-body" name="body" required>{{ old('body', $announcement->body ?? '') }}</textarea>
    </div>

    <div class="field">
        <label for="announcement-published">Waktu terbit</label>
        <input id="announcement-published" type="datetime-local" name="published_at" value="{{ old('published_at', isset($announcement) && $announcement->published_at ? $announcement->published_at->format('Y-m-d\TH:i') : '') }}">
    </div>

    <div class="field">
        <label class="check" for="announcement-visible">
            <input id="announcement-visible" type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published ?? false))>
            <span>Terbitkan di papan informasi publik</span>
        </label>
    </div>
</div>
