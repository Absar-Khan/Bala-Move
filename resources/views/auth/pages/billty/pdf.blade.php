<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bilty PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            width: 30%;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .footer {
            text-align: right;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    @php
        use Illuminate\Support\Facades\Storage;

        if ($data && $data->file) {
            $path = $data->file->filepath ?? '';
            if (Storage::exists($path)) {
                $imageContents = Storage::get($path);
                $signatureBase64 = 'data:image/png;base64,' . base64_encode($imageContents);
            } else {
                $placeholderPath = public_path('assets/img/signature/download.png');
                $imageContents = file_get_contents($placeholderPath);
                $signatureBase64 = 'data:image/png;base64,' . base64_encode($imageContents);
            }
        } else {
            $placeholderPath = public_path('assets/img/signature/download.png');
            $imageContents = file_get_contents($placeholderPath);
            $signatureBase64 = 'data:image/png;base64,' . base64_encode($imageContents);
        }
    @endphp

    <div class="header">
        <h1>Bilty</h1>
        <p>Phone: {{ auth()->user()->company->ph_no }} | Email: {{ auth()->user()->company->email }}</p>
    </div>

    <table>
        <tr>
            <th>LR Number</th>
            <td>{{ $data?->lr_number }}</td>
        </tr>
        <tr>
            <th>LR Date</th>
            <td>{{ $data?->lr_date }}</td>
        </tr>
        <tr>
            <th>From Location</th>
            <td>{{ $data?->from_location ?? 'null' }}</td>
        </tr>
        <tr>
            <th>To Location</th>
            <td>{{ $data?->to_location ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Vehicle Number</th>
            <td>{{ $data?->vehicle_number ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Mobile Number</th>
            <td>{{ $data?->mobile_number ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Risk Carrier</th>
            <td>{{ $data?->risk_carrier ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignor Name</th>
            <td>{{ $data?->consignor_name ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignor Pincode</th>
            <td>{{ $data?->consignor_pincode ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignor Address</th>
            <td>{{ $data?->consignor_address ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignor Mobile</th>
            <td>{{ $data?->consignor_mobile ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignor GST</th>
            <td>{{ $data?->consignor_gst ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignee Name</th>
            <td>{{ $data?->consignee_name ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignee Pincode</th>
            <td>{{ $data?->consignee_pincode ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignee Address</th>
            <td>{{ $data?->consignee_address ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignee City</th>
            <td>{{ $data?->consignee_city ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignee Mobile</th>
            <td>{{ $data?->consignee_mobile ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Consignee GST</th>
            <td>{{ $data?->consignee_gst ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Goods Description</th>
            <td>{{ $data?->goods_description ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Actual Weight</th>
            <td>{{ $data?->actual_weight ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Charged Weight</th>
            <td>{{ $data?->charged_weight ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Weight Unit</th>
            <td>{{ $data?->weight_unit ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Private Marks</th>
            <td>{{ $data?->private_marks ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Insurance Company</th>
            <td>{{ $data?->insurance_company ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Policy Number</th>
            <td>{{ $data?->policy_number ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Policy Date</th>
            <td>{{ $data?->policy_date ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Insurance Amount</th>
            <td>{{ $data?->insurance_amount ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Halting Amount</th>
            <td>{{ $data?->halting_amount ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Halting Per Day</th>
            <td>{{ $data?->halting_per_day ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Freight</th>
            <td>{{ $data?->freight ?? 'null' }}</td>
        </tr>
        <tr>
            <th>To Pay</th>
            <td>{{ $data?->to_pay ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Payable At</th>
            <td>{{ $data?->payable_at ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Packing</th>
            <td>{{ $data?->packing ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Loading</th>
            <td>{{ $data?->loading ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Unloading</th>
            <td>{{ $data?->unloading ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Other Charges</th>
            <td>{{ $data?->other_charges ?? 'null' }}</td>
        </tr>
        <tr>
            <th>GST Payable</th>
            <td>{{ $data?->gst_payable ?? 'null' }}</td>
        </tr>
        <tr>
            <th>Signature</th>
            <td>
                <img src="{{ $signatureBase64 }}" alt="Signature" style="width: 100px;">
            </td>
        </tr>
    </table>
</body>

</html>
