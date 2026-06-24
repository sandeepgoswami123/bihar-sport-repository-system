<?php

namespace App\Mail;

use App\Models\Athlete;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountUnsuspended extends Mailable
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
        return $this->subject('Account Unsuspended - Bihar State Sports Repository')
                    ->view('emails.account-unsuspended')
                    ->with([
                        'athlete' => $this->athlete,
                        'reason' => $this->reason
                    ]);
    }
}