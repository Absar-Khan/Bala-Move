@component('mail::message')
# Booking canceled

Dear {{ $booking->name }},
we regret to inform you that your booking for
{{ now()->format('F j, Y') }} has been canceled. Please contact us for further


Thank you for choosing **{{ $booking?->company?->name }}**.

Best regards,<br>
{{ $booking?->company?->name }}
@endcomponent
