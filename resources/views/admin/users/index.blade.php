@extends('layouts.admin')

@section('title','Manajemen User')

@section('content')
<head>

    <meta charset="UTF-8">

    <title>Manajemen User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Manajemen User</h2>

        <div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">

                Dashboard

            </a>

            <a href="{{ route('admin.users.create') }}" class="btn btn-success">

                + Tambah User

            </a>

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                <tr>

                    <th>ID</th>

                    <th>Nama</th>

                    <th>Email</th>

                    <th>Role</th>

                    <th width="200">Aksi</th>

                </tr>

                </thead>

                <tbody>

                @forelse($users as $user)

                    <tr>

                        <td>{{ $user->id }}</td>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        <td>

                            @if($user->role=='admin')

                                <span class="badge bg-danger">

                                    Admin

                                </span>

                            @else

                                <span class="badge bg-primary">

                                    User

                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('admin.users.edit',$user->id) }}" class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form action="{{ route('admin.users.delete',$user->id) }}" method="POST" style="display:inline;">

                                @csrf

                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"

                                    onclick="return confirm('Yakin ingin menghapus user?')">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            Tidak ada data.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

            <div class="mt-3">

                {{ $users->links() }}

            </div>

        </div>

    </div>

</div>

@endsection