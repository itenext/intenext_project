<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

class NewEnquiryNotification extends Mailable
{
    public function __construct(public Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        // Visitor-typed text is flattened to a single line before it goes into mail headers.
        $name = Str::limit(trim(preg_replace('/\s+/', ' ', $this->enquiry->name)), 60, '');

        return new Envelope(
            replyTo: [new Address($this->enquiry->email, $name)],
            subject: 'New website enquiry from ' . $name,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-enquiry');
    }
}
