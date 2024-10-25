<x-new-bookings page-title="Tab 6" :company="$company">
    @php
        $currentTab = 6;
        $nextTab = 7;
    @endphp

    <x-auth.form form-action="{{ route('tab6s.store', ['company_id' => request()->company_id, 'tab' => $nextTab]) }}"
        enctype="">

        <h3 style="color: red;">{{ __('Additional Details') }}</h3>


        <div class="mb-3">
            @if (auth()->check())
                <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
            @endif
            <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
            <label>{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>


            <div class="form-check">
                <input type="radio" name="special_items" id="special_items_yes" class="form-check-input"
                    value="yes" onclick="toggleDetails(true)">
                <label for="special_items_yes" class="form-check-label">{{ __('Yes') }}</label>
            </div>
            <div class="form-check">
                <input type="radio" name="special_items" id="special_items_no" class="form-check-input" value="no"
                    onclick="toggleDetails(false)">
                <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
            </div>
        </div>

        <div id="additional-details" class="mb-3" style="display: none;">
            <label for="special_item_details">{{ __('If Yes, please specify here') }}</label>
            <textarea name="special_item_details" id="special_item_details" class="form-control"
                placeholder="{{ __('Specify special items here') }}" rows="4"></textarea>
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

    <script>
        function toggleDetails(show) {
            var additionalDetails = document.getElementById('additional-details');
            if (show) {
                additionalDetails.style.display = 'block'; // Show the textarea when "Yes" is clicked
            } else {
                additionalDetails.style.display = 'none'; // Hide the textarea when "No" is clicked
            }
        }
    </script>
</x-new-bookings>
