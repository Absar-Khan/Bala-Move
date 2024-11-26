@component('mail::message')
# Booking Details

Dear {{ $booking?->name }},

Thank you for choosing **{{ $booking?->company?->name }}**.

---

### Booking Information:
- **Job Number**: {{ $booking->job_no }}
- **Customer Name**: {{ $booking->name }}
- **Email**: {{ $booking->email }}
- **Mobile Number**: {{ $booking->mobile_number }}
- **WhatsApp**: {{ $booking->whatsaap }}
- **From**: {{ $booking->from }}
- **To**: {{ $booking->to }}
- **Status**: {{ $booking->status }}
- **Reminder Date**: {{ \Carbon\Carbon::parse($booking->reminder_date)->format('F j, Y') }}
- **Reminder Note**: {{ $booking->reminder_note }}
- **Discount**: {{ $booking->discount }}%

---

### Shifting Date :
- **Moving Date**: {{ \Carbon\Carbon::parse($booking?->tab2?->moving_date)->format('F j, Y') }}
- **Time**: {{ $booking?->tab2?->time }}
- **Service Type**: {{ implode(', ', array_filter([$booking->tab2->flexible_date, $booking->tab2->one_day_advance, $booking->tab2->shift_in_2_days])) }}

---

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
- **Single Seater Sofa**: {{ $booking?->sofa?->single_seater_sofa ?? 'N/A' }}
@endif
@if ($booking?->sofa?->twoseatersofa > 0)
- **Two Seater Sofa**: {{ $booking?->sofa?->twoseatersofa ?? 'N/A' }}
@endif
@if ($booking?->sofa?->threeseatersofa > 0)
- **Three Seater Sofa**: {{ $booking?->sofa?->threeseatersofa ?? 'N/A' }}
@endif
@if ($booking?->sofa?->fourseatersofa > 0)
- **fourseatersofa**:{{$booking?->sofa?->fourseatersofa}}
@endif
@if ($booking?->sofa?->fiveseatersofa > 0)
- **fiveseatersofa**:{{$booking?->sofa?->fiveseatersofa}}
@endif
@if ($booking?->sofa?->sixseatersofa > 0)
- **sixseatersofa**:{{$booking?->sofa?->sixseatersofa}}
@endif
@if ($booking?->sofa?->reclinersofa > 0)
- **reclinersofa**:{{$booking?->sofa?->reclinersofa}}
@endif
@if ($booking?->sofa?->sofa_cum_bed > 0)
- **sofa_cum_bed**:{{$booking?->sofa?->sofa_cum_bed}}
@endif
@if ( $booking?->sofa?->l_shape_sofa > 0)
- **l_shape_sofa**:{{$booking?->sofa?->l_shape_sofa}}
@endif
@if ( $booking?->sofa?->puffy > 0)
- **puffy**:{{$booking?->sofa?->puffy}}
@endif
@if ($booking?->sofa?->settee > 0)
- **settee**:{{$booking?->sofa?->settee}}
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
- **Double bed (Dismantallable)**: {{ $booking?->bed?->double_bed_dismantallable ?? 'N/A' }}
@endif
@if ($booking?->bed?->double_bed_non_dismantallabl > 0)
- **Double bed (Non -Dismantallable)**: {{ $booking?->bed?->double_bed_non_dismantallabl ?? 'N/A' }}
@endif
@if ($booking?->bed?->single_bed_dismantallable > 0)
- **Single bed (Dismantallable)**: {{ $booking?->bed?->single_bed_dismantallable ?? 'N/A' }}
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
@if ( $booking?->bed?->diwan_cum_bed > 0)
- **Diwan cum bed**:{{$booking?->bed?->diwan_cum_bed }}
@endif
@if ( $booking?->bed?->baby_bed > 0)
- **Babby bed**:{{$booking?->bed?->baby_bed}}
@endif
@if ($booking?->bed?->cradle > 0)
- **Cradle**:{{$booking?->bed?->cradle}}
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
- **Plastic chair**: {{ $booking?->chair?->plastic_chair ?? 'N/A' }}
@endif
@if ($booking?->chair?->dinning_table_chair> 0)
- **Dinning Table chair**: {{ $booking?->chair?->dinning_table_chair?? 'N/A' }}
@endif
@if ($booking?->chair?->office_chair > 0)
- **Office chair**: {{ $booking?->chair?->office_chair ?? 'N/A' }}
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
@if ( $booking?->chair?->bench > 0)
- **Bench**:{{$booking?->chair?->bench }}
@endif
@if ( $booking?->chair?->wooden_chair > 0)
- **Wooden chair**:{{$booking?->chair?->wooden_chair}}
@endif
@if ($booking?->chair?->cane_chair > 0)
- **Cane chair**:{{$booking?->chair?->cane_chair}}
@endif
@endif

