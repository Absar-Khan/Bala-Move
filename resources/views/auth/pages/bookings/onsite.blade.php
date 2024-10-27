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
                            <th>Job Id</th>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Moving Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ route('bookings.show', $item->id) }}">{{ $item->job_no }}</a></td>
                                <td>{{ $item->created_date }}</td>
                                <td>{{ $item->from }}</td>
                                <td>{{ $item->to }}</td>
                                <td>{{ $item->tab2?->moving }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#{{ $item->id }}">
                                        {{ $item->status }}
                                    </button>
                                </td>
                                <td style="display: flex; justify-content: space-between; align-items: center;"></td>
                            </tr>

                            <div class="modal fade" id="{{ $item->id }}" data-bs-backdrop="static"
                                data-bs-keyboard="false" tabindex="-1" aria-labelledby="{{ $item->id }}Label"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <x-auth.form form-action="{{ route('bookings.change_status') }}">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="{{ $item->id }}Label">Change
                                                    status
                                                    for {{ $item->job_no }}</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="booking_id" value="{{ $item->id }}">
                                                <x-booking-status :status="$item->status" />
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Change Status</button>
                                            </div>
                                        </x-auth.form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
