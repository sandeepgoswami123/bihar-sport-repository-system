<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Athlete;

class AdminNotificationApprovalComplete extends Mailable
{
    use Queueable, SerializesModels;

    public $athlete;

    public function __construct(Athlete $athlete)
    {
        $this->athlete = $athlete;
    }

    public function build()
    {
        return $this->subject('Athlete Approved - Bihar State Sports Repository')
                    ->view('emails.admin-notification-approval-complete')
                    ->with([
                        'athleteName' => $this->athlete->name,
                        'athleteEmail' => $this->athlete->email,
                        'uniqueId' => $this->athlete->unique_id,
                        'stateName' => $this->athlete->getStateName(),
                        'approvedAt' => $this->athlete->approved_at,
                        'adminUrl' => route('admin.athlete-management.athletes.show', $this->athlete->id)
                    ]);
    }
}