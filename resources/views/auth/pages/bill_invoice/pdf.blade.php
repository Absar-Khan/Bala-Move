<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bill PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 5px 10px;
            border: 1px solid #000;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            width: 150px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            width: 100%;
        }

        .half-width {
            width: 48%;
        }

        .full-width {
            width: 100%;
        }

        .footer td {
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">
        <table>
            <!-- First Row -->
            <tr>
                <td class="label">Bill No:</td>
                <td>{{ $data->number }}</td>
                <td class="label">Date:</td>
                <td>{{ $data->date }}</td>
            </tr>

            <!-- Second Row -->
            <tr>
                <td class="label">Name:</td>
                <td>{{ $data->name }}</td>
                <td class="label">Mobile No:</td>
                <td>{{ $data->mobile }}</td>
            </tr>

            <tr>
                <td class="label">Vehicle No:</td>
                <td>{{ $data->vehicle_number }}</td>
                <td class="label">GST No:</td>
                <td>{{ $data->gst_number }}</td>
            </tr>

            <tr>
                <td class="label">Moving Date:</td>
                <td>{{ $data->moving_date }}</td>
            </tr>

            <!-- From Section -->
            <tr>
                <td class="label">From Name:</td>
                <td>{{ $data->from_name }}</td>
                <td class="label">From Address:</td>
                <td>{{ $data->from_address }}</td>
            </tr>

            <!-- To Section -->
            <tr>
                <td class="label">To Name:</td>
                <td>{{ $data->to_name }}</td>
                <td class="label">To Address:</td>
                <td>{{ $data->to_address }}</td>
            </tr>

            <!-- Additional Charges -->
            <tr>
                <td class="label">Freight:</td>
                <td>{{ $data->freight_value }}</td>
                <td class="label">Packing:</td>
                <td>{{ $data->packing_value }}</td>
            </tr>

            <tr>
                <td class="label">Loading:</td>
                <td>{{ $data->loading_value }}</td>
                <td class="label">Unloading:</td>
                <td>{{ $data->unloading_value }}</td>
            </tr>

            <tr>
                <td class="label">Storage:</td>
                <td>{{ $data->storage_value }}</td>
                <td class="label">Car:</td>
                <td>{{ $data->car_value }}</td>
            </tr>

            <!-- Totals -->
            <tr>
                <td class="label">Sub Total:</td>
                <td>{{ $data->sub_total }}</td>
                <td class="label">GST:</td>
                <td>{{ $data->gst_percentage }}%</td>
            </tr>

            <tr>
                <td class="label">Total:</td>
                <td>{{ $data->total }}</td>
            </tr>

            <!-- Payment Methods -->
            <tr>
                <td class="label">Payment Method:</td>
                <td class="full-width">
                    <span>Cash | Bank Transfer | Online UPI</span>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td colspan="4" class="footer">
                    <p>Company Name: {{ auth()->user()->company->name }}</p>
                    <p>Contact No: {{ auth()->user()->company->ph_no }}</p>
                    <p>Address: {{ auth()->user()->company->address }}</p>
                    <p>GST No: {{ auth()->user()->company->gst_no }}</p>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>
