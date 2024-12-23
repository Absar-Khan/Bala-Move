@component('mail::message')
# Booking Details

Dear {{ $booking?->name }},

Thank you for choosing **{{ $booking?->company?->name }}**.

---

### Booking Information:
- **Job Number**: {{ $booking?->job_no }}
- **Customer Name**: {{ $booking?->name }}
- **Email**: {{ $booking?->email }}
- **Mobile Number**: {{ $booking?->mobile_number }}
- **WhatsApp**: {{ $booking?->whatsaap }}
- **From**: {{ $booking?->from }}
- **To**: {{ $booking?->to }}
- **Status**: {{ $booking?->status }}
- **Reminder Date**: {{ \Carbon\Carbon::parse($booking?->reminder_date)->format('F j, Y') }}
- **Reminder Note**: {{ $booking?->reminder_note }}
@if($booking?->discount)
- **Discount**: {{ $booking?->discount }}%
@endif
---

### Shifting Date :
- **Moving Date**: {{ \Carbon\Carbon::parse($booking?->tab2?->moving_date)->format('F j, Y') }}
- **Time**: {{ $booking?->tab2?->time ? $booking?->tab2?->time:'---' }}
- **Service Type**: {{ implode(', ', array_filter([$booking?->tab2?->flexible_date, $booking?->tab2?->one_day_advance, $booking?->tab2?->shift_in_2_days])) }}

