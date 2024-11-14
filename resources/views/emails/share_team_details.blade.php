@component('mail::message')
    # Booking Details
    Dear {{ $booking?->name }},
    Thank you for choosing**{{ $booking?->company?->name }}**.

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

    {{-- additional details --}}
### Additional Details:
    @if ($booking->tab6->special_items === 'yes' && !is_null($booking->tab6->special_item_details))
- **Special Handling/Storage Required**:
        {{ is_array($booking->tab6->special_item_details) ? implode(', ', $booking->tab6->special_item_details) : $booking->tab6->special_item_details }}
    @else
- **Special Handling/Storage Required**: No special handling or storage requirements.
    @endif

    @php
        $permissionData = json_decode($permissions['permissions'] ?? '[]', true);
    @endphp

    @if (is_array($permissionData) && in_array('address', $permissionData))
- **To Address**:
        {{ is_array($booking->tab5->full_address_to) ? implode(', ', $booking->tab5->full_address_to) : $booking->tab5->full_address_to }}
    @endif

    @if (is_array($permissionData) && in_array('stop', $permissionData))
-**Add Stop TO** : {{ $booking->tab5->full_address_to_add_stop }}
    @endif

    {{-- Customer note --}}

### Notes :
    @if (is_array($permissionData) && in_array('customer_note', $permissionData))
- **Note for Customer**: {{ $booking->tab8->note_for_customer }}
    @endif


{{-- Additional Services --}}
@if (is_array($permissionData) && in_array('additional_services', $permissionData))
### Additional Services:
@if (is_array($services))
@foreach ($services as $index => $service)
- **Service**: {{ $service ?? 'N/A' }}
@endforeach
@else
- **Service**: {{ $booking->tab7->services }}
@endif
@endif


    {{-- Dispatch Note --}}

    Best regards,
    {{ $booking?->company?->name }}
@endcomponent
