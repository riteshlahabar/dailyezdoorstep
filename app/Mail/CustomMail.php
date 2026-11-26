<?php

// app/Mail/CustomMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomMail extends Mailable
{
    use Queueable, SerializesModels;

    public $customData;

    public function __construct($customData)
    {
        $this->customData = $customData;
    }

    public function build()
    {
        return $this->view('email.custommail')
                    ->subject('Forgot password mail');
    }
}


?>