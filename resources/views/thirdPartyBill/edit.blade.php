@extends('layouts.app')

@section('title', 'Update Billing Account Starlink')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('thirdPartyBill.index') }}">Billing Device</a></li>
            <li class="breadcrumb-item active">Update Billing Device</li>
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
                            <h5 class="card-title">Update Billing Device Starlink</h5>
                            <form action="{{ route('thirdPartyBill.update', $data->pk) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group mb-3">
                                    <label for="account_id">Account ID</label>
                                    <input type="text" name="account_id" class="form-control" value="{{ $data->account_id }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="account_code">Account Code</label>
                                    <input type="text" name="account_code" class="form-control" value="{{ $data->account_code }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="account_email">Account Email</label>
                                    <input type="email" name="account_email" class="form-control" value="{{ $data->account_email }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="account_bill">Account Bill</label>
                                    <input type="text" name="account_bill" class="form-control" value="{{ $data->account_bill }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="activation_date">Activation Date</label>
                                    <input type="date" name="activation_date" class="form-control" value="{{ old('activation_date', \Carbon\Carbon::parse($data->activation_date)->toDateString()) }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="expired_date">Expired Date</label>
                                    <input type="date" name="expired_date" class="form-control" value="{{ old('expired_date', \Carbon\Carbon::parse($data->expired_date)->toDateString()) }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="cost">Cost</label>
                                    <input type="text" name="cost" class="form-control" id="cost" value="{{ old('cost', 'Rp ' . number_format(preg_replace('/[^0-9]/', '', $data->cost), 0, ',', '.')) }}" oninput="formatCost(this)">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="service">Service Type</label>
                                    <input type="text" name="service" class="form-control" value="{{ $data->service }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="device_id">Device ID</label>
                                    <select class="form-control select2" name="device_id[]" multiple="multiple">
                                        <option value="">Pilih Device ID</option>
                                        <option value="{{ $data->device_id }}" selected>
                                            {{ $data->device->serial_number_code }} ({{ $data->device->name }})
                                        </option>

                                        {{-- get data for tb device --}}
                                        @foreach($devices as $device)
                                            <option value="{{ $device->pk }}"
                                                @if(in_array($device->pk, $data->device_ids ?? [])) selected @endif>
                                                {{ $device->serial_number_code }} {{ "($device->name)" }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary">Update Billing</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Left side columns -->
    </div>
</section>
{{-- format cost --}}
<script>
    function formatCost(input) {
        let value = input.value.replace(/\D/g, ''); // Menghapus semua karakter non-digit
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // Menambahkan titik setiap 3 digit
        input.value = 'Rp ' + value; // Menambahkan 'Rp ' di depan nilai
    }
</script>
@endsection
