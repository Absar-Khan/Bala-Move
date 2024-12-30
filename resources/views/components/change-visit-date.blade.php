<div>
    @if (isset($changevisitdate))
    <button type="button" class="btn btn-primary" style="white-space:nowrap" data-bs-toggle="modal"
        data-bs-target="#changevisitDateModal-{{ $itemdata?->id }}">
        {{ $itemdata?->tab2?->visit_date }}
    </button>
    @endif
<x-auth.form  form-action="{{route('bookings.change_visit_date')}}">
    <div class="modal fade" id="changevisitDateModal-{{ $itemdata?->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Visit Date</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <input type="hidden" name="booking_id" id="booking_id" value="{{$itemdata?->id}}">
                <div class="modal-body">
                    <input type="date" name="visit_date" id="visit_date" value="{{ $itemdata?->tab2?->visit_date ? \Carbon\Carbon::parse($itemdata?->tab2?->visit_date)->format('Y-m-d') : '' }}"
                        class="form-control" max="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="changevisitedate">Change</button>
                </div>
            </div>
        </div>
    </div>
</div>
</x-auth.form>
{{-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#changevisitedate').on('click', function(e) {
            e.preventDefault();
            var booking_id = $('#booking_id').val();
            var visit_date = $('#visit_date').val();
            $.ajax({
                url: '{{ route('bookings.change_visit_date') }}',
                type: 'POST',
                data: {
                    booking_id: booking_id,
                    visit_date: visit_date,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $('#changevisitDateModal-{{ $itemdata->id }}').modal('hide');
                    alert('Visit date changed successfully!');
                    location.reload();
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.statusText);
                }
            });
        });
    });
</script> --}}
