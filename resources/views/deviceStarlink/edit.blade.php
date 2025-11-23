@extends('layouts.app')

@section('title', 'Update Device Starlink')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('devices.index') }}">Device Starlink</a></li>
            <li class="breadcrumb-item active">Edit Device</li>
        </ol>
    </nav>
</div>
<!-- End Page Dashboard -->

<section class="section dashboard">
    <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-12">
            <div class="row">
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title">Edit Device Starlink</h5>
                            <form action="{{ route('devices.update', $device->pk) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group mb-3">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ $device->title }}" readonly disabled>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="serial_number_code">Serial Number Code</label>
                                    <input type="text" name="serial_number_code" class="form-control" value="{{ $device->serial_number_code }}" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="serial_number">Serial Number</label>
                                    <input type="text" name="serial_number" class="form-control" value="{{ $device->serial_number }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="sn_utr_211">SN UTR 211</label>
                                    <input type="text" name="sn_utr_211" class="form-control" value="{{ $device->sn_utr_211 }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="kit_number">Kit Number</label>
                                    <input type="text" name="kit_number" class="form-control" value="{{ $device->kit_number }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ $device->name }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="warehouse_code">Warehouse Code</label>
                                    <input type="text" name="warehouse_code" class="form-control" value="{{ $device->warehouse_code }}">
                                </div>
                                <button type="submit" class="btn btn-primary">Update Device</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Left side columns -->
    </div>
</section>
@endsection
