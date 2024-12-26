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
                    <th>job No</th>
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
                        <td><a
                                href="{{ route('bookings.show', $item?->booking?->id) }}">{{ $item?->booking?->job_no }}</a>
                        </td>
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
                                        <a href="{{ route('moneyreceipts.edit', $item->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a href="{{ route('moneyreceipts.destroy', $item->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-trash"></i>
                                            Cancel</a>
                                        <a href="{{ route('moneyreceipts.show', $item->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i>
                                            Details</a>

                                        <a href="{{ route('moneyreceipts.receipt', $item->id) }}"
                                            class="btn btn-light m-2">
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
                                            data-bs-target="#customerModal_{{ $item->id }}_{{ $type }}">
                                            <i class="bi bi-share"></i> Share
                                        </button>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- signature modal --}}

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

                                    <a href="#" class="btn btn-success"
                                        onclick="shareViaWhatsAppCustomer('{{ $item->id }}')">
                                        <i class="fab fa-whatsapp"></i>
                                        WhatsApp
                                    </a>

                                    {{-- <a href="#" class="btn btn-secondary">
                                        <i class="fas fa-envelope"></i>
                                        Email</a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </x-auth.datatable>
    </x-auth.card>
    @if (isset($item?->id))
        <!-- Modal -->
        <div class="modal fade" id="customerModal_{{ $item->id }}_{{ $type }}" tabindex="-1"
            aria-labelledby="customerModalLabel_{{ $item->id }}_{{ $type }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-top">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="customerModalLabel_{{ $item->id }}_{{ $type }}">
                            Share {{ ucfirst($type) }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-wrap gap-2">
                            <form action="{{ route('bookings.share_pdf_detail_on_email', ['id' => $item->id]) }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name="booking_id" value="{{ $item->booking->id }}">
                                <input type="hidden" name="share_option_customer" value="email">
                                <input type="hidden" name="type" value="{{ $type }}">
                                <button type="submit" class="btn btn-primary mb-2">
                                    <i class="fas fa-envelope"></i> Share via Email
                                </button>
                            </form>

                            <button id="shareButton_{{ $item->id }}_{{ strtolower($type) }}"
                                class="btn btn-success">
                                <i class="fab fa-whatsapp"></i> Share on WhatsApp
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-layouts.auth>
<script>
    function toggleOptions() {
        const optionsPanel = document.getElementById("optionsPanel");
        optionsPanel.style.display = optionsPanel.style.display === "none" ? "block" : "none";
    }

    @if (isset($item) && isset($item->id))
        document.addEventListener('DOMContentLoaded', () => {
            const type = "{{ strtolower($type) }}";
            const bookingId = "{{ $item->id }}";
            const buttonId = `shareButton_${bookingId}_${type}`;
            const shareButton = document.getElementById(buttonId);

            if (shareButton) {
                shareButton.addEventListener('click', async () => {
                    const fileUrl = `/${type}/${bookingId}/view-pdf`;
                    alert('Please wait while we prepare the file for sharing...');
                    try {
                        const fileResponse = await fetch(fileUrl);
                        const fileBlob = await fileResponse.blob();
                        const file = new File([fileBlob], `${type}.pdf`, {
                            type: fileBlob.type
                        });

                        if (navigator.share) {
                            try {
                                await navigator.share({
                                    title: `Share ${type}`,
                                    text: `Here is the ${type} for your booking.`,
                                    files: [file],
                                });
                                console.log('File shared successfully!');
                                location.reload();
                            } catch (error) {
                                console.error('Error sharing file:', error);
                            }
                        } else {
                            alert('Sharing is not supported on this browser.');
                        }
                    } catch (error) {
                        console.error('Error fetching PDF file:', error);
                    }
                });
            } else {
                console.error(`Button with ID "${buttonId}" not found.`);
            }
        });
    @else
        console.log('Item or item.id is not set.');
    @endif
</script>
