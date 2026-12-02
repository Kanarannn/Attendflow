@extends('layouts.app')

@section('title', 'Ubah Pegawai')

@section('content')
<header class="console-head">
    <div>
        <h1>Ubah pegawai</h1>
        <p class="console-meta">{{ $employee->name }}</p>
    </div>
    <div class="console-head-actions">
        <a class="btn" href="{{ route('admin.employees.index') }}">Kembali</a>
    </div>
</header>

<form class="form-sheet" method="post" action="{{ route('admin.employees.update', $employee) }}" data-loading-form>
    @csrf
    @method('put')
    @include('admin.employees._form', ['employee' => $employee])
    <div class="form-actions">
        <button class="btn btn-primary" type="submit" data-loading-label="Menyimpan">Simpan perubahan</button>
        <a class="btn" href="{{ route('admin.employees.index') }}">Batal</a>
    </div>
</form>
@endsection