---
@if (
    $booking?->sofa?->twoseatersofa > 0 ||
        $booking?->sofa?->threeseatersofa > 0 ||
        $booking?->sofa?->fourseatersofa > 0 ||
        $booking?->sofa?->fiveseatersofa > 0 ||
        $booking?->sofa?->sixseatersofa > 0 ||
        $booking?->sofa?->reclinersofa > 0 ||
        $booking?->sofa?->sofa_cum_bed > 0 ||
        $booking?->sofa?->l_shape_sofa > 0 ||
        $booking?->sofa?->puffy > 0 ||
        $booking?->sofa?->settee > 0 ||
        ($booking?->bed?->double_bed_dismantallable > 0 ||
            $booking?->bed?->double_bed_non_dismantallable > 0 ||
            $booking?->bed?->single_bed_dismantallable > 0 ||
            $booking?->bed?->single_bed_non_dismantallable > 0 ||
            $booking?->bed?->bunk_bed > 0 ||
            $booking?->bed?->folding_cot > 0 ||
            $booking?->bed?->diwan > 0 ||
            $booking?->bed?->hospital_bed > 0 ||
            $booking?->bed?->diwan_cum_bed > 0 ||
            $booking?->bed?->baby_bed > 0 ||
            $booking?->bed?->cradle > 0) ||
        ($booking?->materess?->single_mattress_foldable > 0 ||
            $booking?->materess?->single_mattress_non_foldable > 0 ||
            $booking?->materess?->double_mattress_foldable > 0 ||
            $booking?->materess?->double_mattress_non_foldable > 0) ||
        ($booking?->almirah?->half_size_almirah > 0 ||
            $booking?->almirah?->double_door_metal_almirah > 0 ||
            $booking?->almirah?->double_door_wooden_almirah > 0 ||
            $booking?->almirah?->double_door_plastic_almirah > 0 ||
            $booking?->almirah?->three_door_wooden_almirah > 0 ||
            $booking?->almirah?->three_door_metal_almirah > 0 ||
            $booking?->almirah?->three_door_plastic_almirah > 0 ||
            $booking?->almirah?->four_door_wooden_almirah > 0 ||
            $booking?->almirah?->four_door_metal_almirah > 0)||
            $booking?->sofa?->twoseatersofa > 0 ||
                                    $booking?->sofa?->threeseatersofa > 0 ||
                                    $booking?->sofa?->fourseatersofa > 0 ||
                                    $booking?->sofa?->fiveseatersofa > 0 ||
                                    $booking?->sofa?->sixseatersofa > 0 ||
                                    $booking?->sofa?->reclinersofa > 0 ||
                                    $booking?->sofa?->sofa_cum_bed > 0 ||
                                    $booking?->sofa?->l_shape_sofa > 0 ||
                                    $booking?->sofa?->puffy > 0 ||
                                    $booking?->sofa?->settee > 0||
                                    $booking?->bed?->double_bed_dismantallable > 0 ||
                                    $booking?->bed?->double_bed_non_dismantallable > 0 ||
                                    $booking?->bed?->single_bed_dismantallable > 0 ||
                                    $booking?->bed?->single_bed_non_dismantallable > 0 ||
                                    $booking?->bed?->bunk_bed > 0 ||
                                    $booking?->bed?->folding_cot > 0 ||
                                    $booking?->bed?->diwan > 0 ||
                                    $booking?->bed?->hospital_bed > 0 ||
                                    $booking?->bed?->diwan_cum_bed > 0 ||
                                    $booking?->bed?->baby_bed > 0 ||
                                    $booking?->bed?->cradle > 0||
                                    $booking?->chair?->plastic_chair > 0 ||
                                    $booking?->chair?->dinning_table_chair > 0 ||
                                    $booking?->chair?->office_chair > 0 ||
                                    $booking?->chair?->computer_chair > 0 ||
                                    $booking?->chair?->rocking_chair > 0 ||
                                    $booking?->chair?->bean_bag > 0 ||
                                    $booking?->chair?->puffy > 0 ||
                                    $booking?->chair?->folding_chair > 0 ||
                                    $booking?->chair?->bench > 0 ||
                                    $booking?->chair?->wooden_chair > 0 ||
                                    $booking?->chair?->cane_chair > 0||
                                    $booking?->almirah?->half_size_almirah > 0 ||
                                    $booking?->almirah?->double_door_metal_almirah > 0 ||
                                    $booking?->almirah?->double_door_wooden_almirah > 0 ||
                                    $booking?->almirah?->double_door_plastic_almirah > 0 ||
                                    $booking?->almirah?->three_door_wooden_almirah > 0 ||
                                    $booking?->almirah?->three_door_metal_almirah > 0 ||
                                    $booking?->almirah?->three_door_plastic_almirah > 0 ||
                                    $booking?->almirah?->four_door_wooden_almirah > 0 ||
                                    $booking?->almirah?->four_door_metal_almirah > 0||
                                    $booking?->table?->office_table > 0 ||
                                    $booking?->table?->study_table > 0 ||
                                    $booking?->table?->office_table > 0 ||
                                    $booking?->table?->computer_table > 0 ||
                                    $booking?->table?->center_table > 0 ||
                                    $booking?->table?->teapoy_table > 0 ||
                                    $booking?->table?->dinning_table > 0 ||
                                    $booking?->table?->bed_side_table > 0 ||
                                    $booking?->table?->side_table > 0 ||
                                    $booking?->table?->corner_table > 0 ||
                                    $booking?->table?->folding_table_small > 0 ||
                                    $booking?->table?->folding_table_big > 0 ||
                                    $booking?->table?->console_table > 0 ||
                                    $booking?->table?->plastic_table > 0||
                                    $booking?->others?->wall_unit > 0 ||
                                    $booking?->others?->tv_unit > 0 ||
                                    $booking?->others?->small_bookshelf > 0 ||
                                    $booking?->others?->big_bookshelf > 0 ||
                                    $booking?->others?->crockery_unit > 0 ||
                                    $booking?->others?->glass_showcase > 0 ||
                                    $booking?->others?->showcase > 0 ||
                                    $booking?->others?->marble_mandir_big > 0 ||
                                    $booking?->others?->marble_mandir_medium > 0 ||
                                    $booking?->others?->wooden_mandir > 0 ||
                                    $booking?->others?->dressing_table > 0 ||
                                    $booking?->others?->shoe_rack > 0 ||
                                    $booking?->others?->bar_unit > 0 ||
                                    $booking?->others?->mirror > 0 ||
                                    $booking?->others?->corner_stand > 0 ||
                                    $booking?->others?->bar_trolley > 0 ||
                                    $booking?->others?->file_rack > 0||
                                    $booking?->materess?->single_mattress_foldable > 0 ||
                                    $booking?->materess?->single_mattress_non_foldable > 0 ||
                                    $booking?->materess?->double_mattress_foldable > 0 ||
                                    $booking?->materess?->double_mattress_non_foldable > 0||
                                    $booking?->tv?->up_to_28 > 0 ||
                $booking?->tv?->from_29_to_43 > 0 ||
                $booking?->tv?->from_49_to_55 > 0 ||
                $booking?->tv?->above_55 > 0 ||
                $booking?->tv?->home_theater > 0 ||
                $booking?->fridge?->mini_fridge > 0 ||
                $booking?->fridge?->upto_80_ltrs > 0 ||
                $booking?->fridge?->medium_300_ltrs > 0 ||
                $booking?->fridge?->upto_400_ltrs > 0 ||
                $booking?->fridge?->above_450 > 0 ||
                $booking?->ac?->ac_split > 0 ||
                $booking?->ac?->ac_window > 0 ||
                $booking?->ac?->ac_tower > 0 ||
                $booking?->ac?->cooler > 0 ||
                $booking?->ac?->ceiling_fan > 0 ||
                $booking?->ac?->table_fan > 0 ||
                $booking?->computer?->computer > 0 ||
                $booking?->computer?->printer > 0 ||
                $booking?->computer?->scanner > 0 ||
                $booking?->homeutility?->swing_machine > 0 ||
                $booking?->homeutility?->vacuum_cleaner > 0 ||
                $booking?->homeutility?->lamp > 0 ||
                $booking?->homeutility?->iron_board > 0 ||
                $booking?->homeutility?->dish_antenna > 0 ||
                $booking?->homeutility?->decorative_items > 0 ||
                $booking?->homeutility?->mirror_big > 0 ||
                $booking?->homeutility?->ladder > 0||
                $booking?->bathroomutility?->washing_machine > 0 ||
                $booking?->bathroomutility?->bucket > 0 ||
                $booking?->bathroomutility?->tub > 0 ||
                $booking?->bathroomutility?->geyser > 0 ||
                $booking?->bathroomutility?->bathtub > 0 ||
                $booking?->bathroomutility?->water_drum > 0 ||
                $booking?->kithchenutility?->kitchen_trolley > 0 ||
                $booking?->kithchenutility?->kitchen_wall_unit > 0 ||
                $booking?->kithchenutility?->gas_stove > 0 ||
                $booking?->kithchenutility?->kitchen_rack > 0 ||
                $booking?->kithchenutility?->cooking_range > 0 ||
                $booking?->kithchenutility?->gas_cylinder > 0 ||
                $booking?->kithchenutility?->microwave_otg > 0 ||
                $booking?->kithchenutility?->water_purifier > 0 ||
                $booking?->kithchenutility?->dishwasher > 0 ||
                $booking?->kithchenutility?->exhaust_fan > 0 ||
                $booking?->kithchenutility?->chimney > 0||
                $booking?->cartoon?->self_packed_boxes > 0 ||
                $booking?->cartoon?->company_carton_boxes > 0 ||
                ($booking?->gunny_bag?->self_packed_bags > 0 ||
                    $booking?->gunny_bag?->company_gunny_bags > 0 ||
                    $booking?->gunny_bag?->self_packed_jumbo_plastic_bags > 0) ||
                ($booking?->suitcase?->small_suitcase_bags > 0 ||
                    $booking?->suitcase?->medium_suitcase_bags > 0 ||
                    $booking?->suitcase?->large_suitcase_bags > 0) ||
                ($booking?->trunk?->iron_wooden_trunk_small > 0 ||
                    $booking?->trunk?->iron_wooden_trunk_medium > 0 ||
                    $booking?->trunk?->iron_wooden_trunk_big > 0)||
                    $booking?->gunnybag?->self_packed_bags > 0 ||
                                $booking?->gunnybag?->company_gunny_bags > 0 ||
                                $booking?->gunnybag?->self_packed_jumbo_plastic_bags > 0||
                                $booking?->suitcase?->small_suitcase_bags > 0 ||
                                $booking?->suitcase?->medium_suitcase_bags > 0 ||
                                $booking?->suitcase?->large_suitcase_bags > 0||
                                $booking?->gunnybag?->self_packed_bags > 0 ||
                                $booking?->gunnybag?->company_gunny_bags > 0 ||
                                $booking?->gunnybag?->self_packed_jumbo_plastic_bags > 0||
                                $booking?->trunk?->iron_wooden_trunk_small > 0 ||
                                $booking?->trunk?->iron_wooden_trunk_medium > 0 ||
                                $booking?->trunk?->iron_wooden_trunk_big > 0||
                                $booking?->vehicle?->cycle > 0 ||
                $booking?->vehicle?->scooty > 0 ||
                $booking?->vehicle?->bike > 0 ||
                $booking?->vehicle?->car > 0 ||
                ($booking?->music_intrument?->piano > 0 ||
                    $booking?->music_intrument?->guitar > 0 ||
                    $booking?->music_intrument?->veena > 0 ||
                    $booking?->music_intrument?->tabla > 0 ||
                    $booking?->music_intrument?->drums > 0) ||
                ($booking?->gym_equipment?->exercise_cycle > 0 ||
                    $booking?->gym_equipment?->treadmill > 0 ||
                    $booking?->gym_equipment?->weights_dumbbells > 0) ||
                ($booking?->plant?->small_plants > 0 || $booking?->plant?->medium_plants > 0 || $booking?->plant?->big_plants > 0) ||
                $booking?->invertor?->invertor > 0||
                $booking?->vehicle?->cycle > 0 ||
                                $booking?->vehicle?->scooty > 0 ||
                                $booking?->vehicle?->bike > 0 ||
                                $booking?->vehicle?->car > 0||
                                $booking?->gym_equipment?->exercise_cycle > 0 ||
                                $booking?->gym_equipment?->treadmill > 0 ||
                                $booking?->gym_equipment?->weights_dumbbells > 0||
                                $booking?->musical_instrument?->piano > 0 ||
                                $booking?->musical_instrument?->guitar > 0 ||
                                $booking?->musical_instrument?->veena > 0 ||
                                $booking?->musical_instrument?->tabla > 0 ||
                                $booking?->musical_instrument?->drums > 0||
                                $booking?->plant?->small_plants > 0 || $booking?->plant?->medium_plants > 0 || $booking?->plant?->big_plants > 0||
                                $booking?->invertor?->invertor > 0
                                 )
### Inventory Detail

