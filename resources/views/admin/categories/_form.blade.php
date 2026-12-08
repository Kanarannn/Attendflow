<div class="form-grid">
    <div class="field field--wide">
        <label for="category-name">Nama kategori</label>
        <input id="category-name" name="name" value="{{ old('name', $category->name ?? '') }}" required>
    </div>

    <div class="field field--wide">
        <label for="category-description">Deskripsi</label>
        <textarea id="category-description" name="description">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="field field--wide">
        <label class="check" for="category-attachment">
            <input id="category-attachment" type="checkbox" name="requires_attachment" value="1" @checked(old('requires_attachment', $category->requires_attachment ?? false))>
            <span>Lampiran wajib untuk kategori ini</span>
        </label>
        <label class="check" for="category-active">
            <input id="category-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
            <span>Kategori aktif dan dapat dipilih dosen</span>
        </label>
    </div>
</div>
