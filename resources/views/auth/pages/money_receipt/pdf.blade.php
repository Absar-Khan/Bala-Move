<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 14px;
    }

    .receipt {
        width: 100%;
        /* max-width: 800px;
        margin: 20px auto; */
        /* padding: 20px; */
        border: 1px solid #000;
        background-color: #fff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
    }

    .receipt-header {
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #000;
    }

    .receipt-header h2 {
        margin: 0;
        font-size: 24px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #333;
    }

    /* .row {
        overflow: hidden; Clearfix for floats
    } */
    .col-half {
        width: 50%; /* Make each column half the width */
        float: left; /* Float the columns next to each other */
        box-sizing: border-box; /* Include padding and border in width */
    }
    .company-info {
        padding: 10px;
    }
    .signature-box {
        padding: 10px;
        border-left: 1px solid #ccc; /* Optional: Visual separation */
    }
    .signature-box img {
        display: block; /* Ensures images behave well inside floats */
    }
    .info{
        margin: 10px
    }
    .company-info {
        margin-top: 20px;
        border-top: 1px solid #000;
        padding-top: 10px;
    }

    .underline {
        border-bottom: 1px solid #000;
        display: inline-block;
        padding-bottom: 2px;
    }
</style>

<div class="receipt">
    <div class="receipt-header">
        <h2  style="text-transform: capitalize;">{{$data?->payment_type}} Receipt</h2>
    </div>
    <div class="row info">
        <div class="col-half">
            <p><span class="label">Receipt No:</span>{{ $data?->receipt_number }}</p>
        </div>
        <div class="col-half text-right" style="margin-left:14rem;">
            <p><span class="label">Date:</span> {{ $data?->created_at?->format('Y-m-d') }}</p>
        </div>
    </div>
    <div class="info">
        <p><span class="label">Name:</span> {{ $data?->name }}</p>
    </div>

    <div class="info">
        <p><span class="label">Amount:</span> {{ $data?->payment_amount }}</p>
    </div>
    <div class="row info">
        <div class="col-half">
            <p><span class="label">From:</span> {{ $data?->move_from }}</p>
        </div>
        <div class="col-half">
            <p><span class="label">To:</span> {{ $data?->move_to }}</p>
        </div>
    </div>

    <div class="info">
        <p><span class="label">Shifting Date:</span> {{ $data?->shifting_date }}</p>
    </div>

    <div class="info">
        <p><span class="label">Mobile No:</span> {{ $data?->mobile_no }}</p>
    </div>
    <div class="col-half company-info">
        <p><span class="label">Company Name:</span> {{ auth()->user()?->company?->name }}</p>
        <p><span class="label">Mobile No:</span> {{ auth()->user()?->company?->ph_no }}</p>
        <p><span class="label">Address:</span> {{ auth()->user()?->company?->address }}</p>
    </div>
    <div class="col-half" style="margin-top: 1rem;">
        <div class="signature-box" style="border: 1px solid black ; border-radius:10px; margin-right:17px;">
            <p>Signature:</p>
            @if (!empty($data?->signature))
                <img src="/{{ $data?->signature }}" alt="Signature" style="max-width: 100px; max-height: 80px;">
            @else
                <p>No Signature</p>
            @endif
            <hr>
            <p>Stamp & Seal</p>
        </div>
    </div>
</div>
