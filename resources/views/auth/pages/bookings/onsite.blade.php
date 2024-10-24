<x-bookings title="{{ request()->booking }}" sub-title="Complete list of my {{ request()->booking }} bookings"
    on-site-visit="true">
    <x-auth.datatable>
        <thead>
            <tr>
                <th>SR#</th>
                <th>Date</th>
                <th>Job Id</th>
                <th>From</th>
                <th>To</th>
                <th>Mobile</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['all'] as $key => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="display: flex; justify-content: space-between; align-items: center;"></td>
                </tr>
            @endforeach
        </tbody>
    </x-auth.datatable>
</x-bookings>
