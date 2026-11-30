@extends('layouts.app')

@section('title', 'Ubah Pengumuman')

@section('content')
<h1>Ubah pengumuman</h1>
<form method="post" action="{{ route('admin.announcements.update', $announcement) }}">@csrf @method('put') @include('admin.announcements._form')<button>Simpan perubahan</button></form>
@endsection
