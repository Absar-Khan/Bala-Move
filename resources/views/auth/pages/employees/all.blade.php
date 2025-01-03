<x-layouts.auth page-title="My All Employees" sub-title="List of my all employees">

    <div class="row" style="min-height: 100vh;">
        <div class="col-12">
            <x-auth.card card-header="My All Employees">
                <x-auth.datatable>
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item?->name }}</td>
                                <td>{{ $item?->username }}</td>
                                <td>{{ $item?->mobile_number }}</td>
                                <td>{{ $item?->email }}</td>
                                <td class="d-flex justify-content-start">
                                    @if (auth()->user()->can('view_employee'))
                                        <a href="{{ route('employee.show', $item?->id) }}" class="btn btn-info btn-sm me-2" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endif

                                    @if (auth()->user()->can('edit_employee'))
                                        <a href="{{ route('employee.edit', $item?->id) }}" class="btn btn-warning btn-sm me-2" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    @endif

                                    @if (auth()->user()->can('delete_employee'))
                                        <x-auth.form form-action="{{ route('employee.destroy', $item?->id) }}">
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this user?')"
                                                title="Delete">
                                                <i class="bi bi-trash"></i>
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
