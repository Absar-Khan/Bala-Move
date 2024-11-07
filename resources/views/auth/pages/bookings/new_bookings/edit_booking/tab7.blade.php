<x-new-bookings page-title="Tab 7" :company="$company">
    <x-auth.form form-action="{{ route('tab7s.update', ['id' => $data->id , 'company_id'=> request()->company_id]) }}" enctype="">
        @method('POST')
        @csrf
        <x-auth.card card-header="Additional Services">

            <div id="additional-services-wrapper">
                @foreach ($data['services'] ?? [] as $index => $service)
                    <div class="row mb-3 additional-service">
                        <div class="col ">
                            <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>
                            <select name="services[]" class="form-control">
                                <option value="">{{ __('Select Service') }}</option>
                                <option value="furniture_removal_fitting"
                                    {{ $service == 'furniture_removal_fitting' ? 'selected' : '' }}>
                                    {{ __('Remove and fitting of basic furniture') }}
                                </option>
                                <option value="ac_remove_only" {{ $service == 'ac_remove_only' ? 'selected' : '' }}>
                                    {{ __('AC remove only') }}
                                </option>
                                <option value="ac_fitting_only" {{ $service == 'ac_fitting_only' ? 'selected' : '' }}>
                                    {{ __('AC fitting only') }}
                                </option>
                                <option value="ac_remove_fitting"
                                    {{ $service == 'ac_remove_fitting' ? 'selected' : '' }}>
                                    {{ __('AC remove and fitting') }}
                                </option>
                                <option value="tv_remove" {{ $service == 'tv_remove' ? 'selected' : '' }}>
                                    {{ __('TV remove') }}
                                </option>
                                <option value="tv_fitting" {{ $service == 'tv_fitting' ? 'selected' : '' }}>
                                    {{ __('TV fitting') }}
                                </option>
                                <option value="tv_remove_fitting"
                                    {{ $service == 'tv_remove_fitting' ? 'selected' : '' }}>
                                    {{ __('TV remove and fitting') }}
                                </option>
                                <option value="fan_remove" {{ $service == 'fan_remove' ? 'selected' : '' }}>
                                    {{ __('Fan remove') }}
                                </option>
                                <option value="fan_fitting" {{ $service == 'fan_fitting' ? 'selected' : '' }}>
                                    {{ __('Fan fitting') }}
                                </option>
                                <option value="fan_remove_fitting"
                                    {{ $service == 'fan_remove_fitting' ? 'selected' : '' }}>
                                    {{ __('Fan remove and fitting') }}
                                </option>
                                <option value="geaser_remove" {{ $service == 'geaser_remove' ? 'selected' : '' }}>
                                    {{ __('Geaser remove') }}
                                </option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                            <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
                                place="{{ __('Amount') }}" val="{{ $data->amounts[$index] ?? '' }}"
                                extraclasses="mb-3" />
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                            <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                                place="{{ __('Quantity') }}" val="{{ $data->quantities[$index] ?? '' }}"
                                extraclasses="mb-3" />
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                            <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                                place="{{ __('Note') }}" val="{{ $data->notes[$index] ?? '' }}"
                                extraclasses="mb-3" />
                        </div>
                        <div class="col-auto pt-3">
                            <button type="button" class="btn btn-success add-service-btn">+</button>
                        </div>
                    </div>
                @endforeach
            </div>


            <input type="hidden" value="{{ request()->company_id }}" name="company_id">
            <input type="hidden" value="{{ request()->booking_id }}" name="booking_id">

            <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />


        </x-auth.card>
    </x-auth.form>
</x-new-bookings>







{{-- <hr> --}}
{{-- <div class="row">
    <h3>Insurance Details</h3>
    <div class="col-5">
        <div><strong>Amount: {{ $data?->tab9->amount ?? 'No amount available' }}</strong></div>
        <div><strong>Premium: {{ $data?->tab9->premium ?? 'No premium available' }}</strong></div>
        <div><strong>Type: {{ $data?->tab9->type ?? 'No type available' }}</strong></div>
    </div>
</div> --}}
{{-- <hr> --}}
{{-- <div class="row">
    <h3>Shifting Date</h3>
    <div class="col-12 mb-3">
        <input type="radio" id="save_option" name="save_or_quote" value="save"
               {{ $data?->tab10->save_or_quote === 'save' ? 'checked' : '' }}>
        <label for="save_option">{{ __('Save') }}</label>

        <input type="radio" id="quote_option" name="save_or_quote" value="quote"
               {{ $data?->tab10->save_or_quote === 'quote' ? 'checked' : '' }}>
        <label for="quote_option">{{ __('Quote') }}</label>
    </div>

    <div id="quote_form" style="display: {{ $data?->tab10->save_or_quote === 'quote' ? 'block' : 'none' }};">
        <h4 style="color: red;">{{ __('Quote') }}</h4>
        <div class="row mb-3">
            <div class="col"><strong>{{ __('SR#') }}</strong></div>
            <div class="col"><strong>{{ __('Particular') }}</strong></div>
            <div class="col"><strong>{{ __('Unit') }}</strong></div>
            <div class="col"><strong>{{ __('Amount') }}</strong></div>
        </div>

        @foreach ($data?->tab10->particulars as $index => $particular)
            <div class="row mb-3">
                <div class="col">
                    <input type="text" class="form-control" value="{{ $index + 1 }}" readonly>
                </div>
                <div class="col">
                    <input type="text" class="form-control" name="particulars[]" placeholder="Particular" value="{{ $particular }}" disabled>
                </div>
                <div class="col">
                    <input type="text" class="form-control" name="units[]" placeholder="Unit" value="{{ $data?->tab10->units[$index] ?? '' }}" disabled>
                </div>
                <div class="col">
                    <input type="text" class="form-control" name="amounts[]" placeholder="Amount" value="{{ $data?->tab10->amounts[$index] ?? '' }}" disabled>
                </div>
            </div>
        @endforeach
    </div>
</div> --}}
