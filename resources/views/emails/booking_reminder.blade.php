@component('mail::message')
# Dear {{ $booking->name }},

We noticed you haven't confirmed your booking yet. Please give our company a chance to serve you with our customer satisfaction service.

Contact us for discounts, price negotiation, or any inquiries.

Thank you for your time and support.

Best regards,<br>
{{ $booking?->company?->name }}
@endcomponent