@if (
$booking?->sofa?->twoseatersofa > 0 ||
$booking?->sofa?->threeseatersofa > 0 ||
$booking?->sofa?->fourseatersofa > 0 ||
$booking?->sofa?->fiveseatersofa > 0 ||
$booking?->sofa?->sixseatersofa > 0 ||
$booking?->sofa?->reclinersofa > 0 ||
$booking?->sofa?->sofa_cum_bed > 0 ||
$booking?->sofa?->l_shape_sofa > 0 ||
$booking?->sofa?->puffy > 0 ||
$booking?->sofa?->settee > 0 ||
($booking?->bed?->double_bed_dismantallable > 0 ||
$booking?->bed?->double_bed_non_dismantallable > 0 ||
$booking?->bed?->single_bed_dismantallable > 0 ||
$booking?->bed?->single_bed_non_dismantallable > 0 ||
$booking?->bed?->bunk_bed > 0 ||
$booking?->bed?->folding_cot > 0 ||
$booking?->bed?->diwan > 0 ||
$booking?->bed?->hospital_bed > 0 ||
$booking?->bed?->diwan_cum_bed > 0 ||
$booking?->bed?->baby_bed > 0 ||
$booking?->bed?->cradle > 0) ||
($booking?->materess?->single_mattress_foldable > 0 ||
$booking?->materess?->single_mattress_non_foldable > 0 ||
$booking?->materess?->double_mattress_foldable > 0 ||
$booking?->materess?->double_mattress_non_foldable > 0) ||
($booking?->almirah?->half_size_almirah > 0 ||
$booking?->almirah?->double_door_metal_almirah > 0 ||
$booking?->almirah?->double_door_wooden_almirah > 0 ||
$booking?->almirah?->double_door_plastic_almirah > 0 ||
$booking?->almirah?->three_door_wooden_almirah > 0 ||
$booking?->almirah?->three_door_metal_almirah > 0 ||
$booking?->almirah?->three_door_plastic_almirah > 0 ||
$booking?->almirah?->four_door_wooden_almirah > 0 ||
$booking?->almirah?->four_door_metal_almirah > 0))

### Furniture

@if (
$booking?->sofa?->twoseatersofa > 0 ||
$booking?->sofa?->threeseatersofa > 0 ||
$booking?->sofa?->fourseatersofa > 0 ||
$booking?->sofa?->fiveseatersofa > 0 ||
$booking?->sofa?->sixseatersofa > 0 ||
$booking?->sofa?->reclinersofa > 0 ||
$booking?->sofa?->sofa_cum_bed > 0 ||
$booking?->sofa?->l_shape_sofa > 0 ||
$booking?->sofa?->puffy > 0 ||
$booking?->sofa?->settee > 0  )

### Sofa

@if($booking?->sofa?->single_seater_sofa > 0)
- **Single Seater Sofa**: {{ $booking?->sofa?->single_seater_sofa}}
@endif
@if ($booking?->sofa?->twoseatersofa > 0)
- **Two Seater Sofa**: {{ $booking?->sofa?->twoseatersofa}}
@endif
@if ($booking?->sofa?->threeseatersofa > 0)
- **Three Seater Sofa**: {{ $booking?->sofa?->threeseatersofa}}
@endif
@if ($booking?->sofa?->fourseatersofa > 0)
- **4 Seater Sofa**:{{$booking?->sofa?->fourseatersofa}}
@endif
@if ($booking?->sofa?->fiveseatersofa > 0)
- **5 Seater Sofa**:{{$booking?->sofa?->fiveseatersofa}}
@endif
@if ($booking?->sofa?->sixseatersofa > 0)
- **6 Seater Sofa**:{{$booking?->sofa?->sixseatersofa}}
@endif
@if ($booking?->sofa?->reclinersofa > 0)
- **Recliner Sofa**:{{$booking?->sofa?->reclinersofa}}
@endif
@if ($booking?->sofa?->sofa_cum_bed > 0)
- **Sofa cum bed**:{{$booking?->sofa?->sofa_cum_bed}}
@endif
@if ($booking?->sofa?->l_shape_sofa > 0)
- **L shape sofa**:{{$booking?->sofa?->l_shape_sofa}}
@endif
@if ($booking?->sofa?->puffy > 0)
- **Puffy**:{{$booking?->sofa?->puffy}}
@endif
@if ($booking?->sofa?->settee > 0)
- **Settee**:{{$booking?->sofa?->settee}}
@endif

@endif

@if (
$booking?->bed?->double_bed_dismantallable > 0 ||
$booking?->bed?->double_bed_non_dismantallable > 0 ||
$booking?->bed?->single_bed_dismantallable > 0 ||
$booking?->bed?->single_bed_non_dismantallable > 0 ||
$booking?->bed?->bunk_bed > 0 ||
$booking?->bed?->folding_cot > 0 ||
$booking?->bed?->diwan > 0 ||
$booking?->bed?->hospital_bed > 0 ||
$booking?->bed?->diwan_cum_bed > 0 ||
$booking?->bed?->baby_bed > 0 ||
$booking?->bed?->cradle > 0)

### Bed


@if($booking?->bed?->double_bed_dismantallable > 0)
- **Double bed (Dismantallable)**: {{ $booking?->bed?->double_bed_dismantallable}}
@endif
@if ($booking?->bed?->double_bed_non_dismantallabl > 0)
- **Double bed (Non -Dismantallable)**: {{ $booking?->bed?->double_bed_non_dismantallabl}}
@endif
@if ($booking?->bed?->single_bed_dismantallable > 0)
- **Single bed (Dismantallable)**: {{ $booking?->bed?->single_bed_dismantallable}}
@endif
@if ($booking?->bed?->single_bed_non_dismantallable > 0)
- **Single bed (NON -Dismantallable)**:{{$booking?->bed?->single_bed_non_dismantallable}}
@endif
@if ($booking?->bed?->bunk_bed > 0)
- **Bunk bed**:{{$booking?->bed?->bunk_bed}}
@endif
@if ($booking?->bed?->folding_cot > 0)
- **Folding cot**:{{$booking?->bed?->folding_cot}}
@endif
@if ($booking?->bed?->diwan > 0)
- **Diwan**:{{$booking?->bed?->diwan}}
@endif
@if ($booking?->bed?->hospital_bed > 0)
- **Hospital bed**:{{$booking?->bed?->hospital_bed}}
@endif
@if ($booking?->bed?->diwan_cum_bed > 0)
- **Diwan cum bed**:{{$booking?->bed?->diwan_cum_bed }}
@endif
@if ($booking?->bed?->baby_bed > 0)
- **Babby bed**:{{$booking?->bed?->baby_bed}}
@endif
@if ($booking?->bed?->cradle > 0)
- **Cradle**:{{$booking?->bed?->cradle}}
@endif

@endif

