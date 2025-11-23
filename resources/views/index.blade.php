@extends('layouts.app')

@section('title', '')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    </nav>
</div>
<!-- End Page Title -->

<section class="section dashboard">
    <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-12">
            <div class="row">
                <!-- Starlink Card -->
                <div class="col-md-4 col-12">
                    <div class="card info-card sales-card">
                        <div class="card-body">
                            <h5 class="card-title">Total Starlink</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-router-fill"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>{{ $totalDevice ?? "0" }} Devices</h6>
                                    <h6>{{ $totalBill ?? "0" }} Account</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Starlink Card -->

                <!-- Users Card -->
                <div class="col-md-4 col-12">
                    <div class="card info-card revenue-card">
                        <div class="card-body">
                            <h5 class="card-title">Total Customer</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>{{ $activeCustomers ?? "0" }} Active</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Users Card -->

                <!-- Payment Due Card -->
                <div class="col-md-4 col-12">
                    <div class="card info-card customers-card">
                        <div class="card-body">
                            <h5 class="card-title">Total Payment Due</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>{{ $paymentDueCount ?? "0" }} Due Soon</h6>
                                    <h6>{{ $expiredCount ?? "0" }} Past Due</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Payment Due Card -->

                <!-- Table Monitoring Starlink -->
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title">
                                Billing Starlink
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            {{-- <th scope="col">Account ID</th> --}}
                                            <th scope="col">Account Code</th>
                                            <th scope="col">Customer</th>
                                            {{-- <th scope="col">Account Bill</th> --}}
                                            <th scope="col">Activation Date</th>
                                            <th scope="col">Expired Date</th>
                                            <th scope="col">Cost</th>
                                            {{-- <th scope="col">Service Type</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($thirdPartyBill as $data)
                                            <tr class="{{ $data->days_left < 7 ? 'table-danger' : '' }}">
                                                <td>{{ $loop->iteration }}</td>
                                                {{-- <td>{{ $data->account_id }}</td> --}}
                                                <td>{{ $data->account_code }}</td>
                                                <td>{{ $data->device?->deviceInstallations?->requestMediaInstallation->request->customer->fullname ?? '-' }}</td>
                                                {{-- <td>
                                                    {{ optional(optional(optional($data->device)->deviceInstallations->first())->requestMediaInstallation->request->customer)->fullname ?? '-' }}
                                                </td> --}}
                                                {{-- <td>{{ $data->account_email }}</td> --}}
                                                {{-- <td>{{ $data->account_bill }}</td> --}}
                                                <td>{{ $data->activation_date ? \Carbon\Carbon::parse($data->activation_date)->format('d-m-Y') : '-' }}</td>
                                                <td>{{ $data->expired_date ? \Carbon\Carbon::parse($data->expired_date)->format('d-m-Y') : '-' }}</td>
                                                <td>{{ isset($data->cost) ? 'Rp ' . number_format($data->cost, 0, ',', '.') : '-' }}</td>
                                                {{-- <td>{{ $data->service }}</td> --}}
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
