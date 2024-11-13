<button type="button" class="btn btn-info" data-bs-toggle="modal"
    data-bs-target="#customerModal-{{ $itemdatacustomer->id }}">
    Share With Customer
</button>

<div class="modal fade" id="customerModal-{{ $itemdatacustomer->id }}" tabindex="-1"
    aria-labelledby="customerModalLabel-{{ $itemdatacustomer->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header ">
                <h5 class="modal-title" id="customerModalLabel-{{ $itemdatacustomer->id }}">Share With Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('bookings.share_with_customer') }}" method="POST">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $itemdatacustomer->id }}">

                    <div class="form-group">
                        <label for="share_option_customer">Share via:</label>
                        <select name="share_option_customer" id="share_option_customer" class="form-control" required>
                            <option value="" disabled selected>Select an option</option>
                            <option value="email">📧 Email</option>
                            <option value="whatsapp">📱 WhatsApp</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Send</button>
                </form>

            </div>
        </div>
    </div>
</div>



