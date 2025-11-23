@extends('layouts.app')

@section('title', 'Rekap Data Starlink Monitoring Starlink')

@section('content')<!DOCTYPE html>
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

                <!-- Table Monitoring Starlink -->
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title">
                                Rekap Data Starlink
                            </h5>

                            <!-- Tambahkan tombol create -->
                            {{-- @if (in_array('create', session('user_access', []))) --}}
                                <a href="{{ route('export') }}"  class="btn btn-primary">
                                    <i class="bi bi-file-earmark-arrow-down pe-2"></i>Export Data
                                </a>
                            {{-- @endif --}}

                            <div class="table-responsive">
                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Account ID</th>
                                            <th scope="col">Account Code</th>
                                            <th scope="col">Account Login</th>
                                            <th scope="col">Account Bill</th>
                                            <th scope="col">Activation Date</th>
                                            <th scope="col">Expired Date</th>
                                            <th scope="col">Cost</th>
                                            <th scope="col">Service Type</th>
                                            {{-- <th scope="col">Device Title</th> --}}
                                            {{-- <th scope="col">Device Serial Number</th> --}}
                                            <th scope="col">Customer Name</th>
                                            {{-- <th scope="col">Customer Address</th> --}}
                                            <th scope="col">Masa Kontrak (Bulan)</th>
                                            <th scope="col">Kontrak Berjalan (Bulan)</th>
                                            <th scope="col">Sisa Masa Kontrak (Bulan)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>

                                                <!-- ThirdPartyBill Information -->
                                                <td>{{ optional($item->thirdPartyBills)->account_id ?? '-' }}</td>
                                                <td>{{ optional($item->thirdPartyBills)->account_code ?? '-' }}</td>
                                                <td>{{ optional($item->thirdPartyBills)->account_email ?? '-' }}</td>
                                                <td>{{ optional($item->thirdPartyBills)->account_bill ?? '-' }}</td>

                                                <!-- Handling Date Format -->
                                                <td>
                                                    {{ optional($item->thirdPartyBills)->activation_date ? \Carbon\Carbon::parse($item->thirdPartyBills->activation_date)->format('Y-m-d') : '-' }}
                                                </td>
                                                <td>
                                                    {{ optional($item->thirdPartyBills)->expired_date ? \Carbon\Carbon::parse($item->thirdPartyBills->expired_date)->format('Y-m-d') : '-' }}
                                                </td>

                                                {{-- <td>{{ optional($item->thirdPartyBills)->cost ?? '-' }}</td> --}}
                                                <td>{{ optional($item->thirdPartyBills)->cost ? 'Rp ' . number_format($item->thirdPartyBills->cost, 0, ',', '.') : '-' }}</td>
                                                <td>{{ optional($item->thirdPartyBills)->service ?? '-' }}</td>

                                                <!-- Device Information -->
                                                {{-- <td>{{ optional($item->device)->title ?? '-' }}</td> --}}
                                                {{-- <td>{{ optional($item->device)->serial_number ?? '-' }}</td> --}}

                                                <!-- Customer Information -->
                                                <td>{{ $item->deviceInstallations->requestMediaInstallation->request->customer->fullname ?? "-" }}</td>
                                                {{-- <td>{{ $item->deviceInstallations->requestMediaInstallation->request->customer->address ?? "-" }}</td> --}}
                                                @php
                                                    $contract = optional(optional(optional($item->deviceInstallations)->requestMediaInstallation)->request)->customer->pksbhpuso;
                                                    $start = optional($contract)->start_kontrak_starlink ? \Carbon\Carbon::parse($contract->start_kontrak_starlink) : null;
                                                    $end = optional($contract)->end_kontrak_starlink ? \Carbon\Carbon::parse($contract->end_kontrak_starlink) : null;
                                                    $now = \Carbon\Carbon::now();

                                                    // Hitung total durasi kontrak
                                                    $durasi = ($start && $end) ? $start->diffInMonths($end) : null;

                                                    // Hitung durasi terpakai
                                                    $durasi_terpakai = ($start) ? $start->diffInMonths($now) : null;

                                                    // Hitung sisa durasi kontrak
                                                    $sisa_durasi = ($durasi !== null && $durasi_terpakai !== null) ? max(0, $durasi - $durasi_terpakai) : null;
                                                @endphp
                                                <td>
                                                    {{ $durasi ? round($durasi) . ' bulan' : '-' }}
                                                </td>
                                                <td>
                                                    {{ $durasi_terpakai ? round($durasi_terpakai) . ' bulan' : '-' }}
                                                </td>
                                                <td>
                                                    {{ $sisa_durasi ? round($sisa_durasi) . ' bulan' : '-' }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="13" class="text-center">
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
