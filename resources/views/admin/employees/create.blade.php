@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<header class="console-head">
    <div>
        <h1>Tambah pegawai</h1>
        <p class="console-meta">Akun baru untuk program studi</p>
    </div>
    <div class="console-head-actions">
        <a class="btn" href="{{ route('admin.employees.index') }}">Kembali</a>
    </div>
</header>

<form class="form-sheet" method="post" action="{{ route('admin.employees.store') }}" data-loading-form>
    @csrf
    @include('admin.employees._form')
    <div class="form-actions">
        <button class="btn btn-primary" type="submit" data-loading-label="Menyimpan">Simpan pegawai</button>
        <a class="btn" href="{{ route('admin.employees.index') }}">Batal</a>
    </div>
</form>
@endsection
