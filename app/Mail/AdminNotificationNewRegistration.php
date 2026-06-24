<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Athlete;

class AdminNotificationNewRegistration extends Mailable
{
    use Queueable, SerializesModels;

    public $athlete;

    public function __construct(Athlete $athlete)
    {
        $this->athlete = $athlete;
    }

    public function build()
    {
        return $this->subject('New Registration Pending Approval - Bihar State Sports Repository')
                    ->view('emails.admin-notification-new-registration')
                    ->with([
                        'athleteName' => $this->athlete->name,
                        'athleteEmail' => $this->athlete->email,
                        'athletePhone' => $this->athlete->formatted_phone,
                        'stateName' => $this->athlete->getStateName(),
                        'submittedAt' => $this->athlete->submitted_for_approval_at,
                        'adminUrl' => route('admin.athlete-management.athletes.show', $this->athlete->id)
                    ]);
    }
}