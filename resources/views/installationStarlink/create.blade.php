@extends('layouts.app')

@section('title', 'Create Installasi Starlink')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('installationStarlink.index') }}">Installasi Starlink</a></li>
            <li class="breadcrumb-item active">Create Installasi Starlink</li>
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
                            <h5 class="card-title">Create Installasi Starlink</h5>
                            <form action="{{ route('installationStarlink.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="account_id" class="font-weight-bold">Account ID:</label>
                                    <select class="form-control select2" id="account_code" name="account_code" required>
                                        <option value="">Pilih Account ID</option>
                                        @foreach($thirdPartyBill as $thirdParty)
                                            <option value="{{ $thirdParty->account_code }}">
                                                {{ $thirdParty->account_id }} ({{ $thirdParty->account_code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('account_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Pilih Account ID yang relevan.</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="device_pk" class="font-weight-bold">Device Serial Number:</label>
                                    <select class="form-control select2 form-control" id="device_pk" name="device_pk" required>
                                        <option value="">Pilih Perangkat</option>
                                        @foreach($devices as $device)
                                            <option value="{{ $device->pk }}">{{ $device->serial_number_code }} ({{ $device->name }})</option>
                                        @endforeach
                                    </select>
                                    @error('device_pk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Pilih perangkat yang sesuai.</small>
                                </div>

                                {{-- <div class="form-group">
                                    <label for="customer_pk" class="font-weight-bold">Customer:</label>
                                    <select class="form-control select2 form-control" id="customer_pk" name="customer_pk" required>
                                        <option value="">Pilih Pelanggan</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->pk }}">{{ $customer->firstname }} {{ $customer->lastname }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Pilih pelanggan yang relevan.</small>
                                </div> --}}

                                <div class="form-group mb-3">
                                    <label for="customer_pk" class="font-weight-bold">Customer:</label>
                                    <select class="form-control select2 form-control" id="customer_pk" name="customer_pk" required>
                                        <option value="">Pilih Pelanggan</option>
                                        <option value="new">Tambah Customer Baru</option> <!-- Pilihan untuk menambah customer baru -->
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->pk }}">{{ $customer->fullname }}</option>
                                        @endforeach
                                    </select>
                                    @error('customer_pk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Pilih pelanggan yang relevan, atau pilih 'Tambah Customer Baru'.</small>
                                </div>

                                <!-- Form untuk menambah customer baru jika dipilih -->
                                <div id="new-customer-fields" style="display: none;">
                                    <div class="form-group mb-3">
                                        <label for="new_fullname" class="font-weight-bold">Fullname:</label>
                                        {{-- <input type="text" class="form-control" id="new_fullname" name="new_fullname"> --}}
                                        <input type="text" class="form-control @error('new_fullname') is-invalid @enderror" id="new_fullname" name="new_fullname" value="{{ old('new_fullname') }}">
                                        @error('new_fullname')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- <div class="form-group">
                                        <label for="new_lastname" class="font-weight-bold">Lastname:</label>
                                        <input type="text" class="form-control" id="new_lastname" name="new_lastname" required>
                                    </div> --}}
                                </div>

                                <div class="form-group mb-3">
                                    <label for="cost_display" class="font-weight-bold">Cost:</label>
                                    <input type="text" name="cost_display" class="form-control @error('cost') is-invalid @enderror" id="cost_display" oninput="formatCost(this)" value="{{ old('cost_display') }}">
                                    <input type="hidden" name="cost" id="cost">
                                    <small class="form-text text-muted">Masukkan biaya yang relevan untuk pemasangan.</small>
                                    @error('cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="activation_date">Tanggal Aktivasi Installasi Mulai</label>
                                    <input type="date" name="activation_date" class="form-control @error('activation_date') is-invalid @enderror" value="{{ old('activation_date') }}">
                                    @error('activation_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="expired_date">Tanggal Aktivasi Installasi Selesai</label>
                                    <input type="date" name="expired_date" class="form-control @error('expired_date') is-invalid @enderror" value="{{ old('expired_date') }}">
                                    @error('expired_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="start_kontrak_starlink" class="font-weight-bold">Tanggal Mulai Kontrak Starlink:</label>
                                    <input type="date" name="start_kontrak_starlink" class="form-control @error('start_kontrak_starlink') is-invalid @enderror" value="{{ old('start_kontrak_starlink') }}">
                                    @error('start_kontrak_starlink')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="end_kontrak_starlink" class="font-weight-bold">Tanggal Akhir Kontrak Starlink:</label>
                                    <input type="date" name="end_kontrak_starlink" class="form-control @error('end_kontrak_starlink') is-invalid @enderror" value="{{ old('end_kontrak_starlink') }}">
                                    @error('end_kontrak_starlink')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg">Create</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Left side columns -->
    </div>
</section>
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

<!-- Include Select2 JS -->
<script src="{{ asset('assets/js/select2.min.js') }}"></script>

{{-- format cost --}}
<script>
    function formatCost(input) {
        // Hapus semua karakter non-digit
        let value = input.value.replace(/\D/g, '');

        // Simpan nilai tanpa format ke input hidden
        document.getElementById('cost').value = value;

        // Format nilai untuk ditampilkan (tambahkan titik setiap 3 digit)
        let formattedValue = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        // Tambahkan "Rp." ke nilai yang diformat
        input.value = 'Rp. ' + formattedValue;
    }
</script>

<script>
    $(document).ready(function() {
        $('#customer_pk').on('change', function() {
            var value = $(this).val();
            if (value === 'new') {
                $('#new-customer-fields').show();
            } else {
                $('#new-customer-fields').hide();
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const customerSelect = document.getElementById('customer_pk');
        const newCustomerFields = document.getElementById('new-customer-fields');

        // Cek apakah event listener aktif
        customerSelect.addEventListener('change', function() {
            console.log("Customer dropdown changed:", customerSelect.value);  // Debug log
            if (customerSelect.value === 'new') {
                newCustomerFields.style.display = 'block';  // Menampilkan input customer baru
            } else {
                newCustomerFields.style.display = 'none';   // Menyembunyikan input customer baru
            }
        });
    });
</script>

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
