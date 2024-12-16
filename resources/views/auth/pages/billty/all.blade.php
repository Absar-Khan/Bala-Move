<x-layouts.auth page-title="Bilty" sub-title="Bilty">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Bills Details</h5>
            <a href="{{ route('bilties.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Create
            </a>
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
                        <td><a href="{{ route('bookings.show', $item?->booking?->id) }}">{{ $item?->booking?->job_no }}</a></td>
                        <td><span class="badge bg-warning text-dark">{{ $item?->lr_number }}</span></td>
                        <td><span class="badge bg-primary">{{ $item?->lr_date }}</span></td>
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
                                            DELETE</a>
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
                                        <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                            data-bs-target="#shareModal__{{ $item->id }}">
                                            <i class="bi bi-share"></i> Share
                                        </button>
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
                                    <button onclick="DownloadBillPDF('{{ $item->id }}')" class="btn btn-light m-2">
                                        <i class="fa fa-download"></i> Download Pdf
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </x-auth.datatable>
    </x-auth.card>

    {{-- Share Modal --}}
    @foreach ($data['all'] as $item)
        <div class="modal fade" id="shareModal__{{ $item->id }}" tabindex="-1" aria-labelledby="shareModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="shareModalLabel">Share Bilty</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Share the bilty details via the following options:</p>

                        <x-auth.form form-action="{{ route('bilties.bilty_details', ['bilty_id' => $item->id]) }}"
                            enctype="true">

                            @csrf

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="options" value="transporter"
                                    id="transporter{{ $item->id }}">
                                <label class="form-check-label" for="transporter{{ $item->id }}">
                                    Transporter Copy
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="options" value="driver"
                                    id="driver{{ $item->id }}">
                                <label class="form-check-label" for="driver{{ $item->id }}">
                                    Driver Copy
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="options" value="consignee"
                                    id="consignee{{ $item->id }}">
                                <label class="form-check-label" for="consignee{{ $item->id }}">
                                    Consignee Copy
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="options" value="consigner"
                                    id="consigner{{ $item->id }}">
                                <label class="form-check-label" for="consigner{{ $item->id }}">
                                    Consigner Copy
                                </label>
                            </div>


                            <div class="d-flex justify-content-end">
                                {{-- <button type="submit" class="btn btn-primary mb-2 mx-2">
                                    <i class="fas fa-envelope"></i> Email
                                </button> --}}
                                <button type="button" class="btn btn-success mb-2"
                                    onclick="shareViaWhatsApp('{{ $item->id }}')">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </button>
                            </div>
                        </x-auth.form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


</x-layouts.auth>
<script>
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

    function shareViaWhatsApp(bookingId) {
        const domain = '{{ env('APP_URL') }}';

        const selectedOption = document.querySelector(`#shareModal__${bookingId} input[name="options"]:checked`);

        if (!selectedOption) {
            alert('Please select an option before sharing.');
            return;
        }

        const selectedValue = selectedOption.value;


        fetch(`${domain}/billty/bilty/share/${bookingId}/${selectedValue}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const pdfUrl = data.url;

                    const whatsappUrl =
                        `https://wa.me/?text=Download%20the%20Bilty%20(${selectedValue})%20PDF%20at%20${encodeURIComponent(pdfUrl)}`;

                    window.open(whatsappUrl, '_blank');
                } else {
                    alert('Failed to generate PDF');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while sharing via WhatsApp');
            });
    }
</script>
