<x-new-bookings page-title="Tab 1" :company="$company">
    <x-auth.form form-action="{{ route('tab6s.update', ['id' => $data->id , 'company_id'=> request()->company_id]) }}" enctype="">
        @method('POST')
        @csrf

        <x-auth.card card-header="Additional Details">
            <x-slot:header-custom>
                <a href="#" class="btn btn-white m-2 text-black"
                    rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <div class="mb-3">
                <label>{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>

                <div class="form-check">
                    <input type="radio" name="special_items" id="special_items_yes" class="form-check-input"
                        value="yes" onclick="toggleDetails(true)"
                        {{ $data?->special_items === 'yes' ? 'checked' : '' }} >
                    <label for="special_items_yes" class="form-check-label">{{ __('Yes') }}</label>
                </div>
                <div class="form-check">
                    <input type="radio" name="special_items" id="special_items_no" class="form-check-input"
                        value="no" onclick="toggleDetails(false)"
                        {{ $data?->special_items === 'no' ? 'checked' : '' }} >
                    <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
                </div>
            </div>

            <div id="additional-details" class="mb-3"
                style="{{ $data?->special_items === 'yes' ? 'display: block;' : 'display: none;' }}">
                <label for="special_item_details">{{ __('If Yes, please specify here') }}</label>
                <textarea name="special_item_details" id="special_item_details" class="form-control"
                    placeholder="{{ __('Specify special items here') }}" rows="4" >{{ $data?->special_item_details ?? '' }}</textarea>
            </div>
            <input type="hidden" value="{{  request()->company_id }}" name="company_id">
            <input type="hidden" value="{{  request()->booking_id }}" name="booking_id">

            <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />
        </x-auth.card>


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
        </script>
</x-new-bookings>
