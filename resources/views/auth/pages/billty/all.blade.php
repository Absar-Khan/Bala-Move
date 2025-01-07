<x-layouts.auth page-title="Bilty" sub-title="Bilty">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Bilty Details</h5>
            <div class="d-flex justify-content-end">
            <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#sharebiltyToCAModal">
                <i class="fa fa-share"></i>
                Share to CA
            </a>
            <a href="{{ route('bilties.create') }}" class="btn btn-primary mx-2">
                <i class="fa fa-plus"></i>
                Create
            </a>
            </div>
        </div>
        <x-auth.datatable>
            <thead>
                <tr>
                    <th>Job No</th>
                    <th>LR Number</th>
                    <th>LR Date</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Vehicle Number</th>
                    <th>More Option</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['all'] as $key => $item)
                    <tr>
                        <td><a
                                href="{{ route('bookings.show', $item?->booking?->id) }}">{{ $item?->booking?->job_no }}</a>
                        </td>
                        <td><span class="badge bg-warning text-dark">{{ $item?->lr_number }}</span></td>
                        <td><span
                                class="badge bg-primary">{{ \Carbon\Carbon::parse($item?->lr_date)->format('d-m-Y') }}</span>
                        </td>
                        <td>{{ $item?->from_location }}</td>
                        <td>{{ $item?->to_location }}</td>
                        <td>{{ $item?->vehicle_number }}</td>
                        <td>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#moreOptionsModal__{{ $item->id }}">
                                <i class="fa fa-plus"></i>
                                MORE OPTIONS
                            </button>
                        </td>
                    </tr>
                    {{-- More Option Modal --}}
                    <div class="modal fade" id="moreOptionsModal__{{ $item->id }}" tabindex="-1"
                        aria-labelledby="moreOptionsLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="moreOptionsLabel">Options</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-wrap justify-content-center"
                                        style="background-color: #ffff; padding: 20px;">
                                        <a href="{{ route('bilties.edit', $item->id) }}" class="btn btn-light m-2">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a href="{{ route('bilties.destroy', $item->id) }}" class="btn btn-light m-2">
                                            <i class="fa fa-trash"></i>
                                            Cancel</a>
                                        {{-- <a href="{{ route('bilties.receipt', $item->id) }}" target="_blank"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i>
                                            View Bill</a> --}}

                                        <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                            data-bs-target="#pdfOptionsModal__{{ $item->id }}">
                                            <i class="fa fa-plus"></i>
                                            Bill Option
                                        </button>

                                        <!-- Share Button Triggering Modal -->
                                        @if (isset($item?->id))
                                            <button type="button" class="btn btn-light m-2"
                                                onclick="handleBiltyShare('{{ $item->id }}', '{{ $type }}')">
                                                <i class="bi bi-share"></i> Share
                                            </button>
                                            <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                                data-bs-target="#reminderModal_{{ $item->id }}">
                                                <i class="bi bi-bell"></i> Reminder
                                            </button>

                                            <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                                data-bs-target="#tagModal_{{ $item->id }}">
                                                <i class="bi bi-tag"></i> Tag
                                            </button>
                                            <a href="{{ route('carconditions.create',['lr_number'=>$item->lr_number,'booking_id'=>$item?->booking?->id]) }}" class="btn btn-light m-2">
                                                <i class="fa fa-car"></i>
                                                Car Condition
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- view bill options --}}
                    <div class="modal fade" id="pdfOptionsModal__{{ $item->id }}" tabindex="-1"
                        aria-labelledby="moreOptionsLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="moreOptionsLabel">Bill Options</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Radio buttons for the different options -->
                                    <div>
                                        <input type="radio" id="driverCopy_{{ $item->id }}"
                                            name="pdfOption_{{ $item->id }}" value="driver" class="pdf-option"
                                            data-item-id="{{ $item->id }}">
                                        <label for="driverCopy_{{ $item->id }}">Driver copy</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="consigneeCopy_{{ $item->id }}"
                                            name="pdfOption_{{ $item->id }}" value="consignee" class="pdf-option"
                                            data-item-id="{{ $item->id }}">
                                        <label for="consigneeCopy_{{ $item->id }}">Consignee copy</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="consignerCopy_{{ $item->id }}"
                                            name="pdfOption_{{ $item->id }}" value="consigner" class="pdf-option"
                                            data-item-id="{{ $item->id }}">
                                        <label for="consignerCopy_{{ $item->id }}">Consigner copy</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="transportCopy_{{ $item->id }}"
                                            name="pdfOption_{{ $item->id }}" value="transport" class="pdf-option"
                                            data-item-id="{{ $item->id }}">
                                        <label for="transportCopy_{{ $item->id }}">Transport copy</label>
                                    </div>
                                    <button onclick="ViewBill('{{ $item->id }}')" class="btn btn-light m-2">
                                        <i class="fa fa-eye"></i> View Bill
                                    </button>
                                    <button onclick="ViewBillPDF('{{ $item->id }}')" class="btn btn-light m-2">
                                        <i class="fa fa-eye"></i> View Pdf
                                    </button>
                                    <button onclick="DownloadBillPDF('{{ $item->id }}')"
                                        class="btn btn-light m-2">
                                        <i class="fa fa-download"></i> Download Pdf
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="pdfOptionsModal_{{ $item->id }}" tabindex="-1"
                        aria-labelledby="pdfOptionsLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="pdfOptionsLabel">Bill Options</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div>
                                        <input type="radio" id="driverCopy_{{ $item->id }}"
                                            name="pdfOption_{{ $item->id }}" value="transporter"
                                            class="pdf-option">
                                        <label for="driverCopy_{{ $item->id }}">Transporter Copy</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="customerCopy_{{ $item->id }}"
                                            name="pdfOption_{{ $item->id }}" value="driver" class="pdf-option">
                                        <label for="customerCopy_{{ $item->id }}">Driver Copy </label>
                                    </div>
                                    <div>
                                        <input type="radio" id="officeCopy_{{ $item->id }}"
                                            name="pdfOption_{{ $item->id }}" value="consignee"
                                            class="pdf-option">
                                        <label for="officeCopy_{{ $item->id }}">Consignee Copy</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="accountCopy_{{ $item->id }}"
                                            name="pdfOption_{{ $item->id }}" value="consigner"
                                            class="pdf-option">
                                        <label for="accountCopy_{{ $item->id }}">Consigner Copy</label>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button id="shareButton_{{ $item->id }}_{{ $type }}"
                                            class="btn btn-success">
                                            <i class="fab fa-whatsapp"></i> Share Document
                                        </button>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </x-auth.datatable>
    </x-auth.card>
    <!-- Share to CA Modal -->
    <div class="modal fade" id="sharebiltyToCAModal" tabindex="-1" aria-labelledby="sharebiltyToCAModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sharebiltyToCAModalLabel">Share to CA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="GET" action="{{ route('bills.shareToCA', ['type' => $type]) }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control"  required  onclick="this.showPicker()">
                        </div>
                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required  onclick="this.showPicker()">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Generate Excel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Share Modal --}}
    @if (isset($item?->id))
        <!-- Reminder Modal -->
        <div class="modal fade" id="reminderModal_{{ $item->id }}" tabindex="-1"
            aria-labelledby="reminderModalLabel_{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('bilties.update', ['id' => $item->id]) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="reminderModalLabel_{{ $item->id }}">Set Reminder</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <label for="reminderInput_{{ $item->id }}">Reminder:</label>
                            <input type="hidden" name="booking_id" value="{{ $item->booking->id }}">
                            <input type="text" class="form-control" id="reminderInput_{{ $item->id }}"
                                name="reminder" placeholder="Enter your reminder">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Reminder</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- Tag Modal -->
        <div class="modal fade" id="tagModal_{{ $item->id }}" tabindex="-1"
            aria-labelledby="tagModalLabel_{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('bilties.update', ['id' => $item->id]) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="tagModalLabel_{{ $item->id }}">Add Tag</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label for="tagInput_{{ $item->id }}">Tag:</label>
                            <input type="hidden" name="booking_id" value="{{ $item->booking->id }}">
                            <input type="text" class="form-control" id="tagInput_{{ $item->id }}"
                                name="tag" placeholder="Enter your tag">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <!-- Change this button to type="submit" to submit the form -->
                            <button type="submit" class="btn btn-primary">Save Tag</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif


