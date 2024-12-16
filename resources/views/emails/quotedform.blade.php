@component('mail::message')
# Booking Details

Dear {{ $data?->name }},

Thank you for choosing **{{ $data?->company?->name }}**.

---

### Booking Information:
- **Job Number**: {{ $data?->job_no }}
- **Customer Name**: {{ $data?->name }}
- **Email**: {{ $data?->email }}
- **Mobile Number**: {{ $data?->mobile_number }}
- **WhatsApp**: {{ $data?->whatsaap }}
- **From**: {{ $data?->from }}
- **To**: {{ $data?->to }}
- **Status**: {{ $data?->status }}
- **Reminder Date**: {{ \Carbon\Carbon::parse($data?->reminder_date)->format('F j, Y') }}
- **Reminder Note**: {{ $data?->reminder_note }}
@if($data?->discount)
- **Discount**: {{ $data?->discount }}%
@endif
---

### Shifting Date :
- **Moving Date**: {{ \Carbon\Carbon::parse($data?->tab2?->moving_date)->format('F j, Y') }}
- **Time**: {{ $data?->tab2?->time ? $data?->tab2?->time:'---' }}
- **Service Type**: {{ implode(', ', array_filter([$data?->tab2?->flexible_date, $data?->tab2?->one_day_advance, $data?->tab2?->shift_in_2_days])) }}

---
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
            $data?->almirah?->four_door_metal_almirah > 0)||
            $data?->sofa?->twoseatersofa > 0 ||
                                    $data?->sofa?->threeseatersofa > 0 ||
                                    $data?->sofa?->fourseatersofa > 0 ||
                                    $data?->sofa?->fiveseatersofa > 0 ||
                                    $data?->sofa?->sixseatersofa > 0 ||
                                    $data?->sofa?->reclinersofa > 0 ||
                                    $data?->sofa?->sofa_cum_bed > 0 ||
                                    $data?->sofa?->l_shape_sofa > 0 ||
                                    $data?->sofa?->puffy > 0 ||
                                    $data?->sofa?->settee > 0||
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
                                    $data?->bed?->cradle > 0||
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
                                    $data?->chair?->cane_chair > 0||
                                    $data?->almirah?->half_size_almirah > 0 ||
                                    $data?->almirah?->double_door_metal_almirah > 0 ||
                                    $data?->almirah?->double_door_wooden_almirah > 0 ||
                                    $data?->almirah?->double_door_plastic_almirah > 0 ||
                                    $data?->almirah?->three_door_wooden_almirah > 0 ||
                                    $data?->almirah?->three_door_metal_almirah > 0 ||
                                    $data?->almirah?->three_door_plastic_almirah > 0 ||
                                    $data?->almirah?->four_door_wooden_almirah > 0 ||
                                    $data?->almirah?->four_door_metal_almirah > 0||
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
                                    $data?->table?->plastic_table > 0||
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
                                    $data?->others?->file_rack > 0||
                                    $data?->materess?->single_mattress_foldable > 0 ||
                                    $data?->materess?->single_mattress_non_foldable > 0 ||
                                    $data?->materess?->double_mattress_foldable > 0 ||
                                    $data?->materess?->double_mattress_non_foldable > 0||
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
                $data?->homeutility?->ladder > 0||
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
                $data?->kithchenutility?->chimney > 0||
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
                    $data?->trunk?->iron_wooden_trunk_big > 0)||
                    $data?->gunnybag?->self_packed_bags > 0 ||
                                $data?->gunnybag?->company_gunny_bags > 0 ||
                                $data?->gunnybag?->self_packed_jumbo_plastic_bags > 0||
                                $data?->suitcase?->small_suitcase_bags > 0 ||
                                $data?->suitcase?->medium_suitcase_bags > 0 ||
                                $data?->suitcase?->large_suitcase_bags > 0||
                                $data?->gunnybag?->self_packed_bags > 0 ||
                                $data?->gunnybag?->company_gunny_bags > 0 ||
                                $data?->gunnybag?->self_packed_jumbo_plastic_bags > 0||
                                $data?->trunk?->iron_wooden_trunk_small > 0 ||
                                $data?->trunk?->iron_wooden_trunk_medium > 0 ||
                                $data?->trunk?->iron_wooden_trunk_big > 0||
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
                $data?->invertor?->invertor > 0||
                $data?->vehicle?->cycle > 0 ||
                                $data?->vehicle?->scooty > 0 ||
                                $data?->vehicle?->bike > 0 ||
                                $data?->vehicle?->car > 0||
                                $data?->gym_equipment?->exercise_cycle > 0 ||
                                $data?->gym_equipment?->treadmill > 0 ||
                                $data?->gym_equipment?->weights_dumbbells > 0||
                                $data?->musical_instrument?->piano > 0 ||
                                $data?->musical_instrument?->guitar > 0 ||
                                $data?->musical_instrument?->veena > 0 ||
                                $data?->musical_instrument?->tabla > 0 ||
                                $data?->musical_instrument?->drums > 0||
                                $data?->plant?->small_plants > 0 || $data?->plant?->medium_plants > 0 || $data?->plant?->big_plants > 0||
                                $data?->invertor?->invertor > 0
                                 )
