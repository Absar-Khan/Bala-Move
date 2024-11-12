<style>
    .stop-section {
        margin-top: 20px;
        /* Adjust this value as needed */
    }
</style>

<x-new-bookings page-title="Tab 4">
    <x-auth.form form-action="{{ route('tab4s.store') }}" enctype="" id="main-form">

        <h3 style="color: red;">{{ __('From') }}</h3>

        <div id="stops-wrapper">
            <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
            <input type="hidden" name="company_id" value="{{ request()->company_id }}">

            <!-- Initial set of inputs for the form -->
            <div class="stop-section">
                <div class="row custom-inline-form">
                    <!-- Full Address Input -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="moving_date">{{ __('Full Address') }}</label>
                            <input type="text" name="full_address_from[]" id="full_address_from" class="form-control"
                                placeholder="{{ __('Full Address') }}" required>
                        </div>
                    </div>

                    <!-- Size Dropdown -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="size">{{ __('Size') }}</label>
                            <select name="size[]" id="size" class="form-control" required>
                                <option value="" disabled selected>{{ __('Select Size') }}</option>
                                <option value="1BHK">{{ __('1BHK') }}</option>
                                <option value="2BHK">{{ __('2BHK') }}</option>
                                <option value="3BHK">{{ __('3BHK') }}</option>
                                <option value="4BHK">{{ __('4BHK') }}</option>
                                <option value="4BHK+">{{ __('4BHK+') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row custom-inline-form">
                    <!-- Floor Dropdown with 1-50 Loop -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="floor">{{ __('Floor') }}</label>
                            <select name="floor_from[]" id="floor_from" class="form-control" required>
                                <option value="" disabled selected>{{ __('Floor') }}</option>
                                @foreach (range(1, 50) as $floor)
                                    <option value="{{ $floor }}">{{ $floor }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Lift Available Dropdown -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="lift">{{ __('Lift Available') }}</label>
                            <select name="lift_from[]" id="lift_from" class="form-control" required>
                                <option value="" disabled selected>{{ __('No Lift') }}</option>
                                <option value="All Items">{{ __('All Items') }}</option>
                                <option value="Only Small Items">{{ __('Only Small Items') }}</option>
                                <option value="All item except all furniture">{{ __('All item except all furniture') }}
                                </option>
                                <option value="All item except 1 to 5 items">{{ __('All item except 1 to 5 items') }}
                                </option>
                                <option value="All item except 5 to 10 items">{{ __('All item except 5 to 10 items') }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row custom-inline-form">
                    <!-- Distance from Vehicle to Stairs -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                            <select name="distance_from[]" id="distance_from" class="form-control" required>
                                <option value="" disabled selected>{{ __('Very Close') }}</option>
                                <option value="50MT">{{ __('50MT') }}</option>
                                <option value="100MT">{{ __('100MT') }}</option>
                                <option value="100MT+">{{ __('100MT+') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Button to add a new stop -->
        <div class="d-flex justify-content-start mb-4" id="add-stop-wrapper">
            <button type="button" class="btn btn-primary" id="add-stop">{{ __('Add Stop') }}</button>
        </div>

        <!-- Next and Previous Buttons -->
        <div class="d-flex justify-content-end">
            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '3','booking_id' => request()->booking_id]) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>
            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
        </div>

    </x-auth.form>
    <script>
        // Counter for the number of stops added
        let stopCount = 0;

        document.getElementById('add-stop').addEventListener('click', function() {
            let stopsWrapper = document.getElementById('stops-wrapper');
            let addStopButton = document.getElementById('add-stop'); // The "Add Stop" button itself

            // Allow adding only one new stop
            if (stopCount === 0) { // This allows only one new stop
                let newStop = stopsWrapper.querySelector('.stop-section').cloneNode(true);

                // Clear the values of the cloned stop to make it ready for new input
                newStop.querySelectorAll('input[type="text"], select').forEach(input => {
                    input.value = '';
                    input.selectedIndex = 0; // Reset select dropdowns
                });

                // Create a border element
                let borderDiv = document.createElement('div');
                borderDiv.style.borderBottom = '2px solid #ccc'; // Adjust thickness and color
                borderDiv.style.marginBottom = '5px'; // Optional margin below the border

                // Append the new section and the border before the "Add Stop" button
                stopsWrapper.appendChild(borderDiv);
                stopsWrapper.appendChild(newStop);

                // Increment the stop count
                stopCount++;

                // No need to disable the button or change its color
            } else {
                // If button is clicked again, show alert message
                alert("You can only add 1 stop.");
            }
        });
    </script>



</x-new-bookings>
