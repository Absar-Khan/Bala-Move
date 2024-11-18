@php
    $requestedDate = request()->date;
    $isTodayOrTomorrow =
        $requestedDate == today()->toDateString() || $requestedDate == today()->addDay()->toDateString();
@endphp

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

                        @if ($isTodayOrTomorrow)
                            <span class="badge bg-success p-2">{{ $item?->bill?->total_amount ?? '0 $' }}</span>
                        @endif

                        <a href="#" class="btn btn-info btn-sm" onclick="toggleDetails('{{ $item->id }}')">
                            <i class="fa fa-eye"></i>
                        </a>
                    </div>

                    <div id="details-{{ $item->id }}" style="display: none;">
                        <div class="row mt-5">
                            <div class="col-md-12 d-flex">
                                <a href="{{ route('carconditions.create', $item->id) }}" class="btn btn-warning me-3"><i
                                        class="align-middle me-1 fas fa-plus"></i> Add
                                    Vehicle</a>
                                <x-add-crew referid="{{ $item->id }}" type="Booking" />
                                <x-booking-status :itemdata="$item" changedate="true" />
                                <x-complete-booking :booking="$item" />
                                <x-cancel-booking bookingid="{{ $item->id }}" />

                                @if ($isTodayOrTomorrow)
                                    <x-add-dispatch-note referid="{{ $item->id }}" />
                                    <x-share-with-team-modal :itemdatateam="$item" />
                                @endif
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

</x-layouts.auth>
