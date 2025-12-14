<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketplaceDistributor extends Model
{
    use HasFactory;
    
    /**
     * Use landlord connection so distributors are global across tenants.
     */
    protected $connection = 'saleprosaas_landlord';
    
    protected $fillable = [
        'name',
        'image',
        'description',
        'contact_email',
        'contact_phone',
        'website',
        'is_active',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    /**
     * Get the products for the distributor.
     */
    public function products()
    {
        return $this->hasMany(MarketplaceProduct::class, 'distributor_id');
    }
    
    /**
     * Scope a query to only include active distributors.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
