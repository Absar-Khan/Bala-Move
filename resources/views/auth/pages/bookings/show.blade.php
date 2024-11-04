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

            @php
                // Decode the JSON attributes once for efficiency
                $fullAddresses = json_decode($data?->tab4?->full_address_from ?? '[]', true);
                $sizes = json_decode($data?->tab4?->size ?? '[]', true);
                $floors = json_decode($data?->tab4?->floor_from ?? '[]', true);
                $lifts = json_decode($data?->tab4?->lift_from ?? '[]', true);
                $distances = json_decode($data?->tab4?->distance_from ?? '[]', true);
            @endphp

            @foreach ($fullAddresses as $index => $fullAddressFrom)
                <div class="col-5">
                    <div><strong>Full Address: {{ $fullAddressFrom }}</strong></div>

                    <div><strong>Size:
                            @if (isset($sizes[$index]))
                                {{ is_array($sizes[$index]) ? implode(', ', $sizes[$index]) : $sizes[$index] }}
                            @else
                                N/A
                            @endif
                        </strong></div>

                    <div><strong>Floor: {{ $floors[$index] ?? 'N/A' }}</strong></div>
                    <div><strong>Lift: {{ $lifts[$index] ?? 'N/A' }}</strong></div>
                    <div class="mb-2"><strong>Distance: {{ $distances[$index] ?? 'N/A' }}</strong></div>
                </div>
            @endforeach

        </div>



        <hr>
        <div class="row">
            <h3>To</h3>


            @php
                // Function to ensure we're decoding a JSON string properly
function safeJsonDecode($value)
{
    return is_string($value) ? json_decode($value, true) : (array) $value;
}

// Decode the JSON attributes once for efficiency
$fullAddresses = safeJsonDecode($data?->tab5?->full_address_to ?? '[]');
$sizes = safeJsonDecode($data?->tab5?->size ?? '[]');
$floors = safeJsonDecode($data?->tab5?->floor_to ?? '[]');
$lifts = safeJsonDecode($data?->tab5?->lift_to ?? '[]');
$distances = safeJsonDecode($data?->tab5?->distance_to ?? '[]');
            @endphp

            @foreach ($fullAddresses as $index => $fullAddressTo)
                <div class="col-5">
                    <div><strong>Full Address: {{ $fullAddressTo }}</strong></div>

                    <div><strong>Size:
                            @if (isset($sizes[$index]))
                                {{ is_array($sizes[$index]) ? implode(', ', $sizes[$index]) : $sizes[$index] }}
                            @else
                                N/A
                            @endif
                        </strong></div>


                    <div><strong>Floor: {{ $floors[$index] ?? 'N/A' }}</strong></div>
                    <div><strong>Lift: {{ $lifts[$index] ?? 'N/A' }}</strong></div>
                    <div class="mb-2"><strong>Distance: {{ $distances[$index] ?? 'N/A' }}</strong></div>
                </div>
            @endforeach
        </div>



        <hr />

        <div class="row">
            <div class="row">
                <h3>Addetional Details</h3>
                <div class="col-md-4">
                    <div class="text-muted">Special Items</div>
                    <strong>
                        {{ $data?->tab6?->special_items === 'yes' ? 'Yes' : 'No' }}
                    </strong>
                </div>
                @if ($data?->tab6?->special_items === 'yes')
                    <div class="col-md-8">
                        <div class="text-muted">Special Item Details</div>
                        <strong>{{ $data?->tab6?->special_item_details ?? 'N/A' }}</strong>
                    </div>
                @endif
            </div>
        </div>
        <hr />

        <div class="row">
            <h3>Additional Services</h3>
            <div id="additional-services-wrapper">
                @if (!empty($data->tab7['services']))
                    @foreach ($data->tab7['services'] as $index => $service)
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-muted">Service Type</div>
                                <strong>
                                    {{ ucfirst(str_replace('_', ' ', $service)) }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="text-muted">Amount</div>
                                <strong>
                                    {{ $data->tab7['amounts'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted">Quantity</div>
                                <strong>
                                    {{ $data->tab7['quantities'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted">Notes</div>
                                <strong>
                                    {{ $data->tab7['notes'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                        </div>
                        <hr />
                    @endforeach
                @else
                    <div class="text-muted">No additional services selected.</div>
                @endif
            </div>
        </div>



    </x-auth.card>
</x-layouts.auth>
