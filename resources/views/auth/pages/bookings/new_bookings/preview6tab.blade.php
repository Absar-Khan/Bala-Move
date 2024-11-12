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
<x-new-bookings page-title="Preview" :company="$company">
    <x-auth.form form-action="{{ route('booking.success') }}" enctype="">

        <h3 style="color: red;" class="mb-4 text-center">{{ __('Kindly Review Your Booking Details') }}</h3>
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
                                        ($data->tab2->flexible_date ?? 0)
                        ],
                        'Office' => [
                            'label' => 'One day advance packing',
                            'checked' => (is_array(old('service_type')) && in_array('Office', old('service_type'))) ||
                                        (isset($booking) && in_array('Office', explode(',', $data->service_type))) ||
                                        ($data->tab2->one_day_advance ?? 0)
                        ],
                        'Car' => [
                            'label' => 'Shifting in 2 days',
                            'checked' => (is_array(old('service_type')) && in_array('Car', old('service_type'))) ||
                                        (isset($booking) && in_array('Car', explode(',', $data->service_type))) ||
                                        ($data->tab2->shift_in_2_days ?? 0)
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
                        'sofa_id' => $data->sofa->id ?? null,
                        'bed_id' => $data->bed->id ?? null,
                        'materess_id' => $data->materess->id ?? null,
                        'almirah_id' => $data->almirah->id ?? null,
                        'chair_id' => $data->chair->id ?? null,
                        'table_id' => $data->table->id ?? null,
                        'others_id' => $data->others->id ?? null,
                        'tv_id' => $data?->tv?->id ?? null,
                        'fridge_id' => $data->fridge->id ?? null,
                        'ac_id' => $data->ac->id ?? null,
                        'computer_id' => $data->computer->id ?? null,
                        'homeutility_id' => $data->homeutility->id ?? null,
                        'bathroomutility_id' => $data->bathroomutility->id ?? null,
                        'kitchenutility_id' => $data->kithchenutility->id ?? null,
                        'cartoon_id' => $data->cartoon->id ?? null,
                        'gunnybag_id' => $data->gunnybag->id ?? null,
                        'suitcase_id' => $data->suitcase->id ?? null,
                        'trunk_id' => $data->trunk->id ?? null,
                        'vehicle_id' => $data->vehicle->id ?? null,
                        'gym_equipment_id' => $data->gym_equipment->id ?? null,
                        'musical_instrument_id' => $data->musical_instrument->id ?? null,
                        'plant_id' => $data->plant->id ?? null,
                        'invertor_id' => $data->invertor->id ?? null,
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

                <div class="container my-4">
                    <div class="container mb-4">
                        <h5 class="heading text-danger" style="font-size: 1.5em; font-weight: bold; ">Furniture</h5>
                        <hr>

                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Sofa Section -->
                                <div class="furniture-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Sofa:</h6>
                                        <ul class="list-unstyled pl-4">
                                            <li><i class="fas fa-couch"></i> Single Seater Sofa:  {{$data?->sofa?->single_seater_sofa}}</li>
                                            <li><i class="fas fa-couch"></i> 2 Seater : {{$data?->sofa?->twoseatersofa}}</li>
                                            <li><i class="fas fa-couch"></i> 3 Seater : {{$data?->sofa?->threeseatersofa}}</li>
                                            <li><i class="fas fa-couch"></i> 4 Seater : {{$data?->sofa?->fourseatersofa}}</li>
                                            <li><i class="fas fa-couch"></i> 5 Seater : {{$data?->sofa?->fiveseatersofa}}</li>
                                            <li><i class="fas fa-couch"></i> 6 Seater : {{$data?->sofa?->sixseatersofa}}</li>
                                            <li><i class="fas fa-couch"></i> Recliner : {{$data?->sofa?->reclinersofa}}</li>
                                            <li><i class="fas fa-couch"></i> Sofa cum bed: {{$data?->sofa?->sofa_cum_bed}}</li>
                                            <li><i class="fas fa-couch"></i> L shape sofa: {{$data?->sofa?->l_shape_sofa}}</li>
                                            <li><i class="fas fa-couch"></i> Puffy: {{$data?->sofa?->puffy}}</li>
                                            <li><i class="fas fa-couch"></i> Settee/Setty: {{$data?->sofa?->settee}}</li>
                                        </ul>
                                </div>

                                <!-- Bed Section -->
                                <div class="furniture-section">
                                    <h6 class="subheading font-weight-bold"
                                        style="font-size: 1.2em; color: #dc3545; ">Bed:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-bed"></i> Double bed (Dismantallable): {{$data?->bed?->double_bed_dismantallable}} </li>
                                        <li><i class="fas fa-bed"></i> Double bed (Non -Dismantallable: {{$data?->bed?->double_bed_non_dismantallable}})</li>
                                        <li><i class="fas fa-bed"></i> Single bed (Dismantallable: {{$data?->bed?->single_bed_dismantallable}})</li>
                                        <li><i class="fas fa-bed"></i> Single bed (Non -Dismantallable: {{$data?->bed?->single_bed_non_dismantallable}})</li>
                                        <li><i class="fas fa-bed"></i> Bunk bed: {{$data?->bed?->bunk_bed}}</li>
                                        <li><i class="fas fa-bed"></i> Folding cot: {{$data?->bed?->folding_cot}} </li>
                                        <li><i class="fas fa-bed"></i> Diwan: {{$data?->bed?->diwan}} </li>
                                        <li><i class="fas fa-bed"></i> Hospital bed: {{$data?->bed?->hospital_bed}} </li>
                                        <li><i class="fas fa-bed"></i> Diwan cum bed: {{$data?->bed?->diwan_cum_bed}} </li>
                                        <li><i class="fas fa-bed"></i> Baby Bed: {{$data?->bed?->baby_bed}} </li>
                                        <li><i class="fas fa-bed"></i> Cradle: {{$data?->bed?->cradle}} </li>
                                    </ul>
                                </div>

                                <!-- Mattress Section -->
                                <div class="furniture-section">
                                    <h6 class="subheading font-weight-bold"
                                        style="font-size: 1.2em; color: #dc3545; ">Mattress:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-bed"></i> Single matress foldable: {{$data?->materess?->single_mattress_foldable}}</li>
                                        <li><i class="fas fa-bed"></i> Single matress non foldable: {{$data?->materess?->single_mattress_non_foldable}}</li>
                                        <li><i class="fas fa-bed"></i> Double mattress foldable: {{$data?->materess?->double_mattress_foldable}}</li>
                                        <li><i class="fas fa-bed"></i> Double mattress non foldable: {{$data?->materess?->double_mattress_non_foldable}}</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Almirah/Wardrobe Section -->
                                <div class="furniture-section">
                                    <h6 class="subheading font-weight-bold"
                                        style="font-size: 1.2em; color: #dc3545; ">Almirah/Wardrobe:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-warehouse"></i> Half size almirah: {{$data?->almirah?->half_size_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Double door almirah (metal): {{$data?->almirah?->double_door_metal_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Double door almirah ( wooden ): {{$data?->almirah?->double_door_wooden_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Double door almirah ( plastic ): {{$data?->almirah?->double_door_plastic_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Sliding door almirah: {{$data?->almirah?->sliding_door_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Triple door almirah (metal): {{$data?->almirah?->triple_door_metal_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Triple door almirah (wooden): {{$data?->almirah?->triple_door_wooden_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Four door almirah (metal): {{$data?->almirah?->four_door_metal_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Four door almirah (wooden): {{$data?->almirah?->four_door_wooden_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Five door almirah (metal): {{$data?->almirah?->five_door_metal_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Five door almirah (wooden): {{$data?->almirah?->five_door_wooden_almirah}} </li>
                                        <li><i class="fas fa-warehouse"></i> Chest of drawer (small size): {{$data?->almirah?->small_chest_of_drawer}}</li>
                                        <li><i class="fas fa-warehouse"></i> Chest of drawer (medium size): {{$data?->almirah?->medium_chest_of_drawer}}</li>
                                        <li><i class="fas fa-warehouse"></i> Cloth wardrobe: {{$data?->almirah?->cloth_wardrobe}}</li>
                                        <li><i class="fas fa-warehouse"></i> Sliding door wardrobe: {{$data?->almirah?->sliding_door_wardrobe}}</li>
                                    </ul>
                                </div>

                                <!-- Chair Section -->
                                <div class="furniture-section">
                                    <h6 class="subheading font-weight-bold"
                                        style="font-size: 1.2em; color: #dc3545; ">Chair:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-chair"></i> Plastic chair: {{$data?->chair?->plastic_chair}}</li>
                                        <li><i class="fas fa-chair"></i> Dinning Table chair: {{$data?->chair?->dinning_table_chair}}</li>
                                        <li><i class="fas fa-chair"></i> Office chair: {{$data?->chair?->office_chair}}</li>
                                        <li><i class="fas fa-chair"></i> Computer chair: {{$data?->chair?->computer_chair}}</li>
                                        <li><i class="fas fa-chair"></i> Rocking chair: {{$data?->chair?->rocking_chair}}</li>
                                        <li><i class="fas fa-chair"></i> Bean Bag: {{$data?->chair?->bean_bag}}</li>
                                        <li><i class="fas fa-chair"></i> Puffy: {{$data?->chair?->puffy}}</li>
                                        <li><i class="fas fa-chair"></i> Folding Chair: {{$data?->chair?->folding_chair}}</li>
                                        <li><i class="fas fa-chair"></i> Bench: {{$data?->chair?->bench}}</li>
                                        <li><i class="fas fa-chair"></i> Wooden chair: {{$data?->chair?->wooden_chair}}</li>
                                        <li><i class="fas fa-chair"></i> Cane chair: {{$data?->chair?->cane_chair}}
                                        </li>
                                    </ul>
                                </div>

                                <!-- Table Section -->
                                <div class="furniture-section">
                                    <h6 class="subheading font-weight-bold"
                                        style="font-size: 1.2em; color: #dc3545; ">Table:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-table"></i> Office Table: {{$data?->table?->office_table}}</li>
                                        <li><i class="fas fa-table"></i> Study Table: {{$data?->table?->study_table}}</li>
                                        <li><i class="fas fa-table"></i> Computer Table: {{$data?->table?->computer_table}}</li>
                                        <li><i class="fas fa-table"></i> Center Table: {{$data?->table?->center_table}}</li>
                                        <li><i class="fas fa-table"></i> Teapoy Table: {{$data?->table?->teapoy_table}}</li>
                                        <li><i class="fas fa-table"></i> Dinning Table: {{$data?->table?->dinning_table}}</li>
                                        <li><i class="fas fa-table"></i> Bed side Table: {{$data?->table?->bed_side_table}}</li>
                                        <li><i class="fas fa-table"></i> Side Table: {{$data?->table?->side_table}}</li>
                                        <li><i class="fas fa-table"></i> Corner Table: {{$data?->table?->corner_table}}</li>
                                        <li><i class="fas fa-table"></i> Folding Table Small: {{$data?->table?->folding_table_small}}</li>
                                        <li><i class="fas fa-table"></i> Folding Table Big: {{$data?->table?->folding_table_big}}</li>
                                        <li><i class="fas fa-table"></i> Console Table: {{$data?->table?->console_table}}</li>
                                        <li><i class="fas fa-table"></i> Plastic Table: {{$data?->table?->plastic_table}}</li>
                                    </ul>
                                </div>


                                 <!-- Mattress Section -->
                                <div class="furniture-section">
                                    <h6 class="subheading font-weight-bold"
                                        style="font-size: 1.2em; color: #dc3545; ">Mattress:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-bed"></i> Single matress foldable: {{$data?->materess?->single_mattress_foldable}}</li>
                                        <li><i class="fas fa-bed"></i> Single matress non foldable: {{$data?->materess?->single_mattress_non_foldable}}</li>
                                        <li><i class="fas fa-bed"></i> Double mattress foldable: {{$data?->materess?->double_mattress_foldable}}</li>
                                        <li><i class="fas fa-bed"></i> Double mattress non foldable: {{$data?->materess?->double_mattress_non_foldable}}</li>
                                    </ul>
                                </div>

                                <!-- Others Section -->

                                <div class="furniture-section">
                                    <h6 class="subheading font-weight-bold"
                                        style="font-size: 1.2em; color: #dc3545; ">Others:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-th-large"></i> Wall unit: {{$data?->others?->wall_unit}}</li>
                                        <li><i class="fas fa-tv"></i> TV unit/TV trolley: {{$data?->others?->tv_unit}}</li>
                                        <li><i class="fas fa-book"></i> Bookshelf (small): {{$data?->others?->small_bookshelf}}</li>
                                        <li><i class="fas fa-books"></i> Bookshelf (big): {{$data?->others?->big_bookshelf}}</li>
                                        <li><i class="fas fa-utensils"></i> Crockery unit: {{$data?->others?->crockery_unit}}</li>
                                        <li><i class="fas fa-glass-whiskey"></i> Glass (crockery) showcase: {{$data?->others?->glass_showcase}}</li>
                                        <li><i class="fas fa-vial"></i> Showcase: {{$data?->others?->showcase}}</li>
                                        <li><i class="fas fa-praying-hands"></i> Marble mandir (big): {{$data?->others?->marble_mandir_big}}</li>
                                        <li><i class="fas fa-pray"></i> Marble mandir (medium): {{$data?->others?->marble_mandir_medium}}</li>
                                        <li><i class="fas fa-ankh"></i> Wooden mandir: {{$data?->others?->wooden_mandir}}</li>
                                        <li><i class="fas fa-table"></i> Dressing table: {{$data?->others?->dressing_table}}</li>
                                        <li><i class="fas fa-shoe-prints"></i> Shoe rack: {{$data?->others?->shoe_rack}}</li>
                                        <li><i class="fas fa-wine-glass-alt"></i> Bar unit: {{$data?->others?->bar_unit}}</li>
                                        <li><i class="fas fa-circle"></i> Mirror: {{$data?->others?->mirror}}</li>
                                        <li><i class="fas fa-cube"></i> Corner stand: {{$data?->others?->corner_stand}}</li>
                                        <li><i class="fas fa-cocktail"></i> Bar trolley: {{$data?->others?->bar_trolley}}</li>
                                        <li><i class="fas fa-folder"></i> File rack: {{$data?->others?->file_rack}}</li>


                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="container mb-4">
                        <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">Appliances
                        </h5>
                        <hr>
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- TV Section -->
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        TV:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-tv"></i> Upto 28": {{$data?->tv?->up_to_28}}</li>
                                        <li><i class="fas fa-tv"></i> 29" to 43": {{$data?->tv?->from_29_to_43}}</li>
                                        <li><i class="fas fa-tv"></i> 49" to 55": {{$data?->tv?->from_49_to_55}}</li>
                                        <li><i class="fas fa-tv"></i> Above 55": {{$data?->tv?->above_55}}</li>
                                        <li><i class="fas fa-tv"></i> Home Theater: {{$data?->tv?->home_theater}}</li>
                                    </ul>
                                </div>

                                <!-- Fridge Section -->
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Fridge:</h6>
                                    <ul class="list-unstyled pl-4">

                                        <li><i class="fa-solid fa-refrigerator"></i> Mini Fridge: {{$data?->fridge?->mini_fridge}}</li>
                                        <li><i class="fa-solid fa-refrigerator"></i> Small - Upto 80 Ltrs: {{$data?->fridge?->upto_80_ltrs}}</li>
                                        <li><i class="fa-solid fa-refrigerator"></i> Medium - Upto 300 Ltrs: {{$data?->fridge?->medium_300_ltrs}}</li>
                                        <li><i class="fa-solid fa-refrigerator"></i> Large - Up to 400 Ltrs: {{$data?->fridge?->upto_400_ltrs}}</li>
                                        <li><i class="fa-solid fa-refrigerator"></i> Large - Above 450 Ltrs: {{$data?->fridge?->above_450}}</li>
                                    </ul>
                                </div>

                                <!-- AC/Cooler/Fan Section -->
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        AC/Cooler/Fan:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-snowflake"></i> AC (Split): {{$data?->ac?->ac_split}}</li>
                                        <li><i class="fas fa-snowflake"></i> AC (Window): {{$data?->ac?->ac_window}}</li>
                                        <li><i class="fas fa-snowflake"></i> AC Tower: {{$data?->ac?->ac_tower}}</li>
                                        <li><i class="fas fa-snowflake"></i> Cooler: {{$data?->ac?->cooler}}</li>
                                        <li><i class="fas fa-fan"></i> Ceiling Fan: {{$data?->ac?->ceiling_fan}}</li>
                                        <li><i class="fas fa-fan"></i> Table Fan: {{$data?->ac?->table_fan}}</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Home Utility Section -->
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Home Utility:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-cogs"></i> Swing Machine: {{$data->homeutility->swing_machine}}</li>
                                        <li><i class="fas fa-cogs"></i> Vacuum Cleaner: {{$data->homeutility->vacuum_cleaner}}</li>
                                        <li><i class="fas fa-cogs"></i> Lamp: {{$data->homeutility->lamp}}</li>
                                        <li><i class="fas fa-cogs"></i> Iron Board: {{$data->homeutility->iron_board}}</li>
                                        <li><i class="fas fa-cogs"></i> Dish Antenna: {{$data->homeutility->dish_antenna}}</li>
                                        <li><i class="fas fa-cogs"></i> Decorative Items: {{$data->homeutility->decorative_items}}</li>
                                        <li><i class="fas fa-cogs"></i> Mirror Big: {{$data->homeutility->mirror_big}}</li>
                                        <li><i class="fas fa-cogs"></i> Ladder: {{$data->homeutility->ladder}}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="container mb-4">
                        <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">
                            Kitchen/Bathroom</h5>
                        <hr>
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Bathroom Utility Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Bathroom Utility:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-bath"></i> Washing Machine: {{$data?->bathroomutility?->washing_machine}}</li>
                                        <li><i class="fas fa-bath"></i> Bucket: {{$data?->bathroomutility?->bucket}}</li>
                                        <li><i class="fas fa-bath"></i> Tub: {{$data?->bathroomutility?->tub}}</li>
                                        <li><i class="fas fa-bath"></i> Geyser: {{$data?->bathroomutility?->geyser}}</li>
                                        <li><i class="fas fa-bath"></i> Bath Tub: {{$data?->bathroomutility?->bathtub}}</li>
                                        <li><i class="fas fa-bath"></i> Water Drum: {{$data?->bathroomutility?->water_drum}}</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Kitchen Utility Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Kitchen Utility:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-cogs"></i> Kitchen Trolley: {{$data?->kithchenutility?->kitchen_trolley}}</li>
                                        <li><i class="fas fa-cogs"></i> Kitchen Wall Unit: {{$data?->kithchenutility?->kitchen_wall_unit}}</li>
                                        <li><i class="fas fa-cogs"></i> Gas Stove: {{$data?->kithchenutility?->gas_stove}}</li>
                                        <li><i class="fas fa-cogs"></i> Kitchen Rack: {{$data?->kithchenutility?->kitchen_rack}}</li>
                                        <li><i class="fas fa-cogs"></i> Cooking Range: {{$data?->kithchenutility?->cooking_range}}</li>
                                        <li><i class="fas fa-cogs"></i> Gas Cylinder: {{$data?->kithchenutility?->gas_cylinder}}</li>
                                        <li><i class="fas fa-cogs"></i> Microwave/OTG: {{$data?->kithchenutility?->microwave_otg}}</li>
                                        <li><i class="fas fa-cogs"></i> Water Purifier: {{$data?->kithchenutility?->water_purifier}}</li>
                                        <li><i class="fas fa-cogs"></i> Dish Washer: {{$data?->kithchenutility?->dishwasher}}</li>
                                        <li><i class="fas fa-cogs"></i> Exhaust Fan: {{$data?->kithchenutility?->exhaust_fan}}</li>
                                        <li><i class="fas fa-cogs"></i> Chimney: {{$data?->kithchenutility?->chimney}}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="container mb-4">
                        <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">Boxes/Bags
                        </h5>
                        <hr>
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Carton Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Carton:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-box"></i> Self Packed Boxes: {{$data?->cartoon?->self_packed_boxes}}</li>
                                        <li><i class="fas fa-box"></i> Company Carton Boxes: {{$data?->cartoon?->company_carton_boxes}}</li>
                                    </ul>
                                </div>

                                <!-- Gunny Bags Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Gunny Bags:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-bags-shopping"></i> Self Packed Bags: {{$data?->gunny_bag?->self_packed_bags}}</li>
                                        <li><i class="fas fa-bags-shopping"></i> Company Gunny Bags: {{$data?->gunny_bag?->company_gunny_bags}}</li>
                                        <li><i class="fas fa-bags-shopping"></i> Self Packed Jumbo Plastic Bags: {{$data?->gunny_bag?->self_packed_jumbo_plastic_bags}}</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Bags Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Bags:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-suitcase"></i> Small Suitcase/Bags: {{$data?->suitcase?->small_suitcase_bags}}</li>
                                        <li><i class="fas fa-suitcase"></i> Medium Suitcase/Bags: {{$data?->suitcase?->medium_suitcase_bags}}</li>
                                        <li><i class="fas fa-suitcase"></i> Large Suitcase/Bags: {{$data?->suitcase?->large_suitcase_bags}}</li>
                                    </ul>
                                </div>

                                <!-- Trunk Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Trunk:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-cogs"></i> Iron/Wooden Trunk (Small): {{$data?->trunk?->iron_wooden_trunk_small}}</li>
                                        <li><i class="fas fa-cogs"></i> Iron/Wooden Trunk (Medium): {{$data?->trunk?->iron_wooden_trunk_medium}}</li>
                                        <li><i class="fas fa-cogs"></i> Iron/Wooden Trunk (Big): {{$data?->trunk?->iron_wooden_trunk_big}}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="container mb-4">
                        <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">Other/Vehicle
                        </h5>
                        <hr>
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Vehicle Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Vehicle:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-bicycle"></i> Cycle: {{$data?->vehicle->cycle}}</li>
                                        <li><i class="fas fa-motorcycle"></i> Scooty: {{$data?->vehicle->scooty}}</li>
                                        <li><i class="fas fa-motorcycle"></i> Bike: {{$data?->vehicle->bike}}</li>
                                        <li><i class="fas fa-car"></i> Car: {{$data?->vehicle->car}}</li>
                                    </ul>
                                </div>

                                <!-- Gym Equipment Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Gym Equipment:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-bicycle"></i> Exercise Cycle: {{$data?->gym_equipment?->exercise_cycle}}</li>
                                        <li><i class="fas fa-running"></i> Treadmill: {{$data?->gym_equipment?->treadmill}}</li>
                                        <li><i class="fas fa-dumbbell"></i> Weights/Dumbbells: {{$data?->gym_equipment?->weights_dumbbells}}</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Plants Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Plants:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-leaf"></i> Small Plants: {{$data?->plant?->small_plants}}</li>
                                        <li><i class="fas fa-leaf"></i> Medium Plants: {{$data?->plant?->medium_plants}}</li>
                                        <li><i class="fas fa-leaf"></i> Big Plants: {{$data?->plant?->big_plants}}</li>
                                    </ul>
                                </div>

                                <!-- Invertor/Battery Section -->
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold"
                                        style="font-size: 1.2em; color: #dc3545;">
                                        Invertor/Battery:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-plug"></i> Invertor/Battery: {{$data?->invertor->invertor}}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


            </x-auth.card>

            <script>
                const inputField = document.getElementById('item-search');
                const searchLink = document.getElementById('search-link');

                const tabMapping = {
                    //FURNITURE KEYWORDS
                    'sofa': {
                        mainTab: 'furniture-tab',
                        subTab: 'sofa-subtab'
                    },
                    'bed': {
                        mainTab: 'furniture-tab',
                        subTab: 'bed-subtab'
                    },
                    'matress': {
                        mainTab: 'furniture-tab',
                        subTab: 'matress-subtab'
                    },
                    'almirah': {
                        mainTab: 'furniture-tab',
                        subTab: 'almirah-subtab'
                    },
                    'wardrobe': {
                        mainTab: 'furniture-tab',
                        subTab: 'almirah-subtab'
                    },
                    'chair': {
                        mainTab: 'furniture-tab',
                        subTab: 'chair-subtab'
                    },
                    'table': {
                        mainTab: 'furniture-tab',
                        subTab: 'table-subtab'
                    },
                    'wall unit': {
                        mainTab: 'furniture-tab',
                        subTab: 'other-subtab'
                    },

                    //TABS KEYWORDS
                    'appliances': {
                        mainTab: 'appliances-tab',
                        subTab: 'tv-subtab'
                    },
                    'kitchen': {
                        mainTab: 'kitchen-tab',
                        subTab: 'kitchen-subtab'
                    },
                    'bathroom': {
                        mainTab: 'kitchen-tab',
                        subTab: 'bathroom-subtab'
                    },
                    'boxes': {
                        mainTab: 'boxes-tab',
                        subTab: 'carton-subtab'
                    },
                    'bags': {
                        mainTab: 'boxes-tab',
                        subTab: 'bags-subtab'
                    },
                    'vehicle': {
                        mainTab: 'vehicle-tab',
                        subTab: 'vehicle-subtab'
                    },
                    //APPLIANCES KEYWORDS
                    'tv': {
                        mainTab: 'appliances-tab',
                        subTab: 'tv-subtab'
                    },
                    'fridge': {
                        mainTab: 'appliances-tab',
                        subTab: 'fridge-subtab'
                    },
                    'AC': {
                        mainTab: 'appliances-tab',
                        subTab: 'ac-subtab'
                    },
                    'cooler': {
                        mainTab: 'appliances-tab',
                        subTab: 'ac-subtab'
                    },
                    'fan': {
                        mainTab: 'appliances-tab',
                        subTab: 'ac-subtab'
                    },
                    'computer': {
                        mainTab: 'appliances-tab',
                        subTab: 'computer-subtab'
                    },
                    'printer': {
                        mainTab: 'appliances-tab',
                        subTab: 'computer-subtab'
                    },
                    'home': {
                        mainTab: 'appliances-tab',
                        subTab: 'home-subtab'
                    },
                    //  BOXES KEYWORDS
                    'carton': {
                        mainTab: 'boxes-tab',
                        subTab: 'carton-subtab'
                    },
                    'gunny': {
                        mainTab: 'boxes-tab',
                        subTab: 'gbags-subtab'
                    },
                    'gunny bags': {
                        mainTab: 'boxes-tab',
                        subTab: 'gbags-subtab'
                    },
                    'bags': {
                        mainTab: 'boxes-tab',
                        subTab: 'bags-subtab'
                    },
                    'trunk': {
                        mainTab: 'boxes-tab',
                        subTab: 'trunk-subtab'
                    },
                    //VEHICLE KEYWORDS
                    'gym': {
                        mainTab: 'vehicle-tab',
                        subTab: 'gym-subtab'
                    },
                    'gym equipments': {
                        mainTab: 'vehicle-tab',
                        subTab: 'gym-subtab'
                    },
                    'gym equipment': {
                        mainTab: 'vehicle-tab',
                        subTab: 'gym-subtab'
                    },
                    'instrument': {
                        mainTab: 'vehicle-tab',
                        subTab: 'instrument-subtab'
                    },
                    'instruments': {
                        mainTab: 'vehicle-tab',
                        subTab: 'instrument-subtab'
                    },
                    'plant': {
                        mainTab: 'vehicle-tab',
                        subTab: 'plant-subtab'
                    },
                    'plants': {
                        mainTab: 'vehicle-tab',
                        subTab: 'plant-subtab'
                    },
                    'inventory': {
                        mainTab: 'vehicle-tab',
                        subTab: 'inventory-subtab'
                    },
                    'battery': {
                        mainTab: 'vehicle-tab',
                        subTab: 'inventory-subtab'
                    },

                };

                function activateTabs(mainTabId, subTabId) {

                    if (mainTabId) {
                        const mainTabElement = new bootstrap.Tab(document.getElementById(mainTabId));
                        mainTabElement.show();
                    }

                    if (subTabId) {
                        const subTabElement = new bootstrap.Tab(document.getElementById(subTabId));
                        subTabElement.show();
                    }
                }


                function activateTabBasedOnSearch(searchTerm) {
                    const term = searchTerm.toLowerCase().trim();


                    if (tabMapping.hasOwnProperty(term)) {
                        const tabs = tabMapping[term];


                        const mainTabElement = new bootstrap.Tab(document.getElementById(tabs.mainTab));
                        mainTabElement.show();


                        const subTabElement = new bootstrap.Tab(document.getElementById(tabs.subTab));
                        subTabElement.show();
                    } else {
                        console.log('No matching tab found for the search term.');
                    }
                }


                function updateSearchLink() {
                    const inputValue = inputField.value.trim();
                    const searchURL = "{{ route('booking_search', ['search' => '__placeholder__']) }}";
                    const updatedURL = searchURL.replace('__placeholder__', encodeURIComponent(inputValue));

                    searchLink.setAttribute('href', updatedURL);


                    activateTabBasedOnSearch(inputValue);
                }


                searchLink.addEventListener('click', function(event) {
                    event.preventDefault();
                    updateSearchLink();

                });
            </script>
            <script>
                function highlightAndShowInTab(searchTerm) {
                    const term = searchTerm.toLowerCase().trim();

                    const allTabs = document.querySelectorAll('.tab-pane');
                    let matchFound = false;


                    allTabs.forEach(tab => {
                        const itemsInTab = tab.querySelectorAll('.row');

                        let subTabMatchFound = false;


                        itemsInTab.forEach(item => {
                            const bTag = item.querySelector('b');
                            if (bTag) {
                                const itemText = bTag.textContent.toLowerCase();

                                if (itemText.includes(term)) {

                                    bTag.style.backgroundColor = 'white';
                                    bTag.style.color = 'black';
                                    item.style.display = 'flex';
                                    subTabMatchFound = true;
                                    matchFound = true;
                                } else {
                                    item.style.display = 'none';
                                }
                            }
                        });

                        if (subTabMatchFound) {
                            tab.classList.add('active', 'show');
                        } else {
                            tab.classList.remove('active', 'show');
                        }
                    });

                    // if (!matchFound) {
                    //     alert('Item not found'); // Optionally alert the user if no match is found
                    // }
                }


                function searchAndShowAll() {
                    const searchInput = document.getElementById('item-search'); // Get the search input element
                    const searchTerm = searchInput.value; // Get the search term

                    highlightAndShowInTab(searchTerm);
                }


                document.getElementById('search-link').addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent the default link behavior
                    searchAndShowAll();
                });
            </script>


            <script>
                document.addEventListener('DOMContentLoaded', function() {

                    var furnitureTab = new bootstrap.Tab(document.querySelector('a[href="#tab-1"]'));
                    furnitureTab.show();


                    var sofaSubTab = new bootstrap.Tab(document.querySelector('a[href="#subtab-1"]'));
                    sofaSubTab.show();
                });
            </script>
        </div>






        {{-- ====================================== Tab 4 ================================= --}}

        <div class="mt-3">
            <x-auth.card card-header="From">
                <x-slot:header-custom>
                    <a href="{{ route('tab4s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
                        class="btn btn-danger m-2 text-white" rel="noopener noreferrer"
                        style="text-decoration: none; color: white;"
                        onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='#dc3545'; this.style.color='white';">
                        <i class="align-middle me-1 fas fa-plus"></i> Edit
                    </a>
                </x-slot>

                <div id="stops-wrapper">
                    @foreach (json_decode($data->tab4->full_address_from) as $index => $fullAddress)
                        <div class="stop-section">
                            <div class="row custom-inline-form">

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold" for="moving_date">{{ __('Full Address') }}</label>
                                        <p>{{ $fullAddress }}</p> <!-- Displaying the full address -->
                                    </div>
                                </div>

                                <!-- Size Dropdown -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold" for="size">{{ __('Size') }}</label>
                                        <p>
                                            @php
                                                $sizes = is_string($data?->tab4?->size)
                                                    ? json_decode($data->tab4->size)
                                                    : $data->tab4->size;
                                            @endphp
                                            {{ $sizes[$index] ?? __('Select Size') }}
                                            <!-- Displaying size -->
                                        </p>
                                    </div>
                                </div>

                                <!-- Floor Dropdown -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold" for="floor">{{ __('Floor') }}</label>
                                        <p>
                                            {{ json_decode($data?->tab4?->floor_from)[$index] ?? __('N/A') }}
                                            <!-- Displaying floor -->
                                        </p>
                                    </div>
                                </div>

                                <!-- Lift Available Dropdown -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold" for="lift">{{ __('Lift Available') }}</label>
                                        <p>
                                            {{ json_decode($data?->tab4?->lift_from)[$index] ?? __('N/A') }}
                                            <!-- Displaying lift option -->
                                        </p>
                                    </div>
                                </div>

                                <!-- Distance from Vehicle to Stairs Dropdown -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="fw-bold"
                                            for="distance">{{ __('Distance from vehicle to stairs') }}</label>
                                        <p>
                                            {{ json_decode($data?->tab4?->distance_from)[$index] ?? __('N/A') }}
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








        {{-- ====================================== Tab 5 ================================= --}}
        <div class="mt-3">

            <x-auth.card card-header="To">
                <x-slot:header-custom>
                    <a href="{{ route('tab5s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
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
                    <a href="{{ route('tab6s.edit', ['id' => $data?->tab2?->id, 'company_id' => request()->company_id, 'booking_id' => request()->booking_id]) }}"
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
                    $isSpecialItemsYes = $data?->tab6?->special_items === 'yes';
                    $isSpecialItemsNo = $data?->tab6?->special_items === 'no';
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
                                placeholder="{{ __('Specify special items here') }}" rows="4" disabled>{{ $data?->tab6?->special_item_details ?? '' }}</textarea>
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
            @if (auth()->check() &&
                    auth()->user()->hasRole(Constants::COMPANY))
                {{-- ====================================== Tab 7 ================================= --}}
        </div>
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
                                <p>{{ $data?->tab7?->amounts[$index] ?? __('N/A') }}</p> <!-- Displaying the amount -->
                            </div>
                            <div class="col">
                                <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                                <p>{{ $data?->tab7?->quantities[$index] ?? __('N/A') }}</p>
                                <!-- Displaying the quantity -->
                            </div>
                            <div class="col">
                                <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                                <p>{{ $data?->tab7?->notes[$index] ?? __('N/A') }}</p> <!-- Displaying the note -->
                            </div>
                            <div class="col-auto pt-3">
                                <!-- Remove the button or keep it as needed -->
                                <!-- <button type="button" class="btn btn-success add-service-btn">+</button> -->
                            </div>
                        </div>
                    @endforeach
                </div>



            </x-auth.card>

            {{-- ====================================== Tab 8 ================================= --}}
        </div>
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
                <div class="mb-3">
                    <label class="fw-bold" style="color: black;">{{ __('Note for Customer') }}</label>
                    <p>{{ $data?->tab8?->note_for_customer ?? __('N/A') }}</p>
                    <!-- Displaying the note for customer -->
                </div>

                <div class="mb-3">
                    <label class="fw-bold" style="color: black;">{{ __('Note for Company') }}</label>
                    <p>{{ $data?->tab8?->note_for_company ?? __('N/A') }}</p> <!-- Displaying the note for company -->
                </div>



            </x-auth.card>

            {{-- ====================================== Tab 9 ================================= --}}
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
                            <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                            <p>{{ $data?->tab9?->amount ?? __('N/A') }}</p> <!-- Displaying the amount -->
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Premium') }}</label>
                            <p>{{ $data?->tab9?->premium ?? __('N/A') }}</p> <!-- Displaying the premium -->
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                            <p>{{ $data?->tab9?->type ?? __('N/A') }}</p> <!-- Displaying the type -->
                        </div>
                    </div>
                </div>

            </x-auth.card>

            {{-- ====================================== Tab 10 ================================= --}}
            {{-- ====================================== Tab 10 ================================= --}}
        </div>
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
                <div class="mb-3">
                    <?php 
    // Define the options for the radio buttons
    $options = [
        'save' => __('Save'),
        'quote' => __('Quote'),
    ];

    // Loop through the options and render only the checked one
    foreach ($options as $value => $label):
        $isChecked = $data->tab10->save_or_quote === $value;
    ?>
                    <?php if ($isChecked): ?>
                    <div class="form-check">
                        <input type="radio" id="<?= $value ?>_option" name="save_or_quote" value="<?= $value ?>"
                            class="form-check-input" checked disabled>
                        <label for="<?= $value ?>_option" class="form-check-label"><?= $label ?></label>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <style>
                    /* Custom CSS to change the color of the checked radio button */
                    .form-check-input:checked {
                        background-color: blue;
                        /* Color for the checked state */
                        border-color: blue;
                        /* Border color for the checked state */
                    }

                    /* Optional: Change the radio button's color on hover, if desired */
                    .form-check-input:hover {
                        cursor: not-allowed;
                        /* Indicate that it's disabled */
                    }

                    /* Custom style for labels */
                    .label-bold-black {
                        font-weight: bold;
                        color: black;
                        /* Set text color to black */
                    }
                </style>

                <div id="quote_form"
                    style="display: {{ $data->tab10->save_or_quote === 'quote' ? 'block' : 'none' }};">
                    <div class="row mb-3">
                        <div class="col text-center">
                            <label class="label-bold-black">{{ __('SR#') }}</label>
                        </div>
                        <div class="col text-center">
                            <label class="label-bold-black">{{ __('Particular') }}</label>
                        </div>
                        <div class="col text-center">
                            <label class="label-bold-black">{{ __('Unit') }}</label>
                        </div>
                        <div class="col text-center">
                            <label class="label-bold-black">{{ __('Amount') }}</label>
                        </div>
                    </div>

                    @foreach ($data->tab10->particulars as $index => $particular)
                        <div class="row mb-3">
                            <div class="col text-center">
                                <p class="form-control" style="border: none; background: transparent;">
                                    {{ $index + 1 }}</p>
                            </div>
                            <div class="col text-center">
                                <p class="form-control" style="border: none; background: transparent;">
                                    {{ $particular }}</p>
                            </div>
                            <div class="col text-center">
                                <p class="form-control" style="border: none; background: transparent;">
                                    {{ $data?->tab10?->units[$index] ?? '' }}</p>
                            </div>
                            <div class="col text-center">
                                <p class="form-control" style="border: none; background: transparent;">
                                    {{ $data?->tab10?->amounts[$index] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>



            </x-auth.card>
            @endif
        </div>
        <x-auth.input-button btn-class="mb-3 mt-3 btn-primary w-100" btn-type="submit"
            btn-value="{{ __('Submit') }}" />
    </x-auth.form>
</x-new-bookings>
