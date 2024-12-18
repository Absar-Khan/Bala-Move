
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
{{-- <style>
    .flatpickr-day.selected {
        background-color: red !important;
        color: white !important;
    }
    .flatpickr-day.today {
        background-color: white !important;
        color: black !important;
        border-color: black !important;
    }
    .flatpickr-day.today.selected {
        background-color: red !important;
        color: white !important;
    }
</style> --}}
<x-new-bookings page-title="Tab 2">
    @php
        $currentTab = 2;
        $nextTab = 3;
        $dates = App\Models\DiscountDate::where('company_id', request()->company_id)->first();
        $discount_dates = [];
    if ($dates && $dates->discount_date) {
        $discount_dates = explode(',', str_replace(['[', ']', '"'], '', $dates->discount_date));
    }
    @endphp

    <x-auth.form form-action="{{ route('tab2s.store') }}" enctype="">
        <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
        <input type="hidden" name="company_id" value="{{ request()->company_id }}">

        <h3 style="color: red;">{{ __('Shifting Date') }}</h3>

        <div class="row custom-inline-form">
            <div class="col-md-3">
                <div class="mb-3">
                    <label for="moving_date">{{ __('Moving Date') }}</label>
                    <input
                        type="date"
                        name="moving_date"
                        id="moving_date"
                        class="form-control datepicker"
                        placeholder="{{ __('Moving Date') }}"
                        {{-- value="{{ now()->format('Y-m-d') }}" --}}
                    >
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="time">{{ __('Time') }}</label>
                    <select name="time" id="time" class="form-control">
                        <option value="" disabled selected>{{ __('Select Time') }}</option>
                        <option value="Morning"{{$booking?->tab2?->time=='Morning'?'selected':''}}>{{ __('Morning') }}</option>
                        <option value="Afternoon"{{$booking?->tab2?->time=='Afternoon'?'selected':''}}>{{ __('Afternoon') }}</option>
                        <option value="Evening"{{$booking?->tab2?->time=='Evening'?'selected':''}}>{{ __('Evening') }}</option>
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
                            {{ $booking?->tab2?->flexible_date==1?'checked':'' }}>
                        <label for="flexible_date" class="ms-2">Selected date is flexible</label>
                    </div>

                    <div class="col-md-4 d-flex align-items-center">
                        <input type="checkbox" name="one_day_advance" value="1" id="one_day_advance"
                        {{ $booking?->tab2?->one_day_advance==1?'checked':'' }}>
                        <label for="one_day_advance" class="ms-2">One day advance packing</label>
                    </div>

                    <div class="col-md-4 d-flex align-items-center">
                        <input type="checkbox" name="shift_in_2_days" value="1" id="shift_in_2_days"
                        {{ $booking?->tab2?->shift_in_2_days==1?'checked':'' }}>
                        <label for="shift_in_2_days" class="ms-2">Shifting in 2 days</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '1','booking_id' => request()->booking_id]) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>

            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
        </div>
    </x-auth.form>
</x-new-bookings>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script>
    var discountDates = [];

        var dateStr = "December 17, 2024";
        var date = new Date(dateStr);
        date.setDate(date.getDate() + 1);

        discountDates.push(date.toISOString().slice(0, 10));
        var dateStr = "December 18, 2024";
        var date = new Date(dateStr);

        date.setDate(date.getDate() + 1);

        discountDates.push(date.toISOString().slice(0, 10));
        var dateStr = "December 19, 2024";
        var date = new Date(dateStr);

        date.setDate(date.getDate() + 1);

        discountDates.push(date.toISOString().slice(0, 10));

    flatpickr("#moving_date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        // disable: discountDates // Disable the discounted dates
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

     span[aria-label="{{\Carbon\Carbon::parse($dt)->format('F d, Y')}}"] {
            background-color: red;
        }
@endforeach
</style>