@if (
$booking?->almirah?->half_size_almirah
$booking?->almirah?->half_size_almirah > 0 ||
$booking?->almirah?->double_door_metal_almirah > 0 ||
$booking?->almirah?->double_door_wooden_almirah > 0 ||
$booking?->almirah?->double_door_plastic_almirah > 0 ||
$booking?->almirah?->three_door_wooden_almirah > 0 ||
$booking?->almirah?->three_door_metal_almirah > 0 ||
$booking?->almirah?->three_door_plastic_almirah > 0 ||
$booking?->almirah?->four_door_wooden_almirah > 0 ||
$booking?->almirah?->four_door_metal_almirah > 0)

## Almirah


@if($booking?->almirah?->half_size_almirah > 0)
- **Half size almirah**: {{ $booking?->almirah?->half_size_almirah ?? 'N/A' }}
@endif
@if ($booking?->almirah?->double_door_metal_almirah> 0)
- **Double door almirah (metal)**: {{ $booking?->almirah?->double_door_metal_almirah?? 'N/A' }}
@endif
@if ($booking?->almirah?->double_door_wooden_almirah > 0)
- **Double door almirah ( wooden )**: {{ $booking?->almirah?->double_door_wooden_almirah ?? 'N/A' }}
@endif
@if ($booking?->almirah?->double_door_plastic_almirah > 0)
- *Double door almirah ( plastic )**:{{$booking?->almirah?->double_door_plastic_almirah}}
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
@if ( $booking?->almirah?->four_door_metal_almirah > 0)
- **Bench**:{{$booking?->almirah?->four_door_metal_almirah }}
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

@endif

@if($booking?->table?->office_table > 0)
- **Plastic chair**: {{ $booking?->table?->office_table ?? 'N/A' }}
@endif
@if ($booking?->table?->study_table> 0)
- **Dinning Table chair**: {{ $booking?->table?->study_table?? 'N/A' }}
@endif
@if ($booking?->table?->computer_table > 0)
- **Office chair**: {{ $booking?->table?->computer_table ?? 'N/A' }}
@endif
@if ($booking?->table?->center_table > 0)
- **Computer chair**:{{$booking?->table?->center_table}}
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
@if ( $booking?->chair?->bench > 0)
- **Bench**:{{$booking?->chair?->bench }}
@endif
@if ( $booking?->chair?->wooden_chair > 0)
- **Wooden chair**:{{$booking?->chair?->wooden_chair}}
@endif
@if ($booking?->chair?->cane_chair > 0)
- **Cane chair**:{{$booking?->chair?->cane_chair}}
@endif
@endif


---
### From Address :
- **Full Address**: {{ is_array($booking->tab4->full_address_from) ? implode(', ', $booking->tab4->full_address_from) : $booking->tab4->full_address_from }}
- **Size**: {{ is_array($booking->tab4->size) ? implode(', ', $booking->tab4->size) : $booking->tab4->size }}
- **Floor**: {{ is_array($booking->tab4->floor_from) ? implode(', ', $booking->tab4->floor_from) : $booking->tab4->floor_from }}
- **Lift Available**: {{ is_array($booking->tab4->lift_from) ? implode(', ', $booking->tab4->lift_from) : $booking->tab4->lift_from }}
- **Distance from Vehicle to Stairs**: {{ is_array($booking->tab4->distance_from) ? implode(', ', $booking->tab4->distance_from) : $booking->tab4->distance_from }}

