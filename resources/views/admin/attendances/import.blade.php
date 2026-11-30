@extends('layouts.app')

@section('title', 'Impor Presensi')

@section('content')
<h1>Impor presensi fingerprint</h1>
<p>CSV harus memiliki header: <code>employee_number,attendance_date,check_in,check_out,status</code>. Format tanggal <code>YYYY-MM-DD</code>, waktu <code>HH:MM:SS</code>.</p>
<form method="post" action="{{ route('admin.attendances.store') }}" enctype="multipart/form-data">
    @csrf
    <label for="file">File CSV</label>
    <input id="file" type="file" name="file" accept=".csv,text/csv" required>
    <button type="submit">Impor</button>
</form>
@endsection
