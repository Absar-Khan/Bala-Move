<x-new-bookings page-title="Tab 1" :company="$company">
    <x-auth.form form-action="{{ route('tab2s.update',['id' => $data->id, 'company_id'=> request()->company_id]) }}" enctype="">
        @method('POST')
        @csrf

        <x-auth.card card-header="Shifting Date">


            <div class="row custom-inline-form">

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="moving_date">{{ __('Moving Date') }}</label>
                        <input type="date" name="moving_date" id="moving_date" class="form-control"
                            value="{{ $data?->moving_date }}" placeholder="{{ __('Moving Date') }}" >
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="time">{{ __('Time') }}</label>
                        <select name="time" id="time" class="form-control" >
                            <option value=""  {{ !$data?->time ? 'selected' : '' }}>
                                {{ __('Select Time') }}</option>
                            <option value="Morning" {{ $data?->time === 'Morning' ? 'selected' : '' }}>
                                {{ __('Morning') }}</option>
                            <option value="Afternoon" {{ $data?->time === 'Afternoon' ? 'selected' : '' }}>
                                {{ __('Afternoon') }}</option>
                            <option value="Evening" {{ $data?->time === 'Evening' ? 'selected' : '' }}>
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
                                ($data->flexible_date ?? 0)
                                    ? 'checked'
                                    : '' }}
                                >
                            <label for="service_type_house" class="ms-2">Selected date is flexible</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="Office" id="service_type_office"
                                {{ (is_array(old('service_type')) && in_array('Office', old('service_type'))) ||
                                (isset($booking) && in_array('Office', explode(',', $booking->service_type))) ||
                                ($data->one_day_advance ?? 0)
                                    ? 'checked'
                                    : '' }}
                                >
                            <label for="service_type_office" class="ms-2">One day advance packing</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="service_type[]" value="Car" id="service_type_car"
                                {{ (is_array(old('service_type')) && in_array('Car', old('service_type'))) ||
                                (isset($booking) && in_array('Car', explode(',', $booking->service_type))) ||
                                ($data->shift_in_2_days ?? 0)
                                    ? 'checked'
                                    : '' }}
                                >
                            <label for="service_type_car" class="ms-2">Shifting in 2 days</label>
                        </div>

                    </div>
                </div>
            </div>
            <input type="hidden" value="{{  request()->company_id }}" name="company_id">
            <input type="hidden" value="{{  request()->booking_id }}" name="booking_id">

            <x-auth.input-button btn-class=" mt-3 mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />
        </x-auth.card>
        </x-auth.form>

</x-new-bookings>
