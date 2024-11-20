<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Money Receipt PDF</title>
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
        if ($data && $data->file) {
            $path = 'public/' . $data->file->path;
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
        <h1>Money Receipt</h1>
        <p>Phone: {{ auth()->user()->company->ph_no }} | Email: {{ auth()->user()->company->email }}</p>
    </div>

    <table>
        <tr>
            <th>Receipt Number</th>
            <td>{{ $data->receipt_number }}</td>
        </tr>
        <tr>
            <th>Received From</th>
            <td>N/A</td>
        </tr>
        <tr>
            <th>Receipt Against</th>
            <td>N/A</td>
        </tr>
        <tr>
            <th>From</th>
            <td>{{ $data->move_from }}</td>
        </tr>
        <tr>
            <th>To</th>
            <td>{{ $data->move_to }}</td>
        </tr>
        <tr>
            <th>Payment Type</th>
            <td>{{ $data->payment_type }}</td>
        </tr>
        <tr>
            <th>Paid By</th>
            <td>{{ $data->payment_mode }}</td>
        </tr>
        <tr>
            <th>Phone Number</th>
            <td>{{ auth()->user()->company->ph_no }}</td>
        </tr>
        <tr>
            <th>Total</th>
            <td>{{ $data->total }}</td>
        </tr>
        <tr>
            <th>Signature</th>
            <td>
                @if (!empty($data->signature))
                    <img src="{{ $data->signature }}" alt="Signature" style="width: 100px;">
                @else
                    <span>No Signature</span>
                @endif
            </td>

        </tr>
    </table>
</body>

</html>
