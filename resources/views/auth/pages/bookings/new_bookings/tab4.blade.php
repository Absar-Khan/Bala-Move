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
                    {{-- @dd($booking?->tab4?->size) --}}
                    <!-- Left Column: Three Input Fields -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="full_address_from">{{ __('Full Address') }}</label>
                            <input type="text" name="full_address_from[]" id="full_address_from" class="form-control"
                                placeholder="{{ __('Full Address') }}"  value="{{$booking?->tab4?->full_address_from[0]}}" required>
                        </div>
                        <div class="mb-3">
                            <label for="size">{{ __('Size') }}</label>
                            <select name="size[]" id="size" class="form-control" required>
                                <option value="" disabled selected>{{ __('Select Size') }}</option>
                                <option value="1BHK" {{$booking?->tab4?->size[0]=='1BHK'?'selected':''}}>{{ __('1BHK') }}</option>
                                <option value="2BHK" {{$booking?->tab4?->size[0]=='2BHK'?'selected':''}}>{{ __('2BHK') }}</option>
                                <option value="3BHK" {{$booking?->tab4?->size[0]=='3BHK'?'selected':''}}>{{ __('3BHK') }}</option>
                                <option value="4BHK" {{$booking?->tab4?->size[0]=='4BHK'?'selected':''}}>{{ __('4BHK') }}</option>
                                <option value="4BHK+"{{$booking?->tab4?->size[0]=='4BHK+'?'selected':''}}>{{ __('4BHK+') }}</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="floor_from">{{ __('Floor') }}</label>
                            <select name="floor_from[]" id="floor_from" class="form-control" required>
                                <option value="" disabled selected>{{ __('Floor') }}</option>
                                @foreach (range(1, 50) as $floor)
                                    <option value="{{ $floor }}" {{$booking?->tab4?->floor_from[0]==$floor?'selected':''}}>{{ $booking?->tab4?->floor_from[0] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Right Column: Three Input Fields -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="lift_from">{{ __('Lift Available') }}</label>
                            <select name="lift_from[]" id="lift_from" class="form-control" required>
                                <option value="No Lift" {{$booking?->tab4?->lift_from[0]=='No Lift'?'selected':''}}>{{ __('No Lift') }}</option>
                                <option value="All Items" {{$booking?->tab4?->lift_from[0]=='All Items'?'selected':''}}>{{ __('All Items') }}</option>
                                <option value="Only Small Items" {{$booking?->tab4?->lift_from[0]=='Only Small Items'?'selected':''}}>{{ __('Only Small Items') }}</option>
                                <option value="All item except all furniture" {{$booking?->tab4?->lift_from[0]=='All item except all furniture'?'selected':''}}>{{ __('All item except all furniture') }}
                                </option>
                                <option value="All item except 1 to 5 items" {{$booking?->tab4?->lift_from[0]=='All item except 1 to 5 items'?'selected':''}}>{{ __('All item except 1 to 5 items') }}
                                </option>
                                <option value="All item except 5 to 10 items" {{$booking?->tab4?->lift_from[0]=='All item except 5 to 10 items'?'selected':''}}>{{ __('All item except 5 to 10 items') }}
                                </option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="distance_from">{{ __('Distance from vehicle to stairs') }}</label>
                            <select name="distance_from[]" id="distance_from" class="form-control" required>
                                <option value="" selected>{{ __('Very Close') }}</option>
                                <option value="50MT" {{$booking?->tab4?->distance_from[0]=='50MT'?'selected':''}}>{{ __('50MT') }}</option>
                                <option value="100MT" {{$booking?->tab4?->distance_from[0]=='100MT'?'selected':''}}>{{ __('100MT') }}</option>
                                <option value="100MT+" {{$booking?->tab4?->distance_from[0]=='100MT+'?'selected':''}}>{{ __('100MT+') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons for Adding and Hiding Stop -->
        <div class="d-flex justify-content-start mb-4" style="gap: 10px;">
            <button type="button" class="btn btn-primary" id="add-stop">{{ __('Add Stop') }}</button>
            <button type="button" class="btn btn-danger d-none" id="hide-stop">{{ __('Hide Stop') }}</button>
        </div>

        {{-- <!-- Button to add a new stop -->
        <div class="d-flex justify-content-start mb-4" id="add-stop-wrapper">
            <button type="button" class="btn btn-primary" id="add-stop">{{ __('Add Stop') }}</button>
        </div> --}}

        <!-- Next and Previous Buttons -->
        <div class="d-flex justify-content-end">
            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '3', 'booking_id' => request()->booking_id]) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>
            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
        </div>

    </x-auth.form>
    <script>
        // Reference DOM elements
        const stopsWrapper = document.getElementById('stops-wrapper');
        const addStopButton = document.getElementById('add-stop');
        const hideStopButton = document.getElementById('hide-stop');
        let stopCount = 0; // Track the number of stops added

        // Handle Add Stop button click
        addStopButton.addEventListener('click', function () {
            if (stopCount === 0) {
                // Clone the initial stop section
                const newStop = stopsWrapper.querySelector('.stop-section').cloneNode(true);

                // Clear input and dropdown values
                newStop.querySelectorAll('input, select').forEach(input => {
                    input.value = '';
                    input.selectedIndex = 0; // Reset dropdown
                });

                // Add a visible Note field in the cloned section
                const noteField = document.createElement('div');
                noteField.classList.add('mb-3');
                noteField.innerHTML = `
                    <label for="note">{{ __('Note') }}</label>
                    <input type="text" name="note[]" class="form-control" placeholder="{{ __('Enter a note') }}">
                `;
                newStop.querySelector('.row').appendChild(noteField);

                // Append the new stop section to the wrapper
                stopsWrapper.appendChild(newStop);

                // Show the Hide button
                hideStopButton.classList.remove('d-none');

                // Increment the stop count
                stopCount++;
            } else {
                alert("You can only add 1 additional stop.");
            }
        });

        // Handle Hide Stop button click
        hideStopButton.addEventListener('click', function () {
            // Remove the last added stop section
            const addedStop = stopsWrapper.lastElementChild;
            if (addedStop) {
                stopsWrapper.removeChild(addedStop);
                stopCount--;
                hideStopButton.classList.add('d-none'); // Hide the button
            }
        });
    </script>




</x-new-bookings>
