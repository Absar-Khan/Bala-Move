<x-layouts.auth page-title="{{ ucfirst($data->type) }}" sub-title="{{ ucfirst($data->type) }}">
    <x-auth.card>
        <p class="text-center mt-4">Phone: {{ json_decode(auth()->user()?->company?->ph_no)[0] ?? '-' }} | Email:
            {{ auth()->user()->company->email ?? 'N/A' }}</p>

        <x-auth.datatable>
            <thead>
                <tr>
                    <th>{{ ucfirst($type) }} Number</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>C/O</th>
                    <th>Mobile Number</th>
                    <th>Vehicle Number</th>
                    {{-- @if ($type == 'invoice')
                        <th>GST Number</th>
                    @endif --}}
                    <th>Moving Date</th>

                    <th>From Name</th>

                    <th>From Details</th>
                    <th>To Name</th>
                    <th>To Details</th>
                    <th>Freight Visibility</th>
                    <th>Freight Value</th>
                    <th>Packing Visibility</th>
                    <th>Packing Value</th>
                    <th>Loading Visibility</th>
                    <th>Loading Value</th>
                    <th>Unloading Visibility</th>
                    <th>Unloading Value</th>
                    <th>Unpacking Visibility</th>
                    <th>Unpacking Value</th>
                    <th>Insurance Visibility</th>
                    <th>Insurance Value</th>
                    <th>Car Visibility</th>
                    <th>Car Value</th>
                    <th>Storage Visibility</th>
                    <th>Storage Value</th>
                    @if ($type == 'invoice')
                        <th>GST Visibility</th>
                        <th>GST Percentage</th>
                        <th>Payment Type</th>
                    @endif

                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        {{-- @dd($data->type=='bill') --}}
                        @if ($data->type == 'bill')
                            <span class="badge bg-warning text-dark">{{ ucfirst($type) . '-' . $data?->number }}</span>
                        @else
                            <span class="badge bg-warning text-dark">
                                {{ ucfirst($type) . '-' . $data?->number }}
                            </span>
                        @endif
                    </td>
                    <td><span class="badge bg-primary">{{ $data?->date ?? 'N/A' }}</span></td>
                    <td>{{ $data?->name ?? 'N/A' }}</td>
                    <td>{{ $data?->co ?? 'N/A' }}</td>
                    <td>{{ $data?->mobile ?? 'N/A' }}</td>
                    <td>{{ $data?->vehicle_number ?? 'N/A' }}</td>
                    @if ($type == 'invoice')
                        {{-- <td>{{ $data?->gst_number ?? 'N/A' }}</td> --}}
                    @endif
                    <td>{{ $data?->moving_date ?? 'N/A' }}</td>

                    <td>{{ $data?->from_name ?? 'N/A' }}</td>

                    <td>{{ $data?->from_details ?? 'N/A' }}</td>

                    <td>{{ $data?->to_name ?? 'N/A' }}</td>
                    <td>{{ $data?->to_details ?? 'N/A' }}</td>
                    <td>{{ $data?->freight_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->freight_value ?? 'N/A' }}</td>
                    <td>{{ $data?->packing_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->packing_value ?? 'N/A' }}</td>
                    <td>{{ $data?->loading_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->loading_value ?? 'N/A' }}</td>
                    <td>{{ $data?->unloading_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->unloading_value ?? 'N/A' }}</td>
                    <td>{{ $data?->unpacking_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->unpacking_value ?? 'N/A' }}</td>
                    <td>{{ $data?->insurance_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->insurance_value ?? 'N/A' }}</td>
                    <td>{{ $data?->car_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->car_value ?? 'N/A' }}</td>
                    <td>{{ $data?->storage_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->storage_value ?? 'N/A' }}</td>
                    @if ($type == 'invoice')
                        <td>{{ $data?->gst_visibility ?? 'N/A' }}</td>
                        <td>{{ $data?->gst_percentage ?? 'N/A' }}</td>
                        <td>{{ $data?->payment_type ?? 'N/A' }}</td>
                    @endif


                </tr>

                {{-- ------------ More Option Modal --------------------- --}}
                <div class="modal fade" id="moreOptionsModal__{{ $data->id }}" tabindex="-1"
                    aria-labelledby="moreOptionsLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="moreOptionsLabel">Options</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="d-flex flex-wrap justify-content-center"
                                    style="background-color: #ffff; padding: 20px;">
                                    <a href="{{ route('bills.edit', ['id' => $data->id, 'type' => $type]) }}"
                                        class="btn btn-light m-2">
                                        <i class="fa fa-edit"></i>
                                        Edit</a>
                                    <a href="{{ route('bills.destroy', ['id' => $data->id, 'type' => $type]) }}"
                                        class="btn btn-light m-2">
                                        <i class="fa fa-trash"></i>
                                        DELETE</a>
                                    <a href="{{ route('bills.show', ['id' => $data->id, 'type' => $type]) }}"
                                        class="btn btn-light m-2">
                                        <i class="fa fa-eye"></i>
                                        Details </a>
                                    <a href="{{ route('bills.viewPdf', ['id' => $data->id, 'type' => $type]) }}"
                                        target="_blank" class="btn btn-light m-2">
                                        <i class="fa fa-eye"></i> View PDF
                                    </a>
                                    <a href="{{ route('bills.downloadPdf', ['id' => $data->id, 'type' => $type]) }}"
                                        class="btn btn-light m-2">
                                        <i class="fa fa-download"></i> Download PDF
                                    </a>
                                    {{-- <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                        data-bs-target="#signatureModal__{{ $data->id }}">
                                        <i class="fa fa-signature"></i>
                                        CUSTOMER SIGN</button> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </tbody>
        </x-auth.datatable>
    </x-auth.card>
</x-layouts.auth>
