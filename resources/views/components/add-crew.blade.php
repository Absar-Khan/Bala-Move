@if ($bookingdata?->crew_name == null || request()->route()->getName() == 'bookings.show')
    <button type="button" class="me-3 btn btn-warning" data-bs-toggle="modal" data-bs-target="#addNewCrew">
        Add Crew
    </button>
@elseif (request()->route()->getName() != 'bookings.show')
    <div class="d-inline-block">
        <!-- Crew Name Badge -->
        <span class="badge bg-warning text-dark" data-bs-toggle="tooltip" data-bs-placement="top"
            title="Crew Name: {{ $bookingdata?->crew_name }}" style="cursor: pointer;"
            onclick="showCrewDetails('{{ $bookingdata?->crew_name }}')">
            View Crew Name
        </span>
    </div>
@endif
    <!-- Crew Name Modal -->
    <div class="modal fade" id="crewNameModal" tabindex="-1" aria-labelledby="crewNameModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="crewNameModalLabel">Crew Name Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="crewNameContent" class="fw-bold"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <x-auth.form form-action="{{ route('bookings.add_crew') }}">
        <div class="modal fade" id="addNewCrew" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="addNewCrewLabel" aria-hidden="true">bookingdata

            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="addNewCrewLabel">Add New Crew</h1>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="booking_id" value="{{ $booking_id }}">
                        <input type="hidden" name="type" value="{{ $type }}">

                        <div class="container mt-4">
                            <div id="input-container" class="row g-3">
                                <div class="col-10">
                                    <input type="text" class="form-control" name="name[]" id="name"
                                        placeholder="Add Crew Name" required>
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-success add-service-btn">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </x-auth.form>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputContainer = document.getElementById('input-container');
            const addButton = document.querySelector('.add-service-btn');

            addButton.addEventListener('click', function() {
                const newRow = document.createElement('div');
                newRow.classList.add('row', 'g-3', 'mt-2');

                newRow.innerHTML = `
                <div class="col-10">
                    <input type="text" class="form-control" name="name[]" placeholder="Add Crew Name" required>
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-danger remove-service-btn">-</button>
                </div>
            `;

                inputContainer.appendChild(newRow);

                const removeButton = newRow.querySelector('.remove-service-btn');
                removeButton.addEventListener('click', function() {
                    newRow.remove();
                });
            });
        });
    </script>
    <script>
        function showCrewDetails(crewName) {
            const content = crewName || 'No crew name available.';
            document.getElementById('crewNameContent').innerText = content;
            new bootstrap.Modal(document.getElementById('crewNameModal')).show();
        }
    </script>
