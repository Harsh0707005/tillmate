<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Traits\EmailTemplateRenderer;

class AccountDeleted extends Mailable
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
        $rendered = $this->renderTemplateIfActive('account_deleted', [
            'name' => $mail_data['name'] ?? '',
        ]);
        if ($rendered) {
            return $this->html($rendered['body'])->subject($rendered['subject']);
        }
        return $this->view('landlord.mail.account_deleted', compact('mail_data'))->subject('Your Tillmate account has been deleted');
    }
}


