<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">
    <style>
        .receipt {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #f9fbfc;
            /* Light blue background */
            border: 1px solid #d1e3ef;
            /* Subtle border */
            border-radius: 8px;
            /* Rounded corners */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* Soft shadow */
        }

        .receipt-header {
            border-bottom: 1px solid #d1e3ef;
            /* Subtle divider */
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
        }

        .receipt-header h2 {
            color: #1a73e8;

            /* Blue text for header */
        }

        .form-label {
            font-weight: bold;
            margin-bottom: 0;
            color: #4a4a4a;
            /* Dark gray for labels */
        }

        .signature-box {
            border: 1px dashed #1a73e8;
            /* Dashed blue border */
            height: 150px;
            text-align: center;
            padding: 10px;
            background-color: #eef7fe;
            /* Light blue background */
            border-radius: 4px;
        }

        .signature-box p {
            margin: 0;
            color: #1a73e8;
            /* Blue text */
            font-weight: bold;
        }

        .company-info {
            border-top: 1px solid #d1e3ef;
            /* Subtle divider */
            margin-top: 1rem;
            padding-top: 1rem;
        }

        .underline {
            border-bottom: 1px solid #d1e3ef;
            /* Subtle underline */
            padding-bottom: 0.25rem;
        }

        .row div {
            color: #4a4a4a;
            /* Dark gray for content */
        }
    </style>

    <x-auth.card>
        <div class="container">
            <div class="receipt">
                <div class="receipt-header">
                    <h2 class="text-center" style="text-transform: capitalize;">{{ $data?->payment_type }} Receipt</h2>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Receipt No:</label>
                        {{ $data?->receipt_number }}

                    </div>
                    <div class="col-md-6 text-end">
                        <label class="form-label">Date:</label>
                        {{ $data?->created_at->format('d-m-Y') }}
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Name:</label>
                    {{ $data?->name }}
                </div>
                @php
                    $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
                    $amountInWords = $formatter->format($data->payment_amount);
                    $amountTotalInWords = $formatter->format($data->payment_amount);
                @endphp


                <div class="mb-3">
                    <label class="form-label">Payment Amount (₹):</label>
                    {{ $data?->payment_amount . ' ' . '(' . $amountInWords . ' rupees)' }}
                </div>
                <div class="mb-3">
                    <label class="form-label">Total Amount (₹):</label>
                    {{ $data?->total . ' ' . '(' . $amountTotalInWords . ' rupees)' }}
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
                    {{ \Carbon\Carbon::parse($data?->shifting_date)->format('d-m-Y') }}
                </div>
                <div class="mb-3">
                    <label class="form-label">Mobile No:</label>
                    {{ $data?->mobile_no }}
                </div>
                <div class="row">
                    <div class="col-md-8">
                       <div class="company-info">
    <h4 class="text-center mb-4" style="color: #1a73e8; font-weight: bold;">Company Information</h4>
    <div class="mb-4" style="background-color: #f9fbfc; border-radius: 8px; padding: 20px; border: 1px solid #d1e3ef;">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label" style="font-weight: bold; color: #4a4a4a;">Company Name:</label>
                    <p class="form-text" style="color: #4a4a4a; font-size: 1rem;">{{ auth()->user()?->company?->name ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight: bold; color: #4a4a4a;">Company Address:</label>
                    <p class="form-text" style="color: #4a4a4a; font-size: 1rem;">{{ json_decode(auth()->user()?->company?->address)[0]??'-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight: bold; color: #4a4a4a;">Number:</label>
                    <p class="form-text" style="color: #4a4a4a; font-size: 1rem;">{{ json_decode(auth()->user()?->company?->address_number)[0]??'-' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label" style="font-weight: bold; color: #4a4a4a;">Email:</label>
                    <p class="form-text" style="color: #4a4a4a; font-size: 1rem;">{{auth()->user()?->company?->email}}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight: bold; color: #4a4a4a;">Website:</label>
                    <p class="form-text" style="color: #4a4a4a; font-size: 1rem;">{{auth()->user()?->company?->domain}}</p>
                </div>
            </div>
        </div>
    </div>
</div>

                    </div>

                    <div class="col-md-4">
                        <div class="signature-box mt-4">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <p style="margin: 0;">Signature: </p>
                                {{-- @dd($data) --}}
                                @if (!empty($data?->booking?->user->profile()))
                                    <img src="{{ $data?->booking?->user->profile() }}" alt="Signature"
                                        style="width: 100px;">
                                @else
                                    <span>No Signature</span>
                                @endif
                            </div>
                            <hr>

                            <div style="display: flex; align-items: center; gap: 10px;">
                                <p>Stamp:</p>
                                @if ($data)
                                    <img src="{{ $data?->booking?->company?->user->stamp() }}" alt="Stamp"
                                        style="max-width: 30%; max-height: 30%;">
                                @else
                                    <span>No Stamp</span>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
                <div class="mt-4 text-center" style="border-top: 1px solid #d1e3ef; padding-top: 1rem;">
                    <p style="color: #4a4a4a; font-size: 0.9rem;">
                        This receipt is computer-generated and does not require a physical signature.
                    </p>
                </div>
                <x-footer />
            </div>

        </div>

    </x-auth.card>
</x-layouts.auth>
