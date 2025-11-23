@extends('layouts.app')

@section('title', 'Detail Billing Account Starlink')

@section('content')
<div class="pagetitle">
	<h1>Dashboard</h1>
	<nav>
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
		<li class="breadcrumb-item active"><a href="{{ route('thirdPartyBill.index') }}">Billing Device Starlink</a></li>
		<li class="breadcrumb-item active">Detail Billing Device Starlink</li>
	</ol>
	</nav>
</div>
<!-- End Page Dashboard -->

<section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <h5 class="card-title mb-4 text-primary">Bill Details</h5>
                            <form id="updateForm" action="{{ route('thirdPartyBill.update', $data[0]->pk) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="hidden" name="pk" id="pk" value="{{ $data[0]->pk ?? '' }}">
                                        <div class="mb-3">
                                            <strong>Account ID:</strong>
                                            <input type="text" name="account_id" id="account_id" class="form-control" value="{{ $data[0]->account_id }}" readonly />
                                        </div>
                                        <div class="mb-3">
                                            <label for="account_code" class="form-label"><strong>Pilih Account Code:</strong></label>
                                            <select id="account_code" name="account_code" class="form-select">
                                                <option selected disabled>-- Pilih Account Code --</option>
                                                @foreach ($account_codes as $code)
                                                    <option value="{{ $code }}">{{ $code }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Input field untuk update Account Code (disembunyikan dulu) -->
                                        {{-- <div class="mb-3" id="updateAccountCodeWrapper" style="display: none;">
                                            <label for="updated_account_code" class="form-label"><strong>Update Account Code (Opsional):</strong></label>
                                            <input type="text" id="account_code" name="account_code" class="form-control" value="{{ $data[0]->account_code }}">
                                        </div> --}}

                                        <div class="mb-3">
                                            <strong>Account Email:</strong>
                                            <input type="email" name="account_email" id="account_email" class="form-control" value="{{ $data[0]->account_email }}" />
                                        </div>
                                        <div class="mb-3">
                                            <strong>Account Bill:</strong>
                                            <input type="text" name="account_bill" id="account_bill" class="form-control" value="{{ $data[0]->account_bill }}" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <strong>Activation Date:</strong>
                                            <span id="activation_date">{{ date('d-m-Y', strtotime($data[0]->activation_date)) }}</span>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Expired Date:</strong>
                                            <span id="expired_date">{{ date('d-m-Y', strtotime($data[0]->expired_date)) }}</span>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Total Cost:</strong>
                                            <span id="total_cost">{{ $total_cost }}</span> <!-- Label untuk tampilan -->
                                            {{-- <input type="text" name="total_cost" id="total_cost" class="form-control" value="{{ $total_cost }}" /> --}}
                                        </div>

                                        <div class="mb-3">
                                            <strong for="service">Service:</strong>
                                            <input type="text" name="service" id="service" class="form-control" value="{{ $data[0]->service ?? 'Tidak Ada Data' }}" />
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $userAccess = session('user_access', []);
                                    $canUpdate = in_array('update', $userAccess);
                                @endphp
                                @if($canUpdate)
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                @endif
                            </form>

                            <h4 class="mt-5 text-secondary">Customer History</h4>
                            <div class="table-responsive">
                                <table id="customer-history" class="table table-striped table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Customer</th>
                                            {{-- <th>Cost</th> --}}
                                            <th>Activation Date</th>
                                            <th>Expired Date</th>
                                            <th>Status</th>
                                            {{-- <th>Aksi</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody id="customer-history-body">
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                <div class="alert alert-warning d-flex align-items-center justify-content-center" role="alert">
                                                    <i class="bi bi-exclamation-circle me-2"></i> Silakan pilih Account Code untuk melihat data.
                                                </div>
                                            </td>
                                        </tr>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Ambil nilai account_id dari elemen dengan ID 'account_id'
        let accountId = document.getElementById('account_id')?.value; // Ambil account_id

        // Ambil elemen tabel tempat history customer akan ditampilkan
        let historyBody = document.getElementById('customer-history-body'); // Pastikan elemen ada

        // Jika account_id tidak ditemukan, tampilkan error di console dan hentikan eksekusi
        if (!accountId) {
            console.error("❌ Error: account_id tidak ditemukan.");
            return;
        }

        // Jika elemen customer-history-body tidak ditemukan, tampilkan error di console dan hentikan eksekusi
        if (!historyBody) {
            console.error("❌ Error: Elemen customer-history-body tidak ditemukan.");
            return;
        }

        // Mengambil data history pelanggan berdasarkan account_id
        fetch(`/customer-history/${accountId}`)
            .then(response => response.json())
            .then(response => {
                let historyBody = document.getElementById('customer-history-body'); // Dapatkan ulang elemen
                historyBody.innerHTML = ''; // Kosongkan tabel sebelum mengisi data baru

                // Jika response gagal atau tidak memiliki data history pelanggan, tampilkan pesan peringatan
                if (!response.success || !Array.isArray(response.customerHistory) || response.customerHistory.length === 0) {
                    historyBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="alert alert-warning d-flex align-items-center justify-content-center" role="alert">
                                    <i class="bi bi-exclamation-circle me-2"></i> Data Kosong / Data Installasi Belum di
                                    <a href="/installationStarlink/create"> Buat</a>
                                </div>
                            </td>
                        </tr>
                    `;
                    return;
                }

                // Jika terdapat data history pelanggan, iterasi dan tampilkan dalam tabel
                response.customerHistory.forEach((history, index) => {
                    let requestMediaInstallation = history.request_media_installation || {};// Ambil data request media installation jika ada
                    let request = requestMediaInstallation.request || {}; // Ambil data request jika ada
                    let customer = request.customer || {}; // Ambil data customer jika ada
                    let device = history.device || {}; // Ambil data device jika ada

                    // Ambil data tagihan pihak ketiga jika tersedia
                    let thirdPartyBill = (device.third_party_bills && device.third_party_bills.length > 0)
                        ? device.third_party_bills[0]
                        : {};

                    // Format cost (biaya) ke dalam format mata uang Rupiah
                    let cost = thirdPartyBill?.cost
                        ? `Rp ${parseInt(thirdPartyBill.cost).toLocaleString('id-ID')}`
                        : 'Rp 0';

                    // Format tanggal aktivasi
                    let activationDate = request.activation_date
                        ? new Date(request.activation_date).toLocaleDateString('id-ID')
                        : '-';
                    // Format tanggal kedaluwarsa
                    let expiredDate = request.expired_date
                        ? new Date(request.expired_date).toLocaleDateString('id-ID')
                        : '-';

                    // Tentukan status pelanggan berdasarkan nilai boolean status
                    let statusClass = history.status ? 'bg-success' : 'bg-danger';
                    let statusText = history.status ? 'Active' : 'Inactive';

                    // Buat elemen tabel untuk menampilkan data
                    let row = `
                        <tr data-account-code="${history.account_code}">
                            <td>${index + 1}</td>
                            <td>${customer.fullname ?? '-'}</td>
                            <td>${activationDate}</td>
                            <td>${expiredDate}</td>
                            <td>
                                <span class="badge ${statusClass}">${statusText}</span>
                            </td>
                        </tr>
                    `;

                    // Tambahkan baris baru ke dalam tabel
                    historyBody.innerHTML += row;
                });
            })
            .catch(error => console.error('❌ Error:', error));
    });
</script>

<script>
    // Mengatur token CSRF untuk setiap permintaan AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Menyembunyikan beberapa input saat halaman dimuat pertama kali
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('account_email').closest('.mb-3').style.display = 'none';
        document.getElementById('account_bill').closest('.mb-3').style.display = 'none';
        document.getElementById('service').closest('.mb-3').style.display = 'none';
    });

    // Mengambil data riwayat pelanggan berdasarkan account_id
    fetch(`/customer-history/{account_id}`)
        .then(response => response.json())
        .then(response => {
            // Jika `success` false atau `customerHistory` tidak ada atau kosong, tampilkan pesan
            if (!response.success || !Array.isArray(response.customerHistory) || response.customerHistory.length === 0) {
                historyBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="alert alert-warning d-flex align-items-center justify-content-center" role="alert">
                                <i class="bi bi-exclamation-circle me-2"></i> Data Kosong / Data Installasi Belum di
                                <a href="/installationStarlink/create"> Buat</a>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            // Jika ada data, looping untuk menampilkan riwayat pelanggan
            // Loop untuk menampilkan riwayat pelanggan
            response.customerHistory.forEach((history, index) => {
                let requestMediaInstallation = history.request_media_installation || {};
                let request = requestMediaInstallation.request || {};
                let customer = request.customer || {};
                let device = history.device || {};
                let thirdPartyBill = (device.third_party_bills && device.third_party_bills.length > 0)
                    ? device.third_party_bills[0]
                    : {};

                // Format biaya dengan format Rupiah
                let cost = thirdPartyBill && thirdPartyBill.cost
                    ? `Rp ${parseInt(thirdPartyBill.cost).toLocaleString('id-ID')}`
                    : 'Rp 0';

                // Menampilkan total biaya di dalam halaman
                document.getElementById('total_cost').textContent = cost;

                // Format tanggal aktivasi dan expired ke format lokal
                let activationDate = request.activation_date
                    ? new Date(request.activation_date).toLocaleDateString('id-ID')
                    : '-';
                let expiredDate = request.expired_date
                    ? new Date(request.expired_date).toLocaleDateString('id-ID')
                    : '-';

                // Menentukan kelas dan teks untuk status pelanggan
                let statusClass = history.status ? 'bg-success' : 'bg-danger';
                let statusText = history.status ? 'Active' : 'Inactive';

                // Menyusun baris tabel dengan informasi pelanggan
                let row = `
                    <tr data-account-code="${history.account_code}">
                        <td>${index + 1}</td>
                        <td>${customer.fullname ?? '-'}</td>
                        <td>${activationDate}</td>
                        <td>${expiredDate}</td>
                        <td>
                            <span class="badge ${statusClass}">
                                ${statusText}
                            </span>
                        </td>
                    </tr>
                `;

                // Menambahkan baris ke dalam tabel riwayat pelanggan
                historyBody.innerHTML += row;
            });
        })
        .catch(error => console.error('❌ Error:', error));

    // Event listener untuk dropdown account_code
    document.getElementById('account_code').addEventListener('change', function () {

        let selectedCode = this.value;

        // Cek apakah selectedCode dipilih
        if (!selectedCode) {
            console.error("❌ Error: Tidak ada account_code yang dipilih.");
            return;
        }

        // Menampilkan kembali field yang sebelumnya disembunyikan setelah pengguna memilih account_code
        document.getElementById('account_email').closest('.mb-3').style.display = 'block';
        document.getElementById('account_bill').closest('.mb-3').style.display = 'block';
        document.getElementById('service').closest('.mb-3').style.display = 'block';
        document.getElementById('total_cost').closest('.mb-3').style.display = 'block';
        // document.getElementById('updateAccountCodeWrapper').closest('.mb-3').style.display = 'block';

        // Hapus data lama sebelum menampilkan data baru
        let historyBody = document.getElementById('customer-history-body');
        historyBody.innerHTML = '';

        // Mengambil data riwayat pelanggan berdasarkan account_code yang dipilih
        fetch(`/device-installations/${selectedCode}`)
        .then(response => response.json())
        .then(response => {
            // Jika `success` false atau `customerHistory` tidak ada atau kosong, tampilkan pesan
            if (!response.success || !Array.isArray(response.customerHistory) || response.customerHistory.length === 0) {
                historyBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="alert alert-warning d-flex align-items-center justify-content-center" role="alert">
                                <i class="bi bi-exclamation-circle me-2"></i> Data Kosong / Data Installasi Belum di
                                <a href="/installationStarlink/create"> Buat</a>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            // Jika ada data, looping untuk menampilkan riwayat pelanggan
            // Loop untuk menampilkan riwayat pelanggan
            response.customerHistory.forEach((history, index) => {
                let requestMediaInstallation = history.request_media_installation || {};
                let request = requestMediaInstallation.request || {};
                let customer = request.customer || {};
                let device = history.device || {};
                let thirdPartyBill = (device.third_party_bills && device.third_party_bills.length > 0)
                    ? device.third_party_bills[0]
                    : {};

                let cost = thirdPartyBill && thirdPartyBill.cost
                    ? `Rp ${parseInt(thirdPartyBill.cost).toLocaleString('id-ID')}`
                    : 'Rp 0';

                document.getElementById('total_cost').textContent = cost;
                let activationDate = request.activation_date
                    ? new Date(request.activation_date).toLocaleDateString('id-ID')
                    : '-';
                let expiredDate = request.expired_date
                    ? new Date(request.expired_date).toLocaleDateString('id-ID')
                    : '-';
                let statusClass = history.status ? 'bg-success' : 'bg-danger';
                let statusText = history.status ? 'Active' : 'Inactive';

                let row = `
                    <tr data-account-code="${history.account_code}">
                        <td>${index + 1}</td>
                        <td>${customer.fullname ?? '-'}</td>
                        <td>${activationDate}</td>
                        <td>${expiredDate}</td>
                        <td>
                            <span class="badge ${statusClass}">
                                ${statusText}
                            </span>
                        </td>
                    </tr>
                `;
                historyBody.innerHTML += row;
                // <td>${cost}</td>
                        // <td>
                        //     <a href="${editUrl}" class="btn btn-sm btn-warning" title="Update">
                        //         <i class="bi bi-pencil-square"></i> Update
                        //     </a>
                        // </td>
            });
        })
        .catch(error => console.error('❌ Error:', error));

        // Mengambil informasi tagihan dari API berdasarkan account_code
        fetch(`/thirdPartyBill/getByAccountCode/${selectedCode}`)
            .then(response => response.json())
            .then(response => {
                // console.log("Respons API:", response); // Debugging: Cek isi response

                if (!response.success) {
                    alert(response.message);
                } else {
                    let data = response.data;

                    // Pastikan elemen `pk` ditemukan sebelum mengupdate nilainya
                    let pkInput = document.getElementById('pk');
                    // Cek apakah input field ada
                    let serviceInput = document.querySelector('input[name="service"]');

                    if (serviceInput) {
                        serviceInput.value = data.service ?? 'Tidak Ada Data';
                    } else {
                        console.error("Input field untuk 'service' tidak ditemukan.");
                    }

                    // Mengupdate nilai input dan label sesuai data yang diambil
                    document.getElementById('total_cost').textContent = data.cost ?? 'Rp 0';
                    // Perbarui input dan label Total Cost
                    // let totalCostFormatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(data.cost ?? 0);
                    document.querySelector('#total_cost_label').textContent = data.cost ?? 'Rp 0';  // Update label
                    document.querySelector('input[name="total_cost"]').value = data.cost ?? 0; // Update input
                    document.querySelector('input[name="account_email"]').value = data.account_email ?? '';
                    document.querySelector('input[name="account_bill"]').value = data.account_bill ?? '';
                    document.querySelector('input[name="activation_date"]').value = data.activation_date ?? '';
                    document.querySelector('input[name="expired_date"]').value = data.expired_date ?? '';
                    // docum.querySelector('input[name="account_code"]').value = data.activation_date ?? '';

                    // Simpan pk ke dalam hidden input agar bisa dikirim saat update
                    document.querySelector('input[name="pk"]').value = data.pk;
                    console.log("PK yang diperbarui:", data.pk);
                }
            })
            .catch(error => console.error('Error:', error));
    });
</script>

@endsection
