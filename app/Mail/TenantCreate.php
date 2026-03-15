<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Traits\EmailTemplateRenderer;

class TenantCreate extends Mailable
{
    use Queueable, SerializesModels, EmailTemplateRenderer;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $tenant_data = $this->data;
        $login_link = 'http://' . $tenant_data['subdomain'] . '.' . env('CENTRAL_DOMAIN');
        $rendered = $this->renderTemplateIfActive('tenant_create', [
            'name' => $tenant_data['name'] ?? '',
            'login_link' => $login_link,
        ]);
        if ($rendered) {
            return $this->html($rendered['body'])->subject($rendered['subject']);
        }
        return $this->view('landlord.mail.tenant_create', compact('tenant_data'))->subject('Welcome to Tillmate');
    }
}
