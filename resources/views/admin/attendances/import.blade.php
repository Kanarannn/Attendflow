@extends('layouts.app')

@section('title', 'Impor Presensi')

@section('content')
<header class="page-head">
    <div>
        <h1>Impor presensi fingerprint</h1>
        <p class="page-meta">
            <span>Berkas CSV dari mesin fingerprint</span>
            <span>Setiap baris dicocokkan dengan nomor pegawai.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.attendances.index') }}">Kembali</a>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('admin.attendances.store') }}" enctype="multipart/form-data">
    @csrf
    <p class="form-note">
        Berkas harus memakai header <code>employee_number,attendance_date,check_in,check_out,status</code>.
        Format tanggal <code>YYYY-MM-DD</code>, waktu <code>HH:MM:SS</code>, dan status salah satu dari
        <code>hadir</code>, <code>terlambat</code>, <code>izin</code>, <code>sakit</code>, <code>alpa</code>.
    </p>

    <div class="field">
        <label for="file">Berkas CSV</label>
        <input id="file" type="file" name="file" accept=".csv,text/csv" required>
        <span class="field-hint">Maksimal 10 MB. Baris yang gagal divalidasi membatalkan seluruh impor.</span>
    </div>

    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Impor berkas</button>
        <a class="btn" href="{{ route('admin.attendances.index') }}">Batal</a>
    </div>
</form>
@endsection
