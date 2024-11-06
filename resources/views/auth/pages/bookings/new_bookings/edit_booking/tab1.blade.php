<x-new-bookings page-title="Tab 1" :company="$company">

    <x-auth.form form-action="{{ route('bookings.update', ['id' => $data->id, 'company_id' => request()->company_id]) }}"
        enctype="">
        @method('POST')
        @csrf

        <x-auth.card card-header="Basic Details">
            @if (auth()->check())
                <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
            @endif

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="name" id="name" required place="{{ __('Name') }}"
                        val="{{ $data?->name }}" extraclasses="mb-3" label="{{ __('Name') }}" />
                </div>

                <div class="col-md-6">
                    <x-auth.input-field type="number" name="mobile_number" id="mobile_number" required
                        place="{{ __('Mobile Number') }}" val="{{ $data?->mobile_number }}" extraclasses="mb-3"
                        label="{{ __('Mobile Number') }}" />

                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="whatsaap" id="mobile" required=""
                        place="{{ __('What’s App No') }}" val="{{ $data?->whatsaap }}" extraclasses="mb-3"
                        label="{{ __('What’s App No') }}" />
                </div>
                <div class="col-md-6">
                    <x-auth.input-field type="email" name="email" id="shift_date" required=""
                        place="{{ __('Email') }}" val="{{ $data?->email }}" extraclasses="mb-3"
                        label="{{ __('Email') }}" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="from" id="from" required=""
                        place="{{ __('From') }}" val="{{ $data?->from }}" extraclasses="mb-3"
                        label="{{ __('From') }}" />
                </div>
                <div class="col-md-6">
                    <x-auth.input-field type="text" name="to" id="to" required=""
                        place="{{ __('To') }}" val="{{ $data?->to }}" extraclasses="mb-3"
                        label="{{ __('To') }}" />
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
                                        : '' }}>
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
                                        : '' }}>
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
                                        : '' }}>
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
                                        : '' }}>
                                <label for="service_type_bike">Bike</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="service_type[]" value="Storage" id="service_type_storage"
                                    {{ (is_array(old('service_type')) && in_array('Storage', old('service_type'))) ||
                                    (isset($booking) && in_array('Storage', explode(',', $booking->service_type))) ||
                                    (isset($data) &&
                                        (is_array($data->service_type)
                                            ? in_array('Storage', $data->service_type)
                                            : in_array('Storage', explode(',', $data->service_type))))
                                        ? 'checked'
                                        : '' }}>
                                <label for="service_type_storage">Storage</label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" value="{{ request()->booking_id }}" name="booking_id">
                    <input type="hidden" value="{{ request()->company_id }}" name="company_id">
                </div>
                @error('service_type')
                    <p class="text-danger text-xs mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            </div>
            <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit"
                btn-value="{{ __('Update') }}" />

        </x-auth.card>


        </div>
    </x-auth.form>

</x-new-bookings>
