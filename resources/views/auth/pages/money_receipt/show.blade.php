<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">
    <x-auth.card>
        <p class="text-center mt-4">Phone: {{ auth()->user()->company->ph_no }} | Email:
            {{ auth()->user()->company->email }}</p>

        <x-auth.datatable>
            <thead>
                <tr>
                    <th>Receipt_no</th>
                    <th>Received_From</th>
                    <th>Receipt Against</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Payment_Type</th>
                    <th>Paid_By</th>
                    <th>Phone_No</th>
                    <th>Total</th>
                    <th>Signature</th>
                    <th>Mobile no</th>

                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $data?->receipt_number }}</td>
                    <td>N/A</td>
                    <td>N/A</td>
                    <td>{{ $data?->move_from }}</td>
                    <td>{{ $data?->move_to }}</td>
                    <td>{{ $data?->payment_type }}</td>
                    <td>{{ $data?->payment_mode }}</td>
                    <td>{{ auth()->user()->company?->ph_no }}</td>
                    <td>{{ $data?->total }}</td>
                    <td>
                        @if (!empty($data?->signature))
                            <img src="/{{ $data?->signature }}" alt="Signature" style="width: 100px;">
                        @else
                            <span>No Signature</span>
                        @endif
                    </td>
                    <td>{{ $data?->mobile_no }}</td>

                </tr>
            </tbody>
        </x-auth.datatable>

    </x-auth.card>
</x-layouts.auth>
