<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Athlete;

class RegistrationApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $athlete;

    public function __construct(Athlete $athlete)
    {
        $this->athlete = $athlete;
    }

    public function build()
    {
        return $this->subject('Registration Approved - Bihar State Sports Repository')
                    ->view('emails.registration-approved')
                    ->with([
                        'athleteName' => $this->athlete->name,
                        'athleteEmail' => $this->athlete->email,
                        'uniqueId' => $this->athlete->unique_id,
                        'approvedAt' => $this->athlete->approved_at,
                        'loginUrl' => route('login'),
                        'hasCredentials' => !empty($this->athlete->unique_id)
                    ]);
    }
}