<?php

namespace App\Mail;

use App\Models\StateAdmin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StateAdminSuspended extends Mailable
{
    use Queueable, SerializesModels;

    public $stateAdmin;
    public $reason;

    public function __construct(StateAdmin $stateAdmin, $reason)
    {
        $this->stateAdmin = $stateAdmin;
        $this->reason = $reason;
    }

    public function build()
    {
        return $this->subject('Account Suspended - Bihar State Sports Repository')
                    ->view('emails.state-admin-suspended');
    }
}