### Inventory Detail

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

### Furniture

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
$data?->sofa?->settee > 0  )

### Sofa

@if($data?->sofa?->single_seater_sofa > 0)
- **Single Seater Sofa**: {{ $data?->sofa?->single_seater_sofa}}
@endif
@if ($data?->sofa?->twoseatersofa > 0)
- **Two Seater Sofa**: {{ $data?->sofa?->twoseatersofa}}
@endif
@if ($data?->sofa?->threeseatersofa > 0)
- **Three Seater Sofa**: {{ $data?->sofa?->threeseatersofa}}
@endif
@if ($data?->sofa?->fourseatersofa > 0)
- **4 Seater Sofa**:{{$data?->sofa?->fourseatersofa}}
@endif
@if ($data?->sofa?->fiveseatersofa > 0)
- **5 Seater Sofa**:{{$data?->sofa?->fiveseatersofa}}
@endif
@if ($data?->sofa?->sixseatersofa > 0)
- **6 Seater Sofa**:{{$data?->sofa?->sixseatersofa}}
@endif
@if ($data?->sofa?->reclinersofa > 0)
- **Recliner Sofa**:{{$data?->sofa?->reclinersofa}}
@endif
@if ($data?->sofa?->sofa_cum_bed > 0)
- **Sofa cum bed**:{{$data?->sofa?->sofa_cum_bed}}
@endif
@if ($data?->sofa?->l_shape_sofa > 0)
- **L shape sofa**:{{$data?->sofa?->l_shape_sofa}}
@endif
@if ($data?->sofa?->puffy > 0)
- **Puffy**:{{$data?->sofa?->puffy}}
@endif
@if ($data?->sofa?->settee > 0)
- **Settee**:{{$data?->sofa?->settee}}
@endif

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

### Bed


@if($data?->bed?->double_bed_dismantallable > 0)
- **Double bed (Dismantallable)**: {{ $data?->bed?->double_bed_dismantallable}}
@endif
@if ($data?->bed?->double_bed_non_dismantallabl > 0)
- **Double bed (Non -Dismantallable)**: {{ $data?->bed?->double_bed_non_dismantallabl}}
@endif
@if ($data?->bed?->single_bed_dismantallable > 0)
- **Single bed (Dismantallable)**: {{ $data?->bed?->single_bed_dismantallable}}
@endif
@if ($data?->bed?->single_bed_non_dismantallable > 0)
- **Single bed (NON -Dismantallable)**:{{$data?->bed?->single_bed_non_dismantallable}}
@endif
@if ($data?->bed?->bunk_bed > 0)
- **Bunk bed**:{{$data?->bed?->bunk_bed}}
@endif
@if ($data?->bed?->folding_cot > 0)
- **Folding cot**:{{$data?->bed?->folding_cot}}
@endif
@if ($data?->bed?->diwan > 0)
- **Diwan**:{{$data?->bed?->diwan}}
@endif
@if ($data?->bed?->hospital_bed > 0)
- **Hospital bed**:{{$data?->bed?->hospital_bed}}
@endif
@if ($data?->bed?->diwan_cum_bed > 0)
- **Diwan cum bed**:{{$data?->bed?->diwan_cum_bed }}
@endif
@if ($data?->bed?->baby_bed > 0)
- **Babby bed**:{{$data?->bed?->baby_bed}}
@endif
@if ($data?->bed?->cradle > 0)
- **Cradle**:{{$data?->bed?->cradle}}
@endif

@endif

@if ($data?->materess?->single_mattress_foldable > 0 ||
$data?->materess?->single_mattress_non_foldable > 0 ||
$data?->materess?->double_mattress_foldable > 0 ||
$data?->materess?->double_mattress_non_foldable > 0)
### Matress
@if ($data?->materess?->single_mattress_foldable > 0)
- **Single matress foldable**:{{$data?->materess?->single_mattress_foldable}}
@endif
@if ($data?->materess?->single_mattress_foldable > 0)
- **Single matress non foldable**:{{$data?->materess?->single_mattress_foldable }}
@endif
@if ($data?->materess?->single_mattress_foldable > 0)
- **Double mattress foldable**:{{$data?->materess?->single_mattress_foldable}}
@endif
@if ($data?->materess?->double_mattress_non_foldable > 0)
- **Double mattress non foldable**:{{$data?->materess?->double_mattress_non_foldable}}
@endif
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
### Chair
@if($data?->chair?->plastic_chair > 0)
- **Plastic chair**: {{ $data?->chair?->plastic_chair}}
@endif
@if ($data?->chair?->dinning_table_chair> 0)
- **Dinning Table chair**: {{ $data?->chair?->dinning_table_chai}}
@endif
@if ($data?->chair?->office_chair > 0)
- **Office chair**: {{ $data?->chair?->office_chair}}
@endif
@if ($data?->chair?->computer_chair > 0)
- **Computer chair**:{{$data?->chair?->computer_chair}}
@endif
@if ($data?->chair?->rocking_chair > 0)
- **Rocking chair**:{{$data?->chair?->rocking_chair}}
@endif
@if ($data?->chair?->bean_bag > 0)
- **Bean Bag**:{{$data?->chair?->bean_bag}}
@endif
@if ($data?->chair?->puffy > 0)
- **Puffy**:{{$data?->chair?->puffy}}
@endif
@if ($data?->chair?->folding_chair > 0)
- **Folding Chair**:{{$data?->chair?->folding_chair}}
@endif
@if ($data?->chair?->bench > 0)
- **Bench**:{{$data?->chair?->bench }}
@endif
@if ($data?->chair?->wooden_chair > 0)
- **Wooden chair**:{{$data?->chair?->wooden_chair}}
@endif
@if ($data?->chair?->cane_chair > 0)
- **Cane chair**:{{$data?->chair?->cane_chair}}
@endif
@endif

