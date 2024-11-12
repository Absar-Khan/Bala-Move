@component('mail::message')
# Dear {{ $booking?->name }},

**Hi {{ $booking->name }}, we're happy to give you a discount on your
current moving quote. Please contact us for more details.**



Thank you for your time and support.

Best regards,
{{ $booking?->company?->name }}
@endcomponent
