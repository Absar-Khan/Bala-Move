<button type="button" class="btn  btn-primary" data-bs-toggle="modal" data-bs-target="#customerModal-{{ $itemdatacustomer->id }}">
    <i class="bi bi-share"></i> Share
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
                        <input type="hidden" name="booking_id" value="{{ $itemdatacustomer->booking->id }}">
                        <input type="hidden" name="share_option_customer" value="email">
                        <input type="hidden" name="type" value="{{$type}}">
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
    @if(isset($itemdatacustomer) && isset($itemdatacustomer->id))
        function shareViaWhatsAppCustomer(bookingId) {
            const domain = '{{ env('APP_URL') }}';
            const bookingUrl = `${domain}/{{ $type }}/details/{{ $itemdatacustomer->booking->id }}/{{ $type }}`;
      const whatsappUrl = `https://wa.me/?text=Check%20Out%20{{ $type }}%20Details%20${encodeURIComponent(bookingUrl)}`;
            window.open(whatsappUrl, '_blank');
        }
    @else
        console.log('Item or item.id is not set.');
    @endif
</script>
