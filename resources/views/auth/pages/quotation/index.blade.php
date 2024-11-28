@php
    use App\Helper\BookingStatus;
    use App\Constants\Constants;
    $pagetitle = ucfirst(request()->booking) . ' Bookings';
@endphp

<x-layouts.auth page-title="Quotation" sub-title="Complete details about Booking">
    <div class="row">

        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="{{ $pagetitle }}" header-button="">
                <x-auth.datatable>
                    <thead>
                        <tr>
                            <th>Q No</th>
                            <th>Job Id</th>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Moving Date</th>
                            <th>Status</th>
                            <th>PreView</th>
                            <th>Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ 'Quot-' . ($item?->user?->defaultvalue?->quotation_value ?? $loop->iteration) }}
                                    </span>
                                </td>

                                <td><a href="{{ route('bookings.show', $item?->id) }}">{{ $item?->job_no }}</a></td>
                                <td>{{ $item?->created_date }}</td>
                                <td>{{ $item?->from }}</td>
                                <td>{{ $item?->to }}</td>
                                <td>{{ $item?->tab2?->moving }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary">
                                        {{ $item?->status }}
                                    </button>
                                </td>
                                <td>
                                    <a href="{{ route('quotations.viewPdf', $item?->id) }}" target="_blank"
                                        class="btn btn-info">PreView</a>
                                </td>
                                <td>
                                    <a href="{{ route('quotations.downloadPdf', $item?->id) }}" target="_blank"
                                        class="btn btn-secondary">Download</a>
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
