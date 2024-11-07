<x-new-bookings page-title="Tab 9" :company="$company">
    <x-auth.form form-action="{{ route('tab9s.update', ['id' => $data->id , 'company_id'=> request()->company_id]) }}" enctype="">
        @method('POST')
        @csrf

        <x-auth.card card-header="Insurance Details">

            <div id="additional-services-wrapper">

                <div class="row mb-3 additional-service">

                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <x-auth.input-field type="number" name="amount" id="amount[]" required=""
                            place="{{ __('Amount') }}" val="{{ $data->amount }}" extraclasses="mb-3"
                            />
                    </div>
                    <div class="col">
                        <label class="fw-bold"
                            style="color: red;">{{ __('
                                                                        Premium') }}</label>
                        <x-auth.input-field type="number" name="premium" id="premium[]" required=""
                            place="{{ __('Premium') }}" val="{{ $data->premium }}" extraclasses="mb-3"
                            />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                        <x-auth.input-field type="text" name="type" id="type[]" required=""
                            place="{{ __('Type') }}" val="{{ $data->type }}" extraclasses="mb-3"
                            />
                    </div>

                </div>
            </div>

        <input type="hidden" value="{{  request()->company_id }}" name="company_id">
        <input type="hidden" value="{{  request()->booking_id }}" name="booking_id">

        <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />


</x-auth.card>
</x-auth.form>
</x-new-bookings>
