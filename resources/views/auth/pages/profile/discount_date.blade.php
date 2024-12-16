
<style>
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
</style>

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
                    {{-- value="{{ old('discount_date', $date->discount_date ?? '') }}" --}}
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
    flatpickr("#discountDate", {
        dateFormat: "Y-m-d",
        disableMobile: "true",
        minDate: "today",
        mode:'multiple'
    });
</script>
