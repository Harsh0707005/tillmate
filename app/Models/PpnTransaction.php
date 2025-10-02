<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpnTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'merchant_id',
        'ppn_type',
        'transaction_id',
        'product_name',
        'product_code',
        'amount',
        'currency',
        'ppn_response',
        'gift_card_details',
        'topup_details',
        'sim_details',
        'status',
        'transaction_date',
    ];

    protected $casts = [
        'ppn_response' => 'array',
        'gift_card_details' => 'array',
        'topup_details' => 'array',
        'sim_details' => 'array',
        'transaction_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    /**
     * Get the sale that owns the PPN transaction.
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Get the merchant that owns the PPN transaction.
     */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    /**
     * Scope to filter by merchant.
     */
    public function scopeForMerchant($query, $merchantId)
    {
        return $query->where('merchant_id', $merchantId);
    }

    /**
     * Scope to filter by PPN type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('ppn_type', $type);
    }

    /**
     * Scope to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get formatted amount with currency.
     */
    public function getFormattedAmountAttribute()
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }

    /**
     * Get the main details based on PPN type.
     */
    public function getMainDetailsAttribute()
    {
        switch ($this->ppn_type) {
            case 'Gift Card':
                return $this->gift_card_details;
            case 'Mobile Topup':
                return $this->topup_details;
            case 'SIM':
                return $this->sim_details;
            default:
                return null;
        }
    }
}