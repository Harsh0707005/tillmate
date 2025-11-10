<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Traits\EmailTemplateRenderer;

class TrialEndingReminder extends Mailable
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
        $rendered = $this->renderTemplateIfActive('trial_ending_reminder', [
            'name' => $mail_data['name'] ?? '',
            'billing_link' => $mail_data['billing_link'] ?? '',
        ]);
        if ($rendered) {
            return $this->html($rendered['body'])->subject($rendered['subject']);
        }
        return $this->view('landlord.mail.trial_ending_reminder', compact('mail_data'))->subject('Trial ending soon — keep your Tillmate access');
    }
}


