@php
    use App\Constants\Constants;
@endphp

<x-layouts.auth page-title="My reminder" sub-title="My complete reminder list">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="My reminder" header-button="">
                <x-slot:header-custom>
                    @if (auth()->user()->hasRole(Constants::COMPANY))
                        <a href="{{ route('reminder.create') }}" class="btn btn-primary text-white"
                            rel="noopener noreferrer">
                            <i class="align-middle me-1 fas fa-plus"></i> New Reminder</a>
                    @endif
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
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reminder as $alert)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $alert->booking->job_no }}</td>
                                <td>{{ $alert->booking->representative_name() }}</td>
                                <td>{{ $alert->note }}</td>
                                <td>{{ $alert->date }}</td>
                                <td>{{ $alert->time }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
