@php($editing = isset($employee))

<fieldset>
    <legend>Identitas pegawai</legend>
    <div class="form-grid">
        <div class="field field--wide">
            <label for="employee-name">Nama lengkap</label>
            <input id="employee-name" name="name" value="{{ old('name', $employee->name ?? '') }}" autocomplete="name" required>
        </div>

        <div class="field field--wide">
            <label for="employee-email">Email akun</label>
            <input id="employee-email" type="email" name="email" value="{{ old('email', $employee->email ?? '') }}" autocomplete="email" required>
        </div>

        <div class="field">
            <label for="employee-number">NIP atau nomor pegawai <span class="field-hint">Opsional</span></label>
            <input id="employee-number" name="employee_number" value="{{ old('employee_number', $employee->employee_number ?? '') }}" autocomplete="off">
        </div>

        <div class="field">
            <label for="employee-department">Program studi atau unit</label>
            <input id="employee-department" name="department" value="{{ old('department', $employee->department ?? '') }}" autocomplete="organization">
        </div>

        <div class="field">
            <label for="employee-phone">Telepon</label>
            <input id="employee-phone" name="phone" value="{{ old('phone', $employee->phone ?? '') }}" autocomplete="tel">
        </div>
    </div>
</fieldset>

<fieldset>
    <legend>Akses dan keamanan</legend>
    <div class="form-grid">
        <div class="field">
            <label for="employee-role">Peran pengguna</label>
            <select id="employee-role" name="role" required>
                @foreach(['dosen' => 'Dosen / tendik', 'kaprodi' => 'Kaprodi', 'admin' => 'Admin'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $employee->role ?? 'dosen') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="employee-password">Kata sandi {{ $editing ? '(kosongkan jika tidak diubah)' : 'awal' }}</label>
            <input id="employee-password" type="password" name="password" minlength="8" autocomplete="new-password" {{ $editing ? '' : 'required' }}>
            <span class="field-hint">Sedikitnya 8 karakter.</span>
        </div>

        <div class="field field--wide">
            <label class="check" for="employee-active">
                <input id="employee-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $employee->is_active ?? true))>
                <span>Akun aktif dan dapat masuk</span>
            </label>
        </div>
    </div>
</fieldset>
