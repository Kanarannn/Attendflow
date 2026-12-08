<div class="form-grid">
    <div class="field field--wide">
        <label for="leave_category_id">Kategori izin</label>
        <select id="leave_category_id" name="leave_category_id" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('leave_category_id', $leave->leave_category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="start_date">Tanggal mulai</label>
        <input id="start_date" type="date" name="start_date" value="{{ old('start_date', isset($leave) ? $leave->start_date->format('Y-m-d') : '') }}" required>
    </div>

    <div class="field">
        <label for="end_date">Tanggal selesai</label>
        <input id="end_date" type="date" name="end_date" value="{{ old('end_date', isset($leave) ? $leave->end_date->format('Y-m-d') : '') }}" required>
    </div>

    <div class="field field--wide">
        <label for="reason">Alasan</label>
        <textarea id="reason" name="reason" required>{{ old('reason', $leave->reason ?? '') }}</textarea>
    </div>

    <div class="field field--wide">
        <label for="attachment">Lampiran <span class="field-hint">PDF/JPG/PNG, maksimal 5 MB</span></label>
        <input id="attachment" type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png">
        @if(isset($leave) && $leave->attachment_path)
            <span class="field-hint"><a href="{{ Storage::disk('public')->url($leave->attachment_path) }}" target="_blank" rel="noopener">Lihat lampiran saat ini</a></span>
        @endif
    </div>
</div>

<fieldset>
    <legend>Kegiatan atau kuliah pengganti</legend>
    @php($activity = isset($leave) ? $leave->replacementActivities->first() : null)
    <div class="form-grid">
        <div class="field field--wide">
            <label for="course_name">Nama mata kuliah atau kegiatan</label>
            <input id="course_name" name="replacement_activities[0][course_name]" value="{{ old('replacement_activities.0.course_name', $activity->course_name ?? '') }}" required>
        </div>

        <div class="field">
            <label for="activity_date">Tanggal pengganti</label>
            <input id="activity_date" type="date" name="replacement_activities[0][activity_date]" value="{{ old('replacement_activities.0.activity_date', isset($activity) ? $activity->activity_date->format('Y-m-d') : '') }}" required>
        </div>

        <div class="field">
            <label for="location">Lokasi</label>
            <input id="location" name="replacement_activities[0][location]" value="{{ old('replacement_activities.0.location', $activity->location ?? '') }}">
        </div>

        <div class="field">
            <label for="start_time">Jam mulai</label>
            <input id="start_time" type="time" name="replacement_activities[0][start_time]" value="{{ old('replacement_activities.0.start_time', isset($activity) ? substr($activity->start_time, 0, 5) : '') }}" required>
        </div>

        <div class="field">
            <label for="end_time">Jam selesai</label>
            <input id="end_time" type="time" name="replacement_activities[0][end_time]" value="{{ old('replacement_activities.0.end_time', isset($activity) ? substr($activity->end_time, 0, 5) : '') }}" required>
        </div>

        <div class="field field--wide">
            <label for="activity_notes">Catatan kegiatan</label>
            <textarea id="activity_notes" name="replacement_activities[0][notes]">{{ old('replacement_activities.0.notes', $activity->notes ?? '') }}</textarea>
        </div>
    </div>
</fieldset>
