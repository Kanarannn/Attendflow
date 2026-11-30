<label>Judul <input name="title" value="{{ old('title', $announcement->title ?? '') }}" required></label>
<label>Isi <textarea name="body" required>{{ old('body', $announcement->body ?? '') }}</textarea></label>
<label>Waktu terbit <input type="datetime-local" name="published_at" value="{{ old('published_at', isset($announcement) && $announcement->published_at ? $announcement->published_at->format('Y-m-d\TH:i') : '') }}"></label>
<label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published ?? false))> Terbitkan pada halaman publik</label>
