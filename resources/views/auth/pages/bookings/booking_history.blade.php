@php
        use App\Helper\BookingStatus;
@endphp
<x-layouts.auth page-title="History" sub-title="Complete details about history">
 <x-auth.card>
    <div class="mb-5">
        <a href="{{ route('bookings.index', BookingStatus::ALL) }}" class="btn btn-primary float-end">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <x-auth.datatable>
        <thead>
            <tr>
                <th>SR#</th>
                <th>Job Id</th>
                <th>Date</th>
                <th>From</th>
                <th>To</th>
                <th>Moving Date</th>
                <th>Status</th>
                <th>PreView</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $key => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><a href="{{ route('bookings.show', $item->id) }}">{{ $item->job_no }}</a></td>
                    <td>{{ $item->created_date }}</td>
                    <td>{{ $item->from }}</td>
                    <td>{{ $item->to }}</td>
                    <td>{{ $item->tab2?->moving_date }}</td>
                    <td>
                        <x-booking-status :itemdata="$item" />
                    </td>
                    <td>
                        <a href="{{ route('bookings.preview', ['company_id' => $item->company_id, 'booking_id' => $item->id]) }}"
                            class="btn btn-info" target="_blank">Preview</a>
                    </td>

                    <td class="d-flex align-items-center">
                        <form action="{{ route('bookings.destroy', $item->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this booking?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger m-2">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>

                    </td>


                </tr>
            @endforeach
        </tbody>
    </x-auth.datatable>
 </x-auth.card>

</x-layouts.auth>
