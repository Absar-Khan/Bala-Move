<x-new-bookings page-title="Tab 6">


    <x-auth.form form-action="{{ route('tab6s.store') }}" enctype="">

        <h3 style="color: red;">{{ __('Additional Details') }}</h3>

        <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
        <input type="hidden" name="company_id" value="{{ request()->company_id }}">
        <div class="mb-3">
            <label>{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>


            <div class="form-check">
                <input type="radio" name="special_items" id="special_items_yes" class="form-check-input"
                    value="yes" onclick="toggleDetails(true)" {{$booking?->tab6?->special_items=='yes'?'checked':''}}>

                <label for="special_items_yes" class="form-check-label">{{ __('Yes') }}</label>
            </div>
            <div class="form-check">
                <input type="radio" name="special_items" id="special_items_no" class="form-check-input" value="no"
                    onclick="toggleDetails(false)" {{$booking?->tab6?->special_items=='no'?'checked':''}}>
                <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
            </div>
        </div>
        <div id="additional-details" class="mb-3" style="display: none;">
            <label for="special_item_details">{{ __('If Yes, please specify here') }}</label>
            <textarea name="special_item_details" id="special_item_details" class="form-control"
                placeholder="{{ __('Specify special items here') }}" rows="4">{{$booking?->tab6?->special_item_details}}</textarea>
        </div>


        <div class="d-flex justify-content-end">

            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '5','booking_id' => request()->booking_id]) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>

            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />

        </div>

    </x-auth.form>
    <script>
        function toggleDetails(show) {
            var additionalDetails = document.getElementById('additional-details');
            if (show) {
                additionalDetails.style.display = 'block';
            } else {
                additionalDetails.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            var specialItemsYes = document.getElementById('special_items_yes');
            if (specialItemsYes.checked) {
                toggleDetails(true);
            }
        });
    </script>
</x-new-bookings>
