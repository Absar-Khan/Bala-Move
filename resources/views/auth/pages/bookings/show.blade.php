@php
    use App\Helper\BookingStatus;
@endphp

<x-layouts.auth page-title="Booking Details" sub-title="This is the booking details of Mr./Miss {{ $data?->name }}">
    <x-auth.card card-header="{{ $data?->company->name }}">
        <x-slot:header-custom>
            <x-booking-status :itemdata="$data" />
        </x-slot>

        <div class="row">
            <div class="col-md-6">
                <div class="text-muted">Job No.</div>
                <strong>{{ $data?->job_no }}</strong>
            </div>

            <div class="col-md-6 text-md-end">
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
            <div class="col-md-3">
                <div class="text-muted">Service Type</div>
                <strong>{{ is_array($data?->service_type) ? implode(', ', $data?->service_type) : $data?->service_type }}</strong>

            </div>
            <div class="col-md-3 text-center">
                <div class="text-muted">Moving Date</div>
                <strong>{{ $data?->tab2?->moving }}</strong>
            </div>
            <div class="col-md-3 text-md-end">
                <div class="text-muted">Time</div>
                <strong>{{ $data?->tab2?->time }}</strong>
            </div>
        </div>
        <hr />
        <div class="row">
            <h3>Additional Details</h3>
            <div class="col-md-3">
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
        <hr />

        <div class="row">
            <h3>Additional Services</h3>
            <div id="additional-services-wrapper">
                @if (!empty($data?->tab7['services']))
                    @foreach ($data?->tab7['services'] as $index => $service)
                        <div class="row mb-2">
                            <div class="col-md-3">
                                <div class="text-muted">Service Type</div>
                                <strong>
                                    {{ ucfirst(str_replace('_', ' ', $service)) }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="text-muted">Amount</div>
                                <strong>
                                    {{ $data?->tab7['amounts'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted">Quantity</div>
                                <strong>
                                    {{ $data?->tab7['quantities'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted">Notes</div>
                                <strong>
                                    {{ $data?->tab7['notes'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-muted">No additional services selected.</div>
                @endif
            </div>
        </div>
        <hr>

        <div class="row">
            <h3>Note</h3>
            <div class="col-md-3 ">
                <div class="text-muted">Note for Customer</div>
                <strong>{{ $data?->tab8?->note_for_customer }}</strong>
            </div>
            <div class="col-md-3 text-center">
                <div class="text-muted">Note for Company</div>
                <strong>{{ $data?->tab8?->note_for_company }}</strong>
            </div>
        </div>
        <hr />

        <div class="row">
            <h3>Insurance</h3>
            <div class="col-md-3">
                <div class="text-muted">Amount</div>
                <strong>{{ $data?->tab9?->amount }}</strong>
            </div>
            <div class="col-md-3">
                <div class="text-muted">Premium</div>
                <strong>{{ $data?->tab9?->premium }}</strong>
            </div>
            <div class="col-md-3">
                <div class="text-muted">Type</div>
                <strong>{{ $data?->tab9?->type }}</strong>
            </div>
        </div>
        <hr />

        <div class="mb-3">
            @if (!empty($data?->tab10?->particulars))
                <div id="quote_form"
                    style="display: {{ $data?->tab10?->save_or_quote === 'quote' ? 'block' : 'none' }};">
                    <h4 style="color: red;">{{ __('Quote') }}</h4>
                    <div class="row">
                        <h3>{{ __('Particulars') }}</h3>
                        <div id="quote-wrapper">

                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <div class="text-muted">SR#</div>

                                </div>
                                <div class="col-md-3">
                                    <div class="text-muted">{{ __('Particular') }}</div>

                                </div>
                                <div class="col-md-3 text-center">
                                    <div class="text-muted">{{ __('Unit') }}</div>

                                </div>
                                <div class="col-md-3 text-center">
                                    <div class="text-muted">{{ __('Amount') }}</div>

                                </div>
                            </div>
                            @foreach ($data?->tab10?->particulars as $index => $particular)
                                <div class="row mb-2">
                                    <div class="col-md-3">
                                        <strong>{{ $index + 1 }}</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>{{ $particular }}</strong>
                                    </div>
                                    <div class="col-md-3 text-center">

                                        <strong>{{ $data?->tab10?->units[$index] ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="col-md-3 text-center">

                                        <strong>{{ $data?->tab10?->amounts[$index] ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>
            @else
                <div class="text-muted">No particulars available.</div>
            @endif
        </div>
        <h3>Reviews</h3>
        @if($data?->review->isNotEmpty())
        <div class="mb-3">
            @foreach ($data?->review as $item)
                <div class="card p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">{{ $item->created_at->format('Y-m-d') }}</span>
                        <span class="text-primary">{{ $item->booking->status }}</span>
                    </div>
                    <div class="text-muted">
                        <strong>{{ $item->user->name }}</strong>
                    </div>
                    <div>
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $item->star)
                                <i class="bi bi-star-fill" style="color: gold;"></i>
                            @else
                                <i class="bi bi-star text-muted"></i>
                            @endif
                        @endfor
                    </div>
                    <div class="mt-2">
                        <p class="mb-0">{{ $item->message }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        @else
        <div class="text-muted">No reviews available.</div>
        @endif

    </x-auth.card>
</x-layouts.auth>
