<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">
    <style>
        /* Container Styling */
        .receipt-container {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            width: 450px;
            background-color: #f9f9f9;
            position: relative;
            font-family: Arial, sans-serif;
        }

        /* Header Styling */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .date-badge {
            background-color: #ffb84d;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .receipt-number {
            background-color: #007bff;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .amount {
            font-weight: bold;
            color: #333;
        }

        /* Options Panel Styling */
        .options-panel {
            background-color: #e1a7e2;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
            position: absolute;
            top: 100%;
            /* Position below the "MORE OPTIONS" button */
            left: 0;
            width: 100%;
            height: 130px;
            /* Fixed height as in the example */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1;
            overflow-y: auto;
            /* Enable scroll if content overflows */
        }

        /* Option Buttons Styling */
        .option-button {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px 15px;
            color: #333;
            font-size: 14px;
            cursor: pointer;
            width: 45%;
            /* Two buttons per row */
            text-align: center;
            font-weight: bold;
        }

        .option-button:hover {
            background-color: #f0f0f0;
        }
    </style>
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Money Details</h5>
            <a href="{{ route('moneyreceipts.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Create
            </a>
        </div>
        <x-auth.datatable>
            <thead>
                <tr>
                    {{-- <th>SR#</th> --}}
                    <th>Receipt Number</th>
                    <th>Shifting Date</th>
                    <th>Payment Type</th>
                    <th>Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Total Amount</th>
                    <th>More Option</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['all'] as $key => $item)
                    <tr>
                        {{-- <td><span class="badge bg-primary">{{ $loop->iteration }}</span></td> --}}
                        <td><span class="badge bg-primary">{{ $item?->receipt_number }}</span></td>
                        <td><span class="badge bg-warning text-dark">{{ $item?->shifting_date }}</span></td>
                        <td>{{ $item?->payment_type }}</td>
                        <td>{{ $item?->name }}</td>
                        <td>{{ $item?->move_from }}</td>
                        <td>{{ $item?->move_to }}</td>
                        <td>{{ $item?->total }}</td>
                        <td>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#moreOptionsModal__{{ $item->id }}">
                                <i class="fa fa-plus"></i>
                                MORE OPTIONS
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="moreOptionsModal__{{ $item->id }}" tabindex="-1"
                        aria-labelledby="moreOptionsLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="moreOptionsLabel">Options</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-wrap justify-content-center"
                                        style="background-color: #ffff; padding: 20px;">
                                        <a href="{{ route('moneyreceipts.edit', $item->id) }}" class="btn btn-light m-2">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a href="{{ route('moneyreceipts.destroy', $item->id) }}" class="btn btn-light m-2">
                                            <i class="fa fa-trash"></i>
                                            DELETE</a>
                                        <a href="{{ route('moneyreceipts.show', $item->id) }}" class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i>
                                            Details</a>

                                        <a href="{{ route('moneyreceipts.receipt', $item->id) }}" class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i>
                                            view receipt</a>

                                        <a href="{{ route('moneyreceipts.viewPdf', $item->id) }}" target="_blank"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i> View PDF
                                        </a>
                                        <a href="{{ route('moneyreceipts.downloadPdf', $item->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-download"></i> Download PDF
                                        </a>

                                        <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                            data-bs-target="#receiptModal__{{ $item->id }}">
                                            <i class="fa fa-signature"></i>
                                            CUSTOMER SIGN</button>
                                        {{-- <button class="btn btn-light m-2" data-bs-toggle="modal"
                                            data-bs-target="#receiptModal__{{ $item->id }}">
                                            <i class=""></i>
                                            SEND</button> --}}
                                        {{-- <button class="btn btn-light m-2">NOTE</button>
                                        <button class="btn btn-light m-2">REMINDER</button>
                                        <button class="btn btn-light m-2">GENERATE BILL/BILTY</button> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- signature modal --}}
                    {{-- <div class="modal fade" id="signatureModal__{{ $item->id }}" tabindex="-1"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Upload Stamp with Signature</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('moneyreceipts.uploadSignature', $item->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <label for="signature">Please Upload Signature<span>*</span></label><br><br>
                                        <input type="file" name="file" id="file" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    {{-- share receipt --}}
                    <div class="modal fade" id="receiptModal__{{ $item->id }}" tabindex="-1"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Share Money Receipt</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    {{-- <a href="#" class="btn btn-primary">
                                        <i class="fab fa-facebook"></i>
                                        FaceBook</a> --}}
                                    {{-- <a href="#" class="btn btn-success">
                                        <i class="fab fa-whatsapp"></i>
                                        Whatsapp</a> --}}

                                    <a href="#" class="btn btn-success"
                                        onclick="shareViaWhatsAppCustomer('{{ $item->id }}')">
                                        <i class="fab fa-whatsapp"></i>
                                        WhatsApp
                                    </a>
                                    {{-- <a href="#" class="btn btn-info">
                                        <i class="fab fa-twitter"></i>
                                        Twitter</a> --}}
                                    <a href="#" class="btn btn-secondary">
                                        <i class="fas fa-envelope"></i>
                                        Email</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </x-auth.datatable>
    </x-auth.card>

</x-layouts.auth>
<script>
    function toggleOptions() {
        const optionsPanel = document.getElementById("optionsPanel");
        optionsPanel.style.display = optionsPanel.style.display === "none" ? "block" : "none";
    }
</script>
<script>
    function shareViaWhatsAppCustomer(receiptId) {
        const domain = '{{ env('APP_URL') }}';
        const receiptUrl = `${domain}/moneyreceipts/signature/${receiptId}`; // Dynamic receipt URL

        // Custom message with the link clearly separated
        const message =
            `THIS MESSAGE SENT BY SHREE SIA PACKERS. Click on the below link to generate your signature for $ bill (Tax Invoice):\n\n${receiptUrl}`;

        // Encode the message to make it URL safe for WhatsApp
        const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(message)}`;

        // Open WhatsApp with the formatted message
        window.open(whatsappUrl, '_blank');
    }
</script>
