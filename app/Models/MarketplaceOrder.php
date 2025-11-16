<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketplaceOrder extends Model
{
    use HasFactory;

    /**
     * Use landlord connection so orders are global across tenants.
     */
    protected $connection = 'saleprosaas_landlord';

    protected $table = 'marketplace_orders';

    protected $fillable = [
        'product_id',
        'tenant_id',
        'merchant_id',
        'quantity',
        'unit_price',
        'total_price',
        'status',
        'read_by_superadmin',
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'read_by_superadmin' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(MarketplaceProduct::class, 'product_id');
    }
}


