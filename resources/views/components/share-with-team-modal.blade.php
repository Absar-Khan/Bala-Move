<button type="button" class="btn btn-secondary" data-bs-toggle="modal"
    data-bs-target="#permissionsModal-{{ $itemdatateam->id }}" data-booking-id="{{ $itemdatateam->id }}">
    <i class="bi bi-share"></i> Share With Team
</button>

<!-- Permission Modal -->
<div class="modal fade" id="permissionsModal-{{ $itemdatateam->id }}" tabindex="-1"
    aria-labelledby="permissionsModalLabel-{{ $itemdatateam->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="permissionsModalLabel-{{ $itemdatateam->id }}">Set Permissions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted" style="background-color: #f8d7da; padding: 10px; border-radius: 5px;">
                    If you do not select any permission, none of the data for this tab will be visible.
                </p>

                <form id="permissionsForm-{{ $itemdatateam->id }}"
                    action="{{ route('bookings.store_permissions', ['booking_id' => $itemdatateam->id]) }}"
                    method="POST" data-booking-id="{{ $itemdatateam->id }}">
                    @csrf
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="personal1" name="permissions[]"
                            value="address">
                        <label class="form-check-label" for="personal1">Address</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="personal2" name="permissions[]"
                            value="stop">
                        <label class="form-check-label" for="personal2">Add Stop</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="personal3" name="permissions[]"
                            value="items">
                        <label class="form-check-label" for="personal3">List of Items</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="personal4" name="permissions[]"
                            value="dispatch">
                        <label class="form-check-label" for="personal4">Dispatch Note</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="personal5" name="permissions[]"
                            value="customer_note">
                        <label class="form-check-label" for="personal5">Note for Customer</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="personal6" name="permissions[]"
                            value="additional_services">
                        <label class="form-check-label" for="personal6">Additional Services</label>
                    </div>
                    <button type="submit" class="btn btn-secondary mt-3 ms-auto">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Team Modal -->
<div class="modal fade" id="teamModal-{{ $itemdatateam->id }}" tabindex="-1"
    aria-labelledby="teamModalLabel-{{ $itemdatateam->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="teamModalLabel-{{ $itemdatateam->id }}">Share With Team</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-wrap gap-2">
                    <form action="{{ route('bookings.share_with_customer') }}" method="POST">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $itemdatateam->id }}">
                        <input type="hidden" name="share_option_customer" value="email">
                        <input type="hidden" name="type" value="team">
                        <button type="submit" class="btn btn-primary mb-2">
                            <i class="fas fa-envelope"></i> Email
                        </button>
                    </form>
                    <button type="button" class="btn btn-success mb-2"
                        onclick="shareViaWhatsApp('{{ $itemdatateam->id }}')">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('form[id^="permissionsForm"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.delete('permissions[]');

            const permissions = Array.from(this.querySelectorAll('input[name="permissions[]"]:checked'))
                .map(checkbox => checkbox.value);

            if (permissions.length === 0) {
                permissions.push('none');
            }

            permissions.forEach(permission => {
                formData.append('permissions[]', permission);
            });

            const action = this.action;

            fetch(action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const permissionsModal = document.querySelector(
                            `#permissionsModal-${this.dataset.bookingId}`);
                        const bootstrapPermissionsModal = bootstrap.Modal.getInstance(
                            permissionsModal);
                        bootstrapPermissionsModal.hide();

                        const teamModalToOpen = new bootstrap.Modal(document.getElementById(
                            `teamModal-${this.dataset.bookingId}`));
                        teamModalToOpen.show();
                    } else {
                        alert(data.message || 'Unknown error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('There was an error processing your request.');
                });
        });
    });


    function shareViaWhatsApp(bookingId) {
        const domain = '{{ env('APP_URL') }}';
        const bookingUrl = `${domain}/booking/team/details/{{ $itemdatateam->id }}`;

        const whatsappUrl = `https://wa.me/?text=Check%20Out%20Booking%20Details%20${encodeURIComponent(bookingUrl)}`;

        window.open(whatsappUrl, '_blank');
    }
</script>
