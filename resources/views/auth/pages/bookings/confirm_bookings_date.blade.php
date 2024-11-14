<x-layouts.auth page-title="Confirm bookings for ( {{ request()->date }} )"
    sub-title="All confirm bookings acourding to date">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            @foreach ($data['all'] as $key => $item)
                <x-auth.card card-header="" header-button="">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-primary p-2">{{ $loop->iteration }}</span>

                        <span class="badge bg-danger p-2">
                            <a href="{{ route('bookings.show', $item->id) }}" class="text-white">{{ $item->job_no }}</a>
                        </span>

                        <span class="badge bg-warning p-2">From: {{ $item->from }}</span>
                        <span class="badge bg-warning p-2">To: {{ $item->to }}</span>

                        <a href="#" class="btn btn-info btn-sm" onclick="toggleDetails('{{ $item->id }}')">
                            <i class="fa fa-eye"></i>
                        </a>
                    </div>

                    <div id="details-{{ $item->id }}" style="display: none;">
                        <div class="row mt-5">
                            <div class="col-md-12 d-flex">
                                <x-add-vehicle referid="{{ $item->id }}" type="Booking" />

                                <x-add-crew referid="{{ $item->id }}" type="Booking" />

                                <x-booking-status :itemdata="$item" changedate="true" />

                                <button type="button" class="ms-2 me-2 btn btn-success"
                                    onclick="changeConfirm('{{ $item->id }}')">
                                    Completed?
                                </button>

                                <x-cancel-booking bookingid="{{ $item->id }}" />
                            </div>
                        </div>
                    </div>

                </x-auth.card>
            @endforeach
        </div>
    </div>

    <script>
        function toggleDetails(id) {
            const detailsRow = document.getElementById(`details-${id}`);
            detailsRow.style.display = detailsRow.style.display === 'none' ? 'table-row' : 'none';
        }
    </script>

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

</x-layouts.auth>
