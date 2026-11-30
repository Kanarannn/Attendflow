<label for="leave_category_id">Kategori izin</label>
<select id="leave_category_id" name="leave_category_id" required>
    <option value="">Pilih kategori</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}" @selected(old('leave_category_id', $leave->leave_category_id ?? '') == $category->id)>{{ $category->name }}</option>
    @endforeach
</select>
<label for="start_date">Tanggal mulai</label>
<input id="start_date" type="date" name="start_date" value="{{ old('start_date', isset($leave) ? $leave->start_date->format('Y-m-d') : '') }}" required>
<label for="end_date">Tanggal selesai</label>
<input id="end_date" type="date" name="end_date" value="{{ old('end_date', isset($leave) ? $leave->end_date->format('Y-m-d') : '') }}" required>
<label for="reason">Alasan</label>
<textarea id="reason" name="reason" required>{{ old('reason', $leave->reason ?? '') }}</textarea>
<label for="attachment">Lampiran (PDF/JPG/PNG, maks. 5 MB)</label>
<input id="attachment" type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png">
@if(isset($leave) && $leave->attachment_path)<p><a href="{{ Storage::disk('public')->url($leave->attachment_path) }}" target="_blank" rel="noopener">Lihat lampiran saat ini</a></p>@endif
<fieldset>
    <legend>Kegiatan/kuliah pengganti</legend>
    @php($activity = isset($leave) ? $leave->replacementActivities->first() : null)
    <label for="course_name">Nama mata kuliah/kegiatan</label>
    <input id="course_name" name="replacement_activities[0][course_name]" value="{{ old('replacement_activities.0.course_name', $activity->course_name ?? '') }}" required>
    <label for="activity_date">Tanggal pengganti</label>
    <input id="activity_date" type="date" name="replacement_activities[0][activity_date]" value="{{ old('replacement_activities.0.activity_date', isset($activity) ? $activity->activity_date->format('Y-m-d') : '') }}" required>
    <label for="start_time">Jam mulai</label>
    <input id="start_time" type="time" name="replacement_activities[0][start_time]" value="{{ old('replacement_activities.0.start_time', isset($activity) ? substr($activity->start_time, 0, 5) : '') }}" required>
    <label for="end_time">Jam selesai</label>
    <input id="end_time" type="time" name="replacement_activities[0][end_time]" value="{{ old('replacement_activities.0.end_time', isset($activity) ? substr($activity->end_time, 0, 5) : '') }}" required>
    <label for="location">Lokasi</label>
    <input id="location" name="replacement_activities[0][location]" value="{{ old('replacement_activities.0.location', $activity->location ?? '') }}">
    <label for="activity_notes">Catatan</label>
    <textarea id="activity_notes" name="replacement_activities[0][notes]">{{ old('replacement_activities.0.notes', $activity->notes ?? '') }}</textarea>
</fieldset>
