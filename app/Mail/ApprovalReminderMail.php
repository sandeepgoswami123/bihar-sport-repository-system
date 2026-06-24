<?php

namespace App\Mail;

use App\Models\Athlete;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovalReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $athlete;
    public $isForAdmin;

    public function __construct(Athlete $athlete, bool $isForAdmin = false)
    {
        $this->athlete = $athlete;
        $this->isForAdmin = $isForAdmin;
    }

    public function build()
    {
        if ($this->isForAdmin) {
            return $this->subject('Pending Approval Reminder - Bihar State Sports Repository Registration')
                        ->view('emails.approval-reminder-admin');
        } else {
            return $this->subject('Registration Status Update - Bihar State Sports Repository')
                        ->view('emails.approval-reminder-athlete');
        }
    }
}