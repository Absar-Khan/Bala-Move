<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Money Details</h5>
                <a href="{{route('bills.create')}}" class="btn btn-primary">
                    <i class="fa fa-plus"></i>
                    Create
                </a>
        </div>
        <x-auth.datatable>
            <thead>
                <tr>
                    <th>SR#</th>
                    <th>shifting_date</th>
                    <th>receipt_number</th>
                    <th>total</th>
                    <th>More Option</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['all'] as $key => $item)
                <tr>
                    <td><span class="badge bg-primary">{{ $loop->iteration }}</span></td>
                    <td><span class="badge bg-warning text-dark">{{$item->shifting_date}}</span></td>
                    <td><span class="badge bg-primary">{{ $item->receipt_number }}</span></td>
                    <td>{{ $item->total }}</td>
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
