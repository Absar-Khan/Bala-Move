<button type="button" class="btn btn-info" data-bs-toggle="modal"
    data-bs-target="#customerModal-{{ $itemdatacustomer->id }}">
    <i class="bi bi-share"></i> Share With Customer
</button>

<!-- Modal -->
<div class="modal fade" id="customerModal-{{ $itemdatacustomer->id }}" tabindex="-1"
    aria-labelledby="customerModalLabel-{{ $itemdatacustomer->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerModalLabel-{{ $itemdatacustomer->id }}">Share With Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('bookings.share_with_customer') }}" method="POST">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $itemdatacustomer->id }}">

                    <div class="form-group mb-3">
                        <label for="share_option_customer">Choose Share Method:</label>
                        <select name="share_option_customer" id="share_option_customer" class="form-control" required>
                            <option value="" disabled selected>Select an option</option>
                            <option value="email">📧 Email</option>
                            <option value="whatsapp">📱 WhatsApp</option>
                        </select>
                    </div>

                    <div id="shareButtons" class="d-flex justify-content-between mt-3">
                        <button type="submit" id="emailButton" class="btn btn-info w-100 d-none">
                            <i class="bi bi-envelope"></i> Share via Email
                        </button>

                        <a href="#" target="_blank" id="whatsappButton" class="btn btn-success w-100 d-none">
                            <i class="bi bi-whatsapp"></i> Share on WhatsApp
                        </a>
                    </div>

                    <button type="submit" id="sendButton" class="btn btn-success w-100 mt-3 d-none">
                        <i class="bi bi-send"></i> Send
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const shareOption = document.getElementById('share_option_customer');
        const emailButton = document.getElementById('emailButton');
        const whatsappButton = document.getElementById('whatsappButton');
        const sendButton = document.getElementById('sendButton');

        const domain = '{{ env('APP_URL') }}';
        const bookingUrl = `${domain}/booking/details/{{ $itemdatacustomer->id }}`;

        shareOption.addEventListener('change', function() {
            emailButton.classList.add('d-none');
            whatsappButton.classList.add('d-none');
            sendButton.classList.add('d-none');

            if (shareOption.value === 'email') {
                emailButton.classList.remove('d-none');
            } else if (shareOption.value === 'whatsapp') {
                const whatsappUrl =
                    `https://wa.me/?text=Check%20Out%20Booking%20Details%20${encodeURIComponent(bookingUrl)}`;

                whatsappButton.setAttribute('href', whatsappUrl);
                whatsappButton.classList.remove('d-none');
            } else {
                sendButton.classList.remove('d-none');
            }
        });
    });
</script>
