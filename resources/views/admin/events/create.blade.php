@extends('layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')
<h1>Tambah kegiatan</h1>
<form method="post" action="{{ route('admin.events.store') }}">@csrf @include('admin.events._form')<button>Simpan</button></form>
@endsection
