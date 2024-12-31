<x-layouts.auth page-title="Bilty" sub-title="Bilty">
    <x-auth.card>
        <p class="text-center mt-4">Phone: {{ json_decode(auth()->user()?->company?->ph_no)[0]??'-' }} | Email:
            {{ auth()->user()->company->email }}</p>

        <x-auth.datatable>
            <thead>
                <tr>
                    <th>LR Number</th>
                    <th>LR Date</th>
                    <th>From Location</th>
                    <th>To Location</th>
                    <th>Vehicle Number</th>
                    <th>Mobile Number</th>
                    <th>Risk Carrier</th>
                    <th>Consignor Name</th>
                    <th>Consignor Pincode</th>
                    <th>Consignor Address</th>
                    <th>Consignor Mobile</th>
                    <th>Consignor GST</th>
                    <th>Consignee Name</th>
                    <th>Consignee Pincode</th>
                    <th>Consignee Address</th>
                    <th>Consignee City</th>
                    <th>Consignee Mobile</th>
                    <th>Consignee GST</th>
                    <th>Goods Description</th>
                    <th>Actual Weight</th>
                    <th>Charged Weight</th>
                    <th>Weight Unit</th>
                    <th>Private Marks</th>
                    <th>Insurance Company</th>
                    <th>Policy Number</th>
                    <th>Policy Date</th>
                    <th>Insurance Amount</th>
                    <th>Halting Amount</th>
                    <th>Halting Per Day</th>
                    <th>Freight</th>
                    <th>To Pay</th>
                    <th>Payable At</th>
                    <th>Packing</th>
                    <th>Loading</th>
                    <th>Unloading</th>
                    <th>Other Charges</th>
                    <th>GST Payable</th>
                    <th>Signature</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge bg-warning text-dark">{{ $data?->lr_number }}</span></td>
                    <td><span class="badge bg-primary">{{ $data?->lr_date }}</span></td>
                    <td>{{ $data?->from_location ?? 'null' }}</td>
                    <td>{{ $data?->to_location ?? 'null' }}</td>
                    <td>{{ $data?->vehicle_number ?? 'null' }}</td>
                    <td>{{ $data?->mobile_number ?? 'null' }}</td>
                    <td>{{ $data?->risk_carrier ?? 'null' }}</td>
                    <td>{{ $data?->consignor_name ?? 'null' }}</td>
                    <td>{{ $data?->consignor_pincode ?? 'null' }}</td>
                    <td>{{ $data?->consignor_address ?? 'null' }}</td>
                    <td>{{ $data?->consignor_mobile ?? 'null' }}</td>
                    <td>{{ $data?->consignor_gst ?? 'null' }}</td>
                    <td>{{ $data?->consignee_name ?? 'null' }}</td>
                    <td>{{ $data?->consignee_pincode ?? 'null' }}</td>
                    <td>{{ $data?->consignee_address ?? 'null' }}</td>
                    <td>{{ $data?->consignee_city ?? 'null' }}</td>
                    <td>{{ $data?->consignee_mobile ?? 'null' }}</td>
                    <td>{{ $data?->consignee_gst ?? 'null' }}</td>
                    <td>{{ $data?->goods_description ?? 'null' }}</td>
                    <td>{{ $data?->actual_weight ?? 'null' }}</td>
                    <td>{{ $data?->charged_weight ?? 'null' }}</td>
                    <td>{{ $data?->weight_unit ?? 'null' }}</td>
                    <td>{{ $data?->private_marks ?? 'null' }}</td>
                    <td>{{ $data?->insurance_company ?? 'null' }}</td>
                    <td>{{ $data?->policy_number ?? 'null' }}</td>
                    <td>{{ $data?->policy_date ?? 'null' }}</td>
                    <td>{{ $data?->insurance_amount ?? 'null' }}</td>
                    <td>{{ $data?->halting_amount ?? 'null' }}</td>
                    <td>{{ $data?->halting_per_day ?? 'null' }}</td>
                    <td>{{ $data?->freight ?? 'null' }}</td>
                    <td>{{ $data?->to_pay ?? 'null' }}</td>
                    <td>{{ $data?->payable_at ?? 'null' }}</td>
                    <td>{{ $data?->packing ?? 'null' }}</td>
                    <td>{{ $data?->loading ?? 'null' }}</td>
                    <td>{{ $data?->unloading ?? 'null' }}</td>
                    <td>{{ $data?->other_charges ?? 'null' }}</td>
                    <td>{{ $data?->gst_payable ?? 'null' }}</td>
                    <td>
                        @if ($data && $data->file)
                            <img src="{{ $data->fileUrl('thumbnail') }}" class="img-fluid">
                        @else
                            <img src="{{ asset('assets/img/signature/download.png') }}" class="img-fluid">
                        @endif
                    </td>
                </tr>
            </tbody>
        </x-auth.datatable>
    </x-auth.card>
</x-layouts.auth>
