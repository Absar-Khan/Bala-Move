<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@php
         $dates = App\Models\DiscountDate::where('company_id', request()->company_id)->first();
        $discount_dates = [];
    if ($dates && $dates->discount_date) {
        $discount_dates = explode(',', str_replace(['[', ']', '"'], '', $dates->discount_date));
    }
@endphp
<x-new-bookings page-title="Tab 2" :company="$company">
    <x-auth.form form-action="{{ route('tab2s.update', ['id' => $data->id, 'company_id' => request()->company_id]) }}"
        enctype="">
        @method('POST')
        @csrf

        <x-auth.card card-header="Shifting Date">


            <div class="row custom-inline-form">

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="moving_date">{{ __('Moving Date') }}</label>
                        <input type="text" name="moving_date" id="moving_date" class="form-control"
                            value="{{ $data?->moving_date }}" placeholder="{{ __('Moving Date') }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="time">{{ __('Time') }}</label>
                        <select name="time" id="time" class="form-control">
                            <option value="" {{ !$data?->time ? 'selected' : '' }}>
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
                            <input type="checkbox" name="flexible_date" value="1" id="flexible_date"
                                {{ $data?->flexible_date == 1 ? 'checked' : '' }}>
                            <label for="flexible_date" class="ms-2">Selected date is flexible</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="one_day_advance" value="1" id="one_day_advance"
                                {{ $data?->one_day_advance == 1 ? 'checked' : '' }}>
                            <label for="one_day_advance" class="ms-2">One day advance packing</label>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <input type="checkbox" name="shift_in_2_days" value="1" id="shift_in_2_days"
                                {{ $data?->shift_in_2_days == 1 ? 'checked' : '' }}>
                            <label for="shift_in_2_days" class="ms-2">Shifting in 2 days</label>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" value="{{ request()->company_id }}" name="company_id">
            <input type="hidden" value="{{ request()->booking_id }}" name="booking_id">

            <x-auth.input-button btn-class=" mt-3 mb-3 btn-primary" btn-type="submit"
                btn-value="{{ __('Update') }}" />
        </x-auth.card>
    </x-auth.form>

</x-new-bookings>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script>
    var discountDates = @json($discount_dates).map(function(date) {
        return new Date(date).toISOString().slice(0, 10);
    });

    flatpickr("#moving_date", {
        dateFormat: "Y-m-d",
        minDate: "today",
    });

    document.addEventListener("DOMContentLoaded", function() {
        const dateInput = document.getElementById('moving_date');

        flatpickr(dateInput, {
            enableTime: false,
            dateFormat: "Y-m-d",
            minDate: "today",
            defaultDate: dateInput.value || null
        });

        dateInput.focus();
    });
</script>

<style>
    @foreach ($discount_dates as $dt)
        span[aria-label="{{ \Carbon\Carbon::parse($dt)->format('F j, Y') }}"] {
            background-color: red;
        }
    @endforeach
</style>
