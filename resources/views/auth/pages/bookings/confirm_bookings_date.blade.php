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
                                            <div class="p-3 border rounded bg-light">
                                                <!-- Section Header -->
                                                <div class="row mb-3">
                                                    <div class="col-md-12">
                                                        <h5 class="fw-bold">Booking Details & Actions</h5>
                                                    </div>
                                                </div>

                                                <!-- Actions Section -->
                                                <div class="row g-3">
                                                    <!-- Add Vehicle -->
                                                    <div class="col-md-4">
                                                        <div class="card h-100">
                                                            <div class="card-header text-center bg-warning text-white">
                                                                <i class="fas fa-car"></i> Add Vehicle
                                                            </div>
                                                            <div class="card-body text-center">
                                                                <x-add-vehicle referid="{{ $item->id }}"
                                                                    type="Booking" :bookingdata="$item" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Add Crew -->
                                                    <div class="col-md-4">
                                                        <div class="card h-100">
                                                            <div class="card-header text-center bg-success text-white">
                                                                <i class="fas fa-users"></i> Add Crew
                                                            </div>
                                                            <div class="card-body text-center">
                                                                <x-add-crew referid="{{ $item->id }}"
                                                                    type="Booking" :bookingdata="$item" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Add Dispatch Note -->
                                                    <div class="col-md-4">
                                                        <div class="card h-100">
                                                            <div class="card-header text-center bg-info text-white">
                                                                <i class="fas fa-file-alt"></i> Dispatch Note
                                                            </div>
                                                            <div class="card-body text-center">
                                                                <x-add-dispatch-note referid="{{ $item->id }}"
                                                                    type="Booking" :bookingdata="$item" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Booking Status -->
                                                    <div class="col-md-4">
                                                        <div class="card h-100">
                                                            <div class="card-header text-center bg-primary text-white">
                                                                <i class="fas fa-calendar-check"></i> Booking Status
                                                            </div>
                                                            <div class="card-body text-center">
                                                                <x-booking-status :itemdata="$item" changedate="true" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Complete Booking -->
                                                    <div class="col-md-4">
                                                        <div class="card h-100">
                                                            <div
                                                                class="card-header text-center bg-secondary text-white">
                                                                <i class="fas fa-check-circle"></i> Complete Booking
                                                            </div>
                                                            <div class="card-body text-center">
                                                                <x-complete-booking :booking="$item" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Cancel Booking -->
                                                    <div class="col-md-4">
                                                        <div class="card h-100">
                                                            <div class="card-header text-center bg-danger text-white">
                                                                <i class="fas fa-times-circle"></i> Cancel Booking
                                                            </div>
                                                            <div class="card-body text-center">
                                                                <x-cancel-booking bookingid="{{ $item->id }}" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Share with Team (if condition is met) -->
                                                    @if ($isTodayOrTomorrow)
                                                        <div class="col-md-4">
                                                            <div class="card h-100">
                                                                <div class="card-header text-center bg-dark text-white">
                                                                    <i class="fas fa-share-alt"></i> Share with Team
                                                                </div>
                                                                <div class="card-body text-center">
                                                                    <x-share-with-team-modal :itemdatateam="$item" />
                                                                </div>
                                                            </div>
                                                        </div>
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
