<x-layouts.auth page-title="Car Condition" sub-title="Car Condition">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Bills Details</h5>
            <a href="{{ route('carconditions.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Create
            </a>
        </div>

        <x-auth.datatable>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Mobile Number </th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Vehicle Type</th>
                    <th>More Option</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['all'] as $key => $item)
                    <tr>


                        <td>{{ $item?->name }}</td>
                        <td>{{ $item?->from }}</td>
                        <td>{{ $item?->to }}</td>
                        <td>{{ $item?->mobile_number }}</td>
                        <td>{{ $item?->email_id }}</td>
                        <td>{{ $item?->date }}</td>
                        <td>{{ $item?->vehicle_type }}</td>


                        <td>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#moreOptionsModal__{{ $item->id }}">
                                <i class="fa fa-plus"></i>
                                MORE OPTIONS
                            </button>
                        </td>
                    </tr>
                    {{-- ------------ More Option Modal --------------------- --}}
                    <div class="modal fade" id="moreOptionsModal__{{ $item?->id }}" tabindex="-1"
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
                                        <a href="{{ route('carconditions.edit', $item?->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a href="{{ route('carconditions.destroy', $item?->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-trash"></i>
                                            DELETE</a>
                                        <a href="{{ route('carconditions.show', $item?->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i>
                                            VIEW </a>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>


        </x-auth.datatable>
    </x-auth.card>

</x-layouts.auth>
