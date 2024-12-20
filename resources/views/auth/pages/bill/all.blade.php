<x-layouts.auth page-title="{{ ucfirst($type) }}" sub-title="{{ ucfirst($type) }}">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">

            <h5>{{ ucfirst($type) }} Details</h5>
            <a href="{{ route('bills.create', ['type' => $type]) }}" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Create {{ ucfirst($type) }}
            </a>

        </div>

        <x-auth.datatable>
            <thead>
                <tr>
                    <th>Job No</th>
                    <th>{{ ucfirst($type) }} Number</th>
                    <th>Created Date</th>
                    <th>Mobile</th>
                    <th>Moving Date</th>
                    <th>Amount</th>
                    <th>From</th>
                    <th>To</th>
                    @if ($type == 'invoice')
                        <th>GST Number</th>
                    @endif
                    <th>More Option</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['all'] as $key => $item)
                    <tr>
                        <td><a
                                href="{{ route('bookings.show', $item?->booking?->id) }}">{{ $item?->booking?->job_no }}</a>
                        </td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                {{ $type . '-' . $item?->number }}
                            </span>
                        </td>
                        <td>{{ $item?->created_at?->format('d-m-Y') }}</td>
                        <td>{{ $item?->mobile }}</td>
                        <td>{{ $item?->moving_date }}</td>
                        <td>N/A</td>
                        <td>{{ $item?->from_name }}</td>
                        <td>{{ $item?->to_name }}</td>
                        @if ($type == 'invoice')
                            <td>{{ $item?->gst_number }}</td>
                        @endif

                        <td>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#moreOptionsModal__{{ $item->id }}">
                                <i class="fa fa-plus"></i>
                                {{ ucfirst($type) }}
                            </button>
                        </td>

                    </tr>
                    {{-- ------------ More Option Modal --------------------- --}}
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
                                        <a href="{{ route('bills.edit', ['id' => $item->id, 'type' => $type]) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a href="{{ route('bills.destroy', ['id' => $item->id, 'type' => $type]) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-trash"></i>
                                            Cancel</a>
                                        @if ($type == 'bill')
                                            <a href=" {{ route('reminder.index', $item->id) }}"
                                                class="btn btn-light m-2">
                                                <i class="fa fa-eye"></i>
                                                Remark View </a>
                                        @else
                                            <a href="{{ route('bills.show', ['id' => $item->id, 'type' => $type]) }}"
                                                class="btn btn-light m-2">
                                                <i class="fa fa-eye"></i>
                                                Details </a>
                                        @endif
                                        <a href="{{ route('bills.receipt', ['id' => $item->id, 'type' => $type]) }}"target="_blank"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i>
                                            view {{ ucfirst($type) }}</a>
                                        <a href="{{ route('bills.viewPdf', ['id' => $item->id, 'type' => $type]) }}"target="_blank"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i> View {{ ucfirst($type) }} PDF
                                        </a>
                                        <a href="{{ route('bills.downloadPdf', ['id' => $item->id, 'type' => $type]) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-download"></i> Download {{ ucfirst($type) }} PDF
                                        </a>
                                        @if (isset($item?->id))
                                            <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                                data-bs-target="#shareModal__{{ $item->id }}">
                                                <i class="bi bi-share"></i> Share
                                            </button>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- signature modal --}}
                    <div class="modal fade" id="signatureModal__{{ $item->id }}" tabindex="-1"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Upload Stamp with Signature</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('bills.uploadSignature', $item->id) }}" method="POST"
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
                    </div>
                @endforeach
            </tbody>


        </x-auth.datatable>
    </x-auth.card>
    @if (isset($item?->id))
        <!-- Modal -->
        <div class="modal fade" id="shareModal__{{ $item->id }}" tabindex="-1" aria-labelledby="shareModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="shareModalLabel">Share Via</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-wrap gap-2">
                            <form action="{{ route('bookings.share_with_customer') }}" method="POST">
                                @csrf
                                <input type="hidden" name="booking_id" value="{{ $item?->booking?->id }}">
                                <input type="hidden" name="share_option_customer" value="email">
                                <input type="hidden" name="type" value="billing">
                                <button type="submit" class="btn btn-primary mb-2">
                                    <i class="fas fa-envelope"></i> Email
                                </button>
                            </form>


                            <button type="button" class="btn btn-success mb-2"
                                onclick="shareViaWhatsAppCustomer('{{ $item?->booking?->id }}')">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-layouts.auth>
<script>
    @if(isset($item) && isset($item->id))
        function shareViaWhatsAppCustomer(bookingId) {
            const domain = '{{ env('APP_URL') }}';
            const bookingUrl = `${domain}/{{ $type }}/details/{{ $item->booking->id }}/{{ $type }}`;
const whatsappUrl = `https://wa.me/?text=Check%20Out%20{{ $type }}%20Details%20${encodeURIComponent(bookingUrl)}`;
            window.open(whatsappUrl, '_blank');
        }
    @else
        console.log('Item or item.id is not set.');
    @endif
</script>

