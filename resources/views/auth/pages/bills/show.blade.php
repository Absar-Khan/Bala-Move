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
                    <th>C/O</th>
                    <th>Mobile no</th>
                    <th>vehicle no</th>
                    <th>GST no</th>
                    <th>From</th>
                    <th>to</th>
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
                        @if ($data && $data?->file)
                            <img src="{{ $data?->fileUrl('thumbnail') }}" class="img-fluid">
                        @else
                            <img src="{{ asset('assets/img/signature/download.png') }}" class="img-fluid">
                        @endif
                    </td>
                    <td>{{$data?->co}}</td>
                    <td>{{$data?->mobile_no}}</td>
                    <td>{{$data?->vehicle_no}}</td>
                    <td>{{$data?->gst_no}}</td>
                    <td>{{$data?->from}}</td>
                    <td>{{$data?->to}}</td>
                </tr>
            </tbody>
        </x-auth.datatable>

    </x-auth.card>
</x-layouts.auth>
