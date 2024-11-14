<button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#customerModal-{{ $itemdatacustomer->id }}">
    <i class="bi bi-share"></i> Share With Customer
</button>

<!-- Customer Modal -->
<div class="modal fade" id="customerModal-{{ $itemdatacustomer->id }}" tabindex="-1"
    aria-labelledby="customerModalLabel-{{ $itemdatacustomer->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerModalLabel-{{ $itemdatacustomer->id }}">Share With Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-wrap gap-2">

                    <form action="{{ route('bookings.share_with_customer') }}" method="POST">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $itemdatacustomer->id }}">
                        <input type="hidden" name="share_option_customer" value="email">
                        <input type="hidden" name="type" value="customer">
                        <button type="submit" class="btn btn-primary mb-2">
                            <i class="fas fa-envelope"></i> Email
                        </button>
                    </form>


                    <button type="button" class="btn btn-success mb-2"
                        onclick="shareViaWhatsAppCustomer('{{ $itemdatacustomer->id }}')">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
 function shareViaWhatsAppCustomer(bookingId) {
        const domain = '{{ env('APP_URL') }}';
        const bookingUrl = `${domain}/booking/details/{{ $itemdatacustomer->id }}`;

        const whatsappUrl = `https://wa.me/?text=Check%20Out%20Booking%20Details%20${encodeURIComponent(bookingUrl)}`;

        window.open(whatsappUrl, '_blank');
    }
</script>
