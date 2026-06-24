<?php

namespace App\Mail;

use App\Models\Athlete;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Athlete $athlete,
        public bool $isAdmin = false
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->isAdmin 
                ? 'Registration Auto-Rejected - ' . $this->athlete->full_name
                : 'Registration Not Approved - Re-registration Available'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->isAdmin ? 'emails.re-registration-admin' : 'emails.re-registration-athlete',
        );
    }
}