<x-layouts.auth page-title="Confirm bookings for ( {{ request()->date }} )"
    sub-title="All confirm bookings acourding to date">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="Confirm bookings" header-button="">
                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>SR#</th>
                            <th>Job Id</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Detail</th>
                            <th>Job Complete?</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->job_no }}</td>
                                <td>{{ $item->from }}</td>
                                <td>{{ $item->to }}</td>
                                <td style="display: flex; justify-content: space-between; align-items: center;">
                                    <a href="{{ route('bookings.show', $item->id) }}" class="btn btn-info btn-sm"> <i
                                            class="fa fa-eye"></i>
                                    </a>
                                </td>
                                <td></td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
