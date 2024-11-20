<x-layouts.auth page-title="Bill" sub-title="Bill">
    <x-auth.card>
        <p class="text-center mt-4">Phone: {{ auth()->user()->company->ph_no ?? 'N/A' }} | Email:
            {{ auth()->user()->company->email ?? 'N/A' }}</p>

        <x-auth.datatable>
            <thead>
                <tr>
                    <th>Bill Number</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>C/O</th>
                    <th>Mobile Number</th>
                    <th>Vehicle Number</th>
                    <th>GST Number</th>
                    <th>Moving Date</th>

                    <th>From Name</th>
                    <th>More Option</th>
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
                    <th>GST Visibility</th>
                    <th>GST Percentage</th>

                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge bg-warning text-dark">{{ $data?->number ?? 'N/A' }}</span></td>
                    <td><span class="badge bg-primary">{{ $data?->date ?? 'N/A' }}</span></td>
                    <td>{{ $data?->name ?? 'N/A' }}</td>
                    <td>{{ $data?->co ?? 'N/A' }}</td>
                    <td>{{ $data?->mobile ?? 'N/A' }}</td>
                    <td>{{ $data?->vehicle_number ?? 'N/A' }}</td>
                    <td>{{ $data?->gst_number ?? 'N/A' }}</td>
                    <td>{{ $data?->moving_date ?? 'N/A' }}</td>

                    <td>{{ $data?->from_name ?? 'N/A' }}</td>
                    <td>
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                            data-bs-target="#moreOptionsModal__{{ $data->id }}">
                            <i class="fa fa-plus"></i>
                            MORE OPTIONS
                        </button>
                    </td>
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
                    <td>{{ $data?->gst_visibility ?? 'N/A' }}</td>
                    <td>{{ $data?->gst_percentage ?? 'N/A' }}</td>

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
                                    <a href="{{ route('invoices.edit', $data->id) }}" class="btn btn-light m-2">
                                        <i class="fa fa-edit"></i>
                                        Edit</a>
                                    <a href="{{ route('invoices.destroy', $data->id) }}" class="btn btn-light m-2">
                                        <i class="fa fa-trash"></i>
                                        DELETE</a>
                                    <a href="{{ route('invoices.show', $data->id) }}" class="btn btn-light m-2">
                                        <i class="fa fa-eye"></i>
                                        Details </a>
                                    <a href="{{ route('invoices.viewPdf', $data->id) }}" target="_blank"
                                        class="btn btn-light m-2">
                                        <i class="fa fa-eye"></i> View PDF
                                    </a>
                                    <a href="{{ route('invoices.downloadPdf', $data->id) }}" class="btn btn-light m-2">
                                        <i class="fa fa-download"></i> Download PDF
                                    </a>
                                    <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                        data-bs-target="#signatureModal__{{ $data->id }}">
                                        <i class="fa fa-signature"></i>
                                        CUSTOMER SIGN</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </tbody>
        </x-auth.datatable>
    </x-auth.card>
</x-layouts.auth>
