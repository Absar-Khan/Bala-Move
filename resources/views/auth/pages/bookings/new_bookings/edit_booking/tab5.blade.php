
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
                                            <label for="full_address_to">{{ __('Full Address') }}</label>
                                            <input type="text" name="full_address_to[]"
                                                id="full_address_to_{{ $index }}" class="form-control"
                                                value="{{ $booking?->tab5?->full_address_to[0] }}" placeholder="{{ __('Full Address') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="size">{{ __('Size') }}</label>

                                            <select name="size[]" id="size" class="form-control">
                                                <option value="" {{ !$data->size ? 'selected' : '' }}>
                                                    {{ __('Select Size') }}
                                                </option>
                                                <option value="1BHK" {{$booking?->tab5?->size[0]=='1BHK'?'selected':''}}>{{ __('1BHK') }}></option>
                                                <option value="2BHK" {{$booking?->tab5?->size[0]=='2BHK'?'selected':''}}>{{ __('2BHK') }}></option>
                                                <option value="3BHK" {{$booking?->tab5?->size[0]=='3BHK'?'selected':''}}>{{ __('3BHK') }}></option>
                                                <option value="4BHK" {{$booking?->tab5?->size[0]=='4BHK'?'selected':''}}>{{ __('4BHK') }}></option>
                                                <option value="4BHK+" {{$booking?->tab5?->size[0]=='4BHK+'?'selected':''}}>{{ __('4BHK+') }}></option>
                                                <option value="N/A" {{$booking?->tab5?->size[0]=='N/A'?'selected':''}}>{{ __('N/A') }}></option>
                                            </select>
                                        </div>
                                    </div>


                                    <!-- Floor Dropdown -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="floor_to">{{ __('Floor') }}</label>
                                            <select name="floor_to[]" id="floor_to_{{ $index }}"
                                                class="form-control">
                                                <option value="" {{ $data?->floor_to[$index] ? 'selected' : '' }}>
                                                    Floor</option>
                                                @foreach (range(1, 50) as $floor)
                                                    <option value="{{ $floor }}"
                                                    {{$booking?->tab5?->floor_from[0]==$floor?'selected':''}}>
                                                        {{$booking?->tab5?->floor_from[0] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Lift Available Dropdown -->
                                    <div class="col-md-6">
                                        {{-- <div class="mb-3">
                                            <label for="lift_to">{{ __('Lift Available') }}</label>
                                            <select name="lift_to[]" id="lift_to_{{ $index }}"
                                                class="form-control">
                                                <option value="" {{ $data->lift_to[$index] ? 'selected' : '' }}>
                                                    No Lift</option>
                                                @foreach (['No Lift','All Items', 'Only Small Items', 'All item except all furniture', 'All item except 1 to 5 items', 'All item except 5 to 10 items'] as $liftOption)
                                                    <option value="{{ $liftOption }}"
                                                        {{ $data->lift_to[$index] === $liftOption ? 'selected' : '' }}>
                                                        {{ $liftOption }}</option>
                                                @endforeach
                                            </select>
                                        </div> --}}
                                        <div class="mb-3">
                                            <label for="lift">{{ __('Lift Available') }}</label>
                                            <select name="lift_to[]" id="lift_to" class="form-control" required>
                                                <option value="No Lift" {{$booking?->tab5?->lift_to[0]=='No Lift'?'selected':''}}>{{ __('No Lift') }}</option>
                                                <option value="All Items" {{$booking?->tab5?->lift_to[0]=='All Items'?'selected':''}}>{{ __('All Items') }}</option>
                                                <option value="Only Small Items" {{$booking?->tab5?->lift_to[0]=='Only Small Items'?'selected':''}}>{{ __('Only Small Items') }}</option>
                                                <option value="All item except all furniture" {{$booking?->tab5?->lift_to[0]=='All item except all furniture'?'selected':''}}>{{ __('All item except all furniture') }}
                                                </option>
                                                <option value="All item except 1 to 5 items" {{$booking?->tab5?->lift_to[0]=='All item except 1 to 5 items'?'selected':''}}>{{ __('All item except 1 to 5 items') }}
                                                </option>
                                                <option value="All item except 5 to 10 items" {{$booking?->tab5?->lift_to[0]=='All item except 5 to 10 items'?'selected':''}}>{{ __('All item except 5 to 10 items') }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Distance from Vehicle to Stairs Dropdown -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label
                                                for="distance_to">{{ __('Distance from vehicle to stairs') }}</label>
                                            <select name="distance_to[]" id="distance_to_{{ $index }}"
                                                class="form-control">
                                                <option value=""
                                                    {{ $data?->distance_to[$index] ? 'selected' : '' }}>
                                                    Very Close</option>
                                                @foreach (['50MT', '100MT', '100MT+'] as $distanceOption)
                                                    <option value="{{ $distanceOption }}"
                                                        {{ $data?->distance_to[$index] === $distanceOption ? 'selected' : '' }}>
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

                    <x-auth.input-button btn-class=" mt-3 mb-3 btn-primary" btn-type="submit"
                        btn-value="{{ __('Update') }}" />
                </x-auth.card>
            </x-auth.form>
        </x-new-bookings>
