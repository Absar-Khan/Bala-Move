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
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
