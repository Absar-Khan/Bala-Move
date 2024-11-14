<x-new-bookings page-title="WhatsApp Details">
    <div class="container my-4">
        <div class="row">
            <!-- Company Details Section -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Company & Job Details</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Company Name:</strong> {{ $data?->company->name }}</p>
                        <p><strong>Job No:</strong> {{ $data?->job_no }}</p>
                        <p><strong>Name:</strong> {{ $data?->name }}</p>
                        <p><strong>Phone Number:</strong> {{ $data?->mobile_number }}</p>
                        <p><strong>WhatsApp Number:</strong> {{ $data?->whatsaap }}</p>
                        <p><strong>Email:</strong> {{ $data?->email }}</p>
                        <p><strong>From:</strong> {{ $data?->from }}</p>
                        <p><strong>To:</strong> {{ $data?->to }}</p>
                        <p><strong>Moving Date:</strong> {{ $data?->tab2?->moving_date ?? 'No date set' }}</p>
                        <p><strong>Time:</strong> {{ $data?->tab2?->time ?? 'No time selected' }}</p>
                    </div>
                </div>
            </div>

            <!-- Service Type & Options Section -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Service & Options</h5>
                    </div>
                    <div class="card-body">
                        @if (is_array($data->service_type))
                            <p><strong>Service Type:</strong>
                                @foreach ($data->service_type as $service)
                                    {{ $service }}
                                    @if (!$loop->last)
                                        ,
                                    @endif
                                @endforeach
                            </p>
                        @endif

                        {{-- Display selected options --}}
                        @if ($data?->tab2?->flexible_date)
                            <p><strong>Selected date is flexible</strong></p>
                        @endif

                        @if ($data?->tab2?->one_day_advance)
                            <p><strong>One day advance packing</strong></p>
                        @endif

                        @if ($data?->tab2?->shift_in_2_days)
                            <p><strong>Shifting in 2 days</strong></p>
                        @endif

                        <p><strong>Discount:</strong> {{ $data->discount ?? 'No discount' }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($data->status) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Address Details Section -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Address Details</h5>
            </div>
            <div class="card-body">
                <!-- Full Address -->
                <div class="mb-3">
                    <strong>Full Address:</strong>
                    @if (is_array($data->tab4->full_address_from))
                        @foreach ($data->tab4->full_address_from as $fullAddress)
                            <p>{{ $fullAddress }}</p>
                        @endforeach
                    @else
                        @foreach (json_decode($data->tab4->full_address_from) as $fullAddress)
                            <p>{{ $fullAddress }}</p>
                        @endforeach
                    @endif
                </div>

                <!-- Size -->
                <div class="mb-3">
                    <strong>Size:</strong>
                    @if (is_array($data->tab4->size))
                        @foreach ($data->tab4->size as $size)
                            <p>{{ $size ?? 'Select Size' }}</p>
                        @endforeach
                    @else
                        @foreach (json_decode($data->tab4->size) as $size)
                            <p>{{ $size ?? 'Select Size' }}</p>
                        @endforeach
                    @endif
                </div>

                <!-- Floor -->
                <div class="mb-3">
                    <strong>Floor:</strong>
                    @if (is_array($data->tab4->floor_from))
                        @foreach ($data->tab4->floor_from as $floor)
                            <p>{{ $floor ?? 'N/A' }}</p>
                        @endforeach
                    @else
                        @foreach (json_decode($data->tab4->floor_from) as $floor)
                            <p>{{ $floor ?? 'N/A' }}</p>
                        @endforeach
                    @endif
                </div>

                <!-- Lift Available -->
                <div class="mb-3">
                    <strong>Lift Available:</strong>
                    @if (is_array($data->tab4->lift_from))
                        @foreach ($data->tab4->lift_from as $lift)
                            <p>{{ $lift ?? 'N/A' }}</p>
                        @endforeach
                    @else
                        @foreach (json_decode($data->tab4->lift_from) as $lift)
                            <p>{{ $lift ?? 'N/A' }}</p>
                        @endforeach
                    @endif
                </div>

                <!-- Distance from Vehicle to Stairs -->
                <div class="mb-3">
                    <strong>Distance from Vehicle to Stairs:</strong>
                    @if (is_array($data->tab4->distance_from))
                        @foreach ($data->tab4->distance_from as $distance)
                            <p>{{ $distance ?? 'N/A' }}</p>
                        @endforeach
                    @else
                        @foreach (json_decode($data->tab4->distance_from) as $distance)
                            <p>{{ $distance ?? 'N/A' }}</p>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Stops Section -->
        <div id="stops-wrapper">
            @foreach ($data->tab5->full_address_to as $index => $fullAddress)
                <div class="card mb-4">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0">Stop {{ $index + 1 }} Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row custom-inline-form">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="fw-bold">{{ __('Full Address') }}</label>
                                    <p>{{ $fullAddress }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="fw-bold">{{ __('Size') }}</label>
                                    <p>
                                        @php
                                            $size = is_array($data->tab5->size)
                                                ? $data->tab5->size[$index]
                                                : json_decode($data->tab5->size)[$index];
                                        @endphp
                                        {{ $size ?? __('N/A') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Floor Display -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="fw-bold">{{ __('Floor') }}</label>
                                    <p>
                                        @php
                                            $floor = is_array($data->tab5->floor_to)
                                                ? $data->tab5->floor_to[$index]
                                                : json_decode($data->tab5->floor_to)[$index];
                                        @endphp
                                        {{ $floor ?? __('N/A') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Lift Available Display -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="fw-bold">{{ __('Lift Available') }}</label>
                                    <p>
                                        @php
                                            $lift = is_array($data->tab5->lift_to)
                                                ? $data->tab5->lift_to[$index]
                                                : json_decode($data->tab5->lift_to)[$index];
                                        @endphp
                                        {{ $lift ?? __('N/A') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Distance from Vehicle to Stairs Display -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="fw-bold">{{ __('Distance from vehicle to stairs') }}</label>
                                    <p>
                                        @php
                                            $distance = is_array($data->tab5->distance_to)
                                                ? $data->tab5->distance_to[$index]
                                                : json_decode($data->tab5->distance_to)[$index];
                                        @endphp
                                        {{ $distance ?? __('N/A') }}
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>


        <div class="mt-3">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label
                        class="fw-bold">{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>

                    @php
                        $isSpecialItemsYes = $data->tab6->special_items === 'yes';
                        $isSpecialItemsNo = $data->tab6->special_items === 'no';
                    @endphp

                    @if ($isSpecialItemsYes)
                        <div class="form-check">
                            <input type="radio" name="special_items" id="special_items_yes" class="form-check-input"
                                value="yes" checked disabled>
                            <label for="special_items_yes" class="form-check-label">{{ __('Yes') }}</label>
                        </div>
                        <div id="additional-details" class="mb-3">
                            <label for="special_item_details"
                                class="fw-bold">{{ __('If Yes, please specify here') }}</label>
                            <textarea name="special_item_details" id="special_item_details" class="form-control"
                                placeholder="{{ __('Specify special items here') }}" rows="4" disabled>{{ $data->tab6->special_item_details ?? '' }}</textarea>
                        </div>
                    @elseif ($isSpecialItemsNo)
                        <div class="form-check">
                            <input type="radio" name="special_items" id="special_items_no" class="form-check-input"
                                value="no" checked disabled>
                            <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
                        </div>
                    @else
                        <div class="form-check">
                            <input type="radio" name="special_items" id="special_items_no" class="form-check-input"
                                value="no" disabled>
                            <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div id="additional-services-wrapper">
            @foreach ($data->tab7['services'] ?? [] as $index => $service)
                <div class="row mb-3 additional-service">
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>
                        <p>{{ __('Remove and fitting of basic furniture') }}
                            <!-- Replace this with logic to display the selected service name, if needed -->
                        </p>
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <p>{{ $data->tab7->amounts[$index] ?? __('N/A') }}</p> <!-- Displaying the amount -->
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                        <p>{{ $data->tab7->quantities[$index] ?? __('N/A') }}</p> <!-- Displaying the quantity -->
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                        <p>{{ $data->tab7->notes[$index] ?? __('N/A') }}</p> <!-- Displaying the note -->
                    </div>
                    <div class="col-auto pt-3">
                        <!-- Remove the button or keep it as needed -->
                        <!-- <button type="button" class="btn btn-success add-service-btn">+</button> -->
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Notes Section -->
        <div>
            <div class="mb-3">
                <label class="fw-bold" style="color: black;">{{ __('Note for Customer') }}</label>
                <p>{{ $data->tab8->note_for_customer ?? __('N/A') }}</p> <!-- Displaying the note for customer -->
            </div>

            <div>
                <label class="fw-bold" style="color: black;">{{ __('Note for Company') }}</label>
                <p>{{ $data->tab8->note_for_company ?? __('N/A') }}</p> <!-- Displaying the note for company -->
            </div>
        </div>


        <div class="row mb-3">
            <div class="col">
                <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                <p>{{ $data->tab9->amount ?? __('N/A') }}</p>
            </div>
            <div class="col">
                <label class="fw-bold" style="color: red;">{{ __('Premium') }}</label>
                <p>{{ $data->tab9->premium ?? __('N/A') }}</p>
            </div>
            <div class="col">
                <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                <p>{{ $data->tab9->type ?? __('N/A') }}</p>
            </div>
        </div>

        <div class="mb-3">
            <?php 
            $options = [
                'save' => __('Save'),
                'quote' => __('Quote'),
            ];
        
            foreach ($options as $value => $label):
                $isChecked = $data->tab10->save_or_quote === $value;
            ?>
                <?php if ($isChecked): ?>
                    <p><strong>{{ $label }}</strong></p>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        
        <div id="quote_form" style="display: {{ $data->tab10->save_or_quote === 'quote' ? 'block' : 'none' }};">
            <div class="row mb-3">
                <div class="col text-center">
                    <label><strong>{{ __('SR#') }}</strong></label>
                </div>
                <div class="col text-center">
                    <label><strong>{{ __('Particular') }}</strong></label>
                </div>
                <div class="col text-center">
                    <label><strong>{{ __('Unit') }}</strong></label>
                </div>
                <div class="col text-center">
                    <label><strong>{{ __('Amount') }}</strong></label>
                </div>
            </div>
        
            @foreach ($data->tab10->particulars as $index => $particular)
                <div class="row mb-3">
                    <div class="col text-center">
                        <p>{{ $index + 1 }}</p>
                    </div>
                    <div class="col text-center">
                        <p>{{ $particular }}</p>
                    </div>
                    <div class="col text-center">
                        <p>{{ $data->tab10->units[$index] ?? '' }}</p>
                    </div>
                    <div class="col text-center">
                        <p>{{ $data->tab10->amounts[$index] ?? '' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        

    </div>
</x-new-bookings>
