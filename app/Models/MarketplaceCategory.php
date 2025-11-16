<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketplaceCategory extends Model
{
    use HasFactory;
    
    /**
     * Use landlord connection so categories/products are global across tenants.
     */
    protected $connection = 'saleprosaas_landlord';
    
    protected $fillable = [
        'name',
        'image',
    ];
    
    /**
     * Get the subcategories for the category.
     */
    public function subcategories()
    {
        return $this->hasMany(MarketplaceSubcategory::class, 'category_id');
    }
    
    /**
     * Get the products for the category.
     */
    public function products()
    {
        return $this->hasMany(MarketplaceProduct::class, 'category_id');
    }
}
