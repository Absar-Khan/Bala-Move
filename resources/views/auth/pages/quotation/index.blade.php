@php
    use App\Helper\BookingStatus;
    use App\Constants\Constants;
    $pagetitle = ucfirst(request()->booking) . ' Bookings';
@endphp

<x-layouts.auth page-title="Quotation" sub-title="Complete details about Booking">
    <div class="row">

        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="{{ $pagetitle }}" header-button="">
                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>Job No</th>
                            <th>Q No</th>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Moving Date</th>
                            <th>Status</th>
<<<<<<< HEAD
                            <th>Action</th>

                            {{-- <th>Make Signature</th>
=======
                            <th>Make Signature</th>
>>>>>>> a8dba96 (Set Bill, and Other pages Multiple data aallow to company)
                            <th>PreView</th>
                            <th>Download</th> --}}
                        </tr>




                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td><a href="{{ route('bookings.show', $item?->id) }}">{{ $item?->job_no }}</a></td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ 'Quot-' . ($item?->user?->defaultvalue?->quotation_value ?? $loop->iteration) }}
                                    </span>
                                </td>
                                <td>{{ $item?->created_date }}</td>
                                <td>{{ $item?->from }}</td>
                                <td>{{ $item?->to }}</td>
                                <td>{{ $item?->tab2?->moving }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary">
                                        {{ $item?->status }}
                                    </button>
                                </td>
                                <td>
<<<<<<< HEAD
                                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                        data-bs-target="#moreOptionsModal__{{ $item->id }}">
                                        <i class="fa fa-plus"></i>
                                        MORE OPTIONS
                                    </button>
                                </td>
                            </tr>
                            {{-- more options modal --}}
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

                                                <a href="{{ route('moneyreceipts.viewPdf', $item->id) }}"
                                                    target="_blank" class="btn btn-light m-2">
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
                            {{-- <td>
=======
                                    <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                        data-bs-target="#receiptModal__{{ $item->id }}">
                                        <i class="fa fa-signature"></i>
                                        CUSTOMER SIGN</button>
                                </td>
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
                                <td>
>>>>>>> a8dba96 (Set Bill, and Other pages Multiple data aallow to company)
                                    <a href="{{ route('quotations.viewPdf', $item?->id) }}" target="_blank"
                                        class="btn btn-info">PreView</a>
                                </td>
                                <td>
                                    <a href="{{ route('quotations.downloadPdf', $item?->id) }}" target="_blank"
                                        class="btn btn-secondary">Download</a>
                                </td> --}}
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>

    <script>
        document.getElementById('booking_status').addEventListener('change', function() {
            var selectedValue = this.value;
            var url = "{{ route('bookings.index', ':status') }}";
            url = url.replace(':status', selectedValue);
            window.location.href = url;
        });
    </script>

    <script>
        const copyButton = document.getElementById('copy-button');
        const textToCopy = document.getElementById('text-to-copy');

        copyButton?.addEventListener('click',
            () => {
                const range = document.createRange();
                range.selectNodeContents(textToCopy);
                window.getSelection().removeAllRanges();
                window.getSelection().addRange(range);

                document.execCommand('copy');
                window.getSelection().removeAllRanges();
                alert('Text copied to clipboard!');
            });
    </script>
    <script>
<<<<<<< HEAD
        function shareViaWhatsAppCustomer(receiptId) {
            const domain = '{{ env('APP_URL') }}';
            const receiptUrl = `${domain}/moneyreceipts/signature/${receiptId}`; // Dynamic receipt URL

            // Custom message with the link clearly separated
            const message =
                `"Hello! We hope this message finds you well.
This is a request from Company. Please review the details and add your signature at the following link: \n\n${receiptUrl}\n\nThank you for your time and cooperation!`;

            // Encode the message to make it URL safe for WhatsApp
            const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(message)}`;

            // Open WhatsApp with the formatted message
            window.open(whatsappUrl, '_blank');
        }
    </script>
=======
    function shareViaWhatsAppCustomer(receiptId) {
        const domain = '{{ env('APP_URL') }}';
        const receiptUrl = `${domain}/moneyreceipts/signature/${receiptId}`;

        // Custom message with the link clearly separated
        const message =
            `"Hello! We hope this message finds you well.
This is a request from Company. Please review the details and add your signature at the following link: \n\n${receiptUrl}\n\nThank you for your time and cooperation!`;

        // Encode the message to make it URL safe for WhatsApp
        const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(message)}`;

        // Open WhatsApp with the formatted message
        window.open(whatsappUrl, '_blank');
    }
</script>
>>>>>>> a8dba96 (Set Bill, and Other pages Multiple data aallow to company)


</x-layouts.auth>
