@extends('layouts.app')

@section('title', 'Ubah Kegiatan')

@section('content')
<h1>Ubah kegiatan</h1>
<form method="post" action="{{ route('admin.events.update', $event) }}">@csrf @method('put') @include('admin.events._form')<button>Simpan perubahan</button></form>
@endsection