@if (
$data?->almirah?->half_size_almirah >0||
$data?->almirah?->half_size_almirah > 0 ||
$data?->almirah?->double_door_metal_almirah > 0 ||
$data?->almirah?->double_door_wooden_almirah > 0 ||
$data?->almirah?->double_door_plastic_almirah > 0 ||
$data?->almirah?->three_door_wooden_almirah > 0 ||
$data?->almirah?->three_door_metal_almirah > 0 ||
$data?->almirah?->three_door_plastic_almirah > 0 ||
$data?->almirah?->four_door_wooden_almirah > 0 ||
$data?->almirah?->four_door_metal_almirah > 0 ||
$data?->almirah?->sliding_door_almirah > 0 ||
$data?->almirah?->five_door_metal_almirah >0 ||
$data?->almirah?->five_door_wooden_almirah>0 ||
$data?->almirah?->small_chest_of_drawer >0 ||
$data?->almirah?->medium_chest_of_drawer >0 ||
$data?->almirah?->cloth_wardrobe > 0 ||
$data?->almirah?->sliding_door_wardrobe > 0)

### Almirah


@if($data?->almirah?->half_size_almirah > 0)
- **Half size almirah**: {{ $data?->almirah?->half_size_almirah}}
@endif
@if ($data?->almirah?->double_door_metal_almirah> 0)
- **Double door almirah (metal)**: {{ $data?->almirah?->double_door_metal_almira}}
@endif
@if ($data?->almirah?->double_door_wooden_almirah > 0)
- **Double door almirah ( wooden )**: {{ $data?->almirah?->double_door_wooden_almirah}}
@endif
@if ($data?->almirah?->sliding_door_almirah > 0)
- **Sliding door almirah **: {{ $data?->almirah?->sliding_door_almirah}}
@endif
@if ($data?->almirah?->double_door_plastic_almirah > 0)
- *Double door almirah (plastic )**:{{$data?->almirah?->double_door_plastic_almirah}}
@endif

@if ($data?->almirah?->three_door_wooden_almirah > 0)
- **Triple door almirah (wooden)**:{{$data?->almirah?->three_door_wooden_almirah}}
@endif
@if ($data?->almirah?->three_door_metal_almirah > 0)
- **Triple door almirah (metal)**:{{$data?->almirah?->three_door_metal_almirah}}
@endif
@if ($data?->almirah?->three_door_plastic_almirah > 0)
- **Puffy**:{{$data?->almirah?->three_door_plastic_almirah}}
@endif
@if ($data?->almirah?->four_door_wooden_almirah > 0)
- **Folding Chair**:{{$data?->almirah?->four_door_wooden_almirah}}
@endif
@if ($data?->almirah?->four_door_metal_almirah > 0)
- **Four door almirah (metal)**:{{$data?->almirah?->four_door_metal_almirah }}
@endif

@if ($data?->almirah?->five_door_metal_almirah > 0)
- **Five door almirah (metal)**:{{$data?->almirah?->five_door_metal_almirah }}
@endif
@if ($data?->almirah?->five_door_wooden_almirah > 0)
- **Five door almirah (wooden)**:{{$data?->almirah?->five_door_wooden_almirah }}
@endif
@if ($data?->almirah?->small_chest_of_drawer > 0)
- **Chest of drawer (small size)**:{{$data?->almirah?->small_chest_of_drawer }}
@endif
@if ($data?->almirah?->medium_chest_of_drawer > 0)
- **Chest of drawer (medium size)**:{{$data?->almirah?->medium_chest_of_drawer }}
@endif
@if ($data?->almirah?->cloth_wardrobe  > 0)
- **Cloth wardrobe**:{{$data?->almirah?->cloth_wardrobe  }}
@endif
@if ($data?->almirah?->sliding_door_wardrobe > 0)
- **Sliding door wardrobe**:{{$data?->almirah?->sliding_door_wardrobe }}
@endif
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

### Table

