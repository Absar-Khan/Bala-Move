<style>
    .btn {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Custom styling for checked checkboxes */
    .form-check-input:checked {
        background-color: #007bff;
        /* Blue background for checked state */
        border-color: #007bff;
        /* Blue border for checked state */
    }

    /* Optional: Change the hover state color */
    .form-check-input:hover {
        border-color: #0056b3;
        /* Darker blue on hover */
    }
</style>
@php
    use App\Constants\Constants;
@endphp
<x-new-bookings page-title="Preview">

    <x-auth.form form-action="{{ route('booking.success') }}" enctype="">

        <h6 style="color: red;" class="mb-4 text-center">{{ __('Kindly Review Your Booking Details') }}</h6>
        {{-- ====================================== Tab 1 ================================= --}}

        <x-auth.card card-header="Basic Details" class="mt-2">
            <x-slot:header-custom>
                <a href="{{ route('bookings.edit', ['id' => $data->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                    class="btn btn-danger text-white m-2" rel="noopener noreferrer">
                    <i class="align-middle me-1 fas fa-edit"></i> Edit
                </a>
            </x-slot>

            <!-- Basic Details Section -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <h6 class="fw-bold">{{ __('Name') }}</h6>
                    <p>{{ $data?->name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold">{{ __('Mobile Number') }}</h6>
                    <p>{{ $data?->mobile_number ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Additional Contact Details Section -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <h6 class="fw-bold">{{ __('WhatsApp No') }}</h6>
                    <p>{{ $data?->whatsaap ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold">{{ __('Email') }}</h6>
                    <p>{{ $data?->email ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Location Section -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <h6 class="fw-bold">{{ __('From') }}</h6>
                    <p>{{ $data?->from ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold">{{ __('To') }}</h6>
                    <p>{{ $data?->to ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Service Type Section -->
            <div class="mb-3">
                <h6 class="fw-bold">{{ __('Service Type') }} <span class="text-danger">*</span></h6>
                <div class="row mt-3">
                    <?php
            $serviceTypes = ['House', 'Office', 'Car', 'Bike', 'Storage'];

            foreach ($serviceTypes as $serviceType):
                $isChecked = (is_array(old('service_type')) && in_array($serviceType, old('service_type'))) ||
                             (isset($booking) && in_array($serviceType, explode(',', $data->service_type))) ||
                             (isset($data) &&
                                (is_array($data->service_type)
                                    ? in_array($serviceType, $data->service_type)
                                    : in_array($serviceType, explode(',', $data->service_type))));
            ?>
                    <?php if ($isChecked): ?>
                    <div class="col-md-3 d-flex align-items-center mb-2">
                        <input type="checkbox" class="form-check-input me-2" checked disabled>
                        <label class="form-check-label">{{ $serviceType }}</label>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </x-auth.card>



        {{-- ====================================== Tab 2 ================================= --}}

        <div class="mt-3">
            <x-auth.card card-header="Shifting Date ">

                <x-slot:header-custom>
                    <a href="{{ route('tab2s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>



                <div class="row custom-inline-form">

                    <div class="col-md-6">
                        <h6 class="fw-bold">{{ __('Moving Date') }}</h6>
                        <p>{{ $data?->tab2?->moving_date ?? __('No date set') }}</p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold">{{ __('Time') }}</h6>
                        <p>{{ $data?->tab2?->time ?? __('No time selected') }}</p>
                    </div>

                </div>

                <div class="col-md-12 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center"
                        style="color: #FB6946; border: dotted; padding: 22px; white-space: nowrap;">
                        Upto 25% Off on Red Marked Dates
                    </div>

                    <div id="service_type" class="ms-3">
                        <div class="row">
                            <?php
                    // Define the service options
                    $serviceOptions = [
                        'House' => [
                            'label' => 'Selected date is flexible',
                            'checked' => (is_array(old('service_type')) && in_array('House', old('service_type'))) ||
                                        (isset($booking) && in_array('House', explode(',', $data->service_type))) ||
                                        ($data?->tab2?->flexible_date ?? 0)
                        ],
                        'Office' => [
                            'label' => 'One day advance packing',
                            'checked' => (is_array(old('service_type')) && in_array('Office', old('service_type'))) ||
                                        (isset($booking) && in_array('Office', explode(',', $data->service_type))) ||
                                        ($data?->tab2?->one_day_advance ?? 0)
                        ],
                        'Car' => [
                            'label' => 'Shifting in 2 days',
                            'checked' => (is_array(old('service_type')) && in_array('Car', old('service_type'))) ||
                                        (isset($booking) && in_array('Car', explode(',', $data->service_type))) ||
                                        ($data?->tab2?->shift_in_2_days ?? 0)
                        ],
                    ];

                    // Loop through the service options
                    foreach ($serviceOptions as $value => $option):
                        if ($option['checked']): // Only show checked options
                    ?>
                            <div class="col-md-4 d-flex align-items-center mb-2">
                                <div class="form-check">
                                    <input type="checkbox" name="service_type[]" value="<?= $value ?>"
                                        id="service_type_<?= strtolower($value) ?>" class="form-check-input" checked
                                        disabled>
                                    <label for="service_type_<?= strtolower($value) ?>"
                                        class="form-check-label ms-2"><?= $option['label'] ?></label>
                                </div>
                            </div>
                            <?php
                    endif;
                endforeach;
                ?>
                        </div>
                    </div>
                </div>
            </x-auth.card>



        </div>
        {{-- tab3 --}}
        <div class="mt-3">
            <x-auth.card card-header="Inventory">

                <x-slot:header-custom>
                    <a href="{{ route('tab3s.edit', [
                        'sofa_id' => $data?->sofa?->id ?? null,
                        'bed_id' => $data?->bed?->id ?? null,
                        'materess_id' => $data?->materess?->id ?? null,
                        'almirah_id' => $data?->almirah?->id ?? null,
                        'chair_id' => $data?->chair?->id ?? null,
                        'table_id' => $data?->table?->id ?? null,
                        'others_id' => $data?->others?->id ?? null,
                        'tv_id' => $data?->tv?->id ?? null,
                        'fridge_id' => $data?->fridge?->id ?? null,
                        'ac_id' => $data?->ac?->id ?? null,
                        'computer_id' => $data?->computer?->id ?? null,
                        'homeutility_id' => $data?->homeutility?->id ?? null,
                        'bathroomutility_id' => $data?->bathroomutility?->id ?? null,
                        'kitchenutility_id' => $data?->kithchenutility?->id ?? null,
                        'cartoon_id' => $data?->cartoon?->id ?? null,
                        'gunnybag_id' => $data?->gunnybag?->id ?? null,
                        'suitcase_id' => $data?->suitcase?->id ?? null,
                        'trunk_id' => $data?->trunk?->id ?? null,
                        'vehicle_id' => $data?->vehicle?->id ?? null,
                        'gym_equipment_id' => $data?->gym_equipment?->id ?? null,
                        'musical_instrument_id' => $data?->musical_instrument?->id ?? null,
                        'plant_id' => $data?->plant?->id ?? null,
                        'invertor_id' => $data?->invertor?->id ?? null,
                        'company_id' => request()->company_id,
                        'booking_id' => request()->booking_id,
                    ]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>

                <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
                <input type="hidden" name="company_id" value="{{ request()->company_id }}">


                @php
                    $hasFurniture = false;
                    $hasFurniture = false;
                    $isSofa = false;
                    $isBed = false;
                    $isTable = false;
                    $isChair = false;
                    $isOthers = false;
                @endphp

                <div>
                    @if (
                        $data->sofa->single_seater_sofa > 0 ||
                            $data->sofa->twoseatersofa > 0 ||
                            $data->sofa->threeseatersofa > 0 ||
                            $data->sofa->fourseatersofa > 0 ||
                            $data->sofa->fiveseatersofa > 0 ||
                            $data->sofa->sixseatersofa > 0 ||
                            $data->sofa->reclinersofa > 0 ||
                            $data->sofa->sofa_cum_bed > 0 ||
                            $data->sofa->l_shape_sofa > 0 ||
                            $data->sofa->puffy > 0 ||
                            $data->sofa->settee > 0)
                        @php
                            $isSofa = true;
                            $hasFurniture = true; // Mark that there is furniture
                        @endphp
                    @endif

                    @if (
                        $data->bed->double_bed_dismantallable > 0 ||
                            $data->bed->double_bed_non_dismantallable > 0 ||
                            $data->bed->single_bed_dismantallable > 0 ||
                            $data->bed->single_bed_non_dismantallable > 0 ||
                            $data->bed->bunk_bed > 0 ||
                            $data->bed->folding_cot > 0 ||
                            $data->bed->diwan > 0 ||
                            $data->bed->hospital_bed > 0 ||
                            $data->bed->diwan_cum_bed > 0 ||
                            $data->bed->baby_bed > 0 ||
                            $data->bed->cradle > 0)
                        @php
                            $isBed = true;
                            $hasFurniture = true; // Mark that there is furniture
                        @endphp
                    @endif

                    @if (
                        $data->table->office_table > 0 ||
                            $data->table->study_table > 0 ||
                            $data->table->computer_table > 0 ||
                            $data->table->center_table > 0 ||
                            $data->table->teapoy_table > 0 ||
                            $data->table->dinning_table > 0 ||
                            $data->table->bed_side_table > 0 ||
                            $data->table->side_table > 0 ||
                            $data->table->corner_table > 0 ||
                            $data->table->folding_table_small > 0 ||
                            $data->table->folding_table_big > 0 ||
                            $data->table->console_table > 0 ||
                            $data->table->plastic_table > 0)
                        @php
                            $isTable = true;
                            $hasFurniture = true; // Mark that there is furniture
                        @endphp
                    @endif

                    @if (
                        $data->chair->plastic_chair > 0 ||
                            $data->chair->dinning_table_chair > 0 ||
                            $data->chair->office_chair > 0 ||
                            $data->chair->computer_chair > 0 ||
                            $data->chair->rocking_chair > 0 ||
                            $data->chair->bean_bag > 0 ||
                            $data->chair->puffy > 0 ||
                            $data->chair->folding_chair > 0 ||
                            $data->chair->bench > 0 ||
                            $data->chair->wooden_chair > 0 ||
                            $data->chair->cane_chair > 0)
                        @php
                            $isChair = true;
                            $hasFurniture = true; // Mark that there is furniture
                        @endphp
                    @endif

                    @if (
                        $data->others->wall_unit > 0 ||
                            $data->others->tv_unit > 0 ||
                            $data->others->small_bookshelf > 0 ||
                            $data->others->big_bookshelf > 0 ||
                            $data->others->crockery_unit > 0 ||
                            $data->others->glass_showcase > 0 ||
                            $data->others->showcase > 0 ||
                            $data->others->marble_mandir_big > 0 ||
                            $data->others->marble_mandir_medium > 0 ||
                            $data->others->wooden_mandir > 0 ||
                            $data->others->dressing_table > 0 ||
                            $data->others->shoe_rack > 0 ||
                            $data->others->bar_unit > 0 ||
                            $data->others->mirror > 0 ||
                            $data->others->corner_stand > 0 ||
                            $data->others->bar_trolley > 0 ||
                            $data->others->file_rack > 0)
                        @php
                            $isOthers = true;
                            $hasFurniture = true; // Mark that there is furniture
                        @endphp
                    @endif

                    @if ($hasFurniture)
                        <h6 style="color: red; margin-top: 10px;   margin-bottom:10px;">Furniture</h6>
                    @endif

                    @if ($isSofa)
                        <h6>Sofa</h6>
                    @endif
                </div>
                <div class="row">
                    @foreach ([
        'single_seater_sofa' => 'Single Seater Sofa',
        'twoseatersofa' => 'Two Seater Sofa',
        'threeseatersofa' => 'Three Seater Sofa',
        'fourseatersofa' => 'Four Seater Sofa',
        'fiveseatersofa' => 'Five Seater Sofa',
        'sixseatersofa' => 'Six Seater Sofa',
        'reclinersofa' => 'Recliner Sofa',
        'sofa_cum_bed' => 'Sofa Cum Bed',
        'l_shape_sofa' => 'L Shape Sofa',
        'puffy' => 'Puffy',
        'settee' => 'Settee',
    ] as $key => $label)
                        @if ($data->sofa[$key] > 0)
                            <div class="col-md-3">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->sofa[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>


                @if ($isBed)
                    <h6>Bed</h6>
                @endif
                <div class="row">
                    @foreach ([
        'double_bed_dismantallable' => 'Double Bed (Dismantlable)',
        'double_bed_non_dismantallable' => 'Double Bed (Non-Dismantlable)',
        'single_bed_dismantallable' => 'Single Bed (Dismantlable)',
        'single_bed_non_dismantallable' => 'Single Bed (Non-Dismantlable)',
        'bunk_bed' => 'Bunk Bed',
        'folding_cot' => 'Folding Cot',
        'diwan' => 'Diwan',
        'hospital_bed' => 'Hospital Bed',
        'diwan_cum_bed' => 'Diwan Cum Bed',
        'baby_bed' => 'Baby Bed',
        'cradle' => 'Cradle',
    ] as $key => $label)
                        @if ($data->bed[$key] > 0)
                            <div class="col-md-3">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->bed[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>


                @php
                    $almirahTypes = [
                        'half_size_almirah' => 'Half Size Almirah',
                        'double_door_metal_almirah' => 'Double Door Metal Almirah',
                        'double_door_wooden_almirah' => 'Double Door Wooden Almirah',
                        'double_door_plastic_almirah' => 'Double Door Plastic Almirah',
                        'sliding_door_almirah' => 'Sliding Door Almirah',
                        'triple_door_metal_almirah' => 'Triple Door Metal Almirah',
                        'triple_door_wooden_almirah' => 'Triple Door Wooden Almirah',
                        'four_door_metal_almirah' => 'Four Door Metal Almirah',
                        'four_door_wooden_almirah' => 'Four Door Wooden Almirah',
                        'five_door_metal_almirah' => 'Five Door Metal Almirah',
                        'five_door_wooden_almirah' => 'Five Door Wooden Almirah',
                        'small_chest_of_drawer' => 'Small Chest of Drawer',
                        'medium_chest_of_drawer' => 'Medium Chest of Drawer',
                        'cloth_wardrobe' => 'Cloth Wardrobe',
                        'sliding_door_wardrobe' => 'Sliding Door Wardrobe',
                    ];
                @endphp

                @foreach (array_chunk($almirahTypes, 3) as $chunk)
                    <div class="row">
                        @foreach ($chunk as $key => $label)
                            @if ($data->almirah[$key] > 0)
                                <div
                                    class="col-md-3 {{ $loop->index === 1 ? 'text-center' : ($loop->index === 2 ? 'text-md-end' : '') }}">
                                    <div class="text-muted">{{ $label }}</div>
                                    <strong>{{ $data->almirah[$key] }}</strong>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endforeach
                @php
                    $mattresses = [
                        'single_mattress_foldable' => 'Single Mattress (Foldable)',
                        'single_mattress_non_foldable' => 'Single Mattress (Non-Foldable)',
                        'double_mattress_foldable' => 'Double Mattress (Foldable)',
                        'double_mattress_non_foldable' => 'Double Mattress (Non-Foldable)',
                    ];
                @endphp

                <div class="row">
                    @foreach ($mattresses as $key => $label)
                        @if ($data->materess[$key] > 0)
                            <div class="col-md-3">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->materess[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>

                @if ($isChair)
                    <h6>Chair</h6>
                @endif
                @php
                    $chairTypes = [
                        'plastic_chair' => 'Plastic Chair',
                        'dinning_table_chair' => 'Dining Table Chair',
                        'office_chair' => 'Office Chair',
                        'computer_chair' => 'Computer Chair',
                        'rocking_chair' => 'Rocking Chair',
                        'bean_bag' => 'Bean Bag',
                        'puffy' => 'Puffy',
                        'folding_chair' => 'Folding Chair',
                        'bench' => 'Bench',
                        'wooden_chair' => 'Wooden Chair',
                        'cane_chair' => 'Cane Chair',
                    ];
                @endphp
                <div class="row">
                    @foreach ($chairTypes as $key => $label)
                        @if ($data->chair[$key] > 0)
                            <div class="col-md-3">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->chair[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>
                @if ($isTable)
                    <h6>Table</h6>
                @endif

                <div class="row">
                    @foreach ($mattresses as $key => $label)
                        @if ($data->materess[$key] > 0)
                            <div class="col-md-3">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->materess[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>

                @if ($isChair)
                    <h6>Chair</h6>
                @endif
                @php
                    $chairTypes = [
                        'plastic_chair' => 'Plastic Chair',
                        'dinning_table_chair' => 'Dining Table Chair',
                        'office_chair' => 'Office Chair',
                        'computer_chair' => 'Computer Chair',
                        'rocking_chair' => 'Rocking Chair',
                        'bean_bag' => 'Bean Bag',
                        'puffy' => 'Puffy',
                        'folding_chair' => 'Folding Chair',
                        'bench' => 'Bench',
                        'wooden_chair' => 'Wooden Chair',
                        'cane_chair' => 'Cane Chair',
                    ];
                @endphp
                <div class="row">
                    @foreach ($chairTypes as $key => $label)
                        @if ($data->chair[$key] > 0)
                            <div class="col-md-3">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->chair[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>
                @if ($isTable)
                    <h6>Table</h6>
                @endif


                @php
                    $tableTypes = [
                        'office_table' => 'Office Table',
                        'study_table' => 'Study Table',
                        'computer_table' => 'Computer Table',
                        'center_table' => 'Center Table',
                        'teapoy_table' => 'Teapoy Table',
                        'dinning_table' => 'Dining Table',
                        'bed_side_table' => 'Bed Side Table',
                        'side_table' => 'Side Table',
                        'corner_table' => 'Corner Table',
                        'folding_table_small' => 'Folding Table (Small)',
                        'folding_table_big' => 'Folding Table (Big)',
                        'console_table' => 'Console Table',
                    ];
                @endphp
                <!-- Tables Section -->
                <div class="row">

                @php
                    $tableTypes = [
                        'office_table' => 'Office Table',
                        'study_table' => 'Study Table',
                        'computer_table' => 'Computer Table',
                        'center_table' => 'Center Table',
                        'teapoy_table' => 'Teapoy Table',
                        'dinning_table' => 'Dining Table',
                        'bed_side_table' => 'Bed Side Table',
                        'side_table' => 'Side Table',
                        'corner_table' => 'Corner Table',
                        'folding_table_small' => 'Folding Table (Small)',
                        'folding_table_big' => 'Folding Table (Big)',
                        'console_table' => 'Console Table',
                    ];
                @endphp
                <!-- Tables Section -->
                <div class="row">
                    @foreach ($tableTypes as $key => $label)
                        @if ($data->table[$key] > 0)
                            <div
                                class="col-md-3 {{ $loop->index === 1 ? 'text-center' : ($loop->index === 2 ? 'text-md-end' : '') }}">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->table[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="row">
                    @if ($data->table['plastic_table'] > 0)
                        <div class="col-md-3">
                            <div class="text-muted">Plastic Table</div>
                            <strong>{{ $data->table['plastic_table'] }}</strong>
                        </div>
                    @endif
                </div>
                @if ($isOthers)
                    <h6>Others</h6>
                @endif
                @php
                    // Define other types and labels
                    $otherTypes = [
                        'wall_unit' => 'Wall Unit',
                        'tv_unit' => 'TV Unit',
                        'small_bookshelf' => 'Small Bookshelf',
                        'big_bookshelf' => 'Big Bookshelf',
                        'crockery_unit' => 'Crockery Unit',
                        'glass_showcase' => 'Glass Showcase',
                        'showcase' => 'Showcase',
                        'marble_mandir_big' => 'Marble Mandir (Big)',
                        'marble_mandir_medium' => 'Marble Mandir (Medium)',
                        'wooden_mandir' => 'Wooden Mandir',
                        'dressing_table' => 'Dressing Table',
                        'shoe_rack' => 'Shoe Rack',
                        'bar_unit' => 'Bar Unit',
                        'mirror' => 'Mirror',
                        'corner_stand' => 'Corner Stand',
                        'bar_trolley' => 'Bar Trolley',
                        'file_rack' => 'File Rack',
                    ];
                @endphp

                <div class="row">
                    @foreach ($otherTypes as $key => $label)
                        @if ($data->others[$key] > 0)
                            <div
                                class="col-md-3 {{ $loop->index % 3 === 1 ? 'text-center' : ($loop->index % 3 === 2 ? 'text-md-end' : '') }}">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->others[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>
                @php
                    // Define your appliance types
                    $tvTypes = [
                        'up_to_28' => 'Up to 28',
                        'from_29_to_43' => 'From 29 to 43',
                        'from_49_to_55' => 'From 49 to 55',
                        'above_55' => 'Above 55',
                        'home_theater' => 'Home Theater',
                    ];

                    $fridgeTypes = [
                        'mini_fridge' => 'Mini Fridge',
                        'upto_80_ltrs' => 'Up to 80 Ltrs',
                        'medium_300_ltrs' => 'Medium 300 Ltrs',
                        'upto_400_ltrs' => 'Up to 400 Ltrs',
                        'above_450' => 'Above 450',
                    ];

                    $acTypes = [
                        'ac_split' => 'AC Split',
                        'ac_window' => 'AC Window',
                        'ac_tower' => 'AC Tower',
                        'cooler' => 'Cooler',
                        'ceiling_fan' => 'Ceiling Fan',
                        'table_fan' => 'Table Fan',
                    ];

                    $computerTypes = [
                        'computer' => 'Computer',
                        'printer' => 'Printer',
                        'scanner' => 'Scanner',
                    ];

                    // Check if any appliances have values greater than zero
                    $appliances = [
                        'TV' => $tvTypes,
                        'Fridge' => $fridgeTypes,
                        'AC' => $acTypes,
                        'Computer' => $computerTypes,
                    ];

                    // Check if any appliances have values greater than zero
                    $appliances = [
                        'TV' => $tvTypes,
                        'Fridge' => $fridgeTypes,
                        'AC' => $acTypes,
                        'Computer' => $computerTypes,
                    ];

                    $showAppliances = false;

                    foreach ($appliances as $category => $types) {
                        foreach ($types as $key => $label) {
                            if ($data->$category[str_replace(' ', '_', strtolower($label))] > 0) {
                                $showAppliances = true;
                                break 2;
                            }
                        }
                    }
                @endphp

                @if ($showAppliances)
                    <h6 style="color: red; margin-top: 10px; margin-bottom: 10px;">Appliances</h6>
                @endif

                <div class="row">
                    @if (array_sum(array_map(fn($key) => $data->tv[$key] ?? 0, array_keys($tvTypes))) > 0)
                        <div style="font-weight: bold; margin-top: 10px;">TV</div>
                    @endif

                    @foreach ($tvTypes as $key => $label)
                        @if ($data->tv[$key] > 0)
                            <div
                                class="col-md-3 {{ $loop->index === 1 ? 'text-center' : ($loop->index === 2 ? 'text-md-end' : '') }}">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->tv[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="row">
                    @if (array_sum(array_map(fn($key) => $data->fridge[$key] ?? 0, array_keys($fridgeTypes))) > 0)
                        <h6>Fridge</h6>
                    @endif

                    @foreach ($fridgeTypes as $key => $label)
                        @if ($data->fridge[$key] > 0)
                            <div
                                class="col-md-3 {{ $loop->index === 1 ? 'text-center' : ($loop->index === 2 ? 'text-md-end' : '') }}">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->fridge[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="row">
                    @if (array_sum(array_map(fn($key) => $data->ac[$key] ?? 0, array_keys($acTypes))) > 0)
                        <h6>AC</h6>
                    @endif

                    @foreach ($acTypes as $key => $label)
                        @if ($data->ac[$key] > 0)
                            <div
                                class="col-md-3 {{ in_array($key, ['ac_window', 'table_fan']) ? 'text-center' : ($key === 'ac_tower' ? 'text-md-end' : '') }}">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->ac[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="row">
                    @if (array_sum(array_map(fn($key) => $data->computer[$key] ?? 0, array_keys($computerTypes))) > 0)
                        <h6>Computer</h6>
                    @endif

                    @foreach ($computerTypes as $key => $label)
                        @if ($data->computer[$key] > 0)
                            <div
                                class="col-md-3 {{ $key === 'printer' ? 'text-center' : ($key === 'scanner' ? 'text-md-end' : '') }}">
                                <div class="text-muted">{{ $label }}</div>
                                <strong>{{ $data->computer[$key] }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>
                @php

                    // Define kitchen utility types
                    // $kitchenUtilityTypes = [
                    //     'kitchen_trolley' => 'Kitchen Trolley',
                    //     'kitchen_wall_unit' => 'Kitchen Wall Unit',
                    //     'gas_stove' => 'Gas Stove',
                    //     'kitchen_rack' => 'Kitchen Rack',
                    //     'cooking_range' => 'Cooking Range',
                    //     'gas_cylinder' => 'Gas Cylinder',
                    //     'microwave_otg' => 'Microwave/OTG',
                    //     'water_purifier' => 'Water Purifier',
                    //     'dishwasher' => 'Dishwasher',
                    //     'exhaust_fan' => 'Exhaust Fan',
                    //     'chimney' => 'Chimney',
                    // ];

                    // Define bathroom utility types
                    $bathroomUtilities = [
                        'washing_machine' => 'Washing Machine',
                        'bucket' => 'Bucket',
                        'tub' => 'Tub',
                        'geyser' => 'Geyser',
                        'bathtub' => 'Bathtub',
                        'water_drum' => 'Water Drum',
                    ];

                    // Check if any kitchen utilities have values greater than zero
                    // $showKitchenUtilities = false;
                    // foreach ($kitchenUtilityTypes as $key => $label) {
                    //     if ($data->kitchenutility[$key] > 0) {
                    //         $showKitchenUtilities = true;
                    //         break; // Exit loop if at least one utility is greater than zero
                    //     }
                    // }

                    // Check if any bathroom utilities have values greater than zero
                    $showBathroomUtilities = false;
                    foreach ($bathroomUtilities as $key => $label) {
                        if ($data->bathroomutility[$key] > 0) {
                            $showBathroomUtilities = true;
                            break; // Exit loop if at least one utility is greater than zero
                        }
                    }

                    // Show combined header if any utility is present
                    $showCombinedHeader = $showBathroomUtilities;
                @endphp

                @if ($showCombinedHeader)
                    <h6 style="color: red; margin-top: 10px;   margin-bottom:10px;">Kitchen/Bathroom</h6>
                @endif

                {{-- <div class="row">
            @if ($showKitchenUtilities)
                <h6>Kitchen Utilities</h6>
                @foreach ($kitchenUtilityTypes as $key => $label)
                    @if ($data->kitchenutility[$key] > 0)
                        <div class="col-md-3">
                            <div class="text-muted">{{ $label }}</div>
                            <strong>{{ $data->kitchenutility[$key] }}</strong>
                        </div>
                    @endif
                @endforeach
            @endif --}}

                @if ($showBathroomUtilities)
                    <h6>Bathroom Utilities</h6>
                    <div class="row">
                        @foreach ($bathroomUtilities as $key => $label)
                            @if ($data->bathroomutility[$key] > 0)
                                <div class="col-md-3">
                                    <div class="text-muted">{{ $label }}</div>
                                    <strong>{{ $data->bathroomutility[$key] }}</strong>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
        </div>
        @php
            // Define the items for each category
            $cartoonItems = [
                'self_packed_boxes' => 'Self Packed Boxes',
                'company_carton_boxes' => 'Company Carton Boxes',
            ];

            $gunnyBagItems = [
                'self_packed_bags' => 'Self Packed Bags',
                'company_gunny_bags' => 'Company Gunny Bags',
                'self_packed_jumbo_plastic_bags' => 'Self Packed Jumbo Plastic Bags',
            ];

            $suitcaseBagItems = [
                'small_suitcase_bags' => 'Small Suitcase Bags',
                'medium_suitcase_bags' => 'Medium Suitcase Bags',
                'large_suitcase_bags' => 'Large Suitcase Bags',
            ];

            $trunkItems = [
                'iron_wooden_trunk_small' => 'Iron Wooden Trunk Small',
                'iron_wooden_trunk_medium' => 'Iron Wooden Trunk Medium',
                'iron_wooden_trunk_big' => 'Iron Wooden Trunk Big',
            ];

            // Initialize flags for each category
            $showCartonItems = false;
            $showGunnyBagItems = false;
            $showSuitcaseBagItems = false;
            $showTrunkItems = false;

            // Check if any carton items have values greater than zero
            foreach ($cartoonItems as $key => $label) {
                if ($data->cartoon[$key] > 0) {
                    $showCartonItems = true;
                    break;
                }
            }

            // Check if any gunny bag items have values greater than zero
            foreach ($gunnyBagItems as $key => $label) {
                if ($data->gunnybag[$key] > 0) {
                    $showGunnyBagItems = true;
                    break;
                }
            }

            // Check if any suitcase bag items have values greater than zero
            foreach ($suitcaseBagItems as $key => $label) {
                if ($data->suitcase[$key] > 0) {
                    $showSuitcaseBagItems = true;
                    break;
                }
            }

            // Check if any trunk items have values greater than zero
            foreach ($trunkItems as $key => $label) {
                if ($data->trunk[$key] > 0) {
                    $showTrunkItems = true;
                    break;
                }
            }

            // Determine if any items should be shown
            $showBoxesBagsHeader = $showCartonItems || $showGunnyBagItems || $showSuitcaseBagItems || $showTrunkItems;
        @endphp

        @if ($showBoxesBagsHeader)
            <h6 style="color: red; margin-top: 10px;   margin-bottom:10px;">Boxes/Bags</h6>
        @endif

        <div class="row">
            @if ($showCartonItems)
                <h6>Carton Items</h6>
                @foreach ($cartoonItems as $key => $label)
                    @if ($data->cartoon[$key] > 0)
                        <div class="col-md-3">
                            <div class="text-muted">{{ $label }}</div>
                            <strong>{{ $data->cartoon[$key] }}</strong>
                        </div>
                    @endif
                @endforeach
            @endif

            @if ($showGunnyBagItems)
                <h6>Gunny Bag Items</h6>
                @foreach ($gunnyBagItems as $key => $label)
                    @if ($data->gunnybag[$key] > 0)
                        <div class="col-md-3">
                            <div class="text-muted">{{ $label }}</div>
                            <strong>{{ $data->gunnybag[$key] }}</strong>
                        </div>
                    @endif
                @endforeach
            @endif

            @if ($showSuitcaseBagItems)
                <h6>Suitcase Bag Items</h6>
                @foreach ($suitcaseBagItems as $key => $label)
                    @if ($data->suitcase[$key] > 0)
                        <div class="col-md-3">
                            <div class="text-muted">{{ $label }}</div>
                            <strong>{{ $data->suitcase[$key] }}</strong>
                        </div>
                    @endif
                @endforeach
            @endif

            @if ($showTrunkItems)
                <h6>Trunk Items</h6>
                @foreach ($trunkItems as $key => $label)
                    @if ($data->trunk[$key] > 0)
                        <div class="col-md-3">
                            <div class="text-muted">{{ $label }}</div>
                            <strong>{{ $data->trunk[$key] }}</strong>
                        </div>
                    @endif
                @endforeach
            @endif
        </div>

        @php
            // Define the vehicle items
            $vehicleItems = [
                'cycle' => 'Cycle',
                'scooty' => 'Scooty',
                'bike' => 'Bike',
                'car' => 'Car',
            ];

            // Define the exercise items
            $exerciseItems = [
                'exercise_cycle' => 'Exercise Cycle',
                'treadmill' => 'Treadmill',
                'weights_dumbbells' => 'Weights/Dumbbells',
            ];

            // Define the musical instrument items
            $musicalItems = [
                'piano' => 'Piano',
                'guitar' => 'Guitar',
                'veena' => 'Veena',
                'tabla' => 'Tabla',
                'drums' => 'Drums',
            ];

            // Define the plant items
            $plantItems = [
                'small_plants' => 'Small Plants',
                'medium_plants' => 'Medium Plants',
                'big_plants' => 'Big Plants',
            ];

            // Initialize flags for visibility
            $hasItems = [];

            // Check for items in each category
            foreach ($vehicleItems as $key => $label) {
                if (!empty($data->vehicle[$key]) && $data->vehicle[$key] > 0) {
                    $hasItems['Vehicles'] = true;
                    break; // Stop checking after finding the first item
                }
            }

            foreach ($exerciseItems as $key => $label) {
                if (!empty($data->gym_equipment[$key]) && $data->gym_equipment[$key] > 0) {
                    $hasItems['Exercise Items'] = true;
                    break; // Stop checking after finding the first item
                }
            }

            foreach ($musicalItems as $key => $label) {
                if (!empty($data->musical_instrument[$key]) && $data->musical_instrument[$key] > 0) {
                    $hasItems['Musical Instruments'] = true;
                    break; // Stop checking after finding the first item
                }
            }

            foreach ($plantItems as $key => $label) {
                if (!empty($data->plant[$key]) && $data->plant[$key] > 0) {
                    $hasItems['Plants'] = true;
                    break; // Stop checking after finding the first item
                }
            }
        @endphp

        @if (count($hasItems) > 0)
            <h6 style="color: red">Others/Vehicle</h6>
        @endif

        <div class="row">
            @if (isset($hasItems['Vehicles']))
                <h6>Vehicles</h6>
            @endif

            @foreach ($vehicleItems as $key => $label)
                @if (!empty($data->vehicle[$key]) && $data->vehicle[$key] > 0)
                    <div class="col-md-3">
                        <div class="text-muted">{{ $label }}</div>
                        <strong>{{ $data->vehicle[$key] }}</strong>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="row">
            @if (isset($hasItems['Exercise Items']))
                <h6>Exercise Items</h6>
            @endif

            @foreach ($exerciseItems as $key => $label)
                @if (!empty($data->gym_equipment[$key]) && $data->gym_equipment[$key] > 0)
                    <div class="col-md-3">
                        <div class="text-muted">{{ $label }}</div>
                        <strong>{{ $data->gym_equipment[$key] }}</strong>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="row">
            @if (isset($hasItems['Musical Instruments']))
                <h6>Musical Instruments</h6>
            @endif

            @foreach ($musicalItems as $key => $label)
                @if (!empty($data->musical_instrument[$key]) && $data->musical_instrument[$key] > 0)
                    <div class="col-md-3">
                        <div class="text-muted">{{ $label }}</div>
                        <strong>{{ $data->musical_instrument[$key] }}</strong>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="row">
            @if (isset($hasItems['Plants']))
                <h6>Plants</h6>
            @endif

            @foreach ($plantItems as $key => $label)
                @if (!empty($data->plant[$key]) && $data->plant[$key] > 0)
                    <div class="col-md-3">
                        <div class="text-muted">{{ $label }}</div>
                        <strong>{{ $data->plant[$key] }}</strong>
                    </div>
                @endif
            @endforeach
        </div>


        @if (!empty($data->inverters['invertor']) && $data->inverters['invertor'] > 0)
            <div class="col-md-3">
                <div class="text-muted">Invertor</div>
                <strong>{{ $data->inverters['invertor'] }}</strong>
            </div>
        @endif

        </x-auth.card>


        {{-- ====================================== Tab 4 ================================= --}}

        <div class="mt-3">
            <x-auth.card card-header="From">
                <x-slot:header-custom>
                    <a href="{{ route('tab4s.edit', ['id' => $data->tab4->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>
                <style>
                    /* General styling for the stops wrapper */
                    #stops-wrapper {
                        max-width: 800px;
                        margin: auto;
                    }

                    /* Card styling for each stop section */
                    .stop-section {
                        background-color: #f8f9fa;
                        /* Light grey background */
                        border: 1px solid #e0e0e0;
                        border-radius: 8px;
                        padding: 20px;
                        margin-bottom: 15px;
                        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
                    }

                    /* Adjusting the label and value display */
                    .stop-section .fw-bold {
                        color: #555;
                        /* Darker text color for labels */
                    }

                    .stop-section p {
                        font-size: 1rem;
                        margin: 0;
                        /* Removing extra margin from paragraphs */
                    }

                    /* Align elements nicely in rows */
                    .custom-inline-form .col-md-6 {
                        padding: 5px 15px;
                    }
                </style>

                <div id="stops-wrapper">
                    @foreach (json_decode($data->tab4->full_address_from) as $index => $fullAddress)
                        <div class="stop-section">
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
                                        <p>{{ json_decode($data?->tab4?->size)[$index] ?? __('Select Size') }}</p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">{{ __('Floor') }}</label>
                                        <p>{{ json_decode($data?->tab4?->floor_from)[$index] ?? __('N/A') }}</p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">{{ __('Lift Available') }}</label>
                                        <p>{{ json_decode($data?->tab4?->lift_from)[$index] ?? __('N/A') }}</p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">{{ __('Distance from vehicle to stairs') }}</label>
                                        <p>{{ json_decode($data?->tab4?->distance_from)[$index] ?? __('N/A') }}</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>


            </x-auth.card>
        </div>

        {{-- ====================================== Tab 5 ================================= --}}
        <div class="mt-3">

            <x-auth.card card-header="To">
                <x-slot:header-custom>
                    <a href="{{ route('tab5s.edit', ['id' => $data?->tab5?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>

                <div id="stops-wrapper">
                    @foreach (json_decode($data->tab5->full_address_to) as $index => $fullAddress)
                        <div class="stop-section">
                            <div class="row custom-inline-form">

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">{{ __('Full Address') }}</label> <!-- Bold label -->
                                        <p>{{ $fullAddress }}</p> <!-- Displaying the full address -->
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">{{ __('Size') }}</label> <!-- Bold label -->
                                        <p>
                                            {{ json_decode($data?->tab5?->size)[$index] ?? __('N/A') }}
                                            <!-- Displaying size -->
                                        </p>
                                    </div>
                                </div>

                                <!-- Floor Display -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">{{ __('Floor') }}</label> <!-- Bold label -->
                                        <p>
                                            {{ json_decode($data?->tab5?->floor_to)[$index] ?? __('N/A') }}
                                            <!-- Displaying floor -->
                                        </p>
                                    </div>
                                </div>

                                <!-- Lift Available Display -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">{{ __('Lift Available') }}</label>
                                        <!-- Bold label -->
                                        <p>
                                            {{ json_decode($data?->tab5?->lift_to)[$index] ?? __('N/A') }}
                                            <!-- Displaying lift option -->
                                        </p>
                                    </div>
                                </div>

                                <!-- Distance from Vehicle to Stairs Display -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold">{{ __('Distance from vehicle to stairs') }}</label>
                                        <!-- Bold label -->
                                        <p>
                                            {{ json_decode($data?->tab5?->distance_to)[$index] ?? __('N/A') }}
                                            <!-- Displaying distance -->
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <br>
                        <br>
                    @endforeach
                </div>


            </x-auth.card>
        </div>



        {{-- ====================================== Tab 6 ================================= --}}
        <div class="mt-3">
            <x-auth.card card-header="Additional Details">
                <x-slot:header-custom>
                    <a href="{{ route('tab6s.edit', ['id' => $data?->tab6?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>

                <div class="mb-3">
                    <label>{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>

                    <?php
                    // Determine if "Yes" or "No" is checked
                    $isSpecialItemsYes = $data->tab6->special_items === 'yes';
                    $isSpecialItemsNo = $data->tab6->special_items === 'no';
                    ?>

                    @if ($isSpecialItemsYes)
                        <div class="form-check">
                            <input type="radio" name="special_items" id="special_items_yes"
                                class="form-check-input" value="yes" checked disabled>
                            <label for="special_items_yes" class="form-check-label">{{ __('Yes') }}</label>
                        </div>
                        <div id="additional-details" class="mb-3">
                            <label for="special_item_details">{{ __('If Yes, please specify here') }}</label>
                            <textarea name="special_item_details" id="special_item_details" class="form-control"
                                placeholder="{{ __('Specify special items here') }}" rows="4" disabled>{{ $data->tab6->special_item_details ?? '' }}</textarea>
                        </div>
                    @elseif ($isSpecialItemsNo)
                        <div class="form-check">
                            <input type="radio" name="special_items" id="special_items_no"
                                class="form-check-input" value="no" checked disabled>
                            <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
                        </div>
                    @else
                        <!-- If neither is checked, you may want to show a default message or do nothing -->
                        <div class="form-check">
                            <input type="radio" name="special_items" id="special_items_no"
                                class="form-check-input" value="no" disabled>
                            <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
                        </div>
                    @endif
                </div>
            </x-auth.card>

            <br>

            <x-auth.card card-header="Additional Services">
                <x-slot:header-custom>
                    <a href="{{ route('tab7s.edit', ['id' => $data?->tab7?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>
                <style>
                    /* Container for additional services */
                    #additional-services-wrapper {
                        max-width: 800px;
                        margin: auto;
                    }

                    /* Style each individual service as a card */
                    .additional-service {
                        background-color: #f8f9fa;
                        /* Light grey background */
                        border: 1px solid #e0e0e0;
                        border-radius: 8px;
                        padding: 15px;
                        margin-bottom: 20px;
                        /* Space between cards */
                        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
                    }

                    /* Label text styling */
                    .additional-service .fw-bold {
                        color: #b22222;
                        /* Dark red color */
                        font-weight: 600;
                    }

                    /* Styling for the data content */
                    .additional-service p {
                        font-size: 1rem;
                        margin: 0;
                        /* Remove default margin for tighter spacing */
                    }

                    /* Optional padding for row alignment */
                    .additional-service .col {
                        padding: 8px 15px;
                    }
                </style>
            {{-- ====================================== Tab 7 ================================= --}}
        </div>
        @if (auth()->check() &&
                auth()->user()->hasRole(Constants::COMPANY))
            <div class="mt-3">

                <x-auth.card card-header="Additional Services">
                    <x-slot:header-custom>
                        <a href="{{ route('tab7s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                            class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                            style="text-decoration: none; color: white;"
                            onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                            <i class="align-middle me-1 fas fa-plus"></i> Edit
                        </a>
                    </x-slot>
                    <style>
                        /* Container for additional services */
                        #additional-services-wrapper {
                            max-width: 800px;
                            margin: auto;
                        }

                        /* Style each individual service as a card */
                        .additional-service {
                            background-color: #f8f9fa;
                            /* Light grey background */
                            border: 1px solid #e0e0e0;
                            border-radius: 8px;
                            padding: 15px;
                            margin-bottom: 20px;
                            /* Space between cards */
                            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
                        }

                        /* Label text styling */
                        .additional-service .fw-bold {
                            color: #b22222;
                            /* Dark red color */
                            font-weight: 600;
                        }

                        /* Styling for the data content */
                        .additional-service p {
                            font-size: 1rem;
                            margin: 0;
                            /* Remove default margin for tighter spacing */
                        }

                        /* Optional padding for row alignment */
                        .additional-service .col {
                            padding: 8px 15px;
                        }
                    </style>

                    <div id="additional-services-wrapper">
                        @if (!empty($data->tab7['services']))


                            @foreach ($data->tab7['services'] as $index => $service)
                                <div class="row mb-3 additional-service">
                                    <!-- Service Name -->
                                    <div class="col-md-3">
                                        <label class="fw-bold">{{ __('Service') }}</label>
                                        <p>{{ $service }}</p>
                                    </div>

                                    <!-- Amount -->
                                    <div class="col-md-3">
                                        <label class="fw-bold">{{ __('Amount') }}</label>
                                        <p>{{ $data->tab7->amounts[$index] ?? __('N/A') }}</p>
                                    </div>

                                    <!-- Quantity -->
                                    <div class="col-md-3">
                                        <label class="fw-bold">{{ __('Quantity') }}</label>
                                        <p>{{ $data->tab7->quantities[$index] ?? __('N/A') }}</p>
                                    </div>

                                    <!-- Note -->
                                    <div class="col-md-3">
                                        <label class="fw-bold">{{ __('Note') }}</label>
                                        <p>{{ $data->tab7->notes[$index] ?? __('N/A') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p>{{ __('No additional services available.') }}</p>
                            <!-- Message when no services are available -->
                        @endif
                    </div>
                </x-auth.card>
            </div>

                                <!-- Amount -->
                                <div class="col-md-3">
                                    <label class="fw-bold">{{ __('Amount') }}</label>
                                    <p>{{ $data?->tab7?->amounts[$index] ?? __('N/A') }}</p>
                                </div>

                                <!-- Quantity -->
                                <div class="col-md-3">
                                    <label class="fw-bold">{{ __('Quantity') }}</label>
                                    <p>{{ $data?->tab7?->quantities[$index] ?? __('N/A') }}</p>
                                </div>

                                <!-- Note -->
                                <div class="col-md-3">
                                    <label class="fw-bold">{{ __('Note') }}</label>
                                    <p>{{ $data?->tab7?->notes[$index] ?? __('N/A') }}</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p>{{ __('No additional services available.') }}</p>
                        <!-- Message when no services are available -->
                    @endif
                </div>

        </div>



        </x-auth.card>

        {{-- ====================================== Tab 8 ================================= --}}
        </div>
        <div class="mt-3">

            <x-auth.card card-header="Note">
                <x-slot:header-custom>
                    <a href="{{ route('tab8s.edit', ['id' => $data?->tab8?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>
                <style>
                    .notes {
                        background-color: #f8f9fa;
                        /* Light grey background */
                        border: 1px solid #e0e0e0;
                        border-radius: 8px;
                        padding: 15px;
                        margin-bottom: 20px;
                        /* Space between cards */
                        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
                    }
                </style>
                <div class="row notes">
                    <div class="col-5 ">
                        <label class="fw-bold" style=" color: #b22222;">{{ __('Note for Customer') }}</label>
                        <p>{{ $data?->tab8?->note_for_customer ?? __('N/A') }}</p>
                        <!-- Displaying the note for customer -->
                    </div>

                    <div class="col-5 ">
                        <label class="fw-bold" style=" color: #b22222c0;">{{ __('Note for Company') }}</label>
                        <p>{{ $data?->tab8?->note_for_company ?? __('N/A') }}</p>
                        <!-- Displaying the note for company -->
                    </div>
                </div>
        </div>
        </div>
        <br>
        <br>
        {{-- @endforeach --}}
        </div>
        <div class="mt-3">

            <x-auth.card card-header="Insurance Details">
                <x-slot:header-custom>
                    <a href="{{ route('tab9s.edit', ['id' => $data?->tab9?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>

                <div id="additional-services-wrapper">
                    <div class="row mb-3 additional-service">
                        <div class="col">
                            <label class="fw-bold" style=" color: #b22222;">{{ __('Amount') }}</label>
                            <p>{{ $data?->tab9?->amount ?? __('N/A') }}</p> <!-- Displaying the amount -->
                        </div>
                        <div class="col">
                            <label class="fw-bold" style=" color: #b22222;">{{ __('Premium') }}</label>
                            <p>{{ $data?->tab9?->premium ?? __('N/A') }}</p> <!-- Displaying the premium -->
                        </div>
                        <div class="col">
                            <label class="fw-bold" style=" color: #b22222;">{{ __('Type') }}</label>
                            <p>{{ $data?->tab9?->type ?? __('N/A') }}</p> <!-- Displaying the type -->
                        </div>
                    </div>
                </div>

            </x-auth.card>

        </div>
        <div class="mt-3">

            <div class="mt-3">

                <x-auth.card card-header="Note">
                    <x-slot:header-custom>
                        <a href="{{ route('tab8s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                            class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                            style="text-decoration: none; color: white;"
                            onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                            <i class="align-middle me-1 fas fa-plus"></i> Edit
                        </a>
                    </x-slot>
                    <style>
                        .notes {
                            background-color: #f8f9fa;
                            /* Light grey background */
                            border: 1px solid #e0e0e0;
                            border-radius: 8px;
                            padding: 15px;
                            margin-bottom: 20px;
                            /* Space between cards */
                            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
                        }
                    </style>
                    <div class="row notes">
                        <div class="col-5 ">
                            <label class="fw-bold" style=" color: #b22222;">{{ __('Note for Customer') }}</label>
                            <p>{{ $data->tab8->note_for_customer ?? __('N/A') }}</p>
                            <!-- Displaying the note for customer -->
                        </div>

                        <div class="col-5 ">
                            <label class="fw-bold" style=" color: #b22222;">{{ __('Note for Company') }}</label>
                            <p>{{ $data->tab8->note_for_company ?? __('N/A') }}</p>
                            <!-- Displaying the note for company -->
                        </div>
                    </div>
                </x-auth.card>
            </div>

            <div class="mt-3">

                <x-auth.card card-header="Insurance Details">
                    <x-slot:header-custom>
                        <a href="{{ route('tab9s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                            class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                            style="text-decoration: none; color: white;"
                            onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                            <i class="align-middle me-1 fas fa-plus"></i> Edit
                        </a>
                    </x-slot>

                    <div id="additional-services-wrapper">
                        <div class="row mb-3 additional-service">
                            <div class="col">
                                <label class="fw-bold" style=" color: #b22222;">{{ __('Amount') }}</label>
                                <p>{{ $data->tab9->amount ?? __('N/A') }}</p> <!-- Displaying the amount -->
                            </div>
                            <div class="col">
                                <label class="fw-bold" style=" color: #b22222;">{{ __('Premium') }}</label>
                                <p>{{ $data->tab9->premium ?? __('N/A') }}</p> <!-- Displaying the premium -->
                            </div>
                            <div class="col">
                                <label class="fw-bold" style=" color: #b22222;">{{ __('Type') }}</label>
                                <p>{{ $data->tab9->type ?? __('N/A') }}</p> <!-- Displaying the type -->
                            </div>
                        </div>
                    </div>

                </x-auth.card>
            </div>

            <x-auth.card card-header="Shifting Date">
                <x-slot:header-custom>
                    <a href="{{ route('tab10s.edit', ['id' => $data?->tab10?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>
                <style>
                    /* Wrapper to contain the radio button and quote form */
                    #quote-wrapper {
                        max-width: 800px;
                        margin: 20px auto;
                        padding: 15px;
                    }

                    /* Style for checked radio button */
                    .form-check-input:checked {
                        background-color: blue;
                        border-color: blue;
                    }

                    /* Label style */
                    .label-bold-black {
                        font-weight: bold;
                        color: black;
                    }

                    /* Table heading style */
                    .quote-heading {
                        font-size: 1.25rem;
                        font-weight: bold;
                        color: red;
                        margin-top: 20px;
                        margin-bottom: 15px;
                    }

                    /* Align column headers and data in the center */
                    .quote-row,
                    .quote-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding: 10px 0;
                    }

                    .quote-header {
                        font-weight: bold;
                        border-bottom: 2px solid #ddd;
                        margin-bottom: 8px;
                    }

                    /* Style for the quote data cells */
                    .quote-cell {
                        flex: 1;
                        text-align: center;
                    }
                </style>

                <div id="quote-wrapper">
                    <!-- Radio Button Selection -->
                    <div class="mb-3">
                        <label class="quote-heading">{{ __('Selection') }}</label>
                        <?php
                                // Define the options for the radio buttons
                                $options = ['save' => __('Save'), 'quote' => __('Quote')];
                                foreach ($options as $value => $label):
                                    $isChecked = $data->tab10->save_or_quote === $value;
                                ?>
                        <?php if ($isChecked): ?>
                        <div class="form-check">
                            <input type="radio" id="<?= $value ?>_option" name="save_or_quote"
                                value="<?= $value ?>" class="form-check-input" checked disabled>
                            <label for="<?= $value ?>_option"
                                class="form-check-label label-bold-black"><?= $label ?></label>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <!-- Quote Form -->
                    <div id="quote_form"
                        style="display: {{ $data->tab10->save_or_quote === 'quote' ? 'block' : 'none' }};">
                        <div class="quote-heading">{{ __('Quote Details') }}</div>

                        <!-- Table Header -->
                        <div class="quote-header">
                            <div class="quote-cell">{{ __('SR#') }}</div>
                            <div class="quote-cell">{{ __('Particular') }}</div>
                            <div class="quote-cell">{{ __('Unit') }}</div>
                            <div class="quote-cell">{{ __('Amount') }}</div>
                        </div>

                        <!-- Table Content -->
                        @foreach ($data->tab10->particulars as $index => $particular)
                            <div class="quote-row">
                                <div class="quote-cell">{{ $index + 1 }}</div>
                                <div class="quote-cell">{{ $particular }}</div>
                                <div class="quote-cell">{{ $data?->tab10?->units[$index] ?? '' }}</div>
                                <div class="quote-cell">{{ $data?->tab10?->amounts[$index] ?? '' }}</div>

            <div class="mt-3">
                <x-auth.card card-header="Shifting Date">
                    <x-slot:header-custom>
                        <a href="{{ route('tab10s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                            class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                            style="text-decoration: none; color: white;"
                            onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                            <i class="align-middle me-1 fas fa-plus"></i> Edit
                        </a>
                    </x-slot>
                    <style>
                        /* Wrapper to contain the radio button and quote form */
                        #quote-wrapper {
                            max-width: 800px;
                            margin: 20px auto;
                            padding: 15px;
                        }

                        /* Style for checked radio button */
                        .form-check-input:checked {
                            background-color: blue;
                            border-color: blue;
                        }

                        /* Label style */
                        .label-bold-black {
                            font-weight: bold;
                            color: black;
                        }

                        /* Table heading style */
                        .quote-heading {
                            font-size: 1.25rem;
                            font-weight: bold;
                            color: red;
                            margin-top: 20px;
                            margin-bottom: 15px;
                        }

                        /* Align column headers and data in the center */
                        .quote-row,
                        .quote-header {
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            padding: 10px 0;
                        }

                        .quote-header {
                            font-weight: bold;
                            border-bottom: 2px solid #ddd;
                            margin-bottom: 8px;
                        }

                        /* Style for the quote data cells */
                        .quote-cell {
                            flex: 1;
                            text-align: center;
                        }
                    </style>

                    <div id="quote-wrapper">
                        <!-- Radio Button Selection -->
                        <div class="mb-3">
                            <label class="quote-heading">{{ __('Selection') }}</label>
                            <?php
                        // Define the options for the radio buttons
                        $options = ['save' => __('Save'), 'quote' => __('Quote')];
                        foreach ($options as $value => $label):
                            $isChecked = $data->tab10->save_or_quote === $value;
                        ?>
                            <?php if ($isChecked): ?>
                            <div class="form-check">
                                <input type="radio" id="<?= $value ?>_option" name="save_or_quote"
                                    value="<?= $value ?>" class="form-check-input" checked disabled>
                                <label for="<?= $value ?>_option"
                                    class="form-check-label label-bold-black"><?= $label ?></label>
                            </div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <!-- Quote Form -->
                        <div id="quote_form"
                            style="display: {{ $data->tab10->save_or_quote === 'quote' ? 'block' : 'none' }};">
                            <div class="quote-heading">{{ __('Quote Details') }}</div>

                            <!-- Table Header -->
                            <div class="quote-header">
                                <div class="quote-cell">{{ __('SR#') }}</div>
                                <div class="quote-cell">{{ __('Particular') }}</div>
                                <div class="quote-cell">{{ __('Unit') }}</div>
                                <div class="quote-cell">{{ __('Amount') }}</div>

                            </div>

                            <!-- Table Content -->
                            @foreach ($data->tab10->particulars as $index => $particular)
                                <div class="quote-row">
                                    <div class="quote-cell">{{ $index + 1 }}</div>
                                    <div class="quote-cell">{{ $particular }}</div>
                                    <div class="quote-cell">{{ $data->tab10->units[$index] ?? '' }}</div>
                                    <div class="quote-cell">{{ $data->tab10->amounts[$index] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </x-auth.card>
            </div>
        @endif
        <x-auth.input-button btn-class="mb-3 mt-3 btn-primary w-100" btn-type="submit"
            btn-value="{{ __('Submit') }}" />
    </x-auth.form>
    </x-auth.card>
    </div>
</x-new-bookings>
