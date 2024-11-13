<?php

namespace App\Notifications\Channel;

use Twilio\Rest\Client;

class WhatsappNotificationChannel
{
    protected $message;
    protected $phoneNumber;

    /**
     * Create a new channel instance.
     *
     * @param string $message
     * @param string $phoneNumber
     */
    public function __construct()
    {


    }

    /**
     * Send the notification via WhatsApp.
     *
     * @param \Illuminate\Notifications\Notification $notification
     * @param \Illuminate\Notifications\AnonymousNotifiable $notifiable
     */
    public function send($notification, $notifiable)
    {

        $twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
        // dd($twilio);
        // Send message via WhatsApp
        $twilio->messages->create(
            'whatsapp:' . $notification->mobile_number,
            [
                'from' => 'whatsapp:' . config('services.twilio.whatsapp_number'),
                'body' => "How are you ia m fine",
            ]
        );
    }
}