@if ($booking?->materess?->single_mattress_foldable > 0 ||
$booking?->materess?->single_mattress_non_foldable > 0 ||
$booking?->materess?->double_mattress_foldable > 0 ||
$booking?->materess?->double_mattress_non_foldable > 0)
### Matress
@if ($booking?->materess?->single_mattress_foldable > 0)
- **Single matress foldable**:{{$booking?->materess?->single_mattress_foldable}}
@endif
@if ($booking?->materess?->single_mattress_foldable > 0)
- **Single matress non foldable**:{{$booking?->materess?->single_mattress_foldable }}
@endif
@if ($booking?->materess?->single_mattress_foldable > 0)
- **Double mattress foldable**:{{$booking?->materess?->single_mattress_foldable}}
@endif
@if ($booking?->materess?->double_mattress_non_foldable > 0)
- **Double mattress non foldable**:{{$booking?->materess?->double_mattress_non_foldable}}
@endif
@endif
@if (
$booking?->chair?->plastic_chair > 0 ||
$booking?->chair?->dinning_table_chair > 0 ||
$booking?->chair?->office_chair > 0 ||
$booking?->chair?->computer_chair > 0 ||
$booking?->chair?->rocking_chair > 0 ||
$booking?->chair?->bean_bag > 0 ||
$booking?->chair?->puffy > 0 ||
$booking?->chair?->folding_chair > 0 ||
$booking?->chair?->bench > 0 ||
$booking?->chair?->wooden_chair > 0 ||
$booking?->chair?->cane_chair > 0)
### Chair
@if($booking?->chair?->plastic_chair > 0)
- **Plastic chair**: {{ $booking?->chair?->plastic_chair}}
@endif
@if ($booking?->chair?->dinning_table_chair> 0)
- **Dinning Table chair**: {{ $booking?->chair?->dinning_table_chai}}
@endif
@if ($booking?->chair?->office_chair > 0)
- **Office chair**: {{ $booking?->chair?->office_chair}}
@endif
@if ($booking?->chair?->computer_chair > 0)
- **Computer chair**:{{$booking?->chair?->computer_chair}}
@endif
@if ($booking?->chair?->rocking_chair > 0)
- **Rocking chair**:{{$booking?->chair?->rocking_chair}}
@endif
@if ($booking?->chair?->bean_bag > 0)
- **Bean Bag**:{{$booking?->chair?->bean_bag}}
@endif
@if ($booking?->chair?->puffy > 0)
- **Puffy**:{{$booking?->chair?->puffy}}
@endif
@if ($booking?->chair?->folding_chair > 0)
- **Folding Chair**:{{$booking?->chair?->folding_chair}}
@endif
@if ($booking?->chair?->bench > 0)
- **Bench**:{{$booking?->chair?->bench }}
@endif
@if ($booking?->chair?->wooden_chair > 0)
- **Wooden chair**:{{$booking?->chair?->wooden_chair}}
@endif
@if ($booking?->chair?->cane_chair > 0)
- **Cane chair**:{{$booking?->chair?->cane_chair}}
@endif
@endif

@if (
$booking?->almirah?->half_size_almirah >0||
$booking?->almirah?->half_size_almirah > 0 ||
$booking?->almirah?->double_door_metal_almirah > 0 ||
$booking?->almirah?->double_door_wooden_almirah > 0 ||
$booking?->almirah?->double_door_plastic_almirah > 0 ||
$booking?->almirah?->three_door_wooden_almirah > 0 ||
$booking?->almirah?->three_door_metal_almirah > 0 ||
$booking?->almirah?->three_door_plastic_almirah > 0 ||
$booking?->almirah?->four_door_wooden_almirah > 0 ||
$booking?->almirah?->four_door_metal_almirah > 0 ||
$booking?->almirah?->sliding_door_almirah > 0 ||
$booking?->almirah?->five_door_metal_almirah >0 ||
$booking?->almirah?->five_door_wooden_almirah>0 ||
$booking?->almirah?->small_chest_of_drawer >0 ||
$booking?->almirah?->medium_chest_of_drawer >0 ||
$booking?->almirah?->cloth_wardrobe > 0 ||
$booking?->almirah?->sliding_door_wardrobe > 0)

### Almirah


@if($booking?->almirah?->half_size_almirah > 0)
- **Half size almirah**: {{ $booking?->almirah?->half_size_almirah}}
@endif
@if ($booking?->almirah?->double_door_metal_almirah> 0)
- **Double door almirah (metal)**: {{ $booking?->almirah?->double_door_metal_almira}}
@endif
@if ($booking?->almirah?->double_door_wooden_almirah > 0)
- **Double door almirah ( wooden )**: {{ $booking?->almirah?->double_door_wooden_almirah}}
@endif
@if ($booking?->almirah?->sliding_door_almirah > 0)
- **Sliding door almirah **: {{ $booking?->almirah?->sliding_door_almirah}}
@endif
@if ($booking?->almirah?->double_door_plastic_almirah > 0)
- *Double door almirah (plastic )**:{{$booking?->almirah?->double_door_plastic_almirah}}
@endif

@if ($booking?->almirah?->three_door_wooden_almirah > 0)
- **Triple door almirah (wooden)**:{{$booking?->almirah?->three_door_wooden_almirah}}
@endif
@if ($booking?->almirah?->three_door_metal_almirah > 0)
- **Triple door almirah (metal)**:{{$booking?->almirah?->three_door_metal_almirah}}
@endif
@if ($booking?->almirah?->three_door_plastic_almirah > 0)
- **Puffy**:{{$booking?->almirah?->three_door_plastic_almirah}}
@endif
@if ($booking?->almirah?->four_door_wooden_almirah > 0)
- **Folding Chair**:{{$booking?->almirah?->four_door_wooden_almirah}}
@endif
@if ($booking?->almirah?->four_door_metal_almirah > 0)
- **Four door almirah (metal)**:{{$booking?->almirah?->four_door_metal_almirah }}
@endif

@if ($booking?->almirah?->five_door_metal_almirah > 0)
- **Five door almirah (metal)**:{{$booking?->almirah?->five_door_metal_almirah }}
@endif
@if ($booking?->almirah?->five_door_wooden_almirah > 0)
- **Five door almirah (wooden)**:{{$booking?->almirah?->five_door_wooden_almirah }}
@endif
@if ($booking?->almirah?->small_chest_of_drawer > 0)
- **Chest of drawer (small size)**:{{$booking?->almirah?->small_chest_of_drawer }}
@endif
@if ($booking?->almirah?->medium_chest_of_drawer > 0)
- **Chest of drawer (medium size)**:{{$booking?->almirah?->medium_chest_of_drawer }}
@endif
@if ($booking?->almirah?->cloth_wardrobe  > 0)
- **Cloth wardrobe**:{{$booking?->almirah?->cloth_wardrobe  }}
@endif
@if ($booking?->almirah?->sliding_door_wardrobe > 0)
- **Sliding door wardrobe**:{{$booking?->almirah?->sliding_door_wardrobe }}
@endif
@endif

@if (
$booking?->table?->office_table > 0 ||
$booking?->table?->study_table > 0 ||
$booking?->table?->computer_table > 0 ||
$booking?->table?->center_table > 0 ||
$booking?->table?->teapoy_table > 0 ||
$booking?->table?->dinning_table > 0 ||
$booking?->table?->bed_side_table > 0 ||
$booking?->table?->side_table > 0 ||
$booking?->table?->corner_table > 0 ||
$booking?->table?->folding_table_small > 0 ||
$booking?->table?->folding_table_big > 0 ||
$booking?->table?->console_table > 0 ||
$booking?->table?->plastic_table > 0)

### Table

