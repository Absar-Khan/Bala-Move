@php
    use App\Helper\BookingStatus;
    use App\Constants\Constants;
    $pagetitle = ucfirst(request()->booking) . ' Bookings';
@endphp

<x-layouts.auth page-title="{{ $pagetitle }}" sub-title="{{ $subTitle }}">
    <div class="row">
        {{-- <div class="col-md-2 col-xl-2">
            <x-auth.card extra-body-class="p-0">
                <x-slot:card-header>
                    <i class="align-middle me-1 fas fa-fw fa-list"></i> Bookings
                </x-slot>

                <div class="list-group list-group-flush" role="tablist">
                    <a class="list-group-item list-group-item-action {{ request()->booking == BookingStatus::NEW->value ? 'active' : '' }}"
                        href="{{ route('bookings.index', BookingStatus::NEW->value) }}">
                        <i class="align-middle me-1 fas fa-question-circle"></i> Enquiry
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->booking == BookingStatus::ONSITE->value || request()->route()->getName() == 'bookings.onsite_create' ? 'active' : '' }}"
                        href="{{ route('bookings.index', BookingStatus::ONSITE->value) }}">
                        <i class="align-middle me-1 fas fa-map-marker-alt"></i> Onsite
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->booking == BookingStatus::CONFIRM->value ? 'active' : '' }}"
                        href="{{ route('bookings.index', BookingStatus::CONFIRM->value) }}">
                        <i class="align-middle me-1 fas fa-check-circle"></i> Confirm
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->booking == BookingStatus::COMPLETED->value ? 'active' : '' }}"
                        href="{{ route('bookings.index', BookingStatus::COMPLETED->value) }}">
                        <i class="align-middle me-1 fas fa-check-double"></i> Completed
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->booking == BookingStatus::LOST->value ? 'active' : '' }}"
                        href="{{ route('bookings.index', BookingStatus::LOST->value) }}">
                        <i class="align-middle me-1 fas fa-times-circle"></i> Lost
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->booking == BookingStatus::BOGUS->value ? 'active' : '' }}"
                        href="{{ route('bookings.index', BookingStatus::BOGUS->value) }}">
                        <i class="align-middle me-1 fas fa-ban"></i> Bogus
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->booking == BookingStatus::SAVED->value ? 'active' : '' }}"
                        href="{{ route('bookings.index', BookingStatus::SAVED->value) }}">
                        <i class="align-middle me-1 fas fa-fw fa-save"></i> Saved
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->booking == BookingStatus::QUOTED->value ? 'active' : '' }}"
                        href="{{ route('bookings.index', BookingStatus::QUOTED->value) }}">
                        <i class="align-middle me-1 fas fa-file-invoice-dollar"></i> Quoted
                    </a>
                </div>
            </x-auth.card>
        </div> --}}

        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="{{ $pagetitle }}" header-button="">
                <x-slot:header-custom>
                    @if (auth()->user()->hasRole(Constants::COMPANY))
                        @if (isset($newBooking))
                            <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => '1']) }}"
                                target="_blank" class="btn btn-primary text-white" rel="noopener noreferrer">
                                <i class="align-middle me-1 fas fa-plus"></i> New
                                Enquiry</a>
                        @endif
                    @endif

                    @if (isset($onSiteVisit))
                        <a href="{{ route('bookings.onsite_create') }}" class="btn btn-primary text-white"
                            rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> New Onsite
                            Visit?</a>
                    @endif


                </x-slot>

                <x-slot:card-header>
                    <select name="booking_status" id="booking_status" class="">
                        <option value="" selected disabled>Select Booking Status</option>
                        @foreach (BookingStatus::cases() as $status)
                            <option value="{{ $status->value }}"
                                {{ request()->booking == $status->value ? 'selected' : '' }}>
                                {{ $status->name }}</option>
                        @endforeach
                    </select>
                </x-slot:card-header>

                {{ $slot }}
            </x-auth.card>
        </div>
    </div>

    <script>
        document.getElementById('booking_status').addEventListener('change', function() {
            var selectedValue = this.value;
            var url = "{{ route('bookings.index', ':status') }}";
            url = url.replace(':status', selectedValue);
            window.location.href = url;
        });
    </script>
</x-layouts.auth>
