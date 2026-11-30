@extends('layouts.app')

@section('title', 'Buat Pengumuman')

@section('content')
<h1>Buat pengumuman</h1>
<form method="post" action="{{ route('admin.announcements.store') }}">@csrf @include('admin.announcements._form')<button>Simpan</button></form>
@endsection