@if($data?->table?->office_table > 0)
- **Office Table**: {{ $data?->table?->office_table}}
@endif
@if ($data?->table?->study_table> 0)
- **Study Table**: {{ $data?->table?->study_tabl}}
@endif
@if ($data?->table?->computer_table > 0)
- **Computer Table**: {{ $data?->table?->computer_table}}
@endif
@if ($data?->table?->center_table > 0)
- **Center Table**:{{$data?->table?->center_table}}
@endif
@if ($data?->table?->teapoy_table  > 0)
- **Teapoy Table**:{{$data?->table?->teapoy_table }}
@endif
@if ($data?->table?->dinning_table > 0)
- **Dinning Table**:{{$data?->table?->dinning_table}}
@endif
@if ($data?->table?->bed_side_table > 0)
- **Bed side Table**:{{$data?->table?->bed_side_table}}
@endif
@if ($data?->table?->side_table > 0)
- **Side Table**:{{$data?->table?->side_table}}
@endif
@if ($data?->table?->corner_table > 0)
- **Corner Table**:{{$data?->table?->corner_table }}
@endif
@if ($data?->table?->folding_table_small > 0)
- **Folding Table Small**:{{$data?->table?->folding_table_small}}
@endif
@if ($data?->table?->folding_table_big > 0)
- **Folding Table Big**:{{$data?->table?->folding_table_big}}
@endif
@if ($data?->table?->console_table > 0)
- **Console Table**:{{$data?->table?->console_table}}
@endif
@if ($data?->table?->plastic_table > 0)
- **Plastic Table**:{{$data?->table?->plastic_table}}
@endif
@endif

