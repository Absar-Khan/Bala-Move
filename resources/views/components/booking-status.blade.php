@php
    use App\Helper\BookingStatus;
@endphp

@if (isset($changedate))
    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
        data-bs-target="#changeMovingDateModal-{{ $itemdata->id }}">
        {{ $itemdata->tab2?->moving }}
    </button>
@else
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#statusModal-{{ $itemdata->id }}">
        {{ $itemdata->status }}
    </button>
@endif

<x-auth.form id="bookingForm" form-action="{{ route('bookings.change_status') }}">
    <div class="modal fade" id="statusModal-{{ $itemdata->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="modalLabel-{{ $itemdata->id }}" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalLabel-{{ $itemdata->id }}">Change status for
                        {{ $itemdata->job_no }}</h1>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $itemdata->id }}">

                    <select name="status_change" id="status_change" class="form-control">
                        <option value="" selected disabled>Booking status</option>
                        @foreach (BookingStatus::cases() as $bookingstatus)
                            @if ($bookingstatus->name !== BookingStatus::ALL->name)
                                <option value="{{ $bookingstatus->value }}"
                                    {{ $itemdata->status == $bookingstatus->value ? 'selected' : '' }}>
                                    {{ $bookingstatus->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" id="changeStatusButton" onclick="submitStatusChange({{ $itemdata->id }})"
                        class="btn btn-primary">Change Status</button>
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

                <div class="modal-body">
                    <input type="date" name="moving_date" value="{{ $itemdata->tab2?->moving_date }}"
                        class="form-control" onclick="this.showPicker()" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="changeMovingDateButton">Change</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>

<script>
    function submitStatusChange(itemId) {
        let formData = new FormData();
        formData.append('booking_id', itemId);
        formData.append('status_change', document.getElementById('status_change').value);

        $.ajax({
            url: '{{ route('bookings.change_status') }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#statusModal-' + itemId).modal('hide');
                alert('Status changed successfully!');
            },
            error: function(xhr, status, error) {
                alert('Error: ' + error);
            }
        });
    }

    document.getElementById('changeMovingDateButton').addEventListener('click', function(e) {
    let formData = new FormData();
    formData.append('booking_id', '{{ $itemdata->id }}');
    formData.append('moving_date', document.querySelector('input[name="moving_date"]').value);
    formData.append('_token', "{{csrf_token()}}");

    let xhr = new XMLHttpRequest();
    xhr.open('POST', '{{ route('bookings.change_status') }}', true);

    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById('changeMovingDateModal-{{ $itemdata->id }}').classList.remove('show');
            alert('Moving date changed successfully!');
        } else {
            alert('Error: ' + xhr.statusText);
        }
    };

    xhr.onerror = function() {
        alert('Error: ' + xhr.statusText);
    };

    xhr.send(formData);
});

</script>

<script>
    function changeStatusButton(id) {
        $('#statusModal-' + id).modal('hide')
        $('#changeMovingDateModal-' + id).modal('show')
    }
</script>
