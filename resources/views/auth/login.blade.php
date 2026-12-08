@extends('layouts.auth')

@section('content')
<h2>Masuk</h2>
<p>Gunakan akun program studi yang diberikan administrator.</p>

@if($errors->any())
    <p class="notice notice--error" role="alert">{{ $errors->first() }}</p>
@endif

<form method="post" action="{{ route('login.store') }}">
    @csrf
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
    </div>
    <div class="field">
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <label class="check" for="remember">
        <input id="remember" type="checkbox" name="remember" value="1">
        <span>Ingat perangkat ini</span>
    </label>
    <button class="btn btn--primary" type="submit">Masuk ke AttendFlow</button>
</form>

<p class="signin-alt">Lupa kata sandi? Hubungi administrator program studi.</p>
@endsection
