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
     * The accessors to append to the model's array form.
     */
    protected $appends = ['image_url'];
    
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
    
    /**
     * Get the full image URL.
     * If image is a URL (starts with http://, https://, or //), return as is.
     * Otherwise, assume it's a local filename and return the full path.
     * Uses main domain URL (not tenant subdomain) since marketplace images are landlord resources.
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        // Check if it's already a full URL
        if (strpos($this->image, 'http://') === 0 || 
            strpos($this->image, 'https://') === 0 || 
            strpos($this->image, '//') === 0) {
            return $this->image;
        }
        
        // It's a local file, construct URL using main domain (not tenant subdomain)
        // Marketplace images are landlord resources, so they should be accessed from main domain
        $centralDomain = env('CENTRAL_DOMAIN', 'usetillmate.com');
        // Always use https for production, or detect from APP_URL
        $appUrl = config('app.url', 'https://' . $centralDomain);
        $scheme = (strpos($appUrl, 'https://') === 0) ? 'https' : 'http';
        $baseUrl = $scheme . '://' . $centralDomain;
        return $baseUrl . '/images/category/' . $this->image;
    }
}
