<x-layouts.auth page-title="All Companies">

    <div class="row" style="min-height: 100vh !important;">
        <div class="col-md-12">
            <x-auth.card card-header="All Companies">
                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>SR#</th>
                            <th>Name</th>
                            <th>Owner Name</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item?->company?->name }}</td>
                                <td>{{ $item?->company?->owner_name }}</td>
                                <td>{{ $item?->company?->ph_no }}</td>
                                <td>{{ $item?->email }}</td>
                                <td>
                                    <!-- View Icon -->
                                    @if (auth()->user()->can('view_user'))
                                        <a href="{{ route('companies.show', $item?->id) }}" class="btn btn-info btn-sm">
                                            Detail
                                        </a>
                                    @endif

                                    @if (auth()->user()->can('edit_user'))
                                        <!-- Edit Icon -->
                                        <a href="{{ route('companies.edit', $item?->id) }}"
                                            class="btn btn-primary btn-sm">
                                            Edit
                                        </a>
                                    @endif

                                    @if (auth()->user()->can('delete_user'))
                                        <!-- Delete Icon -->
                                        <x-auth.form form-action="{{ route('companies.destroy', $item?->id) }}">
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
