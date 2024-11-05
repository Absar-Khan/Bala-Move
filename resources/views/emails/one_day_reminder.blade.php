@component('mail::message')
# Booking Reminder

# Dear {{ $booking?->name }},

This is a friendly reminder that your
scheduled moving day is tomorrow. Please ensure all preparations
are complete. If you have any questions or need assistance, feel free
to contact us.Best regards,

Thank you for choosing **{{ $booking?->company?->name }}**.

Best regards,<br>
{{ $booking?->company?->name }}
@endcomponent

