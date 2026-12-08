@extends('layouts.app')

@section('title', 'Buat Pengumuman')

@section('content')
<header class="page-head">
    <div>
        <h1>Buat pengumuman</h1>
        <p class="page-meta">
            <span>Pengumuman terbit tampil di papan informasi publik.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.announcements.index') }}">Kembali</a>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('admin.announcements.store') }}">
    @csrf
    @include('admin.announcements._form')
    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan pengumuman</button>
        <a class="btn" href="{{ route('admin.announcements.index') }}">Batal</a>
    </div>
</form>
@endsection