@if (  $data?->others?->wall_unit > 0 ||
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
### Others

@if ($data?->others?->wall_unit > 0)
- **Wall unit**:{{$data?->others?->wall_unit}}
@endif
@if ($data?->others?->tv_unit > 0)
- **TV unit/TV trolley**:{{$data?->others?->tv_unit}}
@endif
@if ($data?->others?->small_bookshelf > 0)
- **Bookshelf (small)**:{{$data?->others?->small_bookshelf}}
@endif
@if ($data?->others?->big_bookshelf > 0)
- **Bookshelf (big)**:{{$data?->others?->big_bookshelf}}
@endif
@if ($data?->others?->crockery_unit > 0)
- **Bookshelf (big)**:{{$data?->others?->crockery_unit }}
@endif
@if ($data?->others?->glass_showcase > 0)
- **Glass (crockery) showcase**:{{$data?->others?->glass_showcase}}
@endif
@if ($data?->others?->showcase > 0)
- **Showcase**:{{$data?->others?->showcase}}
@endif
@if ($data?->others?->marble_mandir_big > 0)
- **Marble mandir big**:{{$data?->others?->marble_mandir_big}}
@endif
@if ($data?->others?->marble_mandir_medium > 0)
- **Marble mandir medium**:{{$data?->others?->marble_mandir_medium}}
@endif
@if ($data?->others?->wooden_mandir > 0)
- **Wooden mandir**:{{$data?->others?->wooden_mandir}}
@endif
@if ($data?->others?->dressing_table > 0)
- **Dressing table
**:{{$data?->others?->dressing_table }}
@endif
@if ($data?->others?->shoe_rack > 0)
- **Shoe rack**:{{$data?->others?->shoe_rack}}
@endif
@if ($data?->others?->bar_unit > 0)
- **Bar Unit"**:{{$data?->others?->bar_unit}}
@endif
@if ($data?->others?->mirror > 0)
- **Mirror**:{{$data?->others?->mirror}}
@endif
@if ($data?->others?->corner_stand > 0)
- **Corner stand**:{{$data?->others?->corner_stand}}
@endif
@if ($data?->others?->bar_trolley > 0)
- **Bar trolley**:{{$data?->others?->bar_trolley }}
@endif
@if ($data?->others?->file_rack > 0)
- **File Rack**:{{$data?->others?->file_rack}}
@endif
@endif
@endif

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

### Appliances
@if (
$data?->tv?->up_to_28 > 0 ||
$data?->tv?->from_29_to_43 > 0 ||
$data?->tv?->from_49_to_55 > 0 ||
$data?->tv?->above_55 > 0 ||
$data?->tv?->home_theater > 0)
### TV

@if ($data?->tv?->up_to_28 > 0)
- **Upto 28"**:{{$data?->tv?->up_to_28}}
@endif
@if ($data?->tv?->from_29_to_43 > 0)
- **29" to 43"**:{{$data?->tv?->from_29_to_43}}
@endif
@if ($data?->tv?->from_49_to_55 > 0)
- **49" to 55"**:{{$data?->tv?->from_49_to_55}}
@endif
@if ($data?->tv?->above_55 > 0)
- **Above 55"**:{{$data?->tv?->above_55 }}
@endif
@if ($data?->tv?->home_theater > 0)
- **Home Theater**:{{$data?->tv?->home_theater}}
@endif

@endif

@if (
$boooking?->fridge?->mini_fridge > 0 ||
$boooking?->fridge?->upto_80_ltrs > 0 ||
$boooking?->fridge?->medium_300_ltrs > 0 ||
$boooking?->fridge?->upto_400_ltrs > 0 ||
$boooking?->fridge?->above_450 > 0)

### Fridge
@if ($boooking?->fridge?->mini_fridge > 0)
- **Mini Fridge**:{{$boooking?->fridge?->mini_fridge}}
@endif
@if ($boooking?->fridge?->upto_80_ltrs > 0)
- **Small - Upto 80 Ltrs**:{{$boooking?->fridge?->upto_80_ltrs}}
@endif
@if ($boooking?->fridge?->medium_300_ltrs > 0)
- **Medium - Upto 300 Ltrs**:{{$boooking?->fridge?->medium_300_ltrs}}
@endif
@if ( $boooking?->fridge?->upto_400_ltrs > 0)
- **Large upto 400 Ltrs**:{{$boooking?->fridge?->upto_400_ltrs }}
@endif
@if ( $boooking?->fridge?->above_450 > 0)
- **Large Above 450 Ltrs**:{{$boooking?->fridge?->above_450}}
@endif
@endif

@if (
$data?->ac?->ac_split > 0 ||
$data?->ac?->ac_window > 0 ||
$data?->ac?->ac_tower > 0 ||
$data?->ac?->cooler > 0 ||
$data?->ac?->ceiling_fan > 0 ||
$data?->ac?->table_fan > 0)

### AC
@if ($data?->ac?->ac_split > 0)
- **AC (Split)**:{{$data?->ac?->ac_split}}
@endif
@if ($data?->ac?->ac_window > 0)
- **AC (WIndow)**:{{$data?->ac?->ac_window}}
@endif
@if ($data?->ac?->ac_tower > 0)
- **AC tower**:{{$data?->ac?->ac_tower}}
@endif
@if ($data?->ac?->cooler > 0)
- **Cooler**:{{$data?->ac?->cooler }}
@endif
@if ($data?->ac?->ceiling_fan > 0)
- **Ceiling Fan**:{{$data?->ac?->ceiling_fan}}
@endif
@if ($data?->ac?->table_fan > 0)
- **Table Fan**:{{$data?->ac?->table_fan}}
@endif
@endif

@if (
 $data?->computer?->computer > 0 ||
 $data?->computer?->printer > 0 ||
 $data?->computer?->scanner > 0)

### Computer
@if ($data?->computer?->computer > 0)
- **Computer**:{{$data?->computer?->computer}}
@endif
@if ($data?->computer?->printer > 0)
- **Printer**:{{$data?->computer?->printer }}
@endif
@if ($data?->computer?->scanner > 0)
- **Scanner**:{{$data?->computer?->scanner}}
@endif

@endif

@if (
$data?->homeutility?->swing_machine > 0 ||
$data?->homeutility?->vacuum_cleaner > 0 ||
$data?->homeutility?->lamp > 0 ||
$data?->homeutility?->iron_board > 0 ||
$data?->homeutility?->dish_antenna > 0 ||
$data?->homeutility?->decorative_items > 0 ||
$data?->homeutility?->mirror_big > 0 ||
$data?->homeutility?->ladder > 0)
### Home utility
@if ($data?->homeutility?->swing_machine > 0)
- **Swing Machine**:{{$data?->homeutility?->swing_machine}}
@endif
@if ($data?->homeutility?->vacuum_cleaner > 0)
- **Vaccum Cleaner**:{{$data?->homeutility?->vacuum_cleaner}}
@endif
@if ($data?->homeutility?->lamp > 0)
- **Lamp**:{{$data?->homeutility?->lamp}}
@endif
@if ($data?->homeutility?->iron_board > 0)
- **Iron Board**:{{$data?->homeutility?->iron_board }}
@endif
@if ($data?->homeutility?->dish_antenna > 0)
- **Dish Antenna**:{{$data?->homeutility?->dish_antenna}}
@endif
@if ($data?->homeutility?->decorative_items > 0)
- **Decorative Items**:{{$data?->homeutility?->decorative_items}}
@endif
@if ($data?->homeutility?->mirror_big > 0)
- **Mirror Big**:{{$data?->homeutility?->mirror_big}}
@endif
@if ($data?->homeutility?->ladder > 0)
- **Ladder**:{{$data?->homeutility?->ladder}}
@endif
@endif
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

### Kitchen\Btahroom
@if ($data?->bathroomutility?->washing_machine > 0 ||
$data?->bathroomutility?->bucket > 0 ||
$data?->bathroomutility?->tub > 0 ||
$data?->bathroomutility?->geyser > 0 ||
$data?->bathroomutility?->bathtub > 0 ||
$data?->bathroomutility?->water_drum > 0)
### Bathroom Utility
@if ($data?->bathroomutility?->washing_machine > 0)
- **Washing Machine**:{{$data?->bathroomutility?->washing_machine}}
@endif
@if ($data?->bathroomutility?->bucket > 0)
- **Bucket**:{{$data?->bathroomutility?->bucket}}
@endif
@if ($data?->bathroomutility?->tub  > 0)
- **Tub**:{{$data?->bathroomutility?->tub }}
@endif
@if ($data?->bathroomutility?->geyser > 0)
- **Geyser**:{{$data?->bathroomutility?->geyser }}
@endif
@if ($data?->bathroomutility?->bathtub > 0)
- **Bath Tub**:{{$data?->bathroomutility?->bathtub}}
@endif
@if ($data?->bathroomutility?->water_drum > 0)
- **Water Drum**:{{$data?->bathroomutility?->water_drum}}
@endif
@endif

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

### Kitchen Utility
@if ($data?->kithchenutility?->kitchen_trolley > 0)
- **Kitchen Trolley**:{{$data?->kithchenutility?->kitchen_trolley}}
@endif
@if ($data?->kithchenutility?->kitchen_wall_unit > 0)
- **Kitchen Wall unit**:{{$data?->kithchenutility?->kitchen_wall_unit}}
@endif
@if ($data?->kithchenutility?->gas_stove  > 0)
- **Gas Stove**:{{$data?->kithchenutility?->gas_stove }}
@endif
@if ($data?->kithchenutility?->kitchen_rack > 0)
- **Kitchen Rack**:{{$data?->kithchenutility?->kitchen_rack }}
@endif
@if ($data?->kithchenutility?->cooking_range > 0)
- **Cooking Range**:{{$data?->kithchenutility?->cooking_range}}
@endif
@if ($data?->kithchenutility?->gas_cylinder > 0)
- **Gas Cylinder**:{{$data?->kithchenutility?->gas_cylinder}}
@endif
@if ($data?->kithchenutility?->microwave_otg > 0)
- **Microwave/otg**:{{$data?->kithchenutility?->microwave_otg}}
@endif
@if ($data?->kithchenutility?->water_purifier  > 0)
- **Water Purifier**:{{$data?->kithchenutility?->water_purifier }}
@endif
@if ($data?->kithchenutility?->dishwasher > 0)
- **Dish washer**:{{$data?->kithchenutility?->dishwasher }}
@endif
@if ($data?->kithchenutility?->exhaust_fan > 0)
- **Exhaust Fan**:{{$data?->kithchenutility?->exhaust_fan}}
@endif
@if ($data?->kithchenutility?->chimney > 0)
- **Chimney**:{{$data?->kithchenutility?->chimney}}
@endif
@endif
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
### Boxes/Bags
@if ($data?->cartoon?->self_packed_boxes > 0 ||
$data?->cartoon?->company_carton_boxes > 0)
### Cartoon
@if ($data?->cartoon?->self_packed_boxes > 0)
- **Self packed boxes**:{{$data?->cartoon?->self_packed_boxes }}
@endif
@if ($data?->cartoon?->company_carton_boxes > 0)
- **Company carton boxes**:{{$data?->cartoon?->company_carton_boxes}}
@endif
@endif

@if (
$data?->gunny_bag?->self_packed_bags > 0 ||
$data?->gunny_bag?->company_gunny_bags > 0 ||
$data?->gunny_bag?->self_packed_jumbo_plastic_bags > 0)
### Gunny Bag
@if ($data?->gunny_bag?->self_packed_bags > 0)
- **Self packed bags**:{{$data?->gunny_bag?->self_packed_bags }}
@endif
@if ($data?->gunny_bag?->company_gunny_bags > 0)
- **Company gunny bags**:{{$data?->gunny_bag?->company_gunny_bags}}
@endif
@if ($data?->gunny_bag?->self_packed_jumbo_plastic_bags > 0)
- **Self packed jumbo plastic bags**:{{$data?->gunny_bag?->self_packed_jumbo_plastic_bags}}
@endif
@endif

@if (
$data?->suitcase?->small_suitcase_bags > 0 ||
$data?->suitcase?->medium_suitcase_bags > 0 ||
$data?->suitcase?->large_suitcase_bags > 0)

### Suitcase
 @if ($data?->suitcase?->small_suitcase_bags > 0)
- **Small suitcase/Bags**:{{$data?->suitcase?->small_suitcase_bags }}
@endif
@if ($data?->suitcase?->medium_suitcase_bags > 0)
- **Medium suitcase/Bags**:{{$data?->suitcase?->medium_suitcase_bags}}
@endif
@if ($data?->suitcase?->large_suitcase_bags > 0)
- **Large suitcase/Bags**:{{$data?->suitcase?->large_suitcase_bags}}
@endif
@endif

@if ($data?->trunk?->iron_wooden_trunk_small > 0 ||
$data?->trunk?->iron_wooden_trunk_medium > 0 ||
$data?->trunk?->iron_wooden_trunk_big > 0)
### Trunk
@if ($data?->trunk?->iron_wooden_trunk_small > 0)
- **Iron/wooden trunk (small)**:{{$data?->trunk?->iron_wooden_trunk_small }}
@endif
@if ($data?->trunk?->iron_wooden_trunk_medium  > 0)
- **Iron/wooden trunk (medium)**:{{$data?->trunk?->iron_wooden_trunk_medium }}
@endif
@if ($data?->trunk?->iron_wooden_trunk_big > 0)
- **Iron/wooden trunk (big)**:{{$data?->trunk?->iron_wooden_trunk_big}}
@endif
@endif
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
($data?->plant?->small_plants > 0 ||
$data?->plant?->medium_plants > 0 ||
$data?->plant?->big_plants > 0) ||
$data?->invertor?->invertor > 0)
### Vehicles\Others
@if (
$data?->vehicle?->cycle > 0 ||
$data?->vehicle?->scooty > 0 ||
$data?->vehicle?->bike > 0 ||
$data?->vehicle?->car > 0)
### Vehicle
@if ($data?->vehicle?->cycle > 0)
- **Cycle**:{{$data?->vehicle?->cycle }}
@endif
@if ($data?->vehicle?->scooty  > 0)
- **Scooty**:{{$data?->vehicle?->scooty }}
@endif
@if ($data?->vehicle?->bike > 0)
- **Bike**:{{$data?->vehicle?->bike}}
@endif
@if ($data?->vehicle?->car > 0)
- **Car**:{{$data?->vehicle?->car}}
@endif
@endif

