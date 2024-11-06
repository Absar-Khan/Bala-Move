@php
    use App\Helper\BookingStatus;
    use App\Constants\Constants;
    $pagetitle = ucfirst(request()->booking) . ' Bookings';
@endphp

<x-layouts.auth page-title="{{ $pagetitle }}" sub-title="Complete details about {{ request()->booking }}">
    <div class="row">


        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="{{ $pagetitle }}" header-button="">
                @if (request()->booking == BookingStatus::NEW->value)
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
                @endif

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
                                <td>{{ $item->tab2?->moving }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#statusModal-{{ $item->id }}">
                                        {{ $item->status }}
                                    </button>
                                </td>
                            </tr>

                            <!-- Change Status Modal -->

                            <div class="modal fade" id="statusModal-{{ $item->id }}" data-bs-backdrop="static"
                                data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalLabel-{{ $item->id }}" aria-hidden="true">

                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <x-auth.form form-action="{{ route('bookings.change_status') }}"
                                            formId="changeStatusForm-{{ $item->id }}">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="modalLabel-{{ $item->id }}">Change
                                                    status for {{ $item->job_no }}</h1>

                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="booking_id" value="{{ $item->id }}">
                                                <x-booking-status :status="$item->status" />
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="changeStatusButton-{{ $item->id }}"
                                                    class="btn btn-primary">Change Status</button>
                                            </div>
                                        </x-auth.form>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirmation Modal -->
                            <div class="modal fade" id="confirmChangeModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Confirm Shifting Date Change</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to change the shifting date?</p>
                                        </div>
                                        <div class="modal-footer">

                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                            <button type="button" id="confirmChangeButton-{{ $item->id }}" class="btn btn-primary">Yes</button>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Moving Date Modal -->
                            <div class="modal fade" id="changeMovingDateModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Change Shifting Date</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <x-auth.form form-action="{{ route('bookings.change_date') }}" formId="changeDateForm-{{ $item->id }}">
                                            <div class="modal-body">
                                                <input type="hidden" name="booking_id" value="{{ $item->id }}">
                                                <input type="date" name="moving_date" value="{{ $item->tab2?->moving_date }}" class="form-control" required>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="button" id="saveDateButton-{{ $item->id }}" class="btn btn-primary">Save Date</button>
                                            </div>
                                        </x-auth.form>

                                    </div>
                                </div>
                            </div>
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
                // Select the text
                const range = document.createRange();
                range.selectNodeContents(textToCopy);
                window.getSelection().removeAllRanges();
                window.getSelection().addRange(range);

                // Copy the selected text
                document.execCommand('copy');


                // Remove the selection
                window.getSelection().removeAllRanges();

                // Optional: Display a message to confirm the copy
                alert('Text copied to clipboard!');
            });
    </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        @foreach ($data['all'] as $index => $item)
        let confirmChangeModal_{{ $index }} = new bootstrap.Modal(document.getElementById('confirmChangeModal-{{ $item->id }}'));
        let changeMovingDateModal_{{ $index }} = new bootstrap.Modal(document.getElementById('changeMovingDateModal-{{ $item->id }}'));
        let changeStatusButton_{{ $index }} = document.getElementById('changeStatusButton-{{ $item->id }}');
        let confirmChangeButton_{{ $index }} = document.getElementById('confirmChangeButton-{{ $item->id }}');
        let saveDateButton_{{ $index }} = document.getElementById('saveDateButton-{{ $item->id }}');
        let formChangeStatus_{{ $index }} = document.getElementById('changeStatusForm-{{ $item->id }}');
        let formChangeDate_{{ $index }} = document.getElementById('changeDateForm-{{ $item->id }}');

        changeStatusButton_{{ $index }}.addEventListener('click', function() {
            let statusSelect = document.querySelector(`#statusModal-{{ $item->id }} select[name="status_change"]`).value;

            if (statusSelect === 'saved' || statusSelect === 'quoted') {
                confirmChangeModal_{{ $index }}.show();
                confirmChangeButton_{{ $index }}.onclick = function() {
                    confirmChangeModal_{{ $index }}.hide();
                    changeMovingDateModal_{{ $index }}.show();
                };
                saveDateButton_{{ $index }}.onclick = function() {
                    formChangeDate_{{ $index }}.submit();
                };
            } else {
                formChangeStatus_{{ $index }}.submit();
            }

        });
        @endforeach
    });
</script>

</x-layouts.auth>
