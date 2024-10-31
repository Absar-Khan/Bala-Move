
<x-new-bookings page-title="Tab 1" :company="$company">

    <x-auth.form form-action="{{ route('tab5s.update',['id' => $data->id , 'company_id'=> request()->company_id])  }}" enctype="">
        @csrf
        @method('POST')@dd(request()->booking_id)
        <x-auth.card card-header="To">
            <x-slot:header-custom>
                <a href="#" class="btn btn-white m-2 text-black"
                    rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
            </x-slot>
            <div id="stops-wrapper">
                <div class="stop-section">
                    <div class="row custom-inline-form">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="moving_date">{{ __('Full Address') }}</label>
                                <input type="text" name="full_address_to" id="moving_date" class="form-control"
                                    value="{{ $data?->full_address_to }}"
                                    placeholder="{{ __('Full Address') }}" >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size">{{ __('Size') }}</label>
                                <select name="size[]" id="size" class="form-control" >
                                    <option value=""  {{ !$data?->tab4?->size ? 'selected' : '' }}>
                                        {{ __('Select Size') }}</option>
                                    <option value="1BHK" {{ $data?->tab4?->size === '1BHK' ? 'selected' : '' }}>
                                        {{ __('1BHK') }}</option>
                                    <option value="2BHK" {{ $data?->tab4?->size === '2BHK' ? 'selected' : '' }}>
                                        {{ __('2BHK') }}</option>
                                    <option value="3BHK" {{ $data?->tab4?->size === '3BHK' ? 'selected' : '' }}>
                                        {{ __('3BHK') }}</option>
                                    <option value="4BHK" {{ $data?->tab4?->size === '4BHK' ? 'selected' : '' }}>
                                        {{ __('4BHK') }}</option>
                                    <option value="4BHK+" {{ $data?->tab4?->size === '4BHK+' ? 'selected' : '' }}>
                                        {{ __('4BHK+') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row custom-inline-form">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="floor">{{ __('Floor') }}</label>
                                <select name="floor[]" id="floor" class="form-control" >
                                    <option value=""
                                        {{ is_null($data?->floor_to) ? 'selected' : '' }}>{{ __('Floor') }}
                                    </option>
                                    @foreach (range(1, 50) as $floor)
                                        <option value="{{ $floor }}"
                                            {{ $floor == $data?->floor_to ? 'selected' : '' }}>
                                            {{ $floor }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lift">{{ __('Lift Available') }}</label>
                                <select name="lift[]" id="lift" class="form-control" >
                                    <option value=""
                                        {{ is_null($data?->lift_to) ? 'selected' : '' }}>{{ __('No Lift') }}
                                    </option>
                                    <option value="All Items"
                                        {{ $data?->lift_to === 'All Items' ? 'selected' : '' }}>
                                        {{ __('All Items') }}</option>
                                    <option value="Only Small Items"
                                        {{ $data?->lift_to === 'Only Small Items' ? 'selected' : '' }}>
                                        {{ __('Only Small Items') }}</option>
                                    <option value="All item except all furniture"
                                        {{ $data?->lift_to === 'All item except all furniture' ? 'selected' : '' }}>
                                        {{ __('All item except all furniture') }}</option>
                                    <option value="All item except 1 to 5 items"
                                        {{ $data?->lift_to === 'All item except 1 to 5 items' ? 'selected' : '' }}>
                                        {{ __('All item except 1 to 5 items') }}</option>
                                    <option value="All item except 5 to 10 items"
                                        {{ $data?->lift_to === 'All item except 5 to 10 items' ? 'selected' : '' }}>
                                        {{ __('All item except 5 to 10 items') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row custom-inline-form">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance[]" id="distance" class="form-control" >
                                    <option value=""
                                        {{ is_null($data?->distance_to) ? 'selected' : '' }}>
                                        {{ __('Very Close') }}</option>
                                    <option value="50MT"
                                        {{ $data?->distance_to === '50MT' ? 'selected' : '' }}>
                                        {{ __('50MT') }}</option>
                                    <option value="100MT"
                                        {{ $data?->distance_to === '100MT' ? 'selected' : '' }}>
                                        {{ __('100MT') }}</option>
                                    <option value="100MT+"
                                        {{ $data?->distance_to === '100MT+' ? 'selected' : '' }}>
                                        {{ __('100MT+') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" value="{{  request()->company_id }}" name="company_id">

            <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />
        </x-auth.card>
        </x-auth.form>
</x-new-bookings>
