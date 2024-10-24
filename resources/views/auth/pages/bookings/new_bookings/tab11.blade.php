<x-new-bookings page-title="Tab 11" :company="$company">
    <x-auth.form form-action="{{ route('booking.success') }}" enctype="">

        <h3 style="color: red;" class="mb-4 text-center">{{ __('Kindly Review Your Booking Details') }}</h3>

        {{-- ====================================== Tab 1 ================================= --}}
        <x-auth.card card-header="Basic Details">

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="name" id="name" required=""
                        place="{{ __('Name') }}" val="" extraclasses="mb-3" label="{{ __('Name') }}" />
                </div>

                <div class="col-md-6">
                    <x-auth.input-field type="number" name="email" id="email" required=""
                        place="{{ __('Mobile Number') }}" val="" extraclasses="mb-3"
                        label="{{ __('Mobile Number') }}" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="mobile" id="mobile" required=""
                        place="{{ __('What’s App No') }}" val="" extraclasses="mb-3"
                        label="{{ __('What’s App No') }}" />
                </div>
                <div class="col-md-6">
                    <x-auth.input-field type="email" name="shift_date" id="shift_date" required=""
                        place="{{ __('Email') }}" val="" extraclasses="mb-3" label="{{ __('Email') }}" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="from" id="from" required=""
                        place="{{ __('From') }}" val="" extraclasses="mb-3" label="{{ __('From') }}" />
                </div>
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="to" id="to" required=""
                        place="{{ __('To') }}" val="" extraclasses="mb-3" label="{{ __('To') }}" />
                </div>
            </div>


            <div class="col-md-8">
                <div class="mb-3">
                    <label for="">Service Type</label><span class="text-danger">*</span>
                    <div id="service_type">
                        <div class="row mt-3">
                            <div class="col-md-3">
                                <input type="checkbox" name="service_type[]" value="House" id="service_type_house"
                                    {{ (is_array(old('service_type')) && in_array('House', old('service_type'))) || (isset($booking) && in_array('House', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_house">House</label>
                            </div>
                            <div class="col-md-3">
                                <input type="checkbox" name="service_type[]" value="Office" id="service_type_office"
                                    {{ (is_array(old('service_type')) && in_array('Office', old('service_type'))) || (isset($booking) && in_array('Office', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_office">Office</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="Car" id="service_type_car"
                                    {{ (is_array(old('service_type')) && in_array('Car', old('service_type'))) || (isset($booking) && in_array('Car', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_car">Car</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="Bike" id="service_type_bike"
                                    {{ (is_array(old('service_type')) && in_array('Bike', old('service_type'))) || (isset($booking) && in_array('Bike', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_bike">Bike</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="Storage" id="service_type_storage"
                                    {{ (is_array(old('service_type')) && in_array('Storage', old('service_type'))) || (isset($booking) && in_array('Storage', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_storage">Storage</label>
                            </div>
                        </div>
                    </div>
                    @error('service_type')
                        <p class="text-danger text-xs mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>


        </x-auth.card>

        {{-- ====================================== Tab 2 ================================= --}}

        <br>
        <x-auth.card card-header="Shifting Date">


            <div class="row custom-inline-form">

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="moving_date">{{ __('Moving Date') }}</label>
                        <input type="date" name="moving_date" id="moving_date" class="form-control"
                            placeholder="{{ __('Moving Date') }}">
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="time">{{ __('Time') }}</label>
                        <select name="time" id="time" class="form-control">
                            <option value="" disabled selected>{{ __('Select Time') }}</option>
                            <option value="Morning">{{ __('Morning') }}</option>
                            <option value="Afternoon">{{ __('Afternoon') }}</option>
                            <option value="Evening">{{ __('Evening') }}</option>
                        </select>
                    </div>
                </div>
            </div>



            <div class="col-md-12 d-flex align-items-center justify-content-between">

                <div class="d-flex align-items-center"
                    style="color: #FB6946; border: dotted; padding: 22px; white-space: nowrap;">
                    Upto 25% Off on Red Marked Dates
                </div>

                <div id="service_type" class="ms-3">
                    <div class="row">
                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="House" id="service_type_house"
                                {{ (is_array(old('service_type')) && in_array('House', old('service_type'))) || (isset($booking) && in_array('House', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                            <label for="service_type_house" class="ms-2">Selected date is flexible</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="Office" id="service_type_office"
                                {{ (is_array(old('service_type')) && in_array('Office', old('service_type'))) || (isset($booking) && in_array('Office', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                            <label for="service_type_office" class="ms-2">One day advance packing</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="Car" id="service_type_car"
                                {{ (is_array(old('service_type')) && in_array('Car', old('service_type'))) || (isset($booking) && in_array('Car', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                            <label for="service_type_car" class="ms-2">Shifting in 2 days</label>
                        </div>
                    </div>
                </div>
            </div>
        </x-auth.card>

        {{-- ====================================== Tab 3 ================================= --}}
        <br>
        <x-auth.card card-header="Shifting Date">

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="name" id="name" required=""
                        place="{{ __('Name') }}" val="" extraclasses="mb-3"
                        label="{{ __('Name') }}" />
                </div>

                <div class="col-md-6">
                    <x-auth.input-field type="number" name="email" id="email" required=""
                        place="{{ __('Mobile Number') }}" val="" extraclasses="mb-3"
                        label="{{ __('Mobile Number') }}" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="mobile" id="mobile" required=""
                        place="{{ __('What’s App No') }}" val="" extraclasses="mb-3"
                        label="{{ __('What’s App No') }}" />
                </div>
                <div class="col-md-6">
                    <x-auth.input-field type="email" name="shift_date" id="shift_date" required=""
                        place="{{ __('Email') }}" val="" extraclasses="mb-3"
                        label="{{ __('Email') }}" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="from" id="from" required=""
                        place="{{ __('From') }}" val="" extraclasses="mb-3"
                        label="{{ __('From') }}" />
                </div>
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="to" id="to" required=""
                        place="{{ __('To') }}" val="" extraclasses="mb-3"
                        label="{{ __('To') }}" />
                </div>
            </div>


            <div class="col-md-6">
                <div class="mb-3">
                    <label for="">Service Type</label><span class="text-danger">*</span>
                    <div id="service_type">
                        <div class="row">
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="House" id="service_type_house"
                                    {{ (is_array(old('service_type')) && in_array('House', old('service_type'))) || (isset($booking) && in_array('House', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_house">House</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="Office" id="service_type_office"
                                    {{ (is_array(old('service_type')) && in_array('Office', old('service_type'))) || (isset($booking) && in_array('Office', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_office">Office</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="Car" id="service_type_car"
                                    {{ (is_array(old('service_type')) && in_array('Car', old('service_type'))) || (isset($booking) && in_array('Car', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_car">Car</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="Bike" id="service_type_bike"
                                    {{ (is_array(old('service_type')) && in_array('Bike', old('service_type'))) || (isset($booking) && in_array('Bike', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_bike">Bike</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="Storage"
                                    id="service_type_storage"
                                    {{ (is_array(old('service_type')) && in_array('Storage', old('service_type'))) || (isset($booking) && in_array('Storage', explode(',', $booking->service_type))) ? 'checked' : '' }}>
                                <label for="service_type_storage">Storage</label>
                            </div>
                        </div>
                    </div>
                    @error('service_type')
                        <p class="text-danger text-xs mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </x-auth.card>

        {{-- ====================================== Tab 4 ================================= --}}
        <br>
        <x-auth.card card-header="Shifting Date">

            <div id="stops-wrapper">
                <!-- Initial set of inputs for the form -->
                <div class="stop-section">
                    <div class="row custom-inline-form">
                        <!-- Full Address Input -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="moving_date">{{ __('Full Address') }}</label>
                                <input type="text" name="moving_date[]" id="moving_date" class="form-control"
                                    placeholder="{{ __('Full Address') }}">
                            </div>
                        </div>

                        <!-- Size Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size">{{ __('Size') }}</label>
                                <select name="size[]" id="size" class="form-control">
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
                                <select name="floor[]" id="floor" class="form-control">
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
                                <select name="lift[]" id="lift" class="form-control">
                                    <option value="" disabled selected>{{ __('No Lift') }}</option>
                                    <option value="All Items">{{ __('All Items') }}</option>
                                    <option value="Only Small Items">{{ __('Only Small Items') }}</option>
                                    <option value="All item except all furniture">
                                        {{ __('All item except all furniture') }}</option>
                                    <option value="All item except 1 to 5 items">
                                        {{ __('All item except 1 to 5 items') }}</option>
                                    <option value="All item except 5 to 10 items">
                                        {{ __('All item except 5 to 10 items') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row custom-inline-form">
                        <!-- Distance from Vehicle to Stairs -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance[]" id="distance" class="form-control">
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


        </x-auth.card>

        {{-- ====================================== Tab 5 ================================= --}}
        <br>
        <x-auth.card card-header="Shifting Date">
            <div id="stops-wrapper">
                <div class="stop-section">
                    <div class="row custom-inline-form">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="moving_date">{{ __('Full Address') }}</label>
                                <input type="text" name="moving_date[]" id="moving_date" class="form-control"
                                    placeholder="{{ __('Full Address') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size">{{ __('Size') }}</label>
                                <select name="size[]" id="size" class="form-control">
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="floor">{{ __('Floor') }}</label>
                                <select name="floor[]" id="floor" class="form-control">
                                    <option value="" disabled selected>{{ __('Floor') }}</option>
                                    @foreach (range(1, 50) as $floor)
                                        <option value="{{ $floor }}">{{ $floor }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lift">{{ __('Lift Available') }}</label>
                                <select name="lift[]" id="lift" class="form-control">
                                    <option value="" disabled selected>{{ __('No Lift') }}</option>
                                    <option value="All Items">{{ __('All Items') }}</option>
                                    <option value="Only Small Items">{{ __('Only Small Items') }}</option>
                                    <option value="All item except all furniture">
                                        {{ __('All item except all furniture') }}
                                    </option>
                                    <option value="All item except 1 to 5 items">
                                        {{ __('All item except 1 to 5 items') }}
                                    </option>
                                    <option value="All item except 5 to 10 items">
                                        {{ __('All item except 5 to 10 items') }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row custom-inline-form">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance[]" id="distance" class="form-control">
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

        </x-auth.card>

        {{-- ====================================== Tab 6 ================================= --}}
        <br>
        <x-auth.card card-header="Shifting Date">

            <div class="mb-3">
                <label>{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>


                <div class="form-check">
                    <input type="radio" name="special_items" id="special_items_yes" class="form-check-input"
                        value="yes" onclick="toggleDetails(true)">
                    <label for="special_items_yes" class="form-check-label">{{ __('Yes') }}</label>
                </div>
                <div class="form-check">
                    <input type="radio" name="special_items" id="special_items_no" class="form-check-input"
                        value="no" onclick="toggleDetails(false)">
                    <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
                </div>
            </div>

            <div id="additional-details" class="mb-3" style="display: none;">
                <label for="special_item_details">{{ __('If Yes, please specify here') }}</label>
                <textarea name="special_item_details" id="special_item_details" class="form-control"
                    placeholder="{{ __('Specify special items here') }}" rows="4"></textarea>
            </div>

        </x-auth.card>

        {{-- ====================================== Tab 7 ================================= --}}
        <br>
        <x-auth.card card-header="Shifting Date">
            <div id="additional-services-wrapper">

                <div class="row mb-3 additional-service">
                    <div class="col" style="padding-top: 14px">
                        <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>
                        <select name="services[]" class="form-control">
                            <option value="">{{ __('Select Service') }}</option>
                            <option value="furniture_removal_fitting">
                                {{ __('Remove and fitting of basic furniture') }}</option>
                            <option value="ac_remove_only">{{ __('AC remove only') }}</option>
                            <option value="ac_fitting_only">{{ __('AC fitting only') }}</option>
                            <option value="ac_remove_fitting">{{ __('AC remove and fitting') }}</option>
                            <option value="tv_remove">{{ __('TV remove') }}</option>
                            <option value="tv_fitting">{{ __('TV fitting') }}</option>
                            <option value="tv_remove_fitting">{{ __('TV remove and fitting') }}</option>
                            <option value="fan_remove">{{ __('Fan remove') }}</option>
                            <option value="fan_fitting">{{ __('Fan fitting') }}</option>
                            <option value="fan_remove_fitting">{{ __('Fan remove and fitting') }}</option>
                            <option value="geaser_remove">{{ __('Geaser remove') }}</option>
                        </select>
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
                            place="{{ __('Amount') }}" val="" extraclasses="mb-3" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                        <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                            place="{{ __('Quantity') }}" val="" extraclasses="mb-3" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                        <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                            place="{{ __('Note') }}" val="" extraclasses="mb-3" />
                    </div>
                    <div class="col-auto pt-5">
                        <button type="button" class="btn btn-success add-service-btn">+</button>
                    </div>
                </div>
            </div>

        </x-auth.card>

        {{-- ====================================== Tab 8 ================================= --}}
        <br>
        <x-auth.card card-header="Shifting Date">
            <x-auth.text-area name="note_for_customer" id="note_for_customer" required=""
                place="{{ __('Note for Customer') }}" val="" extraclasses="mb-3"
                label="{{ __('Note for Customer') }}" />


            <x-auth.text-area name="note_for_company" id="note_for_company" required=""
                place="{{ __('Note for Company') }}" val="" extraclasses="mb-3"
                label="{{ __('Note for Company') }}" />


        </x-auth.card>

        {{-- ====================================== Tab 9 ================================= --}}
        <br>
        <x-auth.card card-header="Shifting Date">

            <div id="additional-services-wrapper">

                <div class="row mb-3 additional-service">

                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
                            place="{{ __('Amount') }}" val="" extraclasses="mb-3" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('
                                            Premium') }}</label>
                        <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                            place="{{ __('Premium') }}" val="" extraclasses="mb-3" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                        <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                            place="{{ __('Type') }}" val="" extraclasses="mb-3" />
                    </div>

                </div>
            </div>
        </x-auth.card>

        {{-- ====================================== Tab 10 ================================= --}}
        <br>
        <x-auth.card card-header="Shifting Date">

            <div class="mb-3">
                <input type="radio" id="save_option" name="save_or_quote" value="save">
                <label for="save_option">{{ __('Save') }}</label>

                <input type="radio" id="quote_option" name="save_or_quote" value="quote" checked>
                <label for="quote_option">{{ __('Quote') }}</label>
            </div>

            <div id="quote_form" style="display: block;">
                <h4 style="color: red;">{{ __('Quote') }}</h4>
                <div class="row mb-3">
                    <div class="col">
                        <label>{{ __('SR#') }}</label>
                    </div>
                    <div class="col">
                        <label>{{ __('Particular') }}</label>
                    </div>
                    <div class="col">
                        <label>{{ __('Unit') }}</label>
                    </div>
                    <div class="col">
                        <label>{{ __('Amount') }}</label>
                    </div>
                </div>

                @for ($i = 1; $i <= 9; $i++)
                    <div class="row mb-3">
                        <div class="col">
                            <input type="text" class="form-control" value="{{ $i }}" readonly>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="particulars[]"
                                placeholder="Particular">
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="units[]" placeholder="Unit">
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="amounts[]" placeholder="Amount">
                        </div>
                    </div>
                @endfor
            </div>
        </x-auth.card>
<br>









        <x-auth.input-button btn-class="mb-3 btn-primary w-100" btn-type="submit"
            btn-value="{{ __('Submit') }}" />
    </x-auth.form>
</x-new-bookings>
