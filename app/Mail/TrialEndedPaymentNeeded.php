<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Traits\EmailTemplateRenderer;

class TrialEndedPaymentNeeded extends Mailable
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
        $rendered = $this->renderTemplateIfActive('trial_ended_payment_needed', [
            'name' => $mail_data['name'] ?? '',
            'billing_link' => $mail_data['billing_link'] ?? '',
        ]);
        if ($rendered) {
            return $this->html($rendered['body'])->subject($rendered['subject']);
        }
        return $this->view('landlord.mail.trial_ended_payment_needed', compact('mail_data'))->subject('Tillmate access paused — activate to continue');
    }
}


