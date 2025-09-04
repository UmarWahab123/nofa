<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentSuccessMail extends Mailable
{
    use Queueable, SerializesModels;
    public $booked_by,
        $date_and_time,
        $paid_at,
        $payment_reference,
        $order_reference;
    public $invoice_items;
    public $direction = "ltr";

    /**
     * Create a new message instance.
     */
    public function __construct($basic_info, $invoice)
    {
        $this->booked_by = $basic_info['booked_by'];
        $this->date_and_time = $basic_info['date_and_time'];
        $this->paid_at = $basic_info['paid_at'];
        $this->payment_reference = $basic_info['payment_reference'];
        $this->order_reference = $basic_info['order_reference'];
        $this->invoice_items = $invoice;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: str_replace(':payment_reference', $this->payment_reference, trans('mail.payment_success.subject')),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.payment-success-mail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
