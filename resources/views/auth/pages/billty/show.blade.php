<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">
    <x-auth.card>
        <p class="text-center mt-4">Phone: {{ auth()->user()->company->ph_no }} | Email:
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
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge bg-warning text-dark">{{ $data?->lr_number }}</span></td>
                    <td><span class="badge bg-primary">{{ $data?->lr_date }}</span></td>
                    <td>{{ $data?->from_location }}</td>
                    <td>{{ $data?->to_location }}</td>
                    <td>{{ $data?->vehicle_number }}</td>
                    <td>{{ $data?->mobile_number }}</td>
                    <td>{{ $data?->risk_carrier }}</td>
                    <td>{{ $data?->consignor_name }}</td>
                    <td>{{ $data?->consignor_pincode }}</td>
                    <td>{{ $data?->consignor_address }}</td>
                    <td>{{ $data?->consignor_mobile }}</td>
                    <td>{{ $data?->consignor_gst }}</td>
                    <td>{{ $data?->consignee_name }}</td>
                    <td>{{ $data?->consignee_pincode }}</td>
                    <td>{{ $data?->consignee_address }}</td>
                    <td>{{ $data?->consignee_city }}</td>
                    <td>{{ $data?->consignee_mobile }}</td>
                    <td>{{ $data?->consignee_gst }}</td>
                    <td>{{ $data?->goods_description }}</td>
                    <td>{{ $data?->actual_weight }}</td>
                    <td>{{ $data?->charged_weight }}</td>
                    <td>{{ $data?->weight_unit }}</td>
                    <td>{{ $data?->private_marks }}</td>
                    <td>{{ $data?->insurance_company }}</td>
                    <td>{{ $data?->policy_number }}</td>
                    <td>{{ $data?->policy_date }}</td>
                    <td>{{ $data?->insurance_amount }}</td>
                    <td>{{ $data?->halting_amount }}</td>
                    <td>{{ $data?->halting_per_day }}</td>
                    <td>{{ $data?->freight }}</td>
                    <td>{{ $data?->to_pay }}</td>
                    <td>{{ $data?->payable_at }}</td>
                    <td>{{ $data?->packing }}</td>
                    <td>{{ $data?->loading }}</td>
                    <td>{{ $data?->unloading }}</td>
                    <td>{{ $data?->other_charges }}</td>
                    <td>{{ $data?->gst_payable }}</td>
                </tr>
            </tbody>
        </x-auth.datatable>
    </x-auth.card>
</x-layouts.auth>