@if ($data?->music_intrument?->piano > 0 ||
$data?->music_intrument?->guitar > 0 ||
$data?->music_intrument?->veena > 0 ||
$data?->music_intrument?->tabla > 0 ||
$data?->music_intrument?->drums > 0)
### Music Instrument

@if ($data?->music_intrument?->piano > 0)
- **Piano**:{{$data?->music_intrument?->piano }}
@endif
@if ($data?->music_intrument?->guitar  > 0)
- **Guitar**:{{$data?->music_intrument?->guitar }}
@endif
@if ($data?->music_intrument?->veena > 0)
- **Veena**:{{$data?->music_intrument?->veena}}
@endif
@if ($data?->music_intrument?->tabla > 0)
- **Tabla**:{{$data?->music_intrument?->tabla}}
@endif
@if ($data?->music_intrument?->drums > 0)
- **Drums**:{{$data?->music_intrument?->drums}}
@endif
@endif

@if ($data?->gym_equipment?->exercise_cycle > 0 ||
$data?->gym_equipment?->treadmill > 0 ||
$data?->gym_equipment?->weights_dumbbells > 0)
### Gym equipment

@if ($data?->gym_equipment?->exercise_cycle > 0)
- **Exercise Cycle**:{{$data?->gym_equipment?->exercise_cycle}}
@endif
@if ($data?->gym_equipment?->treadmill > 0)
- **Treadmil**:{{$data?->gym_equipment?->treadmill}}
@endif
@if ($data?->gym_equipment?->weights_dumbbells > 0)
- **Weights/Dumbbells**:{{$data?->gym_equipment?->weights_dumbbells}}
@endif
@endif
@if (
$data?->plant?->small_plants > 0 ||
$data?->plant?->medium_plants > 0 ||
$data?->plant?->big_plants > 0)
### Plant
@if ($data?->plant?->small_plants > 0)
- **Small Plants**:{{$data?->plant?->small_plants}}
@endif
@if ($data?->plant?->medium_plants > 0)
- **Medium Plants**:{{$data?->plant?->medium_plants}}
@endif
@if ($data?->plant?->big_plants > 0)
- *Big Plants**:{{$data?->plant?->big_plants}}
@endif
@endif
@if ($data?->invertor?->invertor > 0)
 ### Invertor
 @if ($data?->invertor?->invertor > 0)
