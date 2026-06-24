<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $token;
    public $userType;

    public function __construct($user, $token, $userType)
    {
        $this->user = $user;
        $this->token = $token;
        $this->userType = $userType;
    }

    public function build()
    {
        return $this->subject('Reset Your Bihar State Sports Repository Password')
                    ->view('emails.password-reset');
    }
}