@if($booking?->table?->office_table > 0)
- **Office Table**: {{ $booking?->table?->office_table}}
@endif
@if ($booking?->table?->study_table> 0)
- **Study Table**: {{ $booking?->table?->study_tabl}}
@endif
@if ($booking?->table?->computer_table > 0)
- **Computer Table**: {{ $booking?->table?->computer_table}}
@endif
@if ($booking?->table?->center_table > 0)
- **Center Table**:{{$booking?->table?->center_table}}
@endif
@if ($booking?->table?->teapoy_table  > 0)
- **Teapoy Table**:{{$booking?->table?->teapoy_table }}
@endif
@if ($booking?->table?->dinning_table > 0)
- **Dinning Table**:{{$booking?->table?->dinning_table}}
@endif
@if ($booking?->table?->bed_side_table > 0)
- **Bed side Table**:{{$booking?->table?->bed_side_table}}
@endif
@if ($booking?->table?->side_table > 0)
- **Side Table**:{{$booking?->table?->side_table}}
@endif
@if ($booking?->table?->corner_table > 0)
- **Corner Table**:{{$booking?->table?->corner_table }}
@endif
@if ($booking?->table?->folding_table_small > 0)
- **Folding Table Small**:{{$booking?->table?->folding_table_small}}
@endif
@if ($booking?->table?->folding_table_big > 0)
- **Folding Table Big**:{{$booking?->table?->folding_table_big}}
@endif
@if ($booking?->table?->console_table > 0)
- **Console Table**:{{$booking?->table?->console_table}}
@endif
@if ($booking?->table?->plastic_table > 0)
- **Plastic Table**:{{$booking?->table?->plastic_table}}
@endif
@endif

@if (  $booking?->others?->wall_unit > 0 ||
$booking?->others?->tv_unit > 0 ||
$booking?->others?->small_bookshelf > 0 ||
$booking?->others?->big_bookshelf > 0 ||
$booking?->others?->crockery_unit > 0 ||
$booking?->others?->glass_showcase > 0 ||
$booking?->others?->showcase > 0 ||
$booking?->others?->marble_mandir_big > 0 ||
$booking?->others?->marble_mandir_medium > 0 ||
$booking?->others?->wooden_mandir > 0 ||
$booking?->others?->dressing_table > 0 ||
$booking?->others?->shoe_rack > 0 ||
$booking?->others?->bar_unit > 0 ||
$booking?->others?->mirror > 0 ||
$booking?->others?->corner_stand > 0 ||
$booking?->others?->bar_trolley > 0 ||
$booking?->others?->file_rack > 0)
### Others

@if ($booking?->others?->wall_unit > 0)
- **Wall unit**:{{$booking?->others?->wall_unit}}
@endif
@if ($booking?->others?->tv_unit > 0)
- **TV unit/TV trolley**:{{$booking?->others?->tv_unit}}
@endif
@if ($booking?->others?->small_bookshelf > 0)
- **Bookshelf (small)**:{{$booking?->others?->small_bookshelf}}
@endif
@if ($booking?->others?->big_bookshelf > 0)
- **Bookshelf (big)**:{{$booking?->others?->big_bookshelf}}
@endif
@if ($booking?->others?->crockery_unit > 0)
- **Bookshelf (big)**:{{$booking?->others?->crockery_unit }}
@endif
@if ($booking?->others?->glass_showcase > 0)
- **Glass (crockery) showcase**:{{$booking?->others?->glass_showcase}}
@endif
@if ($booking?->others?->showcase > 0)
- **Showcase**:{{$booking?->others?->showcase}}
@endif
@if ($booking?->others?->marble_mandir_big > 0)
- **Marble mandir big**:{{$booking?->others?->marble_mandir_big}}
@endif
@if ($booking?->others?->marble_mandir_medium > 0)
- **Marble mandir medium**:{{$booking?->others?->marble_mandir_medium}}
@endif
@if ($booking?->others?->wooden_mandir > 0)
- **Wooden mandir**:{{$booking?->others?->wooden_mandir}}
@endif
@if ($booking?->others?->dressing_table > 0)
- **Dressing table
**:{{$booking?->others?->dressing_table }}
@endif
@if ($booking?->others?->shoe_rack > 0)
- **Shoe rack**:{{$booking?->others?->shoe_rack}}
@endif
@if ($booking?->others?->bar_unit > 0)
- **Bar Unit"**:{{$booking?->others?->bar_unit}}
@endif
@if ($booking?->others?->mirror > 0)
- **Mirror**:{{$booking?->others?->mirror}}
@endif
@if ($booking?->others?->corner_stand > 0)
- **Corner stand**:{{$booking?->others?->corner_stand}}
@endif
@if ($booking?->others?->bar_trolley > 0)
- **Bar trolley**:{{$booking?->others?->bar_trolley }}
@endif
@if ($booking?->others?->file_rack > 0)
- **File Rack**:{{$booking?->others?->file_rack}}
@endif
@endif
@endif

@if (
$booking?->tv?->up_to_28 > 0 ||
$booking?->tv?->from_29_to_43 > 0 ||
$booking?->tv?->from_49_to_55 > 0 ||
$booking?->tv?->above_55 > 0 ||
$booking?->tv?->home_theater > 0 ||
$booking?->fridge?->mini_fridge > 0 ||
$booking?->fridge?->upto_80_ltrs > 0 ||
$booking?->fridge?->medium_300_ltrs > 0 ||
$booking?->fridge?->upto_400_ltrs > 0 ||
$booking?->fridge?->above_450 > 0 ||
$booking?->ac?->ac_split > 0 ||
$booking?->ac?->ac_window > 0 ||
$booking?->ac?->ac_tower > 0 ||
$booking?->ac?->cooler > 0 ||
$booking?->ac?->ceiling_fan > 0 ||
$booking?->ac?->table_fan > 0 ||
$booking?->computer?->computer > 0 ||
$booking?->computer?->printer > 0 ||
$booking?->computer?->scanner > 0 ||
$booking?->homeutility?->swing_machine > 0 ||
$booking?->homeutility?->vacuum_cleaner > 0 ||
$booking?->homeutility?->lamp > 0 ||
$booking?->homeutility?->iron_board > 0 ||
$booking?->homeutility?->dish_antenna > 0 ||
$booking?->homeutility?->decorative_items > 0 ||
$booking?->homeutility?->mirror_big > 0 ||
$booking?->homeutility?->ladder > 0)

### Appliances
@if (
$booking?->tv?->up_to_28 > 0 ||
$booking?->tv?->from_29_to_43 > 0 ||
$booking?->tv?->from_49_to_55 > 0 ||
$booking?->tv?->above_55 > 0 ||
$booking?->tv?->home_theater > 0)
### TV

@if ($booking?->tv?->up_to_28 > 0)
- **Upto 28"**:{{$booking?->tv?->up_to_28}}
@endif
@if ($booking?->tv?->from_29_to_43 > 0)
- **29" to 43"**:{{$booking?->tv?->from_29_to_43}}
@endif
@if ($booking?->tv?->from_49_to_55 > 0)
- **49" to 55"**:{{$booking?->tv?->from_49_to_55}}
@endif
@if ($booking?->tv?->above_55 > 0)
- **Above 55"**:{{$booking?->tv?->above_55 }}
@endif
@if ($booking?->tv?->home_theater > 0)
- **Home Theater**:{{$booking?->tv?->home_theater}}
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
$booking?->ac?->ac_split > 0 ||
$booking?->ac?->ac_window > 0 ||
$booking?->ac?->ac_tower > 0 ||
$booking?->ac?->cooler > 0 ||
$booking?->ac?->ceiling_fan > 0 ||
$booking?->ac?->table_fan > 0)

