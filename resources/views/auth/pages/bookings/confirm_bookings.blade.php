<x-layouts.auth page-title="Confirm bookings" sub-title="All confirm bookings according to date">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="Confirm bookings" header-button="">
                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Total Bookings</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr onclick="window.location='{{ route('bookings.confirm_date', $item['date']) }}'" style="cursor: pointer;">
                                <td>{{ $item['date'] }}</td>
                                <td>{{ $item['count'] }}</td>
                                
                            </tr>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
