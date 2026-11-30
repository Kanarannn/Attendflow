@extends('layouts.app')

@section('title', 'Ubah Pegawai')

@section('content')
<h1>Ubah pegawai</h1>
<form method="post" action="{{ route('admin.employees.update', $employee) }}">
    @csrf @method('put')
    @include('admin.employees._form')
    <button type="submit">Simpan perubahan</button>
</form>
@endsection
