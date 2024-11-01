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
            <div class="row">
                <h3>From</h3>

                @foreach (json_decode($data?->tab4?->full_address_from ?? '[]') as $index => $fullAddressFrom)
                    <div class="col-5">
                        <div><strong>Full Address: {{ $fullAddressFrom }}</strong></div>


                        <div><strong>Size:
                                {{ is_array($sizeData = json_decode($data?->tab4?->size)[$index] ?? null)
                                    ? implode(', ', $sizeData)
                                    : str_replace(['[', ']', '"'], '', $sizeData) }}
                            </strong></div>


                        <div><strong>Floor: {{ json_decode($data?->tab4?->floor_from)[$index] }}</strong></div>
                        <div><strong>Lift: {{ json_decode($data?->tab4?->lift_from)[$index] }}</strong></div>
                        <div class="mb-2"><strong>Distance:
                                {{ json_decode($data?->tab4?->distance_from)[$index] }}</strong></div>
                    </div>
                @endforeach

            </div>
        </div>



        <hr>
        <div class="row">
            <h3>To</h3>
            @foreach (json_decode($data?->tab5?->full_address_to ?? '[]') as $index => $fullAddressTo)
                <div class="col-5">
                    <div><strong>Full Address: {{ $fullAddressTo }}</strong></div>
                    <div>
                        <strong>Size:
                            {{ is_array($data?->tab5?->size) ? implode(', ', array_map('trim', $data->tab5->size)) : $data?->tab5?->size }}</strong>
                    </div>

                    <div><strong>Floor: {{ json_decode($data?->tab5?->floor_to)[$index] }}</strong></div>
                    <div><strong>Lift: {{ json_decode($data?->tab5?->lift_to)[$index] }}</strong></div>
                    <div class="mb-2"><strong>Distance:
                            {{ json_decode($data?->tab5?->distance_to)[$index] }}</strong></div>
                </div>
            @endforeach
        </div>

        <hr />

        {{-- <div class="row">
            <div class="row">
                <h3>Additional Services</h3>

                @foreach ($data?->tab7['services'] as $index => $service)
                    <div class="col-5">
                        <div><strong>Service:
                                {{ match ($service) {
                                    'furniture_removal_fitting' => 'Remove and fitting of basic furniture',
                                    'ac_remove_only' => 'AC remove only',
                                    'ac_fitting_only' => 'AC fitting only',
                                    'ac_remove_fitting' => 'AC remove and fitting',
                                    'tv_remove' => 'TV remove',
                                    'tv_fitting' => 'TV fitting',
                                    'tv_remove_fitting' => 'TV remove and fitting',
                                    'fan_remove' => 'Fan remove',
                                    'fan_fitting' => 'Fan fitting',
                                    'fan_remove_fitting' => 'Fan remove and fitting',
                                    'geaser_remove' => 'Geaser remove',
                                    default => 'Unknown Service',
                                } }}
                            </strong></div>

                        <div><strong>Amount: {{ $data?->tab7['amounts'][$index] ?? '' }}</strong></div>
                        <div><strong>Quantity: {{ $data?->tab7['quantities'][$index] ?? '' }}</strong></div>
                        <div class="mb-2"><strong>Note: {{ $data?->tab7['notes'][$index] ?? '' }}</strong></div>
                    </div>
                @endforeach
            </div>
        </div>

        <hr>
        <div class="row">
            <h3>Notes</h3>


        <hr>
        <div class="row">
            <h3>Notes</h3>

            <div class="col-5">
                <div><strong>{{ __('Note for Customer') }}:</strong></div>
                <div>
                    <strong>
                        {{ isset($data->tab8) && isset($data->tab8->note_for_customer) ? $data->tab8->note_for_customer : 'No note available' }}
                    </strong>
                </div>
            </div>

            <div class="col-5">

                <div><strong>{{ __('Note for Customer') }}:</strong></div>
                <div>
                    <strong>{{ $data->tab8->note_for_customer ?? 'No note available' }}</strong>
                </div>
            </div>

            <div class="col-5">
                <div><strong>{{ __('Note for Company') }}:</strong></div>
                <div>
                    <strong>{{ $data->tab8->note_for_company ?? 'No note available' }}</strong>
                </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <h3>Insurance Details</h3>
            <div class="col-5">
                <div><strong>Amount: {{ $data->tab9->amount ?? 'No amount available' }}</strong></div>
                <div><strong>Premium: {{ $data->tab9->premium ?? 'No premium available' }}</strong></div>
                <div><strong>Type: {{ $data->tab9->type ?? 'No type available' }}</strong></div>
            </div>

        </div>
        <hr>
        <div class="row">
            <h3>Shifting Date</h3>
            <div class="col-12 mb-3">
                <input type="radio" id="save_option" name="save_or_quote" value="save"
                    {{ $data->tab10->save_or_quote === 'save' ? 'checked' : '' }}>
                <label for="save_option">{{ __('Save') }}</label>

                <input type="radio" id="quote_option" name="save_or_quote" value="quote"
                    {{ $data->tab10->save_or_quote === 'quote' ? 'checked' : '' }}>
                <label for="quote_option">{{ __('Quote') }}</label>
            </div>

            <div id="quote_form" style="display: {{ $data->tab10->save_or_quote === 'quote' ? 'block' : 'none' }};">
                <h4 style="color: red;">{{ __('Quote') }}</h4>
                <div class="row mb-3">
                    <div class="col"><strong>{{ __('SR#') }}</strong></div>
                    <div class="col"><strong>{{ __('Particular') }}</strong></div>
                    <div class="col"><strong>{{ __('Unit') }}</strong></div>
                    <div class="col"><strong>{{ __('Amount') }}</strong></div>
                </div>

                @foreach ($data->tab10->particulars as $index => $particular)
                    <div class="row mb-3">
                        <div class="col">
                            <input type="text" class="form-control" value="{{ $index + 1 }}" readonly>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="particulars[]" placeholder="Particular"
                                value="{{ $particular }}" disabled>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="units[]" placeholder="Unit"
                                value="{{ $data->tab10->units[$index] ?? '' }}" disabled>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="amounts[]" placeholder="Amount"
                                value="{{ $data->tab10->amounts[$index] ?? '' }}" disabled>
                        </div>
                    </div>
                @endforeach
            </div>
        </div> --}}

    </x-auth.card>
</x-layouts.auth>
