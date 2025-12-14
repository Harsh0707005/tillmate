<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketplaceProduct extends Model
{
    use HasFactory;
    
    /**
     * Use landlord connection so products are global across tenants.
     */
    protected $connection = 'saleprosaas_landlord';
    
    protected $fillable = [
        'name',
        'image',
        'description',
        'price',
        'category_id',
        'subcategory_id',
        'brand_id',
        'distributor_id',
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
    ];
    
    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(MarketplaceCategory::class, 'category_id');
    }
    
    /**
     * Get the subcategory that owns the product.
     */
    public function subcategory()
    {
        return $this->belongsTo(MarketplaceSubcategory::class, 'subcategory_id');
    }
    
    /**
     * Get the brand that owns the product.
     */
    public function brand()
    {
        return $this->belongsTo(MarketplaceBrand::class, 'brand_id');
    }
    
    /**
     * Get the distributor that owns the product.
     */
    public function distributor()
    {
        return $this->belongsTo(MarketplaceDistributor::class, 'distributor_id');
    }
}
