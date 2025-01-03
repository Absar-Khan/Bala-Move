<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Font;

class BillExport implements FromCollection, WithHeadings, WithStyles, WithColumnFormatting, WithColumnWidths
{
    protected $bills;

    public function __construct($bills)
    {
        $this->bills = $bills;
    }

    public function collection()
    {
        return $this->bills->map(function ($bill, $index) {
            return [
                'id' => $index + 1,
                'date' => \Carbon\Carbon::parse($bill->date)->format('m/d/y'),
                'number' => $bill->number,
                'name' => $bill->name,
                'co' => $bill->co,
                'mobile' => $bill->mobile,
                'vehicle_number' => $bill->vehicle_number,
                'gst_number' => $bill->gst_number,
                'moving_date' => \Carbon\Carbon::parse($bill->moving_date)->format('m/d/y'),
                'from_name' => $bill->from_name,
                'from_details' => $bill->from_details,
                'to_name' => $bill->to_name,
                'to_details' => $bill->to_details,
                'remarks' => $bill->remarks,
                'payment_type' => $bill->payment_type,
                'storage_gst_type' => $bill->storage_gst_type,
                'type' => $bill->type,
                'freight_visibility' => $bill->freight_visibility,
                'freight_value' => $bill->freight_value,
                'packing_visibility' => $bill->packing_visibility,
                'packing_value' => $bill->packing_value,
                'loading_visibility' => $bill->loading_visibility,
                'loading_value' => $bill->loading_value,
                'unloading_visibility' => $bill->unloading_visibility,
                'unloading_value' => $bill->unloading_value,
                'unpacking_visibility' => $bill->unpacking_visibility,
                'unpacking_value' => $bill->unpacking_value,
                'insurance_visibility' => $bill->insurance_visibility,
                'insurance_value' => $bill->insurance_value,
                'car_visibility' => $bill->car_visibility,
                'car_value' => $bill->car_value,
                'storage_visibility' => $bill->storage_visibility,
                'storage_value' => $bill->storage_value,
                'gst_visibility' => $bill->gst_visibility,
                'gst_percentage' => $bill->gst_percentage,
                'subtotal' => $bill->subtotal,
                'total' => $bill->total,
                'reminder' => $bill->reminder,
                'note' => $bill->note,
                'tag' => $bill->tag,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Date',
            'Number',
            'Name',
            'CO',
            'Mobile',
            'Vehicle Number',
            'GST Number',
            'Moving Date',
            'From Name',
            'From Details',
            'To Name',
            'To Details',
            'Remarks',
            'Payment Type',
            'Storage GST Type',
            'Type',
            'Freight Visibility',
            'Freight Value',
            'Packing Visibility',
            'Packing Value',
            'Loading Visibility',
            'Loading Value',
            'Unloading Visibility',
            'Unloading Value',
            'Unpacking Visibility',
            'Unpacking Value',
            'Insurance Visibility',
            'Insurance Value',
            'Car Visibility',
            'Car Value',
            'Storage Visibility',
            'Storage Value',
            'GST Visibility',
            'GST Percentage',
            'Subtotal',
            'Total',
            'Reminder',
            'Note',
            'Tag',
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
            'B' => 'm/d/yy',
            'A' => '0',
            'C' => '0',
            'I' => 'm/d/yy',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 15,
            'D' => 20,
            'E' => 15,
            'F' => 15,
            'G' => 20,
            'H' => 20,
            'I' => 15,
            'J' => 20,
            'K' => 25,
            'L' => 20,
            'M' => 25,
            'N' => 20,
            'O' => 20,
            'P' => 20,
            'Q' => 15,
            'R' => 20,
            'S' => 20,
            'T' => 20,
            'U' => 20,
            'V' => 20,
            'W' => 20,
            'X' => 20,
            'Y' => 20,
            'Z' => 20,
            'AA' => 20,
            'AB' => 20,
            'AC' => 20,
            'AD' => 20,
            'AE' => 20,
            'AF' => 20,
            'AG' => 20,
            'AH' => 20,
            'AI' => 20,
            'AJ' => 20,
            'AK' => 20,
            'AL' => 20,
            'AM' => 20,
            'AN' => 20,
        ];
    }
}
