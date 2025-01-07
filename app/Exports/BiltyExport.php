<?php

namespace App\Exports;

use App\Models\Bilty;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Font;

class BiltyExport implements FromCollection, WithHeadings, WithStyles, WithColumnFormatting, WithColumnWidths
{
    protected $bilty;

    public function __construct($bilty)
    {
        $this->bilty = $bilty;
    }

    public function collection()
    {
        return $this->bilty->map(function ($bilty, $index) {
            return [
                'id' => $index + 1,
                'lr_number' => $bilty->lr_number,
                'lr_date' => \Carbon\Carbon::parse($bilty->lr_date)->format('m/d/y'),
                'from_location' => $bilty->from_location,
                'to_location' => $bilty->to_location,
                'vehicle_number' => $bilty->vehicle_number,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'LR Number',
            'LR Date',
            'From Location',
            'To Location',
            'Vehicle Number',
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => '0',
            'C' => 'm/d/yy',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 15,
            'D' => 20,
            'E' => 20,
            'F' => 20,
        ];
    }
}
