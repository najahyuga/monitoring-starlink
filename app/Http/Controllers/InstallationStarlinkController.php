<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Device;
use App\Models\DeviceInstallation;
use App\Models\Pksbhpuso;
use App\Models\Request as ModelsRequest;
use App\Models\RequestMediaInstallation;
use App\Models\ThirdPartyBill;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InstallationStarlinkController extends Controller
{
    /**
     * Menampilkan halaman installation starlink.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        try {
            $device = Device::where('status', true)
                ->where('title', 'STARLINK')
                ->with([
                    'deviceInstallations' => function ($query) {
                        $query->where('status', true) // Hanya ambil yang statusnya true
                            ->with(['requestMediaInstallation' => function ($q) {
                                $q->where('status', true)
                                    ->with(['request' => function ($r) {
                                        $r->where('status', true)
                                            ->with(['customer' => function ($c) {
                                                $c->with('pksbhpuso')->with('requests');
                                            }]);
                                    }]);
                            }]);
                    }
                ])
                ->orderBy('pk', 'desc')
                ->get();
            // Hitung durasi kontrak per customer
            foreach ($device as $d) {
                foreach ($d->deviceInstallations ?? [] as $installation) {
                    // Pastikan $installation adalah objek dan bukan boolean/null
                    if (!is_object($installation)) {
                        continue; // Skip ke iterasi berikutnya jika bukan objek
                    }

                    $requestMediaInstallation = optional($installation)->requestMediaInstallation;
                    $request = optional($requestMediaInstallation)->request;
                    $customer = optional($request)->customer;

                    if ($customer) {
                        $contract = optional($customer)->pksbhpuso;

                        // Hitung total durasi kontrak
                        if ($contract && $contract->start_kontrak_starlink && $contract->end_kontrak_starlink) {
                            $start = Carbon::parse($contract->start_kontrak_starlink);
                            $end = Carbon::parse($contract->end_kontrak_starlink);
                            $now = Carbon::now();

                            // Hitung total durasi kontrak
                            $customer->durasi_kontrak = round($start->diffInMonths($end), 0);

                            // Hitung durasi kontrak yang telah terpakai
                            $used_duration = $start->diffInMonths($now);

                            // Hitung sisa durasi kontrak (pastikan tidak negatif)
                            $remaining_duration = max(0, $customer->durasi_kontrak - $used_duration);

                            $customer->durasi_terpakai = $used_duration;
                            $customer->sisa_durasi_kontrak = $remaining_duration;
                        } else {
                            $customer->durasi_kontrak = null;
                            $customer->durasi_terpakai = null;
                            $customer->sisa_durasi_kontrak = null;
                        }
                    }
                }
            }
            return view('installationStarlink.index', compact('device'));
        } catch (Exception $e) {
            Log::error('Error fetching data:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Error fetching data: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $thirdPartyBill = ThirdPartyBill::where('account_id', 'like', '%ACC%')->get(); // Mengambil semua data third party
            $devices = Device::where('status', false)->where('title', 'STARLINK')->get(); // Mengambil semua data perangkat
            $customers = Customer::all(); // Mengambil semua data customer
            return view('installationStarlink.create', compact('thirdPartyBill', 'devices', 'customers'));
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching data: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validasi input dari form
            $request->validate([
                'account_id'                => 'nullable|exists:thirdparty_bills,account_id',  // Validasi Account ID
                'account_code'              => 'nullable|exists:thirdparty_bills,account_code',
                'device_pk'                 => 'required|exists:device,pk',  // Validasi Device
                'customer_pk'               => 'required',  // Validasi Customer
                'new_fullname'              => 'required_if:customer_pk,new',  // Validasi fullname jika tambah customer baru
                'cost'                      => 'required|numeric',  // Validasi cost
                'activation_date'           => 'required|date',  // Validasi activation_date
                'expired_date'              => 'required|date',  // Validasi expired_date
                'start_kontrak_starlink'    => 'required|date',
                'end_kontrak_starlink'      => 'required|date',
            ], [
                'device_pk.required'                    => 'Perangkat harus dipilih.',
                'device_pk.exists'                      => 'Perangkat tidak valid.',
                'customer_pk.required'                  => 'Customer harus dipilih.',
                'new_fullname.required_if'              => 'Nama lengkap diperlukan jika menambah customer baru.',
                'new_fullname.string'                   => 'Nama lengkap harus berupa teks.',
                'new_fullname.max'                      => 'Nama lengkap tidak boleh lebih dari 255 karakter.',
                'cost.required'                         => 'Biaya harus diisi.',
                'cost.numeric'                          => 'Biaya harus berupa angka.',
                'cost.min'                              => 'Biaya tidak boleh kurang dari 0.',
                'activation_date.required'              => 'Tanggal aktivasi harus diisi.',
                'activation_date.date'                  => 'Tanggal aktivasi tidak valid.',
                'activation_date.after_or_equal'        => 'Tanggal aktivasi tidak boleh sebelum hari ini.',
                'expired_date.required'                 => 'Tanggal berakhir harus diisi.',
                'expired_date.date'                     => 'Tanggal berakhir tidak valid.',
                'expired_date.after'                    => 'Tanggal berakhir harus setelah tanggal aktivasi.',
                'start_kontrak_starlink.required'       => 'Tanggal mulai kontrak harus diisi.',
                'start_kontrak_starlink.date'           => 'Tanggal mulai kontrak tidak valid.',
                'start_kontrak_starlink.after_or_equal' => 'Tanggal mulai kontrak harus sama atau setelah tanggal aktivasi.',
                'end_kontrak_starlink.required'         => 'Tanggal akhir kontrak harus diisi.',
                'end_kontrak_starlink.date'             => 'Tanggal akhir kontrak tidak valid.',
                'end_kontrak_starlink.after'            => 'Tanggal akhir kontrak harus setelah tanggal mulai kontrak.',
            ]);

            // dd($request->all());

            // Cek apakah memilih "Tambah Customer Baru"
            if ($request->customer_pk == 'new') {
                // Buat customer baru
                $customer = new Customer();
                $customer->fullname = $request->new_fullname;
                $customer->save();
                $customer_pk = $customer->pk;  // Ambil pk customer yang baru dibuat
            } else {
                // Jika memilih customer yang ada, validasi customer_pk dan ambil data customer
                $customer_pk = $request->customer_pk;  // Menggunakan customer_pk yang ada dari form
                $customer = Customer::findOrFail($customer_pk);  // Mengambil customer berdasarkan pk yang valid
            }

            // Cari Device berdasarkan pk dan status false
            $device = Device::where('pk', $request->device_pk)->where('status', false)->firstOrFail();

            // Cek jika device ditemukan dan statusnya false
            if (!$device) {
                return back()->with('error', 'Device tidak ditemukan atau sudah terpasang.');
            }

            // Membuat entri baru di tabel request, ambil model Request as ModelsRequest
            $newRequest = new ModelsRequest();
            $newRequest->customer_id = $customer_pk;  // Menghubungkan customer_id dengan customer baru atau yang ada
            $newRequest->status = true;  // Atur status sesuai kebutuhan
            $newRequest->activation_date = $request->activation_date;  // Ambil activation_date dari form
            $newRequest->expired_date = $request->expired_date;  // Ambil expired_date dari form
            $newRequest->save();  // Menyimpan data ke tabel request

            // Menyimpan data ke tabel Pksbhpuso
            $pksbhpuso = new Pksbhpuso();
            $pksbhpuso->customer_id = $customer_pk;
            $pksbhpuso->start_kontrak_starlink = $request->start_kontrak_starlink;
            $pksbhpuso->end_kontrak_starlink = $request->end_kontrak_starlink;
            $pksbhpuso->save();

            // Membuat entri di tabel request_media_installation
            $requestMediaInstallation = new RequestMediaInstallation();
            $requestMediaInstallation->request_id = $newRequest->pk;  // Menggunakan request_id yang baru saja disimpan
            $requestMediaInstallation->media_installation_id = 2;  // Menggunakan ID media_installation yang telah ditentukan
            // $requestMediaInstallation->device_id = $device->pk;  // Menghubungkan dengan device yang telah dipilih
            $requestMediaInstallation->status = true;  // Atur status sesuai kebutuhan
            $requestMediaInstallation->save();  // Menyimpan data ke tabel request_media_installation

            // Membuat entri di tabel device_installation
            $deviceInstallation = new DeviceInstallation();
            $deviceInstallation->request_media_installation_id = $requestMediaInstallation->pk;  // Menghubungkan dengan request_media_installation yang baru saja disimpan
            $deviceInstallation->device_id = $device->pk;  // Menghubungkan dengan device yang telah dipilih
            $deviceInstallation->status = true;  // Atur status sesuai kebutuhan
            $deviceInstallation->save();  // Menyimpan data ke tabel device_installation

            // Mengupdate status perangkat menjadi true (terpasang)
            $device->status = true;
            $device->save();  // Menyimpan perubahan status device menjadi terpasang

            // 1. Update entri yang ada di tabel thirdparty_bills berdasarkan account_id where('account_id', $request->account_id)->
            $existingThirdPartyBill = ThirdPartyBill::where('account_code', $request->account_code)->first();

            if ($existingThirdPartyBill) {
                // Update data yang ada dengan informasi baru yang diterima dari form
                $existingThirdPartyBill->cost = $request->cost;  // Mengupdate cost sesuai input form
                $existingThirdPartyBill->device_id = $device->pk;  // Mengupdate device_id sesuai perangkat yang dipilih
                $existingThirdPartyBill->activation_date = $request->activation_date;  // Mengupdate activation_date sesuai input form
                $existingThirdPartyBill->expired_date = $request->expired_date;  // Mengupdate expired_date sesuai input form
                $existingThirdPartyBill->save();  // Menyimpan perubahan ke tabel thirdparty_bills
            } else {
                return back()->with('error', 'Account ID tidak ditemukan di database.');
            }


            // Redirect dengan sukses
            return redirect()->route('installationStarlink.index')
                ->with('success', 'Data berhasil diproses.');
        } catch (Exception $e) {
            Log::error("Error saving data: " . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengambil data.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($pk)
    {
        try {
            $data = ThirdPartyBill::with('device.deviceInstallations.requestMediaInstallation.request.customer')
                ->where('account_id', 'like', '%ACC%')
                ->findOrFail($pk);
            return view('installationStarlink.show', compact('data'));
        } catch (Exception $e) {
            Log::error('Error fetching data:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Error fetching data: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($pk)
    {
        try {
            $data = Device::with([
                'deviceInstallations' => function ($query) {
                    $query->where('status', true) // Hanya ambil instalasi yang aktif
                        ->with(['requestMediaInstallation' => function ($q) {
                            $q->where('status', true)
                                ->with(['request' => function ($r) {
                                    $r->where('status', true)
                                        ->with(['customer' => function ($c) {
                                            $c->with('pksbhpuso');
                                        }]);
                                }]);
                        }]);
                },
                'thirdPartyBills' => function ($query) {
                    $query->where('account_id', 'like', '%ACC%')->latest('pk'); // Ambil data terbaru berdasarkan primary key
                }
            ])
                ->where('title', 'STARLINK')
                ->findOrFail($pk);
            // dd($data->thirdPartyBills);
            // Memuat daftar perangkat yang memiliki status aktif
            $activeDevices = Device::where('status', false)->where('title', 'STARLINK')->get();

            // Mengambil semua data customer tanpa filter status
            $allCustomers = Customer::all();

            // Mengambil semua ThirdPartyBill selain yang sudah dipilih
            $otherAccounts = ThirdPartyBill::where('account_id', '!=', $data->account_id)->where('account_id', 'like', '%ACC%')->get();

            return view('installationStarlink.edit', compact('data', 'activeDevices', 'allCustomers', 'otherAccounts'));
        } catch (Exception $e) {
            Log::error('Error fetching data:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Error fetching data: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $pk)
    {
        try {
            // Validasi input dari form
            $request->validate([
                'account_id'        => 'nullable|exists:thirdparty_bills,account_id',  // Validasi Account ID
                'account_code'      => 'required|exists:thirdparty_bills,account_code',
                'device_pk'         => 'nullable|exists:device,pk',  // Device PK bersifat opsional
                'customer_pk'       => 'required|exists:customer,pk',  // Validasi Customer
                'status'            => 'nullable|in:0,1', // Validasi status perangkat (0 atau 1)
                'activation_date'   => 'nullable|date',  // Validasi tanggal aktivasi
                'expired_date'      => 'nullable|date',  // Validasi tanggal kedaluwarsa
                'cost'              => 'nullable|numeric',  // Validasi cost
            ]);

            $device = Device::where('title', 'STARLINK')->findOrFail($pk);

            // Ambil status terbaru (jika tidak diubah, gunakan status lama)
            $statusDevice = $request->input('status', $device->status);
            $device->status = $statusDevice;
            $device->save();

            // Jika status device berubah menjadi false (tidak aktif), atur expired_date ke sekarang
            if ($statusDevice == false) {
                $latestRequest = ModelsRequest::where('customer_id', $request->customer_pk)->latest()->first();

                if ($latestRequest) {
                    $latestRequest->expired_date = now();
                    $latestRequest->save();
                }
            } else {
                // Jika status device tetap sama, gunakan tanggal sebelumnya
                $latestRequest = ModelsRequest::where('customer_id', $request->customer_pk)->latest()->first();

                if ($latestRequest) {
                    $latestRequest->expired_date = $request->expired_date ?? $latestRequest->expired_date;
                    $latestRequest->save();
                }
            }

            // Jika hanya cost yang diupdate, tidak perlu membuat entri baru di model lain
            $existingThirdPartyBill = ThirdPartyBill::where('account_code', $request->account_code)->latest('pk')->first();
            // Update cost jika berubah, tanpa membuat entri baru
            if ($existingThirdPartyBill && $existingThirdPartyBill->cost != $request->cost) {
                $existingThirdPartyBill->cost = $request->cost ?? $existingThirdPartyBill->cost;
                $existingThirdPartyBill->save();
            }

            // **Update activation_date dan expired_date di ThirdPartyBill**
            if ($existingThirdPartyBill) {
                if (!is_null($request->activation_date)) {
                    $existingThirdPartyBill->activation_date = $request->activation_date ?? $existingThirdPartyBill->activation_date;
                }
                if (!is_null($request->expired_date)) {
                    $existingThirdPartyBill->expired_date = $request->expired_date ?? $existingThirdPartyBill->expired_date;
                }
                $existingThirdPartyBill->save();
            }


            // Start this code is unused and no longer needed in the current implementation.
            // if ($existingThirdPartyBill && $existingThirdPartyBill->cost != $request->cost) {
            //     ThirdPartyBill::create([
            //         'account_id'    => $existingThirdPartyBill->account_id,
            //         'account_code'  => $existingThirdPartyBill->account_code,
            //         'account_email' => $existingThirdPartyBill->account_email,
            //         'account_bill'  => $existingThirdPartyBill->account_bill,
            //         'cost'          => $request->cost ?? $existingThirdPartyBill->cost,
            //         'service'       => $existingThirdPartyBill->service,
            //         'device_id'     => $device->pk,
            //     ]);
            // } elseif ($existingThirdPartyBill->cost != $request->cost) {
            //     // Jika hanya cost yang berubah, buat entri baru dengan cost yang diupdate
            //     ThirdPartyBill::create([
            //         'account_id'    => $existingThirdPartyBill->account_id,
            //         'account_code'  => $existingThirdPartyBill->account_code,
            //         'account_email' => $existingThirdPartyBill->account_email,
            //         'account_bill'  => $existingThirdPartyBill->account_bill,
            //         'cost'          => $request->cost,
            //         'service'       => $existingThirdPartyBill->service,
            //         'device_id'     => $device->pk,
            //     ]);
            // }
            // End this code is unused and no longer needed in the current implementation.

            // **Set status sebelumnya menjadi false**
            // Ambil semua DeviceInstallation terkait dengan device
            $deviceInstallations = $device->deviceInstallations()->get();

            // Pastikan ada data sebelum melakukan update
            if ($deviceInstallations->isNotEmpty()) {
                foreach ($deviceInstallations as $deviceInstallation) {
                    // Update status deviceInstallation menjadi false
                    $deviceInstallation->status = false;
                    $deviceInstallation->save();

                    // Pastikan requestMediaInstallation tersedia sebelum mengaksesnya
                    if ($deviceInstallation->requestMediaInstallation) {
                        $deviceInstallation->requestMediaInstallation->status = false;
                        $deviceInstallation->requestMediaInstallation->save();

                        // Pastikan request tersedia sebelum mengaksesnya
                        if ($deviceInstallation->requestMediaInstallation->request) {
                            $deviceInstallation->requestMediaInstallation->request->status = false;
                            $deviceInstallation->requestMediaInstallation->request->save();
                        }
                    }
                }
            }

            if ($statusDevice == true) {
                // Ambil customer berdasarkan pk
                $customer = Customer::findOrFail($request->customer_pk);

                // **Buat Request baru**
                $newRequestData = ModelsRequest::create([
                    'customer_id'     => $customer->pk,
                    'status'          => true,
                    'activation_date' => $request->activation_date,
                    'expired_date'    => $request->expired_date ?? now(),
                ]);

                // **Buat Request Media Installation baru**
                $newRequestMediaInstallation = RequestMediaInstallation::create([
                    'request_id'            => $newRequestData->pk,
                    'media_installation_id' => 2,
                    'status'                => true,
                ]);

                // **Buat Device Installation baru**
                DeviceInstallation::create([
                    'request_media_installation_id' => $newRequestMediaInstallation->pk,
                    'device_id'                     => $device->pk,
                    'status'                        => true,
                ]);

                // **Buat PKSBHPUSO baru**
                Pksbhpuso::create([
                    'customer_id' => $customer->pk,
                    'start_kontrak_starlink' => $request->start_kontrak_starlink,
                    'end_kontrak_starlink' => $request->end_kontrak_starlink,
                ]);
            }

            return redirect()->route('installationStarlink.index')
                ->with('success', 'Data berhasil diperbarui.');
        } catch (Exception $e) {
            Log::error("Error updating ThirdPartyBill with pk: {$pk}. Error: " . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan halaman History Installasi Starlink
     */
    public function showHistory($pk)
    {
        try {
            $device = Device::findOrFail($pk);
            $deviceInstallation = DeviceInstallation::with('requestMediaInstallation.request.customer')->where('device_id', $pk)->get()->sortByDesc('pk');
            // dd($device);

            // Kembali ke view dengan data yang relevan
            return view('installationStarlink.historyInstallasiStarlink', compact('device', 'deviceInstallation'));
        } catch (Exception $e) {
            Log::error("Error fetching history: " . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengambil data history.');
        }
    }
}
