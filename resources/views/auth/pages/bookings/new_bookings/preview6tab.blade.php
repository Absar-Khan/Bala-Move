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
                                        (isset($booking) && in_array('House', explode(',', $data->service_type))) ||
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
                                        (isset($booking) && in_array('Office', explode(',', $data->service_type))) ||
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
                                        (isset($booking) && in_array('Car', explode(',', $data->service_type))) ||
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
                                        (isset($booking) && in_array('Bike', explode(',', $data->service_type))) ||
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
                                        (isset($booking) && in_array('Storage', explode(',', $data->service_type))) ||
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
                                (isset($booking) && in_array('House', explode(',', $data->service_type))) ||
                                ($data->tab2->flexible_date ?? 0)
                                    ? 'checked'
                                    : '' }}
                                disabled>
                            <label for="service_type_house" class="ms-2">Selected date is flexible</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="Office" id="service_type_office"
                                {{ (is_array(old('service_type')) && in_array('Office', old('service_type'))) ||
                                (isset($booking) && in_array('Office', explode(',', $data->service_type))) ||
                                ($data->tab2->one_day_advance ?? 0)
                                    ? 'checked'
                                    : '' }}
                                disabled>
                            <label for="service_type_office" class="ms-2">One day advance packing</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="Car" id="service_type_car"
                                {{ (is_array(old('service_type')) && in_array('Car', old('service_type'))) ||
                                (isset($booking) && in_array('Car', explode(',', $data->service_type))) ||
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
        <br>


  <x-auth.card card-header="Inventory">

    <x-slot:header-custom>
        <a href="{{ route('tab3s.edit', [


    'sofa_id' => $data->sofa->id ?? null,
    'bed_id' => $data->bed->id ?? null,
    'materess_id' => $data->materess->id ?? null,
    'almirah_id' => $data->almirah->id ?? null,
    'chair_id' => $data->chair->id ?? null,
    'table_id' => $data->table->id ?? null,
    'others_id' => $data->others->id ?? null,
    'tv_id' => $data->tv->id ?? null,
    'fridge_id' => $data->fridge->id ?? null,
    'ac_id' => $data->ac->id ?? null,
    'computer_id' => $data->computer->id ?? null,
    'homeutility_id' => $data->homeutility->id ?? null,
    'bathroomutility_id' => $data->bathroomutility->id ?? null,
    'kitchenutility_id' => $data->kithchenutility->id ?? null,
    'cartoon_id' => $data->cartoon->id ?? null,
    'gunnybag_id' => $data->gunnybag->id ?? null,
    'suitcase_id' => $data->suitcase->id ?? null,
    'trunk_id' => $data->trunk->id ?? null,
    'vehicle_id' => $data->vehicle->id ?? null,
    'gym_equipment_id' => $data->gym_equipment->id ?? null,
    'musical_instrument_id' => $data->musical_instrument->id ?? null,
    'plant_id' => $data->plant->id ?? null,
    'invertor_id' => $data->invertor->id ?? null,
     'company_id' => request()->company_id,
     'booking_id' => request()->booking_id]) }}"
            class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                class="align-middle me-1 fas fa-plus"></i> Edit</a>
    </x-slot>
            <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
            <input type="hidden" name="company_id" value="{{ request()->company_id }}">

        <x-auth.card card-header="From">
            <x-slot:header-custom>
                <a href="{{ route('tab4s.edit', ['id' => $data->tab4->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer">
                    <i class="align-middle me-1 fas fa-plus"></i> Edit
                </a>
            </x-slot>





                {{-- <div class="col-md-6 text-right">
                    <input type="text" id="item-search" class="form-control d-inline w-75"
                        placeholder="Search items here....">
                    <a id="search-link" href="#" class="btn btn-primary btn-sm ml-2">Search</a>
                </div>
            </div> --}}




            <div class="col-md-12 pt-4">
                <ul id="myTab" class="nav nav-tabs" role="tablist">
                    <li class="nav-item  active"><a id="furniture-tab"
                            class="nav-link @if (session()->has('subtab') && session('subtab') >= 1 && session('subtab') <= 7) active show @endif" href="#tab-1"
                            data-bs-target=".etab-p1, .etabi-img1" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Furniture</a>
                    </li>
                    <li class="nav-item"><a id="appliances-tab"
                            class="nav-link @if (session()->has('subtab') && session('subtab') >= 8 && session('subtab') <= 12) active show @endif" href="#tab-2"
                            data-bs-target=".etab-p2, .etabi-img2" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Appliances</a>
                    </li>
                    <li class="nav-item"><a id="kitchen-tab"
                            class="nav-link @if (session()->has('subtab') && session('subtab') >= 13 && session('subtab') <= 14) active show @endif" href="#tab-3"
                            data-bs-target=".etab-p3, .etabi-img3" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Kitchen/Bathroom</a></li>
                    <li class="nav-item"><a id="boxes-tab"
                            class="nav-link @if (session()->has('subtab') && session('subtab') == 15) active show @endif" href="#tab-4"
                            data-bs-target=".etab-p4, .etabi-img4" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Boxes/Bags</a>
                    </li>
                    <li class="nav-item"><a id="vehicle-tab"
                            class="nav-link @if (session()->has('subtab') && session('subtab') == 16) active show @endif" href="#tab-5"
                            data-bs-target=".etab-p5, .etabi-img5" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Other/Vehicle</a></li>
                </ul>
                <div class="tab-content">
                    <div id="furniture-content"
                        class="tab-pane fade @if (session()->has('subtab') && session('subtab') >= 1 && session('subtab') <= 7) active show @endif etab-p1">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a id="sofa-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 1) active show @endif"
                                    href="#subtab-1" data-bs-target=".esubtab-p1, .etabi-img1"
                                    data-bs-toggle="tab">Sofa</a></li>
                            <li class="nav-item"><a id="bed-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 2) active show @endif"
                                    href="#subtab-2" data-bs-target=".esubtab-p2, .etabi-img2"
                                    data-bs-toggle="tab">Bed</a></li>
                            <li class="nav-item"><a id="matress-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 3) active show @endif"
                                    href="#subtab-3" data-bs-target=".esubtab-p3, .etabi-img3"
                                    data-bs-toggle="tab">Matress</a></li>
                            <li class="nav-item"><a id="almirah-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 4) active show @endif"
                                    href="#subtab-4" data-bs-target=".esubtab-p4, .etabi-img4"
                                    data-bs-toggle="tab">Almirah/wardrobe</a></li>
                            <li class="nav-item"><a id="chair-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 5) active show @endif"
                                    href="#subtab-5" data-bs-target=".esubtab-p5, .etabi-img5"
                                    data-bs-toggle="tab">Chair</a></li>
                            <li class="nav-item"><a id="table-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 6) active show @endif"
                                    href="#subtab-6" data-bs-target=".esubtab-p6, .etabi-img6"
                                    data-bs-toggle="tab">Table</a></li>
                            <li class="nav-item"><a id="other-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 7) active show @endif"
                                    href="#subtab-7" data-bs-target=".esubtab-p7, .etabi-img6"
                                    data-bs-toggle="tab">Others</a></li>
                        </ul>
                        <div class="tab-content">
                            <div id="sofa-content"
                                class="tab-pane fade esubtab-p1 @if (session()->has('subtab') && session('subtab') == 1) active show @endif">
                                <div class="row mt-2">
                                    <div id="single-seater-sofa" class="item col-md-6">
                                        <b>Single Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_singleseatersofa" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="singleseatersofa" min="0" name="singleseatersofa"
                                                    value="{{ old('singleseatersofa') ?? ($data->sofa->single_seater_sofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_singleseatersofa" disabled>+</button></div>
                                        </div>

                                    </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="moving_date">{{ __('Full Address') }}</label>
                                    <input type="text" name="moving_date[]" id="moving_date_{{ $index }}"
                                        class="form-control" value="{{ $fullAddress }}"
                                        placeholder="{{ __('Full Address') }}" disabled>
                               </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>2 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_2seatersofa" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="2seatersofa" min="0" name="twoseatersofa"
                                                    value="{{ old('twoseatersofa') ?? ($data->sofa->twoseatersofa ?? '0') }}" disabled>
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_2seatersofa" disabled>+</button></div>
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
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>3 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_3seatersofa"  disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="3seatersofa" min="0" name="threeseatersofa"
                                                    value="{{ old('threeseatersofa') ?? ($data->sofa->threeseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_3seatersofa" disabled>+</button></div>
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
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>4 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_4seatersofa" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="4seatersofa" min="0" name="fourseatersofa"
                                                    value="{{ old('fourseatersofa') ?? ($data->sofa->fourseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_4seatersofa" disabled>+</button></div>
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
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>5 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_5seatersofa" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="5seatersofa" min="0" name="fiveseatersofa"
                                                    value="{{ old('fiveseatersofa') ?? ($data->sofa->fiveseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_5seatersofa" disabled>+</button></div>
                                        </div>


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>6 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_6seatersofa" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="6seatersofa" min="0" name="sixseatersofa"
                                                    value="{{ old('sixseatersofa') ?? ($data->sofa->sixseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_6seatersofa" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Recliner Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_reclinesofa" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="reclinesofa" min="0" name="reclinesofa"
                                                    value="{{ old('reclinesofa') ?? ($data->sofa->reclinersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_reclinesofa" disabled>+</button></div>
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


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Sofa cum bed</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_sofacumbed" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="sofacumbed" min="0" name="sofacumbed"
                                                    value="{{ old('sofacumbed') ?? ($data->sofa->sofa_cum_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_sofacumbed" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>L shape sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_lshapesofa" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="lshapesofa" min="0" name="lshapesofa"
                                                    value="{{ old('lshapesofa') ?? ($data->sofa->l_shape_sofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_lshapesofa" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Puffy</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_puffy" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="puffy" min="0" name="puffy"
                                                    value="{{ old('puffy') ?? ($data->sofa->puffy ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_puffy" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Settee/Setty</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_settee" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="settee" min="0" name="settee"
                                                    value="{{ old('settee') ?? ($data->sofa->settee ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_settee" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            <div id="bed-content"
                                class="tab-pane fade esubtab-p2 @if (session()->has('subtab') && session('subtab') == 2) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double bed (Dismantallable)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_doublebed_d" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="doublebed_d" min="0" name="doublebed_d"
                                                    value="{{ old('doublebed_d') ?? ($data->bed->double_bed_dismantallable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_doublebed_d" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double bed (Non -Dismantallable)</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_doublebed_n" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="doublebed_n"min="0" name="doublebed_n"
                                                    value="{{ old('doublebed_n') ?? ($data->bed->double_bed_non_dismantallable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_doublebed_n" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Single bed (Dismantallable)</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_singlebed_d" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="singlebed_d" min="0" name="singlebed_d"
                                                    value="{{ old('singlebed_d') ?? ($data->bed->single_bed_dismantallable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_singlebed_d" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Single bed (Non -Dismantallable)</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_singlebed_n" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="singlebed_n" min="0" name="singlebed_n"
                                                    value="{{ old('singlebed_n') ?? ($data->bed->single_bed_non_dismantallable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_singlebed_n" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bunk bed</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_bunkbed" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bunkbed" min="0" name="bunkbed"
                                                    value="{{ old('bunkbed') ?? ($data->bed->bunk_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bunkbed" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Folding cot</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_foldingcot" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="foldingcot" min="0" name="foldingcot"
                                                    value="{{ old('foldingcot') ?? ($data->bed->folding_cot ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_foldingcot" disabled>+</button></div>
                                        </div>


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Diwan
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_diwan" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="diwan" min="0" name="diwan"
                                                    value="{{ old('diwan') ?? ($data->bed->diwan ?? '0') }}"></div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_diwan" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Hospital bed
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_hospitalbed" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="hospitalbed" min="0" name="hospitalbed"
                                                    value="{{ old('hospitalbed') ?? ($data->bed->hospital_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_hospitalbed" disabled>+</button></div>
                                        </div>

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


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Diwan cum bed</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_deewancumbed" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="deewancumbed" min="0" name="deewancumbed"
                                                    value="{{ old('deewancumbed') ?? ($data->bed->diwan_cum_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_deewancumbed" disabled>+</button></div>
                                        </div>


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Baby Bed</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_babybed" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="babybed" min="0" name="babybed"
                                                    value="{{ old('babybed') ?? ($data->bed->baby_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_babybed" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cradle</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_cradle " disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="cradle" min="0" name="cradle"
                                                    value="{{ old('cradle') ?? ($data->bed->cradle ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_cradle" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="matress-content"
                                class="tab-pane fade esubtab-p3 @if (session()->has('subtab') && session('subtab') == 3) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Single matress foldable
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_singlemateress_f" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="singlemateress_f" min="0" name="singlemateress_f"
                                                    value="{{ old('singlemateress_f') ?? ($data->materess->single_mattress_foldable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_singlemateress_f" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Single matress non foldable
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_singlemateress_n" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="singlemateress_n" min="0" name="singlemateress_n"
                                                    value="{{ old('singlemateress_n') ?? ($data->materess->single_mattress_non_foldable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_singlemateress_n" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double mattress foldable
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_doubleemateress_f" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="doubleemateress_f" min="0" name="doubleemateress_f"
                                                    value="{{ old('doubleemateress_f') ?? ($data->materess->double_mattress_foldable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_doubleemateress_f" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double mattress non foldable
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_doubleemateress_n" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="doubleemateress_n" min="0" name="doubleemateress_n"
                                                    value="{{ old('doubleemateress_n') ?? ($data->materess->double_mattress_non_foldable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_doubleemateress_n" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane fade esubtab-p4 @if (session()->has('subtab') && session('subtab') == 4) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Half size almirah
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_halfsize_almirah" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="halfsize_almirah" min="0" name="halfsize_almirah"
                                                    value="{{ old('halfsize_almirah') ?? ($data->almirah->half_size_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_halfsize_almirah" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double door almirah (metal)

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_doubledoor_almirah_metal" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="doubledoor_almirah_metal" min="0"
                                                    name="doubledoor_almirah_metal"
                                                    value="{{ old('doubledoor_almirah_metal') ?? ($data->almirah->double_door_metal_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_doubledoor_almirah_metal">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double door almirah ( wooden )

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


                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_doubledoor_almirah_wooden" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="doubledoor_almirah_wooden" min="0"
                                                    name="doubledoor_almirah_wooden"
                                                    value="{{ old('doubledoor_almirah_wooden') ?? ($data->almirah->double_door_wooden_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_doubledoor_almirah_wooden">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double door almirah ( plastic )

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_doubledoor_almirah_plastic" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="doubledoor_almirah_plastic" min="0"
                                                    name="doubledoor_almirah_plastic"
                                                    value="{{ old('doubledoor_almirah_plastic') ?? ($data->almirah->double_door_plastic_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_doubledoor_almirah_plastic">+</button>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Sliding door almirah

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


                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_slidingdoor_almirah" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="slidingdoor_almirah" min="0"
                                                    name="slidingdoor_almirah"
                                                    value="{{ old('slidingdoor_almirah') ?? ($data->almirah->sliding_door_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_slidingdoor_almirah" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Triple door almirah (metal)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_tripledoor_almirah_metal" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="tripledoor_almirah_metal" min="0"
                                                    name="tripledoor_almirah_metal"
                                                    value="{{ old('tripledoor_almirah_metal') ?? ($data->almirah->triple_door_metal_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_tripledoor_almirah_metal">+</button>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Triple door almirah (wooden)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_tripledoor_almirah_wooden" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="tripledoor_almirah_wooden" min="0"
                                                    name="tripledoor_almirah_wooden"
                                                    value="{{ old('tripledoor_almirah_wooden') ?? ($data->almirah->triple_door_wooden_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_tripledoor_almirah_wooden">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Four door almirah (metal)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_fourdoor_almirah_metal" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="fourdoor_almirah_metal" min="0"
                                                    name="fourdoor_almirah_metal"
                                                    value="{{ old('fourdoor_almirah_metal') ?? ($data->almirah->four_door_metal_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_fourdoor_almirah_metal">+</button>
                                            </div>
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


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Four door almirah (wooden)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_fourdoor_almirah_wooden" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="fourdoor_almirah_wooden" min="0"
                                                    name="fourdoor_almirah_wooden"
                                                    value="{{ old('fourdoor_almirah_wooden') ?? ($data->almirah->four_door_wooden_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_fourdoor_almirah_wooden">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Five door almirah (metal)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_fivedoor_almirah_metal" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="fivedoor_almirah_metal" min="0"
                                                    name="fivedoor_almirah_metal"
                                                    value="{{ old('fivedoor_almirah_metal') ?? ($data->almirah->five_door_metal_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_fivedoor_almirah_metal">+</button>
                                            </div>
                                        </div>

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


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Five door almirah (wooden)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_fivedoor_almirah_wooden" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="fivedoor_almirah_wooden" min="0"
                                                    name="fivedoor_almirah_wooden"
                                                    value="{{ old('fivedoor_almirah_wooden') ?? ($data->almirah->five_door_wooden_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_fivedoor_almirah_wooden">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Chest of drawer (small size)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm" type="button"
                                                    id="minusBtn_drawerchest_small" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="drawerchest_small" min="0" name="drawerchest_small"
                                                    value="{{ old('drawerchest_small') ?? ($data->almirah->small_chest_of_drawer ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_drawerchest_small" disabled>+</button></div>
                                        </div>

            <x-auth.text-area name="note_for_company" id="note_for_company" required=""
                place="{{ __('Note for Company') }}" val="{{ $data->tab8->note_for_company }}"
                extraclasses="mb-3" label="{{ __('Note for Company') }}" extra_attributes="disabled=disabled" />


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Chest of drawer (medium size)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_drawerchest_medium" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="drawerchest_medium" min="0"
                                                    name="drawerchest_medium"
                                                    value="{{ old('drawerchest_medium') ?? ($data->almirah->medium_chest_of_drawer ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_drawerchest_medium" disabled>+</button></div>
                                        </div>


                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cloth wardrobe
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_cloth_wardrobe" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="cloth_wardrobe" min="0" name="cloth_wardrobe"
                                                    value="{{ old('cloth_wardrobe') ?? ($data->almirah->cloth_wardrobe ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_cloth_wardrobe" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Sliding door wardrobe
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_sliding_wardrobe" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="sliding_wardrobe" min="0" name="sliding_wardrobe"
                                                    value="{{ old('sliding_wardrobe') ?? ($data->almirah->sliding_door_wardrobe ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_sliding_wardrobe" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane fade esubtab-p5 @if (session()->has('subtab') && session('subtab') == 5) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Plastic chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_plastic_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="plastic_chair" min="0" name="plastic_chair"
                                                    value="{{ old('plastic_chair') ?? ($data->chair->plastic_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_plastic_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Dinning Table chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_dinning_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="dinning_chair" min="0" name="dinning_chair"
                                                    value="{{ old('dinning_chair') ?? ($data->chair->dinning_table_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_dinning_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Office chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_office_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="office_chair" min="0" name="office_chair"
                                                    value="{{ old('office_chair') ?? ($data->chair->office_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_office_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Computer chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_computer_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="computer_chair" min="0" name="computer_chair"
                                                    value="{{ old('computer_chair') ?? ($data->chair->computer_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_computer_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Rocking chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_rocking_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="rocking_chair" min="0" name="rocking_chair"
                                                    value="{{ old('rocking_chair') ?? ($data->chair->rocking_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_rocking_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bean Bag
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bean_bag" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bean_bag" min="0" name="bean_bag"
                                                    value="{{ old('bean_bag') ?? ($data->chair->bean_bag ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bean_bag" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Puffy
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_puffy_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="puffy_chair" min="0" name="puffy_chair"
                                                    value="{{ old('puffy_chair') ?? ($data->chair->puffy ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_puffy_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Folding Chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_folding_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="folding_chair" min="0" name="folding_chair"
                                                    value="{{ old('folding_chair') ?? ($data->chair->folding_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_folding_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bench
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bench" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bench" min="0" name="bench"
                                                    value="{{ old('bench') ?? ($data->chair->bench ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bench" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Wooden chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_wooden_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="wooden_chair" min="0" name="wooden_chair"
                                                    value="{{ old('wooden_chair') ?? ($data->chair->wooden_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_wooden_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cane chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_cane_chair" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="cane_chair" min="0" name="cane_chair"
                                                    value="{{ old('cane_chair') ?? ($data->chair->cane_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_cane_chair" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane fade esubtab-p6 @if (session()->has('subtab') && session('subtab') == 6) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Office Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_office_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="office_table" min="0" name="office_table"
                                                    value="{{ old('office_table') ?? ($data->table->office_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_office_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Study Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_study_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="study_table" min="0" name="study_table"
                                                    value="{{ old('study_table') ?? ($data->table->study_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_study_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Computer Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_computer_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="computer_table" min="0" name="computer_table"
                                                    value="{{ old('computer_table') ?? ($data->table->computer_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_computer_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Center Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_center_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="center_table" min="0" name="center_table"
                                                    value="{{ old('center_table') ?? ($data->table->center_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_center_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Teapoy Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_teapoy_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="teapoy_table" min="0" name="teapoy_table"
                                                    value="{{ old('teapoy_table') ?? ($data->table->teapoy_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_teapoy_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Dinning Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_dinning_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="dinning_table" min="0" name="dinning_table"
                                                    value="{{ old('dinning_table') ?? ($data->table->dinning_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_dinning_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bed side Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bedside_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bedside_table" min="0" name="bedside_table"
                                                    value="{{ old('bedside_table') ?? ($data->table->bed_side_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bedside_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Side Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_side_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="side_table" min="0" name="side_table"
                                                    value="{{ old('side_table') ?? ($data->table->side_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_side_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Corner Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_corner_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="corner_table" min="0" name="corner_table"
                                                    value="{{ old('corner_table') ?? ($data->table->corner_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_corner_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Folding Table Small
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_folding_table_small">-</button>
                                            </div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="folding_table_small" min="0"
                                                    name="folding_table_small"
                                                    value="{{ old('folding_table_small') ?? ($data->table->folding_table_small ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_folding_table_small" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Folding Table Big
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_folding_table_big" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="folding_table_big" min="0" name="folding_table_big"
                                                    value="{{ old('folding_table_big') ?? ($data->table->folding_table_big ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_folding_table_big" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Console Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_console_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="console_table" min="0" name="console_table"
                                                    value="{{ old('console_table') ?? ($data->table->console_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_console_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Plastic Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_plastic_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="plastic_table" min="0" name="plastic_table"
                                                    value="{{ old('plastic_table') ?? ($data->table->plastic_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_plastic_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="others-content"
                                class="tab-pane fade esubtab-p7 @if (session()->has('subtab') && session('subtab') == 7) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Wall unit
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_wall_unit" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="wall_unit" min="0" name="wall_unit"
                                                    value="{{ old('wall_unit') ?? ($data->others->wall_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_wall_unit" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>TV unit/TV trolley
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_tv_unit" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="tv_unit" min="0" name="tv_unit"
                                                    value="{{ old('tv_unit') ?? ($data->others->tv_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_tv_unit" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bookshelf (small)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bookshelf_small" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bookshelf_small" min="0" name="bookshelf_small"
                                                    value="{{ old('bookshelf_small') ?? ($data->others->small_bookshelf ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bookshelf_small" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bookshelf (big)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bookshelf_big" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bookshelf_big" min="0" name="bookshelf_big"
                                                    value="{{ old('bookshelf_big') ?? ($data->others->big_bookshelf ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bookshelf_big" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Crockery unit
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_crockery_unit" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="crockery_unit" min="0" name="crockery_unit"
                                                    value="{{ old('crockery_unit') ?? ($data->others->crockery_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_crockery_unit" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Glass (crockery) showcase
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_crockery_glass_showcase">-</button>
                                            </div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="crockery_glass_showcase" min="0"
                                                    name="crockery_glass_showcase"
                                                    value="{{ old('crockery_glass_showcase') ?? ($data->others->glass_showcase ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_crockery_glass_showcase">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Showcase
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_showcase" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="showcase" min="0" name="showcase"
                                                    value="{{ old('showcase') ?? ($data->others->showcase ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_showcase" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Marble mandir big
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_marble_mandir_big" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="marble_mandir_big" min="0" name="marble_mandir_big"
                                                    value="{{ old('marble_mandir_big') ?? ($data->others->marble_mandir_big ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_marble_mandir_big" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Marble mandir medium
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_marble_mandir_medium">-</button>
                                            </div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="marble_mandir_medium" min="0"
                                                    name="marble_mandir_medium"
                                                    value="{{ old('marble_mandir_medium') ?? ($data->others->marble_mandir_medium ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_marble_mandir_medium">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Wooden mandir
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_wooden_mandir" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="wooden_mandir" min="0" name="wooden_mandir"
                                                    value="{{ old('wooden_mandir') ?? ($data->others->wooden_mandir ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_wooden_mandir" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b> Dressing table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_dressing_table" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="dressing_table" min="0" name="dressing_table"
                                                    value="{{ old('dressing_table') ?? ($data->others->dressing_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_dressing_table" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b> Shoe rack
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_shoe_rack" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="shoe_rack" min="0" name="shoe_rack"
                                                    value="{{ old('shoe_rack') ?? ($data->others->shoe_rack ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_shoe_rack" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b> Bar Unit
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bar_unit" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bar_unit" min="0" name="bar_unit"
                                                    value="{{ old('bar_unit') ?? ($data->others->bar_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bar_unit" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Mirror
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_mirror" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="mirror" min="0" name="mirror"
                                                    value="{{ old('mirror') ?? ($data->others->mirror ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_mirror" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Corner stand
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_corner_stand" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="corner_stand" min="0" name="corner_stand"
                                                    value="{{ old('corner_stand') ?? ($data->others->corner_stand ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_corner_stand" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bar trolley
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bar_trolley" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bar_trolley" min="0" name="bar_trolley"
                                                    value="{{ old('bar_trolley') ?? ($data->others->bar_trolley ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bar_trolley" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>File Rack
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_file_rack" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="file_rack" min="0" name="file_rack"
                                                    value="{{ old('file_rack') ?? ($data->others->file_rack ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_file_rack" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade etab-p2 @if (session()->has('subtab') && session('subtab') >= 8 && session('subtab') <= 12) active show @endif">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a id="tv-subtab" class="nav-link active show "
                                    href="#subtab-8" data-bs-target=".esubtab-p8, .etabi-img1"
                                    data-bs-toggle="tab">TV</a></li>
                            <li class="nav-item"><a id="fridge-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 9) active show @endif"
                                    href="#subtab-9" data-bs-target=".esubtab-p9, .etabi-img2"
                                    data-bs-toggle="tab">Fridge</a></li>
                            <li class="nav-item"><a id="ac-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 10) active show @endif"
                                    href="#subtab-10" data-bs-target=".esubtab-p10, .etabi-img3"
                                    data-bs-toggle="tab">AC/Cooler/Fan</a></li>
                            <li class="nav-item"><a id="computer-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 11) active show @endif"
                                    href="#subtab-11" data-bs-target=".esubtab-p11, .etabi-img4"
                                    data-bs-toggle="tab">Computer/Printer</a></li>
                            <li class="nav-item"><a id="home-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 12) active show @endif"
                                    href="#subtab-12" data-bs-target=".esubtab-p12, .etabi-img5"
                                    data-bs-toggle="tab">Home utility</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div id="tv-content" class="tab-pane  active show fade esubtab-p8">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Upto 28"
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_upto_28" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="upto_28" min="0" name="upto_28"
                                                    value="{{ old('upto_28') ?? ($data->tv->up_to_28 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_upto_28" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>29" to 43"
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_29_43" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="29_43" min="0" name="from_29_43"
                                                    value="{{ old('from_29_43') ?? ($data->tv->from_29_to_43 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_29_43" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>49" to 55"
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_49_55" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="49_55" min="0" name="from_49_55"
                                                    value="{{ old('from_49_55') ?? ($data->tv->from_49_to_55 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_49_55" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Above 55"
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_above_55" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="above_55" min="0" name="above_55"
                                                    value="{{ old('above_55') ?? ($data->tv->above_55 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_above_55" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Home Theater
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_home_theater" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="home_theater" min="0" name="home_theater"
                                                    value="{{ old('home_theater') ?? ($data->tv->home_theater ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_home_theater" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="fridge-content"
                                class="tab-pane fade esubtab-p9 @if (session()->has('subtab') && session('subtab') == 9) active show @endif">
                                <div class="row mt-2 item-row" data-name="Mini Fridge">
                                    <div class="col-md-6">
                                        <b>Mini Fridge
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_mini_fridge" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="mini_fridge" min="0" name="mini_fridge"
                                                    value="{{ old('mini_fridge') ?? ($data->fridge->mini_fridge ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_mini_fridge" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Small - Upto 80 Ltrs
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_small_80_liter" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="small_80_liter" min="0" name="small_80_liter"
                                                    value="{{ old('small_80_liter') ?? ($data->fridge->upto_80_ltrs ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_small_80_liter" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Medium - Upto 300 Ltrs
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_medium_300_liter" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="medium_300_liter" min="0" name="medium_300_liter"
                                                    value="{{ old('medium_300_liter') ?? ($data->fridge->medium_300_ltrs ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_medium_300_liter" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Large upto 400 Ltrs
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_large_400_liter" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="large_400_liter" min="0" name="large_400_liter"
                                                    value="{{ old('large_400_liter') ?? ($data->fridge->upto_400_ltrs ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_large_400_liter" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Large Above 450 Ltrs
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_large_450_liter" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="large_450_liter" min="0" name="large_450_liter"
                                                    value="{{ old('large_450_liter') ?? ($data->fridge->above_450 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_large_450_liter" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="ac-content"
                                class="tab-pane fade esubtab-p10 @if (session()->has('subtab') && session('subtab') == 10) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>AC (Split)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_ac_split" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="ac_split" min="0" name="ac_split"
                                                    value="{{ old('ac_split') ?? ($data->ac->ac_split ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_ac_split" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>AC (WIndow)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_ac_window" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="ac_window" min="0" name="ac_window"
                                                    value="{{ old('ac_window') ?? ($data->ac->ac_window ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_ac_window" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>AC tower
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_ac_tower" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="ac_tower" min="0" name="ac_tower"
                                                    value="{{ old('ac_tower') ?? ($data->ac->ac_tower ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_ac_tower" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cooler
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_cooler" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="cooler" min="0" name="cooler"
                                                    value="{{ old('cooler') ?? ($data->ac->cooler ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_cooler" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Ceiling Fan
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_ceiling_fan" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="ceiling_fan" min="0" name="ceiling_fan"
                                                    value="{{ old('ceiling_fan') ?? ($data->ac->ceiling_fan ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_ceiling_fan" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Table Fan
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_table_fan" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="table_fan" min="0" name="table_fan"
                                                    value="{{ old('table_fan') ?? ($data->ac->table_fan ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_table_fan" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="computer-content"
                                class="tab-pane fade esubtab-p11 @if (session()->has('subtab') && session('subtab') == 11) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Computer
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_computer" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="computer" min="0" name="computer"
                                                    value="{{ old('computer') ?? ($data->computer->computer ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_computer" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Printer
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_printer" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="printer" min="0" name="printer"
                                                    value="{{ old('printer') ?? ($data->computer->printer ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_printer" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Scanner
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_scanner" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="scanner" min="0" name="scanner"
                                                    value="{{ old('scanner') ?? ($data->computer->scanner ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_scanner" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane fade esubtab-p12 @if (session()->has('subtab') && session('subtab') == 12) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Swing Machine
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_swing_machine" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="swing_machine" min="0" name="swing_machine"
                                                    value="{{ old('swing_machine') ?? ($data->homeutility->swing_machine ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_swing_machine" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Vaccum Cleaner
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_vaccum_cleaner" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="vaccum_cleaner" min="0" name="vaccum_cleaner"
                                                    value="{{ old('vaccum_cleaner') ?? ($data->homeutility->vacuum_cleaner ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_vaccum_cleaner" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Lamp
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_lamp" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="lamp" min="0" name="lamp"
                                                    value="{{ old('lamp') ?? ($data->homeutility->lamp ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_lamp" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Iron Board
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_iron_board" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="iron_board" min="0" name="iron_board"
                                                    value="{{ old('iron_board') ?? ($data->homeutility->iron_board ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_iron_board" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Dish Antenna
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_dish_antenna" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="dish_antenna" min="0" name="dish_antenna"
                                                    value="{{ old('dish_antenna') ?? ($data->homeutility->dish_antenna ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_dish_antenna" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Decorative Items
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_decorative_items" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="decorative_items" min="0" name="decorative_items"
                                                    value="{{ old('decorative_items') ?? ($data->homeutility->decorative_items ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_decorative_items" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Mirror Big
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_mirror_big" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="mirror_big" min="0" name="mirror_big"
                                                    value="{{ old('mirror_big') ?? ($data->homeutility->mirror_big ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_mirror_big" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Ladder
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_ladder" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="ladder" min="0" name="ladder"
                                                    value="{{ old('ladder') ?? ($data->homeutility->ladder ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_ladder" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="tab-pane fade etab-p3 @if (session()->has('subtab') && session('subtab') >= 13 && session('subtab') <= 14) active show @endif">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a id="bathroom-subtab" class="nav-link active show"
                                    href="#subtab-13" data-bs-target=".esubtab-p13, .etabi-img1"
                                    data-bs-toggle="tab">Bathroom
                                    utility</a></li>
                            <li class="nav-item"><a id="kitchen-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 14) active show @endif"
                                    href="#subtab-14" data-bs-target=".esubtab-p14, .etabi-img2"
                                    data-bs-toggle="tab">Kitchen
                                    utility</a></li>
                        </ul>
                        <div class="tab-content">
                            <div id="bathroom-content" class="tab-pane active show fade esubtab-p13">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Washing Machine
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_washing_machine" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="washing_machine" min="0" name="washing_machine"
                                                    value="{{ old('washing_machine') ?? ($data->bathroomutility->washing_machine ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_washing_machine" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bucket
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bucket" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bucket" min="0" name="bucket"
                                                    value="{{ old('bucket') ?? ($data->bathroomutility->bucket ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bucket" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Tub
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_tub" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="tub" min="0" name="tub"
                                                    value="{{ old('tub') ?? ($data->bathroomutility->tub ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_tub" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Geyser
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_geyser" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="geyser" min="0" name="geyser"
                                                    value="{{ old('geyser') ?? ($data->bathroomutility->geyser ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_geyser" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bath Tub
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bathtub" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bathtub" min="0" name="bathtub"
                                                    value="{{ old('bathtub') ?? ($data->bathroomutility->bathtub ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bathtub" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Water Drum
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_water_drum" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="water_drum" min="0" name="water_drum"
                                                    value="{{ old('water_drum') ?? ($data->bathroomutility->water_drum ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_water_drum" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="kitchen-content"
                                class="tab-pane fade esubtab-p14 @if (session()->has('subtab') && session('subtab') == 14) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Kitchen trolly
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_kitchen_trolly" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="kitchen_trolly" min="0" name="kitchen_trolly"
                                                    value="{{ old('kitchen_trolly') ?? ($data->kithchenutility->kitchen_trolley ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_kitchen_trolly" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Kitchen Wall unit
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_kitchen_wall_unit" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="kitchen_wall_unit" min="0" name="kitchen_wall_unit"
                                                    value="{{ old('kitchen_wall_unit') ?? ($data->kithchenutility->kitchen_wall_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_kitchen_wall_unit" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Gas Stove
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_gas_stove" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="gas_stove" min="0" name="gas_stove"
                                                    value="{{ old('gas_stove') ?? ($data->kithchenutility->gas_stove ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_gas_stove" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Kitchen Rack
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_kitchen_rack" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="kitchen_rack" min="0" name="kitchen_rack"
                                                    value="{{ old('kitchen_rack') ?? ($data->kithchenutility->kitchen_rack ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_kitchen_rack" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cooking Range
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_cooking_range" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="cooking_range" min="0" name="cooking_range"
                                                    value="{{ old('cooking_range') ?? ($data->kithchenutility->cooking_range ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_cooking_range" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Gas Cylinder
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_gas_cylinder" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="gas_cylinder" min="0" name="gas_cylinder"
                                                    value="{{ old('gas_cylinder') ?? ($data->kithchenutility->gas_cylinder ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_gas_cylinder" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Microwave/otg

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_microwave" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="microwave" min="0" name="microwave"
                                                    value="{{ old('microwave') ?? ($data->kithchenutility->microwave_otg ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_microwave" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Water Purifier

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_water_purifier" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="water_purifier" min="0" name="water_purifier"
                                                    value="{{ old('water_purifier') ?? ($data->kithchenutility->water_purifier ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_water_purifier" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Dish washer
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_dish_washer" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="dish_washer" min="0" name="dish_washer"
                                                    value="{{ old('dish_washer') ?? ($data->kithchenutility->dishwasher ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_dish_washer" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Exhaust Fan
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_exhaust_fan" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="exhaust_fan" min="0" name="exhaust_fan"
                                                    value="{{ old('exhaust_fan') ?? ($data->kithchenutility->exhaust_fan ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_exhaust_fan" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Chimney
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_chimney" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="chimney" min="0" name="chimney"
                                                    value="{{ old('chimney') ?? ($data->kithchenutility->chimney ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_chimney" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade etab-p4 @if (session()->has('subtab') && session('subtab') == 15) active show @endif">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a id="carton-subtab" class="nav-link active show"
                                    href="#subtab-15" data-bs-target=".esubtab-p15, .etabi-img1"
                                    data-bs-toggle="tab">Carton</a></li>
                            <li class="nav-item"><a id="gbags-subtab" class="nav-link" href="#subtab-16"
                                    data-bs-target=".esubtab-p16, .etabi-img2" data-bs-toggle="tab">Gunny Bags</a>
                            </li>
                            <li class="nav-item"><a id="bags-subtab" class="nav-link" href="#subtab-17"
                                    data-bs-target=".esubtab-p17, .etabi-img2" data-bs-toggle="tab">Bags</a></li>
                            <li class="nav-item"><a id="trunk-subtab" class="nav-link" href="#subtab-18"
                                    data-bs-target=".esubtab-p18, .etabi-img2" data-bs-toggle="tab">Trunk</a></li>
                        </ul>
                        <div class="tab-content">
                            <div id="carton-content" class="tab-pane show active show esubtab-p15">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Self packed boxes
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_self_packed_box" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="self_packed_box" min="0" name="self_packed_box"
                                                    value="{{ old('self_packed_box') ?? ($data->cartoon->self_packed_boxes ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_self_packed_box" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Company carton boxes
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_company_packed_box" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="company_packed_box" min="0"
                                                    name="company_packed_box"
                                                    value="{{ old('company_packed_box') ?? ($data->cartoon->company_carton_boxes ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_company_packed_box" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="gbags-content" class="tab-pane fade esubtab-p16">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Self packed bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_self_packed_bag" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="self_packed_bag" min="0" name="self_packed_bag"
                                                    value="{{ old('self_packed_bag') ?? ($data->gunnybag->self_packed_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_self_packed_bag" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Company gunny bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_company_packed_bag" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="company_packed_bag" min="0"
                                                    name="company_packed_bag"
                                                    value="{{ old('company_packed_bag') ?? ($data->gunnybag->company_gunny_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_company_packed_bag" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Self packed jumbo plastic bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_self_packed_jumboo_bag">-</button>
                                            </div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="self_packed_jumboo_bag" min="0"
                                                    name="self_packed_jumboo_bag"
                                                    value="{{ old('self_packed_jumboo_bag') ?? ($data->gunnybag->self_packed_jumbo_plastic_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_self_packed_jumboo_bag">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="bags-content" class="tab-pane fade esubtab-p17">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Small suitcase/Bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_small_suitcase" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="small_suitcase" min="0" name="small_suitcase"
                                                    value="{{ old('small_suitcase') ?? ($data->suitcase->small_suitcase_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_small_suitcase" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Medium suitcase/Bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_medium_suitcase" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="medium_suitcase" min="0" name="medium_suitcase"
                                                    value="{{ old('medium_suitcase') ?? ($data->suitcase->medium_suitcase_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_medium_suitcase" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Large suitcase/Bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_large_suitcase" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="large_suitcase" min="0" name="large_suitcase"
                                                    value="{{ old('large_suitcase') ?? ($data->suitcase->large_suitcase_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_large_suitcase" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="trunk-content" class="tab-pane fade esubtab-p18">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Iron/wooden trunk (small)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_iron_wooden_trunk_small">-</button>
                                            </div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="iron_wooden_trunk_small" min="0"
                                                    name="iron_wooden_trunk_small"
                                                    value="{{ old('iron_wooden_trunk_small') ?? ($data->trunk->iron_wooden_trunk_small ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_iron_wooden_trunk_small">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Iron/wooden trunk (medium)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_iron_wooden_trunk_medium">-</button>
                                            </div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="iron_wooden_trunk_medium" min="0"
                                                    name="iron_wooden_trunk_medium"
                                                    value="{{ old('iron_wooden_trunk_medium') ?? ($data->trunk->iron_wooden_trunk_medium ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_iron_wooden_trunk_medium">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Iron/wooden trunk (big)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_iron_wooden_trunk_big">-</button>
                                            </div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="iron_wooden_trunk_big" min="0"
                                                    name="iron_wooden_trunk_big"
                                                    value="{{ old('iron_wooden_trunk_big') ?? ($data->trunk->iron_wooden_trunk_big ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_iron_wooden_trunk_big">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="tab-pane fade etab-p5 @if (session()->has('subtab') && session('subtab') == 16) active show @endif">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a id="vehicle-subtab" class="nav-link active show"
                                    href="#subtab-19" data-bs-target=".esubtab-p19, .etabi-img1"
                                    data-bs-toggle="tab">Vehicle</a></li>
                            <li class="nav-item"><a id="gym-subtab" class="nav-link" href="#subtab-20"
                                    data-bs-target=".esubtab-p20, .etabi-img2" data-bs-toggle="tab">Gym equipment
                                </a></li>
                            <li class="nav-item"><a id="instrument-subtab" class="nav-link" href="#subtab-21"
                                    data-bs-target=".esubtab-p21, .etabi-img2" data-bs-toggle="tab">Instruments</a>
                            </li>
                            <li class="nav-item"><a id="plant-subtab" class="nav-link" href="#subtab-22"
                                    data-bs-target=".esubtab-p22, .etabi-img2" data-bs-toggle="tab">Plants
                                </a></li>
                            <li class="nav-item"><a id="inventory-subtab" class="nav-link" href="#subtab-23"
                                    data-bs-target=".esubtab-p23, .etabi-img2"
                                    data-bs-toggle="tab">Invertor/battery</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div id="vehicle-content" class="tab-pane show active fade esubtab-p19">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cycle
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_cycle" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="cycle" min="0" name="cycle"
                                                    value="{{ old('cycle') ?? ($data->vehicle->cycle ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_cycle" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Scooty
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_scooty" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="scooty" min="0" name="scooty"
                                                    value="{{ old('scooty') ?? ($data->vehicle->scooty ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_scooty" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bike
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_bike" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="bike" min="0" name="bike"
                                                    value="{{ old('bike') ?? ($data->vehicle->bike ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_bike" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Car
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_car" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="car" min="0" name="car"
                                                    value="{{ old('car') ?? ($data->vehicle->car ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_car" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="gym-content" class="tab-pane fade esubtab-p20">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Exercise Cycle
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_exercise_cycle" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="exercise_cycle" min="0" name="exercise_cycle"
                                                    value="{{ old('exercise_cycle') ?? ($data->gym_equipment->exercise_cycle ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_exercise_cycle" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Treadmil
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_treadmil" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="treadmil" min="0" name="treadmil"
                                                    value="{{ old('treadmil') ?? ($data->gym_equipment->treadmill ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_treadmil" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Weights/Dumbbells
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_dumbbells" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="dumbbells" min="0" name="dumbbells"
                                                    value="{{ old('dumbbells') ?? ($data->gym_equipment->weights_dumbbells ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_dumbbells" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="instruments-content" class="tab-pane fade esubtab-p21">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Piano
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_piano" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="piano" min="0" name="piano"
                                                    value="{{ old('piano') ?? ($data->musical_instrument->piano ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_piano" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Guitar
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_guitar" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="guitar" min="0" name="guitar"
                                                    value="{{ old('guitar') ?? ($data->musical_instrument->guitar ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_guitar" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Veena
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_veena" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="veena" min="0" name="veena"
                                                    value="{{ old('veena') ?? ($data->musical_instrument->veena ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_veena" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Tabla
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_tabla" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="tabla" min="0" name="tabla"
                                                    value="{{ old('tabla') ?? ($data->musical_instrument->tabla ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_tabla" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Drums
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_drums" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="drums" min="0" name="drums"
                                                    value="{{ old('drums') ?? ($data->musical_instrument->drums ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_drums" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="plant-content" class="tab-pane fade esubtab-p22">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Small Plants
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_small_plants" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="small_plants" min="0" name="small_plants"
                                                    value="{{ old('small_plants') ?? ($data->plant->small_plants ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_small_plants" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Medium Plants
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_medium_plants" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="medium_plants" min="0" name="medium_plants"
                                                    value="{{ old('medium_plants') ?? ($data->plant->medium_plants ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_medium_plants" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Big Plants
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_big_plants" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="big_plants" min="0" name="big_plants"
                                                    value="{{ old('big_plants') ?? ($data->plant->big_plants ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_big_plants" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="inventory-content" class="tab-pane fade esubtab-p23">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Invertor /Battery
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn btn-info btn-sm"
                                                    type="button" id="minusBtn_invertor" disabled>-</button></div>
                                            <div class="col-md-6"><input type="number" disabled class="form-control"
                                                    id="invertor" min="0" name="invertor"
                                                    value="{{ old('invertor') ?? ($data->invertor->invertor ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn btn-success btn-sm"
                                                    type="button" id="plusBtn_invertor" disabled>+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>



        </x-auth.card>


        <script>
            const inputField = document.getElementById('item-search');
            const searchLink = document.getElementById('search-link');


            const tabMapping = {
                //FURNITURE KEYWORDS
                'sofa': {
                    mainTab: 'furniture-tab',
                    subTab: 'sofa-subtab'
                },
                'bed': {
                    mainTab: 'furniture-tab',
                    subTab: 'bed-subtab'
                },
                'matress': {
                    mainTab: 'furniture-tab',
                    subTab: 'matress-subtab'
                },
                'almirah': {
                    mainTab: 'furniture-tab',
                    subTab: 'almirah-subtab'
                },
                'wardrobe': {
                    mainTab: 'furniture-tab',
                    subTab: 'almirah-subtab'
                },
                'chair': {
                    mainTab: 'furniture-tab',
                    subTab: 'chair-subtab'
                },
                'table': {
                    mainTab: 'furniture-tab',
                    subTab: 'table-subtab'
                },
                'wall unit': {
                    mainTab: 'furniture-tab',
                    subTab: 'other-subtab'
                },

                //TABS KEYWORDS
                'appliances': {
                    mainTab: 'appliances-tab',
                    subTab: 'tv-subtab'
                },
                'kitchen': {
                    mainTab: 'kitchen-tab',
                    subTab: 'kitchen-subtab'
                },
                'bathroom': {
                    mainTab: 'kitchen-tab',
                    subTab: 'bathroom-subtab'
                },
                'boxes': {
                    mainTab: 'boxes-tab',
                    subTab: 'carton-subtab'
                },
                'bags': {
                    mainTab: 'boxes-tab',
                    subTab: 'bags-subtab'
                },
                'vehicle': {
                    mainTab: 'vehicle-tab',
                    subTab: 'vehicle-subtab'
                },
                //APPLIANCES KEYWORDS
                'tv': {
                    mainTab: 'appliances-tab',
                    subTab: 'tv-subtab'
                },
                'fridge': {
                    mainTab: 'appliances-tab',
                    subTab: 'fridge-subtab'
                },
                'AC': {
                    mainTab: 'appliances-tab',
                    subTab: 'ac-subtab'
                },
                'cooler': {
                    mainTab: 'appliances-tab',
                    subTab: 'ac-subtab'
                },
                'fan': {
                    mainTab: 'appliances-tab',
                    subTab: 'ac-subtab'
                },
                'computer': {
                    mainTab: 'appliances-tab',
                    subTab: 'computer-subtab'
                },
                'printer': {
                    mainTab: 'appliances-tab',
                    subTab: 'computer-subtab'
                },
                'home': {
                    mainTab: 'appliances-tab',
                    subTab: 'home-subtab'
                },
                //  BOXES KEYWORDS
                'carton': {
                    mainTab: 'boxes-tab',
                    subTab: 'carton-subtab'
                },
                'gunny': {
                    mainTab: 'boxes-tab',
                    subTab: 'gbags-subtab'
                },
                'gunny bags': {
                    mainTab: 'boxes-tab',
                    subTab: 'gbags-subtab'
                },
                'bags': {
                    mainTab: 'boxes-tab',
                    subTab: 'bags-subtab'
                },
                'trunk': {
                    mainTab: 'boxes-tab',
                    subTab: 'trunk-subtab'
                },
                //VEHICLE KEYWORDS
                'gym': {
                    mainTab: 'vehicle-tab',
                    subTab: 'gym-subtab'
                },
                'gym equipments': {
                    mainTab: 'vehicle-tab',
                    subTab: 'gym-subtab'
                },
                'gym equipment': {
                    mainTab: 'vehicle-tab',
                    subTab: 'gym-subtab'
                },
                'instrument': {
                    mainTab: 'vehicle-tab',
                    subTab: 'instrument-subtab'
                },
                'instruments': {
                    mainTab: 'vehicle-tab',
                    subTab: 'instrument-subtab'
                },
                'plant': {
                    mainTab: 'vehicle-tab',
                    subTab: 'plant-subtab'
                },
                'plants': {
                    mainTab: 'vehicle-tab',
                    subTab: 'plant-subtab'
                },
                'inventory': {
                    mainTab: 'vehicle-tab',
                    subTab: 'inventory-subtab'
                },
                'battery': {
                    mainTab: 'vehicle-tab',
                    subTab: 'inventory-subtab'
                },

            };

            function activateTabs(mainTabId, subTabId) {

                if (mainTabId) {
                    const mainTabElement = new bootstrap.Tab(document.getElementById(mainTabId));
                    mainTabElement.show();
                }

                if (subTabId) {
                    const subTabElement = new bootstrap.Tab(document.getElementById(subTabId));
                    subTabElement.show();
                }
            }


            function activateTabBasedOnSearch(searchTerm) {
                const term = searchTerm.toLowerCase().trim();


                if (tabMapping.hasOwnProperty(term)) {
                    const tabs = tabMapping[term];


                    const mainTabElement = new bootstrap.Tab(document.getElementById(tabs.mainTab));
                    mainTabElement.show();


                    const subTabElement = new bootstrap.Tab(document.getElementById(tabs.subTab));
                    subTabElement.show();
                } else {
                    console.log('No matching tab found for the search term.');
                }
            }


            function updateSearchLink() {
                const inputValue = inputField.value.trim();
                const searchURL = "{{ route('booking_search', ['search' => '__placeholder__']) }}";
                const updatedURL = searchURL.replace('__placeholder__', encodeURIComponent(inputValue));

                searchLink.setAttribute('href', updatedURL);


                activateTabBasedOnSearch(inputValue);
            }


            searchLink.addEventListener('click', function(event) {
                event.preventDefault();
                updateSearchLink();

            });
        </script>
        <script>
            function highlightAndShowInTab(searchTerm) {
                const term = searchTerm.toLowerCase().trim();

                const allTabs = document.querySelectorAll('.tab-pane');
                let matchFound = false;


                allTabs.forEach(tab => {
                    const itemsInTab = tab.querySelectorAll('.row');

                    let subTabMatchFound = false;


                    itemsInTab.forEach(item => {
                        const bTag = item.querySelector('b');
                        if (bTag) {
                            const itemText = bTag.textContent.toLowerCase();

                            if (itemText.includes(term)) {

                                bTag.style.backgroundColor = 'white';
                                bTag.style.color = 'black';
                                item.style.display = 'flex';
                                subTabMatchFound = true;
                                matchFound = true;
                            } else {
                                item.style.display = 'none';
                            }
                        }
                    });

                    if (subTabMatchFound) {
                        tab.classList.add('active', 'show');
                    } else {
                        tab.classList.remove('active', 'show');
                    }
                });

                // if (!matchFound) {
                //     alert('Item not found'); // Optionally alert the user if no match is found
                // }
            }


            function searchAndShowAll() {
                const searchInput = document.getElementById('item-search'); // Get the search input element
                const searchTerm = searchInput.value; // Get the search term

                highlightAndShowInTab(searchTerm);
            }


            document.getElementById('search-link').addEventListener('click', function(event) {
                event.preventDefault(); // Prevent the default link behavior
                searchAndShowAll();
            });
        </script>


        <script>
            document.addEventListener('DOMContentLoaded', function() {

                var furnitureTab = new bootstrap.Tab(document.querySelector('a[href="#tab-1"]'));
                furnitureTab.show();


                var sofaSubTab = new bootstrap.Tab(document.querySelector('a[href="#subtab-1"]'));
                sofaSubTab.show();
            });
        </script>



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
                                    <input type="text" name="moving_date[]"
                                        id="moving_date_{{ $index }}" class="form-control"
                                        value="{{ $fullAddress }}" placeholder="{{ __('Full Address') }}"
                                        disabled>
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
                                    <select name="distance[]" id="distance_{{ $index }}"
                                        class="form-control" disabled>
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
                                    <input type="text" name="moving_date[]"
                                        id="moving_date_{{ $index }}" class="form-control"
                                        value="{{ $fullAddress }}" placeholder="{{ __('Full Address') }}"
                                        disabled>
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
                                        <option value="4BHK+" {{ $size == '4BHK+' ? 'selected' : '' }}>4BHK+
                                        </option>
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

        {{-- ====================================== Tab 7 ================================= --}}
        <br>
        <x-auth.card card-header="Additional Services">
            <x-slot:header-custom>
                <a href="{{ route('tab7s.edit', ['id' => $data?->tab7?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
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

        </x-auth.card>

        {{-- ====================================== Tab 8 ================================= --}}
        <br>

        <x-auth.card card-header="Note">
            <x-slot:header-custom>
                <a href="{{ route('tab8s.edit', ['id' => $data->tab8->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                        class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <x-auth.text-area name="note_for_customer" id="note_for_customer" required=""
                place="{{ __('Note for Customer') }}" val="{{ $data->tab8->note_for_customer }}"
                extraclasses="mb-3" label="{{ __('Note for Customer') }}"
                extra_attributes="disabled=disabled" />


            <x-auth.text-area name="note_for_company" id="note_for_company" required=""
                place="{{ __('Note for Company') }}" val="{{ $data->tab8->note_for_company }}"
                extraclasses="mb-3" label="{{ __('Note for Company') }}" extra_attributes="disabled=disabled" />


        </x-auth.card>

        {{-- ====================================== Tab 9 ================================= --}}
        <br>

        <x-auth.card card-header="Insurance Details">
            <x-slot:header-custom>
                <a href="{{ route('tab9s.edit', ['id' => $data->tab9->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                        class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>

            <div id="additional-services-wrapper">

                <div class="row mb-3 additional-service">

                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
                            place="{{ __('Amount') }}" val="{{ $data->tab9->amount }}" extraclasses="mb-3"
                            extra_attributes="disabled=disabled" />
                    </div>
                    <div class="col">
                        <label class="fw-bold"
                            style="color: red;">{{ __('
                                                                        Premium') }}</label>
                        <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                            place="{{ __('Premium') }}" val="{{ $data->tab9->premium }}" extraclasses="mb-3"
                            extra_attributes="disabled=disabled" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                        <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                            place="{{ __('Type') }}" val="{{ $data->tab9->type }}" extraclasses="mb-3"
                            extra_attributes="disabled=disabled" />
                    </div>

                </div>
            </div>
        </x-auth.card>

        {{-- ====================================== Tab 10 ================================= --}}
        {{-- ====================================== Tab 10 ================================= --}}
        <br>


        <x-auth.card card-header="Shifting Date">
            <x-slot:header-custom>
                <a href="{{ route('tab10s.edit', ['id' => $data->tab10->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-white m-2 text-black" rel="noopener noreferrer"><i
                        class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <div class="mb-3">
                <input type="radio" id="save_option" name="save_or_quote" value="save"
                    {{ $data->tab10->save_or_quote === 'save' ? 'checked' : '' }} diasabed>
                <label for="save_option">{{ __('Save') }}</label>

                <input type="radio" id="quote_option" name="save_or_quote" value="quote"
                    {{ $data->tab10->save_or_quote === 'quote' ? 'checked' : '' }} disabled>
                <label for="quote_option">{{ __('Quote') }}</label>
            </div>

            <div id="quote_form" style="display: {{ $data->tab10->save_or_quote === 'quote' ? 'block' : 'none' }};">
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

                @foreach ($data->tab10->particulars as $index => $particular)
                    <div class="row mb-3">
                        <div class="col">
                            <input type="text" class="form-control" value="{{ $index + 1 }}" readonly>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="particulars[]"
                                placeholder="Particular" value="{{ $particular }}" disabled>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="units[]" placeholder="Unit"
                                value="{{ $data->tab10->units[$index] ?? '' }}" disabled>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="amounts[]" placeholder="Amount"
                                value="{{ $data->tab10->amounts[$index] ?? '' }}" disabled>
                        </div>
                    </div>
                @endforeach

            </div>
        </x-auth.card>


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
