<x-new-bookings page-title="Tab 1" :company="$company">
    <x-auth.form form-action="{{ route('tab7s.update', ['id' => $data->id , 'company_id'=> request()->company_id]) }}" enctype="">
        @method('POST')
        @csrf
        <x-auth.card card-header="Additional Services">

            <div id="additional-services-wrapper">

                <div class="row mb-3 additional-service">
                    <div class="col" style="padding-top: 14px">
                        <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>

                        <select name="services[]" class="form-control" >
                            <option value="">{{ __('Select Service') }}</option>
                            <option value="furniture_removal_fitting"
                                {{ in_array('furniture_removal_fitting', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Remove and fitting of basic furniture') }}
                            </option>
                            <option value="ac_remove_only"
                                {{ in_array('ac_remove_only', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('AC remove only') }}
                            </option>
                            <option value="ac_fitting_only"
                                {{ in_array('ac_fitting_only', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('AC fitting only') }}
                            </option>
                            <option value="ac_remove_fitting"
                                {{ in_array('ac_remove_fitting', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('AC remove and fitting') }}
                            </option>
                            <option value="tv_remove"
                                {{ in_array('tv_remove', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('TV remove') }}
                            </option>
                            <option value="tv_fitting"
                                {{ in_array('tv_fitting', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('TV fitting') }}
                            </option>
                            <option value="tv_remove_fitting"
                                {{ in_array('tv_remove_fitting', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('TV remove and fitting') }}
                            </option>
                            <option value="fan_remove"
                                {{ in_array('fan_remove', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Fan remove') }}
                            </option>
                            <option value="fan_fitting"
                                {{ in_array('fan_fitting', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Fan fitting') }}
                            </option>
                            <option value="fan_remove_fitting"
                                {{ in_array('fan_remove_fitting', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Fan remove and fitting') }}
                            </option>
                            <option value="geaser_remove"
                                {{ in_array('geaser_remove', $data['services'] ?? []) ? 'selected' : '' }}>
                                {{ __('Geaser remove') }}
                            </option>
                        </select>
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <x-auth.input-field type="text" name="amounts" id="amounts[]" required=""
                            place="{{ __('Amount') }}" val="{{ implode(', ', $data->amounts ?? []) }}"
                            extraclasses="mb-3" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                        <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                            place="{{ __('Quantity') }}"
                            val="{{ implode(', ', $data->quantities ?? []) }}" extraclasses="mb-3"
                            />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                        <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                            place="{{ __('Note') }}" val="{{ implode(', ', $data->notes ?? []) }}"
                            extraclasses="mb-3" />
                    </div>
                    <div class="col-auto pt-5">
                        <button type="button" class="btn btn-success add-service-btn">+</button>
                    </div>
                </div>
            </div>



        <input type="hidden" value="{{  request()->company_id }}" name="company_id">
        <input type="hidden" value="{{  request()->booking_id }}" name="booking_id">

        <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />


</x-auth.card>
</x-auth.form>
</x-new-bookings>
