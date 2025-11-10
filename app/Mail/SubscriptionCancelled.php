<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Traits\EmailTemplateRenderer;

class SubscriptionCancelled extends Mailable
{
    use Queueable, SerializesModels, EmailTemplateRenderer;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $mail_data = $this->data;
        $rendered = $this->renderTemplateIfActive('subscription_cancelled', [
            'name' => $mail_data['name'] ?? '',
            'billing_link' => $mail_data['billing_link'] ?? '',
            'end_date' => $mail_data['end_date'] ?? '',
        ]);
        if ($rendered) {
            return $this->html($rendered['body'])->subject($rendered['subject']);
        }
        return $this->view('landlord.mail.subscription_cancelled', compact('mail_data'))->subject('Subscription cancelled');
    }
}