- **Invertor /Battery**:{{$data?->invertor?->invertor}}
@endif
@endif
@endif
@endif
@if($data?->tab4?->full_address_from != null || $data?->tab4?->size != null || $data?->tab4?->floor_from != null || $data?->tab4?->lift_from != null || $data?->tab4?->distance_from != null)
---
### From Address:
- **Full Address**: {{ is_array($data?->tab4?->full_address_from) ? implode(', ', $data?->tab4?->full_address_from) : ($data?->tab4?->full_address_from ?? '---') }}
- **Size**: {{ is_array($data?->tab4?->size) ? implode(', ', $data?->tab4?->size) : ($data?->tab4?->size ?? '---') }}
- **Floor**: {{ is_array($data?->tab4?->floor_from) ? implode(', ', $data?->tab4?->floor_from) : ($data?->tab4?->floor_from ?? '---') }}
- **Lift Available**: {{ is_array($data?->tab4?->lift_from) ? implode(', ', $data?->tab4?->lift_from) : ($data?->tab4?->lift_from ?? '---') }}
- **Distance from Vehicle to Stairs**: {{ is_array($data?->tab4?->distance_from) ? implode(', ', $data?->tab4?->distance_from) : ($data?->tab4?->distance_from ?? '---') }}
@if($data?->tab4?->note)
- **Note**: {{ is_array($data?->tab4?->note) ? implode(', ', $data?->tab4?->note) : ($data?->tab4?->note ?? '---') }}
@endif
---
@endif
@if($data?->tab5?->full_address_to != null || $data?->tab5?->size != null || $data?->tab5?->floor_to != null || $data?->tab5?->lift_to != null || $data?->tab5?->distance_to != null)
---
### To Address:
- **Full Address**: {{ is_array($data?->tab5?->full_address_to) ? implode(', ', $data?->tab5?->full_address_to) : ($data?->tab5?->full_address_to ?? '---') }}
- **Size**: {{ is_array($data?->tab5?->size) ? implode(', ', $data?->tab5?->size) : ($data?->tab5?->size ?? '---') }}
- **Floor**: {{ is_array($data?->tab5?->floor_to) ? implode(', ', $data?->tab5?->floor_to) : ($data?->tab5?->floor_to ?? '---') }}
- **Lift Available**: {{ is_array($data?->tab5?->lift_to) ? implode(', ', $data?->tab5?->lift_to) : ($data?->tab5?->lift_to ?? '---') }}
- **Distance from Vehicle to Stairs**: {{ is_array($data?->tab5?->distance_to) ? implode(', ', $data?->tab5?->distance_to) : ($data?->tab5?->distance_to ?? '---') }}
@if($data?->tab5?->note)
- **Note**: {{ is_array($data?->tab5?->note) ? implode(', ', $data?->tab5?->note) : ($data?->tab5?->note ?? '---') }}
@endif
---
@endif

