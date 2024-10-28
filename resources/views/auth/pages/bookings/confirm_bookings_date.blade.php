<x-layouts.auth page-title="Confirm bookings" sub-title="All confirm bookings acourding to date">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="Confirm bookings" header-button="">
                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>SR#</th>
                            <th>Date</th>
                            <th>Total Bookings</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['date'] }}</td>
                                <td>{{ $item['count'] }}</td>
                                <td style="display: flex; justify-content: space-between; align-items: center;">
                                    <a href="{{ route('bookings.confirm_date', $item['date']) }}"
                                        class="btn btn-info btn-sm"> <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
