<x-layouts.auth page-title="{{ ucfirst($type) }}" sub-title="{{ ucfirst($type) }}">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">

            <h5>{{ ucfirst($type) }} Details</h5>
            <div class="d-flex justify-content-end">
                @if($type=='invoice')
                <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#shareToCAModal">
                    <i class="fa fa-share"></i>
                    Share to CA
                </a>
                @endif
                <a href="{{ route('bills.create', ['type' => $type]) }}" class="btn btn-primary mx-2">
                    <i class="fa fa-plus"></i>
                    Create {{ ucfirst($type) }}
                </a>
            </div>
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
                    {{-- @if ($type == 'invoice')
                        <th>GST Number</th>
                    @endif --}}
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
                            {{-- @dd($item->type=='bill') --}}
                            @if ($item->type == 'bill')
                                <span
                                    class="badge bg-warning text-dark">{{ ucfirst($type) . '-' . $item?->number }}</span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    {{ ucfirst($type) . '-' . $item?->number }}
                                </span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item?->date)->format('d-m-Y') }}</td>
                        <td>{{ $item?->mobile }}</td>
                        <td>{{ \Carbon\Carbon::parse($item?->moving_date)->format('d-m-Y')}}</td>
                        <td>{{ $item?->total }}</td>
                        <td>{{ $item?->from_name }}</td>
                        <td>{{ $item?->to_name }}</td>
                        {{-- @if ($type == 'invoice')
                            <td>{{ $item?->gst_number }}</td>
                        @endif --}}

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
                                                Reminder View </a>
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
                                                data-bs-target="#customerModal_{{ $item->id }}_{{ $type }}_{{ $loop->index }}">
                                                <i class="bi bi-share"></i> Share
                                            </button>
                                            <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                                data-bs-target="#reminderModal_{{ $item->id }}">
                                                <i class="bi bi-bell"></i> Reminder
                                            </button>
                                            <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                                data-bs-target="#noteModal_{{ $item->id }}">
                                                <i class="bi bi-journal-text"></i> Note
                                            </button>
                                            <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                                data-bs-target="#tagModal_{{ $item->id }}">
                                                <i class="bi bi-tag"></i> Tag
                                            </button>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade"
                        id="customerModal_{{ $item->id }}_{{ $type }}_{{ $loop->index }}" tabindex="-1"
                        aria-labelledby="customerModalLabel_{{ $item->id }}_{{ $type }}_{{ $loop->index }}"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-top">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"
                                        id="customerModalLabel_{{ $item->id }}_{{ $type }}_{{ $loop->index }}">
                                        Share {{ ucfirst($type) }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-wrap gap-2">
                                        <form
                                            action="{{ route('bookings.share_pdf_detail_on_email', ['id' => $item->id]) }}"
                                            method="POST">
                                            @csrf
                                            <input type="hidden" name="booking_id" value="{{ $item->booking->id }}">
                                            <input type="hidden" name="share_option_customer" value="email">
                                            <input type="hidden" name="type" value="{{ $type }}">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-envelope"></i> Share via Email
                                            </button>
                                        </form>
                                        <button
                                            id="shareButton_{{ $item->id }}_{{ strtolower($type) }}_{{ $loop->index }}"
                                            class="btn btn-success" onclick="shareButtonWhatsapp(this)"
                                            data-type="{{ strtolower($type) }}"
                                            data-booking-id="{{ $item->id }}">


                                            <i class="fab fa-whatsapp"></i> Share on WhatsApp
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>


        </x-auth.datatable>
    </x-auth.card>

    <!-- Share to CA Modal -->
    <div class="modal fade" id="shareToCAModal" tabindex="-1" aria-labelledby="shareToCAModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="shareToCAModalLabel">Share to CA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="GET" action="{{ route('bills.shareToCA', ['type' => $type]) }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control"  required  onclick="this.showPicker()">
                        </div>
                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required  onclick="this.showPicker()">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Generate Excel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (isset($item?->id))

        @if (isset($item) && isset($item->id))
            <!-- Reminder Modal -->
            <div class="modal fade" id="reminderModal_{{ $item->id }}" tabindex="-1"
                aria-labelledby="reminderModalLabel_{{ $item->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('bills.update', ['id' => $item->id, 'type' => $type]) }}"
                            method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="reminderModalLabel_{{ $item->id }}">Set Reminder</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <label for="reminderInput_{{ $item->id }}">Reminder:</label>
                                <input type="hidden" name="booking_id" value="{{ $item->booking->id }}">
                                <input type="text" class="form-control" id="reminderInput_{{ $item->id }}"
                                    name="reminder" placeholder="Enter your reminder">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Reminder</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <!-- Note Modal -->
            <div class="modal fade" id="noteModal_{{ $item->id }}" tabindex="-1"
                aria-labelledby="noteModalLabel_{{ $item->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('bills.update', ['id' => $item->id, 'type' => $type]) }}"
                            method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="noteModalLabel_{{ $item->id }}">Add Note</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <label for="noteInput_{{ $item->id }}">Note:</label>
                                <input type="hidden" name="booking_id" value="{{ $item->booking->id }}">
                                <input type="text" class="form-control" id="noteInput_{{ $item->id }}"
                                    name="note" placeholder="Enter your note">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Close</button>
                                <!-- Change this button to type="submit" to submit the form -->
                                <button type="submit" class="btn btn-primary">Save Note</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tag Modal -->
            <div class="modal fade" id="tagModal_{{ $item->id }}" tabindex="-1"
                aria-labelledby="tagModalLabel_{{ $item->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('bills.update', ['id' => $item->id, 'type' => $type]) }}"
                            method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="tagModalLabel_{{ $item->id }}">Add Tag</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <label for="tagInput_{{ $item->id }}">Tag:</label>
                                <input type="hidden" name="booking_id" value="{{ $item->booking->id }}">
                                <input type="text" class="form-control" id="tagInput_{{ $item->id }}"
                                    name="tag" placeholder="Enter your tag">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Close</button>
                                <!-- Change this button to type="submit" to submit the form -->
                                <button type="submit" class="btn btn-primary">Save Tag</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endif
</x-layouts.auth>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    @if (isset($item?->id))
        flatpickr("#reminderInput_{{ $item->id }}", {
            dateFormat: "d-m-Y",
            minDate: "today",
            defaultDate: "today"
        });
    @endif

    @if (isset($item) && isset($item->id))
        async function shareButtonWhatsapp(me) {

            let type = $(me).data('type');
            let bookingId = $(me).data('bookingId');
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


        }
    @endif
</script>
