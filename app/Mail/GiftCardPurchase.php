<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GiftCardPurchase extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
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
        $gift_card_data = $this->data;
        return $this->view('backend.mail.gift_card_purchase', compact('gift_card_data'))
            ->subject('🎁 You Received a Gift Card - ' . ($this->data['product_name'] ?? 'Digital Gift Card'));
    }
}