---

### To Address :
- **Full Address**: {{ is_array($booking->tab5->full_address_to) ? implode(', ', $booking->tab5->full_address_to) : $booking->tab5->full_address_to }}
- **Size**: {{ is_array($booking->tab5->size) ? implode(', ', $booking->tab5->size) : $booking->tab5->size }}
- **Floor**: {{ is_array($booking->tab5->floor_from) ? implode(', ', $booking->tab5->floor_from) : $booking->tab5->floor_from }}
- **Lift Available**: {{ is_array($booking->tab5->lift_from) ? implode(', ', $booking->tab5->lift_from) : $booking->tab5->lift_from }}
- **Distance from Vehicle to Stairs**: {{ is_array($booking->tab5->distance_from) ? implode(', ', $booking->tab5->distance_from) : $booking->tab5->distance_from }}

---

### Additional Details :
@if ($booking->tab6->special_items === 'yes' && !is_null($booking->tab6->special_item_details))
- **Special Handling/Storage Required**: {{ is_array($booking->tab6->special_item_details) ? implode(', ', $booking->tab6->special_item_details) : $booking->tab6->special_item_details }}
@else
- **Special Handling/Storage Required**: No special handling or storage requirements.
@endif

---

### Additional Services :
@php
    $services = is_string($booking->tab7->services) ? json_decode($booking->tab7->services, true) : $booking->tab7->services;
    $amounts = is_string($booking->tab7->amounts) ? json_decode($booking->tab7->amounts, true) : $booking->tab7->amounts;
    $quantities = is_string($booking->tab7->quantities) ? json_decode($booking->tab7->quantities, true) : $booking->tab7->quantities;
    $notes = is_string($booking->tab7->notes) ? json_decode($booking->tab7->notes, true) : $booking->tab7->notes;
@endphp

@if (is_array($services) && is_array($amounts) && is_array($quantities) && is_array($notes))
@foreach ($services as $index => $service)
- **Service**: {{ $service ?? 'N/A' }}
- **Amount**: {{ $amounts[$index] ?? 'N/A' }}
- **Quantity**: {{ $quantities[$index] ?? 'N/A' }}
- **Note**: {{ $notes[$index] ?? 'N/A' }}
@endforeach
@else
- **Service**: {{ $booking->tab7->services }}
- **Amount**: {{ $booking->tab7->amounts }}
- **Quantity**: {{ $booking->tab7->quantities }}
- **Note**: {{ $booking->tab7->notes }}
@endif

---

### Notes :
- **Note for Customer**: {{ $booking->tab8->note_for_customer }}
- **Note for Company**: {{ $booking->tab8->note_for_company }}

---

### Insurance Details :
- **Amount**: {{ $booking->tab9->amount }}
- **Premium**: {{ $booking->tab9->premium }}
- **Type**: {{ $booking->tab9->type }}

---

### Shifting Quote :
@if ($booking->tab10->save_or_quote === 'quote')
    @php
        $particulars = is_string($booking->tab10->particulars) ? json_decode($booking->tab10->particulars, true) : $booking->tab10->particulars;
        $units = is_string($booking->tab10->units) ? json_decode($booking->tab10->units, true) : $booking->tab10->units;
        $amounts = is_string($booking->tab10->amounts) ? json_decode($booking->tab10->amounts, true) : $booking->tab10->amounts;
    @endphp

| SR# | Particular | Unit | Amount |
|:---:|------------|------|--------|
    @foreach ($particulars as $index => $particular)
    | {{ $index + 1 }} | {{ $particular ?? 'N/A' }} | {{ $units[$index] ?? 'N/A' }} | {{ $amounts[$index] ?? 'N/A' }} |
    @endforeach
@endif

---

Best regards,
**{{ $booking?->company?->name }}**
@endcomponent
