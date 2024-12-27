@if ($bookingdata->vehicle_number == null || request()->route()->getName() == 'bookings.show')
    <button type="button" class="me-3 btn btn-warning" data-bs-toggle="modal" data-bs-target="#addNewVehicle">
        Add vehicle number
    </button>
@elseif(request()->route()->getName() != 'bookings.show')
    <div class="d-inline-block">
        <!-- Vehicle Number Badge -->
        <span class="badge bg-warning text-dark" data-bs-toggle="tooltip" data-bs-placement="top"
            title="Vehicle Number: {{ $bookingdata->vehicle_number }}" style="cursor: pointer;"
            onclick="showVehicleDetails('{{ $bookingdata->vehicle_number }}')">
            View Vehicle Number
        </span>
    </div>
@endif
<!-- Vehicle Number Modal -->
<div class="modal fade" id="vehicleNumberModal" tabindex="-1" aria-labelledby="vehicleNumberModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vehicleNumberModalLabel">Vehicle Number Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="vehicleNumberContent" class="fw-bold"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<x-auth.form form-action="{{ route('bookings.add_vehicle_number') }}">
    <div class="modal fade" id="addNewVehicle" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="addNewVehicleLabel" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addNewVehicleLabel">Add New Vehicle</h1>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $booking_id }}">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <input type="text" name="vehicle_number" class="form-control" placeholder="Enter Vehicle Number">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>
<script>
    function showVehicleDetails(vehicleNumber) {
        document.getElementById('vehicleNumberContent').innerText = vehicleNumber || 'No vehicle number available.';
        new bootstrap.Modal(document.getElementById('vehicleNumberModal')).show();
    }
</script>
