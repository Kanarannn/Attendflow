@extends('layouts.app')

@section('title', 'Pengajuan Izin Baru')

@section('content')
<header class="page-head">
    <div>
        <h1>Ajukan izin atau cuti</h1>
        <p class="page-meta">
            <span>Pengajuan dikirim ke Kaprodi untuk diputuskan.</span>
            <span>Sertakan kegiatan pengganti agar perkuliahan tetap tercatat.</span>
        </p>
    </div>
</header>

<form class="sheet" method="post" action="{{ route('dosen.leaves.store') }}" enctype="multipart/form-data">
    @csrf
    @include('dosen.leaves._form')
    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Kirim ke Kaprodi</button>
        <a class="btn" href="{{ route('dosen.leaves.index') }}">Batal</a>
    </div>
</form>
@endsection
