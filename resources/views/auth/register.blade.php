<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.register-box{

width:450px;

margin:auto;

margin-top:40px;

}

.card{

border:none;

border-radius:15px;

}

.card-header{

background:#198754;

color:white;

font-size:25px;

text-align:center;

border-radius:15px 15px 0 0 !important;

}

</style>

</head>
<body>

<div class="register-box">

<div class="card shadow">

<div class="card-header">

Register

</div>

<div class="card-body">

@if($errors->any())

<div class="alert alert-danger">

{{ $errors->first() }}

</div>

@endif

<form action="{{ route('register') }}" method="POST">

@csrf

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Konfirmasi Password</label>

<input
type="password"
name="password_confirmation"
class="form-control"
required>

</div>

<div class="d-grid">

<button class="btn btn-success">

Daftar

</button>

</div>

</form>

<hr>

<div class="text-center">

Sudah punya akun?

<a href="{{ route('login') }}">

Login

</a>

</div>

</div>

</div>

</div>

</body>
</html>