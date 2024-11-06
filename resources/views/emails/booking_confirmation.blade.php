@component('mail::message')
# Booking Confirmation

Dear {{ $booking->name }},

We are pleased to inform you that your booking for shifting your goods on
**{{ now()->format('F j, Y') }}** is confirmed.

Thank you for choosing **{{ $booking?->company?->name }}**.

Best regards,<br>
{{ $booking?->company?->name }}
@endcomponent
