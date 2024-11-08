<x-layouts.auth page-title="Bills" sub-title="Bills">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Bills Details</h5>
            <a href="{{ route('bilties.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Create
            </a>
        </div>
        <x-auth.datatable>
            <thead>
                <tr>
                    <th>LR Number</th>
                    <th>LR Date</th>
                    <th>From Location</th>
                    <th>To Location</th>
                    <th>Vehicle Number</th>


                    <th>More Option</th>
                </tr>
            </thead>
            <tbody>
                {{-- @dd($data) --}}
                @foreach ($data['all'] as $key => $item)
                    <tr>
                        <td>{{ $item->lr_number }}</td>
                        <td>{{ $item->lr_date }}</td>
                        <td>{{ $item->from_location }}</td>
                        <td>{{ $item->to_location }}</td>
                        <td>{{ $item->vehicle_number }}</td>

                        <td>
                            <a href="#">
                                <i class="fa fa-eye"></i>
                                More Option
                            </a>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </x-auth.datatable>
    </x-auth.card>

</x-layouts.auth>
