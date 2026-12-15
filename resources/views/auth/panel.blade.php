<!doctype html>
<html lang="id">
<meta charset="utf-8">
<title>{{ $judul }}</title>
<h1>{{ $judul }}</h1>
<p>Halo, {{ auth()->user()->name }}</p>
<form method="post" action="/keluar">
    @csrf
    <button>Keluar</button>
</form>

</html>