<button type="button" class="btn btn-primary" data-bs-toggle="modal"
    data-bs-target="#customerModal-{{ $itemdatacustomer->id }}-{{ $type }}">
    <i class="bi bi-share"></i> Share
</button>

<!-- Modal -->
<div class="modal fade" id="customerModal-{{ $itemdatacustomer->id }}-{{ $type }}" tabindex="-1"
    aria-labelledby="customerModalLabel-{{ $itemdatacustomer->id }}-{{ $type }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerModalLabel-{{ $itemdatacustomer->id }}-{{ $type }}">
                    Share {{ ucfirst($type) }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-wrap gap-2">
                    <form action="{{ route('bookings.share_pdf_detail_on_email', ['id' => $itemdatacustomer->id]) }}"
                        method="POST">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $itemdatacustomer->booking->id }}">
                        <input type="hidden" name="share_option_customer" value="email">
                        <input type="hidden" name="type" value="{{ $type }}">
                        <button type="submit" class="btn btn-primary mb-2">
                            <i class="fas fa-envelope"></i> Share via Email
                        </button>
                    </form>

                    <button id="shareButton-{{ $itemdatacustomer->id }}-{{ $type }}" class="btn btn-success">
                        <i class="fab fa-whatsapp"></i> Share on WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.getElementById('shareButton-{{ $itemdatacustomer->id }}-{{ $type }}').addEventListener('click',
        async () => {
            const type = "{{ $type }}";
            const bookingId = "{{ $itemdatacustomer->id }}";
            const fileUrl = `/${type}/${bookingId}/view-pdf`;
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
</script>
