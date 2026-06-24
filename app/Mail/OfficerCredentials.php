<?php

namespace App\Mail;

use App\Models\Officer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OfficerCredentials extends Mailable
{
    use Queueable, SerializesModels;

    public $officer;
    public $password;

    public function __construct(Officer $officer, $password)
    {
        $this->officer = $officer;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Welcome to Bihar State Sports Repository - Your Officer Credentials')
                    ->view('emails.officer-credentials');
    }
}