<x-new-bookings page-title="Tab 2" :company="$company">
    @php
        $currentTab = 2;
        $nextTab = 3;
    @endphp
    <x-auth.form
        form-action="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $nextTab]) }}"
        enctype="">

        <h3 style="color: red;">{{ __('Shifting Date') }}</h3>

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


        <div class="d-flex justify-content-end">
            @if ($currentTab > 1)
                <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $currentTab - 1]) }}"
                    class="mb-3 mx-2 btn btn-secondary">
                    {{ __('Previous') }}
                </a>
            @endif

            @if ($currentTab < 10)
                <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
            @endif
        </div>


    </x-auth.form>
</x-new-bookings>
