@php
    use App\Helper\BookingStatus;
@endphp

<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#statusModal-{{ $itemdata->id }}">
    {{ $itemdata->status }}
</button>

<div class="modal fade" id="statusModal-{{ $itemdata->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="modalLabel-{{ $itemdata->id }}" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">
            <x-auth.form form-action="{{ route('bookings.change_status') }}"
                formId="changeStatusForm-{{ $itemdata->id }}">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalLabel-{{ $itemdata->id }}">Change
                        status for {{ $itemdata->job_no }}</h1>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $itemdata->id }}">

                    <select name="status_change" id="status_change" class="">
                        <option value="" selected disabled>Booking status</option>
                        @foreach (BookingStatus::cases() as $bookingstatus)
                            @if ($bookingstatus->name !== BookingStatus::ALL->name)
                                <option value="{{ $bookingstatus->value }}"
                                    {{ $itemdata->status == $bookingstatus->value ? 'selected disabled' : '' }}>
                                    {{ $bookingstatus->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" id="changeStatusButton-{{ $itemdata->id }}" class="btn btn-primary">Change
                        Status</button>
                </div>
            </x-auth.form>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmChangeModal-{{ $itemdata->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Shifting Date Change</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to change the shifting date?</p>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                <button type="button" id="confirmChangeButton-{{ $itemdata->id }}"
                    class="btn btn-primary">Yes</button>

            </div>
        </div>
    </div>
</div>

<!-- Moving Date Modal -->
<div class="modal fade" id="changeMovingDateModal-{{ $itemdata->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Shifting Date</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <x-auth.form form-action="{{ route('bookings.change_date') }}"
                formId="changeDateForm-{{ $itemdata->id }}">
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $itemdata->id }}">
                    <input type="date" name="moving_date" value="{{ $itemdata->tab2?->moving_date }}"
                        class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="saveDateButton-{{ $itemdata->id }}" class="btn btn-primary">Save
                        Date</button>
                </div>
            </x-auth.form>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @foreach ($bookingdata as $index => $item)
            let confirmChangeModal_{{ $index }} = new bootstrap.Modal(document.getElementById(
                'confirmChangeModal-{{ $item->id }}'));
            let changeMovingDateModal_{{ $index }} = new bootstrap.Modal(document.getElementById(
                'changeMovingDateModal-{{ $item->id }}'));
            let changeStatusButton_{{ $index }} = document.getElementById(
                'changeStatusButton-{{ $item->id }}');
            let confirmChangeButton_{{ $index }} = document.getElementById(
                'confirmChangeButton-{{ $item->id }}');
            let saveDateButton_{{ $index }} = document.getElementById(
                'saveDateButton-{{ $item->id }}');
            let formChangeStatus_{{ $index }} = document.getElementById(
                'changeStatusForm-{{ $item->id }}');
            let formChangeDate_{{ $index }} = document.getElementById(
                'changeDateForm-{{ $item->id }}');

            changeStatusButton_{{ $index }}.addEventListener('click', function() {
                let statusSelect = document.querySelector(
                    `#statusModal-{{ $item->id }} select[name="status_change"]`).value;

                if (statusSelect === 'saved' || statusSelect === 'quoted') {
                    confirmChangeModal_{{ $index }}.show();
                    confirmChangeButton_{{ $index }}.onclick = function() {
                        confirmChangeModal_{{ $index }}.hide();
                        changeMovingDateModal_{{ $index }}.show();
                    };
                    saveDateButton_{{ $index }}.onclick = function() {
                        formChangeDate_{{ $index }}.submit();
                    };
                } else {
                    formChangeStatus_{{ $index }}.submit();
                }
            });
        @endforeach
    });
</script>
