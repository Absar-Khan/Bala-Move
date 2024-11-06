@component('mail::message')
# Dear {{ $booking->name }},

We hope you were satisfied with our moving services. We would greatly appreciate it if you could take a moment to leave us a review by clicking the link below. Your feedback and any suggestions for improvement are valuable to us!

@component('mail::button', ['url' => $reviewUrl])
Leave a Review
@endcomponent

Thank you for your time and support.

Best regards,
{{ $booking?->company?->name }}
@endcomponent
