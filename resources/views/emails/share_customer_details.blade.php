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

### Inventory Detail:
### Furniture Sofa:
- **single_seater_sofa**:{{$booking?->sofa?->single_seater_sofa}}
- **twoseatersofa**:{{$booking?->sofa?->twoseatersofa}}
- **threeseatersofa**:{{$booking?->sofa?->threeseatersofa}}
- **fourseatersofa**:{{$booking?->sofa?->fourseatersofa}}
- **fiveseatersofa**:{{$booking?->sofa?->fiveseatersofa}}
- **sixseatersofa**:{{$booking?->sofa?->sixseatersofa}}
- **reclinersofa**:{{$booking?->sofa?->reclinersofa}}
- **sofa_cum_bed**:{{$booking?->sofa?->sofa_cum_bed}}
- **l_shape_sofa**:{{$booking?->sofa?->l_shape_sofa}}
- **puffy**:{{$booking?->sofa?->puffy}}
- **settee**:{{$booking?->sofa?->settee}}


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
