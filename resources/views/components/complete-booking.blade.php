<button type="button" class="ms-3 btn btn-primary" data-bs-toggle="modal"
    data-bs-target="#completeBooking-{{ $booking->id }}">
    Completed?
</button>

<x-auth.form form-action="{{ route('bookings.complete') }}">
    <div class="modal fade" id="completeBooking-{{ $booking->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="completeBooking-{{ $booking->id }}Label" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="completeBooking-{{ $booking->id }}Label">Complete Booking</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <x-auth.input-field type="date" name="completed" id="completed" required="ture"
                        val="{{ $booking->tab2?->moving_date }}" place="" />
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>

<script>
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
