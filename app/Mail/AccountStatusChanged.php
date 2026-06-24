<?php

namespace App\Mail;

use App\Models\Athlete;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public $athlete;
    public $action;
    public $reason;

    public function __construct(Athlete $athlete, $action, $reason)
    {
        $this->athlete = $athlete;
        $this->action = $action;
        $this->reason = $reason;
    }

    public function build()
    {
        $subject = 'Account ' . ucfirst($this->action) . ' - Bihar State Sports Repository';
        
        return $this->subject($subject)
                    ->view('emails.account-status-changed')
                    ->with([
                        'athlete' => $this->athlete,
                        'action' => $this->action,
                        'reason' => $this->reason
                    ]);
    }
}