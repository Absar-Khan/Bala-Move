<x-layouts.auth page-title="Car Condition" sub-title="Car Condition">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Car Details</h5>
            <a href="{{ route('carconditions.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Create
            </a>
        </div>

        <x-auth.datatable>
            <thead>
                <tr>
                    <th>Job No</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Name</th>
                    <th>Car</th>
                    <th>Date</th>
                    <th>More Option</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['all'] as $key => $item)
                    <tr>

                        <td><a
                                href="{{ route('bookings.show', $item?->booking?->id) }}">{{ $item?->booking?->job_no }}</a>
                        </td>
                        <td>{{ $item?->name }}</td>
                        <td>{{ $item?->from }}</td>
                        <td>{{ $item?->to }}</td>
                        <td>{{ $item?->vehicle_type }}</td>
                        <td>{{ $item?->date }}</td>
                        <td>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#moreOptionsModal__{{ $item->id }}">
                                <i class="fa fa-plus"></i>
                                MORE OPTIONS
                            </button>
                        </td>
                    </tr>
                    {{-- ------------ More Option Modal --------------------- --}}
                    <div class="modal fade" id="moreOptionsModal__{{ $item?->id }}" tabindex="-1"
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
                                        <a href="{{ route('carconditions.edit', $item?->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a href="{{ route('carconditions.destroy', $item?->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-trash"></i>
                                            Cancel</a>
                                        <a href="{{ route('carconditions.show', $item?->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i>
                                            VIEW </a>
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
                                <input type="hidden" name="type" value="carcondition">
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
    @if (isset($item) && isset($item->id))
        function shareViaWhatsAppCustomer(bookingId) {
            const domain = '{{ env('APP_URL') }}';
            const bookingUrl = `${domain}/car-condition/details/{{ $item->booking->id }}`;
            const message = `Check Out Car Condition Details: ${bookingUrl}`;
       const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }
    @else
        console.log('Item or item.id is not set.');
    @endif
</script>
