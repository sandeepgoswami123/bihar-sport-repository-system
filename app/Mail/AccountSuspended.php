<?php

namespace App\Mail;

use App\Models\Athlete;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountSuspended extends Mailable
{
    use Queueable, SerializesModels;

    public $athlete;
    public $reason;

    public function __construct(Athlete $athlete, $reason)
    {
        $this->athlete = $athlete;
        $this->reason = $reason;
    }

    public function build()
    {
        return $this->subject('Account Suspended - Bihar State Sports Repository')
                    ->view('emails.account-suspended')
                    ->with([
                        'athlete' => $this->athlete,
                        'reason' => $this->reason
                    ]);
    }
}