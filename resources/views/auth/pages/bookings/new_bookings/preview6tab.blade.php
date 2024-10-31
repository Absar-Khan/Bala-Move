<style>
    .btn {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>
<x-new-bookings page-title="Preview" :company="$company">
    <x-auth.form form-action="{{ route('booking.success') }}" enctype="">

        <h3 style="color: red;" class="mb-4 text-center">{{ __('Kindly Review Your Booking Details') }}</h3>
                {{-- ====================================== Tab 1 ================================= --}}

            <x-auth.card card-header="Basic Details">
               <x-slot:header-custom>
                    <a href="{{ route('bookings.edit', ['id' => $data->id,'company_id' => request()->company_id, 'booking_id' => request()->booking_id ]) }}" class="btn btn-white m-2 text-black"
                        rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
                </x-slot>
                {{-- @dd(request()->company_id) --}}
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
   {{-- @dump(request()->company_id) --}}
            <x-slot:header-custom>
                <a href="{{ route('tab2s.edit', ['id' => $data?->tab2?->id ,'company_id' => request()->company_id , 'booking_id' => request()->booking_id]) }}" class="btn btn-white m-2 text-black"
                    rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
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
        {{-- @dd($data->tab4) --}}
        <br>

        <x-auth.card card-header="From">
            <x-slot:header-custom>
                <a href="{{ route('tab4s.edit',['id' => $data?->tab4?->id, 'company_id' => request()->company_id ,'booking_id'=> request()->booking_id]) }}" class="btn btn-white m-2 text-black"
                    rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>

            <div id="stops-wrapper">
                <!-- Initial set of inputs for the form -->
                <div class="stop-section">
                    <div class="row custom-inline-form">
                        <!-- Full Address Input -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="moving_date">{{ __('Full Address') }}</label>
                                <input type="text" name="moving_date[]" id="moving_date" class="form-control"
                                    value="{{ $data?->tab4?->full_address_from }}"
                                    placeholder="{{ __('Full Address') }}" disabled>
                            </div>
                        </div>

                        <!-- Size Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size">{{ __('Size') }}</label>
                                <select name="size[]" id="size" class="form-control" disabled>
                                    <option value="" disabled {{ !$data?->tab4?->size ? 'selected' : '' }}>
                                        {{ __('Select Size') }}</option>
                                    <option value="1BHK" {{ $data?->tab4?->size == '1BHK' ? 'selected' : '' }}>
                                        {{ __('1BHK') }}</option>
                                    <option value="2BHK" {{ $data?->tab4?->size == '2BHK' ? 'selected' : '' }}>
                                        {{ __('2BHK') }}</option>
                                    <option value="3BHK" {{ $data?->tab4?->size == '3BHK' ? 'selected' : '' }}>
                                        {{ __('3BHK') }}</option>
                                    <option value="4BHK" {{ $data?->tab4?->size == '4BHK' ? 'selected' : '' }}>
                                        {{ __('4BHK') }}</option>
                                    <option value="4BHK+" {{ $data?->tab4?->size == '4BHK+' ? 'selected' : '' }}>
                                        {{ __('4BHK+') }}</option>
                                </select>
                            </div>
                        </div>


                        <div class="row custom-inline-form">
                            <!-- Floor Dropdown with 1-50 Loop -->

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="floor">{{ __('Floor') }}</label>
                                    <select name="floor[]" id="floor" class="form-control" disabled>
                                        <option value="" disabled
                                            {{ is_null($data?->tab4?->floor_from) ? 'selected' : '' }}>
                                            {{ __('Floor') }}</option>
                                        @foreach (range(1, 50) as $floor)
                                            <option value="{{ $floor }}"
                                                {{ $floor == $data?->tab4?->floor_from ? 'selected' : '' }}>
                                                {{ $floor }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>


                        <!-- Lift Available Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lift">{{ __('Lift Available') }}</label>
                                <select name="lift[]" id="lift" class="form-control" disabled>
                                    <option value="" disabled
                                        {{ is_null($data?->tab4?->lift_from) ? 'selected' : '' }}>{{ __('No Lift') }}
                                    </option>
                                    <option value="All Items"
                                        {{ $data?->tab4?->lift_from === 'All Items' ? 'selected' : '' }}>
                                        {{ __('All Items') }}</option>
                                    <option value="Only Small Items"
                                        {{ $data?->tab4?->lift_from === 'Only Small Items' ? 'selected' : '' }}>
                                        {{ __('Only Small Items') }}</option>
                                    <option value="All item except all furniture"
                                        {{ $data?->tab4?->lift_from === 'All item except all furniture' ? 'selected' : '' }}>
                                        {{ __('All item except all furniture') }}</option>
                                    <option value="All item except 1 to 5 items"
                                        {{ $data?->tab4?->lift_from === 'All item except 1 to 5 items' ? 'selected' : '' }}>
                                        {{ __('All item except 1 to 5 items') }}</option>
                                    <option value="All item except 5 to 10 items"
                                        {{ $data?->tab4?->lift_from === 'All item except 5 to 10 items' ? 'selected' : '' }}>
                                        {{ __('All item except 5 to 10 items') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row custom-inline-form">
                        <!-- Distance from Vehicle to Stairs -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="mb-3">
                                    <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                    <select name="distance[]" id="distance" class="form-control" disabled>
                                        <option value="" disabled
                                            {{ is_null($data?->tab4?->distance_from) ? 'selected' : '' }}>
                                            {{ __('Very Close') }}</option>
                                        <option value="50MT"
                                            {{ $data?->tab4?->distance_from === '50MT' ? 'selected' : '' }}>
                                            {{ __('50MT') }}</option>
                                        <option value="100MT"
                                            {{ $data?->tab4?->distance_from === '100MT' ? 'selected' : '' }}>
                                            {{ __('100MT') }}</option>
                                        <option value="100MT+"
                                            {{ $data?->tab4?->distance_from === '100MT+' ? 'selected' : '' }}>
                                            {{ __('100MT+') }}</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </x-auth.card> --}}
        <x-auth.card card-header="From">
            <div id="stops-wrapper">
                <!-- Initial set of inputs for the form -->
                <div class="stop-section">
                    <div class="row custom-inline-form">
                        <!-- Full Address Input -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="moving_date">{{ __('Full Address') }}</label>\
                                <input type="text" name="moving_date[]" id="moving_date" class="form-control"
                                    value="{{ json_decode($data?->tab4?->full_address_from)[0] }}"
                                    placeholder="{{ __('Full Address') }}" disabled>
                            </div>
                        </div>

                        {{ isset(json_decode($data?->tab4?->full_address_from)[1]) ? json_decode($data?->tab4?->full_address_from)[1] : '' }}

                        <!-- Size Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size">{{ __('Size') }}</label>
                                <select name="size[]" id="size" class="form-control" disabled>
                                    <option value="" disabled {{ !$data?->tab4?->size ? 'selected' : '' }}>
                                        {{ __('Select Size') }}</option>
                                    @if (is_array($data?->tab4?->size))
                                        <!-- Check if size is an array -->
                                        @foreach ($data->tab4->size as $size)
                                            <!-- Iterate only if it's an array -->
                                            <option value="{{ $size }}"
                                                {{ $size == $data?->tab4?->size ? 'selected' : '' }}>
                                                {{ $size }}</option>
                                        @endforeach
                                    @else
                                        <option value="{{ $data->tab4?->size }}" selected>
                                            {{ $data->tab4?->size }} <!-- Handle the case when it's a single value -->
                                        </option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="row custom-inline-form">
                            <!-- Floor Dropdown with 1-50 Loop -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="floor">{{ __('Floor') }}</label>
                                    <select name="floor[]" id="floor" class="form-control" disabled>
                                        <option value="" disabled
                                            {{ is_null($data?->tab4?->floor_from) ? 'selected' : '' }}>
                                            {{ __('Floor') }}</option>
                                        @if (is_array($data?->tab4?->floor_from))
                                            <!-- Check if floor_from is an array -->
                                            @foreach ($data->tab4->floor_from as $floor)
                                                <!-- Iterate only if it's an array -->
                                                <option value="{{ $floor }}"
                                                    {{ $floor == $data?->tab4?->floor_from ? 'selected' : '' }}>
                                                    {{ $floor }}</option>
                                            @endforeach
                                        @else
                                            <option value="{{ $data?->tab4?->floor_from }}" selected>
                                                {{ $data?->tab4?->floor_from }} <!-- Handle single floor value -->
                                            </option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Lift Available Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lift">{{ __('Lift Available') }}</label>
                                <select name="lift[]" id="lift" class="form-control" disabled>
                                    <option value="" disabled
                                        {{ is_null($data?->tab4?->lift_from) ? 'selected' : '' }}>
                                        {{ __('No Lift') }}</option>
                                    @if (is_array($data?->tab4?->lift_from))
                                        <!-- Check if lift_from is an array -->
                                        @foreach ($data->tab4->lift_from as $lift)
                                            <!-- Iterate only if it's an array -->
                                            <option value="{{ $lift }}"
                                                {{ $lift == $data?->tab4?->lift_from ? 'selected' : '' }}>
                                                {{ $lift }}</option>
                                        @endforeach
                                    @else
                                        <option value="{{ $data?->tab4?->lift_from }}" selected>
                                            {{ $data?->tab4?->lift_from }} <!-- Handle single lift value -->
                                        </option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row custom-inline-form">
                        <!-- Distance from Vehicle to Stairs -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance[]" id="distance" class="form-control" disabled>
                                    <option value="" disabled
                                        {{ is_null($data?->tab4?->distance_from) ? 'selected' : '' }}>
                                        {{ __('Very Close') }}</option>
                                    @if (is_array($data?->tab4?->distance_from))
                                        <!-- Check if distance_from is an array -->
                                        @foreach ($data->tab4->distance_from as $distance)
                                            <!-- Iterate only if it's an array -->
                                            <option value="{{ $distance }}"
                                                {{ $distance == $data?->tab4?->distance_from ? 'selected' : '' }}>
                                                {{ $distance }}</option>
                                        @endforeach
                                    @else
                                        <option value="{{ $data?->tab4?->distance_from }}" selected>
                                            {{ $data?->tab4?->distance_from }} <!-- Handle single distance value -->
                                        </option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </x-auth.card>


        {{-- ====================================== Tab 5 ================================= --}}



        <br>
        <x-auth.card card-header="To">
            <x-slot:header-custom>
                <a href="{{ route('tab5s.edit', ['id' => $data?->tab5?->id ,'company_id' => request()->company_id ,'booking_id' => request()->booking_id])  }}" class="btn btn-white m-2 text-black"
                    rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <div id="stops-wrapper">
                <div class="stop-section">
                    <div class="row custom-inline-form">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="moving_date">{{ __('Full Address') }}</label>
                                <input type="text" name="moving_date[]" id="moving_date" class="form-control"
                                    value="{{ $data?->tab5?->full_address_to }}"
                                    placeholder="{{ __('Full Address') }}" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size">{{ __('Size') }}</label>
                                <select name="size[]" id="size" class="form-control" disabled>
                                    <option value="" disabled {{ !$data?->tab4?->size ? 'selected' : '' }}>
                                        {{ __('Select Size') }}</option>
                                    <option value="1BHK" {{ $data?->tab4?->size === '1BHK' ? 'selected' : '' }}>
                                        {{ __('1BHK') }}</option>
                                    <option value="2BHK" {{ $data?->tab4?->size === '2BHK' ? 'selected' : '' }}>
                                        {{ __('2BHK') }}</option>
                                    <option value="3BHK" {{ $data?->tab4?->size === '3BHK' ? 'selected' : '' }}>
                                        {{ __('3BHK') }}</option>
                                    <option value="4BHK" {{ $data?->tab4?->size === '4BHK' ? 'selected' : '' }}>
                                        {{ __('4BHK') }}</option>
                                    <option value="4BHK+" {{ $data?->tab4?->size === '4BHK+' ? 'selected' : '' }}>
                                        {{ __('4BHK+') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row custom-inline-form">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="floor">{{ __('Floor') }}</label>
                                <select name="floor[]" id="floor" class="form-control" disabled>
                                    <option value="" disabled
                                        {{ is_null($data?->tab5?->floor_to) ? 'selected' : '' }}>{{ __('Floor') }}
                                    </option>
                                    @foreach (range(1, 50) as $floor)
                                        <option value="{{ $floor }}"
                                            {{ $floor == $data?->tab5?->floor_to ? 'selected' : '' }}>
                                            {{ $floor }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lift">{{ __('Lift Available') }}</label>
                                <select name="lift[]" id="lift" class="form-control" disabled>
                                    <option value="" disabled
                                        {{ is_null($data?->tab5?->lift_to) ? 'selected' : '' }}>{{ __('No Lift') }}
                                    </option>
                                    <option value="All Items"
                                        {{ $data?->tab5?->lift_to === 'All Items' ? 'selected' : '' }}>
                                        {{ __('All Items') }}</option>
                                    <option value="Only Small Items"
                                        {{ $data?->tab5?->lift_to === 'Only Small Items' ? 'selected' : '' }}>
                                        {{ __('Only Small Items') }}</option>
                                    <option value="All item except all furniture"
                                        {{ $data?->tab5?->lift_to === 'All item except all furniture' ? 'selected' : '' }}>
                                        {{ __('All item except all furniture') }}</option>
                                    <option value="All item except 1 to 5 items"
                                        {{ $data?->tab5?->lift_to === 'All item except 1 to 5 items' ? 'selected' : '' }}>
                                        {{ __('All item except 1 to 5 items') }}</option>
                                    <option value="All item except 5 to 10 items"
                                        {{ $data?->tab5?->lift_to === 'All item except 5 to 10 items' ? 'selected' : '' }}>
                                        {{ __('All item except 5 to 10 items') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row custom-inline-form">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance[]" id="distance" class="form-control" disabled>
                                    <option value="" disabled
                                        {{ is_null($data?->tab5?->distance_to) ? 'selected' : '' }}>
                                        {{ __('Very Close') }}</option>
                                    <option value="50MT"
                                        {{ $data?->tab5?->distance_to === '50MT' ? 'selected' : '' }}>
                                        {{ __('50MT') }}</option>
                                    <option value="100MT"
                                        {{ $data?->tab5?->distance_to === '100MT' ? 'selected' : '' }}>
                                        {{ __('100MT') }}</option>
                                    <option value="100MT+"
                                        {{ $data?->tab5?->distance_to === '100MT+' ? 'selected' : '' }}>
                                        {{ __('100MT+') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </x-auth.card>


        {{-- ====================================== Tab 6 ================================= --}}
        <br>
        <x-auth.card card-header="Additional Details">
            <x-slot:header-custom>
                <a href="{{ route('tab6s.edit', ['id' => $data?->tab6?->id ,'company_id' => request()->company_id ,'booking_id'=> request()->booking_id])  }}" class="btn btn-white m-2 text-black"
                    rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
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
        <x-auth.input-button btn-class="mb-3 btn-primary w-100" btn-type="submit"
            btn-value="{{ __('Submit') }}" />
    </x-auth.form>
</x-new-bookings>
