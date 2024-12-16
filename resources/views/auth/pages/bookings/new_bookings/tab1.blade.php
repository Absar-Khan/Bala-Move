<x-new-bookings page-title="Tab 1">

    <x-auth.form form-action="{{ route('bookings.store', ['company_id' => request()->company_id]) }}" enctype="">
        <h3 style="color: red;">{{ __('Basic Details') }}</h3>

        <div class="row">
            @if (auth()->check())
                <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
                <input type="hidden" value="{{ $booking?->id }}" name="booking_id">
            @endif

            <div class="col-md-6">
                <x-auth.input-field type="text" name="name" id="name" required=""
                    place="{{ __('Name') }}" val="{{ $booking?->name }}" extraclasses="mb-3"
                    label="{{ __('Name') }}" />
            </div>

            <div class="col-md-6">
                <x-auth.input-field type="number" name="mobile_number" id="mobile_number" required=""
                    place="{{ __('Mobile Number') }}" val="{{ $booking?->mobile_number }}" extraclasses="mb-3"
                    label="{{ __('Mobile Number') }}" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <x-auth.input-field type="number" name="whatsaap" id="whatsaap" required=""
                    place="{{ __('What’s App No') }}" val="{{ $booking?->whatsaap }}" extraclasses="mb-3"
                    label="{{ __('What’s App No') }}" />
            </div>
            <div class="col-md-6">
                <x-auth.input-field type="email" name="email" id="email" required=""
                    place="{{ __('Email') }}" val="{{ $booking?->email }}" extraclasses="mb-3"
                    label="{{ __('Email') }}" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <x-auth.input-field type="text" name="from" id="from" required=""
                    place="{{ __('From') }}" val="{{ $booking?->from }}" extraclasses="mb-3"
                    label="{{ __('From') }}" />
            </div>
            <div class="col-md-6">
                <x-auth.input-field type="text" name="to" id="to" required=""
                    place="{{ __('To') }}" val="{{ $booking?->to }}" extraclasses="mb-3"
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
                                {{ (is_array(old('service_type')) && in_array('House', old('service_type'))) || (isset($booking) && in_array('House', $booking->service_type)) ? 'checked' : '' }}>
                            <label for="service_type_house">House</label>
                        </div>
                        <div class="col-md-3">
                            <input type="checkbox" name="service_type[]" value="Office" id="service_type_office"
                                {{ (is_array(old('service_type')) && in_array('Office', old('service_type'))) || (isset($booking) && in_array('Office', $booking->service_type)) ? 'checked' : '' }}>
                            <label for="service_type_office">Office</label>
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" name="service_type[]" value="Car" id="service_type_car"
                                {{ (is_array(old('service_type')) && in_array('Car', old('service_type'))) || (isset($booking) && in_array('Car', $booking->service_type)) ? 'checked' : '' }}>
                            <label for="service_type_car">Car</label>
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" name="service_type[]" value="Bike" id="service_type_bike"
                                {{ (is_array(old('service_type')) && in_array('Bike', old('service_type'))) || (isset($booking) && in_array('Bike', $booking->service_type)) ? 'checked' : '' }}>
                            <label for="service_type_bike">Bike</label>
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" name="service_type[]" value="Storage" id="service_type_storage"
                                {{ (is_array(old('service_type')) && in_array('Storage', old('service_type'))) || (isset($booking) && in_array('Storage', $booking->service_type)) ? 'checked' : '' }}>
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

        <div class="d-flex justify-content-end">
            <!-- Next Button -->
            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
        </div>

    </x-auth.form>
</x-new-bookings>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mobileInput = document.getElementById('mobile_number');
        const whatsappInput = document.getElementById('whatsaap');
        mobileInput.addEventListener('input', function () {
            whatsappInput.value = mobileInput.value;
        });
    });
</script>
