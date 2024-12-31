@if ($type == 'bilty')
    <button type="button" class="btn btn-success"
        onclick="handleBiltyShare('{{ $itemdatacustomer->id }}', '{{ $type }}')">
        <i class="bi bi-share"></i> Shared
    </button>

    <div class="modal fade" id="pdfOptionsModal_{{ $itemdatacustomer->id }}" tabindex="-1"
        aria-labelledby="pdfOptionsLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfOptionsLabel">Bill Options</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <input type="radio" id="driverCopy_{{ $itemdatacustomer->id }}"
                            name="pdfOption_{{ $itemdatacustomer->id }}" value="transporter" class="pdf-option">
                        <label for="driverCopy_{{ $itemdatacustomer->id }}">Transporter Copy</label>
                    </div>
                    <div>
                        <input type="radio" id="customerCopy_{{ $itemdatacustomer->id }}"
                            name="pdfOption_{{ $itemdatacustomer->id }}" value="driver" class="pdf-option">
                        <label for="customerCopy_{{ $itemdatacustomer->id }}">Driver Copy </label>
                    </div>
                    <div>
                        <input type="radio" id="officeCopy_{{ $itemdatacustomer->id }}"
                            name="pdfOption_{{ $itemdatacustomer->id }}" value="consignee" class="pdf-option">
                        <label for="officeCopy_{{ $itemdatacustomer->id }}">Consignee Copy</label>
                    </div>
                    <div>
                        <input type="radio" id="accountCopy_{{ $itemdatacustomer->id }}"
                            name="pdfOption_{{ $itemdatacustomer->id }}" value="consigner" class="pdf-option">
                        <label for="accountCopy_{{ $itemdatacustomer->id }}">Consigner Copy</label>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button id="shareButton_{{ $itemdatacustomer->id }}_{{ $type }}"
                          class="btn btn-success">
                               <i class="fab fa-whatsapp"></i> Share Document
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <button type="button" class="btn btn-success" data-bs-toggle="modal"
        data-bs-target="#customerModal_{{ $itemdatacustomer->id }}_{{ $type }}">
        <i class="bi bi-share"></i> Share
    </button>

    <div class="modal fade" id="customerModal_{{ $itemdatacustomer->id }}_{{ $type }}" tabindex="-1"
        aria-labelledby="customerModalLabel_{{ $itemdatacustomer->id }}_{{ $type }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-top">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="customerModalLabel_{{ $itemdatacustomer->id }}_{{ $type }}">
                        Share {{ ucfirst($type) }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-wrap gap-2">
                        <form
                            action="{{ route('bookings.share_pdf_detail_on_email', ['id' => $itemdatacustomer->id]) }}"
                            method="POST">
                            @csrf
                            <input type="hidden" name="booking_id" value="{{ $itemdatacustomer->booking->id }}">
                            <input type="hidden" name="share_option_customer" value="email">
                            <input type="hidden" name="type" value="{{ $type }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-envelope"></i> Share via Email
                            </button>
                        </form>

                        <button id="shareButton_{{ $itemdatacustomer->id }}_{{ strtolower($type) }}"
                            class="btn btn-success">
                            <i class="fab fa-whatsapp"></i> Share on WhatsApp
                        </button>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<script>
    // Handle Bilty Options
    @if ($type === 'bilty')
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
    @else
        {
            document.addEventListener('DOMContentLoaded', () => {
                const type = "{{ strtolower($type) }}";
                const bookingId = "{{ $itemdatacustomer->id }}";
                const buttonId = `shareButton_${bookingId}_${type}`;
                const shareButton = document.getElementById(buttonId);

                if (shareButton) {
                    shareButton.addEventListener('click', async () => {
                        const fileUrl = `{{url('/')}}/${type}/${bookingId}/view-pdf`;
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
                } else {
                    console.error(`Button with ID "${buttonId}" not found.`);
                }
            });
        }
    @endif
</script>
