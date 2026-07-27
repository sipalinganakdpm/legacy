@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<div class="row">

    <div class="col-md-4">

        <div class="card text-white bg-primary shadow">

            <div class="card-body">

                <h5>Total User</h5>

                <h1>

                    {{ \App\Models\User::count() }}

                </h1>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card text-white bg-success shadow">

            <div class="card-body">

                <h5>Total Admin</h5>

                <h1>

                    {{ \App\Models\User::where('role','admin')->count() }}

                </h1>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card text-white bg-warning shadow">

            <div class="card-body">

                <h5>Total User Biasa</h5>

                <h1>

                    {{ \App\Models\User::where('role','user')->count() }}

                </h1>

            </div>

        </div>

    </div>

</div>

<div class="card mt-4 shadow">

    <div class="card-body">

        <h4>

            Selamat Datang,

            {{ Auth::user()->name }}

            👋

        </h4>

        <p>

            Anda login sebagai

            <strong>

                Administrator

            </strong>

        </p>

    </div>

</div>

@endsection