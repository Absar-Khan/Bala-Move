@php
    use App\Helper\BookingStatus;
    $pagetitle = ucfirst(request()->booking) . ' Bookings';
@endphp

<x-layouts.auth page-title="{{ $pagetitle }}" sub-title="{{ $subTitle }}">
    <div class="row">
        <div class="col-md-2 col-xl-2">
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
        </div>

        <div class="col-md-10 col-xl-10">
            {{ $slot }}
        </div>
    </div>
</x-layouts.auth>
