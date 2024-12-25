<?php

namespace App\Mail;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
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

            $pdf = PDF::loadView('emails.money_receipt_detail', ['booking' => $this->booking]);
            $path = storage_path('app/public/emails/money_receipt/' . $this->booking->id . '-money_receipt.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
            ->subject('Your ' . ucfirst($this->type) . ' Details')
            ->attach(Attachment::fromPath($path)
            ->as('money_receipt.pdf')
            ->withMime('application/pdf')
            );
        } elseif ($this->type == 'carcondition') {

            $pdf = PDF::loadView('emails.car_condition_detail', ['booking' => $this->booking]);
            $path = storage_path('app/public/emails/car_condition/' . $this->booking->id . '-car_condition.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
            ->subject('Your ' . ucfirst($this->type) . ' Details')
            ->attach(Attachment::fromPath($path)
            ->as('car_condition.pdf')
            ->withMime('application/pdf')
            );
        }
        elseif ($this->type == 'bill')
        {
            $pdf = PDF::loadView('emails.bill_detail', ['booking' => $this->booking,'type' => $this->type]);
            $path = storage_path('app/public/emails/bill_detail/' . $this->booking->id . '-bill_detail.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
            ->subject('Your ' . ucfirst($this->type) . ' Details')
            ->attach(Attachment::fromPath($path)
            ->as('bill_detail.pdf')
            ->withMime('application/pdf')
            );
        }
        elseif ($this->type == 'invoice')
        {
            $pdf = PDF::loadView('emails.bill_detail', ['booking' => $this->booking,'type' => $this->type]);
            $path = storage_path('app/public/emails/invoice_detail/' . $this->booking->id . '-invoice_detail.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
            ->subject('Your ' . ucfirst($this->type) . ' Details')
            ->attach(Attachment::fromPath($path)
            ->as('invoice_detail.pdf')
            ->withMime('application/pdf')
            );
        }
        elseif ($this->type == 'bilty')
        {
            $pdf = PDF::loadView('emails.bilty_detail', ['booking' => $this->booking]);
            $path = storage_path('app/public/emails/bilty_detail/' . $this->booking->id . '-bilty_detail.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
            ->subject('Your ' . ucfirst($this->type) . ' Details')
            ->attach(Attachment::fromPath($path)
            ->as('bilty_detail.pdf')
            ->withMime('application/pdf')
            );
        }
        elseif ($this->type == 'bilty')
        {
            $pdf = PDF::loadView('emails.bilty_detail', ['booking' => $this->booking]);
            $path = storage_path('app/public/emails/bilty_detail/' . $this->booking->id . '-bilty_detail.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
            ->subject('Your ' . ucfirst($this->type) . ' Details')
            ->attach(Attachment::fromPath($path)
            ->as('bilty_detail.pdf')
            ->withMime('application/pdf')
            );
        }
    }
}
