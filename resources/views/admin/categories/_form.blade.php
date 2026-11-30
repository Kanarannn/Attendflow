<label>Nama <input name="name" value="{{ old('name', $category->name ?? '') }}" required></label>
<label>Deskripsi <textarea name="description">{{ old('description', $category->description ?? '') }}</textarea></label>
<label><input type="checkbox" name="requires_attachment" value="1" @checked(old('requires_attachment', $category->requires_attachment ?? false))> Lampiran wajib</label>
<label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> Aktif</label>
