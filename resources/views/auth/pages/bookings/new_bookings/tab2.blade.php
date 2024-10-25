<x-new-bookings page-title="Tab 2" :company="$company">
    @php
        $currentTab = 2;
        $nextTab = 3;
    @endphp
    <x-auth.form form-action="{{ route('tab2s.store', ['company_id' => request()->company_id, 'tab' => $nextTab]) }}"
        enctype="">

        <h3 style="color: red;">{{ __('Shifting Date') }}</h3>

        <div class="row custom-inline-form">
            @if (auth()->check())
                <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
            @endif
            <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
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
                        <input type="checkbox" name="flexible_date" value="1" id="flexible_date"
                            {{ old('flexible_date', isset($booking) && $booking->flexible_date) ? 'checked' : '' }}>
                        <label for="flexible_date" class="ms-2">Selected date is flexible</label>
                    </div>

                    <div class="col-md-4 d-flex align-items-center">
                        <input type="checkbox" name="one_day_advance" value="1" id="one_day_advance"
                            {{ old('one_day_advance', isset($booking) && $booking->one_day_advance) ? 'checked' : '' }}>
                        <label for="one_day_advance" class="ms-2">One day advance packing</label>
                    </div>

                    <div class="col-md-4 d-flex align-items-center">
                        <input type="checkbox" name="shift_in_2_days" value="1" id="shift_in_2_days"
                            {{ old('shift_in_2_days', isset($booking) && $booking->shift_in_2_days) ? 'checked' : '' }}>
                        <label for="shift_in_2_days" class="ms-2">Shifting in 2 days</label>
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
