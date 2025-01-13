@php
    use App\Helper\BookingStatus;
    $filteredBookings = $bookings->filter(function ($booking) {
        return in_array($booking->status, [
            BookingStatus::CONFIRM->value,
            BookingStatus::COMPLETED->value,
            BookingStatus::QUOTED->value
        ]);
    });
@endphp

<x-auth.select2 label="" name="booking_id" id="booking_id" label="{{ $label }}" :data="$filteredBookings"
    column="job_no" existing-id="{{ $existing }}" extra="onchange=getBookingDetail()" />

<script>
    function getBookingDetail() {
        var bookingId = $('#booking_id').val();

        if (bookingId) {
            var url = '{{ route('bookings.booking_show', ':id') }}'.replace(':id', bookingId);

            $.ajax({
                url: url,
                method: 'GET',
                success: function(data) {
                    console.log(data);
                    $('#name').val(data.name);
                    $('#consignor_name').val(data.name);
                    $('#consignee_name').val(data.name);
                    $('#move_from').val(data.move_from);
                    $('#move_to').val(data.move_to);
                    $('#shifting_date').val(data.shifting_date);
                    $('#fromname').val(data.name);
                    $('#toname').val(data.name);

                    $('#mobile_number').val(data.mobile_number);
                    $('#consignor_mobile_number').val(data.mobile_number);
                    $('#consignee_mobile_number').val(data.mobile_number);
                    $('#from_address').val(data.from_address);
                    $('#to_address').val(data.to_address);
                    $('#consignee_to_address').val(data.to_address);
                    $('#email').val(data.email);
                    $('#vehicle_number').val(data.vehicle_number);
                    $('#lr_number').val(data.lr_number);
                },
                error: function(xhr, status, error) {
                    let errorMessage =
                        "An error occurred while fetching the booking details. Please try again later.";

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage += "\nDetails: " + xhr.responseJSON.message;
                    }
                    alert(errorMessage);
                }
            });
        }
    }
</script>
