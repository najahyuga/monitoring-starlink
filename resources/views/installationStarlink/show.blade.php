<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta content="width=device-width, initial-scale=1.0" name="viewport" />

		<title>Dashboard - NiceAdmin Bootstrap Template</title>
		<meta content="" name="description" />
		<meta content="" name="keywords" />

		<!-- Favicons -->
		<link href="{{ asset('assets/img/iniceadmin.png') }}" rel="icon" />
		<link href="{{ asset('assets/img/logoiconFibernet.png') }}" rel="icon-Fibernet" />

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

		<!-- =======================================================
		* Template Name: NiceAdmin
		* Updated: Mar 12 2024 with Bootstrap v5.3.3
		* Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
		* Author: BootstrapMade.com
		* License: https://bootstrapmade.com/license/
		======================================================== -->
	</head>

	<body>
		<!-- ======= Header ======= -->
		<header id="header" class="header fixed-top d-flex align-items-center">
			<div class="d-flex align-items-center justify-content-between">
				<a href="{{ route('index') }}" class="logo d-flex align-items-center">
				<img src="{{ asset('assets/img/iniceadmin.png') }}" alt="" />
				<span class="d-none d-lg-block">NiceAdmin</span>
				</a>
				<i class="bi bi-list toggle-sidebar-btn"></i>
			</div>
			<!-- End Logo -->

			<nav class="header-nav ms-auto">
				<ul class="d-flex align-items-center">
				<li class="nav-item dropdown pe-3">
					<a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
						<img src="{{ asset('assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle"/>
						<span class="d-none d-md-block dropdown-toggle ps-2">K. Anderson</span>
					</a><!-- End Profile Iamge Icon -->

					<ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
					<li class="dropdown-header">
						<h6>Kevin Anderson</h6>
						<span>Web Designer</span>
					</li>

					<li>
						<hr class="dropdown-divider" />
					</li>

					<li>
						<a class="dropdown-item d-flex align-items-center" href="#">
						<i class="bi bi-box-arrow-right"></i>
						<span>Sign Out</span>
						</a>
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
					<a class="nav-link " href="{{ route('installationStarlink.index') }}">
						<i class="bi bi-wrench-adjustable-circle"></i>
						<span>Installasi Starlink</span>
					</a>
				</li>

				<li class="nav-item">
					<a class="nav-link collapsed" href="{{ route('thirdPartyBill.index') }}">
						<i class="bi bi-receipt"></i>
						<span>Billing Device Starlink</span>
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
                        <li class="breadcrumb-item"><a href="index">Home</a></li>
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
                                        <div class="form-group">
                                            <label for="account_id">Account ID:</label>
                                            <input type="text" class="form-control" id="account_id" value="{{ $thirdPartyBill->account_id }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="device_serial_number">Device Serial Number:</label>
                                            <input type="text" class="form-control" id="device_serial_number" value="{{ $thirdPartyBill->device->serial_number_code }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="customer_name">Customer:</label>
                                            <input type="text" class="form-control" id="customer_name" value="{{ $thirdPartyBill->customer->firstname }} {{ $thirdPartyBill->customer->lastname }}" readonly>
                                        </div>

                                        <a href="{{ route('installationStarlink.index') }}" class="btn btn-secondary">Back</a>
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
				&copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
			</div>
			<div class="credits">
				<!-- All the links in the footer should remain intact. -->
				<!-- You can delete the links only if you purchased the pro version. -->
				<!-- Licensing information: https://bootstrapmade.com/license/ -->
				<!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
				Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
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

		<!-- load script js -->
		<script src="{{ asset('assets/js/script.js') }}"></script>

        {{-- sweatalert --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

	</body>
</html>
