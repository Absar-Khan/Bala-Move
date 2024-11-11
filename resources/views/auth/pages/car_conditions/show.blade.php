<x-layouts.auth page-title="Car Condition" sub-title="Car Condition">
    <x-auth.card>
        <x-auth.datatable>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Mobile Number</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Vehicle Type</th>
                    <th>Brand Name</th>
                    <th>Vehicle Number</th>
                    <th>Color</th>
                    <th>Kilometers</th>
                    <th>PUC</th>
                    <th>RC</th>
                    <th>Insurance</th>
                    <th>Accessories</th>
                    <th>Dent or Other Details</th>
                    <th>Owner Note</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $data?->name }}</td>
                    <td>{{ $data?->from }}</td>
                    <td>{{ $data?->to }}</td>
                    <td>{{ $data?->mobile_number }}</td>
                    <td>{{ $data?->email_id }}</td>
                    <td>{{ $data?->date }}</td>
                    <td>{{ $data?->vehicle_type }}</td>
                    <td>{{ $data?->brand_name }}</td>
                    <td>{{ $data?->vehicle_number }}</td>
                    <td>{{ $data?->color }}</td>
                    <td>{{ $data?->kilometres }}</td>
                    <td>{{ $data?->puc ? 'Yes' : 'No' }}</td>
                    <td>{{ $data?->rc ? 'Yes' : 'No' }}</td>
                    <td>{{ $data?->insurance ? 'Yes' : 'No' }}</td>
                    <td>
                        {{-- Accessories --}}
                        @php
                            $accessories = json_decode($data?->accessories, true);
                        @endphp
                        @if($accessories && is_array($accessories))
                            <ul>
                                @foreach($accessories as $accessory)
                                    <li>{{ $accessory }}</li>
                                @endforeach
                            </ul>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $data?->dent_or_other_details ?? 'N/A' }}</td>
                    <td>{{ $data?->owner_note ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </x-auth.datatable>
    </x-auth.card>
</x-layouts.auth>
