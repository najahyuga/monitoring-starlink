
@extends('layouts.app')

@section('title', 'Create Billing Account Starlink')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('thirdPartyBill.index') }}">Billing Device</a></li>
            <li class="breadcrumb-item active">Create Billing Device</li>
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
                            <h5 class="card-title">Create Billing Device Starlink</h5>
                            <form action="{{ route('thirdPartyBill.store') }}" method="POST">
                                @csrf

                                <div class="form-group mb-3">
                                    <label for="account_id">Account ID</label>
                                    <input type="text" name="account_id" class="form-control @error('account_id') is-invalid @enderror" value="{{ old('account_id') }}">
                                    @error('account_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="account_code">Account Code</label>
                                    <input type="text" name="account_code" class="form-control @error('account_code') is-invalid @enderror" value="{{ old('account_code') }}">
                                    @error('account_code')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="account_email">Account Email</label>
                                    <input type="email" name="account_email" class="form-control @error('account_email') is-invalid @enderror" value="{{ old('account_email') }}">
                                    @error('account_email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="account_bill">Account Bill</label>
                                    <input type="text" name="account_bill" class="form-control @error('account_bill') is-invalid @enderror" value="{{ old('account_bill') }}">
                                    @error('account_bill')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="activation_date">Activation Date</label>
                                    <input type="date" name="activation_date" class="form-control @error('activation_date') is-invalid @enderror" value="{{ old('activation_date') }}">
                                    @error('activation_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="expired_date">Expired Date</label>
                                    <input type="date" name="expired_date" class="form-control @error('expired_date') is-invalid @enderror" value="{{ old('expired_date') }}">
                                    @error('expired_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="service">Service Type</label>
                                    <input type="text" name="service" class="form-control @error('service') is-invalid @enderror" value="{{ old('service') }}">
                                    @error('service')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="device_id">Device ID <span class="text-muted">(Opsional)</span></label>
                                    <select class="form-control select2 @error('device_id') is-invalid @enderror" id="device_id" name="device_id[]" multiple="multiple">
                                        <option value="">Pilih Device ID</option>
                                        @foreach($device as $data)
                                            <option value="{{ $data->pk }}" {{ in_array($data->pk, old('device_id', [])) ? 'selected' : '' }}>
                                                {{ $data->serial_number_code }} {{ "($data->name)" }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Pilih satu atau lebih Device ID. (Opsional)</small>
                                    @error('device_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">Create Billing</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Left side columns -->
    </div>
</section>
<!-- Include jQuery (jika belum ada) -->
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

<!-- Include Select2 JS -->
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script>
    // element select
    $(document).ready(function() {
        // Inisialisasi Select2 pada elemen dengan class select2
        $('.select2').select2({
            placeholder: "Pilih Device ID",
            allowClear: true // Menambahkan tombol clear untuk menghapus pilihan
        });
    });
</script>

{{-- format cost --}}
<script>
    function formatCost(input) {
        let value = input.value.replace(/\D/g, ''); // Menghapus semua karakter non-digit
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // Menambahkan titik setiap 3 digit
        input.value = 'Rp. ' + value; // Memperbarui nilai input
    }
</script>
@endsection
