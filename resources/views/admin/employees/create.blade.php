@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<h1>Tambah pegawai</h1>
<form method="post" action="{{ route('admin.employees.store') }}">
    @csrf
    @include('admin.employees._form')
    <button type="submit">Simpan</button>
</form>
@endsection
