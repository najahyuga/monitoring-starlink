@extends('layouts.app')

@section('title', 'Installasi Starlink')

@section('content')
<div class="pagetitle">
	<h1>Dashboard</h1>
	<nav>
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
		<li class="breadcrumb-item active">Installasi Starlink</li>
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
								Manage Installasi Starlink
							</h5>

							<!-- Tambahkan tombol create -->
                            @if (in_array('create', session('user_access', [])))
                                <a href="{{ route('installationStarlink.create') }}"  class="btn btn-primary">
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
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Account ID</th>
                                            <th scope="col">Starlink ID</th>
                                            <th scope="col">Customer</th>
                                            <th scope="col">Masa Kontrak (Bulan)</th>
                                            <th scope="col">Kontrak Berjalan (Bulan)</th>
                                            <th scope="col">Sisa Masa Kontrak (Bulan)</th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="data-table">
                                        @forelse ($device as $item)
                                            <tr>
                                                <th>{{ $loop->iteration }}</th>
                                                <td>{{ $item->thirdPartyBills->account_id ?? "-"}}({{ $item->thirdPartyBills->account_code ?? "-" }})</td>
                                                <td>{{ $item->serial_number_code ?? "-"}}</td>
                                                <td>{{ $item->deviceInstallations->requestMediaInstallation->request->customer->fullname ?? "-" }}</td>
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
                                                <td>
                                                    @if($canUpdate)
                                                        <a href="{{ route('installationStarlink.edit', $item->pk) }}" class="btn btn-sm btn-warning">Update</a>
                                                    @endif
                                                    <a href="{{ route('installationStarlink.history', $item->pk) }}" class="btn btn-sm btn-info">History</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <div class="alert alert-warning d-flex align-items-center justify-content-center" role="alert">
                                                        <i class="bi bi-exclamation-circle me-2"></i> Data Kosong / Data Installasi Belum di <a href="{{ route('installationStarlink.create') }}"> Buat</a>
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
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

{{-- sweatalert --}}
<script src="{{ asset('assets/js/sweetalert2@11.js') }}"></script>
@endsection
