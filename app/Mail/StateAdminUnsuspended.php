<?php

namespace App\Mail;

use App\Models\StateAdmin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StateAdminUnsuspended extends Mailable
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
        return $this->subject('Account Reactivated - Bihar State Sports Repository')
                    ->view('emails.state-admin-unsuspended');
    }
}