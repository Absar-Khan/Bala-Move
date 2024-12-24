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
        @foreach($data?->carcondition as $car)
        <div class="car-section">
            <div class="section">
                <h2>Personal Information</h2>
                <div class="field"><span>Name:</span> <div>{{ $car->name }}</div></div>
                <div class="field"><span>From:</span> <div>{{ $car->from }}</div></div>
                <div class="field"><span>To:</span> <div>{{ $car->to }}</div></div>
                <div class="field"><span>Mobile Number:</span> <div>{{ $car->mobile_number }}</div></div>
                <div class="field"><span>Email:</span> <div>{{ $car->email_id }}</div></div>
                <div class="field"><span>Date:</span> <div>{{ $car->date }}</div></div>
            </div>

            <div class="section">
                <h2>Vehicle Information</h2>
                <div class="field"><span>Vehicle Type:</span> <div>{{ $car->vehicle_type }}</div></div>
                <div class="field"><span>Brand Name:</span> <div>{{ $car->brand_name }}</div></div>
                <div class="field"><span>Vehicle Number:</span> <div>{{ $car->vehicle_number }}</div></div>
                <div class="field"><span>Color:</span> <div>{{ $car->color }}</div></div>
                <div class="field"><span>Kilometers:</span> <div>{{ $car->kilometres }}</div></div>
            </div>

            <div class="section">
                <h2>Vehicle Documents</h2>
                <div class="field"><span>PUC:</span> <div>{{ $car->puc ? 'Yes' : 'No' }}</div></div>
                <div class="field"><span>RC:</span> <div>{{ $car->rc ? 'Yes' : 'No' }}</div></div>
                <div class="field"><span>Insurance:</span> <div>{{ $car->insurance ? 'Yes' : 'No' }}</div></div>
            </div>

            <div class="section">
                <h2>Accessories</h2>
                <div class="accessories">
                    @php
                        $accessories = json_decode($car->accessories, true);
                    @endphp
                    @if($accessories && is_array($accessories))
                        <ul>
                            @foreach($accessories as $accessory)
                                <li>{{ $accessory }}</li>
                            @endforeach
                        </ul>
                    @else
                        <div>N/A</div>
                    @endif
                </div>
            </div>

            <div class="section">
                <h2>Additional Information</h2>
                <div class="field"><span>Dent or Other Details:</span> <div>{{ $car->dent_or_other_details ?? 'N/A' }}</div></div>
                <div class="field"><span>Owner Note:</span> <div>{{ $car->owner_note ?? 'N/A' }}</div></div>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>
