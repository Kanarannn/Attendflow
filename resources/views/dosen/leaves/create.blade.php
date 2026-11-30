@extends('layouts.app')

@section('title', 'Pengajuan Izin Baru')

@section('content')
<h1>Ajukan izin/cuti</h1>
<form method="post" action="{{ route('dosen.leaves.store') }}" enctype="multipart/form-data">
    @csrf
    @include('dosen.leaves._form')
    <button type="submit">Kirim ke Kaprodi</button>
</form>
@endsection