### AC
@if ($booking?->ac?->ac_split > 0)
- **AC (Split)**:{{$booking?->ac?->ac_split}}
@endif
@if ($booking?->ac?->ac_window > 0)
- **AC (WIndow)**:{{$booking?->ac?->ac_window}}
@endif
@if ($booking?->ac?->ac_tower > 0)
- **AC tower**:{{$booking?->ac?->ac_tower}}
@endif
@if ($booking?->ac?->cooler > 0)
- **Cooler**:{{$booking?->ac?->cooler }}
@endif
@if ($booking?->ac?->ceiling_fan > 0)
- **Ceiling Fan**:{{$booking?->ac?->ceiling_fan}}
@endif
@if ($booking?->ac?->table_fan > 0)
- **Table Fan**:{{$booking?->ac?->table_fan}}
@endif
@endif

@if (
 $booking?->computer?->computer > 0 ||
 $booking?->computer?->printer > 0 ||
 $booking?->computer?->scanner > 0)

### Computer
@if ($booking?->computer?->computer > 0)
- **Computer**:{{$booking?->computer?->computer}}
@endif
@if ($booking?->computer?->printer > 0)
- **Printer**:{{$booking?->computer?->printer }}
@endif
@if ($booking?->computer?->scanner > 0)
- **Scanner**:{{$booking?->computer?->scanner}}
@endif

@endif

@if (
$booking?->homeutility?->swing_machine > 0 ||
$booking?->homeutility?->vacuum_cleaner > 0 ||
$booking?->homeutility?->lamp > 0 ||
$booking?->homeutility?->iron_board > 0 ||
$booking?->homeutility?->dish_antenna > 0 ||
$booking?->homeutility?->decorative_items > 0 ||
$booking?->homeutility?->mirror_big > 0 ||
$booking?->homeutility?->ladder > 0)
### Home utility
@if ($booking?->homeutility?->swing_machine > 0)
- **Swing Machine**:{{$booking?->homeutility?->swing_machine}}
@endif
@if ($booking?->homeutility?->vacuum_cleaner > 0)
- **Vaccum Cleaner**:{{$booking?->homeutility?->vacuum_cleaner}}
@endif
@if ($booking?->homeutility?->lamp > 0)
- **Lamp**:{{$booking?->homeutility?->lamp}}
@endif
@if ($booking?->homeutility?->iron_board > 0)
- **Iron Board**:{{$booking?->homeutility?->iron_board }}
@endif
@if ($booking?->homeutility?->dish_antenna > 0)
- **Dish Antenna**:{{$booking?->homeutility?->dish_antenna}}
@endif
@if ($booking?->homeutility?->decorative_items > 0)
- **Decorative Items**:{{$booking?->homeutility?->decorative_items}}
@endif
@if ($booking?->homeutility?->mirror_big > 0)
- **Mirror Big**:{{$booking?->homeutility?->mirror_big}}
@endif
@if ($booking?->homeutility?->ladder > 0)
- **Ladder**:{{$booking?->homeutility?->ladder}}
@endif
@endif
@endif


@if (
$booking?->bathroomutility?->washing_machine > 0 ||
$booking?->bathroomutility?->bucket > 0 ||
$booking?->bathroomutility?->tub > 0 ||
$booking?->bathroomutility?->geyser > 0 ||
$booking?->bathroomutility?->bathtub > 0 ||
$booking?->bathroomutility?->water_drum > 0 ||
$booking?->kithchenutility?->kitchen_trolley > 0 ||
$booking?->kithchenutility?->kitchen_wall_unit > 0 ||
$booking?->kithchenutility?->gas_stove > 0 ||
$booking?->kithchenutility?->kitchen_rack > 0 ||
$booking?->kithchenutility?->cooking_range > 0 ||
$booking?->kithchenutility?->gas_cylinder > 0 ||
$booking?->kithchenutility?->microwave_otg > 0 ||
$booking?->kithchenutility?->water_purifier > 0 ||
$booking?->kithchenutility?->dishwasher > 0 ||
$booking?->kithchenutility?->exhaust_fan > 0 ||
$booking?->kithchenutility?->chimney > 0)

### Kitchen\Btahroom
@if ($booking?->bathroomutility?->washing_machine > 0 ||
$booking?->bathroomutility?->bucket > 0 ||
$booking?->bathroomutility?->tub > 0 ||
$booking?->bathroomutility?->geyser > 0 ||
$booking?->bathroomutility?->bathtub > 0 ||
$booking?->bathroomutility?->water_drum > 0)
### Bathroom Utility
@if ($booking?->bathroomutility?->washing_machine > 0)
- **Washing Machine**:{{$booking?->bathroomutility?->washing_machine}}
@endif
@if ($booking?->bathroomutility?->bucket > 0)
- **Bucket**:{{$booking?->bathroomutility?->bucket}}
@endif
@if ($booking?->bathroomutility?->tub  > 0)
- **Tub**:{{$booking?->bathroomutility?->tub }}
@endif
@if ($booking?->bathroomutility?->geyser > 0)
- **Geyser**:{{$booking?->bathroomutility?->geyser }}
@endif
@if ($booking?->bathroomutility?->bathtub > 0)
- **Bath Tub**:{{$booking?->bathroomutility?->bathtub}}
@endif
@if ($booking?->bathroomutility?->water_drum > 0)
- **Water Drum**:{{$booking?->bathroomutility?->water_drum}}
@endif
@endif

@if (
$booking?->kithchenutility?->kitchen_trolley > 0 ||
$booking?->kithchenutility?->kitchen_wall_unit > 0 ||
$booking?->kithchenutility?->gas_stove > 0 ||
$booking?->kithchenutility?->kitchen_rack > 0 ||
$booking?->kithchenutility?->cooking_range > 0 ||
$booking?->kithchenutility?->gas_cylinder > 0 ||
$booking?->kithchenutility?->microwave_otg > 0 ||
$booking?->kithchenutility?->water_purifier > 0 ||
$booking?->kithchenutility?->dishwasher > 0 ||
$booking?->kithchenutility?->exhaust_fan > 0 ||
$booking?->kithchenutility?->chimney > 0)

### Kitchen Utility
@if ($booking?->kithchenutility?->kitchen_trolley > 0)
- **Kitchen Trolley**:{{$booking?->kithchenutility?->kitchen_trolley}}
@endif
@if ($booking?->kithchenutility?->kitchen_wall_unit > 0)
- **Kitchen Wall unit**:{{$booking?->kithchenutility?->kitchen_wall_unit}}
@endif
@if ($booking?->kithchenutility?->gas_stove  > 0)
- **Gas Stove**:{{$booking?->kithchenutility?->gas_stove }}
@endif
@if ($booking?->kithchenutility?->kitchen_rack > 0)
- **Kitchen Rack**:{{$booking?->kithchenutility?->kitchen_rack }}
@endif
@if ($booking?->kithchenutility?->cooking_range > 0)
- **Cooking Range**:{{$booking?->kithchenutility?->cooking_range}}
@endif
@if ($booking?->kithchenutility?->gas_cylinder > 0)
- **Gas Cylinder**:{{$booking?->kithchenutility?->gas_cylinder}}
@endif
@if ($booking?->kithchenutility?->microwave_otg > 0)
- **Microwave/otg**:{{$booking?->kithchenutility?->microwave_otg}}
@endif
@if ($booking?->kithchenutility?->water_purifier  > 0)
- **Water Purifier**:{{$booking?->kithchenutility?->water_purifier }}
@endif
@if ($booking?->kithchenutility?->dishwasher > 0)
- **Dish washer**:{{$booking?->kithchenutility?->dishwasher }}
@endif
@if ($booking?->kithchenutility?->exhaust_fan > 0)
- **Exhaust Fan**:{{$booking?->kithchenutility?->exhaust_fan}}
@endif
@if ($booking?->kithchenutility?->chimney > 0)
- **Chimney**:{{$booking?->kithchenutility?->chimney}}
@endif
@endif
@endif

