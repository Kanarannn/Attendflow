<label>Nama <input name="name" value="{{ old('name', $employee->name ?? '') }}" required></label>
<label>Email <input type="email" name="email" value="{{ old('email', $employee->email ?? '') }}" required></label>
<label>NIP/Nomor pegawai <input name="employee_number" value="{{ old('employee_number', $employee->employee_number ?? '') }}"></label>
<label>Peran
    <select name="role" required>
        @foreach(['dosen' => 'Dosen/Tendik', 'kaprodi' => 'Kaprodi', 'admin' => 'Admin'] as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $employee->role ?? 'dosen') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</label>
<label>Program studi/unit <input name="department" value="{{ old('department', $employee->department ?? '') }}"></label>
<label>Telepon <input name="phone" value="{{ old('phone', $employee->phone ?? '') }}"></label>
<label>Kata sandi {{ isset($employee) ? '(kosongkan jika tidak diubah)' : '' }} <input type="password" name="password" {{ isset($employee) ? '' : 'required' }} minlength="8"></label>
<label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $employee->is_active ?? true))> Akun aktif</label>
