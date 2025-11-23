<?php

namespace App\Exports;

use App\Models\Device;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DataStarlinkExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $data = Device::where('status', true)
            ->where('title', 'STARLINK')
            ->with([
                'thirdPartyBills',
                'deviceInstallations' => function ($query) {
                    $query->where('status', true)
                        ->with(['requestMediaInstallation' => function ($q) {
                            $q->where('status', true)
                                ->with(['request' => function ($r) {
                                    $r->where('status', true)
                                        ->with(['customer' => function ($c) {
                                            $c->with('pksbhpuso');
                                        }]);
                                }]);
                        }]);
                }
            ])
            ->orderBy('pk', 'desc')
            ->get();

        $exportData = $data->map(function ($device) {
            // Hitung durasi kontrak
            $contract = optional(optional(optional($device->deviceInstallations)->requestMediaInstallation)->request)->customer->pksbhpuso;

            $start = optional($contract)->start_kontrak_starlink ? \Carbon\Carbon::parse($contract->start_kontrak_starlink) : null;
            $end = optional($contract)->end_kontrak_starlink ? \Carbon\Carbon::parse($contract->end_kontrak_starlink) : null;
            $now = \Carbon\Carbon::now();

            // Hitung total durasi kontrak
            $durasi = ($start && $end) ? $start->diffInMonths($end) : null;

            // Hitung durasi terpakai
            $durasi_terpakai = ($start) ? $start->diffInMonths($now) : null;

            // Hitung sisa durasi kontrak
            $sisa_durasi = ($durasi !== null && $durasi_terpakai !== null) ? max(0, $durasi - $durasi_terpakai) : null;

            // Format cost ke Rupiah
            $cost = optional($device->thirdPartyBills)->cost;
            $formattedCost = $cost ? 'Rp ' . number_format($cost, 0, ',', '.') : '-';

            return [
                'Account ID' => optional($device->thirdPartyBills)->account_id ?? '-',
                'Account Code' => optional($device->thirdPartyBills)->account_code ?? '-',
                'Account Login' => optional($device->thirdPartyBills)->account_email ?? '-',
                'Account Bill' => optional($device->thirdPartyBills)->account_bill ?? '-',
                'Activation Date' => optional($device->thirdPartyBills)->activation_date
                    ? \Carbon\Carbon::parse($device->thirdPartyBills->activation_date)->format('Y-m-d')
                    : '-',
                'Expired Date' => optional($device->thirdPartyBills)->expired_date
                    ? \Carbon\Carbon::parse($device->thirdPartyBills->expired_date)->format('Y-m-d')
                    : '-',
                'Cost' => $formattedCost, // Menggunakan format Rupiah
                'Service Type' => optional($device->thirdPartyBills)->service ?? '-',
                'Customer Name' => optional(optional(optional($device->deviceInstallations)->requestMediaInstallation)->request)->customer->fullname ?? '-',
                'Masa Kontrak (Bulan)' => $durasi ? round($durasi) . ' bulan' : '-',
                'Kontrak Berjalan (Bulan)' => $durasi_terpakai ? round($durasi_terpakai) . ' bulan' : '-',
                'Sisa Masa Kontrak (Bulan)' => $sisa_durasi ? round($sisa_durasi) . ' bulan' : '-',
            ];
        });

        return $exportData;
    }

    /**
     * Return the headings for the export.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Account ID',
            'Account Code',
            'Account Login',
            'Account Bill',
            'Activation Date',
            'Expired Date',
            'Cost',
            'Service Type',
            'Customer Name',
            'Masa Kontrak (Bulan)',
            'Kontrak Berjalan (Bulan)',
            'Sisa Masa Kontrak (Bulan)',
        ];
    }

    /**
     * Apply styling to the exported Excel file.
     *
     * @param Worksheet $sheet
     * @return void
     */
    public function styles(Worksheet $sheet)
    {
        // Styling the header (row 1)
        $sheet->getStyle('A1:M1')->getFont()->setBold(true);
        $sheet->getStyle('A1:M1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:M1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFCC00');

        // Set height of the first row
        $sheet->getRowDimension(1)->setRowHeight(20);

        // Auto size all columns
        foreach (range('A', 'M') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Format tanggal
        $sheet->getStyle('F2:G' . ($sheet->getHighestRow()))
            ->getNumberFormat()
            ->setFormatCode('yyyy-mm-dd');

        // Format Rupiah untuk kolom Cost (kolom H)
        $sheet->getStyle('H2:H' . ($sheet->getHighestRow()))
            ->getNumberFormat()
            ->setFormatCode('"Rp"#,##0;[Red]"Rp"-#,##0');
    }
}
