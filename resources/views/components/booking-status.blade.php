@php
    use App\Helper\BookingStatus;
@endphp

@if (isset($changedate))
    <button type="button" class="btn btn-primary" style="white-space:nowrap" data-bs-toggle="modal"
        data-bs-target="#changeMovingDateModal-{{ $itemdata->id }}">
        {{ $itemdata->tab2?->moving_date }}
    </button>
@else
    <button type="button" class="btn btn-primary" style="white-space:nowrap"  data-bs-toggle="modal" data-bs-target="#statusModal-{{ $itemdata->id }}">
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
                    <button type="button" data-bs-toggle="modal"
                        data-bs-target="#changeMovingDateModal-{{ $itemdata->id }}" class="btn btn-primary">Change
                        Status</button>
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
                @if($itemdata->status==BookingStatus::CONFIRM->value)
                <div class="modal-body">
                    <input type="date" name="moving_date" value=""
                        class="form-control" max="{{ now()->format('Y-m-d') }}" >
                </div>
                @else
                <div class="modal-body">
                    <input type="date" name="moving_date" value="{{ $itemdata->tab2?->moving_date ? \Carbon\Carbon::parse($itemdata->tab2->moving_date)->format('Y-m-d') : '' }}"
                        class="form-control" min="{{ now()->format('Y-m-d') }}" >
                </div>
                @endif
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="changeMovingDateButton">Change</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>
