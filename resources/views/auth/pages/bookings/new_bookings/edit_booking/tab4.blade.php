<x-new-bookings
    page-title="Tab 1
<x-auth.form form-action="{{ route('tab4s.update', ['id' => $data->id, 'company_id' => request()->company_id]) }}"
    enctype="">
    @method('POST')
    @csrf
    <x-auth.card card-header="From">


        <div id="stops-wrapper">
            @foreach (json_decode($data->full_address_from) as $index => $fullAddress)
                <div class="stop-section">
                    <div class="row custom-inline-form">


                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_address_from">{{ __('Full Address') }}</label>
                                <input type="text" name="full_address_from[]"
                                    id="full_address_from_{{ $index }}" class="form-control"
                                    value="{{ $fullAddress }}" placeholder="{{ __('Full Address') }}">
                            </div>
                        </div>

                        <!-- Size Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="size">{{ __('Size') }}</label>
                                <select name="size[]" id="size_{{ $index }}" class="form-control">
                                    <option value="" {{ !json_decode($data->size)[$index] ? 'selected' : '' }}>
                                        {{ __('Select Size') }}
                                    </option>
                                    @foreach (['1BHK', '2BHK', '3BHK', '4BHK', '4BHK+'] as $size)
                                        <option value="{{ $size }}"
                                            {{ json_decode($data->size)[$index] == $size ? 'selected' : '' }}>
                                            {{ $size }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Floor Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="floor_from">{{ __('Floor') }}</label>
                                <select name="floor_from[]" id="floor_from_{{ $index }}" class="form-control">
                                    <option value=""
                                        {{ is_null(json_decode($data->floor_from)[$index]) ? 'selected' : '' }}>Floor
                                    </option>
                                    @foreach (range(1, 50) as $floor)
                                        <option value="{{ $floor }}"
                                            {{ $floor == json_decode($data->floor_from)[$index] ? 'selected' : '' }}>
                                            {{ $floor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Lift Available Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lift_from">{{ __('Lift Available') }}</label>
                                <select name="lift_from[]" id="lift_from_{{ $index }}" class="form-control">
                                    <option value=""
                                        {{ is_null(json_decode($data->lift_from)[$index]) ? 'selected' : '' }}>No Lift
                                    </option>
                                    @foreach (['All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
                                        <option value="{{ $liftOption }}"
                                            {{ json_decode($data->lift_from)[$index] === $liftOption ? 'selected' : '' }}>
                                            {{ $liftOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Distance from Vehicle to Stairs Dropdown -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="distance_from">{{ __('Distance from vehicle to stairs') }}</label>
                                <select name="distance_from[]" id="distance_from_{{ $index }}"
                                    class="form-control">
                                    <option value=""
                                        {{ is_null(json_decode($data->distance_from)[$index]) ? 'selected' : '' }}>Very
                                        Close</option>
                                    @foreach (['50MT', '100MT', '100MT+'] as $distanceOption)
                                        <option value="{{ $distanceOption }}"
                                            {{ json_decode($data->distance_from)[$index] === $distanceOption ? 'selected' : '' }}>
                                            {{ $distanceOption }}</option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <br>
            @endforeach
        </div>
        <input type="hidden" value="{{ request()->company_id }}" name="company_id">
        <input type="hidden" value="{{ request()->booking_id }}" name="booking_id">

        <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />
    </x-auth.card>


    </x-auth.form>
</x-new-bookings>
