<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionActivated extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $mail_data = $this->data;
        return $this->view('landlord.mail.subscription_activated', compact('mail_data'))
            ->subject('Subscription confirmed — you’re set');
    }
}


