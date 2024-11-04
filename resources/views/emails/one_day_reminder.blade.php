@component('mail::message')
# Booking Reminder

Dear {{ $customerName }},

This is a friendly reminder that your
scheduled moving day is tomorrow. Please ensure all preparations
are complete. If you have any questions or need assistance, feel free
to contact us.Best regards,

Thank you for choosing **{{ $companyName }}**.

Best regards,<br>
{{ $companyName }}
@endcomponent
