@php
    use App\Helper\BookingStatus;
    use App\Constants\Constants;
    $pagetitle = ucfirst(request()->booking) . ' Bookings';
@endphp

<x-layouts.auth page-title="{{ $pagetitle }}" sub-title="Complete details about {{ request()->booking }}">
    <div class="row">

        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="{{ $pagetitle }}" header-button="">
                <x-slot:header-custom>
                    @if (auth()->user()->hasRole(Constants::COMPANY))
                        <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => '1']) }}"
                            target="_blank" class="btn btn-primary text-white" rel="noopener noreferrer">
                            <i class="align-middle me-1 fas fa-plus"></i> New
                            Enquiry</a>
                    @endif

                    <p id="text-to-copy" style="opacity: 0; position: absolute;">
                        {{ route('create_booking', ['tab' => 1, 'company_id' => auth()->user()->company_id]) }}</p>

                    <a href="javascript:void(0)" class="btn btn-outline-primary" rel="noopener noreferrer"
                        id="copy-button">
                        <i class="align-middle me-1 fas fa-clipboard"></i> Copy Link</a>
                </x-slot>

                <x-slot:card-header>
                    <select name="booking_status" id="booking_status" class="">
                        <option value="" selected disabled>Select Booking Status to filter</option>
                        @foreach (BookingStatus::cases() as $status)
                            <option value="{{ $status->value }}"
                                {{ request()->booking == $status->value ? 'selected' : '' }}>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>
                </x-slot:card-header>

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
                                <td>{{ $item->tab2?->moving_date }}</td>
                                <td>
                                    <x-booking-status :itemdata="$item" />
                                </td>
                                <td>
                                    <a href="{{ route('bookings.preview', ['company_id' => $item->company_id, 'booking_id' => $item->id]) }}"
                                        class="btn btn-info" target="_blank">Preview</a>
                                </td>

                                <td class="d-flex align-items-center">
                                    <form action="{{ route('bookings.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this booking?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger m-2" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                    <a href="{{route('bookings.booking_history',$item->id)}}" class="btn btn-warning" title="History">
                                        <i class="fa fa-history"></i>
                                    </a>
                                </td>


                            </tr>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>

    <script>
        document.getElementById('booking_status').addEventListener('change', function() {
            var selectedValue = this.value;
            var url = "{{ route('bookings.index', ':status') }}";
            url = url.replace(':status', selectedValue);
            window.location.href = url;
        });
    </script>

    <script>
        const copyButton = document.getElementById('copy-button');
        const textToCopy = document.getElementById('text-to-copy');

        copyButton?.addEventListener('click',
            () => {
                const range = document.createRange();
                range.selectNodeContents(textToCopy);
                window.getSelection().removeAllRanges();
                window.getSelection().addRange(range);

                document.execCommand('copy');
                window.getSelection().removeAllRanges();
                alert('Text copied to clipboard!');
            });
    </script>

</x-layouts.auth>
