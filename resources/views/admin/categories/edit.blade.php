@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
<h1>Ubah kategori izin</h1>
<form method="post" action="{{ route('admin.categories.update', $category) }}">@csrf @method('put') @include('admin.categories._form')<button>Simpan perubahan</button></form>
@endsection
