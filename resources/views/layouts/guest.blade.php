<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AttendFlow')</title>
    <style>body{font:16px/1.5 system-ui,sans-serif;max-width:900px;margin:2rem auto;padding:0 1rem;color:#172033}nav{border-bottom:1px solid #ddd;padding-bottom:1rem}a{color:#1456a0}.card{border:1px solid #ddd;padding:1rem;margin:1rem 0}</style>
</head>
<body>
<nav><a href="{{ route('guest.index') }}">AttendFlow · Papan Informasi Program Studi</a> · <a href="{{ route('login') }}">Masuk</a></nav>
<main>@yield('content')</main>
</body>
</html>
