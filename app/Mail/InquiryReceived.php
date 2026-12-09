<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Internal notification sent to the sales inbox. */
class InquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New consultation request: '.$this->inquiry->fullName(),
            replyTo: [new Address($this->inquiry->email, $this->inquiry->fullName())],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.inquiry-received');
    }
}
