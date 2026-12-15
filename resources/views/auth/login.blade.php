<!doctype html>
<html lang="id">
<meta charset="utf-8">
<title>Masuk RentCar</title>
<h1>RentCar</h1>
@if ($errors->any())
<p role="alert">{{ $errors->first() }}</p>
@endif
<h2>Masuk</h2>
<form method="post" action="/login">
    @csrf
    <label>Email <input type="email" name="email" required></label>
    <label>Sandi <input type="password" name="password" required></label>
    <button>Masuk</button>
</form>
<h2>Daftar sebagai pelanggan</h2>
<form method="post" action="/daftar">
    @csrf
    <label>Nama <input name="name" required></label>
    <label>Email <input type="email" name="email" required></label>
    <label>Sandi <input type="password" name="password"
            minlength="8" required></label>
    <label>Ulangi sandi <input type="password"
            name="password_confirmation" required></label>
    <button>Daftar</button>
</form>

</html>