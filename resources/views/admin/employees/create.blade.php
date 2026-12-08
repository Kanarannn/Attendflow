@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<header class="page-head">
    <div>
        <h1>Tambah pegawai</h1>
        <p class="page-meta">
            <span>Akun baru untuk program studi</span>
            <span>Data akun dapat diubah setelah disimpan.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.employees.index') }}">Kembali</a>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('admin.employees.store') }}" data-loading-form>
    @csrf
    @include('admin.employees._form')
    <div class="form-actions">
        <button class="btn btn--primary" type="submit" data-loading-label="Menyimpan">Simpan pegawai</button>
        <a class="btn" href="{{ route('admin.employees.index') }}">Batal</a>
    </div>
</form>
@endsection
