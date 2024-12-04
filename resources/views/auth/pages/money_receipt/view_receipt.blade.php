<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">






    <style>
        .receipt {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: white;
            border: 1px solid #000;
        }

        .receipt-header {
            border-bottom: 1px solid #000;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
        }

        .form-label {
            font-weight: bold;
            margin-bottom: 0;
        }

        .signature-box {
            border: 1px solid #000;
            height: 150px;
            text-align: center;
            padding: 10px;
        }

        .company-info {
            border-top: 1px solid #000;
            margin-top: 1rem;
            padding-top: 1rem;
        }

        .underline {
            border-bottom: 1px solid #000;
            padding-bottom: 0.25rem;
        }
    </style>


    <x-auth.card>
        <div class="container">
            <div class="receipt">
                <div class="receipt-header">
                    <h2 class="text-center" style="text-transform: capitalize;">{{$data?->payment_type}} Receipt</h2>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Receipt No:</label>
                        {{ $data?->receipt_number }}

                    </div>
                    <div class="col-md-6 text-end">
                        <label class="form-label">Date:</label>
                        {{ $data?->created_at->format('Y-m-d') }}
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Name:</label>
                    {{ $data?->name }}
                </div>
                <div class="mb-3">
                    <label class="form-label">Advance Amount (₹):</label>
                    {{ $data?->payment_amount }}
                </div>
                <div class="mb-3">
                    <label class="form-label">Total Amount (₹):</label>
                    {{ $data?->total }}
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">From:</label>
                        {{ $data?->move_from }}
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">To:</label>
                        {{ $data?->move_to }}
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Shifting Date:</label>
                    {{ $data?->shifting_date }}
                </div>
                <div class="mb-3">
                    <label class="form-label">Mobile No:</label>
                    {{ $data?->mobile_no }}
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="company-info">
                            <div class="mb-3">
                                <label class="form-label">Company Name:</label>
                                    {{auth()->user()?->company?->name}}
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mobile No:</label>
                                {{auth()->user()?->company?->ph_no}}
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address:</label>
                                {{auth()->user()?->company?->address}}
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-md-4">
                        <div class="signature-box mt-4">
                            <p>Signature</p>
                            @if (!empty($data->signature))
                                <img src="/{{ $data->signature }}" alt="Signature" style="width: 100px;">
                            @else
                                <span>No Signature</span>
                            @endif
                            <hr>
                            <p>Stamp & Seal</p>

                        </div>
                    </div> --}}

                    <div class="col-md-4">
                        <div class="signature-box mt-4">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <p style="margin: 0;">Signature : </p>
                                @if (!empty($data?->signature))
                                    <img src="/{{ $data?->signature }}" alt="Signature" style="width: 100px;">
                                @else
                                    <span>No Signature</span>
                                @endif
                            </div>
                            <hr>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <p>Stamp & Seal : </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </x-auth.card>
</x-layouts.auth>
