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

Best regards,
{{ $booking?->company?->name }}
@endcomponent
