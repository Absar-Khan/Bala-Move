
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
@php
       $dates = App\Models\DiscountDate::where('company_id', auth()->user()->company->id)->first();
        $discount_dates = [];
    if ($dates && $dates->discount_date) {
        $discount_dates = explode(',', str_replace(['[', ']', '"'], '', $dates->discount_date));
    }
@endphp
<x-my-profile title="Set Discount Date" sub-title="Set Discount Date">
    <x-auth.card card-header="Set Discount Date" header-button="true">
        <x-auth.form form-action="{{ route('discountdates.store') }}" enctype="true">
            <div class="mb-3">
                <input type="hidden" name="company_id" value="{{ auth()->user()->company->id }}">
                <label for="discountDate" class="form-label">Set Discount Date</label>
                <input
                    type="date"
                    id="discountDate"
                    class="form-control datepicker"
                    name="discount_date[]"
                    placeholder="Enter Discount Date"
                    multiple
                />
            </div>
            <div>
                <x-auth.input-button
                    btn-class="btn btn-primary w-100 mb-3 mt-2"
                    btn-type="submit"
                    btn-value="{{ __('Save') }}"
                />
            </div>
        </x-auth.form>
    </x-auth.card>
</x-my-profile>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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

    flatpickr("#discountDate", {
        dateFormat: "Y-m-d",
        mode:'multiple',
        minDate: "today",
        // disable: discountDates // Disable the discounted dates
    });
    document.addEventListener("DOMContentLoaded", function() {
const dateInput = document.getElementById('discountDate');

flatpickr(dateInput, {
    enableTime: false,
    mode:'multiple',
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
