@php
    use App\Helper\BookingStatus;
@endphp

<x-layouts.auth page-title="Booking Details" sub-title="This is the booking details of Mr./Miss {{ $data?->name }}">
    <x-auth.card card-header="{{ $data?->company->name }}">
        <x-slot:header-custom>
            <div class="d-flex justify-content-start gap-2">
                <x-booking-status :itemdata="$data" />

                <x-share-with-customer-modal :itemdatacustomer="$data" />
                <x-share-with-team-modal :itemdatateam="$data" />
            </div>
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

    <x-auth.card card-header="Tagging Representatives">
        @foreach ($data->representative as $item)
            <div class="text-muted">{{ $item->user->name }}</div>
        @endforeach
        <x-slot:header-custom>
            <x-auth.form form-action="{{ route('representatives.store') }}" enctype="">
                <input type="hidden" name="booking_id" value="{{ $data->id }}">
                <x-auth.employee-list label="" />
                <x-auth.input-button btn-class="mb-3 mt-2" btn-type="submit" btn-value="{{ __('Tag') }}" />
            </x-auth.form>
        </x-slot>
    </x-auth.card>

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
                    <strong>{{ $item?->vehicle_number }}</strong>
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
        <x-auth.card card-header="Payment Details">

            @foreach ($data->bilty as $item)
                <h3 style="margin-top: 0;">Payment Details</h3>
                <ul>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Freight:</strong> {{ $item->freight }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">To Pay:</strong> {{ $item->to_pay }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Payable At:</strong>
                        {{ $item->payable_at }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Packing Charges:</strong>
                        {{ $item->packing }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Loading Charges:</strong>
                        {{ $item->loading }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Unloading Charges:</strong>
                        {{ $item->unloading }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Other Charges:</strong>
                        {{ $item->other_charges }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">GST Payable:</strong>
                        {{ $item->gst_payable }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Status:</strong> {{ $item->status }}
                    </li>
                </ul>
            @endforeach
        </x-auth.card>
    @endif

    @if ($data->status === BookingStatus::COMPLETED->value || $data->status === BookingStatus::CONFIRM->value)
        <x-auth.card card-header="Bill / Bilty / Car Condition">
            <h3>Bill</h3>
            <hr />
            @foreach ($data->bill as $item)
                <ul>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Name:</strong> {{ $item->name }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Receipt Number:</strong>
                        {{ $item->receipt_number }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Move From:</strong>
                        {{ $item->move_from }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Move To:</strong> {{ $item->move_to }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Payment Type:</strong>
                        {{ $item->payment_type }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Payment Amount:</strong>
                        {{ $item->payment_amount }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Balance:</strong> {{ $item->blance }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Total:</strong> {{ $item->total }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Shifting Date:</strong>
                        {{ $item->shifting_date }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Payment Mode:</strong>
                        {{ $item->payment_mode }}</li>
                </ul>
            @endforeach
            <h3>Bilty</h3>
            <hr />
            @foreach ($data->bilty as $item)
                <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1; min-width: 300px;">
                        <h3 style="margin-top: 0;">Bilty</h3>
                        <ul>
                            <li><strong style="font-weight: 700; margin-right: 10px;">LR Number:</strong>
                                {{ $item->lr_number }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">LR Date:</strong>
                                {{ $item->lr_date }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Move From:</strong>
                                {{ $item->from_location }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Move To:</strong>
                                {{ $item->to_location }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Vehicle Number:</strong>
                                {{ $item->vehicle_number }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Risk Carrier:</strong>
                                {{ $item->risk_carrier }}</li>
                        </ul>
                    </div>

                    <div style="flex: 1; min-width: 300px;">
                        <h3 style="margin-top: 0;">Consignor</h3>
                        <ul>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Name:</strong>
                                {{ $item->consignor_name }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Pincode:</strong>
                                {{ $item->consignor_pincode }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Address:</strong>
                                {{ $item->consignor_address }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Mobile:</strong>
                                {{ $item->consignor_mobile }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">GST:</strong>
                                {{ $item->consignor_gst }}</li>
                        </ul>
                    </div>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1; min-width: 300px;">
                        <h3 style="margin-top: 0;">Consignee</h3>
                        <ul>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Consignee Name:</strong>
                                {{ $item->consignee_name }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Pincode:</strong>
                                {{ $item->consignee_pincode }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Address:</strong>
                                {{ $item->consignee_address }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">City:</strong>
                                {{ $item->consignee_city }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Mobile:</strong>
                                {{ $item->consignee_mobile }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">GST:</strong>
                                {{ $item->consignee_gst }}</li>
                        </ul>
                    </div>
                    <div style="flex: 1; min-width: 300px;">
                        <h3 style="margin-top: 0;">Good Details</h3>
                        <ul>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Description:</strong>
                                {{ $item->goods_description }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Actual Weight:</strong>
                                {{ $item->actual_weight }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Charged Weight:</strong>
                                {{ $item->charged_weight }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Weight Unit:</strong>
                                {{ $item->weight_unit }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Private Marks:</strong>
                                {{ $item->private_marks }}</li>
                        </ul>
                    </div>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1; min-width: 300px;">
                        <h3 style="margin-top: 0;">Insurance</h3>
                        <ul>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Insurance Company:</strong>
                                {{ $item->insurance_company }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Policy Number:</strong>
                                {{ $item->policy_number }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Policy Date:</strong>
                                {{ $item->policy_date }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Insurance Amount:</strong>
                                {{ $item->insurance_amount }}</li>
                        </ul>
                    </div>

                    <div style="flex: 1; min-width: 300px;">
                        <h3 style="margin-top: 0;">Halting Charges</h3>
                        <ul>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Halting Amount:</strong>
                                {{ $item->halting_amount }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Halting Per Day:</strong>
                                {{ $item->halting_per_day }}</li>
                        </ul>
                    </div>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1; min-width: 300px;">
                        <h3 style="margin-top: 0;">Payment</h3>
                        <ul>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Freight:</strong>
                                {{ $item->freight }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">To Pay:</strong>
                                {{ $item->to_pay }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Payable At:</strong>
                                {{ $item->payable_at }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Packing Charges:</strong>
                                {{ $item->packing }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Loading Charges:</strong>
                                {{ $item->loading }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Unloading Charges:</strong>
                                {{ $item->unloading }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Other Charges:</strong>
                                {{ $item->other_charges }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">GST Payable:</strong>
                                {{ $item->gst_payable }}</li>
                            <li><strong style="font-weight: 700; margin-right: 10px;">Status:</strong>
                                {{ $item->status }}</li>

                        </ul>
                    </div>
                </div>
            @endforeach
            <h3>Car Condition</h3>
            <hr />
            @foreach ($data->carcondition as $item)
                <ul>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Name:</strong> {{ $item->name }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Receipt Number:</strong>
                        {{ $item->from }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Move From:</strong> {{ $item->to }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Move To:</strong>
                        {{ $item->mobile_number }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Email ID:</strong>
                        {{ $item->email_id }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Date:</strong> {{ $item->date }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Vehicle Type:</strong>
                        {{ $item->vehicle_type }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Brand Name:</strong>
                        {{ $item->brand_name }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Vehicle Number:</strong>
                        {{ $item->vehicle_number }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Color:</strong> {{ $item->color }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Kilometres:</strong>
                        {{ $item->kilometres }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">PUC:</strong> {{ $item->puc }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">RC:</strong> {{ $item->rc }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Insurance:</strong>
                        {{ $item->insurance }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Dent/Other Details:</strong>
                        {{ $item->dent_or_other_details }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Owner Note:</strong>
                        {{ $item->owner_note }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Status:</strong> {{ $item->status }}
                    </li>

                </ul>
            @endforeach
        </x-auth.card>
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
