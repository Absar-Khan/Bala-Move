@component('mail::message')
# Bilty Detail



Best regards,<br>
{{ $booking?->company?->name }}
@endcomponent