</x-layouts.auth>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if (isset($item?->id))
            flatpickr("#reminderInput_{{ $item->id }}", {
                dateFormat: "d-m-Y",
                minDate: "today",
                defaultDate: "today"
            });
        @endif
    });

    function handleBiltyEmailShare(id, type) {

        const emailOptionInput = document.getElementById(`emailOption_${id}`);
        const selectedOption = document.querySelector(`input[name="pdfOption_${id}"]:checked`);
        alert(selectedOption);
        if (selectedOption) {
            emailOptionInput.value = selectedOption.value;
            alert(emailOptionInput.value);
            document.getElementById(`emailShareForm_${id}`).submit();
        } else {
            alert('Please select an option to proceed.');
            return;
        }
    }

    function handleBiltyShare(id, type) {



        if (type === 'bilty') {
            const modalId = `#pdfOptionsModal_${id}`;
            $(modalId).modal('show');

            const shareButtonId = `shareButton_${id}_${type}`;
            const shareButton = document.getElementById(shareButtonId);

            shareButton.addEventListener('click', async () => {
                const selectedOption = document.querySelector(`input[name="pdfOption_${id}"]:checked`);
                if (!selectedOption) {
                    alert('Please select an option to proceed.');
                    return;
                }

                const selectedValue = selectedOption.value;
                const fileUrl = `/${type}/${id}/view-pdf/${selectedValue}`;
                alert('Please wait while we prepare the file for sharing...');
                try {
                    const fileResponse = await fetch(fileUrl);
                    const fileBlob = await fileResponse.blob();
                    const file = new File([fileBlob], `${type}.pdf`, {
                        type: fileBlob.type
                    });

                    if (navigator.share) {
                        try {
                            await navigator.share({
                                title: `Share ${type}`,
                                text: `Here is the ${type} for your booking.`,
                                files: [file],
                            });
                            console.log('File shared successfully!');
                            location.reload();
                        } catch (error) {
                            console.error('Error sharing file:', error);
                        }
                    } else {
                        alert('Sharing is not supported on this browser.');
                    }
                } catch (error) {
                    console.error('Error fetching PDF file:', error);
                }
            });

        }
    }

















    function ViewBill(id) {
        const selectedOption = document.querySelector(`input[name="pdfOption_${id}"]:checked`);
        const baseRoute = "{{ route('bilties.receipt', ['id' => ':id', 'billty' => ':billty']) }}";

        if (selectedOption) {
            const selectedValue = selectedOption.value;
            const route = baseRoute.replace(':id', id).replace(':billty', selectedValue);
            window.open(route, '_blank');
        } else {
            alert("Kindly select an option to proceed.");

        }
    }

    function ViewBillPDF(id) {
        const selectedOption = document.querySelector(`input[name="pdfOption_${id}"]:checked`);
        const baseRoute = "{{ route('bilties.viewPdf', ['id' => ':id', 'type' => ':billty']) }}";

        if (selectedOption) {
            const selectedValue = selectedOption.value;;
            const route = baseRoute.replace(':id', id).replace(':billty', selectedValue);
            window.open(route, '_blank');
        } else {
            alert("Kindly select an option to proceed.");

        }
    }



    function DownloadBillPDF(id) {
        const selectedOption = document.querySelector(`input[name="pdfOption_${id}"]:checked`);
        const baseRoute = "{{ route('bilties.downloadPdf', ['id' => ':id', 'type' => ':billty']) }}";

        if (selectedOption) {
            const selectedValue = selectedOption.value;;
            const route = baseRoute.replace(':id', id).replace(':billty', selectedValue);
            window.open(route, '_blank');
        } else {
            alert("Kindly select an option to proceed.");

        }
    }
</script>
