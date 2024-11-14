<button type="button" class="me-3 btn btn-warning" data-bs-toggle="modal" data-bs-target="#addNewVehicle">
    Add vehicle number
</button>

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


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary">Change
                    Status</button>
            </div>
        </div>
    </div>
</div>
