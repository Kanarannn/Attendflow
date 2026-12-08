@extends('layouts.app')

@section('title', 'Ubah Kegiatan')

@section('content')
<header class="page-head">
    <div>
        <h1>Ubah kegiatan</h1>
        <p class="page-meta">
            <span>{{ $event->title }}</span>
            <span class="mono">{{ $event->starts_at->format('d M Y, H:i') }}</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.events.index') }}">Kembali</a>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('admin.events.update', $event) }}">
    @csrf
    @method('put')
    @include('admin.events._form', ['event' => $event])
    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan perubahan</button>
        <a class="btn" href="{{ route('admin.events.index') }}">Batal</a>
    </div>
</form>
@endsection
