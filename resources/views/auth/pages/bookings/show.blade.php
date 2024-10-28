@php
    use App\Helper\BookingStatus;
@endphp

<x-layouts.auth page-title="Booking Details" sub-title="This is the booking details of Mr./Miss {{ $data?->name }}">
    <x-auth.card card-header="{{ $data?->company->name }}">
        {{-- @dd($data) --}}
        <div class="row">
            <div class="col-md-4">
                <div class="text-muted">Job No.</div>
                <strong>{{ $data?->job_no }}</strong>
            </div>
            <div class="col-md-4 text-center">
                <div class="text-muted">Current Status</div>
                <strong>{{ $data?->status }}</strong>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="text-muted">Request Date</div>
                <strong>{{ $data?->created_date }}</strong>
            </div>
        </div>
        <hr />

        <div class="row">
            <div class="col-md-6">
                <p class="mt-2"><i class="me-2 fa fa-phone" aria-hidden="true"></i> {{ $data?->mobile_number }}
                </p>
                <p class="mt-2"><i class="me-2 fab fa-fw fa-whatsapp" aria-hidden="true"></i>
                    {{ $data?->whatsaap }}</p>
                <p class="mt-2"><i class="me-2 fa fa-envelope" aria-hidden="true"></i> {{ $data?->email }}</p>
            </div>
            <div class="col-md-6 text-end">
                <p class="mt-2"><i class="me-2 fa fa-user" aria-hidden="true"></i>Assigned Employee
                    <strong>{{ $data?->representative_name() }}</strong>
                </p>

                <p class="mt-2">
                    <i class="me-2 fa fa-building" aria-hidden="true"></i>From
                    <strong>{{ $data?->from }}</strong>
                </p>

                <p class="mt-2">
                    <i class="me-2 fa fa-building" aria-hidden="true"></i>To
                    <strong>{{ $data?->to }}</strong>
                </p>
            </div>
        </div>
        <hr />

        <div class="row">
            <div class="col-md-4">
                <div class="text-muted">Service Type</div>
                <strong>{{ is_array($data?->service_type) ? implode(', ', $data?->service_type) : $data?->service_type }}</strong>

            </div>
            <div class="col-md-4 text-center">
                <div class="text-muted">Moving Date</div>
                <strong>{{ $data?->tab2?->moving }}</strong>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="text-muted">Time</div>
                <strong>{{ $data?->tab2?->time }}</strong>
            </div>
        </div>
        <hr />

        <div class="row">
            <h3>From</h3>
            <p>{{ $data?->tab4?->full_address_from }}</p>
            <strong>{{ is_array($data?->tab4?->size) ? implode(', ', $data?->tab4?->size) : $data?->tab4?->size }}</strong>
            <p>{{ $data?->tab4?->floor_from }}</p>
            <p>{{ $data?->tab4?->lift_from }}</p>
            <p>{{ $data?->tab4?->distance_from }}</p>
        </div>
        <hr>

        <div class="row">
            <h3>To</h3>
            <p>{{ $data?->tab5?->full_address_to }}</p>
            <strong>{{ is_array($data?->tab5?->size) ? implode(', ', $data?->tab5?->size) : $data?->tab5?->size }}</strong>
            <p>{{ $data?->tab5?->floor_to }}</p>
            <p>{{ $data?->tab5?->lift_to }}</p>
            <p>{{ $data?->tab5?->distance_to }}</p>
        </div>
    </x-auth.card>
</x-layouts.auth>
