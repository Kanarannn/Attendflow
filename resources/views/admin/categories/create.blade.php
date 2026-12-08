@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<header class="page-head">
    <div>
        <h1>Tambah kategori izin</h1>
        <p class="page-meta">
            <span>Kategori menentukan lampiran dan pilihan saat pengajuan.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.categories.index') }}">Kembali</a>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('admin.categories.store') }}">
    @csrf
    @include('admin.categories._form')
    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan kategori</button>
        <a class="btn" href="{{ route('admin.categories.index') }}">Batal</a>
    </div>
</form>
@endsection
