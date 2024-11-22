<x-new-bookings page-title="Tab 5">
    <x-auth.form form-action="{{ route('tab5s.store') }}" enctype="">

        <h3 style="color: red;">{{ __('To') }}</h3>

        <div id="stops-wrapper">
            <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
            <input type="hidden" name="company_id" value="{{ request()->company_id }}">
            <!-- Initial set of inputs for the form -->
            {{-- @dd($booking?->tab5?->full_address_to) --}}
            @if(!empty($booking?->tab5?->full_address_to))
                    @foreach ($booking?->tab5?->full_address_to as $index => $fullAddress)
                            <div class="stop-section">
                                <div class="row custom-inline-form">


                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="full_address_to_{{ $index }}">{{ __('Full Address') }}</label>
                                            <input type="text" name="full_address_to[]" id="full_address_to_{{ $index }}"
                                                class="form-control" value="{{ $fullAddress }}" placeholder="{{ __('Full To Address') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="size_{{ $index }}">{{ __('Size') }}</label>
                                            <select name="size[]" id="size_{{ $index }}" class="form-control">
                                                <option value="" {{ $booking?->tab5?->size[$index] ? 'selected' : '' }}>
                                                    {{ __('Select Size') }}
                                                </option>
                                                @foreach (['1BHK', '2BHK', '3BHK', '4BHK', '4BHK+'] as $size)
                                                    <option value="{{ $size }}" {{ $booking?->tab5?->size[$index] == $size ? 'selected' : '' }}>
                                                        {{ $size }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    <!-- Floor Dropdown -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="floor_to_{{ $index }}">{{ __('Floor') }}</label>
                                            <select name="floor_to[]" id="floor_to_{{ $index }}" class="form-control">
                                                <option value="" {{ is_null($booking?->tab5?->floor_to[$index]) ? 'selected' : '' }}>
                                                    {{ __('Floor') }}
                                                </option>
                                                @foreach (range(1, 50) as $floor)
                                                    <option value="{{ $floor }}" {{ $floor == $booking?->tab5?->floor_to[$index] ? 'selected' : '' }}>
                                                        {{ $floor }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Lift Available Dropdown -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="lift_to">{{ __('Lift Available') }}</label>
                                            <select name="lift_to[]" id="lift_to_{{ $index }}"
                                                class="form-control">
                                                <option value="" {{ $booking?->tab5?->lift_to[$index] ? 'selected' : '' }}>
                                                    No Lift</option>
                                                @foreach (['No Lift','All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
                                                    <option value="{{ $liftOption }}"
                                                        {{ $booking?->tab5?->lift_to[$index] === $liftOption ? 'selected' : '' }}>
                                                        {{ $liftOption }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Distance from Vehicle to Stairs Dropdown -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label
                                                for="distance_to">{{ __('Distance from vehicle to stairs') }}</label>
                                            <select name="distance_to[]" id="distance_to_{{ $index }}"
                                                class="form-control">
                                                <option value=""
                                                    {{ $booking?->tab5?->distance_to[$index] ? 'selected' : '' }}>
                                                    Very Close</option>
                                                @foreach (['50MT', '100MT', '100MT+'] as $distanceOption)
                                                    <option value="{{ $distanceOption }}"
                                                        {{ $booking?->tab5?->distance_to[$index] === $distanceOption ? 'selected' : '' }}>
                                                        {{ $distanceOption }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <br>
                    @endforeach
                @else
                <div class="stop-section">
                    <div class="row custom-inline-form">

                        <!-- Full Address Input -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_address_from_new">{{ __('Full Address') }}</label>
                                <input type="text" name="full_address_to[]" id="full_address_from_new" class="form-control"
                                    value="" placeholder="{{ __('Full Address') }}">
                            </div>
                        </div>

                        <!-- Size Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size_new">{{ __('Size') }}</label>
                                <select name="size[]" id="size_new" class="form-control">
                                    <option value="" selected>{{ __('Select Size') }}</option>
                                    @foreach (['1BHK', '2BHK', '3BHK', '4BHK', '4BHK+'] as $size)
                                        <option value="{{ $size }}">{{ $size }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- Floor Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="floor_from">{{ __('Floor') }}</label>
                                <select name="floor_to[]" id="floor_from" class="form-control">
                                    <option value="">
                                        {{ __('Floor') }}
                                    </option>
                                    @foreach (range(1, 50) as $floor)
                                        <option value="{{ $floor }}">
                                            {{ $floor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- Lift Available Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lift_to">{{ __('Lift Available') }}</label>
                                <select name="lift_to[]" id="lift_to" class="form-control">
                                    <option value="">
                                        {{ __('No Lift') }}
                                    </option>
                                    @foreach (['All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
                                        <option value="{{ $liftOption }}">
                                            {{ $liftOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                           <!-- Distance from Vehicle to Stairs Dropdown -->
                           <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distance_to">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance_to[]" id="distance_to" class="form-control">
                                    <option value="" >
                                        {{ __('Very Close') }}
                                    </option>
                                    @foreach (['50MT', '100MT', '100MT+'] as $distanceOption)
                                        <option value="{{ $distanceOption }}">
                                            {{ $distanceOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>



        <div class="d-flex justify-content-start mb-4" style="gap: 10px;">
            <button type="button" class="btn btn-primary" id="add-stop">{{ __('Add Stop') }}</button>
            <button type="button" class="btn btn-danger d-none" id="hide-stop">{{ __('Hide Stop') }}</button>
        </div>

        <!-- Next and Previous Buttons -->
        <div class="d-flex justify-content-end">

            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '4', 'booking_id' => request()->booking_id]) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>

            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />

        </div>

    </x-auth.form>


    <script>
        let stopCount = 0;

        function handleAddStopClick() {
            let stopsWrapper = document.getElementById('stops-wrapper');
            const hideStopButton = document.getElementById('hide-stop');

            if (stopCount === 0) { // This allows only one new stop
                let newStop = stopsWrapper.querySelector('.stop-section').cloneNode(true);

                // Clear the values of the cloned stop to make it ready for new input
                newStop.querySelectorAll('input[type="text"], select').forEach(input => {
                    input.value = '';
                    input.selectedIndex = 0; // Reset select dropdowns
                });

                // Add a unique ID or data-attribute to the cloned stop for removal reference
                newStop.setAttribute('data-stop-id', stopCount); // Add a unique identifier for each stop

                // Create a border element
                // let borderDiv = document.createElement('div');
                // borderDiv.style.borderBottom = '2px solid #ccc'; // Adjust thickness and color
                // borderDiv.style.marginBottom = '5px'; // Optional margin below the border

                // Add a visible Note field in the cloned section (at the end)
                const noteField = document.createElement('div');
                noteField.classList.add('mb-3');
                noteField.innerHTML = `
            <label for="note">{{ __('Note') }}</label>
            <input type="text" name="note[]" class="form-control" placeholder="{{ __('Enter a note') }}">
        `;

                // Append the border and the new stop section first
                stopsWrapper.appendChild(newStop);
                // stopsWrapper.appendChild(borderDiv);

                // Append the Note field at the end of the stop section
                newStop.appendChild(noteField);

                // Show the "Hide Stop" button when a stop is added
                hideStopButton.classList.remove('d-none');

                stopCount++; // Increment the stop count
            } else {
                // If button is clicked again, show alert message
                alert("You can only add 1 stop.");
            }
        }

        function handleHideStopClick() {
            let stopsWrapper = document.getElementById('stops-wrapper');
            const hideStopButton = document.getElementById('hide-stop');

            // Find the last added stop section based on the stopCount
            let stopToRemove = stopsWrapper.querySelector('[data-stop-id="' + (stopCount - 1) + '"]');

            if (stopToRemove) {
                // Remove the last added stop section and its border
                stopsWrapper.removeChild(stopToRemove);
                // stopsWrapper.removeChild(stopsWrapper.lastElementChild); // Remove the borderDiv as well

                stopCount--; // Decrease the stop count

                // If no stops remain, hide the "Hide Stop" button
                if (stopCount === 0) {
                    hideStopButton.classList.add('d-none'); // Hide the button when no more stops
                }
            }
        }

        // Add event listeners for both tabs
        document.getElementById('add-stop').addEventListener('click', handleAddStopClick);
        document.getElementById('hide-stop').addEventListener('click', handleHideStopClick);
    </script>


</x-new-bookings>
