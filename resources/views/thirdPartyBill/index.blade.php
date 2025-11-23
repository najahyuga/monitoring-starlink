@extends('layouts.app')

@section('title', 'Billing Account Starlink')

@section('content')
<div class="pagetitle">
	<h1>Dashboard</h1>
	<nav>
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
		<li class="breadcrumb-item active">Billing Device Starlink</li>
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
							<div class="d-flex justify-content-between align-items-center mb-3">
								<h5 class="card-title">
									Manage Billing Device Starlink
								</h5>
								{{-- <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#exampleModal" id="create-data"><i class="bi bi-plus-lg pe-2"></i> Create</button> --}}
							</div>

                            <!-- Buttons for Create, Edit, Delete -->
                            @if (in_array('create', session('user_access', [])))
                                <a href="{{ route('thirdPartyBill.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg pe-2"></i>Tambah Data
                                </a>
                            @endif

							<!-- end Modal create dan edit -->

							<!-- Tambahkan tombol create -->
							<!-- <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" id="create-data"><i class="bi bi-plus-lg pe-2"></i>Create</button> -->

                            {{-- start table --}}
							<div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered datatable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            {{-- <th>Account ID</th> --}}
                                            <th>Account Code</th>
                                            {{-- <th>Account Email</th> --}}
                                            {{-- <th>Account Bill</th> --}}
                                            <th>Activation Date</th>
                                            <th>Expired Date</th>
                                            <th>Cost</th>
                                            {{-- <th>Service Type</th> --}}
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($aggregatedBills as $data)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                {{-- <td>{{ $data['account_id'] }}</td> --}}
                                                <td>{{ $data['account_code'] }}</td>
                                                {{-- <td>{{ $data['account_email'] }}</td> --}}
                                                {{-- <td>{{ $data['account_bill'] }}</td> --}}
                                                <td>{{ date('d-m-Y', strtotime($data['activation_date'])) }}</td>
                                                <td>{{ date('d-m-Y', strtotime($data['expired_date'])) }}</td>
                                                <td>{{ $data['total_cost'] }}</td>
                                                {{-- <td>{{ $data['service'] }}</td> --}}
                                                <td class="text-center">
                                                    {{-- <a href="{{ route('thirdPartyBill.edit', $data['account_id']) }}" class="btn btn-sm btn-warning" title="Update">
                                                        <i class="bi bi-pencil-square"></i> Update
                                                    </a> --}}
                                                    <a href="{{ route('thirdPartyBill.show', $data['account_id']) }}" class="btn btn-sm btn-info" title="Detail">
                                                        <i class="bi bi-eye"></i> Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    <div class="alert alert-warning d-flex align-items-center justify-content-center" role="alert">
                                                        <i class="bi bi-exclamation-circle me-2"></i> Data Kosong
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            {{-- end table --}}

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
