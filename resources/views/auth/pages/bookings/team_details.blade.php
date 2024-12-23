<x-new-bookings page-title="WhatsApp Details">
    <div class="container my-4">
        @php
            $permissions = json_decode($data?->bookings_permissions?->permissions, true);
            // dd($permissions);
        @endphp

        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0 text-white">Company & Job Details</h5>
            </div>
            <div class="card-body">
                <p><strong>Company Name:</strong> {{ $data?->company?->name }}</p>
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

        <!-- Service Type & Options Section -->
        {{-- <div class="card mb-4">
            <div class="card-header bg-secondary  text-white">
                <h5 class="mb-0 text-white">Additional Services</h5>
            </div>
            <div class="card-body">
                @if (is_array($data?->service_type))
                    <p><strong>Service Type:</strong>
                        @foreach ($data?->service_type as $service)
                            {{ $service }}
                            @if (!$loop->last)
                                ,
                            @endif
                        @endforeach
                    </p>
                @endif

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
                <p><strong>Status:</strong> {{ ucfirst($data?->status) }}</p>
            </div>
        </div> --}}


        {{-- inventory --}}
        @if (
            $data?->sofa?->twoseatersofa > 0 ||
                $data?->sofa?->threeseatersofa > 0 ||
                $data?->sofa?->fourseatersofa > 0 ||
                $data?->sofa?->fiveseatersofa > 0 ||
                $data?->sofa?->sixseatersofa > 0 ||
                $data?->sofa?->reclinersofa > 0 ||
                $data?->sofa?->sofa_cum_bed > 0 ||
                $data?->sofa?->l_shape_sofa > 0 ||
                $data?->sofa?->puffy > 0 ||
                $data?->sofa?->settee > 0 ||
                ($data?->bed?->double_bed_dismantallable > 0 ||
                    $data?->bed?->double_bed_non_dismantallable > 0 ||
                    $data?->bed?->single_bed_dismantallable > 0 ||
                    $data?->bed?->single_bed_non_dismantallable > 0 ||
                    $data?->bed?->bunk_bed > 0 ||
                    $data?->bed?->folding_cot > 0 ||
                    $data?->bed?->diwan > 0 ||
                    $data?->bed?->hospital_bed > 0 ||
                    $data?->bed?->diwan_cum_bed > 0 ||
                    $data?->bed?->baby_bed > 0 ||
                    $data?->bed?->cradle > 0) ||
                ($data?->materess?->single_mattress_foldable > 0 ||
                    $data?->materess?->single_mattress_non_foldable > 0 ||
                    $data?->materess?->double_mattress_foldable > 0 ||
                    $data?->materess?->double_mattress_non_foldable > 0) ||
                ($data?->almirah?->half_size_almirah > 0 ||
                    $data?->almirah?->double_door_metal_almirah > 0 ||
                    $data?->almirah?->double_door_wooden_almirah > 0 ||
                    $data?->almirah?->double_door_plastic_almirah > 0 ||
                    $data?->almirah?->three_door_wooden_almirah > 0 ||
                    $data?->almirah?->three_door_metal_almirah > 0 ||
                    $data?->almirah?->three_door_plastic_almirah > 0 ||
                    $data?->almirah?->four_door_wooden_almirah > 0 ||
                    $data?->almirah?->four_door_metal_almirah > 0) ||
                $data?->sofa?->twoseatersofa > 0 ||
                $data?->sofa?->threeseatersofa > 0 ||
                $data?->sofa?->fourseatersofa > 0 ||
                $data?->sofa?->fiveseatersofa > 0 ||
                $data?->sofa?->sixseatersofa > 0 ||
                $data?->sofa?->reclinersofa > 0 ||
                $data?->sofa?->sofa_cum_bed > 0 ||
                $data?->sofa?->l_shape_sofa > 0 ||
                $data?->sofa?->puffy > 0 ||
                $data?->sofa?->settee > 0 ||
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
                $data?->bed?->cradle > 0 ||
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
                $data?->chair?->cane_chair > 0 ||
                $data?->almirah?->half_size_almirah > 0 ||
                $data?->almirah?->double_door_metal_almirah > 0 ||
                $data?->almirah?->double_door_wooden_almirah > 0 ||
                $data?->almirah?->double_door_plastic_almirah > 0 ||
                $data?->almirah?->three_door_wooden_almirah > 0 ||
                $data?->almirah?->three_door_metal_almirah > 0 ||
                $data?->almirah?->three_door_plastic_almirah > 0 ||
                $data?->almirah?->four_door_wooden_almirah > 0 ||
                $data?->almirah?->four_door_metal_almirah > 0 ||
                $data?->table?->office_table > 0 ||
                $data?->table?->study_table > 0 ||
                $data?->table?->office_table > 0 ||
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
                $data?->table?->plastic_table > 0 ||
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
                $data?->others?->file_rack > 0 ||
                $data?->materess?->single_mattress_foldable > 0 ||
                $data?->materess?->single_mattress_non_foldable > 0 ||
                $data?->materess?->double_mattress_foldable > 0 ||
                $data?->materess?->double_mattress_non_foldable > 0 ||
                $data?->tv?->up_to_28 > 0 ||
                $data?->tv?->from_29_to_43 > 0 ||
                $data?->tv?->from_49_to_55 > 0 ||
                $data?->tv?->above_55 > 0 ||
                $data?->tv?->home_theater > 0 ||
                $data?->fridge?->mini_fridge > 0 ||
                $data?->fridge?->upto_80_ltrs > 0 ||
                $data?->fridge?->medium_300_ltrs > 0 ||
                $data?->fridge?->upto_400_ltrs > 0 ||
                $data?->fridge?->above_450 > 0 ||
                $data?->ac?->ac_split > 0 ||
                $data?->ac?->ac_window > 0 ||
                $data?->ac?->ac_tower > 0 ||
                $data?->ac?->cooler > 0 ||
                $data?->ac?->ceiling_fan > 0 ||
                $data?->ac?->table_fan > 0 ||
                $data?->computer?->computer > 0 ||
                $data?->computer?->printer > 0 ||
                $data?->computer?->scanner > 0 ||
                $data?->homeutility?->swing_machine > 0 ||
                $data?->homeutility?->vacuum_cleaner > 0 ||
                $data?->homeutility?->lamp > 0 ||
                $data?->homeutility?->iron_board > 0 ||
                $data?->homeutility?->dish_antenna > 0 ||
                $data?->homeutility?->decorative_items > 0 ||
                $data?->homeutility?->mirror_big > 0 ||
                $data?->homeutility?->ladder > 0 ||
                $data?->bathroomutility?->washing_machine > 0 ||
                $data?->bathroomutility?->bucket > 0 ||
                $data?->bathroomutility?->tub > 0 ||
                $data?->bathroomutility?->geyser > 0 ||
                $data?->bathroomutility?->bathtub > 0 ||
                $data?->bathroomutility?->water_drum > 0 ||
                $data?->kithchenutility?->kitchen_trolley > 0 ||
                $data?->kithchenutility?->kitchen_wall_unit > 0 ||
                $data?->kithchenutility?->gas_stove > 0 ||
                $data?->kithchenutility?->kitchen_rack > 0 ||
                $data?->kithchenutility?->cooking_range > 0 ||
                $data?->kithchenutility?->gas_cylinder > 0 ||
                $data?->kithchenutility?->microwave_otg > 0 ||
                $data?->kithchenutility?->water_purifier > 0 ||
                $data?->kithchenutility?->dishwasher > 0 ||
                $data?->kithchenutility?->exhaust_fan > 0 ||
                $data?->kithchenutility?->chimney > 0 ||
                $data?->cartoon?->self_packed_boxes > 0 ||
                $data?->cartoon?->company_carton_boxes > 0 ||
                ($data?->gunny_bag?->self_packed_bags > 0 ||
                    $data?->gunny_bag?->company_gunny_bags > 0 ||
                    $data?->gunny_bag?->self_packed_jumbo_plastic_bags > 0) ||
                ($data?->suitcase?->small_suitcase_bags > 0 ||
                    $data?->suitcase?->medium_suitcase_bags > 0 ||
                    $data?->suitcase?->large_suitcase_bags > 0) ||
                ($data?->trunk?->iron_wooden_trunk_small > 0 ||
                    $data?->trunk?->iron_wooden_trunk_medium > 0 ||
                    $data?->trunk?->iron_wooden_trunk_big > 0) ||
                $data?->gunnybag?->self_packed_bags > 0 ||
                $data?->gunnybag?->company_gunny_bags > 0 ||
                $data?->gunnybag?->self_packed_jumbo_plastic_bags > 0 ||
                $data?->suitcase?->small_suitcase_bags > 0 ||
                $data?->suitcase?->medium_suitcase_bags > 0 ||
                $data?->suitcase?->large_suitcase_bags > 0 ||
                $data?->gunnybag?->self_packed_bags > 0 ||
                $data?->gunnybag?->company_gunny_bags > 0 ||
                $data?->gunnybag?->self_packed_jumbo_plastic_bags > 0 ||
                $data?->trunk?->iron_wooden_trunk_small > 0 ||
                $data?->trunk?->iron_wooden_trunk_medium > 0 ||
                $data?->trunk?->iron_wooden_trunk_big > 0 ||
                $data?->vehicle?->cycle > 0 ||
                $data?->vehicle?->scooty > 0 ||
                $data?->vehicle?->bike > 0 ||
                $data?->vehicle?->car > 0 ||
                ($data?->music_intrument?->piano > 0 ||
                    $data?->music_intrument?->guitar > 0 ||
                    $data?->music_intrument?->veena > 0 ||
                    $data?->music_intrument?->tabla > 0 ||
                    $data?->music_intrument?->drums > 0) ||
                ($data?->gym_equipment?->exercise_cycle > 0 ||
                    $data?->gym_equipment?->treadmill > 0 ||
                    $data?->gym_equipment?->weights_dumbbells > 0) ||
                ($data?->plant?->small_plants > 0 || $data?->plant?->medium_plants > 0 || $data?->plant?->big_plants > 0) ||
                $data?->invertor?->invertor > 0 ||
                $data?->vehicle?->cycle > 0 ||
                $data?->vehicle?->scooty > 0 ||
                $data?->vehicle?->bike > 0 ||
                $data?->vehicle?->car > 0 ||
                $data?->gym_equipment?->exercise_cycle > 0 ||
                $data?->gym_equipment?->treadmill > 0 ||
                $data?->gym_equipment?->weights_dumbbells > 0 ||
                $data?->musical_instrument?->piano > 0 ||
                $data?->musical_instrument?->guitar > 0 ||
                $data?->musical_instrument?->veena > 0 ||
                $data?->musical_instrument?->tabla > 0 ||
                $data?->musical_instrument?->drums > 0 ||
                $data?->plant?->small_plants > 0 ||
                $data?->plant?->medium_plants > 0 ||
                $data?->plant?->big_plants > 0 ||
                $data?->invertor?->invertor > 0)

            @if (in_array('items', $permissions))
                <div class="card mb-4">
                    <div class="card-header bg-secondary  text-white">
                        <h5 class="mb-0 text-white">Inventory Details</h5>
                    </div>
                    @if (
                        $data?->sofa?->twoseatersofa > 0 ||
                            $data?->sofa?->threeseatersofa > 0 ||
                            $data?->sofa?->fourseatersofa > 0 ||
                            $data?->sofa?->fiveseatersofa > 0 ||
                            $data?->sofa?->sixseatersofa > 0 ||
                            $data?->sofa?->reclinersofa > 0 ||
                            $data?->sofa?->sofa_cum_bed > 0 ||
                            $data?->sofa?->l_shape_sofa > 0 ||
                            $data?->sofa?->puffy > 0 ||
                            $data?->sofa?->settee > 0 ||
                            ($data?->bed?->double_bed_dismantallable > 0 ||
                                $data?->bed?->double_bed_non_dismantallable > 0 ||
                                $data?->bed?->single_bed_dismantallable > 0 ||
                                $data?->bed?->single_bed_non_dismantallable > 0 ||
                                $data?->bed?->bunk_bed > 0 ||
                                $data?->bed?->folding_cot > 0 ||
                                $data?->bed?->diwan > 0 ||
                                $data?->bed?->hospital_bed > 0 ||
                                $data?->bed?->diwan_cum_bed > 0 ||
                                $data?->bed?->baby_bed > 0 ||
                                $data?->bed?->cradle > 0) ||
                            ($data?->materess?->single_mattress_foldable > 0 ||
                                $data?->materess?->single_mattress_non_foldable > 0 ||
                                $data?->materess?->double_mattress_foldable > 0 ||
                                $data?->materess?->double_mattress_non_foldable > 0) ||
                            ($data?->almirah?->half_size_almirah > 0 ||
                                $data?->almirah?->double_door_metal_almirah > 0 ||
                                $data?->almirah?->double_door_wooden_almirah > 0 ||
                                $data?->almirah?->double_door_plastic_almirah > 0 ||
                                $data?->almirah?->three_door_wooden_almirah > 0 ||
                                $data?->almirah?->three_door_metal_almirah > 0 ||
                                $data?->almirah?->three_door_plastic_almirah > 0 ||
                                $data?->almirah?->four_door_wooden_almirah > 0 ||
                                $data?->almirah?->four_door_metal_almirah > 0))
                        <div class="container my-4">
                            <div class="container mb-4">
                                <h5 class="heading text-danger" style="font-size: 1.5em; font-weight: bold; ">Furniture
                                </h5>
                                <hr>

                                <div class="row">
                                    <div class="col-md-6">
                                        <!-- Sofa Section -->
                                        @if (
                                            $data?->sofa?->twoseatersofa > 0 ||
                                                $data?->sofa?->threeseatersofa > 0 ||
                                                $data?->sofa?->fourseatersofa > 0 ||
                                                $data?->sofa?->fiveseatersofa > 0 ||
                                                $data?->sofa?->sixseatersofa > 0 ||
                                                $data?->sofa?->reclinersofa > 0 ||
                                                $data?->sofa?->sofa_cum_bed > 0 ||
                                                $data?->sofa?->l_shape_sofa > 0 ||
                                                $data?->sofa?->puffy > 0 ||
                                                $data?->sofa?->settee > 0)
                                            <div class="furniture-section">
                                                <h6 class="subheading font-weight-bold"
                                                    style="font-size: 1.2em; color: #dc3545;">
                                                    Sofa:</h6>
                                                <ul class="list-unstyled pl-4">
                                                    @if ($data?->sofa?->single_seater_sofa > 0)
                                                        <li><i class="fas fa-couch"></i> Single seater sofa:
                                                            {{ $data?->sofa?->single_seater_sofa }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->twoseatersofa > 0)
                                                        <li><i class="fas fa-couch"></i> 2 Seater:
                                                            {{ $data?->sofa?->twoseatersofa }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->threeseatersofa > 0)
                                                        <li><i class="fas fa-couch"></i> 3 Seater:
                                                            {{ $data?->sofa?->threeseatersofa }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->fourseatersofa > 0)
                                                        <li><i class="fas fa-couch"></i> 4 Seater:
                                                            {{ $data?->sofa?->fourseatersofa }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->fiveseatersofa > 0)
                                                        <li><i class="fas fa-couch"></i> 5 Seater:
                                                            {{ $data?->sofa?->fiveseatersofa }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->sixseatersofa > 0)
                                                        <li><i class="fas fa-couch"></i> 6 Seater:
                                                            {{ $data?->sofa?->sixseatersofa }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->reclinersofa > 0)
                                                        <li><i class="fas fa-couch"></i> Recliner:
                                                            {{ $data?->sofa?->reclinersofa }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->sofa_cum_bed > 0)
                                                        <li><i class="fas fa-couch"></i> Sofa cum bed:
                                                            {{ $data?->sofa?->sofa_cum_bed }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->l_shape_sofa > 0)
                                                        <li><i class="fas fa-couch"></i> L shape sofa:
                                                            {{ $data?->sofa?->l_shape_sofa }}</li>
                                                    @endif
                                                    @if ($data?->sofa?->puffy > 0)
                                                        <li><i class="fas fa-couch"></i> Puffy:
                                                            {{ $data?->sofa?->puffy }}
                                                        </li>
                                                    @endif
                                                    @if ($data?->sofa?->settee > 0)
                                                        <li><i class="fas fa-couch"></i> Settee/Setty:
                                                            {{ $data?->sofa?->settee }}
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Bed Section -->
                                    <div class="col-md-6">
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
                                            <div class="furniture-section">
                                                <h6 class="subheading font-weight-bold"
                                                    style="font-size: 1.2em; color: #dc3545;">
                                                    Bed:</h6>
                                                <ul class="list-unstyled pl-4">
                                                    @if ($data?->bed?->double_bed_dismantallable > 0)
                                                        <li><i class="fas fa-bed"></i> Double bed (Dismantallable):
                                                            {{ $data?->bed?->double_bed_dismantallable }}</li>
                                                    @endif
                                                    @if ($data?->bed?->double_bed_non_dismantallable > 0)
                                                        <li><i class="fas fa-bed"></i> Double bed (Non -Dismantallable):
                                                            {{ $data?->bed?->double_bed_non_dismantallable }}</li>
                                                    @endif
                                                    @if ($data?->bed?->single_bed_dismantallable > 0)
                                                        <li><i class="fas fa-bed"></i> Single bed (Dismantallable):
                                                            {{ $data?->bed?->single_bed_dismantallable }}</li>
                                                    @endif
                                                    @if ($data?->bed?->single_bed_non_dismantallable > 0)
                                                        <li><i class="fas fa-bed"></i> Single bed (Non -Dismantallable):
                                                            {{ $data?->bed?->single_bed_non_dismantallable }}</li>
                                                    @endif
                                                    @if ($data?->bed?->bunk_bed > 0)
                                                        <li><i class="fas fa-bed"></i> Bunk bed:
                                                            {{ $data?->bed?->bunk_bed }}
                                                        </li>
                                                    @endif
                                                    @if ($data?->bed?->folding_cot > 0)
                                                        <li><i class="fas fa-bed"></i> Folding cot:
                                                            {{ $data?->bed?->folding_cot }}
                                                        </li>
                                                    @endif
                                                    @if ($data?->bed?->diwan > 0)
                                                        <li><i class="fas fa-bed"></i> Diwan: {{ $data?->bed?->diwan }}
                                                        </li>
                                                    @endif
                                                    @if ($data?->bed?->hospital_bed > 0)
                                                        <li><i class="fas fa-bed"></i> Hospital bed:
                                                            {{ $data?->bed?->hospital_bed }}</li>
                                                    @endif
                                                    @if ($data?->bed?->diwan_cum_bed > 0)
                                                        <li><i class="fas fa-bed"></i> Diwan cum bed:
                                                            {{ $data?->bed?->diwan_cum_bed }}</li>
                                                    @endif
                                                    @if ($data?->bed?->baby_bed > 0)
                                                        <li><i class="fas fa-bed"></i> Baby Bed:
                                                            {{ $data?->bed?->baby_bed }}
                                                        </li>
                                                    @endif
                                                    @if ($data?->bed?->cradle > 0)
                                                        <li><i class="fas fa-bed"></i> Cradle:
                                                            {{ $data?->bed?->cradle }}
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        @endif
                                    </div>


                                    <!-- Chairs Section -->
                                    <div class="col-md-6">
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
                                            <div class="furniture-section">
                                                <h6 class="subheading font-weight-bold"
                                                    style="font-size: 1.2em; color: #dc3545;">
                                                    chairs:</h6>
                                                <ul class="list-unstyled pl-4">
                                                    @if ($data?->chair?->plastic_chair > 0)
                                                        <li><i class="fas fa-chair"></i> Plastic chair:
                                                            {{ $data?->chair?->plastic_chair }}</li>
                                                    @endif
                                                    @if ($data?->chair?->dinning_table_chair > 0)
                                                        <li><i class="fas fa-chair"></i> Dinning table chair:
                                                            {{ $data?->chair?->dinning_table_chair }}</li>
                                                    @endif
                                                    @if ($data?->chair?->office_chair > 0)
                                                        <li><i class="fas fa-chair"></i> Office chair:
                                                            {{ $data?->chair?->office_chair }}</li>
                                                    @endif
                                                    @if ($data?->chair?->computer_chair > 0)
                                                        <li><i class="fas fa-chair"></i> Computer chair:
                                                            {{ $data?->chair?->computer_chair }}</li>
                                                    @endif
                                                    @if ($data?->chair?->rocking_chair > 0)
                                                        <li><i class="fas fa-chair"></i> Rocking chair:
                                                            {{ $data?->chair?->rocking_chair }}</li>
                                                    @endif
                                                    @if ($data?->chair?->bean_bag > 0)
                                                        <li><i class="fas fa-chair"></i> Bean bag:
                                                            {{ $data?->chair?->bean_bag }}</li>
                                                    @endif
                                                    @if ($data?->chair?->puffy > 0)
                                                        <li><i class="fas fa-chair"></i> Puffy:
                                                            {{ $data?->chair?->puffy }}</li>
                                                    @endif
                                                    @if ($data?->chair?->folding_chair > 0)
                                                        <li><i class="fas fa-chair"></i> Folding chair:
                                                            {{ $data?->chair?->folding_chair }}</li>
                                                    @endif
                                                    @if ($data?->chair?->bench > 0)
                                                        <li><i class="fas fa-chair"></i> Bench:
                                                            {{ $data?->chair?->bench }}</li>
                                                    @endif
                                                    @if ($data?->chair?->wooden_chair > 0)
                                                        <li><i class="fas fa-chair"></i> wooden chair:

                                                            {{ $data?->chair?->wooden_chair }}</li>
                                                    @endif
                                                    @if ($data?->chair?->cane_chair > 0)
                                                        <li><i class="fas fa-chair"></i> Cane chair

                                                            {{ $data?->chair?->cane_chair }}</li>
                                                    @endif

                                                </ul>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Almirah/Wardrobe Section -->
                                    <div class="col-md-6">
                                        @if (
                                            $data?->almirah?->half_size_almirah > 0 ||
                                                $data?->almirah?->double_door_metal_almirah > 0 ||
                                                $data?->almirah?->double_door_wooden_almirah > 0 ||
                                                $data?->almirah?->double_door_plastic_almirah > 0 ||
                                                $data?->almirah?->three_door_wooden_almirah > 0 ||
                                                $data?->almirah?->three_door_metal_almirah > 0 ||
                                                $data?->almirah?->three_door_plastic_almirah > 0 ||
                                                $data?->almirah?->four_door_wooden_almirah > 0 ||
                                                $data?->almirah?->four_door_metal_almirah > 0)
                                            <div class="furniture-section">
                                                <h6 class="subheading font-weight-bold"
                                                    style="font-size: 1.2em; color: #dc3545;">
                                                    Almirah/Wardrobe:</h6>
                                                <ul class="list-unstyled pl-4">
                                                    @if ($data?->almirah?->half_size_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> Half size almirah:
                                                            {{ $data?->almirah?->half_size_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->double_door_metal_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> Double door almirah
                                                            (metal):
                                                            {{ $data?->almirah?->double_door_metal_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->double_door_wooden_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> Double door almirah
                                                            (wooden):
                                                            {{ $data?->almirah?->double_door_wooden_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->double_door_plastic_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> Double door almirah
                                                            (plastic):
                                                            {{ $data?->almirah?->double_door_plastic_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->sliding_door_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> Sliding door almirah:
                                                            {{ $data?->almirah?->sliding_door_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->triple_door_wooden_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> Three door almirah
                                                            (wooden):
                                                            {{ $data?->almirah?->triple_door_wooden_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->triple_door_metal_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> Three door almirah (metal):
                                                            {{ $data?->almirah?->triple_door_metal_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->four_door_metal_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> four door metal almirah:
                                                            {{ $data?->almirah?->four_door_metal_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->four_door_wooden_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> Four door almirah (wooden):
                                                            {{ $data?->almirah?->four_door_wooden_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->five_door_metal_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> five door metal almirah
                                                            (metal):
                                                            {{ $data?->almirah?->five_door_metal_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->five_door_wooden_almirah > 0)
                                                        <li><i class="fas fa-warehouse"></i> five door wooden almirah
                                                            (metal):
                                                            {{ $data?->almirah?->five_door_wooden_almirah }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->small_chest_of_drawer > 0)
                                                        <li><i class="fas fa-warehouse"></i> Small chest of drawer:

                                                            {{ $data?->almirah?->small_chest_of_drawer }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->medium_chest_of_drawer > 0)
                                                        <li><i class="fas fa-warehouse"></i> Medium chest of drawer:
                                                            {{ $data?->almirah?->medium_chest_of_drawer }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->cloth_wardrobe > 0)
                                                        <li><i class="fas fa-warehouse"></i> Cloth wardrobe:
                                                            {{ $data?->almirah?->cloth_wardrobe }}</li>
                                                    @endif
                                                    @if ($data?->almirah?->sliding_door_wardrobe > 0)
                                                        <li><i class="fas fa-warehouse"></i> Sliding door wardrobe:
                                                            {{ $data?->almirah?->sliding_door_wardrobe }}</li>
                                                    @endif
                                                </ul>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- tables Section -->
                                    <div class="col-md-6">
                                        @if (
                                            $data?->table?->office_table > 0 ||
                                                $data?->table?->study_table > 0 ||
                                                $data?->table?->office_table > 0 ||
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
                                            <div class="furniture-section">
                                                <h6 class="subheading font-weight-bold"
                                                    style="font-size: 1.2em; color: #dc3545;">
                                                    Tables:</h6>
                                                <ul class="list-unstyled pl-4">
                                                    @if ($data?->table?->office_table > 0)
                                                        <li><i class="fas fa-table"></i> Office table:
                                                            {{ $data?->table?->office_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->study_table > 0)
                                                        <li><i class="fas fa-table"></i> Study table:
                                                            {{ $data?->table?->study_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->computer_table > 0)
                                                        <li><i class="fas fa-table"></i> Computer table:
                                                            {{ $data?->table?->computer_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->center_table > 0)
                                                        <li><i class="fas fa-table"></i> Center table:
                                                            {{ $data?->table?->center_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->teapoy_table > 0)
                                                        <li><i class="fas fa-table"></i> Teapoy table:
                                                            {{ $data?->table?->teapoy_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->dinning_table > 0)
                                                        <li><i class="fas fa-table"></i> Dinning table:
                                                            {{ $data?->table?->dinning_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->bed_side_table > 0)
                                                        <li><i class="fas fa-table"></i> Bed side table:
                                                            {{ $data?->table?->bed_side_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->side_table > 0)
                                                        <li><i class="fas fa-table"></i> Side table:
                                                            {{ $data?->table?->side_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->corner_table > 0)
                                                        <li><i class="fas fa-table"></i> Corner table:
                                                            {{ $data?->table?->corner_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->folding_table_small > 0)
                                                        <li><i class="fas fa-table"></i> Folding table small:

                                                            {{ $data?->table?->folding_table_small }}</li>
                                                    @endif
                                                    @if ($data?->table?->folding_table_big > 0)
                                                        <li><i class="fas fa-table"></i> Folding table big :

                                                            {{ $data?->table?->folding_table_big }}</li>
                                                    @endif
                                                    @if ($data?->table?->console_table > 0)
                                                        <li><i class="fas fa-table"></i> Console table :

                                                            {{ $data?->table?->console_table }}</li>
                                                    @endif
                                                    @if ($data?->table?->plastic_table > 0)
                                                        <li><i class="fas fa-table"></i> Plastic table :

                                                            {{ $data?->table?->plastic_table }}</li>
                                                    @endif

                                                </ul>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Others Section -->
                                    <div class="col-md-6">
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
                                            <div class="furniture-section">
                                                <h6 class="subheading font-weight-bold"
                                                    style="font-size: 1.2em; color: #dc3545;">
                                                    others/Wardrobe:</h6>
                                                <ul class="list-unstyled pl-4">
                                                    @if ($data?->others?->wall_unit > 0)
                                                        <li><i class="fas fa-cogs"></i> Wall unit:
                                                            {{ $data?->others?->wall_unit }}</li>
                                                    @endif
                                                    @if ($data?->others?->tv_unit > 0)
                                                        <li><i class="fas fa-tv"></i> TV unit:
                                                            {{ $data?->others?->tv_unit }}</li>
                                                    @endif
                                                    @if ($data?->others?->small_bookshelf > 0)
                                                        <li><i class="fas fa-book"></i> Small bookshelf:
                                                            {{ $data?->others?->small_bookshelf }}</li>
                                                    @endif
                                                    @if ($data?->others?->big_bookshelf > 0)
                                                        <li><i class="fas fa-book-open"></i> Big bookshelf:
                                                            {{ $data?->others?->big_bookshelf }}</li>
                                                    @endif
                                                    @if ($data?->others?->crockery_unit > 0)
                                                        <li><i class="fas fa-utensils"></i> Crockery unit:
                                                            {{ $data?->others?->crockery_unit }}</li>
                                                    @endif
                                                    @if ($data?->others?->glass_showcase > 0)
                                                        <li><i class="fas fa-glass"></i> Glass showcase:
                                                            {{ $data?->others?->glass_showcase }}</li>
                                                    @endif
                                                    @if ($data?->others?->showcase > 0)
                                                        <li><i class="fas fa-cocktail"></i> Showcase:
                                                            {{ $data?->others?->showcase }}</li>
                                                    @endif
                                                    @if ($data?->others?->marble_mandir_big > 0)
                                                        <li><i class="fas fa-warehouse"></i> Marble mandir big:
                                                            {{ $data?->others?->marble_mandir_big }}</li>
                                                    @endif
                                                    @if ($data?->others?->marble_mandir_medium > 0)
                                                        <li><i class="fas fa-warehouse"></i> Marble mandir medium:
                                                            {{ $data?->others?->marble_mandir_medium }}</li>
                                                    @endif
                                                    @if ($data?->others?->wooden_mandir > 0)
                                                        <li><i class="fas fa-warehouse"></i> Wooden mandir:
                                                            {{ $data?->others?->wooden_mandir }}</li>
                                                    @endif
                                                    @if ($data?->others?->dressing_table > 0)
                                                        <li><i class="fas fa-cocktail"></i> Dressing table:
                                                            {{ $data?->others?->dressing_table }}</li>
                                                    @endif
                                                    @if ($data?->others?->shoe_rack > 0)
                                                        <li><i class="fas fa-shoe-prints"></i> Shoe rack:
                                                            {{ $data?->others?->shoe_rack }}</li>
                                                    @endif
                                                    @if ($data?->others?->bar_unit > 0)
                                                        <li><i class="fas fa-cocktail"></i> Bar unit:
                                                            {{ $data?->others?->bar_unit }}</li>
                                                    @endif
                                                    @if ($data?->others?->mirror > 0)
                                                        <li><i class="fas fa-circle"></i> Mirror:
                                                            {{ $data?->others?->mirror }}</li>
                                                    @endif
                                                    @if ($data?->others?->corner_stand > 0)
                                                        <li><i class="fas fa-cogs"></i> Corner stand:
                                                            {{ $data?->others?->corner_stand }}</li>
                                                    @endif
                                                    @if ($data?->others?->bar_trolley > 0)
                                                        <li><i class="fas fa-cocktail"></i> Bar trolley:
                                                            {{ $data?->others?->bar_trolley }}</li>
                                                    @endif
                                                    @if ($data?->others?->file_rack > 0)
                                                        <li><i class="fas fa-file-alt"></i> File rack:
                                                            {{ $data?->others?->file_rack }}</li>
                                                    @endif

                                                </ul>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Mattress Section -->
                                    <div class="col-md-6">
                                        @if (
                                            $data?->materess?->single_mattress_foldable > 0 ||
                                                $data?->materess?->single_mattress_non_foldable > 0 ||
                                                $data?->materess?->double_mattress_foldable > 0 ||
                                                $data?->materess?->double_mattress_non_foldable > 0)
                                            <div class="furniture-section">
                                                <h6 class="subheading font-weight-bold"
                                                    style="font-size: 1.2em; color: #dc3545;">
                                                    Mattress:</h6>
                                                <ul class="list-unstyled pl-4">
                                                    @if ($data?->materess?->single_mattress_foldable > 0)
                                                        <li><i class="fas fa-bed"></i> Single mattress foldable:
                                                            {{ $data?->materess?->single_mattress_foldable }}</li>
                                                    @endif
                                                    @if ($data?->materess?->single_mattress_non_foldable > 0)
                                                        <li><i class="fas fa-bed"></i> Single mattress non-foldable:
                                                            {{ $data?->materess?->single_mattress_non_foldable }}</li>
                                                    @endif
                                                    @if ($data?->materess?->double_mattress_foldable > 0)
                                                        <li><i class="fas fa-bed"></i> Double mattress foldable:
                                                            {{ $data?->materess?->double_mattress_foldable }}</li>
                                                    @endif
                                                    @if ($data?->materess?->double_mattress_non_foldable > 0)
                                                        <li><i class="fas fa-bed"></i> Double mattress non-foldable:
                                                            {{ $data?->materess?->double_mattress_non_foldable }}</li>
                                                    @endif
                                                </ul>
                                            </div>

                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endif
                    {{-- section tv --}}
                    @if (
                        $data?->tv?->up_to_28 > 0 ||
                            $data?->tv?->from_29_to_43 > 0 ||
                            $data?->tv?->from_49_to_55 > 0 ||
                            $data?->tv?->above_55 > 0 ||
                            $data?->tv?->home_theater > 0 ||
                            $data?->fridge?->mini_fridge > 0 ||
                            $data?->fridge?->upto_80_ltrs > 0 ||
                            $data?->fridge?->medium_300_ltrs > 0 ||
                            $data?->fridge?->upto_400_ltrs > 0 ||
                            $data?->fridge?->above_450 > 0 ||
                            $data?->ac?->ac_split > 0 ||
                            $data?->ac?->ac_window > 0 ||
                            $data?->ac?->ac_tower > 0 ||
                            $data?->ac?->cooler > 0 ||
                            $data?->ac?->ceiling_fan > 0 ||
                            $data?->ac?->table_fan > 0 ||
                            $data?->computer?->computer > 0 ||
                            $data?->computer?->printer > 0 ||
                            $data?->computer?->scanner > 0 ||
                            $data?->homeutility?->swing_machine > 0 ||
                            $data?->homeutility?->vacuum_cleaner > 0 ||
                            $data?->homeutility?->lamp > 0 ||
                            $data?->homeutility?->iron_board > 0 ||
                            $data?->homeutility?->dish_antenna > 0 ||
                            $data?->homeutility?->decorative_items > 0 ||
                            $data?->homeutility?->mirror_big > 0 ||
                            $data?->homeutility?->ladder > 0)
                        <div class="container mb-4">
                            <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">
                                Appliances
                            </h5>
                            <hr>
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <!-- TV Section -->
                                    @if (
                                        $data?->tv?->up_to_28 > 0 ||
                                            $data?->tv?->from_29_to_43 > 0 ||
                                            $data?->tv?->from_49_to_55 > 0 ||
                                            $data?->tv?->above_55 > 0 ||
                                            $data?->tv?->home_theater > 0)
                                        <div class="appliance-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                TV:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->tv?->up_to_28 > 0)
                                                    <li><i class="fas fa-tv"></i> Upto 28":
                                                        {{ $data?->tv?->up_to_28 }}
                                                    </li>
                                                @endif
                                                @if ($data?->tv?->from_29_to_43 > 0)
                                                    <li><i class="fas fa-tv"></i> 29" to 43":
                                                        {{ $data?->tv?->from_29_to_43 }}</li>
                                                @endif
                                                @if ($data?->tv?->from_49_to_55 > 0)
                                                    <li><i class="fas fa-tv"></i> 49" to 55":
                                                        {{ $data?->tv?->from_49_to_55 }}</li>
                                                @endif
                                                @if ($data?->tv?->above_55 > 0)
                                                    <li><i class="fas fa-tv"></i> Above 55":
                                                        {{ $data?->tv?->above_55 }}
                                                    </li>
                                                @endif
                                                @if ($data?->tv?->home_theater > 0)
                                                    <li><i class="fas fa-tv"></i> Home Theater:
                                                        {{ $data?->tv?->home_theater }}</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif

                                </div>
                                <!-- Fridge Section -->
                                <div class="col-md-6">
                                    @if (
                                        $data?->fridge?->mini_fridge > 0 ||
                                            $data?->fridge?->upto_80_ltrs > 0 ||
                                            $data?->fridge?->medium_300_ltrs > 0 ||
                                            $data?->fridge?->upto_400_ltrs > 0 ||
                                            $data?->fridge?->above_450 > 0)
                                        <div class="appliance-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Fridge:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->fridge?->mini_fridge > 0)
                                                    <li><i class="fa-solid fa-refrigerator"></i> Mini Fridge:
                                                        {{ $data?->fridge?->mini_fridge }}</li>
                                                @endif
                                                @if ($data?->fridge?->upto_80_ltrs > 0)
                                                    <li><i class="fa-solid fa-refrigerator"></i> Small - Upto 80 Ltrs:
                                                        {{ $data?->fridge?->upto_80_ltrs }}</li>
                                                @endif
                                                @if ($data?->fridge?->medium_300_ltrs > 0)
                                                    <li><i class="fa-solid fa-refrigerator"></i> Medium - Upto 300
                                                        Ltrs:
                                                        {{ $data?->fridge?->medium_300_ltrs }}</li>
                                                @endif
                                                @if ($data?->fridge?->upto_400_ltrs > 0)
                                                    <li><i class="fa-solid fa-refrigerator"></i> Large - Up to 400
                                                        Ltrs:
                                                        {{ $data?->fridge?->upto_400_ltrs }}</li>
                                                @endif
                                                @if ($data?->fridge?->above_450 > 0)
                                                    <li><i class="fa-solid fa-refrigerator"></i> Large - Above 450
                                                        Ltrs:
                                                        {{ $data?->fridge?->above_450 }}</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                                <!-- AC/Cooler/Fan Section -->
                                <div class="col-md-6">
                                    @if (
                                        $data?->ac?->ac_split > 0 ||
                                            $data?->ac?->ac_window > 0 ||
                                            $data?->ac?->ac_tower > 0 ||
                                            $data?->ac?->cooler > 0 ||
                                            $data?->ac?->ceiling_fan > 0 ||
                                            $data?->ac?->table_fan > 0)
                                        <div class="appliance-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                AC/Cooler/Fan:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->ac?->ac_split > 0)
                                                    <li><i class="fas fa-snowflake"></i> AC (Split):
                                                        {{ $data?->ac?->ac_split }}</li>
                                                @endif
                                                @if ($data?->ac?->ac_window > 0)
                                                    <li><i class="fas fa-snowflake"></i> AC (Window):
                                                        {{ $data?->ac?->ac_window }}</li>
                                                @endif
                                                @if ($data?->ac?->ac_tower > 0)
                                                    <li><i class="fas fa-snowflake"></i> AC Tower:
                                                        {{ $data?->ac?->ac_tower }}</li>
                                                @endif
                                                @if ($data?->ac?->cooler > 0)
                                                    <li><i class="fas fa-snowflake"></i> Cooler:
                                                        {{ $data?->ac?->cooler }}
                                                    </li>
                                                @endif
                                                @if ($data?->ac?->ceiling_fan > 0)
                                                    <li><i class="fas fa-fan"></i> Ceiling Fan:
                                                        {{ $data?->ac?->ceiling_fan }}</li>
                                                @endif
                                                @if ($data?->ac?->table_fan > 0)
                                                    <li><i class="fas fa-fan"></i> Table Fan:
                                                        {{ $data?->ac?->table_fan }}
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <!-- computer Section -->
                                <div class="col-md-6">
                                    @if ($data?->computer?->computer > 0 || $data?->computer?->printer > 0 || $data?->computer?->scanner > 0)
                                        <div class="appliance-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Computer/Printer:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->computer?->computer > 0)
                                                    <li><i class="fa-solid fa-desktop"></i> Computer:
                                                        {{ $data?->computer?->computer }}</li>
                                                @endif
                                                @if ($data?->computer?->printer > 0)
                                                    <li><i class="fa-solid fa-print"></i> Printer:
                                                        {{ $data?->computer?->printer }}</li>
                                                @endif
                                                @if ($data?->computer?->scanner > 0)
                                                    <li><i class="fa-solid fa-scanner"></i> Scanner:
                                                        {{ $data?->computer?->scanner }}</li>
                                                @endif

                                            </ul>
                                        </div>
                                    @endif
                                </div>


                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <!-- Home Utility Section -->
                                    @if (
                                        $data?->homeutility?->swing_machine > 0 ||
                                            $data?->homeutility?->vacuum_cleaner > 0 ||
                                            $data?->homeutility?->lamp > 0 ||
                                            $data?->homeutility?->iron_board > 0 ||
                                            $data?->homeutility?->dish_antenna > 0 ||
                                            $data?->homeutility?->decorative_items > 0 ||
                                            $data?->homeutility?->mirror_big > 0 ||
                                            $data?->homeutility?->ladder > 0)
                                        <div class="appliance-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Home Utility:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->homeutility?->swing_machine > 0)
                                                    <li><i class="fas fa-cogs"></i> Swing Machine:
                                                        {{ $data?->homeutility?->swing_machine }}</li>
                                                @endif
                                                @if ($data?->homeutility?->vacuum_cleaner > 0)
                                                    <li><i class="fas fa-cogs"></i> Vacuum Cleaner:
                                                        {{ $data?->homeutility?->vacuum_cleaner }}</li>
                                                @endif
                                                @if ($data?->homeutility?->lamp > 0)
                                                    <li><i class="fas fa-cogs"></i> Lamp:
                                                        {{ $data?->homeutility?->lamp }}
                                                    </li>
                                                @endif
                                                @if ($data?->homeutility?->iron_board > 0)
                                                    <li><i class="fas fa-cogs"></i> Iron Board:
                                                        {{ $data?->homeutility?->iron_board }}</li>
                                                @endif
                                                @if ($data?->homeutility?->dish_antenna > 0)
                                                    <li><i class="fas fa-cogs"></i> Dish Antenna:
                                                        {{ $data?->homeutility?->dish_antenna }}</li>
                                                @endif
                                                @if ($data?->homeutility?->decorative_items > 0)
                                                    <li><i class="fas fa-cogs"></i> Decorative Items:
                                                        {{ $data?->homeutility?->decorative_items }}</li>
                                                @endif
                                                @if ($data?->homeutility?->mirror_big > 0)
                                                    <li><i class="fas fa-cogs"></i> Mirror Big:
                                                        {{ $data?->homeutility?->mirror_big }}</li>
                                                @endif
                                                @if ($data?->homeutility?->ladder > 0)
                                                    <li><i class="fas fa-cogs"></i> Ladder:
                                                        {{ $data?->homeutility?->ladder }}</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                            </div>
                        </div>
                    @endif

                    @if (
                        $data?->bathroomutility?->washing_machine > 0 ||
                            $data?->bathroomutility?->bucket > 0 ||
                            $data?->bathroomutility?->tub > 0 ||
                            $data?->bathroomutility?->geyser > 0 ||
                            $data?->bathroomutility?->bathtub > 0 ||
                            $data?->bathroomutility?->water_drum > 0 ||
                            $data?->kithchenutility?->kitchen_trolley > 0 ||
                            $data?->kithchenutility?->kitchen_wall_unit > 0 ||
                            $data?->kithchenutility?->gas_stove > 0 ||
                            $data?->kithchenutility?->kitchen_rack > 0 ||
                            $data?->kithchenutility?->cooking_range > 0 ||
                            $data?->kithchenutility?->gas_cylinder > 0 ||
                            $data?->kithchenutility?->microwave_otg > 0 ||
                            $data?->kithchenutility?->water_purifier > 0 ||
                            $data?->kithchenutility?->dishwasher > 0 ||
                            $data?->kithchenutility?->exhaust_fan > 0 ||
                            $data?->kithchenutility?->chimney > 0)
                        <div class="container mb-4">
                            <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">
                                Kitchen/Bathroom
                            </h5>
                            <hr>
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <!-- Bathroom Utility Section -->
                                    @if (
                                        $data?->bathroomutility?->washing_machine > 0 ||
                                            $data?->bathroomutility?->bucket > 0 ||
                                            $data?->bathroomutility?->tub > 0 ||
                                            $data?->bathroomutility?->geyser > 0 ||
                                            $data?->bathroomutility?->bathtub > 0 ||
                                            $data?->bathroomutility?->water_drum > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Bathroom Utility:
                                            </h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->bathroomutility?->washing_machine > 0)
                                                    <li><i class="fas fa-bath"></i> Washing Machine:
                                                        {{ $data?->bathroomutility?->washing_machine }}</li>
                                                @endif
                                                @if ($data?->bathroomutility?->bucket > 0)
                                                    <li><i class="fas fa-bath"></i> Bucket:
                                                        {{ $data?->bathroomutility?->bucket }}</li>
                                                @endif
                                                @if ($data?->bathroomutility?->tub > 0)
                                                    <li><i class="fas fa-bath"></i> Tub:
                                                        {{ $data?->bathroomutility?->tub }}</li>
                                                @endif
                                                @if ($data?->bathroomutility?->geyser > 0)
                                                    <li><i class="fas fa-bath"></i> Geyser:
                                                        {{ $data?->bathroomutility?->geyser }}</li>
                                                @endif
                                                @if ($data?->bathroomutility?->bathtub > 0)
                                                    <li><i class="fas fa-bath"></i> Bath Tub:
                                                        {{ $data?->bathroomutility?->bathtub }}</li>
                                                @endif
                                                @if ($data?->bathroomutility?->water_drum > 0)
                                                    <li><i class="fas fa-bath"></i> Water Drum:
                                                        {{ $data?->bathroomutility?->water_drum }}</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <!-- Kitchen Utility Section -->
                                    @if (
                                        $data?->kithchenutility?->kitchen_trolley > 0 ||
                                            $data?->kithchenutility?->kitchen_wall_unit > 0 ||
                                            $data?->kithchenutility?->gas_stove > 0 ||
                                            $data?->kithchenutility?->kitchen_rack > 0 ||
                                            $data?->kithchenutility?->cooking_range > 0 ||
                                            $data?->kithchenutility?->gas_cylinder > 0 ||
                                            $data?->kithchenutility?->microwave_otg > 0 ||
                                            $data?->kithchenutility?->water_purifier > 0 ||
                                            $data?->kithchenutility?->dishwasher > 0 ||
                                            $data?->kithchenutility?->exhaust_fan > 0 ||
                                            $data?->kithchenutility?->chimney > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Kitchen Utility:
                                            </h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->kithchenutility?->kitchen_trolley > 0)
                                                    <li><i class="fas fa-cogs"></i> Kitchen Trolley:
                                                        {{ $data?->kithchenutility?->kitchen_trolley }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->kitchen_wall_unit > 0)
                                                    <li><i class="fas fa-cogs"></i> Kitchen Wall Unit:
                                                        {{ $data?->kithchenutility?->kitchen_wall_unit }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->gas_stove > 0)
                                                    <li><i class="fas fa-cogs"></i> Gas Stove:
                                                        {{ $data?->kithchenutility?->gas_stove }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->kitchen_rack > 0)
                                                    <li><i class="fas fa-cogs"></i> Kitchen Rack:
                                                        {{ $data?->kithchenutility?->kitchen_rack }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->cooking_range > 0)
                                                    <li><i class="fas fa-cogs"></i> Cooking Range:
                                                        {{ $data?->kithchenutility?->cooking_range }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->gas_cylinder > 0)
                                                    <li><i class="fas fa-cogs"></i> Gas Cylinder:
                                                        {{ $data?->kithchenutility?->gas_cylinder }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->microwave_otg > 0)
                                                    <li><i class="fas fa-cogs"></i> Microwave/OTG:
                                                        {{ $data?->kithchenutility?->microwave_otg }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->water_purifier > 0)
                                                    <li><i class="fas fa-cogs"></i> Water Purifier:
                                                        {{ $data?->kithchenutility?->water_purifier }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->dishwasher > 0)
                                                    <li><i class="fas fa-cogs"></i> Dish Washer:
                                                        {{ $data?->kithchenutility?->dishwasher }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->exhaust_fan > 0)
                                                    <li><i class="fas fa-cogs"></i> Exhaust Fan:
                                                        {{ $data?->kithchenutility?->exhaust_fan }}</li>
                                                @endif
                                                @if ($data?->kithchenutility?->chimney > 0)
                                                    <li><i class="fas fa-cogs"></i> Chimney:
                                                        {{ $data?->kithchenutility?->chimney }}</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (
                        $data?->cartoon?->self_packed_boxes > 0 ||
                            $data?->cartoon?->company_carton_boxes > 0 ||
                            ($data?->gunny_bag?->self_packed_bags > 0 ||
                                $data?->gunny_bag?->company_gunny_bags > 0 ||
                                $data?->gunny_bag?->self_packed_jumbo_plastic_bags > 0) ||
                            ($data?->suitcase?->small_suitcase_bags > 0 ||
                                $data?->suitcase?->medium_suitcase_bags > 0 ||
                                $data?->suitcase?->large_suitcase_bags > 0) ||
                            ($data?->trunk?->iron_wooden_trunk_small > 0 ||
                                $data?->trunk?->iron_wooden_trunk_medium > 0 ||
                                $data?->trunk?->iron_wooden_trunk_big > 0))
                        <div class="container mb-4">
                            <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">
                                Boxes/Bags
                            </h5>
                            <hr>
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <!-- Carton Section -->
                                    @if ($data?->cartoon?->self_packed_boxes > 0 || $data?->cartoon?->company_carton_boxes > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Carton:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->cartoon?->self_packed_boxes > 0)
                                                    <li><i class="fas fa-box"></i> Self Packed Boxes:
                                                        {{ $data?->cartoon?->self_packed_boxes }}</li>
                                                @endif
                                                @if ($data?->cartoon?->company_carton_boxes > 0)
                                                    <li><i class="fas fa-box"></i> Company Carton Boxes:
                                                        {{ $data?->cartoon?->company_carton_boxes }}</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                                <!-- Gunny Bags Section -->
                                <div class="col-md-6">
                                    @if (
                                        $data?->gunnybag?->self_packed_bags > 0 ||
                                            $data?->gunnybag?->company_gunny_bags > 0 ||
                                            $data?->gunnybag?->self_packed_jumbo_plastic_bags > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Gunny Bags:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->gunnybag?->self_packed_bags > 0)
                                                    <li><i class="fas fa-bags-shopping"></i> Self Packed Bags:
                                                        {{ $data?->gunnybag?->self_packed_bags }}</li>
                                                @endif
                                                @if ($data?->gunnybag?->company_gunny_bags > 0)
                                                    <li><i class="fas fa-bags-shopping"></i> Company Gunny Bags:
                                                        {{ $data?->gunnybag?->company_gunny_bags }}</li>
                                                @endif
                                                @if ($data?->gunnybag?->self_packed_jumbo_plastic_bags > 0)
                                                    <li><i class="fas fa-bags-shopping"></i> Self Packed Jumbo Plastic
                                                        Bags: {{ $data?->gunnybag?->self_packed_jumbo_plastic_bags }}
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <!-- Bags Section -->
                                <div class="col-md-6">
                                    @if (
                                        $data?->suitcase?->small_suitcase_bags > 0 ||
                                            $data?->suitcase?->medium_suitcase_bags > 0 ||
                                            $data?->suitcase?->large_suitcase_bags > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Suitcase/Bags:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->suitcase?->small_suitcase_bags > 0)
                                                    <li><i class="fas fa-bags-shopping"></i> Small suitcase/Bags:
                                                        {{ $data?->suitcase?->small_suitcase_bags }}</li>
                                                @endif
                                                @if ($data?->suitcase?->medium_suitcase_bags > 0)
                                                    <li><i class="fas fa-bags-shopping"></i> Medium suitcase/Bags:
                                                        {{ $data?->suitcase?->medium_suitcase_bags }}</li>
                                                @endif
                                                @if ($data?->suitcase?->large_suitcase_bags > 0)
                                                    <li><i class="fas fa-bags-shopping"></i> Large suitcase/Bags
                                                        {{ $data?->suitcase?->large_suitcase_bags }}
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <!-- Trunk Section -->
                                <div class="col-md-6">
                                    @if (
                                        $data?->trunk?->iron_wooden_trunk_small > 0 ||
                                            $data?->trunk?->iron_wooden_trunk_medium > 0 ||
                                            $data?->trunk?->iron_wooden_trunk_big > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Trunks:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->trunk?->iron_wooden_trunk_small > 0)
                                                    <li><i class="fas fa-box"></i> Iron/wooden trunk (small):
                                                        {{ $data?->trunk?->iron_wooden_trunk_small }}</li>
                                                @endif
                                                @if ($data?->trunk?->iron_wooden_trunk_medium > 0)
                                                    <li><i class="fas fa-box"></i> Iron/wooden trunk (medium):
                                                        {{ $data?->trunk?->iron_wooden_trunk_medium }}</li>
                                                @endif
                                                @if ($data?->trunk?->iron_wooden_trunk_big > 0)
                                                    <li><i class="fas fa-box"></i> Iron/wooden trunk (big):
                                                        {{ $data?->trunk?->iron_wooden_trunk_big }}</li>
                                                @endif

                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (
                        $data?->vehicle?->cycle > 0 ||
                            $data?->vehicle?->scooty > 0 ||
                            $data?->vehicle?->bike > 0 ||
                            $data?->vehicle?->car > 0 ||
                            ($data?->music_intrument?->piano > 0 ||
                                $data?->music_intrument?->guitar > 0 ||
                                $data?->music_intrument?->veena > 0 ||
                                $data?->music_intrument?->tabla > 0 ||
                                $data?->music_intrument?->drums > 0) ||
                            ($data?->gym_equipment?->exercise_cycle > 0 ||
                                $data?->gym_equipment?->treadmill > 0 ||
                                $data?->gym_equipment?->weights_dumbbells > 0) ||
                            ($data?->plant?->small_plants > 0 || $data?->plant?->medium_plants > 0 || $data?->plant?->big_plants > 0) ||
                            $data?->invertor?->invertor > 0)
                        <div class="container mb-4">
                            <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">
                                Other/Vehicle
                            </h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    @if (
                                        $data?->vehicle?->cycle > 0 ||
                                            $data?->vehicle?->scooty > 0 ||
                                            $data?->vehicle?->bike > 0 ||
                                            $data?->vehicle?->car > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Vehicle:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->vehicle?->cycle > 0)
                                                    <li><i class="fas fa-bicycle"></i> Cycle:
                                                        {{ $data?->vehicle?->cycle }}</li>
                                                @endif
                                                @if ($data?->vehicle?->scooty > 0)
                                                    <li><i class="fas fa-motorcycle"></i> Scooty:
                                                        {{ $data?->vehicle?->scooty }}</li>
                                                @endif
                                                @if ($data?->vehicle?->bike > 0)
                                                    <li><i class="fas fa-motorcycle"></i> Bike:
                                                        {{ $data?->vehicle?->bike }}</li>
                                                @endif
                                                @if ($data?->vehicle?->car > 0)
                                                    <li><i class="fas fa-car"></i> Car: {{ $data?->vehicle?->car }}
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <!-- Gym Equipment Section -->
                                <div class="col-md-6">
                                    @if (
                                        $data?->gym_equipment?->exercise_cycle > 0 ||
                                            $data?->gym_equipment?->treadmill > 0 ||
                                            $data?->gym_equipment?->weights_dumbbells > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Gym Equipment:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->gym_equipment?->exercise_cycle > 0)
                                                    <li><i class="fas fa-bicycle"></i> Exercise Cycle:
                                                        {{ $data?->gym_equipment?->exercise_cycle }}</li>
                                                @endif
                                                @if ($data?->gym_equipment?->treadmill > 0)
                                                    <li><i class="fas fa-running"></i> Treadmill:
                                                        {{ $data?->gym_equipment?->treadmill }}</li>
                                                @endif
                                                @if ($data?->gym_equipment?->weights_dumbbells > 0)
                                                    <li><i class="fas fa-dumbbell"></i> Weights/Dumbbells:
                                                        {{ $data?->gym_equipment?->weights_dumbbells }}</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <!-- Instrument Section -->
                                <div class="col-md-6">

                                    @if (
                                        $data?->musical_instrument?->piano > 0 ||
                                            $data?->musical_instrument?->guitar > 0 ||
                                            $data?->musical_instrument?->veena > 0 ||
                                            $data?->musical_instrument?->tabla > 0 ||
                                            $data?->musical_instrument?->drums > 0)
                                        <div class="instrument-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Instruments:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->musical_instrument?->piano > 0)
                                                    <li><i class="fas fa-music"></i> Piano:
                                                        {{ $data?->musical_instrument?->piano }}</li>
                                                @endif
                                                @if ($data?->musical_instrument?->guitar > 0)
                                                    <li><i class="fas fa-guitar"></i> Guitar:
                                                        {{ $data?->musical_instrument?->guitar }}</li>
                                                @endif
                                                @if ($data?->musical_instrument?->veena > 0)
                                                    <li><i class="fas fa-violin"></i> Veena:
                                                        {{ $data?->musical_instrument?->veena }}</li>
                                                @endif
                                                @if ($data?->musical_instrument?->tabla > 0)
                                                    <li><i class="fas fa-drum"></i> Tabla:
                                                        {{ $data?->musical_instrument?->tabla }}</li>
                                                @endif
                                                @if ($data?->musical_instrument?->drums > 0)
                                                    <li><i class="fas fa-drum"></i> Drums:
                                                        {{ $data?->musical_instrument?->drums }}</li>
                                                @endif

                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <!-- Plants Section -->
                                <div class="col-md-6">
                                    @if ($data?->plant?->small_plants > 0 || $data?->plant?->medium_plants > 0 || $data?->plant?->big_plants > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Plants:</h6>
                                            <ul class="list-unstyled pl-4">
                                                @if ($data?->plant?->small_plants > 0)
                                                    <li><i class="fas fa-leaf"></i> Small Plants:
                                                        {{ $data?->plant?->small_plants }}</li>
                                                @endif
                                                @if ($data?->plant?->medium_plants > 0)
                                                    <li><i class="fas fa-leaf"></i> Medium Plants:
                                                        {{ $data?->plant?->medium_plants }}</li>
                                                @endif
                                                @if ($data?->plant?->big_plants > 0)
                                                    <li><i class="fas fa-leaf"></i> Big Plants:
                                                        {{ $data?->plant?->big_plants }}</li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <!-- Invertor/Battery Section -->
                                <div class="col-md-6">
                                    @if ($data?->invertor?->invertor > 0)
                                        <div class="utility-section">
                                            <h6 class="subheading font-weight-bold"
                                                style="font-size: 1.2em; color: #dc3545;">
                                                Invertor/Battery:</h6>
                                            <ul class="list-unstyled pl-4">
                                                <li><i class="fas fa-plug"></i> Invertor/Battery:
                                                    {{ $data?->invertor?->invertor }}</li>
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        @endif
        <!-- From Details Section -->
        @if ($data?->tab4 != null)
            @if (in_array('address', $permissions) || in_array('stop', $permissions) || in_array('none', $permissions))
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0 text-white">From Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if ($data?->tab4 !== null)
                                @if (is_array($data?->tab4?->full_address_from))
                                    @foreach ($data?->tab4?->full_address_from as $index => $fullAddressFrom)
                                        <div class="col-5">
                                            @if ($loop->first)
                                                <h5 class="heading text-danger">From</h5>
                                                <div><strong>Full Address: </strong>{{ $fullAddressFrom }}</div>
                                                <div><strong>Size: </strong>{{ $data?->tab4?->size[$index] ?? '---' }}
                                                </div>
                                                <div><strong>Floor:
                                                    </strong>{{ $data?->tab4?->floor_from[$index] ?? '---' }}</div>
                                                <div><strong>Lift:
                                                    </strong>{{ $data?->tab4?->lift_from[$index] ?? '---' }}</div>
                                                <div class="mb-2">
                                                    <strong>Distance:</strong>{{ $data?->tab4?->distance_from[$index] ?? '---' }}
                                                </div>
                                            @elseif ($loop->iteration == 2 && in_array('stop', $permissions))
                                                <h5 class="heading text-danger">Add Stop</h5>
                                                <div><strong>Full Address: </strong>{{ $fullAddressFrom }}</div>
                                                <div><strong>Size: </strong>{{ $data?->tab4?->size[$index] ?? '---' }}
                                                </div>
                                                <div><strong>Floor:
                                                    </strong>{{ $data?->tab4?->floor_from[$index] ?? '---' }}</div>
                                                <div><strong>Lift:
                                                    </strong>{{ $data?->tab4?->lift_from[$index] ?? '---' }}</div>
                                                <div class="mb-2">
                                                    <strong>Distance:</strong>{{ $data?->tab4?->distance_from[$index] ?? '---' }}
                                                </div>
                                            @endif
                                        </div>
                                        @if ($loop->iteration == 2 && ($data?->tab4?->note[$index] ?? false))
                                            <div class="col-12">
                                                <div class="mb-2"><strong class="text-danger">Note:
                                                    </strong>{{ $data?->tab4?->note ?? '---' }}</div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endif
        <!-- Stops Section -->
        @if ($data?->tab5 !== null)
            @if (in_array('address', $permissions) || in_array('stop', $permissions))
                <div class="card mb-4">
                    <div class="card-header bg-secondary  text-white">
                        <h5 class="mb-0 text-white">To Details</h5>
                    </div>
                    <div class="card-body">
                        @if ($data?->tab5 !== null)
                            @if (is_array($data?->tab5?->full_address_to))
                                <div class="row">
                                    @foreach ($data?->tab5?->full_address_to ?? [] as $index => $fullAddressTo)
                                        <div class="col-5">
                                            @if ($loop->first && in_array('address', $permissions))
                                                <h5 class="heading text-danger">To</h5>
                                                <div><strong>Full Address: </strong>{{ $fullAddressTo }}</div>
                                                <div><strong>Size:
                                                    </strong>{{ $data?->tab5?->size_to[$index] ?? '---' }}</div>
                                                <div><strong>Floor:
                                                    </strong>{{ $data?->tab5?->floor_to[$index] ?? '---' }}</div>
                                                <div><strong>Lift:
                                                    </strong>{{ $data?->tab5?->lift_to[$index] ?? '---' }}</div>
                                                <div class="mb-2">
                                                    <strong>Distance:</strong>{{ $data?->tab5?->distance_to[$index] ?? '---' }}
                                                </div>
                                            @elseif ($loop->iteration == 2 && in_array('stop', $permissions))
                                                <h5 class="heading text-danger">Add Stop</h5>
                                                <div><strong>Full Address: </strong>{{ $fullAddressTo }}</div>
                                                <div><strong>Size:
                                                    </strong>{{ $data?->tab5?->size_to[$index] ?? '---' }}</div>
                                                <div><strong>Floor:
                                                    </strong>{{ $data?->tab5?->floor_to[$index] ?? '---' }}</div>
                                                <div><strong>Lift:
                                                    </strong>{{ $data?->tab5?->lift_to[$index] ?? '---' }}</div>
                                                <div class="mb-2">
                                                    <strong>Distance:</strong>{{ $data?->tab5?->distance_to[$index] ?? '---' }}
                                                </div>
                                            @endif
                                        </div>
                                        @if ($loop->iteration == 2 && ($data?->tab5?->note[$index] ?? false))
                                            <div class="col-12">
                                                <div class="mb-2"><strong class="text-danger">Note:
                                                    </strong>{{ $data?->tab5?->note ?? '---' }}</div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
            @endif
        @endif


        {{-- <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0 text-white">Additional Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label
                            class="fw-bold">{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>

                        @php
                            $isSpecialItemsYes = $data?->tab6?->special_items === 'yes';
                            $isSpecialItemsNo = $data?->tab6?->special_items === 'no';
                        @endphp

                        @if ($isSpecialItemsYes)
                            <div class="form-check">
                                <input type="radio" name="special_items" id="special_items_yes"
                                    class="form-check-input" value="yes" checked disabled>
                                <label for="special_items_yes" class="form-check-label">{{ __('Yes') }}</label>
                            </div>
                            <div id="additional-details" class="mb-3">
                                <label for="special_item_details"
                                    class="fw-bold">{{ __('If Yes, please specify here') }}</label>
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
                            <div class="form-check">
                                <input type="radio" name="special_items" id="special_items_no"
                                    class="form-check-input" value="no" disabled>
                                <label for="special_items_no" class="form-check-label">{{ __('No') }}</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div> --}}
        @if ($data?->tab7?->services != null)
            @if (in_array('additional_services', $permissions))
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0 text-white">Additional Services</h5>
                    </div>
                    <div id="additional-services-wrapper ms-2">
                        @foreach ($data?->tab7['services'] ?? [] as $index => $service)
                            <div class="row mb-3 additional-service">
                                <div class="col">
                                    <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>
                                    <p>{{ __('Remove and fitting of basic furniture') }}

                                    </p>
                                </div>
                                <div class="col">
                                    <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                                    <p>{{ $data?->tab7?->amounts[$index] ?? __('---') }}</p>
                                </div>
                                <div class="col">
                                    <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                                    <p>{{ $data?->tab7?->quantities[$index] ?? __('---') }}</p>

                                </div>
                                <div class="col">
                                    <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                                    <p>{{ $data?->tab7?->notes[$index] ?? __('---') }}</p>
                                </div>
                                <div class="col-auto pt-3">

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
        @if ($data?->tab6?->special_items != null)
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0 text-white">Additional Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label
                                class="fw-bold">{{ __('Do you have any specific items that may require special packing/handling/storage packing?') }}</label>

                            @php
                                $isSpecialItemsYes = $data?->tab6?->special_items === 'yes';
                                $isSpecialItemsNo = $data?->tab6?->special_items === 'no';
                            @endphp

                            @if ($isSpecialItemsYes)
                                <div class="form-check">
                                    <input type="radio" name="special_items" id="special_items_yes"
                                        class="form-check-input" value="yes" checked disabled>
                                    <label for="special_items_yes"
                                        class="form-check-label">{{ __('Yes') }}</label>
                                </div>
                                <div id="additional-details" class="mb-3">
                                    <label for="special_item_details"
                                        class="fw-bold">{{ __('If Yes, please specify here') }}</label>
                                    <textarea name="special_item_details" id="special_item_details" class="form-control"
                                        placeholder="{{ __('Specify special items here') }}" rows="4" disabled>{{ $data?->tab6?->special_item_details ?? '' }}</textarea>
                                </div>
                            @elseif ($isSpecialItemsNo)
                                <div class="form-check">
                                    <input type="radio" name="special_items" id="special_items_no"
                                        class="form-check-input" value="no" checked disabled>
                                    <label for="special_items_no"
                                        class="form-check-label">{{ __('No') }}</label>
                                </div>
                            @else
                                <div class="form-check">
                                    <input type="radio" name="special_items" id="special_items_no"
                                        class="form-check-input" value="no" disabled>
                                    <label for="special_items_no"
                                        class="form-check-label">{{ __('No') }}</label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Dispatch section Section -->
        @if ($data?->dispatch_note != null)
            @if (in_array('dispatch', $permissions))
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0 text-white">Dispatch Note</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="fw-bold text-dark">{{ __('Dispatch Note') }}</label>
                            <p>{{ $data?->dispatch_note ?? __('-') }}</p>

                        </div>

                    </div>
                </div>
            @endif
        @endif
        <!-- Notes Section -->
        @if ($data?->tab8?->note_for_customer != null || $data?->tab8?->note_for_company != null)
            @if (in_array('customer_note', $permissions))
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0 text-white">Note Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="fw-bold text-dark">{{ __('Note for Customer') }}</label>
                            <p>{{ $data?->tab8?->note_for_customer ?? __('---') }}</p>

                        </div>

                        {{-- <div class="mb-3">
                            <label class="fw-bold text-dark">{{ __('Note for Company') }}</label>
                            <p>{{ $data?->tab8?->note_for_company ?? __('---') }}</p>

                        </div> --}}
                    </div>
                </div>
            @endif
        @endif
        {{--
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0 text-white">Insurance Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <p>{{ $data?->tab9?->amount ?? __('---') }}</p>
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Premium') }}</label>
                        <p>{{ $data?->tab9?->premium ?? __('---') }}</p>
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                        <p>{{ $data?->tab9?->type ?? __('---') }}</p>
                    </div>
                </div>
            </div>
        </div> --}}


        {{-- <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0 text-white">Save or Quote Details</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    @php
                        $options = [
                            'save' => __('Save'),
                            'quote' => __('Quote'),
                        ];
                    @endphp

                    @foreach ($options as $value => $label)
                        @if ($data?->tab10?->save_or_quote === $value)
                            <p><strong>{{ $label }}</strong></p>
                        @endif
                    @endforeach
                </div>

                <!-- Quote Form -->
                <div id="quote_form"
                    style="display: {{ $data?->tab10?->save_or_quote === 'quote' ? 'block' : 'none' }};">
                    <div class="row mb-3">
                        <div class="col text-center">
                            <label><strong>{{ __('SR#') }}</strong></label>
                        </div>
                        <div class="col text-center">
                            <label><strong>{{ __('Particular') }}</strong></label>
                        </div>
                        <div class="col text-center">
                            <label><strong>{{ __('Amount') }}</strong></label>
                        </div>
                        <div class="col text-center">
                            <label><strong>{{ __('Unit') }}</strong></label>
                        </div>
                    </div>

                    @if (!empty($data?->tab10?->particulars) && is_array($data?->tab10?->particulars))
                        @foreach ($data->tab10->particulars as $index => $particular)
                            <div class="row mb-3">
                                <div class="col text-center">
                                    <p>{{ $index + 1 }}</p>
                                </div>
                                <div class="col text-center">
                                    <p>{{ $particular ?? __('---') }}</p>
                                </div>
                                <div class="col text-center">
                                    <p>{{ $data?->tab10?->units[$index] ?? __('-') }}</p>
                                </div>
                                <div class="col text-center">
                                    <p>{{ $data?->tab10?->amounts[$index] ?? __('-') }}</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="row mb-3">
                            <div class="col text-center">
                                <p>{{ __('No particulars available.') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div> --}}





    </div>
</x-new-bookings>
