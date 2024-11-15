<x-layouts.auth page-title="Company detail">
    <x-auth.card card-header="Owner Detail">
        <div class="row g-0">
            <div class="col-sm-3 col-xl-12 col-xxl-4 text-center">
                <img src="{{ $data?->profile() }}" width="64" height="64" class="rounded-circle mt-2"
                    alt="{{ $data?->name }}">
            </div>
            <div class="col-sm-9 col-xl-12 col-xxl-8">
                <strong>About me</strong>
                <p>{{ $data?->about }}</p>
            </div>
        </div>

        <table class="table border border-1">
            <tbody>
                <tr>
                    <th>Full Name</th>
                    <td>{{ $data?->name }}</td>

                    <th>Email</th>
                    <td>{{ $data?->email }}</td>

                    <th>Contact</th>
                    <td>{{ $data?->mobile_number }}</td>
                </tr>
            </tbody>
        </table>
    </x-auth.card>

    @php
        $company = $data?->company;
    @endphp

    <x-auth.card card-header="Company Detail">
        <div class="row g-0">
            <div class="col-sm-3 col-md-3 text-center">
                <img src="{{ $company?->logo() }}" width="64" height="64" class="rounded-circle mt-2"
                    alt="{{ $company?->name }}">
            </div>
            <div class="col-sm-3 col-md-3 text-center">
                <img src="{{ $company?->stamp() }}" width="64" height="64" class="rounded-circle mt-2"
                    alt="{{ $company?->name }}">
            </div>
            <div class="col-sm-9 col-xl-12 col-xxl-8">
                <strong>Tag Line</strong>
                <p>{{ $company?->tag_line }}</p>
            </div>
        </div>

        <table class="table border border-1">
            <tbody>
                <tr>
                    <th>Company</th>
                    <td>{{ $company?->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $company?->email }}</td>
                </tr>
                <tr>
                    <th>Contact</th>
                    <td>{{ $company?->ph_no }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $company?->address }}</td>
                </tr>
                <tr>
                    <th>Website</th>
                    <td> <a href="{{ $company?->domain }}" target="_blank" rel="noopener noreferrer">Click here</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </x-auth.card>

    @php
        $employees = $company->employee;
    @endphp

    <x-auth.card card-header="All Employees">
        <x-auth.datatable>
            <thead>
                <tr>
                    <th>SR#</th>
                    <th>Name</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $key => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item?->name }}</td>
                        <td>{{ $item?->mobile_number }}</td>
                        <td>{{ $item?->email }}</td>
                        <td style="display: flex; justify-content: space-between; align-items: center;">
                            <!-- View Icon -->
                            @if (auth()->user()->can('view_user'))
                                <a href="{{ route('employee.show', $item?->id) }}" class="btn btn-info btn-sm">
                                    Detail
                                </a>
                            @endif

                            @if (auth()->user()->can('edit_user'))
                                <!-- Edit Icon -->
                                <a href="{{ route('employee.edit', $item?->id) }}" class="btn btn-primary btn-sm">
                                    Edit
                                </a>
                            @endif

                            @if (auth()->user()->can('delete_user'))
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
    <x-auth.card card-header="Booking Details">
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
                    <th>PreView</th>
                </tr>
            </thead>
            <tbody>
                @if (isset($company) && isset($company->booking))
                    @foreach ($company->booking  as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ route('bookings.show', $item->id) }}">{{ $item->job_no }}</a></td>
                                <td>{{ $item->created_date }}</td>
                                <td>{{ $item->from }}</td>
                                <td>{{ $item->to }}</td>
                                <td>{{ $item->tab2?->moving }}</td>
                                <td>
                                    <x-booking-status :itemdata="$item" />
                                </td>
                                <td>
                                    <a href="{{ route('bookings.booking.preview', $item->id) }}"
                                        class="btn btn-info">Preview</a>
                                </td>
                            </tr>
                        @endforeach
                @endif
            </tbody>
        </x-auth.datatable>
    </x-auth.card>

</x-layouts.auth>
