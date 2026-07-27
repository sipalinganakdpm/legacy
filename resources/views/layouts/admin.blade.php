<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
        }

        .sidebar{

            width:250px;

            min-height:100vh;

            background:#212529;

            position:fixed;

            left:0;

            top:0;

        }

        .sidebar h3{

            color:white;

            text-align:center;

            padding:20px;

            border-bottom:1px solid #444;

        }

        .sidebar a{

            display:block;

            color:white;

            text-decoration:none;

            padding:15px 20px;

        }

        .sidebar a:hover{

            background:#0d6efd;

        }

        .content{

            margin-left:250px;

            padding:30px;

        }

        .topbar{

            background:white;

            padding:15px;

            border-radius:10px;

            box-shadow:0 0 10px rgba(0,0,0,.1);

            margin-bottom:20px;

        }

    </style>

</head>

<body>

<div class="sidebar">

<h3>

Laravel Admin

</h3>

<a href="{{ route('admin.dashboard') }}">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<a href="{{ route('admin.users') }}">

<i class="bi bi-people"></i>

Kelola User

</a>

<form action="{{ route('logout') }}" method="POST">

@csrf

<button
class="btn btn-danger w-100 rounded-0">

Logout

</button>

</form>

</div>

<div class="content">

<div class="topbar">

<h4>

@yield('title')

</h4>

</div>

@yield('content')

</div>

</body>

</html>