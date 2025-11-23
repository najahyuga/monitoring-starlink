<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta content="width=device-width, initial-scale=1.0" name="viewport" />

		<title>Edit - Installasi Starlink</title>
		<meta content="" name="description" />
		<meta content="" name="keywords" />

		<!-- Favicons -->
        <link href="{{ asset('assets/img/iniceadmin.png') }}" rel="icon">
        <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

		<!-- Google Fonts -->
		<link href="https://fonts.gstatic.com" rel="preconnect" />
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet" />

		<!-- Vendor CSS Files -->
		<link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet"/>
		<link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet"/>
		<link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet" />
		<link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet" />
		<link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet" />
		<link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet" />
		<link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet" />

		<!-- Template Main CSS File -->
		<link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />

        <!-- Include Select2 CSS -->
        <link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet">
	</head>

	<body>
		<!-- ======= Header ======= -->
		<header id="header" class="header fixed-top d-flex align-items-center">
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('index') }}" class="logo d-flex align-items-center">
                    <img src="{{ asset('assets/img/logofibernet.png') }}" alt="fibernet" width="50%" />
                    {{-- <span class="d-none d-lg-block">FIBERNET</span> --}}
                </a>
                <i class="bi bi-list toggle-sidebar-btn"></i>
            </div>
            <!-- End Logo -->

            <nav class="header-nav ms-auto">
                <ul class="d-flex align-items-center">
                    <li class="nav-item dropdown pe-3">
                        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                            {{-- <img src="{{ asset('assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle"/> --}}
                            {{-- <span class="d-none d-md-block dropdown-toggle ps-2">K. Anderson</span> --}}
                            @if (Auth::check())
                                <span class="d-none d-md-block dropdown-toggle ps-2">
                                    {{ Str::title(Auth::user()->username) }}
                                </span>
                            @else
                                <span class="d-none d-md-block dropdown-toggle ps-2">
                                    Guest
                                </span>
                            @endif
                        </a><!-- End Profile Iamge Icon -->

                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                            <li class="dropdown-header">
                                <h6>{{ Str::title(Auth::user()->username) }}</h6>
                                {{-- <span>{{ optional(Auth::user())->roles ?? 'Guest' }}</span> --}}
                            </li>

                            <li>
                                <hr class="dropdown-divider" />
                            </li>

                            <li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                                <button type="button" class="dropdown-item d-flex align-items-center" onclick="confirmLogout()">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Sign Out</span>
                                </button>
                            </li>
                        </ul>
                        <!-- End Profile Dropdown Items -->
                    </li>
                    <!-- End Profile Nav -->
                </ul>
			</nav>
			<!-- End Icons Navigation -->
		</header>
		<!-- End Header -->

		<!-- ======= Sidebar ======= -->
		<aside id="sidebar" class="sidebar">
			<ul class="sidebar-nav" id="sidebar-nav">
				<li class="nav-item">
					<a class="nav-link collapsed" href="{{ route('index') }}">
						<i class="bi bi-grid"></i>
						<span>Dashboard</span>
					</a>
				</li>
				<!-- End Dashboard Nav -->

				<li class="nav-item">
					<a class="nav-link collapsed" href="{{ route('devices.index') }}">
						<i class="bi bi-router-fill"></i>
						<span>Device Starlink</span>
					</a>
				</li>

				<li class="nav-item">
					<a class="nav-link collapsed" href="{{ route('thirdPartyBill.index') }}">
						<i class="bi bi-receipt"></i>
						<span>Billing Device Starlink</span>
					</a>
				</li>

				<li class="nav-item">
					<a class="nav-link " href="{{ route('installationStarlink.index') }}">
						<i class="bi bi-wrench-adjustable-circle"></i>
						<span>Installasi Starlink</span>
					</a>
				</li>

                <li class="nav-item">
                    <a class="nav-link collapsed" href="{{ route('view.export') }}">
                        <i class="bi bi-save"></i>
                        <span>Rekap Data Starlink</span>
                    </a>
                </li>

				<!-- sidebar dropdown -->
				<!-- <li class="nav-item">
					<a class="nav-link collapsed" data-bs-target="#monitoring-nav" data-bs-toggle="collapse" href="#">
						<i class="bi bi-router-fill"></i><span>Monitoring</span><i class="bi bi-chevron-down ms-auto"></i>
					</a>
					<ul id="monitoring-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
						<li>
						<a href="">
							<i class="bi bi-circle"></i><span>Table Monitoring</span>
						</a>
						</li>
					</ul>
				</li> -->
			</ul>
		</aside>
		<!-- End Sidebar-->

		<main id="main" class="main">
            <div class="pagetitle">
                <h1>Dashboard</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('installationStarlink.index') }}">Installasi Starlink</a></li>
                        <li class="breadcrumb-item active">Edit Installasi Starlink</li>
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
                                        <h5 class="card-title">Edit Installasi Starlink</h5>
                                        <form action="{{ route('installationStarlink.update', $data->pk) }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <!-- Account ID Field -->
                                            <div class="form-group mb-3">
                                                <label for="account_id" class="font-weight-bold">Account ID:</label>
                                                <select class="form-control select2 form-control-lg" id="account_code" name="account_code" required>
                                                    <option value="{{ $data->thirdPartyBills->account_code }}" selected>{{ $data->thirdPartyBills->account_id }} ({{ $data->thirdPartyBills->account_code }})</option>
                                                    @foreach($otherAccounts as $bill)
                                                        <option value="{{ $bill->account_code }}">{{ $bill->account_id }} ({{ $bill->account_code }})</option>
                                                    @endforeach
                                                </select>
                                                <small class="form-text text-muted">Pilih Account ID yang relevan.</small>
                                            </div>

                                            @if ($errors->has('account_id'))
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('account_id') }}
                                                </div>
                                            @endif

                                            <!-- Device Serial Number Field -->
                                            <div class="form-group mb-3">
                                                <label for="device_pk" class="font-weight-bold">Device Serial Number:</label>
                                                <select class="form-control select2 form-control-lg" id="device_pk" name="device_pk">
                                                    <option value="{{ $data->pk }}" selected>{{ $data->serial_number_code }} ({{ $data->name }})</option>
                                                    @foreach($activeDevices as $device)
                                                        <option value="{{ $device->pk }}" {{ $data->pk == $device->pk ? 'selected' : '' }}>
                                                            {{ $device->serial_number_code }} ({{ $device->name }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="form-text text-muted">Pilih nomor seri perangkat yang terkait.</small>
                                            </div>

                                            <!-- Status Perangkat -->
                                            <div class="form-group mb-3">
                                                <label for="status">Status Perangkat</label>
                                                <select name="status" id="status" class="form-control">
                                                    <!-- Ambil status perangkat yang sudah dipilih -->
                                                    <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Terpasang</option>
                                                    <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>Belum Terpasang</option>
                                                </select>
                                            </div>

                                            <!-- Customer Field -->
                                            <div class="form-group mb-3">
                                                <label for="customer_pk" class="font-weight-bold">Customer:</label>
                                                <select class="form-control select2 form-control-lg" id="customer_pk" name="customer_pk">
                                                    <option value="{{ $data->deviceInstallations->requestMediaInstallation->request->customer->pk }}" selected>
                                                        {{ $data->deviceInstallations->requestMediaInstallation->request->customer->fullname }}
                                                    </option>
                                                    @foreach($allCustomers as $customer)
                                                        <option value="{{ $customer->pk }}" {{ $data->deviceInstallations->requestMediaInstallation->request->customer->pk == $customer->pk ? 'selected' : '' }}>
                                                            {{ $customer->fullname }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="form-text text-muted">Pilih pelanggan yang sesuai.</small>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="cost">Biaya (Cost)</label>
                                                <input type="text" name="cost" class="form-control" id="cost_display" oninput="formatCost(this)" value="{{ old('cost', number_format($data->thirdPartyBills->cost, 0, ',', '.')) }}">
                                                <input type="hidden" name="cost" id="cost">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="activation_date">Activation Date</label>
                                                <input type="date" name="activation_date" class="form-control" value="{{ old('activation_date', \Carbon\Carbon::parse($data->deviceInstallations->requestMediaInstallation->request->activation_date)->toDateString()) }}">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="expired_date">Expired Date</label>
                                                <input type="date" name="expired_date" class="form-control" value="{{ old('expired_date', \Carbon\Carbon::parse($data->deviceInstallations->requestMediaInstallation->request->expired_date)->toDateString()) }}">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="start_kontrak_starlink">Start Kontrak Starlink</label>
                                                <input type="date" name="start_kontrak_starlink" class="form-control" value="{{ old('start_kontrak_starlink', optional($data->deviceInstallations->requestMediaInstallation->request->customer->pksbhpuso)->start_kontrak_starlink ? \Carbon\Carbon::parse($data->deviceInstallations->requestMediaInstallation->request->customer->pksbhpuso->start_kontrak_starlink)->toDateString() : '') }}">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="end_kontrak_starlink">End Kontrak Starlink</label>
                                                <input type="date" name="end_kontrak_starlink" class="form-control" value="{{ old('start_kontrak_starlink', optional($data->deviceInstallations->requestMediaInstallation->request->customer->pksbhpuso)->start_kontrak_starlink ? \Carbon\Carbon::parse($data->deviceInstallations->requestMediaInstallation->request->customer->pksbhpuso->end_kontrak_starlink)->toDateString() : '') }}">
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="form-group text-center">
                                                <button type="submit" class="btn btn-success btn-lg px-4">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Left side columns -->
                </div>
            </section>
        </main>
        <!-- End #main -->

		<!-- ======= Footer ======= -->
		<footer id="footer" class="footer">
			<div class="copyright">
				&copy; Copyright <strong><span>FIBERNET</span></strong>. All Rights Reserved
			</div>
		</footer>
		<!-- End Footer -->

		<a href="#" class="back-to-top d-flex align-items-center justify-content-center">
			<i class="bi bi-arrow-up-short"></i>
		</a>

		<!-- Vendor JS Files -->
		<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
		<script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
		<script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

		<!-- Template Main JS File -->
		<script src="{{ asset('assets/js/main.js') }}"></script>

        <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

        {{-- sweatalert --}}
        <script src="{{ asset('assets/js/sweetalert2@11.js') }}"></script>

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
                // Inisialisasi Select2 pada elemen dengan class select2
                $('.select2').select2({
                    placeholder: "Pilih Device ID",
                    allowClear: true // Menambahkan tombol clear untuk menghapus pilihan
                });
            });
        </script>

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}'
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '{{ session('error') }}'
                });
            </script>
        @endif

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
	</body>
</html>
