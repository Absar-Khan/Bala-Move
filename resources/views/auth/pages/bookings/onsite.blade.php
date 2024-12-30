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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                {{-- <td>{{ $loop->iteration }}</td> --}}
                                <td><a href="{{ route('bookings.show', $item->id) }}">{{ $item->job_no }}</a></td>
                                <td>{{ $item?->created_date }}</td>
                                <td>{{ $item?->from }}</td>
                                <td>{{ $item?->to }}</td>
                                {{-- <td>{{ $item?->tab2?->moving_date }}</td> --}}
                                <td> <strong class="text-black"><x-booking-status :itemdata="$item" changedate="true" />
                                    </strong></td>
                                <td>
                                    <x-change-visit-date :itemdata="$item" changevisitdate="true" />
                                </td>
                                <td>
                                    <x-booking-status :itemdata="$item" />
                                </td>
                                <td>
                                    <button type="button" class="btn btn-secondary" style="white-space:nowrap" data-bs-toggle="modal"
                                        data-bs-target="#moreOptionsModal__{{ $item->id }}">
                                        <i class="fa fa-plus"></i>
                                        MORE OPTIONS
                                    </button>
                                </td>

                            </tr>
                            <div class="modal fade" id="moreOptionsModal__{{ $item->id }}" tabindex="-1"
                                aria-labelledby="moreOptionsLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="moreOptionsLabel">Options</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="d-flex flex-wrap justify-content-center"
                                                style="background-color: #ffffff; padding: 20px;">

                                                <a href="{{ route('bookings.onsite_edit', ['id' => $item->id]) }}"
                                                    class="btn btn-light m-2">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>

                                                <form action="{{ route('bookings.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this onsite booking?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-light m-2">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            {{-- <div class="modal fade" id="moreOptionsModal__{{ $item->id }}" tabindex="-1"
                                aria-labelledby="moreOptionsLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="moreOptionsLabel">Options</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="d-flex flex-wrap justify-content-center"
                                                style="background-color: #ffff; padding: 20px;">
                                                <a href="{{ route('bookings.onsite_edit', $item->id) }}"
                                                    class="btn btn-light m-2">
                                                    <i class="fa fa-edit"></i>
                                                    Edit</a>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
