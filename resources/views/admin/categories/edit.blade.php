@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
<header class="page-head">
    <div>
        <h1>Ubah kategori izin</h1>
        <p class="page-meta">
            <span>{{ $category->name }}</span>
            <span class="mono">{{ $category->leave_requests_count }} pengajuan memakai kategori ini</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.categories.index') }}">Kembali</a>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('admin.categories.update', $category) }}">
    @csrf
    @method('put')
    @include('admin.categories._form', ['category' => $category])
    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan perubahan</button>
        <a class="btn" href="{{ route('admin.categories.index') }}">Batal</a>
    </div>
</form>
@endsection
