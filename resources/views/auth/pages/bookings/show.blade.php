@php
    use App\Helper\BookingStatus;
@endphp

<x-layouts.auth page-title="Booking Details" sub-title="This is the booking details of Mr./Miss {{ $data?->name }}">
    <x-auth.card card-header="{{ $data?->company->name }}">

        <div class="row">
            <div class="col-md-3">
                <div class="text-muted">Job No.</div>
                <strong>{{ $data?->job_no }}</strong>
            </div>
            <div class="col-md-3 text-center">
                <div class="text-muted">Current Status</div>
                <strong>{{ $data?->status }}</strong>
            </div>
            <div class="col-md-3 text-md-end">
                <div class="text-muted">Request Date</div>
                <strong>{{ $data?->created_date }}</strong>
            </div>
        </div>
        <hr />

        <div class="row">
            <div class="col-md-6">
                <p class="mt-2"><i class="me-2 fa fa-phone" aria-hidden="true"></i> {{ $data?->mobile_number }}
                </p>
                <p class="mt-2"><i class="me-2 fab fa-fw fa-whatsapp" aria-hidden="true"></i>
                    {{ $data?->whatsaap }}</p>
                <p class="mt-2"><i class="me-2 fa fa-envelope" aria-hidden="true"></i> {{ $data?->email }}</p>
            </div>
            <div class="col-md-6 text-end">
                <p class="mt-2"><i class="me-2 fa fa-user" aria-hidden="true"></i>Assigned Employee
                    <strong>{{ $data?->representative_name() }}</strong>
                </p>

                <p class="mt-2">
                    <i class="me-2 fa fa-building" aria-hidden="true"></i>From
                    <strong>{{ $data?->from }}</strong>
                </p>

                <p class="mt-2">
                    <i class="me-2 fa fa-building" aria-hidden="true"></i>To
                    <strong>{{ $data?->to }}</strong>
                </p>
            </div>
        </div>
        <hr />

        <div class="row">
            <div class="col-md-3">
                <div class="text-muted">Service Type</div>
                <strong>{{ is_array($data?->service_type) ? implode(', ', $data?->service_type) : $data?->service_type }}</strong>

            </div>
            <div class="col-md-3 text-center">
                <div class="text-muted">Moving Date</div>
                <strong>{{ $data?->tab2?->moving }}</strong>
            </div>
            <div class="col-md-3 text-md-end">
                <div class="text-muted">Time</div>
                <strong>{{ $data?->tab2?->time }}</strong>
            </div>
        </div>
        <hr />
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
                $data?->bed?->double_bed_dismantallable > 0 ||
                    $data?->bed?->double_bed_non_dismantallable > 0 ||
                    $data?->bed?->single_bed_dismantallable > 0 ||
                    $data?->bed?->single_bed_non_dismantallable > 0 ||
                    $data?->bed?->bunk_bed > 0 ||
                    $data?->bed?->folding_cot > 0 ||
                    $data?->bed?->diwan > 0 ||
                    $data?->bed?->hospital_bed > 0 ||
                    $data?->bed?->diwan_cum_bed > 0 ||
                    $data?->bed?->baby_bed > 0 ||
                    $data?->bed?->cradle > 0)
                @php
                    $isBed = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if (
                $data?->table?->office_table > 0 ||
                    $data?->table?->study_table > 0 ||
                    $data?->table?->computer_table > 0 ||
                    $data?->table?->center_table > 0 ||
                    $data?->table?->teapoy_table > 0 ||
                    $data?->table?->dinning_table > 0 ||
                    $data?->table?->bed_side_table > 0 ||
                    $data?->table?->side_table > 0 ||
                    $data?->table?->corner_table > 0 ||
                    $data?->table?->folding_table_small > 0 ||
                    $data?->table?->folding_table_big > 0 ||
                    $data?->table?->console_table > 0 ||
                    $data?->table?->plastic_table > 0)
                @php
                    $isTable = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if (
                $data?->chair?->plastic_chair > 0 ||
                    $data?->chair?->dinning_table_chair > 0 ||
                    $data?->chair?->office_chair > 0 ||
                    $data?->chair?->computer_chair > 0 ||
                    $data?->chair?->rocking_chair > 0 ||
                    $data?->chair?->bean_bag > 0 ||
                    $data?->chair?->puffy > 0 ||
                    $data?->chair?->folding_chair > 0 ||
                    $data?->chair?->bench > 0 ||
                    $data?->chair?->wooden_chair > 0 ||
                    $data?->chair?->cane_chair > 0)
                @php
                    $isChair = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if (
                $data?->others?->wall_unit > 0 ||
                    $data?->others?->tv_unit > 0 ||
                    $data?->others?->small_bookshelf > 0 ||
                    $data?->others?->big_bookshelf > 0 ||
                    $data?->others?->crockery_unit > 0 ||
                    $data?->others?->glass_showcase > 0 ||
                    $data?->others?->showcase > 0 ||
                    $data?->others?->marble_mandir_big > 0 ||
                    $data?->others?->marble_mandir_medium > 0 ||
                    $data?->others?->wooden_mandir > 0 ||
                    $data?->others?->dressing_table > 0 ||
                    $data?->others?->shoe_rack > 0 ||
                    $data?->others?->bar_unit > 0 ||
                    $data?->others?->mirror > 0 ||
                    $data?->others?->corner_stand > 0 ||
                    $data?->others?->bar_trolley > 0 ||
                    $data?->others?->file_rack > 0)
                @php
                    $isOthers = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if ($hasFurniture)
                <h3 style="color: red;">Furniture</h3>
            @endif

            @if ($isSofa)
                <h3>Sofa</h3>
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
            <h3>Bed</h3>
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
                @if (is_array($data?->bed) && array_key_exists($key, $data->bed) && $data->bed[$key] > 0)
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
                    @if (is_array($data?->almirah) && array_key_exists($key, $data->almirah) && $data->almirah[$key] > 0)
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
                @if (is_array($data?->materess) && array_key_exists($key, $data->materess) && $data->materess[$key] > 0)
                    <div class="col-md-3">
                        <div class="text-muted">{{ $label }}</div>
                        <strong>{{ $data->materess[$key] }}</strong>
                    </div>
                @endif
            @endforeach
        </div>

        @if ($isChair)
            <h3>Chair</h3>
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
                @if (is_array($data?->chair) && array_key_exists($key, $data->chair) && $data->chair[$key] > 0)
                    <div class="col-md-3">
                        <div class="text-muted">{{ $label }}</div>
                        <strong>{{ $data->chair[$key] }}</strong>
                    </div>
                @endif
            @endforeach
        </div>
        @if ($isTable)
            <h3>Table</h3>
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
            @foreach ($tableTypes as $key => $label)
                @if (is_array($data?->table) && array_key_exists($key, $data->table) && $data->table[$key] > 0)
                    <div
                        class="col-md-3 {{ $loop->index === 1 ? 'text-center' : ($loop->index === 2 ? 'text-md-end' : '') }}">
                        <div class="text-muted">{{ $label }}</div>
                        <strong>{{ $data->table[$key] }}</strong>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="row">
            @if (is_array($data?->table) && array_key_exists('plastic_table', $data->table) && $data->table['plastic_table'] > 0)
                <div class="col-md-3">
                    <div class="text-muted">Plastic Table</div>
                    <strong>{{ $data->table['plastic_table'] }}</strong>
                </div>
            @endif
        </div>
        @if ($isOthers)
            <h3>Others</h3>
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
                @if (is_array($data?->others) && array_key_exists($key, $data->others) && $data->others[$key] > 0)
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
            <h3 style="color: red">Appliances</h3>
        @endif



        <div class="row">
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
            <h3 style="color: red">Kitchen/Bathroom</h3>
        @endif

        {{-- <div class="row">
        @if ($showKitchenUtilities)
            <h4>Kitchen Utilities</h4>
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
            <h4>Bathroom Utilities</h4>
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
            <h3 style="color: red">Boxes/Bags</h3>
        @endif

        <div class="row">
            @if ($showCartonItems)
                <h4>Carton Items</h4>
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
                <h4>Gunny Bag Items</h4>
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
                <h4>Suitcase Bag Items</h4>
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
                <h4>Trunk Items</h4>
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
            $hasVehicles = false;
            $hasExerciseItems = false;
            $hasMusicalItems = false;
            $hasPlants = false;

            // Check for items in each category
            foreach ($vehicleItems as $key => $label) {
                if (!empty($data->vehicle[$key]) && $data->vehicle[$key] > 0) {
                    $hasVehicles = true;
                }
            }

            foreach ($exerciseItems as $key => $label) {
                if (!empty($data->gym_equipment[$key]) && $data->gym_equipment[$key] > 0) {
                    $hasExerciseItems = true;
                }
            }

            foreach ($musicalItems as $key => $label) {
                if (!empty($data->musical_instrument[$key]) && $data->musical_instrument[$key] > 0) {
                    $hasMusicalItems = true;
                }
            }

            foreach ($plantItems as $key => $label) {
                if (!empty($data->plant[$key]) && $data->plant[$key] > 0) {
                    $hasPlants = true;
                }
            }
        @endphp

        @if ($hasVehicles || $hasExerciseItems || $hasMusicalItems || $hasPlants)
            <h3 style="color: red">Others/Vehicle</h3>
        @endif

        <div class="row">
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

        {{-- @dump($data->invertor) --}}
        <hr />



{{--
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
                $data?->sofa->single_seater_sofa > 0 ||
                    $data?->sofa->twoseatersofa > 0 ||
                    $data?->sofa->threeseatersofa > 0 ||
                    $data?->sofa->fourseatersofa > 0 ||
                    $data?->sofa->fiveseatersofa > 0 ||
                    $data?->sofa->sixseatersofa > 0 ||
                    $data?->sofa->reclinersofa > 0 ||
                    $data?->sofa->sofa_cum_bed > 0 ||
                    $data?->sofa->l_shape_sofa > 0 ||
                    $data?->sofa->puffy > 0 ||
                    $data?->sofa->settee > 0)
                @php
                    $isSofa = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if (
                $data?->bed?->double_bed_dismantallable > 0 ||
                    $data?->bed?->double_bed_non_dismantallable > 0 ||
                    $data?->bed?->single_bed_dismantallable > 0 ||
                    $data?->bed?->single_bed_non_dismantallable > 0 ||
                    $data?->bed?->bunk_bed > 0 ||
                    $data?->bed?->folding_cot > 0 ||
                    $data?->bed?->diwan > 0 ||
                    $data?->bed?->hospital_bed > 0 ||
                    $data?->bed?->diwan_cum_bed > 0 ||
                    $data?->bed?->baby_bed > 0 ||
                    $data?->bed?->cradle > 0)
                @php
                    $isBed = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if (
                $data?->table?->office_table > 0 ||
                    $data?->table?->study_table > 0 ||
                    $data?->table?->computer_table > 0 ||
                    $data?->table?->center_table > 0 ||
                    $data?->table?->teapoy_table > 0 ||
                    $data?->table?->dinning_table > 0 ||
                    $data?->table?->bed_side_table > 0 ||
                    $data?->table?->side_table > 0 ||
                    $data?->table?->corner_table > 0 ||
                    $data?->table?->folding_table_small > 0 ||
                    $data?->table?->folding_table_big > 0 ||
                    $data?->table?->console_table > 0 ||
                    $data?->table?->plastic_table > 0)
                @php
                    $isTable = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if (
                $data?->chair?->plastic_chair > 0 ||
                    $data?->chair?->dinning_table_chair > 0 ||
                    $data?->chair?->office_chair > 0 ||
                    $data?->chair?->computer_chair > 0 ||
                    $data?->chair?->rocking_chair > 0 ||
                    $data?->chair?->bean_bag > 0 ||
                    $data?->chair?->puffy > 0 ||
                    $data?->chair?->folding_chair > 0 ||
                    $data?->chair?->bench > 0 ||
                    $data?->chair?->wooden_chair > 0 ||
                    $data?->chair?->cane_chair > 0)
                @php
                    $isChair = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if (
                $data?->others?->wall_unit > 0 ||
                    $data?->others?->tv_unit > 0 ||
                    $data?->others?->small_bookshelf > 0 ||
                    $data?->others?->big_bookshelf > 0 ||
                    $data?->others?->crockery_unit > 0 ||
                    $data?->others?->glass_showcase > 0 ||
                    $data?->others?->showcase > 0 ||
                    $data?->others?->marble_mandir_big > 0 ||
                    $data?->others?->marble_mandir_medium > 0 ||
                    $data?->others?->wooden_mandir > 0 ||
                    $data?->others?->dressing_table > 0 ||
                    $data?->others?->shoe_rack > 0 ||
                    $data?->others?->bar_unit > 0 ||
                    $data?->others?->mirror > 0 ||
                    $data?->others?->corner_stand > 0 ||
                    $data?->others?->bar_trolley > 0 ||
                    $data?->others?->file_rack > 0)
                @php
                    $isOthers = true;
                    $hasFurniture = true; // Mark that there is furniture
                @endphp
            @endif

            @if ($hasFurniture)
                <h6 style="color: #b22222; margin-top: 10px;   margin-bottom:10px;">Furniture</h6>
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
                @if ($data?->bed[$key] > 0)
                    <div class="col-md-3">
                        <div class="text-muted">{{ $label }}</div>
                        <strong>{{ $data?->bed[$key] }}</strong>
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
            <h6 style="color: #b22222; margin-top: 10px; margin-bottom: 10px;">Appliances</h6>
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
            <h6 style="color: #b22222; margin-top: 10px;   margin-bottom:10px;">Kitchen/Bathroom</h6>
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

        {{-- @if ($showBathroomUtilities)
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
            <h6 style="color: #b22222; margin-top: 10px;   margin-bottom:10px;">Boxes/Bags</h6>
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
        @endif --}}




        {{-- <div class="row">

            <h3>From</h3>

            @php
                // Decode the JSON attributes once for efficiency
                $fullAddresses = json_decode($data?->tab4?->full_address_from ?? '[]', true);
                $sizes = json_decode($data?->tab4?->size ?? '[]', true);
                $floors = json_decode($data?->tab4?->floor_from ?? '[]', true);
                $lifts = json_decode($data?->tab4?->lift_from ?? '[]', true);
                $distances = json_decode($data?->tab4?->distance_from ?? '[]', true);
            @endphp

            @foreach ($fullAddresses as $index => $fullAddressFrom)
                <div class="col-5">
                    <div><strong>Full Address: {{ $fullAddressFrom }}</strong></div>

                    <div><strong>Size:
                            @if (isset($sizes[$index]))
                                {{ is_array($sizes[$index]) ? implode(', ', $sizes[$index]) : $sizes[$index] }}
                            @else
                                N/A
                            @endif
                        </strong></div>

                    <div><strong>Floor: {{ $floors[$index] ?? 'N/A' }}</strong></div>
                    <div><strong>Lift: {{ $lifts[$index] ?? 'N/A' }}</strong></div>
                    <div class="mb-2"><strong>Distance: {{ $distances[$index] ?? 'N/A' }}</strong></div>
                </div>
            @endforeach

        </div> --}}



        <hr>
        {{-- <div class="row">
            <h3>To</h3>


            @php
                // Function to ensure we're decoding a JSON string properly
function safeJsonDecode($value)
{
    return is_string($value) ? json_decode($value, true) : (array) $value;
}

// Decode the JSON attributes once for efficiency
$fullAddresses = safeJsonDecode($data?->tab5?->full_address_to ?? '[]');
$sizes = safeJsonDecode($data?->tab5?->size ?? '[]');
$floors = safeJsonDecode($data?->tab5?->floor_to ?? '[]');
$lifts = safeJsonDecode($data?->tab5?->lift_to ?? '[]');
$distances = safeJsonDecode($data?->tab5?->distance_to ?? '[]');
            @endphp

            @foreach ($fullAddresses as $index => $fullAddressTo)
                <div class="col-5">
                    <div><strong>Full Address: {{ $fullAddressTo }}</strong></div>

                    <div><strong>Size:
                            @if (isset($sizes[$index]))
                                {{ is_array($sizes[$index]) ? implode(', ', $sizes[$index]) : $sizes[$index] }}
                            @else
                                N/A
                            @endif
                        </strong></div>


                    <div><strong>Floor: {{ $floors[$index] ?? 'N/A' }}</strong></div>
                    <div><strong>Lift: {{ $lifts[$index] ?? 'N/A' }}</strong></div>
                    <div class="mb-2"><strong>Distance: {{ $distances[$index] ?? 'N/A' }}</strong></div>
                </div>
            @endforeach
        </div> --}}




        <hr />
        <div class="row">
            <div class="row">
                <h3>Addetional Details</h3>
                <div class="col-md-3">
                    <div class="text-muted">Special Items</div>
                    <strong>
                        {{ $data?->tab6?->special_items === 'yes' ? 'Yes' : 'No' }}
                    </strong>
                </div>
                @if ($data?->tab6?->special_items === 'yes')
                    <div class="col-md-8">
                        <div class="text-muted">Special Item Details</div>
                        <strong>{{ $data?->tab6?->special_item_details ?? 'N/A' }}</strong>
                    </div>
                @endif
            </div>
        </div>
        <hr />

        <div class="row">
            <h3>Additional Services</h3>
            <div id="additional-services-wrapper">
                @if (!empty($data->tab7['services']))
                    @foreach ($data->tab7['services'] as $index => $service)
                        <div class="row mb-2">
                            <div class="col-md-3">
                                <div class="text-muted">Service Type</div>
                                <strong>
                                    {{ ucfirst(str_replace('_', ' ', $service)) }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="text-muted">Amount</div>
                                <strong>
                                    {{ $data->tab7['amounts'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted">Quantity</div>
                                <strong>
                                    {{ $data->tab7['quantities'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted">Notes</div>
                                <strong>
                                    {{ $data->tab7['notes'][$index] ?? 'N/A' }}
                                </strong>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-muted">No additional services selected.</div>
                @endif
            </div>
        </div>
        <hr>
        <div class="row mb-2">
            <div class="row">
                <h3>Note</h3>
                <div class="col-md-3 ">
                    <div class="text-muted">Note for Customer</div>
                    <strong>{{ $data?->tab8?->note_for_customer }}</strong>
                </div>
                <div class="col-md-3 text-center">
                    <div class="text-muted">Note for Company</div>
                    <strong>{{ $data?->tab8?->note_for_company }}</strong>
                </div>
            </div>
            <hr />

            <div class="row mb-2">
                <div class="row">
                    <h3>Insurance</h3>
                    <div class="col-md-3">
                        <div class="text-muted">Amount</div>
                        <strong>{{ $data?->tab9?->amount }}</strong>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted">Premium</div>
                        <strong>{{ $data?->tab9?->premium }}</strong>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted">Type</div>
                        <strong>{{ $data?->tab9?->type }}</strong>
                    </div>
                </div>
                <hr />
                <div class="mb-3">
                    @if (!empty($data?->tab10?->particulars))
                        <div id="quote_form"
                            style="display: {{ $data?->tab10?->save_or_quote === 'quote' ? 'block' : 'none' }};">
                            <h4 style="color: red;">{{ __('Quote') }}</h4>
                            <div class="row">
                                <h3>{{ __('Particulars') }}</h3>
                                <div id="quote-wrapper">

                                    <div class="row mb-2">
                                        <div class="col-md-3">
                                            <div class="text-muted">SR#</div>

                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-muted">{{ __('Particular') }}</div>

                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="text-muted">{{ __('Unit') }}</div>

                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="text-muted">{{ __('Amount') }}</div>

                                        </div>
                                    </div>
                                    @foreach ($data?->tab10?->particulars as $index => $particular)
                                        <div class="row mb-2">
                                            <div class="col-md-3">
                                                <strong>{{ $index + 1 }}</strong>
                                            </div>
                                            <div class="col-md-3">
                                                <strong>{{ $particular }}</strong>
                                            </div>
                                            <div class="col-md-3 text-center">

                                                <strong>{{ $data?->tab10?->units[$index] ?? 'N/A' }}</strong>
                                            </div>
                                            <div class="col-md-3 text-center">

                                                <strong>{{ $data?->tab10?->amounts[$index] ?? 'N/A' }}</strong>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                            <hr />
                        </div>
                    @else
                        <div class="text-muted">No particulars available.</div>
                    @endif
                </div>

    </x-auth.card>
</x-layouts.auth>
