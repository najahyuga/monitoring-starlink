@extends('layouts.app')

@section('title', 'Device Starlink')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item active">Device Starlink</li>
        </ol>
    </nav>
</div>
<!-- End Page Dashboard -->

<section class="section dashboard">
    <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-12">
            <div class="row">
                <!-- Table Monitoring Starlink -->
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title">
                                Manage Device Starlink
                            </h5>

                            <!-- Tambahkan tombol create -->
                            @if (in_array('create', session('user_access', [])))
                                <a href="{{ route('devices.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg pe-2"></i>Tambah Data
                                </a>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered datatable">
                                    @php
                                        $userAccess = session('user_access', []);
                                        $canUpdate = in_array('update', $userAccess);
                                        $canDelete = in_array('delete', $userAccess);
                                        $showActionColumn = $canUpdate || $canDelete;
                                    @endphp
                                    <thead class="table-dark">
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Account ID</th>
                                            <th scope="col">Starlink ID</th>
                                            <th scope="col">Serial Number</th>
                                            <th scope="col">SN UTR-211</th>
                                            <th scope="col">Kit Number</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Warehouse Code</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="data-table">
                                        @forelse ($devices as $data)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    {{ $data->thirdpartyBills->account_id ?? "Belum Memiliki Billing Account" }}
                                                </td>
                                                <td>{{ $data->serial_number_code }}</td>
                                                <td>{{ $data->serial_number }}</td>
                                                <td>{{ $data->sn_utr_211 }}</td>
                                                <td>{{ $data->kit_number }}</td>
                                                <td>{{ $data->name }}</td>
                                                <td>{{ $data->warehouse_code }}</td>
                                                <td>
                                                    @if ($canUpdate)
                                                        <!-- Update Button -->
                                                        <a href="{{ route('devices.edit', $data->pk) }}" class="btn btn-sm btn-warning">
                                                            Update
                                                        </a>
                                                    @endif

                                                    <!-- Detail Button -->
                                                    <a href="{{ route('devices.show', $data->pk) }}" class="btn btn-sm btn-primary">
                                                        Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <div class="alert alert-warning d-flex align-items-center justify-content-center" role="alert">
                                                        <i class="bi bi-exclamation-circle me-2"></i> Data Kosong
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Table Monitoring Starlink -->
            </div>
        </div>
        <!-- End Left side columns -->
    </div>
</section>
@endsection
