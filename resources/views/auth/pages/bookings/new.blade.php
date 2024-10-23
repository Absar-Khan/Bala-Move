<x-bookings title="{{ request()->booking }}" sub-title="Complete list of my {{ request()->booking }} bookings">
    <x-auth.card card-header="{{ request()->booking }}" header-button="">
        <x-slot:header-custom>
            <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => '1']) }}"
                target="_blank" class="btn btn-primary text-white" rel="noopener noreferrer">
                <i class="align-middle me-1 fas fa-plus"></i> New
                Enquiry</a>
        </x-slot>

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
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="display: flex; justify-content: space-between; align-items: center;"></td>
                    </tr>
                @endforeach
            </tbody>
        </x-auth.datatable>

    </x-auth.card>
</x-bookings>
