
@component('mail::message')
# Hello {{ $booking->name }},

Thank you for using our application!

@component('mail::button', ['url' => $reviewUrl])
Leave a Review
@endcomponent

We appreciate your feedback!

If you have any questions, feel free to contact us.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
