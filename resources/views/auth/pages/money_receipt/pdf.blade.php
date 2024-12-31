<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            /* Light gray background */
        }

        .receipt {
            width: 90%;
            margin: 20px auto;
            padding: 20px;
            border: 2px solid #3a6ea5;
            /* Subtle blue border */
            border-radius: 10px;
            background-color: #ffffff;
            /* White background */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3a6ea5;
        }

        .receipt-header h2 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #2c3e50;
        }

        .row {
            display: flex;
            justify-content: space-between;
        }

        .col-half {
            width: 48%;
            box-sizing: border-box;
        }

        .info {
            margin-bottom: 10px;
        }

        .info p {
            margin: 5px 0;
            color: #34495e;
        }

        .company-info {
            margin-top: 20px;
            border-top: 1px solid #e0e0e0;
            padding-top: 10px;
        }

        .signature-box {
            width: 200px;
            margin-top: 20px;
            border: 1px solid #bdc3c7;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            background-color: #f8f9fa;
        }

        .signature-box img {
            max-width: 80px;
        }

        .signature-section {
            display: flex;
            justify-content: flex-end;
            gap: 20px;
            margin-top: 20px;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .receipt-frame {
            border: 5px double #3a6ea5;
            padding: 10px;
            border-radius: 15px;
        }
    </style>
</head>

<body>
    @php
        $signatureBase64 = null;
        $stampBase64 = null;

        if ($data) {
            $signaturePath = $data?->booking?->company?->user->profile();

            if (filter_var($signaturePath, FILTER_VALIDATE_URL)) {
                try {
                    $signatureContent = file_get_contents($signaturePath); // Fetch the content from the URL
                    $signatureBase64 = 'data:image/png;base64,' . base64_encode($signatureContent); // Encode it as Base64
                } catch (\Exception $e) {
                    $signatureBase64 = null; // Handle the case where the URL is not accessible
                }
            } else {
                $signatureBase64 = null; // Handle invalid URL
            }
        }
        if ($data) {
            $stampPath = $data?->booking?->company?->user->stamp();

            if (filter_var($stampPath, FILTER_VALIDATE_URL)) {
                try {
                    $stampContent = file_get_contents($stampPath); // Fetch the content from the URL
                    $stampBase64 = 'data:image/png;base64,' . base64_encode($stampContent); // Encode it as Base64
                } catch (\Exception $e) {
                    $stampBase64 = null; // Handle the case where the URL is not accessible
                }
            } else {
                $stampBase64 = null; // Handle invalid URL
            }
        }

    @endphp
    <div class="receipt-frame">
        <div class="receipt">
            <div class="receipt-header">
                <h2>{{ $data?->payment_type }} Receipt</h2>
            </div>

            <div class="row info">
                <div class="col-half">
                    <p><strong>Receipt No:</strong> {{ $data?->receipt_number }}</p>
                </div>
                <div class="col-half" style="text-align: right; margin-left:300px">
                    <p><strong>Date:</strong> {{ $data?->created_at?->format('Y-m-d') }}</p>
                </div>
            </div>

            <div class="info">
                <p><strong>Name:</strong> {{ $data?->name }}</p>
            </div>
            @php
                $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
                $amountInWords = $formatter->format($data->payment_amount);
            @endphp
            <div class="info">
                <p><strong>Amount:</strong> {{$data?->payment_amount.' '. '('.$amountInWords.')' }}</p>
            </div>

            <div class="row info">
                <div class="col-half">
                    <p><strong>From:</strong> {{ $data?->move_from }}</p>
                </div>
                <div class="col-half">
                    <p><strong>To:</strong> {{ $data?->move_to }}</p>
                </div>
            </div>

            <div class="info">
                <p><strong>Shifting Date:</strong> {{ $data?->shifting_date }}</p>
            </div>

            <div class="info">
                <p><strong>Mobile No:</strong> {{ $data?->mobile_no }}</p>
            </div>
            {{-- @dd(json_decode(auth()->user()?->company?->ph_no)) --}}
            <div class="company-info">
                <p><strong>Company Name:</strong> {{ auth()->user()?->company?->name??'-' }}</p>
                <p><strong>Mobile No:</strong> {{ json_decode(auth()->user()?->company?->ph_no)[0]??'-' }}</p>
                <p><strong>Number:</strong> {{ json_decode(auth()->user()?->number)[0]??'-' }}</p>
                <p><strong>Address:</strong> {{ json_decode(auth()->user()?->company?->address)[0]??'-' }}</p>
                <p><strong>Email:</strong> {{auth()->user()?->company?->email}}</p>
            </div>

            <div class="signature-section" style="margin:left 400px; width:400px;margin-top:-200">
                <div class="col-half">
                    <div class="signature-box">
                        <p style="margin-left: -60px; "><strong>Signature:</strong></p>
                        @if ($signatureBase64)
                            <img src="{{ $signatureBase64 }}" alt="Signature"
                                style="margin-left: 130px; margin-top: -30">
                        @else
                            <p style="margin-left: 130px; margin-top: -30">No Signature</p>
                        @endif
                    </div>
                </div>

                <div class="col-half">
                    <div class="signature-box">
                        <p style="margin-left: -60px; "><strong>Stamp:</strong></p>
                        @if ($stampBase64)
                            <img src="{{ $stampBase64 }}" alt="Stamp"
                                style="margin-left: 130px; margin-top: -30px;">
                        @else
                            <p style="margin-left: 130px; margin-top: -30px;">No Stamp</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="footer">
                <p>This receipt is computer-generated and does not require a physical signature.</p>
            </div>
               <x-footer />
        </div>
    </div>
</body>

</html>
