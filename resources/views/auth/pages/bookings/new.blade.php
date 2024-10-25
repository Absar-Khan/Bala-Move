<x-bookings title="{{ request()->booking }}" sub-title="Complete list of my {{ request()->booking }} bookings"
    new-booking="true">
    <x-auth.datatable>
        <thead>
            <tr>
                <th>SR#</th>
                <th>Date</th>
                <th>From</th>
                <th>To</th>
                <th>Moving Date</th>
                <th>Job Id</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['all'] as $key => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>d</td>
                    <td>d</td>
                    <td>d</td>
                    <td>d</td>
                    <td>d</td>
                    <td style="display: flex; justify-content: space-between; align-items: center;"></td>
                </tr>
            @endforeach
        </tbody>
    </x-auth.datatable>
</x-bookings>
