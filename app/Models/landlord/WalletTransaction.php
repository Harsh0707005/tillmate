<?php

namespace App\Models\landlord;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $connection = 'saleprosaas_landlord';
    protected $table = 'wallet_transactions';

    protected $fillable = [
        'tenant_id',
        'wallet_id',
        'amount',
        'currency',
        'status',
        'type',
        'reference',
        'description',
        'meta',
        'initiated_by',
        'payer_name',
        'payer_email',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'meta' => 'array',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }
}


