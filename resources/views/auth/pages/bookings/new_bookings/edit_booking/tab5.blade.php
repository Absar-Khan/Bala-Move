
        <x-new-bookings page-title="Tab 5">
            <x-auth.form
                form-action="{{ route('tab5s.update', ['id' => $data->id, 'company_id' => request()->company_id]) }}"
                enctype="">
                @csrf
                @method('POST')
                <x-auth.card card-header="To">
                    <div id="stops-wrapper">
                        @foreach ($data?->full_address_to as $index => $fullAddress)
                            <div class="stop-section">
                                <div class="row custom-inline-form">


                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="full_address_from">{{ __('Full Address') }}</label>
                                            <input type="text" name="full_address_to[]"
                                                id="full_address_to_{{ $index }}" class="form-control"
                                                value="{{ $fullAddress }}" placeholder="{{ __('Full Address') }}">
                                        </div>
                                    </div>

                                    <!-- Size Dropdown -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="size">{{ __('Size') }}</label>
                                            <select name="size[]" id="size_{{ $index }}" class="form-control">
                                                <option value="" {{ $data?->size[$index] ? 'selected' : '' }}>
                                                    {{ __('Select Size') }}
                                                </option>
                                                @foreach (['1BHK', '2BHK', '3BHK', '4BHK', '4BHK+','N/A'] as $size)
                                                    <option value="{{ $size }}"
                                                        {{ $data?->size[$index] == $size ? 'selected' : '' }}>
                                                        {{ $size }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Floor Dropdown -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="floor_from">{{ __('Floor') }}</label>
                                            <select name="floor_to[]" id="floor_to_{{ $index }}" class="form-control">
                                                <option value=""
                                                    {{ is_null(($data?->floor_to)[$index]) ? 'selected' : '' }}>Floor
                                                </option>
                                                @foreach (range(1, 50) as $floor)
                                                    <option value="{{ $floor }}"
                                                        {{ $floor == ($data?->floor_to)[$index] ? 'selected' : '' }}>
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
                                            <select name="lift_to[]" id="lift_to_{{ $index }}" class="form-control">
                                                <option value=""
                                                    {{ is_null(($data?->lift_to)[$index]) ? 'selected' : '' }}>No Lift
                                                </option>
                                                @foreach (['All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
                                                    <option value="{{ $liftOption }}"
                                                        {{ ($data?->lift_to)[$index] === $liftOption ? 'selected' : '' }}>
                                                        {{ $liftOption }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Distance from Vehicle to Stairs Dropdown -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="distance_from">{{ __('Distance from vehicle to stairs') }}</label>
                                            <select name="distance_to[]" id="distance_to_{{ $index }}"
                                                class="form-control">
                                                <option value=""
                                                    {{ is_null(($data?->distance_to)[$index]) ? 'selected' : '' }}>Very
                                                    Close</option>
                                                @foreach (['50MT', '100MT', '100MT+'] as $distanceOption)
                                                    <option value="{{ $distanceOption }}"
                                                        {{($data?->distance_to)[$index] === $distanceOption ? 'selected' : '' }}>
                                                        {{ $distanceOption }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            @if ($loop->iteration == 2 && ($data?->note[$index] ?? false))
                                            <label for="">Note</label>
                                            <input type="text" name="note" class="form-control" value="{{$data?->note}}">
                                            @endif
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

                    <x-auth.input-button btn-class=" mt-3 mb-3 btn-primary" btn-type="submit"
                        btn-value="{{ __('Update') }}" />
                </x-auth.card>
            </x-auth.form>
        </x-new-bookings>
