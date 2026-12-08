@extends('layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')
<header class="page-head">
    <div>
        <h1>Tambah kegiatan</h1>
        <p class="page-meta">
            <span>Kegiatan terjadwal tampil di papan informasi publik.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.events.index') }}">Kembali</a>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('admin.events.store') }}">
    @csrf
    @include('admin.events._form')
    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan kegiatan</button>
        <a class="btn" href="{{ route('admin.events.index') }}">Batal</a>
    </div>
</form>
@endsection
