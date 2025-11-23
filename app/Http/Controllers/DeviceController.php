<?php

namespace App\Http\Controllers;

use App\Exports\DataStarlinkExport;
use App\Models\Device;
use App\Models\ThirdPartyBill;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class DeviceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // Mengambil semua data device
            $devices = Device::with('thirdPartyBills')->where('title', 'STARLINK')->orderBy('pk', 'desc')->get();

            // Mengirimkan data ke view
            return view('deviceStarlink.index', compact('devices'));
        } catch (Exception $e) {
            // Menangani error jika terjadi
            return back()->with('error', 'Error fetching devices: ' . $e->getMessage());
        }
    }

    // Method untuk menampilkan form create device
    public function create()
    {
        $thirdPartyBill = ThirdPartyBill::all();
        return view('deviceStarlink.create', compact('thirdPartyBill'));
    }

    // Method untuk menyimpan data device baru
    public function store(Request $request)
    {
        try {
            // Validasi input dari request
            $validated = $request->validate([
                'serial_number_code'    => 'required|max:50',
                'serial_number'         => 'nullable|max:50',
                'sn_utr_211'            => 'nullable|max:50',
                'kit_number'            => 'nullable|max:50',
                'name'                  => 'nullable|max:100',
                'warehouse_code'        => 'nullable|max:50',
                'device_id'             => 'nullable|exists:thirdparty_bills,pk',
                'account_id'            => 'nullable|exists:thirdparty_bills,account_id',
            ]);

            // Menambahkan nilai default 'STARLINK' untuk title
            $validated['title'] = 'STARLINK';

            // Simpan data ke database
            $device = Device::create($validated);

            // Periksa apakah ada device_id di request
            if (isset($validated['device_id']) && $validated['device_id']) {
                // Cari thirdPartyBill berdasarkan device_id yang diterima
                $thirdPartyBill = ThirdPartyBill::find($validated['device_id']);

                if ($thirdPartyBill) {
                    // Jika thirdPartyBill ditemukan, update device_id dengan pk device yang baru
                    $thirdPartyBill->device_id = $device->pk;  // Gunakan $device->id sebagai device_id
                    $thirdPartyBill->save();
                }
            } else {
                // Jika tidak ada device_id, buat record baru di thirdparty_bill dengan device_id dan account_id yang baru
                $account = ThirdPartyBill::where('account_id', $validated['account_id'])->first();

                if ($account) {
                    // Salin data dari account yang dipilih ke dalam thirdparty_bill
                    ThirdPartyBill::create([
                        'device_id'         => $device->pk,  // Tentukan device_id sesuai dengan device yang baru
                        'account_id'        => $validated['account_id'],  // Isi account_id dengan yang dipilih
                        'account_code'      => $account->account_code,
                        'account_email'     => $account->account_email, // Salin email yang terkait
                        'account_bill'      => $account->account_bill, // Salin account_bill
                        'activation_date'   => $account->activation_date, // Salin activation_date
                        'expired_date'      => $account->expired_date, // Salin expired_date
                        'cost'              => $account->cost, // Salin cost
                        'service'           => $account->service, // Salin service
                    ]);
                }
            }

            // Return dengan SweetAlert (berhasil)
            return redirect()->route('devices.index')->with('success', 'Device successfully created!');
        } catch (Exception $e) {
            // Log error dan tampilkan alert gagal
            Log::error('Error creating device: ' . $e->getMessage());
            return redirect()->route('devices.create')->with('error', 'Gagal Menyimpan data!');
        }
    }

    // Method untuk melihat detail device
    public function show($pk)
    {
        $device = Device::findOrFail($pk);
        return view('deviceStarlink.show', compact('device'));
    }

    // Method untuk menampilkan form edit device
    public function edit($pk)
    {
        $device = Device::findOrFail($pk);
        return view('deviceStarlink.edit', compact('device'));
    }

    // Method untuk update data device
    public function update(Request $request, $pk)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'title'                 => 'nullable|max:50',
                'serial_number_code'    => 'required|max:50',
                'serial_number'         => 'nullable|max:50',
                'sn_utr_211'            => 'nullable|max:50',
                'kit_number'            => 'nullable|max:50',
                'name'                  => 'nullable|max:100',
                'warehouse_code'        => 'nullable|max:50',
            ]);

            // Cari device berdasarkan pk dan update
            $device = Device::findOrFail($pk);

            // Jika title kosong, set default "STARLINK"
            $validated['title'] = $validated['title'] ?? 'STARLINK';

            $device->update($validated);

            // Return dengan SweetAlert (berhasil)
            return redirect()->route('devices.index')->with('success', 'Device successfully updated!');
        } catch (Exception $e) {
            // Log error dan tampilkan alert gagal
            Log::error('Error updating device: ' . $e->getMessage());
            return redirect()->route('devices.edit', $pk)->with('error', 'Failed to update device!');
        }
    }

    public function viewDataExport()
    {
        try {
            // $data = Device::where('status', true)->get();
            $data = Device::where('status', true)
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
            foreach ($data as $d) {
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
            return view('exportFile.rekapData', compact('data'));
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function export()
    {
        $currentDate = now()->format('Y-m-d');
        return Excel::download(new DataStarlinkExport, 'data_starlink_' . $currentDate . '.xlsx');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
