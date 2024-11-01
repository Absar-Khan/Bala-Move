<style>
    .btn {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>
@php
    use App\Constants\Constants;
@endphp
<x-new-bookings page-title="Preview" :company="$company">
    <x-auth.form form-action="{{ route('booking.success') }}" enctype="">

        <h3 style="color: red;" class="mb-4 text-center">{{ __('Kindly Review Your Booking Details') }}</h3>
        {{-- ====================================== Tab 1 ================================= --}}

        <x-auth.card card-header="Basic Details">
            <x-slot:header-custom>
                <a href="{{ route('bookings.edit', ['id' => $data->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                        class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="name" id="name" required
                        place="{{ __('Name') }}" val="{{ $data?->name }}" extraclasses="mb-3"
                        label="{{ __('Name') }}" extra_attributes="disabled=disabled" />
                </div>


                <div class="col-md-6">
                    <x-auth.input-field type="number" name="mobile_number" id="mobile_number" required
                        place="{{ __('Mobile Number') }}" val="{{ $data?->mobile_number }}" extraclasses="mb-3"
                        label="{{ __('Mobile Number') }}" extra_attributes="disabled=disabled" />


                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="mobile" id="mobile" required=""
                        place="{{ __('What’s App No') }}" val="{{ $data?->whatsaap }}" extraclasses="mb-3"
                        label="{{ __('What’s App No') }}" extra_attributes="disabled=disabled" />
                </div>
                <div class="col-md-6">
                    <x-auth.input-field type="email" name="shift_date" id="shift_date" required=""
                        place="{{ __('Email') }}" val="{{ $data?->email }}" extraclasses="mb-3"
                        label="{{ __('Email') }}" extra_attributes="disabled=disabled" />
                </div>



                <div class="row">
                    <div class="col-md-6">
                        <x-auth.input-field type="text" name="from" id="from" required=""
                            place="{{ __('From') }}" val="{{ $data?->from }}" extraclasses="mb-3"
                            label="{{ __('From') }}" extra_attributes="disabled=disabled" />
                    </div>
                    <div class="col-md-6">
                        <x-auth.input-field type="text" name="to" id="to" required=""
                            place="{{ __('To') }}" val="{{ $data?->to }}" extraclasses="mb-3"
                            label="{{ __('To') }}" extra_attributes="disabled=disabled" />
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="">Service Type</label><span class="text-danger">*</span>
                        <div id="service_type">
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <input type="checkbox" name="service_type[]" value="House" id="service_type_house"
                                        {{ (is_array(old('service_type')) && in_array('House', old('service_type'))) ||
                                        (isset($booking) && in_array('House', explode(',', $booking->service_type))) ||
                                        (isset($data) &&
                                            (is_array($data->service_type)
                                                ? in_array('House', $data->service_type)
                                                : in_array('House', explode(',', $data->service_type))))
                                            ? 'checked'
                                            : '' }}
                                        disabled>
                                    <label for="service_type_house">House</label>
                                </div>
                                <div class="col-md-3">
                                    <input type="checkbox" name="service_type[]" value="Office" id="service_type_office"
                                        {{ (is_array(old('service_type')) && in_array('Office', old('service_type'))) ||
                                        (isset($booking) && in_array('Office', explode(',', $booking->service_type))) ||
                                        (isset($data) &&
                                            (is_array($data->service_type)
                                                ? in_array('Office', $data->service_type)
                                                : in_array('Office', explode(',', $data->service_type))))
                                            ? 'checked'
                                            : '' }}
                                        disabled>
                                    <label for="service_type_office">Office</label>
                                </div>
                                <div class="col-md-2">
                                    <input type="checkbox" name="service_type[]" value="Car" id="service_type_car"
                                        {{ (is_array(old('service_type')) && in_array('Car', old('service_type'))) ||
                                        (isset($booking) && in_array('Car', explode(',', $booking->service_type))) ||
                                        (isset($data) &&
                                            (is_array($data->service_type)
                                                ? in_array('Car', $data->service_type)
                                                : in_array('Car', explode(',', $data->service_type))))
                                            ? 'checked'
                                            : '' }}
                                        disabled>
                                    <label for="service_type_car">Car</label>
                                </div>
                                <div class="col-md-2">
                                    <input type="checkbox" name="service_type[]" value="Bike" id="service_type_bike"
                                        {{ (is_array(old('service_type')) && in_array('Bike', old('service_type'))) ||
                                        (isset($booking) && in_array('Bike', explode(',', $booking->service_type))) ||
                                        (isset($data) &&
                                            (is_array($data->service_type)
                                                ? in_array('Bike', $data->service_type)
                                                : in_array('Bike', explode(',', $data->service_type))))
                                            ? 'checked'
                                            : '' }}
                                        disabled>
                                    <label for="service_type_bike">Bike</label>
                                </div>
                                <div class="col-md-2">
                                    <input type="checkbox" name="service_type[]" value="Storage"
                                        id="service_type_storage"
                                        {{ (is_array(old('service_type')) && in_array('Storage', old('service_type'))) ||
                                        (isset($booking) && in_array('Storage', explode(',', $booking->service_type))) ||
                                        (isset($data) &&
                                            (is_array($data->service_type)
                                                ? in_array('Storage', $data->service_type)
                                                : in_array('Storage', explode(',', $data->service_type))))
                                            ? 'checked'
                                            : '' }}
                                        disabled>
                                    <label for="service_type_storage">Storage</label>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>



        </x-auth.card>

        {{-- ====================================== Tab 2 ================================= --}}

        <br>
        <x-auth.card card-header="Shifting Date">

            <x-slot:header-custom>
                <a href="{{ route('tab2s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                        class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <div class="row custom-inline-form">

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="moving_date">{{ __('Moving Date') }}</label>
                        <input type="date" name="moving_date" id="moving_date" class="form-control"
                            value="{{ $data?->tab2?->moving_date }}" placeholder="{{ __('Moving Date') }}" disabled>
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="time">{{ __('Time') }}</label>
                        <select name="time" id="time" class="form-control" disabled>
                            <option value="" disabled {{ !$data?->tab2?->time ? 'selected' : '' }}>
                                {{ __('Select Time') }}</option>
                            <option value="Morning" {{ $data?->tab2?->time === 'Morning' ? 'selected' : '' }}>
                                {{ __('Morning') }}</option>
                            <option value="Afternoon" {{ $data?->tab2?->time === 'Afternoon' ? 'selected' : '' }}>
                                {{ __('Afternoon') }}</option>
                            <option value="Evening" {{ $data?->tab2?->time === 'Evening' ? 'selected' : '' }}>
                                {{ __('Evening') }}</option>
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
                                {{ (is_array(old('service_type')) && in_array('House', old('service_type'))) ||
                                (isset($booking) && in_array('House', explode(',', $booking->service_type))) ||
                                ($data->tab2->flexible_date ?? 0)
                                    ? 'checked'
                                    : '' }}
                                disabled>
                            <label for="service_type_house" class="ms-2">Selected date is flexible</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="Office" id="service_type_office"
                                {{ (is_array(old('service_type')) && in_array('Office', old('service_type'))) ||
                                (isset($booking) && in_array('Office', explode(',', $booking->service_type))) ||
                                ($data->tab2->one_day_advance ?? 0)
                                    ? 'checked'
                                    : '' }}
                                disabled>
                            <label for="service_type_office" class="ms-2">One day advance packing</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="Car" id="service_type_car"
                                {{ (is_array(old('service_type')) && in_array('Car', old('service_type'))) ||
                                (isset($booking) && in_array('Car', explode(',', $booking->service_type))) ||
                                ($data->tab2->shift_in_2_days ?? 0)
                                    ? 'checked'
                                    : '' }}
                                disabled>
                            <label for="service_type_car" class="ms-2">Shifting in 2 days</label>
                        </div>

                    </div>
                </div>
            </div>
        </x-auth.card>

        {{-- ====================================== Tab 3 ================================= --}}
        {{-- ====================================== Tab 3 ================================= --}}

        <br>
        <x-auth.card card-header="Inventory">
            {{-- <x-slot:header-custom>
                <a href="{{ route('tab3s.edit', ['id' => $data->id , 'company_id' => request()->company_id]) }}" class="btn btn-white m-2 text-black"
                    rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot> --}}
            <div class="text-center py-5">
                <h4 class="text-muted">{{ __('Coming Soon') }}</h4>
                <p class="text-muted">{{ __('This feature will be available shortly. Please check back later.') }}</p>
            </div>
        </x-auth.card>


        {{-- ====================================== Tab 4 ================================= --}}

        <br>

        <x-auth.card card-header="From">
            <x-slot:header-custom>
                <a href="{{ route('tab4s.edit', ['id' => $data->tab4->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer">
                    <i class="align-middle me-1 fas fa-plus"></i> Edit
                </a>
            </x-slot>

            <div id="stops-wrapper">
                @foreach (json_decode($data->tab4->full_address_from) as $index => $fullAddress)
                    <div class="stop-section">
                        <div class="row custom-inline-form">


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="moving_date">{{ __('Full Address') }}</label>
                                    <input type="text" name="moving_date[]" id="moving_date_{{ $index }}"
                                        class="form-control" value="{{ $fullAddress }}"
                                        placeholder="{{ __('Full Address') }}" disabled>
                                </div>
                            </div>

                            <!-- Size Dropdown -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="size">{{ __('Size') }}</label>
                                    <select name="size[]" id="size_{{ $index }}" class="form-control"
                                        disabled>
                                        <option value="" disabled
                                            {{ !json_decode($data->tab4->size)[$index] ? 'selected' : '' }}>
                                            {{ __('Select Size') }}
                                        </option>
                                        @foreach (['1BHK', '2BHK', '3BHK', '4BHK', '4BHK+'] as $size)
                                            <option value="{{ $size }}"
                                                {{ json_decode($data->tab4->size)[$index] == $size ? 'selected' : '' }}>
                                                {{ $size }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Floor Dropdown -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="floor">{{ __('Floor') }}</label>
                                    <select name="floor[]" id="floor_{{ $index }}" class="form-control"
                                        disabled>
                                        <option value="" disabled
                                            {{ is_null(json_decode($data->tab4->floor_from)[$index]) ? 'selected' : '' }}>
                                            Floor</option>
                                        @foreach (range(1, 50) as $floor)
                                            <option value="{{ $floor }}"
                                                {{ $floor == json_decode($data->tab4->floor_from)[$index] ? 'selected' : '' }}>
                                                {{ $floor }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Lift Available Dropdown -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lift">{{ __('Lift Available') }}</label>
                                    <select name="lift[]" id="lift_{{ $index }}" class="form-control"
                                        disabled>
                                        <option value="" disabled
                                            {{ is_null(json_decode($data->tab4->lift_from)[$index]) ? 'selected' : '' }}>
                                            No Lift</option>
                                        @foreach (['All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
                                            <option value="{{ $liftOption }}"
                                                {{ json_decode($data->tab4->lift_from)[$index] === $liftOption ? 'selected' : '' }}>
                                                {{ $liftOption }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Distance from Vehicle to Stairs Dropdown -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                    <select name="distance[]" id="distance_{{ $index }}" class="form-control"
                                        disabled>
                                        <option value="" disabled
                                            {{ is_null(json_decode($data->tab4->distance_from)[$index]) ? 'selected' : '' }}>
                                            Very Close</option>
                                        @foreach (['50MT', '100MT', '100MT+'] as $distanceOption)
                                            <option value="{{ $distanceOption }}"
                                                {{ json_decode($data->tab4->distance_from)[$index] === $distanceOption ? 'selected' : '' }}>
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

            </div>
        </x-auth.card>




        {{-- ====================================== Tab 5 ================================= --}}
        <br>

        <x-auth.card card-header="To">
            <x-slot:header-custom>
                <a href="{{ route('tab5s.edit', ['id' => $data->tab5->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer">
                    <i class="align-middle me-1 fas fa-plus"></i> Edit
                </a>
            </x-slot>

            <div id="stops-wrapper">
                @foreach (json_decode($data->tab5->full_address_to) as $index => $fullAddress)
                    <div class="stop-section">
                        <div class="row custom-inline-form">


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="moving_date">{{ __('Full Address') }}</label>
                                    <input type="text" name="moving_date[]" id="moving_date_{{ $index }}"
                                        class="form-control" value="{{ $fullAddress }}"
                                        placeholder="{{ __('Full Address') }}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="size">{{ __('Size') }}</label>

                                    <select name="size[]" id="size" class="form-control" disabled>
                                        <option value="" {{ !$size ? 'selected' : '' }}>
                                            {{ __('Select Size') }}
                                        </option>
                                        <option value="1BHK" {{ $size == '1BHK' ? 'selected' : '' }}>1BHK</option>
                                        <option value="2BHK" {{ $size == '2BHK' ? 'selected' : '' }}>2BHK</option>
                                        <option value="3BHK" {{ $size == '3BHK' ? 'selected' : '' }}>3BHK</option>
                                        <option value="4BHK" {{ $size == '4BHK' ? 'selected' : '' }}>4BHK</option>
                                        <option value="4BHK+" {{ $size == '4BHK+' ? 'selected' : '' }}>4BHK+</option>
                                    </select>
                                </div>
                            </div>


                            <!-- Floor Dropdown -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="floor">{{ __('Floor') }}</label>
                                    <select name="floor[]" id="floor_{{ $index }}" class="form-control"
                                        disabled>
                                        <option value="" disabled
                                            {{ is_null(json_decode($data->tab5->floor_to)[$index]) ? 'selected' : '' }}>
                                            Floor</option>
                                        @foreach (range(1, 50) as $floor)
                                            <option value="{{ $floor }}"
                                                {{ $floor == json_decode($data->tab5->floor_to)[$index] ? 'selected' : '' }}>
                                                {{ $floor }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Lift Available Dropdown -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lift">{{ __('Lift Available') }}</label>
                                    <select name="lift[]" id="lift_{{ $index }}" class="form-control"
                                        disabled>
                                        <option value="" disabled
                                            {{ is_null(json_decode($data->tab5->lift_to)[$index]) ? 'selected' : '' }}>
                                            No Lift</option>
                                        @foreach (['All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
                                            <option value="{{ $liftOption }}"
                                                {{ json_decode($data->tab5->lift_to)[$index] === $liftOption ? 'selected' : '' }}>
                                                {{ $liftOption }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Distance from Vehicle to Stairs Dropdown -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                    <select name="distance[]" id="distance_{{ $index }}"
                                        class="form-control" disabled>
                                        <option value="" disabled
                                            {{ is_null(json_decode($data->tab5->distance_to)[$index]) ? 'selected' : '' }}>
                                            Very Close</option>
                                        @foreach (['50MT', '100MT', '100MT+'] as $distanceOption)
                                            <option value="{{ $distanceOption }}"
                                                {{ json_decode($data->tab5->distance_to)[$index] === $distanceOption ? 'selected' : '' }}>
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
            </div>
        </x-auth.card>




        {{-- ====================================== Tab 6 ================================= --}}
        <br>
        <x-auth.card card-header="Additional Details">
            <x-slot:header-custom>
                <a href="{{ route('tab6s.edit', ['id' => $data?->tab6?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                        class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <div class="mb-3">
                <label>{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>

                <div class="form-check">
                    <input type="radio" name="special_items" id="special_items_yes" class="form-check-input"
                        value="yes" onclick="toggleDetails(true)"
                        {{ $data->tab6->special_items === 'yes' ? 'checked' : '' }} disabled>
                    <label for="special_items_yes" class="form-check-label">{{ __('Yes') }}</label>
                </div>
                <div class="form-check">
                    <input type="radio" name="special_items" id="special_items_no" class="form-check-input"
                        value="no" onclick="toggleDetails(false)"
                        {{ $data->tab6->special_items === 'no' ? 'checked' : '' }} disabled>
                    <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
                </div>
            </div>

            <div id="additional-details" class="mb-3"
                style="{{ $data->tab6->special_items === 'yes' ? 'display: block;' : 'display: none;' }}">
                <label for="special_item_details">{{ __('If Yes, please specify here') }}</label>
                <textarea name="special_item_details" id="special_item_details" class="form-control"
                    placeholder="{{ __('Specify special items here') }}" rows="4" disabled>{{ $data->tab6->special_item_details ?? '' }}</textarea>
            </div>

        </x-auth.card>
        <br>
        @if (auth()->check() &&
                auth()->user()->hasRole(Constants::COMPANY))
            {{-- ====================================== Tab 7 ================================= --}}
            <br>
            <x-auth.card card-header="Additional Services">
                <x-slot:header-custom>
                    <a href="{{ route('bookings.edit', ['id' => $data->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                            class="align-middle me-1 fas fa-plus"></i> Edit</a>
                </x-slot>
                <div id="additional-services-wrapper">

                    <div class="row mb-3 additional-service">
                        <div class="col" style="padding-top: 14px">
                            <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>

                            <select name="services[]" class="form-control" disabled>
                                <option value="">{{ __('Select Service') }}</option>
                                <option value="furniture_removal_fitting"
                                    {{ in_array('furniture_removal_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('Remove and fitting of basic furniture') }}
                                </option>
                                <option value="ac_remove_only"
                                    {{ in_array('ac_remove_only', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('AC remove only') }}
                                </option>
                                <option value="ac_fitting_only"
                                    {{ in_array('ac_fitting_only', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('AC fitting only') }}
                                </option>
                                <option value="ac_remove_fitting"
                                    {{ in_array('ac_remove_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('AC remove and fitting') }}
                                </option>
                                <option value="tv_remove"
                                    {{ in_array('tv_remove', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('TV remove') }}
                                </option>
                                <option value="tv_fitting"
                                    {{ in_array('tv_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('TV fitting') }}
                                </option>
                                <option value="tv_remove_fitting"
                                    {{ in_array('tv_remove_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('TV remove and fitting') }}
                                </option>
                                <option value="fan_remove"
                                    {{ in_array('fan_remove', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('Fan remove') }}
                                </option>
                                <option value="fan_fitting"
                                    {{ in_array('fan_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('Fan fitting') }}
                                </option>
                                <option value="fan_remove_fitting"
                                    {{ in_array('fan_remove_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('Fan remove and fitting') }}
                                </option>
                                <option value="geaser_remove"
                                    {{ in_array('geaser_remove', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                    {{ __('Geaser remove') }}
                                </option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                            <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
                                place="{{ __('Amount') }}" val="{{ implode(', ', $data->tab7->amounts ?? []) }}"
                                extraclasses="mb-3" extra_attributes="disabled=disabled" />
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                            <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                                place="{{ __('Quantity') }}"
                                val="{{ implode(', ', $data->tab7->quantities ?? []) }}" extraclasses="mb-3"
                                extra_attributes="disabled=disabled" />
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                            <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                                place="{{ __('Note') }}" val="{{ implode(', ', $data->tab7->notes ?? []) }}"
                                extraclasses="mb-3" extra_attributes="disabled=disabled" />
                        </div>
                        <div class="col-auto pt-5">
                            <button type="button" class="btn btn-success add-service-btn">+</button>
                        </div>
                    </div>
                </div>


        {{-- ====================================== Tab 7 ================================= --}}
        <br>
        <x-auth.card card-header="Additional Services">
            <x-slot:header-custom>
                <a href="{{ route('tab7s.edit', ['id' => $data?->tab6?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                        class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <div id="additional-services-wrapper">

                <div class="row mb-3 additional-service">
                    <div class="col" style="padding-top: 14px">
                        <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>

                        <select name="services[]" class="form-control" disabled>
                            <option value="">{{ __('Select Service') }}</option>
                            <option value="furniture_removal_fitting"
                                {{ in_array('furniture_removal_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Remove and fitting of basic furniture') }}
                            </option>
                            <option value="ac_remove_only"
                                {{ in_array('ac_remove_only', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('AC remove only') }}
                            </option>
                            <option value="ac_fitting_only"
                                {{ in_array('ac_fitting_only', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('AC fitting only') }}
                            </option>
                            <option value="ac_remove_fitting"
                                {{ in_array('ac_remove_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('AC remove and fitting') }}
                            </option>
                            <option value="tv_remove"
                                {{ in_array('tv_remove', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('TV remove') }}
                            </option>
                            <option value="tv_fitting"
                                {{ in_array('tv_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('TV fitting') }}
                            </option>
                            <option value="tv_remove_fitting"
                                {{ in_array('tv_remove_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('TV remove and fitting') }}
                            </option>
                            <option value="fan_remove"
                                {{ in_array('fan_remove', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Fan remove') }}
                            </option>
                            <option value="fan_fitting"
                                {{ in_array('fan_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Fan fitting') }}
                            </option>
                            <option value="fan_remove_fitting"
                                {{ in_array('fan_remove_fitting', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Fan remove and fitting') }}
                            </option>
                            <option value="geaser_remove"
                                {{ in_array('geaser_remove', $data->tab7['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Geaser remove') }}
                            </option>
                        </select>
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
                            place="{{ __('Amount') }}" val="{{ implode(', ', $data->tab7->amounts ?? []) }}"
                            extraclasses="mb-3" extra_attributes="disabled=disabled" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                        <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                            place="{{ __('Quantity') }}" val="{{ implode(', ', $data->tab7->quantities ?? []) }}"
                            extraclasses="mb-3" extra_attributes="disabled=disabled" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                        <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                            place="{{ __('Note') }}" val="{{ implode(', ', $data->tab7->notes ?? []) }}"
                            extraclasses="mb-3" extra_attributes="disabled=disabled" />
                    </div>
                    <div class="col-auto pt-5">
                        <button type="button" class="btn btn-success add-service-btn">+</button>
                    </div>
                </div>
            </div>

        </x-auth.card>

        {{-- ====================================== Tab 8 ================================= --}}
        <br>

        <x-auth.card card-header="Note">
            <x-slot:header-custom>
                <a href="{{ route('bookings.edit', ['id' => $data->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                        class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <x-auth.text-area name="note_for_customer" id="note_for_customer" required=""
                place="{{ __('Note for Customer') }}" val="{{ $data->tab8->note_for_customer }}"
                extraclasses="mb-3" label="{{ __('Note for Customer') }}" extra_attributes="disabled=disabled" />


            <x-auth.card card-header="Note">
                <x-slot:header-custom>
                    <a href="{{ route('bookings.edit', ['id' => $data->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                            class="align-middle me-1 fas fa-plus"></i> Edit</a>
                </x-slot>
                <x-auth.text-area name="note_for_customer" id="note_for_customer" required=""
                    place="{{ __('Note for Customer') }}" val="{{ $data?->tab8?->note_for_customer }}"
                    extraclasses="mb-3" label="{{ __('Note for Customer') }}"
                    extra_attributes="disabled=disabled" />


            <x-auth.text-area name="note_for_company" id="note_for_company" required=""
                place="{{ __('Note for Company') }}" val="{{ $data->tab8->note_for_company }}"
                extraclasses="mb-3" label="{{ __('Note for Company') }}" extra_attributes="disabled=disabled" />


                <x-auth.text-area name="note_for_company" id="note_for_company" required=""
                    place="{{ __('Note for Company') }}" val="{{ $data?->tab8?->note_for_company }}"
                    extraclasses="mb-3" label="{{ __('Note for Company') }}"
                    extra_attributes="disabled=disabled" />


            </x-auth.card>


            {{-- ====================================== Tab 9 ================================= --}}
            <br>

            <x-auth.card card-header="Insurance Details">
                <x-slot:header-custom>
                    <a href="{{ route('bookings.edit', ['id' => $data->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                            class="align-middle me-1 fas fa-plus"></i> Edit</a>
                </x-slot>


                <div id="additional-services-wrapper">

                    <div class="row mb-3 additional-service">

                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                            <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
                                place="{{ __('Amount') }}" val="{{ $data?->tab9?->amount }}" extraclasses="mb-3"
                                extra_attributes="disabled=disabled" />
                        </div>
                        <div class="col">
                            <label class="fw-bold"
                                style="color: red;">{{ __('
                                                                                                                                                                                                            Premium') }}</label>
                            <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                                place="{{ __('Premium') }}" val="{{ $data?->tab9?->premium }}"
                                extraclasses="mb-3" extra_attributes="disabled=disabled" />
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                            <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                                place="{{ __('Type') }}" val="{{ $data?->tab9?->type }}" extraclasses="mb-3"
                                extra_attributes="disabled=disabled" />
                        </div>

                    </div>
                </div>
            </x-auth.card>

            {{-- ====================================== Tab 10 ================================= --}}
            <br>

            <x-auth.card card-header="Shifting Date">
                <x-slot:header-custom>
                    <a href="{{ route('bookings.edit', ['id' => $data->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                            class="align-middle me-1 fas fa-plus"></i> Edit</a>
                </x-slot>
                <div class="mb-3">
                    <input type="radio" id="save_option" name="save_or_quote" value="save"
                        {{ $data?->tab10?->save_or_quote === 'save' ? 'checked' : '' }}>
                    <label for="save_option">{{ __('Save') }}</label>

                    <input type="radio" id="quote_option" name="save_or_quote" value="quote"
                        {{ $data?->tab10?->save_or_quote === 'quote' ? 'checked' : '' }}>
                    <label for="quote_option">{{ __('Quote') }}</label>
                </div>

                <div id="quote_form" style="display: {{ $data->save_or_quote === 'quote' ? 'block' : 'none' }};">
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

                    {{-- @foreach ($data?->tab10?->particulars as $index => $particular)
                <div class="row mb-3">
                    <div class="col">

                        <input type="text" class="form-control" value="{{ $index + 1 }}" readonly>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="particulars[]" placeholder="Particular" value="{{ $particular }}" disabled>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="units[]" placeholder="Unit" value="{{ $data->tab10->units[$index] ?? '' }}" disabled>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="amounts[]" placeholder="Amount" value="{{ $data->tab10->amounts[$index] ?? '' }}" disabled>

                    </div>
                </div>

            @endforeach --}}

                </div>
            </x-auth.card>
        @endif


        <x-auth.input-button btn-class="mb-3 mt-2 btn-primary w-100" btn-type="submit"
            btn-value="{{ __('Submit') }}" />
    </x-auth.form>
</x-new-bookings>
