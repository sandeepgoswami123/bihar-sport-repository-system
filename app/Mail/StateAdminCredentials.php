<?php

namespace App\Mail;

use App\Models\StateAdmin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StateAdminCredentials extends Mailable
{
    use Queueable, SerializesModels;

    public $stateAdmin;
    public $password;

    public function __construct(StateAdmin $stateAdmin, $password)
    {
        $this->stateAdmin = $stateAdmin;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Welcome to Bihar State Sports Repository - Your Federation Admin Credentials')
                    ->view('emails.state-admin-credentials');
    }
}