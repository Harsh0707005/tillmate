<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantStripeTransaction extends Model
{
    use HasFactory;

    protected $table = 'tenant_stripe_transactions';

    protected $fillable = [
        'order_id',
        'payment_intent_id',
        'amount',
        'currency',
        'status',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array'
    ];
}
