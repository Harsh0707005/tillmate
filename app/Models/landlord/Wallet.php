<?php

namespace App\Models\landlord;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;

    protected $connection = 'saleprosaas_landlord';
    protected $table = 'wallets';

    protected $fillable = [
        'tenant_id',
        'balance',
        'currency',
        'ppn_hold',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'ppn_hold' => 'decimal:2',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class, 'wallet_id');
    }

    public function ppnTransactions(): HasMany
    {
        return $this->hasMany(TillmateToPpnTransaction::class, 'wallet_id');
    }
}


