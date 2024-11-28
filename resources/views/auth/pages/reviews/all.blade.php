<x-layouts.auth page-title="Review Details" sub-title="All reviews related to bookings">

    <x-auth.card card-header="Review Details">
        <x-auth.datatable>
            <thead>
                <tr>
                    <th>SR#</th>
                    <th>Job Id</th>
                    <th>Stars</th>
                    <th>Review</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['all'] as $key => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('bookings.show', $item?->booking_id) }}">{{ $item?->booking?->job_no }}</a>
                        </td>
                        <td>
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $item?->star)
                                    <i class="bi bi-star-fill" style="color: gold;"></i>
                                @else
                                    <i class="bi bi-star text-muted"></i>
                                @endif
                            @endfor
                        </td>
                        <td>{{ $item?->message }}</td>
                    </tr>
                @endforeach
            </tbody>
        </x-auth.datatable>
    </x-auth.card>
</x-layouts.auth>
