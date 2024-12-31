<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Condition Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 0;
            color: #666;
        }

        .car-section {
            margin-bottom: 30px;
        }

        .section {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }

        .section h2 {
            margin-top: 0;
            font-size: 20px;
            border-bottom: 2px solid #007BFF;
            padding-bottom: 5px;
            color: #007BFF;
        }

        .section .field {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .field span {
            font-weight: bold;
        }

        .accessories ul {
            list-style-type: disc;
            padding-left: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Car Condition Details</h1>
            <p>Detailed report for all vehicles</p>
        </div>

        <div class="car-section">
            <div class="section">

                <h2>Personal Information</h2>
                <div class="field"><span>Name:</span>
                    <div>{{ $data?->name }}</div>
                </div>
                <div class="field"><span>From:</span>
                    <div>{{ $data?->from }}</div>
                </div>
                <div class="field"><span>To:</span>
                    <div>{{ $data?->to }}</div>
                </div>
                <div class="field"><span>Mobile Number:</span>
                    <div>{{ $data?->mobile_number }}</div>
                </div>
                <div class="field"><span>Email:</span>
                    <div>{{ $data?->email_id }}</div>
                </div>
                <div class="field"><span>Date:</span>
                    <div>{{ $data?->date }}</div>
                </div>
            </div>
            <br>
            <div class="section">
                <h2>Vehicle Information</h2>
                <div class="field"><span>Vehicle Type:</span>
                    <div>{{ $data?->vehicle_type }}</div>
                </div>
                <div class="field"><span>Brand Name:</span>
                    <div>{{ $data?->brand_name }}</div>
                </div>
                <div class="field"><span>Vehicle Number:</span>
                    <div>{{ $data?->vehicle_number }}</div>
                </div>
                <div class="field"><span>Color:</span>
                    <div>{{ $data?->color }}</div>
                </div>
                <div class="field"><span>Kilometers:</span>
                    <div>{{ $data?->kilometres }}</div>
                </div>
            </div>

            <div class="section">
                <h2>Vehicle Documents</h2>
                <div class="field"><span>PUC:</span>
                    <div>{{ $data?->puc ? 'Yes' : 'No' }}</div>
                </div>
                <div class="field"><span>RC:</span>
                    <div>{{ $data?->rc ? 'Yes' : 'No' }}</div>
                </div>
                <div class="field"><span>Insurance:</span>
                    <div>{{ $data?->insurance ? 'Yes' : 'No' }}</div>
                </div>
            </div>
            <br>
            <br>
            <div class="section">
                <h2>Accessories</h2>
                <div class="accessories">
                    @php
                        // Decode the accessories JSON string
                        $accessories = json_decode($data->accessories, true);
                    @endphp

                    @if ($accessories && is_array($accessories))
                        <ul>
                            @foreach ($accessories as $accessory)
                                @if ($accessory !== 'null' && !empty($accessory))
                                    <li>{{ $accessory }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <div>N/A</div>
                    @endif
                </div>
            </div>
            <br>
            <br>
            <div class="section">
                <h2>Additional Information</h2>
                <div class="field"><span>Dent or Other Details:</span>
                    <div>{{ $data?->dent_or_other_details ?? 'N/A' }}</div>
                </div>
                <div class="field"><span>Owner Note:</span>
                    <div>{{ $data?->owner_note ?? 'N/A' }}</div>
                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
            <div class="section">
                <h2>Company Information</h2>
                <strong>Company Name:</strong>&nbsp;{{ $data?->booking?->company?->name }}<br />
                <strong>Contact
                    No:</strong>&nbsp;{{ json_decode($data?->booking?->company?->ph_no)[0] ?? '-' }}<br />
                <strong>Number:</strong>&nbsp;{{ json_decode(auth()->user()?->number)[0] ?? '-' }}<br />
                <strong>Address:</strong>&nbsp;{{ json_decode($data?->booking?->company?->address)[0] ?? '-' }}<br />
                <strong>Email:</strong>&nbsp;{{ auth()->user()?->company?->email }}<br />
                @if ($data?->gst_number)
                    <strong>GST No:</strong>&nbsp;{{ $data?->gst_number }}<br />
                @endif
                <x-footer />
            </div>

        </div>

    </div>
</body>

</html>
