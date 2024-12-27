<style>
    .stop-section {
        margin-top: 20px;
        /* Adjust this value as needed */
    }
</style>
@php
$booking=App\Models\Booking::where('id',request()->booking_id)
->where('status','onsite')->first() ;
// dd($booking);
@endphp
<x-new-bookings page-title="Tab 4">
    <x-auth.form form-action="{{ route('tab4s.store') }}" enctype="" id="main-form">

        <h3 style="color: red;">{{ __('From') }}</h3>

        <div id="stops-wrapper">
            <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
            <input type="hidden" name="company_id" value="{{ request()->company_id }}">

            <!-- Initial set of inputs for the form -->
        @if (!empty($booking?->tab4?->full_address_from))
            @foreach ($booking?->tab4?->full_address_from as $index => $fullAddress)
                <div class="stop-section">
                    <div class="row custom-inline-form">

                        <!-- Full Address Input -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_address_from_{{ $index }}">{{ __('Full Address') }}</label>
                                <input type="text" name="full_address_from[]" id="full_address_from_{{ $index }}"
                                    class="form-control" value="{{ $fullAddress }}" placeholder="{{ __('Full Address') }}">
                            </div>
                        </div>

                        <!-- Size Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size_{{ $index }}">{{ __('Size') }}</label>
                                <select name="size[]" id="size_{{ $index }}" class="form-control">
                                    <option value="" {{ $booking?->tab4?->size[$index] ? 'selected' : '' }}>
                                        {{ __('Select Size') }}
                                    </option>
                                    @foreach (['N/A','1BHK', '2BHK', '3BHK', '4BHK', '4BHK+'] as $size)
                                        <option value="{{ $size }}" {{ $booking?->tab4?->size[$index] == $size ? 'selected' : '' }}>
                                            {{ $size }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Floor Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="floor_from_{{ $index }}">{{ __('Floor') }}</label>
                                <select name="floor_from[]" id="floor_from_{{ $index }}" class="form-control">
                                    <option value="" {{ is_null($booking?->tab4?->floor_from[$index]) ? 'selected' : '' }}>
                                        {{ __('Floor') }}
                                    </option>
                                    @foreach (range(1, 50) as $floor)
                                        <option value="{{ $floor }}" {{ $floor == $booking?->tab4?->floor_from[$index] ? 'selected' : '' }}>
                                            {{ $floor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Lift Available Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lift_from_{{ $index }}">{{ __('Lift Available') }}</label>
                                <select name="lift_from[]" id="lift_from_{{ $index }}" class="form-control">
                                    <option value="" {{ is_null($booking?->tab4?->lift_from[$index]) ? 'selected' : '' }}>
                                        {{ __('Select Lift') }}
                                    </option>
                                    @foreach (['No Lift','All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
                                        <option value="{{ $liftOption }}" {{ $booking?->tab4?->lift_from[$index] === $liftOption ? 'selected' : '' }}>
                                            {{ $liftOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Distance from Vehicle to Stairs Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distance_from_{{ $index }}">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance_from[]" id="distance_from_{{ $index }}" class="form-control">
                                    <option value="" {{ is_null($booking?->tab4?->distance_from[$index]) ? 'selected' : '' }}>
                                        {{ __('Select Distance') }}
                                    </option>
                                    @foreach (['Very Close','50MT', '100MT', '100MT+'] as $distanceOption)
                                        <option value="{{ $distanceOption }}" {{ $booking?->tab4?->distance_from[$index] === $distanceOption ? 'selected' : '' }}>
                                            {{ $distanceOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                </div>
                <br><br>
            @endforeach
            @else
                <!-- Empty Form for Adding New Data -->
                <div class="stop-section">
                    <div class="row custom-inline-form">

                        <!-- Full Address Input -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_address_from_new">{{ __('Full Address') }}</label>
                                <input type="text" name="full_address_from[]" id="full_address_from_new" class="form-control"
                                    value="{{$booking?->address}}" placeholder="{{ __('Full Address') }}">
                            </div>
                        </div>
                        <!-- Size Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size_new">{{ __('Size') }}</label>
                                <select name="size[]" id="size_new" class="form-control">
                                    <option value="" selected>{{ __('Select Size') }}</option>
                                    @foreach (['N/A','1BHK', '2BHK', '3BHK', '4BHK', '4BHK+'] as $size)
                                        <option value="{{ $size }}">{{ $size }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- Floor Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="floor_from">{{ __('Floor') }}</label>
                                <select name="floor_from[]" id="floor_from" class="form-control">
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
                                <label for="lift_from">{{ __('Lift Available') }}</label>
                                <select name="lift_from[]" id="lift_from" class="form-control">
                                    <option value="">
                                        {{ __('select Lift') }}
                                    </option>
                                    @foreach (['No Lift','All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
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
                                <label for="distance_from">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance_from[]" id="distance_from" class="form-control">
                                    <option value="">
                                        {{ __('Select Distance') }}
                                    </option>
                                    @foreach (['Very Close','50MT', '100MT', '100MT+'] as $distanceOption)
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
    {{-- @dd($booking?->tab4?->full_address_from) --}}
    <script>
        // Reference DOM elements
        const stopsWrapper = document.getElementById('stops-wrapper');
        const addStopButton = document.getElementById('add-stop');
        const hideStopButton = document.getElementById('hide-stop');
        let stopCount = @if (isset($booking?->tab4?->full_address_from[1]))  1  @else 0 @endif;

        addStopButton.addEventListener('click', function () {
            if (stopCount === 0) {
                const newStop = stopsWrapper.querySelector('.stop-section').cloneNode(true);

                newStop.querySelectorAll('input, select').forEach(input => {
                    input.value = '';
                    input.selectedIndex = 0;
                });

                const sizeField = newStop.querySelector('[name="size[]"]').closest('.col-md-6');
                if (sizeField) {
                    sizeField.classList.add('d-none');
                }
                const noteField = document.createElement('div');
                noteField.classList.add('mb-3');
                noteField.innerHTML = `
                    <label for="note">{{ __('Note') }}</label>
                    <textarea name="note" class="form-control" placeholder="{{ __('Enter a note') }}" rows="4"></textarea>
                `;
                newStop.querySelector('.row').appendChild(noteField);

                stopsWrapper.appendChild(newStop);

                hideStopButton.classList.remove('d-none');

                stopCount++;
            } else {
                alert("You can only add 1 additional stop.");
            }
        });

        hideStopButton.addEventListener('click', function () {
            const addedStop = stopsWrapper.lastElementChild;
            if (addedStop) {
                stopsWrapper.removeChild(addedStop);
                stopCount--;
                hideStopButton.classList.add('d-none');
            }
        });
    </script>




</x-new-bookings>
