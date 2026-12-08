@extends('layouts.app')

@section('title', 'Ubah Pengumuman')

@section('content')
<header class="page-head">
    <div>
        <h1>Ubah pengumuman</h1>
        <p class="page-meta">
            <span>{{ $announcement->title }}</span>
            <span>Status: {{ $announcement->is_published ? 'terbit' : 'draf' }}</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.announcements.index') }}">Kembali</a>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('admin.announcements.update', $announcement) }}">
    @csrf
    @method('put')
    @include('admin.announcements._form', ['announcement' => $announcement])
    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan perubahan</button>
        <a class="btn" href="{{ route('admin.announcements.index') }}">Batal</a>
    </div>
</form>
@endsection
