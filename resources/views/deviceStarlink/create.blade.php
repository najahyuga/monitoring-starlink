@extends('layouts.app')

@section('title', 'Create Device Starlink')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('devices.index') }}">Device Starlink</a></li>
            <li class="breadcrumb-item active">Create Device</li>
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
                            <h5 class="card-title">Create Device Starlink</h5>
                            <form action="{{ route('devices.store') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" class="form-control" required value="STARLINK" readonly disabled>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="account_id">Account ID</label>
                                    <select class="form-control select2 form-control" id="account_id" name="account_id">
                                        <option value="">Pilih Account ID</option>
                                        @foreach($thirdPartyBill as $thirdParty)
                                            <option value="{{ $thirdParty->account_id }}">{{ $thirdParty->account_id }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Pilih Account ID yang relevan.</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="serial_number_code">Serial Number Code</label>
                                    <input type="text" name="serial_number_code" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="serial_number">Serial Number</label>
                                    <input type="text" name="serial_number" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="sn_utr_211">SN UTR 211</label>
                                    <input type="text" name="sn_utr_211" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="kit_number">Kit Number</label>
                                    <input type="text" name="kit_number" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="warehouse_code">Warehouse Code</label>
                                    <input type="text" name="warehouse_code" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-primary">Create Device</button>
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
@endsection

