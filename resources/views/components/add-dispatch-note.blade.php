@if ($bookingdata->dispatch_note == null || request()->route()->getName() == 'bookings.show')
    <button type="button" class="me-3 btn btn-warning" data-bs-toggle="modal"
        data-bs-target="#addDispatchNote{{ $booking_id }}">
        Add Dispatch
    </button>
@elseif(request()->route()->getName() != 'bookings.show')
    @if ($bookingdata?->dispatch_note)
        <div class="mt-3">
            <span class="badge bg-info text-white" data-bs-toggle="tooltip" data-bs-placement="top"
                title="Dispatch Note: {{ $bookingdata?->dispatch_note }}">
                Dispatch Note: {{ $bookingdata?->dispatch_note }}
            </span>
        </div>
    @else
        <div class="mt-3">
            <span class="badge bg-secondary text-white" data-bs-toggle="tooltip" data-bs-placement="top"
                title="No Dispatch Note Assigned">
                No Dispatch Note
            </span>
        </div>
    @endif
@endif

<x-auth.form form-action="{{ route('bookings.add_dispatch') }}">
    <div class="modal fade" id="addDispatchNote{{ $booking_id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="addDispatchNote{{ $booking_id }}Label" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addDispatchNote{{ $booking_id }}Label">Add Dispatch Note</h1>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $booking_id }}">

                    <x-auth.text-area name="dispatch" id="dispatch" place="Add Dispatch Note" val=""
                        required="true" />

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>
