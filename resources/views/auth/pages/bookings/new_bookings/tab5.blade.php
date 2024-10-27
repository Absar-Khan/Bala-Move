<x-new-bookings page-title="Tab 5" :company="$company">
    <x-auth.form form-action="{{ route('tab5s.store') }}" enctype="">

        <h3 style="color: red;">{{ __('To') }}</h3>

        <div id="stops-wrapper">
            <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
            <input type="hidden" name="company_id" value="{{ request()->company_id }}">

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="">Full Address</label><span class="text-danger">*</span>
                        <input type="text" class="form-control" placeholder="Full Address" name="full_address_to"
                            id="full_address_to"
                            value="{{ old('full_address_to') ?? ($booking->full_address_to ?? '') }}" required>
                        @error('full_address_to')
                            <p class="text-danger text-xs mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="">Size</label><span class="text-danger">*</span>
                        <select id="" class="form-control" name="size_from">
                            <option value="">Select Size</option>
                            @foreach ($sizes as $item)
                                <option value="{{ $item->size }}"
                                    {{ $booking->size_from == $item->size ? 'selected' : '' }}>
                                    {{ $item->size }}
                                </option>
                            @endforeach
                        </select>
                        @error('size_from')
                            <p class="text-danger text-xs mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="">Floor</label><span class="text-danger">*</span>
                        <select name="floor_to" id="floor_to" class="form-control" required>
                            @for ($i = 1; $i <= 50; $i++)
                                <option value="{{ $i }}" {{ $booking->floor_to == $i ? 'selected' : '' }}>
                                    {{ $i }}</option>
                            @endfor
                        </select>

                        @error('floor_to')
                            <p class="text-danger text-xs mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="">Lift Available</label><span class="text-danger">*</span>
                        <select name="lift_to" id="" class="form-control">
                            <option value="No Lift" {{ $booking->lift_to == 'No Lift' ? 'selected' : '' }}>No Lift
                            </option>
                            <option value="All Items" {{ $booking->lift_to == 'All Items' ? 'selected' : '' }}>All
                                Items</option>
                            <option value="Only Small Items"
                                {{ $booking->lift_to == 'Only Small Items' ? 'selected' : '' }}>Only Small Items
                            </option>
                            <option value="All items except all furniture"
                                {{ $booking->lift_to == 'All items except all furniture' ? 'selected' : '' }}>All items
                                except all furniture</option>
                            <option value="All items except 1 to 5 items"
                                {{ $booking->lift_to == 'All items except 1 to 5 items' ? 'selected' : '' }}>All items
                                except 1 to 5 items</option>
                            <option value="All items except 5 to 10 items"
                                {{ $booking->lift_to == 'All items except 5 to 10 items' ? 'selected' : '' }}>All items
                                except 5 to 10 items</option>
                        </select>
                        @error('lift_to')
                            <p class="text-danger text-xs mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="">Distance from vehicle to stairs</label><span class="text-danger">*</span>
                        <select name="distance_to" id="" class="form-control">
                            <option value="Very close" {{ $booking->distance_to == 'Very close' ? 'selected' : '' }}>
                                Very close</option>
                            <option value="50 Mt" {{ $booking->distance_to == '50 Mt' ? 'selected' : '' }}>50 Mt
                            </option>
                            <option value="100 Mt" {{ $booking->distance_to == '100 Mt' ? 'selected' : '' }}>100 Mt
                            </option>
                            <option value="100 Mt+" {{ $booking->distance_to == '100 Mt+' ? 'selected' : '' }}>100 Mt+
                            </option>
                        </select>
                        @error('distance_to')
                            <p class="text-danger text-xs mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <a class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#collapseExample-1"
                        aria-expanded="true" aria-controls="collapseExample-1">
                        Add Stop
                    </a>
                </div>
            </div>
            <div class="collapse" id="collapseExample-1">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="">Full Address</label>
                            <input type="text" class="form-control" placeholder="Address"
                                name="full_address_to_add_stop" id=""
                                value="{{ old('full_address_to_add_stop') ?? ($booking->full_address_to_add_stop ?? 'null') }}">
                            @error('full_address_to_add_stop')
                                <p class="text-danger text-xs mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="">Lift Available</label>
                            <select name="lift_to_add_stop" id="" class="form-control">
                                <option value="No Lift"
                                    {{ $booking->lift_to_add_stop == 'No Lift' ? 'selected' : '' }}>No Lift</option>
                                <option value="All Items"
                                    {{ $booking->lift_to_add_stop == 'All Items' ? 'selected' : '' }}>All Items
                                </option>
                                <option value="Only Small Items"
                                    {{ $booking->lift_to_add_stop == 'Only Small Items' ? 'selected' : '' }}>Only Small
                                    Items</option>
                                <option value="All items except all furniture"
                                    {{ $booking->lift_to_add_stop == 'All items except all furniture' ? 'selected' : '' }}>
                                    All items except all furniture</option>
                                <option value="All items except 1 to 5 items"
                                    {{ $booking->lift_to_add_stop == 'All items except 1 to 5 items' ? 'selected' : '' }}>
                                    All items except 1 to 5 items</option>
                                <option value="All items except 5 to 10 items"
                                    {{ $booking->lift_to_add_stop == 'All items except 5 to 10 items' ? 'selected' : '' }}>
                                    All items except 5 to 10 items</option>
                            </select>
                            @error('lift_to_add_stop')
                                <p class="text-danger text-xs mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="">Floor</label>
                            <select name="floor_to_add_stop" id="floor_from" class="form-control">
                                @for ($i = 1; $i <= 50; $i++)
                                    <option value="{{ $i }}"
                                        {{ $booking->floor_to_add_stop == $i ? 'selected' : '' }}>
                                        {{ $i }}</option>
                                @endfor
                            </select>

                            @error('floor_to_add_stop')
                                <p class="text-danger text-xs mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="">Notes</label>
                            <textarea class="form-control" placeholder="Describe information about person or goods" name="notes_to_add_stop"
                                id="" aria-label="" aria-describedby="">{{ old('notes_to_add_stop') ?? $booking->notes_to_add_stop }}</textarea>

                            @error('notes_from_to_stop')
                                <p class="text-danger text-xs mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '4']) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>

            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
        </div>

    </x-auth.form>


    <script>
        document.getElementById('add-stop').addEventListener('click', function() {

            let stopsWrapper = document.getElementById('stops-wrapper');
            let newStop = stopsWrapper.querySelector('.stop-section').cloneNode(true);
            stopsWrapper.appendChild(newStop);
        });
    </script>
</x-new-bookings>
