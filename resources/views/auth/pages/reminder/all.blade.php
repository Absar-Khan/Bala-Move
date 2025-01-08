@php
    use App\Constants\Constants;
@endphp

<x-layouts.auth page-title="My reminder" sub-title="My complete reminder list">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="My reminder" header-button="">
                <x-slot:header-custom>
                    <div class="d-flex">
                        <label for="date-filter" class="form-label mb-2 mx-1"><strong>Filter by Date:</strong></label>
                        <x-auth.date-filter route="reminder.confirm_date" />

                    @if (auth()->user()->hasRole(Constants::COMPANY))
                        <a href="{{ route('reminder.create') }}" class="btn btn-primary text-white mx-2"
                            rel="noopener noreferrer">
                            <i class="align-middle me-1 fas fa-plus"></i> New Reminder</a>
                    @endif
                       </div>
                </x-slot>

                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>SR#</th>
                            <th>Job Id</th>
                            <th>Representative</th>
                            <th>Note</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Action</th>
                            <th>Created By</th>
                            <th>Edit</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($reminder as $alert)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a
                                        href="{{ route('bookings.show', $alert?->booking?->id) }}">{{ $alert?->booking?->job_no }}</a>
                                </td>
                                <td>{{ $alert?->booking?->representative_name() }}</td>
                                <td>{{ $alert?->note }}</td>
                                <td>{{ $alert?->date }}</td>
                                <td>{{ $alert?->time }}</td>
                                <td>{{ $alert?->status }}</td>
                                <td>{{ $alert?->created }}</td>
                                <td> <a href="{{ route('reminder.edit', $alert?->id) }}"
                                        class="btn btn-warning btn-sm"> <i class="fa fa-edit"></i>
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
