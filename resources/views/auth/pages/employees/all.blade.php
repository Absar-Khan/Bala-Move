<x-layouts.auth page-title="My All Employees" sub-title="List of my all employees">

    <div class="row" style="min-height: 100vh !important;">
        <div class="col-md-12">
            <x-auth.card card-header="My All Employees">
                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>SR#</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item?->name }}</td>
                                <td>{{ $item?->username }}</td>
                                <td>{{ json_decode($item?->mobile_number)[0] ?? '' }}</td>
                                <td>{{ $item?->email }}</td>
                                <td style="display: flex; justify-content: space-between; align-items: center;">
                                    <!-- View Icon -->
                                    @if (auth()->user()->can('view_employee'))
                                        <a href="{{ route('employee.show', $item?->id) }}" class="btn btn-info btn-sm">
                                            Detail
                                        </a>
                                    @endif

                                    @if (auth()->user()->can('edit_employee'))
                                        <!-- Edit Icon -->
                                        <a href="{{ route('employee.edit', $item?->id) }}"
                                            class="btn btn-primary btn-sm">
                                            Edit
                                        </a>
                                    @endif

                                    @if (auth()->user()->can('delete_employee'))
                                        <!-- Delete Icon -->
                                        <x-auth.form form-action="{{ route('employee.destroy', $item?->id) }}">
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this user?')">
                                                Trash
                                            </button>
                                        </x-auth.form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>

</x-layouts.auth>
