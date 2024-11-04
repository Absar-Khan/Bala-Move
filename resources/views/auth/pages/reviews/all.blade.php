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
                @foreach ($item?->review as $review)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><a href="{{ route('bookings.show', $item?->id) }}">{{ $item?->job_no }}</a></td>
                    <td>
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $review->star)
                            <i class="bi bi-star-fill" style="color: gold;"></i>
                            @else
                                <i class="bi bi-star text-muted"></i>
                            @endif
                        @endfor
                    </td>
                    <td>{{ $review->message }}</td>
                </tr>
                @endforeach

                @endforeach
            </tbody>
        </x-auth.datatable>
    </x-auth.card>
</x-layouts.auth>
