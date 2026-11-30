@extends('layouts.guest')

@section('title', 'Masuk · AttendFlow')

@section('content')
<h1>Masuk ke AttendFlow</h1>
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ route('login.store') }}">
    @csrf
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" required>
    <p><label><input type="checkbox" name="remember" value="1"> Ingat saya</label></p>
    <button type="submit">Masuk</button>
</form>
@endsection
