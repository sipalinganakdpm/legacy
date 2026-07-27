<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body{

            background:#f4f6f9;

        }

        .navbar{

            background:white;

            box-shadow:0 2px 15px rgba(0,0,0,.08);

        }

        .card{

            border:none;

            border-radius:15px;

            box-shadow:0 5px 15px rgba(0,0,0,.08);

        }

        .stat-card{

            text-align:center;

            padding:20px;

        }

        .stat-card h2{

            font-weight:bold;

        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand fw-bold">

<i class="bi bi-whatsapp text-success"></i>

WA Panel

</a>

<div>

<span class="me-3">

{{ Auth::user()->name }}

</span>

<form
action="{{ route('logout') }}"
method="POST"
class="d-inline">

@csrf

<button class="btn btn-danger btn-sm">

Logout

</button>

</form>

</div>

</div>

</nav>

<div class="container mt-4">

@yield('content')

</div>

@stack('scripts')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>