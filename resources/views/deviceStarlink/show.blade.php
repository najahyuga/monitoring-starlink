@extends('layouts.app')

@section('title', 'Detail Device Starlink')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('devices.index') }}">Device Starlink</a></li>
            <li class="breadcrumb-item active">Device Detail</li>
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
                            <h5 class="card-title">Device Starlink Details</h5>
                            <div class="mb-3">
                                <strong>Title:</strong> {{ $device->title }}
                            </div>
                            <div class="mb-3">
                                <strong>Serial Number Code:</strong> {{ $device->serial_number_code }}
                            </div>
                            <div class="mb-3">
                                <strong>Serial Number:</strong> {{ $device->serial_number }}
                            </div>
                            <div class="mb-3">
                                <strong>SN UTR 211:</strong> {{ $device->sn_utr_211 }}
                            </div>
                            <div class="mb-3">
                                <strong>Kit Number:</strong> {{ $device->kit_number }}
                            </div>
                            <div class="mb-3">
                                <strong>Name:</strong> {{ $device->name }}
                            </div>
                            <div class="mb-3">
                                <strong>Warehouse Code:</strong> {{ $device->warehouse_code }}
                            </div>
                            <div class="mb-3">
                                <strong>Created At:</strong> {{ $device->created_at }}
                            </div>
                            <div class="mb-3">
                                <strong>Updated At:</strong> {{ $device->updated_at }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Left side columns -->
    </div>
</section>
@endsection
