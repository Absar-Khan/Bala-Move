<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShareTeamDetailsMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $booking;
    public $permissions;
    public $services;
    public function __construct(Booking $booking, $permissions, $services)
    {
        $this->booking = $booking;
        $this->permissions = $permissions;
        $this->services = $services;

    }

    public function build()
    {
        return $this->markdown('emails.share_team_details')
            ->with([
                'booking' => $this->booking,
                'permissions' => $this->permissions,
            'services' => $this->services
            ])
            ->subject('Your Booking Details');
    }
}
