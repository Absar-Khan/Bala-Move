<x-auth.select2 label="" name="booking_id" id="booking_id" label="{{ $label }}" :data="$bookings"
    column="job_no" existing-id="{{$existing}}" extra="onchange=getBookingDetail()" />

<script>
    function getBookingDetail() {
 var bookingId = $('#booking_id').val();
// alert(bookingId)
        if (bookingId) {
            var url = '{{ route('bookings.booking_show', ':id') }}'.replace(':id', bookingId);


            $.ajax({
                url: url,
                method: 'GET',
                success: function(data) {
                    console.log(data);

                    $('#name').val(data.name);
                    $('#move_from').val(data.move_from);
                    $('#move_to').val(data.move_to);
                    $('#shifting_date').val(data.shifting_date);
                },
                error: function() {
                    alert('Error fetching booking details');
                }
            });
        }
    }
</script>
