@php
    use App\Helper\BookingStatus;
@endphp
<div class="form-check form-switch ms-3 mt-3">
    <label class="form-check-label" for="completeBooking-{{ $booking->id }}">
        <span id="bookingStatusLabel-{{ $booking->id }}">
            {{ $booking->status == BookingStatus::COMPLETED->value ? 'Booking Completed' : 'Mark as Completed' }}
        </span>
    </label>
    <input class="form-check-input" type="checkbox" id="completeBooking-{{ $booking->id }}"
        {{ $booking->status == BookingStatus::COMPLETED->value ? 'checked' : '' }}
        onchange="updateBookingStatusLabel({{ $booking->id }}, this.checked)">
</div>

<x-auth.form form-action="{{ route('bookings.complete') }}">
    <div class="modal fade" id="completeBookingModal-{{ $booking->id }}" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="completeBooking-{{ $booking->id }}Label"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="completeBooking-{{ $booking->id }}Label">Complete Booking</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <input type="date" name="completed" id="completed" value="{{ \Carbon\Carbon::parse($booking?->tab2?->moving_date)->format('d-m-Y') }}"
                        class="form-control" max="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>

<script>
    function updateBookingStatusLabel(bookingId, isChecked) {
        const label = document.getElementById(`bookingStatusLabel-${bookingId}`);
        label.textContent = isChecked ? 'Booking Completed' : 'Mark as Completed';
    }

    function changeConfirm(id) {
        let route = "{{ route('bookings.change_confirm') }}"

        $.ajax({
            url: route,
            type: 'POST',
            data: {
                'booking_id': id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                showToaster('success', 'success', 'Status changed');

                setTimeout(function() {
                    location.reload();
                }, 1000);
            },
            error: function(xhr, status, error) {
                let errorMessage = "An error occurred";
                if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.booking_id) {
                    errorMessage = xhr.responseJSON.errors.booking_id[0];
                }

                showToaster('error', 'Error', errorMessage);
            }
        });
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const switchToggle = document.getElementById('completeBooking-{{ $booking->id }}');
        const modalId = 'completeBookingModal-{{ $booking->id }}';

        switchToggle.addEventListener('change', function() {
            if (this.checked) {
                const modal = new bootstrap.Modal(document.getElementById(modalId));
                modal.show();
            }
        });
    });
</script>
