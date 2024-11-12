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
        <hr>

        <div class="row">
            <div class="col-md-6">
                <p class="mt-2"><i class="me-2 fa fa-user" aria-hidden="true"></i> {{ $data?->name }}
                </p>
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
    </x-auth.card>

    <x-auth.card card-header="Tagging Representatives"></x-auth.card>

    <x-auth.card card-header="Shifting Date">
        <div class="row">
            @if ($data->status !== BookingStatus::ONSITE->value)
                <div class="col-md-3">
                    <div class="text-muted">Service Type</div>
                    <strong>{{ is_array($data?->service_type) ? implode(', ', $data?->service_type) : $data?->service_type }}</strong>

                </div>
                <div class="col-md-3 text-md-end">
                    <div class="text-muted">Time</div>
                    <strong>{{ $data?->tab2?->time }}</strong>
                </div>
            @endif

            <div class="col-md-3 text-center">
                <div class="text-muted">Moving Date</div>
                <strong>{{ $data?->tab2?->moving }}</strong>
            </div>

            @if ($data->status === BookingStatus::ONSITE->value)
                <div class="col-md-3 text-md-end">
                    <div class="text-muted">Visit Date</div>
                    <strong>{{ $data?->tab2?->visit_date }}</strong>
                </div>
            @endif
        </div>
    </x-auth.card>

    @if ($data->status !== BookingStatus::ONSITE->value)
        <x-auth.card card-header="Inventory ( tab 3 )"></x-auth.card>

        <x-auth.card card-header="From">
            <div class="row">
                @if ($data->tab4 !== null)
                    @if (is_array($data?->tab4?->full_address_from))
                        @foreach ($data?->tab4?->full_address_from as $index => $fullAddressFrom)
                            <div class="col-5">
                                <div><strong>Full Address: </strong>{{ $fullAddressFrom }}</div>

                                <div><strong>Size: </strong>
                                    {{-- Directly access the array value for size --}}
                                    {{ $data?->tab4?->size[$index] ?? 'N/A' }}
                                </div>

                                <div><strong>Floor: </strong>{{ $data?->tab4?->floor_from[$index] ?? 'N/A' }}</div>

                                <div><strong>Lift: </strong>{{ $data?->tab4?->lift_from[$index] ?? 'N/A' }}</div>

                                <div class="mb-2"><strong>Distance:
                                    </strong>{{ $data?->tab4?->distance_from[$index] ?? 'N/A' }}</div>
                            </div>
                        @endforeach
                    @endif
                @endif
            </div>
        </x-auth.card>

        <x-auth.card card-header="To">
            <div class="row">
                @if ($data->tab5 !== null)
                    @if (is_array($data?->tab5?->full_address_to))
                        @foreach ($data?->tab5?->full_address_to ?? [] as $index => $fullAddressTo)
                            <div class="col-5">
                                <div><strong>Full Address: </strong>{{ $fullAddressTo }}</div>

                                <div><strong>Size: </strong>
                                    {{ $data?->tab5?->size_to[$index] ?? 'N/A' }}
                                </div>

                                <div><strong>Floor: </strong>{{ $data?->tab5?->floor_to[$index] ?? 'N/A' }}</div>

                                <div><strong>Lift: </strong>{{ $data?->tab5?->lift_to[$index] ?? 'N/A' }}</div>

                                <div class="mb-2"><strong>Distance:
                                    </strong>{{ $data?->tab5?->distance_to[$index] ?? 'N/A' }}</div>
                            </div>
                        @endforeach
                    @endif
                @endif
            </div>
        </x-auth.card>

        <x-auth.card card-header="Additional Details">
            <div class="row">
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
        </x-auth.card>

        <x-auth.card card-header="Additional Services">
            <div class="row">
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
        </x-auth.card>

        <x-auth.card card-header="Notes">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <div class="bg-light p-2 rounded">
                        <div class="text-muted">Note for Customer</div>
                        <strong>{{ $data?->tab8?->note_for_customer }}</strong>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="bg-light p-2 rounded">
                        <div class="text-muted">Note for Company</div>
                        <strong>{{ $data?->tab8?->note_for_company }}</strong>
                    </div>
                </div>
            </div>
        </x-auth.card>

        <x-auth.card card-header="Insurance Details">
            <div class="row">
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
        </x-auth.card>

        <x-auth.card card-header="Quotation">
            <div class="mb-3">
                @if (!empty($data?->tab10?->particulars))
                    <div id="quote_form"
                        style="display: {{ $data?->tab10?->save_or_quote === 'quote' ? 'block' : 'none' }};">
                        <div class="row">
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
        </x-auth.card>
    @endif

    <x-auth.card card-header="Booking Reminder">
        <x-slot:header-custom>
            <a href="{{ route('reminder.create', $data->id) }}" class="btn btn-primary text-white"
                rel="noopener noreferrer">
                <i class="align-middle me-1 fas fa-plus"></i> New Reminder</a>
        </x-slot>

        <x-auth.datatable>
            <thead>
                <tr>
                    <th>SR#</th>
                    <th>Note</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Action</th>
                    <th>Created By</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->reminder as $alert)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $alert->note }}</td>
                        <td>{{ $alert->date }}</td>
                        <td>{{ $alert->time }}</td>
                        <td>{{ $alert->status }}</td>
                        <td>{{ $alert->created }}</td>
                        <td> <a href="{{ route('reminder.edit', $alert?->id) }}" class="btn btn-warning btn-sm"> <i
                                    class="fa fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-auth.datatable>
    </x-auth.card>
    @if ($data->status === BookingStatus::CONFIRM->value)
        <x-auth.card card-header="Crew and Vehicle Information">
            @foreach ($data->bilty as $item)
            <div class="col-md-3">
                <div class="text-muted">Crew Details</div>
                <strong>N/A</strong>
            </div>
            <div class="col-md-3">
                <div class="text-muted">Vehicle</div>
                <strong>{{$item?->vehicle_number}}</strong>
            </div>
            <div class="col-md-3">
                <div class="text-muted">Dispatch note</div>
                <strong>N/A</strong>
            </div>
            @endforeach

        </x-auth.card>
    @endif

    @if (
        $data->status === BookingStatus::COMPLETED->value ||
            $data->status === BookingStatus::QUOTED->value ||
            $data->status === BookingStatus::CONFIRM->value)
        <x-auth.card card-header="Payment Details"></x-auth.card>
    @endif

    @if ($data->status === BookingStatus::COMPLETED->value || $data->status === BookingStatus::CONFIRM->value)
        <x-auth.card card-header="Bill / Bilty / Car Condition"></x-auth.card>
    @endif

    <x-auth.card card-header="*Discount"></x-auth.card>

    @if ($data->status === BookingStatus::COMPLETED->value)
        <x-auth.card card-header="Reviews">
            @if ($data?->review->isNotEmpty())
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
    @endif
</x-layouts.auth>
