@php
    use Carbon\Carbon;
    use App\Helpers\DateFormatHelper;
@endphp

<x-layouts.auth page-title="Confirm & Completed bookings" sub-title="All confirm bookings according to date">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="Confirm bookings" header-button="">
                <x-slot:header-custom>
                    <div class="d-flex">
                        <label for="date-filter" class="form-label mb-2 mx-1"><strong>Filter by Date:</strong></label>
                        <x-auth.date-filter route="bookings.confirm_date" />
                    </div>
                </x-slot>

                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th class="text-center">Date</th>
                            <th class="text-center">Total Bookings</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                        {{-- @dd($data['all']) --}}
                            <tr onclick="window.location='{{ route('bookings.confirm_date', $item['date']) }}'"
                                style="cursor: pointer;"
                                class="{{ $item['count'] > 0 ? 'fw-bold' : '' }} {{ $item['date'] == Carbon::today()->toDateString() ? 'bg-warning' : '' }}">
                                <td class="text-center">{{ DateFormatHelper::format($item['date']) }}</td>
                                <td class="text-center">{{ $item['count'] }}</td>
                                <td class="text-center">
                                    @if ($item['status'] === 'job_completed' && $item['count'] > 0)
                                        <span class="badge bg-success">Job Done</span>
                                    @elseif ($item['status'] === 'confirm' && $item['count'] > 0)
                                        <span class="badge bg-primary">Confirmed</span>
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