@if (
$booking?->cartoon?->self_packed_boxes > 0 ||
$booking?->cartoon?->company_carton_boxes > 0 ||
($booking?->gunny_bag?->self_packed_bags > 0 ||
    $booking?->gunny_bag?->company_gunny_bags > 0 ||
    $booking?->gunny_bag?->self_packed_jumbo_plastic_bags > 0) ||
($booking?->suitcase?->small_suitcase_bags > 0 ||
    $booking?->suitcase?->medium_suitcase_bags > 0 ||
    $booking?->suitcase?->large_suitcase_bags > 0) ||
($booking?->trunk?->iron_wooden_trunk_small > 0 ||
    $booking?->trunk?->iron_wooden_trunk_medium > 0 ||
    $booking?->trunk?->iron_wooden_trunk_big > 0))
### Boxes/Bags
@if ($booking?->cartoon?->self_packed_boxes > 0 ||
$booking?->cartoon?->company_carton_boxes > 0)
### Cartoon
@if ($booking?->cartoon?->self_packed_boxes > 0)
- **Self packed boxes**:{{$booking?->cartoon?->self_packed_boxes }}
@endif
@if ($booking?->cartoon?->company_carton_boxes > 0)
- **Company carton boxes**:{{$booking?->cartoon?->company_carton_boxes}}
@endif
@endif

@if (
$booking?->gunny_bag?->self_packed_bags > 0 ||
$booking?->gunny_bag?->company_gunny_bags > 0 ||
$booking?->gunny_bag?->self_packed_jumbo_plastic_bags > 0)
### Gunny Bag
@if ($booking?->gunny_bag?->self_packed_bags > 0)
- **Self packed bags**:{{$booking?->gunny_bag?->self_packed_bags }}
@endif
@if ($booking?->gunny_bag?->company_gunny_bags > 0)
- **Company gunny bags**:{{$booking?->gunny_bag?->company_gunny_bags}}
@endif
@if ($booking?->gunny_bag?->self_packed_jumbo_plastic_bags > 0)
- **Self packed jumbo plastic bags**:{{$booking?->gunny_bag?->self_packed_jumbo_plastic_bags}}
@endif
@endif

@if (
$booking?->suitcase?->small_suitcase_bags > 0 ||
$booking?->suitcase?->medium_suitcase_bags > 0 ||
$booking?->suitcase?->large_suitcase_bags > 0)

### Suitcase
 @if ($booking?->suitcase?->small_suitcase_bags > 0)
- **Small suitcase/Bags**:{{$booking?->suitcase?->small_suitcase_bags }}
@endif
@if ($booking?->suitcase?->medium_suitcase_bags > 0)
- **Medium suitcase/Bags**:{{$booking?->suitcase?->medium_suitcase_bags}}
@endif
@if ($booking?->suitcase?->large_suitcase_bags > 0)
- **Large suitcase/Bags**:{{$booking?->suitcase?->large_suitcase_bags}}
@endif
@endif

@if ($booking?->trunk?->iron_wooden_trunk_small > 0 ||
$booking?->trunk?->iron_wooden_trunk_medium > 0 ||
$booking?->trunk?->iron_wooden_trunk_big > 0)
### Trunk
@if ($booking?->trunk?->iron_wooden_trunk_small > 0)
- **Iron/wooden trunk (small)**:{{$booking?->trunk?->iron_wooden_trunk_small }}
@endif
@if ($booking?->trunk?->iron_wooden_trunk_medium  > 0)
- **Iron/wooden trunk (medium)**:{{$booking?->trunk?->iron_wooden_trunk_medium }}
@endif
@if ($booking?->trunk?->iron_wooden_trunk_big > 0)
- **Iron/wooden trunk (big)**:{{$booking?->trunk?->iron_wooden_trunk_big}}
@endif
@endif
@endif

@if (
$booking?->vehicle?->cycle > 0 ||
$booking?->vehicle?->scooty > 0 ||
$booking?->vehicle?->bike > 0 ||
$booking?->vehicle?->car > 0 ||
($booking?->music_intrument?->piano > 0 ||
    $booking?->music_intrument?->guitar > 0 ||
    $booking?->music_intrument?->veena > 0 ||
    $booking?->music_intrument?->tabla > 0 ||
    $booking?->music_intrument?->drums > 0) ||
($booking?->gym_equipment?->exercise_cycle > 0 ||
    $booking?->gym_equipment?->treadmill > 0 ||
    $booking?->gym_equipment?->weights_dumbbells > 0) ||
($booking?->plant?->small_plants > 0 ||
$booking?->plant?->medium_plants > 0 ||
$booking?->plant?->big_plants > 0) ||
$booking?->invertor?->invertor > 0)
### Vehicles\Others
@if (
$booking?->vehicle?->cycle > 0 ||
$booking?->vehicle?->scooty > 0 ||
$booking?->vehicle?->bike > 0 ||
$booking?->vehicle?->car > 0)
### Vehicle
@if ($booking?->vehicle?->cycle > 0)
- **Cycle**:{{$booking?->vehicle?->cycle }}
@endif
@if ($booking?->vehicle?->scooty  > 0)
- **Scooty**:{{$booking?->vehicle?->scooty }}
@endif
@if ($booking?->vehicle?->bike > 0)
- **Bike**:{{$booking?->vehicle?->bike}}
@endif
@if ($booking?->vehicle?->car > 0)
- **Car**:{{$booking?->vehicle?->car}}
@endif
@endif

@if ($booking?->music_intrument?->piano > 0 ||
$booking?->music_intrument?->guitar > 0 ||
$booking?->music_intrument?->veena > 0 ||
$booking?->music_intrument?->tabla > 0 ||
$booking?->music_intrument?->drums > 0)
### Music Instrument

@if ($booking?->music_intrument?->piano > 0)
- **Piano**:{{$booking?->music_intrument?->piano }}
@endif
@if ($booking?->music_intrument?->guitar  > 0)
- **Guitar**:{{$booking?->music_intrument?->guitar }}
@endif
@if ($booking?->music_intrument?->veena > 0)
- **Veena**:{{$booking?->music_intrument?->veena}}
@endif
@if ($booking?->music_intrument?->tabla > 0)
- **Tabla**:{{$booking?->music_intrument?->tabla}}
@endif
@if ($booking?->music_intrument?->drums > 0)
- **Drums**:{{$booking?->music_intrument?->drums}}
@endif
@endif

@if ($booking?->gym_equipment?->exercise_cycle > 0 ||
$booking?->gym_equipment?->treadmill > 0 ||
$booking?->gym_equipment?->weights_dumbbells > 0)
### Gym equipment

