<button type="button" class="me-3 btn btn-warning" data-bs-toggle="modal" data-bs-target="#addNewCrew">
    Add Crew
</button>

<x-auth.form form-action="{{ route('bookings.add_crew') }}">
    <div class="modal fade" id="addNewCrew" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="addNewCrewLabel" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addNewCrewLabel">Add New Vehicle</h1>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" value="{{ $booking_id }}">
                    <input type="hidden" name="type" value="{{ $type }}">

                    <x-auth.input-field type="text" name="name" id="name" val=""
                        place="Add Crew Name" required="true" />

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </div>
        </div>
    </div>
</x-auth.form>
