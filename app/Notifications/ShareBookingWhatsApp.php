<?php
namespace App\Notifications;

use App\Notifications\Channel\WhatsappNotificationChannel;
use Illuminate\Notifications\Notification;
use Twilio\Rest\Client;

class ShareBookingWhatsApp extends Notification
{
    protected $booking;

    /**
     * Create a new notification instance.
     *
     * @param $booking
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    /**
     * Get the channels the notification should be sent on.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [WhatsappNotificationChannel::class];
    }

    /**
     * Get the WhatsApp message.
     *
     * @return WhatsappNotificationChannel
     */
    public function toWhatsapp($notifiable)
    {
        $phoneNumber = $this->booking->mobile_number;
        $message = 'Your booking details: ' . $this->booking->details;

        return [
            'phone' => $phoneNumber,
            'message' => $message
        ];
    }
}
