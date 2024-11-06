@component('mail::message')
# Dear **{{ $booking->name }}**,

Hi **{{ $booking->name }}**, we regret to inform you that your booking for **[ {{ $booking->tab2?->moving_date }} ]** has been canceled. Please contact us for further assistance.

Best regards,
**{{ $booking->company?->name }}**
@endcomponent
