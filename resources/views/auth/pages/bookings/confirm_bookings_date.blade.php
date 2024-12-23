@php
    $requestedDate = request()->date;
    $isTodayOrTomorrow =
        $requestedDate == today()->toDateString() || $requestedDate == today()->addDay()->toDateString();
@endphp

<x-layouts.auth page-title="Confirm Bookings for {{ request()->date }}"
    sub-title="Manage all confirmed bookings according to the selected date">
    <x-auth.card card-header="">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-12">

                    <!-- Table Section -->
                    <div class="table-responsive shadow-sm rounded-lg">
                        <table class="table table-hover table-striped table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Job Number</th>
                                    <th scope="col">From</th>
                                    <th scope="col">To</th>
                                    {{-- @if ($isTodayOrTomorrow) --}}
                                    <th scope="col">Total Amount</th>
                                    {{-- @endif --}}
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['all'] as $key => $item)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>
                                            <span class="badge bg-danger p-2">
                                                <a href="{{ route('bookings.show', $item->id) }}"
                                                    class="text-white">{{ $item->job_no }}</a>
                                            </span>
                                        </td>
                                        <td>
                                            <span>{{ $item->from }}</span>
                                        </td>
                                        <td>
                                            <span>{{ $item->to }}</span>
                                        </td>

                                        <td>
                                            <span>{{ $item->tab10->units[9] ?? '0 $' }}</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-info btn-sm"
                                                onclick="toggleDetails('{{ $item->id }}')">
                                                <i class="fa fa-eye"></i> View Details
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Hidden Details Row -->
                                    <tr id="details-{{ $item->id }}" class="details-row" style="display: none;">
                                        <td colspan="6">
                                            <div class="row">
                                                <div class="col-md-12 d-flex flex-wrap gap-3">
                                                    {{-- <a href="{{ route('carconditions.create', $item->id) }}" class="btn btn-outline-warning">
                                                    <i class="align-middle me-1 fas fa-plus"></i> Add Vehicle
                                                </a> --}}
                                                    <x-add-vehicle referid="{{ $item->id }}" type="Booking"
                                                        :bookingdata="$item" />
                                                    <x-add-crew referid="{{ $item->id }}" type="Booking"
                                                        :bookingdata="$item" />

                                                    <x-booking-status :itemdata="$item" changedate="true" />
                                                     <label for="">Complete Booking</label>
                                                    <x-complete-booking :booking="$item" />
                                                    <x-cancel-booking bookingid="{{ $item->id }}" />

                                                    @if ($isTodayOrTomorrow)
                                                        <x-add-dispatch-note referid="{{ $item->id }}" />
                                                        <x-share-with-team-modal :itemdatateam="$item" />
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </x-auth.card>
    <script>
        function toggleDetails(id) {
            const detailsRow = document.getElementById(`details-${id}`);
            detailsRow.style.display = detailsRow.style.display === 'none' ? 'table-row' : 'none';
        }
    </script>
</x-layouts.auth>
