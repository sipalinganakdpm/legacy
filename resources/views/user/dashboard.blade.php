@extends('layouts.user')

@section('title','Dashboard')

@section('content')

<div class="row">

    <div class="col-md-12">

        <div class="card mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="fw-bold">

                            <i class="bi bi-phone"></i>

                            Devices

                        </h3>

                        <small class="text-muted">

                            Kelola perangkat WhatsApp Anda

                        </small>

                    </div>

                    <button class="btn btn-outline-success">

                        <i class="bi bi-arrow-clockwise"></i>

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-md-4">

        <div class="card">

            <div class="card-body stat-card">

                <h6>Total Device</h6>

                <h2 id="total-device"><h2>{{ $total }}</h2></h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card">

            <div class="card-body stat-card">

                <h6>Online</h6>

                <h2 class="text-success"><h2 class="text-success">
    {{ $online }}
</h2></h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card">

            <div class="card-body stat-card">

                <h6>Offline</h6>

                <h2 class="text-danger"><h2 class="text-danger">
    {{ $offline }}
</h2></h2>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-md-6">

        <button
            class="btn btn-success w-100 py-3"
            data-bs-toggle="modal"
            data-bs-target="#scanQRModal">

            <i class="bi bi-qr-code-scan"></i>

            Scan QR

        </button>

    </div>

    <div class="row mt-3">

    <div class="col-md-12">

        <button
            class="btn btn-primary w-100"
            data-bs-toggle="modal"
            data-bs-target="#addDeviceModal">

            <i class="bi bi-plus-circle"></i>

            Tambah Device

        </button>

    </div>

</div>

    <div class="col-md-6">

        <button
            class="btn btn-dark w-100 py-3"
            data-bs-toggle="modal"
            data-bs-target="#pairingModal">

            <i class="bi bi-key"></i>

            Pairing Code

        </button>

    </div>

</div>

<div class="mt-4">

    <input
        class="form-control form-control-lg"
        placeholder="Cari Device">

</div>

<div class="mt-3">

    <button class="btn btn-success btn-sm">

        Semua

    </button>

    <button class="btn btn-outline-success btn-sm">

        Online

    </button>

    <button class="btn btn-outline-danger btn-sm">

        Offline

    </button>

</div>

<div class="card mt-4">

    <div class="card-body text-center p-5">

        <i class="bi bi-phone" style="font-size:70px"></i>

        <h4 class="mt-3">

            @if($devices->count())

<table class="table align-middle">

    <thead>

        <tr>

            <th>Nama Device</th>

            <th>Nomor</th>

            <th>Status</th>

            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

    @foreach($devices as $device)

        <tr>

            <td>{{ $device->device_name }}</td>

            <td>{{ $device->phone_number ?? '-' }}</td>

            <td>

                @if($device->status=='online')

                    <span class="badge bg-success">

                        Online

                    </span>

                @else

                    <span class="badge bg-danger">

                        Offline

                    </span>

                @endif

            </td>

            <td>

                <form
                    action="{{ route('devices.destroy',$device->id) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-sm btn-danger">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@else

<div class="text-center p-5">

    <i class="bi bi-phone" style="font-size:60px"></i>

    <h4 class="mt-3">

        Belum ada Device

    </h4>

    <p>

        Klik Scan QR untuk menambahkan device.

    </p>

</div>

@endif

        </h4>

        <p class="text-muted">

            Klik Scan QR atau Pairing Code untuk menghubungkan WhatsApp.

        </p>

    </div>

</div>

<!-- Modal Scan QR -->
<div class="modal fade" id="scanQRModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('devices.scan') }}" method="POST">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5>Hubungkan WhatsApp</h5>

                    <button class="btn-close"
                            data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama Device</label>

                        <input type="text"
                               name="device_name"
                               class="form-control"
                               placeholder="Contoh : Samsung A55"
                               required>
                    </div>

                    <p class="text-muted">
                        Setelah klik <b>Generate QR</b>, QR Code WhatsApp akan ditampilkan.
                    </p>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">
                        Generate QR
                    </button>

                </div>

            </div>

        </form>
    </div>
</div>

<!-- Modal Pairing -->

<div class="modal fade" id="pairingModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5>Pairing Code</h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <input
                    class="form-control"
                    placeholder="Masukkan Nomor WhatsApp">

                <button class="btn btn-dark w-100 mt-3">

                    Generate Pairing Code

                </button>

            </div>

        </div>

    </div>

</div>

<!-- Modal Tambah Device -->

<div class="modal fade" id="addDeviceModal" tabindex="-1">

    <div class="modal-dialog">

        <form action="{{ route('devices.store') }}" method="POST">

            @csrf

            <div class="modal-content">

                <div class="modal-header">

                    <h5>Tambah Device</h5>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Device
                        </label>

                        <input
                            type="text"
                            name="device_name"
                            class="form-control"
                            placeholder="Contoh : Samsung A55"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        class="btn btn-success">

                        Simpan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
@endsection