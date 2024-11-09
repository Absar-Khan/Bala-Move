<x-layouts.auth page-title="Confirm bookings for ( {{ request()->date }} )"
    sub-title="All confirm bookings acourding to date">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="Confirm bookings" header-button="">
                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>SR#</th>
                            <th>Job Id</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Detail</th>
                            <th>Job Complete?</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->job_no }}</td>
                                <td>{{ $item->from }}</td>
                                <td>{{ $item->to }}</td>
                                <td style="display: flex; justify-content: space-between; align-items: center;">
                                    <a href="{{ route('bookings.show', $item->id) }}" class="btn btn-info btn-sm"> <i
                                            class="fa fa-eye"></i>
                                    </a>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            id="flexSwitchCheckChecked" onchange="changeConfirm('{{ $item->id }}')">
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>

    <script>
        function changeConfirm(id) {
            let route = "{{ route('bookings.change_confirm') }}"

            $.ajax({
                url: route,
                type: 'POST',
                data: {
                    'booking_id': id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    showToaster('success', 'success', 'Status changed');

                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                },
                error: function(xhr, status, error) {
                    let errorMessage = "An error occurred";
                    if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.booking_id) {
                        errorMessage = xhr.responseJSON.errors.booking_id[0];
                    }

                    showToaster('error', 'Error', errorMessage);
                }
            });
        }
    </script>

</x-layouts.auth>
