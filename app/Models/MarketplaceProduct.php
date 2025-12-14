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
        'units_per_pack',
        'unit_size_value',
        'unit_size_unit',
        'total_pack_weight_gml',
        'source_currency',
        'source_product_id',
        'source_product_url',
        'image_url_alt1',
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'unit_size_value' => 'decimal:2',
        'total_pack_weight_gml' => 'decimal:2',
        'units_per_pack' => 'integer',
    ];
    
    /**
     * Accessor for product_name (alias for name)
     */
    public function getProductNameAttribute()
    {
        return $this->name;
    }
    
    /**
     * Mutator for product_name (alias for name)
     */
    public function setProductNameAttribute($value)
    {
        $this->attributes['name'] = $value;
    }
    
    /**
     * Accessor for source_price (alias for price)
     */
    public function getSourcePriceAttribute()
    {
        return $this->price;
    }
    
    /**
     * Mutator for source_price (alias for price)
     */
    public function setSourcePriceAttribute($value)
    {
        $this->attributes['price'] = $value;
    }
    
    /**
     * Accessor for image_url_main (alias for image)
     */
    public function getImageUrlMainAttribute()
    {
        return $this->image;
    }
    
    /**
     * Mutator for image_url_main (alias for image)
     */
    public function setImageUrlMainAttribute($value)
    {
        $this->attributes['image'] = $value;
    }
    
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
