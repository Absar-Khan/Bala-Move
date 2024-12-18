<x-layouts.auth page-title="Onsite bookings" sub-title="All onsite bookings acourding to date">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="Onsite bookings" header-button="">
                <x-slot:header-custom>
                    <a href="{{ route('bookings.onsite_create') }}" class="btn btn-primary text-white"
                        rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> New Onsite
                        Visit?</a>
                </x-slot>

                <x-auth.datatable>
                    <thead>
                        <tr>
                            {{-- <th>SR#</th> --}}
                            <th>Job Id</th>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Moving Date</th>
                            <th>Visit Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                {{-- <td>{{ $loop->iteration }}</td> --}}
                                <td><a href="{{ route('bookings.show', $item->id) }}">{{ $item->job_no }}</a></td>
                                <td>{{ $item->created_date }}</td>
                                <td>{{ $item->from }}</td>
                                <td>{{ $item->to }}</td>
                                <td>{{ $item->tab2?->moving_date }}</td>
                                <td>
                                    <x-change-visit-date :itemdata="$item" changevisitdate="true" />
                                </td>
                                <td>
                                    <x-booking-status :itemdata="$item" />
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