@if ($data?->tab6?->special_items === 'yes' && !is_null($data?->tab6?->special_item_details))
### Additional Details :
- **Special Handling/Storage Required**: {{ is_array($data?->tab6?->special_item_details) ? implode(', ', $data?->tab6?->special_item_details) : $data?->tab6?->special_item_details }}
@endif

---
@if($data?->tab7?->services!=null||$data?->tab7?->amounts!=null||$data?->tab7?->quantities!=null||$data?->tab7?->notes!=null)
### Additional Services :
@php
    $services = is_string($data?->tab7?->services) ? json_decode($data?->tab7?->services, true) : $data?->tab7?->services;
    $amounts = is_string($data?->tab7?->amounts) ? json_decode($data?->tab7?->amounts, true) : $data?->tab7?->amounts;
    $quantities = is_string($data?->tab7?->quantities) ? json_decode($data?->tab7?->quantities, true) : $data?->tab7?->quantities;
    $notes = is_string($data?->tab7?->notes) ? json_decode($data?->tab7?->notes, true) : $data?->tab7?->notes;
@endphp

@if (is_array($services) && is_array($amounts) && is_array($quantities) && is_array($notes))
@foreach ($services as $index => $service)
- **Service**: {{ $service}}
- **Amount**: {{ $amounts[$index]}}
- **Quantity**: {{ $quantities[$index]}}
- **Note**: {{ $notes[$index]}}
@endforeach
@else
- **Service**: {{ $data?->tab7?->services }}
- **Amount**: {{ $data?->tab7?->amounts }}
- **Quantity**: {{ $data?->tab7?->quantities }}
- **Note**: {{ $data?->tab7?->notes }}
@endif

---
@endif
@if($data?->tab8?->note_for_customer!=null||$data?->tab8?->note_for_company!=null)
### Notes :
- **Note for Customer**: {{ $data?->tab8?->note_for_customer }}
- **Note for Company**: {{ $data?->tab8?->note_for_company }}

---
@endif
@if( $data?->tab9?->amount!=null||$data?->tab9?->premium!=null||$data?->tab9?->type!=null)
### Insurance Details :
- **Amount**: {{ $data?->tab9?->amount }}
- **Premium**: {{ $data?->tab9?->premium }}
- **Type**: {{ $data?->tab9?->type }}

---
@endif
@if($data?->tab10?->save_or_quote!=null||$data?->tab10?->particulars!=null||$data?->tab10?->units!=null||$data?->tab10?->amounts!=null)
### Shifting Quote :
@if ($data?->tab10?->save_or_quote === 'quote')
    @php
        $particulars = is_string($data?->tab10?->particulars) ? json_decode($data?->tab10?->particulars, true) : $data?->tab10?->particulars;
        $units = is_string($data?->tab10?->units) ? json_decode($data?->tab10?->units, true) : $data?->tab10?->units;
        $amounts = is_string($data?->tab10?->amounts) ? json_decode($data?->tab10?->amounts, true) : $data?->tab10?->amounts;
    @endphp

| SR# | Particular | Unit | Amount |
|:---:|------------|------|--------|
    @foreach ($particulars as $index => $particular)
    | {{ $index + 1 }} | {{ $particular}} | {{ $units[$index]}} | {{ $amounts[$index]}} |
    @endforeach
@endif

---
@endif
Best regards,
**{{ $data?->company?->name }}**
@endcomponent