@if ($booking?->gym_equipment?->exercise_cycle > 0)
- **Exercise Cycle**:{{$booking?->gym_equipment?->exercise_cycle}}
@endif
@if ($booking?->gym_equipment?->treadmill > 0)
- **Treadmil**:{{$booking?->gym_equipment?->treadmill}}
@endif
@if ($booking?->gym_equipment?->weights_dumbbells > 0)
- **Weights/Dumbbells**:{{$booking?->gym_equipment?->weights_dumbbells}}
@endif
@endif
@if (
$booking?->plant?->small_plants > 0 ||
$booking?->plant?->medium_plants > 0 ||
$booking?->plant?->big_plants > 0)
### Plant
@if ($booking?->plant?->small_plants > 0)
- **Small Plants**:{{$booking?->plant?->small_plants}}
@endif
@if ($booking?->plant?->medium_plants > 0)
- **Medium Plants**:{{$booking?->plant?->medium_plants}}
@endif
@if ($booking?->plant?->big_plants > 0)
- *Big Plants**:{{$booking?->plant?->big_plants}}
@endif
@endif
@if ($booking?->invertor?->invertor > 0)
 ### Invertor
 @if ($booking?->invertor?->invertor > 0)
- **Invertor /Battery**:{{$booking?->invertor?->invertor}}
@endif
@endif
@endif
@endif
@if($booking?->tab4?->full_address_from != null || $booking?->tab4?->size != null || $booking?->tab4?->floor_from != null || $booking?->tab4?->lift_from != null || $booking?->tab4?->distance_from != null)
---
### From Address:
- **Full Address**: {{ is_array($booking?->tab4?->full_address_from) ? implode(', ', $booking?->tab4?->full_address_from) : ($booking?->tab4?->full_address_from ?? '---') }}
- **Size**: {{ is_array($booking?->tab4?->size) ? implode(', ', $booking?->tab4?->size) : ($booking?->tab4?->size ?? '---') }}
- **Floor**: {{ is_array($booking?->tab4?->floor_from) ? implode(', ', $booking?->tab4?->floor_from) : ($booking?->tab4?->floor_from ?? '---') }}
- **Lift Available**: {{ is_array($booking?->tab4?->lift_from) ? implode(', ', $booking?->tab4?->lift_from) : ($booking?->tab4?->lift_from ?? '---') }}
- **Distance from Vehicle to Stairs**: {{ is_array($booking?->tab4?->distance_from) ? implode(', ', $booking?->tab4?->distance_from) : ($booking?->tab4?->distance_from ?? '---') }}
@if($booking?->tab4?->note)
- **Note**: {{ is_array($booking?->tab4?->note) ? implode(', ', $booking?->tab4?->note) : ($booking?->tab4?->note ?? '---') }}
@endif
---
@endif
@if($booking?->tab5?->full_address_to != null || $booking?->tab5?->size != null || $booking?->tab5?->floor_to != null || $booking?->tab5?->lift_to != null || $booking?->tab5?->distance_to != null)
---
### To Address:
- **Full Address**: {{ is_array($booking?->tab5?->full_address_to) ? implode(', ', $booking?->tab5?->full_address_to) : ($booking?->tab5?->full_address_to ?? '---') }}
- **Size**: {{ is_array($booking?->tab5?->size) ? implode(', ', $booking?->tab5?->size) : ($booking?->tab5?->size ?? '---') }}
- **Floor**: {{ is_array($booking?->tab5?->floor_to) ? implode(', ', $booking?->tab5?->floor_to) : ($booking?->tab5?->floor_to ?? '---') }}
- **Lift Available**: {{ is_array($booking?->tab5?->lift_to) ? implode(', ', $booking?->tab5?->lift_to) : ($booking?->tab5?->lift_to ?? '---') }}
- **Distance from Vehicle to Stairs**: {{ is_array($booking?->tab5?->distance_to) ? implode(', ', $booking?->tab5?->distance_to) : ($booking?->tab5?->distance_to ?? '---') }}
@if($booking?->tab5?->note)
- **Note**: {{ is_array($booking?->tab5?->note) ? implode(', ', $booking?->tab5?->note) : ($booking?->tab5?->note ?? '---') }}
@endif
---
@endif

@if ($booking?->tab6?->special_items === 'yes' && !is_null($booking?->tab6?->special_item_details))
### Additional Details :
- **Special Handling/Storage Required**: {{ is_array($booking?->tab6?->special_item_details) ? implode(', ', $booking?->tab6?->special_item_details) : $booking?->tab6?->special_item_details }}
@endif

---
@if($booking?->tab7?->services!=null||$booking?->tab7?->amounts!=null||$booking?->tab7?->quantities!=null||$booking?->tab7?->notes!=null)
### Additional Services :
@php
    $services = is_string($booking?->tab7?->services) ? json_decode($booking?->tab7?->services, true) : $booking?->tab7?->services;
    $amounts = is_string($booking?->tab7?->amounts) ? json_decode($booking?->tab7?->amounts, true) : $booking?->tab7?->amounts;
    $quantities = is_string($booking?->tab7?->quantities) ? json_decode($booking?->tab7?->quantities, true) : $booking?->tab7?->quantities;
    $notes = is_string($booking?->tab7?->notes) ? json_decode($booking?->tab7?->notes, true) : $booking?->tab7?->notes;
@endphp

@if (is_array($services) && is_array($amounts) && is_array($quantities) && is_array($notes))
@foreach ($services as $index => $service)
- **Service**: {{ $service}}
- **Amount**: {{ $amounts[$index]}}
- **Quantity**: {{ $quantities[$index]}}
- **Note**: {{ $notes[$index]}}
@endforeach
@else
- **Service**: {{ $booking?->tab7?->services }}
- **Amount**: {{ $booking?->tab7?->amounts }}
- **Quantity**: {{ $booking?->tab7?->quantities }}
- **Note**: {{ $booking?->tab7?->notes }}
@endif

---
@endif
@if($booking?->tab8?->note_for_customer!=null||$booking?->tab8?->note_for_company!=null)
### Notes :
- **Note for Customer**: {{ $booking?->tab8?->note_for_customer }}
{{-- - **Note for Company**: {{ $booking?->tab8?->note_for_company }} --}}

---
@endif
@if( $booking?->tab9?->amount!=null||$booking?->tab9?->premium!=null||$booking?->tab9?->type!=null)
### Insurance Details :
- **Amount**: {{ $booking?->tab9?->amount }}
- **Premium**: {{ $booking?->tab9?->premium }}
- **Type**: {{ $booking?->tab9?->type }}

---
@endif
@if($booking?->tab10?->save_or_quote!=null||$booking?->tab10?->particulars!=null||$booking?->tab10?->units!=null||$booking?->tab10?->amounts!=null)
### Shifting Quote :
@if ($booking?->tab10?->save_or_quote === BookingStatus::QUOTED->value )
    @php
        $particulars = is_string($booking?->tab10?->particulars) ? json_decode($booking?->tab10?->particulars, true) : $booking?->tab10?->particulars;
        $units = is_string($booking?->tab10?->units) ? json_decode($booking?->tab10?->units, true) : $booking?->tab10?->units;
        $amounts = is_string($booking?->tab10?->amounts) ? json_decode($booking?->tab10?->amounts, true) : $booking?->tab10?->amounts;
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
**{{ $booking?->company?->name }}**
@endcomponent
