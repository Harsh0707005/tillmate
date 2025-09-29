<?php

namespace App\Models\landlord;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TillmateToPpnTransaction extends Model
{
    use HasFactory;

    protected $connection = 'saleprosaas_landlord';
    protected $table = 'tillmate_to_ppn_transactions';

    protected $fillable = [
        'tenant_id',
        'wallet_id',
        'batch_id',
        'amount',
        'currency',
        'isHoldTransaction',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'isHoldTransaction' => 'boolean',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }
}


