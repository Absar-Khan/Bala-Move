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
    public $id;

    public function __construct(Booking $booking, $type, $id)
    {
        $this->booking = $booking;
        $this->type = $type;
        $this->id = $id;
    }


    /**
     * Get the message envelope.
     */
    public function build()
    {
        $timestamp = now()->format('Y_m_d_H_i_s');
        if ($this->type == 'moneyreceipt') {
            $moneyReceipt = $this->booking->moneyreceipt()->where('id', $this->id)->first();
            $pdf = PDF::loadView('share_pdf.money-receipt-pdf', ['data' => $moneyReceipt]);
            $path = storage_path('app/public/emails/money_receipt_detail/'
                . $this->booking->id . '-money_receipt_' . $timestamp . '.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
                ->subject('Your ' . ucfirst($this->type) . ' Details')
                ->attach(
                    Attachment::fromPath($path)
                        ->as('money_receipt.pdf')
                        ->withMime('application/pdf')
                );
        } elseif ($this->type == 'bill') {
            $billinvoice = $this->booking->billinvoice()->where('id', $this->id)->first();
            $pdf = PDF::loadView('share_pdf.bill-pdf', ['data' => $billinvoice, 'type' => $this->type]);
            $path =
                storage_path('app/public/emails/bill_detail/' . $this->booking->id . '-bill_detail_' . $timestamp . '.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
                ->subject('Your ' . ucfirst($this->type) . ' Details')
                ->attach(
                    Attachment::fromPath($path)
                        ->as('bill_detail.pdf')
                        ->withMime('application/pdf')
                );
        } elseif ($this->type == 'invoice') {
            $billinvoice = $this->booking->billinvoice()->where('id', $this->id)->first();
            $pdf = PDF::loadView('share_pdf.bill-pdf', ['data' => $billinvoice, 'type' => $this->type]);
            $path =
                storage_path('app/public/emails/invoice_detail/' . $this->booking->id . '-invoice_detail_' . $timestamp . '.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
                ->subject('Your ' . ucfirst($this->type) . ' Details')
                ->attach(
                    Attachment::fromPath($path)
                        ->as('invoice_detail.pdf')
                        ->withMime('application/pdf')
                );
        } elseif ($this->type == 'bilty') {
            $bilty = $this->booking->bilty()->where('id', $this->id)->first();
            $pdf = PDF::loadView('share_pdf.bilty-pdf', ['data' =>
            $bilty, 'type' => $this->type]);
            $path
                = storage_path('app/public/emails/bilty_detail/' . $this->booking->id . '-bilty_detail_' . $timestamp . '.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
                ->subject('Your ' . ucfirst($this->type) . ' Details')
                ->attach(
                    Attachment::fromPath($path)
                        ->as('bilty_detail.pdf')
                        ->withMime('application/pdf')
                );
        } elseif ($this->type == 'carcondition') {
            $carCondition = $this->booking->carcondition()->where('id', $this->id)->first();
            $pdf = PDF::loadView('share_pdf.car-condition', ['data' => $carCondition]);
            $path
                = storage_path('app/public/emails/car_condition_detail/' . $this->booking->id . '-car_condition_' . $timestamp . '.pdf');
            if (file_exists($path)) {
                unlink($path);
            }
            $pdf->save($path);
            return $this->view('emails.share_email_message_detail', ['type' => $this->type])
                ->subject('Your ' . ucfirst($this->type) . ' Details')
                ->attach(
                    Attachment::fromPath($path)
                        ->as('car_condition.pdf')
                        ->withMime('application/pdf')
                );
        }
    }
}
