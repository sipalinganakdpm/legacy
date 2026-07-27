<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .login-box{
            width:400px;
            margin:auto;
            margin-top:80px;
        }

        .card{
            border:none;
            border-radius:15px;
        }

        .card-header{
            background:#0d6efd;
            color:white;
            font-size:25px;
            text-align:center;
            border-radius:15px 15px 0 0 !important;
        }
    </style>

</head>
<body>

<div class="login-box">

<div class="card shadow">

<div class="card-header">

Login

</div>

<div class="card-body">

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
{{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('login') }}">

@csrf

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

<div class="d-grid">

<button class="btn btn-primary">

Login

</button>

</div>

</form>

<hr>

<div class="text-center">

Belum punya akun?

<a href="{{ route('register') }}">

Daftar

</a>

</div>

</div>

</div>

</div>

</body>
</html>