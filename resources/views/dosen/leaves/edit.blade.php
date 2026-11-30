@extends('layouts.app')

@section('title', 'Ubah Pengajuan')

@section('content')
<h1>Ubah pengajuan izin</h1>
<form method="post" action="{{ route('dosen.leaves.update', $leave) }}" enctype="multipart/form-data">
    @csrf @method('put')
    @include('dosen.leaves._form', ['leave' => $leave])
    <button type="submit">Simpan perubahan</button>
</form>
@endsection
