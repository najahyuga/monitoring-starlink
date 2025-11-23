@extends('layouts.app')

@section('title', 'History Installasi Starlink')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('installationStarlink.index') }}">Installasi Starlink</a></li>
            <li class="breadcrumb-item active">History Installasi Starlink</li>
        </ol>
    </nav>
</div>

<!-- Section Dashboard -->
<section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title">Detail & History Installasi Starlink</h5>
                            <!-- Menampilkan Account ID dan Starlink ID -->
                            <p><strong>Account ID:</strong> {{ $device->thirdPartyBills->account_id }} ({{ $device->thirdPartyBills->account_code }})</p>
                            <p><strong>Starlink ID:</strong> {{ $device->serial_number_code }} ({{ $device->name }})</p>
                            <p><strong>Customer:</strong> {{ $device->deviceInstallations->requestMediaInstallation->request->customer->fullname}}</p>

                            <h3>Customer History</h3>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered align-middle">
                                    <thead class="table-dark text-center">
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Customer</th>
                                            <th scope="col">Activation Date</th>
                                            <th scope="col">Expired Date</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @forelse ($deviceInstallation as $data)
                                            @php
                                                $requestMediaInstallation = optional($data->requestMediaInstallation);
                                                $request = optional($requestMediaInstallation->request);
                                                $customer = optional($request->customer);
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $customer->fullname ?? "-" }}</td>
                                                <td>{{ $request->activation_date ? \Carbon\Carbon::parse($request->activation_date)->format('d-m-Y') : "-" }}</td>
                                                <td>{{ $request->expired_date ? \Carbon\Carbon::parse($request->expired_date)->format('d-m-Y') : "-" }}</td>
                                                <td>
                                                    <span class="badge {{ $data->status ? 'bg-success' : 'bg-danger' }}">
                                                        {{ $data->status ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">
                                                    <div class="alert alert-warning d-flex align-items-center justify-content-center m-0" role="alert">
                                                        <i class="bi bi-exclamation-circle me-2"></i> Data Tidak Ditemukan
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
            </div>
        </div>
    </div>
</section>
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

{{-- sweatalert --}}
<script src="{{ asset('assets/js/sweetalert2@11.js') }}"></script>

{{-- logout --}}
<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Apakah Anda Ingin Keluar?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak',
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika konfirmasi logout berhasil, submit form logout
                document.getElementById('logout-form').submit();
            }
        });
    }
</script>
@endsection
