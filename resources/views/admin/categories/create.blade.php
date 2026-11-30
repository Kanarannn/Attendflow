@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<h1>Tambah kategori izin</h1>
<form method="post" action="{{ route('admin.categories.store') }}">@csrf @include('admin.categories._form')<button>Simpan</button></form>
@endsection
