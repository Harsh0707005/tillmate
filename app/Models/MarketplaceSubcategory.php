<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketplaceSubcategory extends Model
{
    use HasFactory;
    
    /**
     * Use landlord connection so categories/products are global across tenants.
     */
    protected $connection = 'saleprosaas_landlord';
    
    protected $fillable = [
        'name',
        'image',
        'category_id',
    ];
    
    /**
     * Get the category that owns the subcategory.
     */
    public function category()
    {
        return $this->belongsTo(MarketplaceCategory::class, 'category_id');
    }
    
    /**
     * Get the products for the subcategory.
     */
    public function products()
    {
        return $this->hasMany(MarketplaceProduct::class, 'subcategory_id');
    }
}
