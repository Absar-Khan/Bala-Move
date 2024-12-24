<?php

namespace App\Mail;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShareBillDetailEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $booking;
    public $type;

    public function __construct(Booking $booking, $type)
    {
        $this->booking = $booking;
        $this->type = $type;
    }


    /**
     * Get the message envelope.
     */
    public function build()
    {
        if ($this->type == 'moneyreceipt') {

            $pdf = PDF::loadView('emails.bill_detail', ['booking' => $this->booking]);
            $directory = storage_path('app/public/pdf');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $pdfPath = $directory . '/bill-details.pdf';
            file_put_contents($pdfPath, $pdf->output());

            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
                ->subject('Your' . ' ' . ucfirst($this->type) . ' ' .  'Details')
                ->attach($pdfPath, [
                    'as' => 'bill-details.pdf',
                    'mime' => 'application/pdf',
                ]);
        } elseif ($this->type == 'carcondition') {

            $pdf = PDF::loadView('emails.car_condition', ['booking' => $this->booking]);
            $directory = storage_path('app/public/pdf');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $pdfPath = $directory . '/bill-details.pdf';
            file_put_contents($pdfPath, $pdf->output());

            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
                ->subject('Your' . ' ' . ucfirst($this->type) . ' ' .  'Details')
                ->attach($pdfPath, [
                    'as' => 'bill-details.pdf',
                    'mime' => 'application/pdf',
                ]);
        }
    }
}
