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
                    <input type="hidden" name="booking_id" value="{{ $itemdata->id }}">
                    <input type="hidden" name="status_change" value="{{ BookingStatus::CONFIRM }}">
                    <div class="mb-3">
                        <label for="discount" class="form-label">Discount Percentage</label>
                        <input type="number" class="form-control" name="discount" id="discount" min="0"
                            max="100" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Discount</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>
