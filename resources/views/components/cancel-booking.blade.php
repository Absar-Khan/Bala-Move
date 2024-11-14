<button type="button" class="ms-3 btn btn-primary" data-bs-toggle="modal"
    data-bs-target="#cancelBooking-{{ $bookingid }}">
    Cancel Booking
</button>

<div class="modal fade" id="cancelBooking-{{ $bookingid }}" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="cancelBooking-{{ $bookingid }}Label" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-5" id="cancelBooking-{{ $bookingid }}Label">Cancel Booking</h1>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel your booking?</p>
            </div>
            <div class="modal-footer">
                <x-auth.form form-action="{{ route('bookings.cancel') }}">
                    <input type="hidden" name="booking_id" value="{{ $bookingid }}">
                    <button type="submit" class="btn btn-primary">Yes</button>
                </x-auth.form>
            </div>
        </div>
    </div>
</div>
