@component('mail::message')
# Booking Details
Dear {{ $booking?->name }},
Thank you for choosing **{{ $booking?->company?->name }}**.

### Booking Information:
- **Job Number**: {{ $booking->job_no }}
- **Customer Name**: {{ $booking->name }}
- **Email**: {{ $booking->email }}
- **Mobile Number**: {{ $booking->mobile_number }}
- **WhatsApp**: {{ $booking->whatsaap }}
- **From**: {{ $booking->from }}
- **To**: {{ $booking->to }}
- **Status**: {{ $booking->status }}
- **Reminder Date**: {{ $booking->reminder_date }}
- **Reminder Note**: {{ $booking->reminder_note }}
- **Discount**: {{ $booking->discount }}%

{{-- Tab 2 --}}
### Shifting Date:
- **Moving date**:{{$data?->tab2?->moving_date}}
- **Time**:{{$data?->tab2?->time}}
- **Service type**:{{$data->tab2->flexible_date || $data->tab2->one_day_advance || $data->tab2->shift_in_2_days}}

{{-- Tab 4 --}}
### From:
- **Full Address**: {{$data->tab4->full_address_from}}
- **Size**: {{$data->tab4->size}}
- **Floor**: {{$data->tab4->floor_from}}
- **Lift Available**: {{$data->tab4->lift_from}}
- **Distance from vehicle to stairs**: {{$data->tab4->distance_from}}

{{-- Tab 5 --}}
### To :
- **Full Address**: {{$data->tab5->full_address_to}}
- **Size**: {{$data->tab5->size}}
- **Floor**: {{$data->tab5->floor_from}}
- **Lift Available**: {{$data->tab5->lift_from}}
- **Distance from vehicle to stairs**: {{$data->tab5->distance_from}}

{{-- Tab 6 --}}
### Additional Details :
**Do you have any specific items that may require special packing/handling/storage packing?**
 {{$data->tab6->special_item_details}}

{{-- Tab 7 --}}
### Additional Services :
- **Service**: {{$data->tab7->services}}
- **Amount**: {{$data->tab7->amounts}}
- **Quantity**: {{$data->tab7->quantities}}
- **Note**: {{$data->tab7->notes}}

{{-- Tab 8 --}}
### Note :
- **Note for Customer**: {{$data->tab8->note_for_customer}}
- **Note for Company**: {{$data->tab8->note_for_company}}

{{-- Tab 9 --}}
### Insurance Details :
- **Amount**: {{$data->tab9->amount}}
- **Premium**: {{$data->tab9->premium}}
- **Type**: {{ $data->tab9->type}}

{{-- Tab 10 --}}
### Shifting Quote:
@if($data->tab10->save_or_quote === 'quote')
| SR# | Particular | Unit | Amount |
|:---:|------------|------|--------|
@foreach ($data->tab10->particulars as $index => $particular)
| {{ $index + 1 }} | {{ $particular }} | {{ $data->tab10->units[$index] ?? '' }} | {{ $data->tab10->amounts[$index] ?? '' }} |
@endforeach
@endif


Best regards,
{{ $booking?->company?->name }}
@endcomponent
