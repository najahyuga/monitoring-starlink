<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Device;
use App\Models\DeviceInstallation;
use App\Models\ThirdPartyBill;
use Doctrine\DBAL\Schema\Index;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ThirdPartyBillController extends Controller
{
    /**
     * getDataThirdPartyBill to view in dashboard
     *
     * @param  mixed $request
     * @return void
     */
    public function getDataThirdPartyBill(Request $request)
    {
        try {
            $totalUsers = Customer::count();
            $totalDevice = Device::where('title', 'STARLINK')->count();
            $totalBill = ThirdPartyBill::where('account_id', 'like', '%ACC%')->count();
            // $thirdPartyBill = ThirdPartyBill::all();
            $thirdPartyBill = ThirdPartyBill::with([
                'device.deviceInstallations' => function ($query) {
                    $query->where('status', true)
                        ->with(['requestMediaInstallation' => function ($q) {
                            $q->where('status', true)
                                ->with(['request' => function ($r) {
                                    $r->where('status', true)
                                        ->with(['customer']);
                                }]);
                        }]);
                }
            ])
            // ->whereHas('device', function ($query) {
            //     $query->where('status', true)
            //         ->whereHas('deviceInstallations', function ($q) {
            //             $q->where('status', true)
            //                 ->whereHas('requestMediaInstallation', function ($r) {
            //                     $r->where('status', true)
            //                         ->whereHas('request', function ($s) {
            //                             $s->where('status', true);
            //                         });
            //                 });
            //         });
            // })
            ->where('account_id', 'like', '%ACC%')
            ->get();

            // Menghitung jumlah customer aktif dengan beberapa kondisi
            $activeCustomers = Customer::whereHas('requests', function ($query) {
                $query->where('status', true)  // Pastikan request aktif
                    ->whereHas('requestMediaInstallations', function ($query) {
                        $query->where('status', true)  // Pastikan request_media_installation aktif
                            ->whereHas('deviceInstallations', function ($query) {
                                $query->whereHas('device', function ($query) {
                                    $query->where('status', true)->where('title', 'STARLINK'); // Pastikan device aktif
                                });
                            });
                    });
            })->count();  // Menghitung total customer aktif

            $now = \Carbon\Carbon::now();
            $h7Date = $now->copy()->addDays(7); // Tanggal H+7 dari sekarang
            $m7Date = $now->copy()->subDays(7); // H-7 (Sudah lewat 7 hari)

            // Hitung jumlah data tagihan yang akan jatuh tempo
            $paymentDueCount = $thirdPartyBill->filter(function ($data) use ($now, $h7Date) {
                if (!$data->expired_date || is_null($data->device_id)) {
                    return false;
                }
                $expiredDate = \Carbon\Carbon::parse($data->expired_date);
                return $expiredDate->between($now, $h7Date);
            })->count();

            // Hitung jumlah tagihan yang sudah lewat jatuh tempo (Expired)
            $expiredCount = $thirdPartyBill->filter(function ($data) use ($now, $m7Date) {
                if (!$data->expired_date || is_null($data->device_id)) return false;
                $expiredDate = \Carbon\Carbon::parse($data->expired_date);
                return $expiredDate->lessThan($now, $m7Date); // expired_date < H (sudah jatuh tempo)
            })->count();

            // Tambahkan logika untuk menghitung selisih hari dan memberikan urutan berdasarkan kedaluwarsa
            $thirdPartyBill = $thirdPartyBill->map(function ($data) {
                // Menghitung tanggal kedaluwarsa dengan Carbon
                $expiredDate = \Carbon\Carbon::parse($data->expired_date);
                $now = \Carbon\Carbon::now();

                // Menghitung perbedaan hari
                $daysLeft = $expiredDate->diffInDays($now, true); //  agar bisa menghasilkan angka negatif jika sudah lewat

                // Menambahkan kolom 'days_left' pada setiap item
                $data->days_left = $daysLeft;

                return $data;
            });

            // Urutkan data berdasarkan 'days_left' sehingga yang kedaluwarsa dalam waktu 7 hari muncul pertama
            $thirdPartyBill = $thirdPartyBill->sortBy(function ($data) {
                if ($data->days_left <= 0) {
                    return abs($data->days_left) + 10000; // Jika kedaluwarsa, urutkan pertama
                } elseif ($data->days_left <= 7) {
                    return $data->days_left;
                } else {
                    return $data->days_left; // Jika belum kedaluwarsa, urutkan kedua
                }
                // if ($data->days_left < 0) {
                //     return -9999 + $data->days_left; // Pastikan yang sudah expired urutan paling atas
                // } elseif ($data->days_left >= 0 && $data->days_left <= 7) {
                //     return $data->days_left; // Urutkan dari yang paling dekat kedaluwarsa
                // } else {
                //     return 9999 + $data->days_left; // Paling bawah untuk yang masih jauh dari expired
                // }
                // return $data->days_left;
            });

            return view('index', compact('thirdPartyBill', 'totalUsers', 'totalDevice', 'totalBill', 'activeCustomers', 'paymentDueCount', 'expiredCount'));
        } catch (Exception $e) {
            Log::error('Error fetching data:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Error fetching data: ' . $e->getMessage());
        }
    }

    /**
     * index to view in index ThirdPartyBill menu
     *
     * @return void
     */
    public function index()
    {
        try {
            // Ambil semua data billing
            $thirdPartyBill = ThirdPartyBill::where('account_id', 'like', '%ACC%')->orderBy('pk', 'desc')->get();

            // Kelompokkan berdasarkan account_id dan jumlahkan biaya
            $aggregatedBills = $thirdPartyBill->groupBy('account_id')->map(function ($group) {
                $totalCost = $group->sum(function ($item) {
                    // Menghilangkan format Rp dan mengubah menjadi integer untuk dijumlahkan
                    return (int) str_replace(['Rp', '.', ' '], '', $item->cost);
                });

                // Ambil data pertama untuk account_code, account_email, dll.
                $firstItem = $group->first();
                return [
                    'account_id' => $firstItem->account_id,
                    'account_code' => $firstItem->account_code,
                    'account_email' => $firstItem->account_email,
                    'account_bill' => $firstItem->account_bill,
                    'activation_date' => $firstItem->activation_date,
                    'expired_date' => $firstItem->expired_date,
                    'service' => $firstItem->service,
                    'total_cost' => 'Rp ' . number_format($totalCost, 0, ',', '.')  // Mengonversi biaya kembali ke format Rp
                ];
            });

            return view('thirdPartyBill.index', compact('aggregatedBills'));
        } catch (Exception $e) {
            Log::error('Error fetching data:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Error fetching data: ' . $e->getMessage());
        }

        // try {
        //     $thirdPartyBill = ThirdPartyBill::all();
        //     return view('thirdPartyBill.index', compact('thirdPartyBill'));
        // } catch (Exception $e) {
        //     Log::error('Error fetching data:', ['error' => $e->getMessage()]);
        //     return back()->with('error', 'Error fetching data: ' . $e->getMessage());
        // }
    }

    /**
     * Menampilkan halaman create
     */
    public function create()
    {
        $device = Device::where('title', 'STARLINK')->get();
        return view('thirdPartyBill.create', compact('device'));
    }


    /**
     * Simpan data baru
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'account_id'        => 'required|string',
                'account_code'      => 'required|string',
                'account_email'     => 'required|email',
                'account_bill'      => 'required|string',
                'activation_date'   => 'required|date',
                'expired_date'      => 'required|date',
                // 'cost'              => 'nullable|numeric',
                'service'           => 'required|string',
                'device_id'         => 'nullable|array',
                'device_id.*'       => 'nullable|integer|exists:device,pk',
            ]);

            // Pastikan device_id tidak kosong
            // if (empty($validated['device_id'])) {
            //     return back()->with('error', 'Harap pilih setidaknya satu Device ID.');
            // }

            // Ambil data yang tidak berubah
            $dataToInsert = [
                'account_id'      => $validated['account_id'],
                'account_code'    => $validated['account_code'],
                'account_email'   => $validated['account_email'],
                'account_bill'    => $validated['account_bill'],
                'activation_date' => $validated['activation_date'],
                'expired_date'    => $validated['expired_date'],
                // 'cost'            => $validated['cost'],
                'service'         => $validated['service'],
            ];

            // Jika device_id tidak diisi, tetap lakukan insert tanpa device_id
            if (!empty($validated['device_id'])) {
                // Loop untuk menyimpan entri untuk setiap device_id yang dipilih
                foreach ($validated['device_id'] as $deviceId) {
                    // Menyimpan entri terpisah untuk setiap device_id
                    $dataToInsert['device_id'] = $deviceId;
                    ThirdPartyBill::create($dataToInsert);
                }
            } else {
                // Jika device_id kosong, buat entri tanpa device_id
                ThirdPartyBill::create($dataToInsert);
            }

            // return response()->json(['message' => 'Data berhasil ditambahkan'], 200);
            return redirect()->route('thirdPartyBill.index')->with('success', 'Data berhasil ditambahkan!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Silakan periksa kembali form Anda.');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan data: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    /**
     * Ambil data berdasarkan ID
     */
    public function show($account_id, Request $request)
    {
        // Ambil data berdasarkan account_id dengan device dan requestMediaInstallations
        $data = ThirdPartyBill::where('account_id', $account_id)->latest('pk')->get();

        // Jika data tidak ditemukan, redirect dengan pesan error
        if ($data->isEmpty()) {
            return redirect()->route('thirdPartyBill.index')->with('error', 'Data tidak ditemukan');
        }

        // Ambil semua account_code unik yang tersedia
        $account_codes = $data->pluck('account_code')->unique();

        // Hitung total cost berdasarkan account_id
        $total_cost = 'Rp ' . number_format($data->sum(function ($item) {
            return (int) str_replace(['Rp', '.', ' '], '', $item->cost);
        }), 0, ',', '.');

        // Ambil account_code yang dipilih dari request (jika ada)
        $selectedAccountCode = $request->query('account_code');

        // Jika tidak ada account_code yang dipilih, biarkan customerHistory kosong
        $customerHistory = collect();

        // Jika ada account_code yang dipilih, jalankan query untuk mengambil customerHistory
        if ($selectedAccountCode) {
            $customerHistory = DeviceInstallation::whereHas('device', function ($query) use ($selectedAccountCode) {
                $query->whereHas('thirdPartyBills', function ($subQuery) use ($selectedAccountCode) {
                    $subQuery->whereNotNull('account_code') // Hindari data NULL
                        ->where('account_code', $selectedAccountCode);
                });
            })->with(['requestMediaInstallation.request.customer'])->get()->sortByDesc('pk');
        }

        // ambil history customer berdasarkan perangkat yang terkait dengan billing
        // $customerHistory = DeviceInstallation::whereIn('device_id', $data->pluck('device.pk'))->with(['requestMediaInstallation.request.customer'])->get()->sortByDesc('pk');

        return view(
            'thirdPartyBill.show',
            compact(
                'data',
                'account_codes',
                'total_cost',
                'customerHistory',
                'selectedAccountCode'
            )
        );
    }

    // public function showHistory($account_id)
    // {
    //     try {
    //         // Ambil data ThirdPartyBill berdasarkan account_id
    //         $billing = ThirdPartyBill::where('account_id', $account_id)->firstOrFail();

    //         // Ambil device dari ThirdPartyBill
    //         $device = $billing->device;

    //         // Ambil data requestMediaInstallations dari device
    //         $requestMediaInstallation = $device ? $device->requestMediaInstallations : collect();

    //         // Kembali ke view dengan data yang relevan
    //         return view('thirdPartyBill.show', compact('billing', 'device', 'requestMediaInstallation'));
    //     } catch (Exception $e) {
    //         Log::error("Error fetching customer history: " . $e->getMessage());
    //         return back()->with('error', 'Terjadi kesalahan saat mengambil data history.');
    //     }
    // }

    /**
     * Menampilkan halaman edit
     */
    public function edit($pk)
    {
        $data = ThirdpartyBill::where('account_id', 'like', '%ACC%')->findOrFail($pk);
        $devices = Device::where('status', false)->where('title', 'STARLINK')->get();
        return view('thirdPartyBill.edit', compact('data', 'devices'));
    }

    /**
     * Update data berdasarkan ID
     */
    public function update(Request $request, $pk)
    {
        try {
            Log::info('Requset Data:', $request->all());
            Log::info('Updating ThirdPartyBill with PK:', ['pk' => $pk]);
            $pk = $request->input('pk'); // Ambil pk dari request
            if (!$pk) {
                return response()->json(['message' => 'PK tidak valid'], 400);
            }


            // Validasi input yang diterima
            $validated = $request->validate([
                'account_id'        => 'nullable|string',
                'account_code'      => 'nullable|string',
                'account_email'     => 'nullable|email',
                'account_bill'      => 'nullable|string',
                'activation_date'   => 'nullable|date',
                'expired_date'      => 'nullable|date',
                'service'           => 'nullable|string',
                'cost'              => 'nullable|numeric',
                'device_id'         => 'nullable|array',
                'device_id.*'       => 'nullable|integer|exists:device,pk',
            ]);

            // Cari data yang sesuai dengan pk
            $thirdPartyBill = ThirdPartyBill::where('pk', $pk)->first();

            if (!$thirdPartyBill) {
                Log::error("Data dengan pk: $pk tidak ditemukan.");
                return response()->json(['message' => 'Data tidak ditemukan'], 404);
            }

            Log::info("Data ditemukan:", $thirdPartyBill->toArray());

            // Cek jika account_code di request tidak sama dengan yang ada di database
            if (isset($validated['account_code']) && $thirdPartyBill->account_code !== $validated['account_code']) {
                Log::warning("Account Code berubah dari {$thirdPartyBill->account_code} ke {$validated['account_code']}");
            }

            // Inisialisasi variabel $updateData
            // $updateData = [];

            // // Persiapkan data yang akan diperbarui
            // if (isset($validated['account_id'])) {
            //     $updateData['account_id'] = $validated['account_id'];
            // }
            // if (isset($validated['account_code'])) {
            //     $updateData['account_code'] = $validated['account_code'];
            // }
            // if (isset($validated['account_email'])) {
            //     $updateData['account_email'] = $validated['account_email'];
            // }
            // if (isset($validated['account_bill'])) {
            //     $updateData['account_bill'] = $validated['account_bill'];
            // }
            // if (isset($validated['service'])) {
            //     $updateData['service'] = $validated['service'];
            // }

            // // Update tanggal (hanya jika ada input yang baru)
            // if (isset($validated['activation_date'])) {
            //     $updateData['activation_date'] = \Carbon\Carbon::parse($validated['activation_date'])->toDateString();
            // }
            // if (isset($validated['expired_date'])) {
            //     $updateData['expired_date'] = \Carbon\Carbon::parse($validated['expired_date'])->toDateString();
            // }

            // // Lakukan update untuk data yang ada
            // $thirdPartyBill->update($updateData);

            // Update hanya kolom yang dikirim dalam request
            $updateData = array_filter([
                'account_id'        => $validated['account_id'] ?? null,
                'account_code'      => $request->has('account_code') ? $validated['account_code'] : $thirdPartyBill->account_code, // Hanya update jika ada dalam request
                'account_email'     => $validated['account_email'] ?? null,
                'account_bill'      => $validated['account_bill'] ?? null,
                'service'           => $validated['service'] ?? null,
                'cost'              => $validated['cost'] ?? null,
                'activation_date'   => isset($validated['activation_date']) ? \Carbon\Carbon::parse($validated['activation_date'])->toDateString() : null,
                'expired_date'      => isset($validated['expired_date']) ? \Carbon\Carbon::parse($validated['expired_date'])->toDateString() : null,
            ]);

            Log::info("Data yang akan diupdate:", $updateData);

            // Lakukan update
            $thirdPartyBill->update($updateData);

            // Jika ada device_id yang dipilih, update device_ids
            if ($request->has('device_id')) {
                // Menyimpan device_id sebagai array di kolom device_ids
                $thirdPartyBill->update([
                    'device_ids' => $validated['device_id'],
                ]);
            }

            Log::info("Update berhasil untuk pk: $pk");

            // return response()->json(['message' => 'Data berhasil diupdate'], 200);
            return redirect()->route('thirdPartyBill.show', ['thirdPartyBill' => $thirdPartyBill->account_id])->with('success', 'Data berhasil diupdate!');
        } catch (\Exception $e) {
            Log::error('Error updating third party bill: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal mengupdate data'], 500);
        }
    }

    public function getByAccountCode($account_code)
    {
        $data = ThirdPartyBill::where('account_code', $account_code)->first();

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'pk' => $data->pk,
                'account_email' => $data->account_email,
                'account_bill' => $data->account_bill,
                'activation_date' => date('d-m-Y', strtotime($data->activation_date)),
                'expired_date' => date('d-m-Y', strtotime($data->expired_date)),
                'cost' => 'Rp ' . number_format($data->cost, 0, ',', '.'),
                'service' => $data->service ?? 'Tidak Ada Data'
            ]
        ]);
    }

    public function getDeviceInstallations($account_code)
    {
        // Ambil data ThirdPartyBill berdasarkan account_code
        $data = ThirdPartyBill::where('account_code', $account_code)->latest('pk')->get();

        if ($data->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan', 'customerHistory' => []]);
        }

        // Ambil device installation berdasarkan device_id yang ada di ThirdPartyBill
        $customerHistory = DeviceInstallation::whereIn('device_id', $data->pluck('device.pk'))
            ->with([
                'requestMediaInstallation.request.customer',
                'device.thirdPartyBills'
            ])
            ->get()
            ->sortByDesc('pk')
            ->values() // Pastikan indeks array dimulai dari 0
            ->toArray(); // Konversi ke array untuk memastikan response JSON benar
        return response()->json([
            'success' => true,
            'customerHistory' => $customerHistory
        ]);
    }

    public function getCustomerHistoryByAccountId($account_id)
    {
        // Ambil semua data ThirdPartyBill berdasarkan account_id
        $data = ThirdPartyBill::where('account_id', $account_id)->latest('pk')->get();

        if ($data->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan', 'customerHistory' => []]);
        }

        // Ambil device installation berdasarkan device_id yang ada di ThirdPartyBill
        $customerHistory = DeviceInstallation::whereIn('device_id', $data->pluck('device.pk'))
            ->with([
                'requestMediaInstallation.request.customer',
                'device.thirdPartyBills'
            ])
            ->get()
            ->sortByDesc('pk')
            ->values() // Pastikan indeks array dimulai dari 0
            ->toArray(); // Konversi ke array untuk memastikan response JSON benar

        return response()->json([
            'success' => true,
            'customerHistory' => $customerHistory
        ]);
    }
}
