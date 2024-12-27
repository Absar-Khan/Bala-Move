@if ($bookingdata->dispatch_note == null || request()->route()->getName() == 'bookings.show')
    <button type="button" class="me-3 btn btn-warning" data-bs-toggle="modal"
        data-bs-target="#addDispatchNote{{ $booking_id }}">
        Add Dispatch
    </button>
@elseif(request()->route()->getName() != 'bookings.show')
    <div class="d-inline-block">
        <!-- Dispatch Note Badge -->
        <span class="badge bg-warning text-dark" data-bs-toggle="tooltip" data-bs-placement="top"
            title="Click to view full Dispatch Note" style="cursor: pointer;"
            onclick="showDispatchModal('{{ $bookingdata->dispatch_note }}')">
            View Dispatch Note
        </span>
    </div>
@endif
<!-- Dispatch Note Modal -->
<div class="modal fade" id="dispatchNoteModal" tabindex="-1" aria-labelledby="dispatchNoteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dispatchNoteModalLabel">Dispatch Note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="dispatchNoteContent" class="text-wrap"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<x-auth.form form-action="{{ route('bookings.add_dispatch') }}">
    <div class="modal fade" id="addDispatchNote{{ $booking_id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="addDispatchNote{{ $booking_id }}Label" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addDispatchNote{{ $booking_id }}Label">Add Dispatch Note</h1>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $booking_id }}">

                    <x-auth.text-area name="dispatch" id="dispatch" place="Add Dispatch Note" val=""
                        required="true" />

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>
<script>
    function showDispatchModal(note) {
        document.getElementById('dispatchNoteContent').innerText = note || 'No dispatch note available.';
        new bootstrap.Modal(document.getElementById('dispatchNoteModal')).show();
    }
</script>
