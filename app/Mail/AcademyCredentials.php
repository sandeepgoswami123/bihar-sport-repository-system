<?php

namespace App\Mail;

use App\Models\Academy;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AcademyCredentials extends Mailable
{
    use Queueable, SerializesModels;

    public $academy;
    public $password;

    public function __construct(Academy $academy, $password)
    {
        $this->academy = $academy;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Welcome to Bihar Sports - Your Academy Credentials')
                    ->view('emails.academy-credentials');
    }
}