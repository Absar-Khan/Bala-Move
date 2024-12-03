@php
    use App\Helper\BookingStatus;
@endphp
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#discountModal-{{ $itemdata->id }}">
    <i class="align-middle me-1 fas fa-plus"></i>
    {{ $itemdata->discount ? 'Discount: ' . $itemdata->discount . '%' : 'Add Discount' }}
</button>

<x-auth.form form-action="{{ route('bookings.discount') }}">
    <div class="modal fade" id="discountModal-{{ $itemdata->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="modalLabel-{{ $itemdata->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalLabel-{{ $itemdata->id }}">Add Discount for
                        {{ $itemdata->job_no }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="booking_id-{{ $itemdata->id }}" value="{{ $itemdata->id }}">
                    <input type="hidden" id="status_change-{{ $itemdata->id }}" value="{{ BookingStatus::CONFIRM }}">
                    <div class="mb-3">
                        <label for="discount-{{ $itemdata->id }}" class="form-label">Discount Percentage</label>
                        <input type="number" class="form-control" id="discount-{{ $itemdata->id }}" min="0"
                            max="100" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary save-discount"
                        data-id="{{ $itemdata->id }}">Update Discount</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('click', '.save-discount', function () {
        let itemId = $(this).data('id');
        let bookingId = $(`#booking_id-${itemId}`).val();
        let statusChange = $(`#status_change-${itemId}`).val();
        let discount = $(`#discount-${itemId}`).val();

        $.ajax({
            url: "{{ route('bookings.discount') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                booking_id: bookingId,
                status_change: statusChange,
                discount: discount
            },
            success: function (response) {
                alert('Discount updated successfully!');
                $(`#discountModal-${itemId}`).modal('hide');
            },
            error: function (xhr, status, error) {
                alert('Something went wrong. Please try again.');
                console.error(xhr.responseText);
            }
        });
    });
</script>

