@php
    use App\Helper\BookingStatus;
@endphp

<select name="status_change" id="status_change" class="">
    <option value="" selected disabled>Booking status</option>
    @foreach (BookingStatus::cases() as $bookingstatus)
        <option value="{{ $bookingstatus->value }}" {{ $status == $bookingstatus->value ? 'selected disabled' : '' }}>
            {{ $bookingstatus->name }}
        </option>
    @endforeach
</select>
