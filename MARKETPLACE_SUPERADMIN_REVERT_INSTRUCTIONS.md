# Marketplace Superadmin Integration - Revert Instructions

This document provides step-by-step instructions to revert the Marketplace Superadmin CRUD integration.

## Overview

The following components were added to integrate marketplace categories, subcategories, and products management into the superadmin portal:

## Quick Revert (Automated)

Run these commands from the project root:

```bash
# 1. Roll back migrations
php artisan migrate:rollback --step=3

# 2. Delete model files
rm -f app/Models/MarketplaceCategory.php
rm -f app/Models/MarketplaceSubcategory.php
rm -f app/Models/MarketplaceProduct.php

# 3. Delete controller files
rm -f app/Http/Controllers/landlord/MarketplaceCategoryController.php
rm -f app/Http/Controllers/landlord/MarketplaceSubcategoryController.php
rm -f app/Http/Controllers/landlord/MarketplaceProductController.php

# 4. Delete view files
rm -rf resources/views/landlord/marketplace

# 5. Clear application cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## Manual Revert

### 1. Database Changes

**Migrations to Remove:**
- `database/migrations/2025_11_17_024214_create_marketplace_categories_table.php`
- `database/migrations/2025_11_17_024253_create_marketplace_subcategories_table.php`
- `database/migrations/2025_11_17_024254_create_marketplace_products_table.php`

**To rollback:**
```bash
php artisan migrate:rollback --step=3
```

Then delete the migration files:
```bash
rm database/migrations/2025_11_17_024214_create_marketplace_categories_table.php
rm database/migrations/2025_11_17_024253_create_marketplace_subcategories_table.php
rm database/migrations/2025_11_17_024254_create_marketplace_products_table.php
```

### 2. Model Files

**Files to Delete:**
- `app/Models/MarketplaceCategory.php`
- `app/Models/MarketplaceSubcategory.php`
- `app/Models/MarketplaceProduct.php`

```bash
rm app/Models/MarketplaceCategory.php
rm app/Models/MarketplaceSubcategory.php
rm app/Models/MarketplaceProduct.php
```

### 3. Controller Files

**Files to Delete:**
- `app/Http/Controllers/landlord/MarketplaceCategoryController.php`
- `app/Http/Controllers/landlord/MarketplaceSubcategoryController.php`
- `app/Http/Controllers/landlord/MarketplaceProductController.php`

```bash
rm app/Http/Controllers/landlord/MarketplaceCategoryController.php
rm app/Http/Controllers/landlord/MarketplaceSubcategoryController.php
rm app/Http/Controllers/landlord/MarketplaceProductController.php
```

### 4. View Files

**Directory to Delete:**
- `resources/views/landlord/marketplace/` (entire directory)

```bash
rm -rf resources/views/landlord/marketplace
```

### 5. Routes

**File:** `routes/web.php`

**Remove these lines** (approximately lines 144-168):

```php
    // Marketplace Management routes
    Route::controller(landlord\MarketplaceCategoryController::class)->group(function () {
        Route::get('marketplace/categories', 'index')->name('superadmin.marketplace.categories.index');
        Route::get('marketplace/categories/all', 'getAll')->name('superadmin.marketplace.categories.all');
        Route::post('marketplace/categories', 'store')->name('superadmin.marketplace.categories.store');
        Route::get('marketplace/categories/{id}', 'show')->name('superadmin.marketplace.categories.show');
        Route::put('marketplace/categories/{id}', 'update')->name('superadmin.marketplace.categories.update');
        Route::delete('marketplace/categories/{id}', 'destroy')->name('superadmin.marketplace.categories.destroy');
    });
    Route::controller(landlord\MarketplaceSubcategoryController::class)->group(function () {
        Route::get('marketplace/subcategories', 'index')->name('superadmin.marketplace.subcategories.index');
        Route::get('marketplace/subcategories/by-category/{categoryId}', 'getByCategory')->name('superadmin.marketplace.subcategories.by-category');
        Route::post('marketplace/subcategories', 'store')->name('superadmin.marketplace.subcategories.store');
        Route::get('marketplace/subcategories/{id}', 'show')->name('superadmin.marketplace.subcategories.show');
        Route::put('marketplace/subcategories/{id}', 'update')->name('superadmin.marketplace.subcategories.update');
        Route::delete('marketplace/subcategories/{id}', 'destroy')->name('superadmin.marketplace.subcategories.destroy');
    });
    Route::controller(landlord\MarketplaceProductController::class)->group(function () {
        Route::get('marketplace/products', 'index')->name('superadmin.marketplace.products.index');
        Route::get('marketplace/products/all', 'getAll')->name('superadmin.marketplace.products.all');
        Route::post('marketplace/products', 'store')->name('superadmin.marketplace.products.store');
        Route::get('marketplace/products/{id}', 'show')->name('superadmin.marketplace.products.show');
        Route::put('marketplace/products/{id}', 'update')->name('superadmin.marketplace.products.update');
        Route::delete('marketplace/products/{id}', 'destroy')->name('superadmin.marketplace.products.destroy');
    });
```

### 6. Sidebar Navigation

**File:** `resources/views/landlord/layout/main.blade.php`

**Remove these lines** (approximately lines 152-158):

```php
            <li><a href="#marketplace" aria-expanded="false" data-toggle="collapse"> <i class="dripicons-store"></i><span>Marketplace</span><span></a>
                <ul id="marketplace" class="collapse list-unstyled ">
                    <li id="marketplace-categories-menu"><a href="{{route('superadmin.marketplace.categories.index')}}">Categories</a></li>
                    <li id="marketplace-subcategories-menu"><a href="{{route('superadmin.marketplace.subcategories.index')}}">Subcategories</a></li>
                    <li id="marketplace-products-menu"><a href="{{route('superadmin.marketplace.products.index')}}">Products</a></li>
                </ul>
            </li>
```

### 7. Clear Cache

After making all changes, clear the application cache:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## Verification

After reverting, verify that:

1. The marketplace tables no longer exist in the database:
   ```bash
   php artisan tinker
   # Then run:
   Schema::hasTable('marketplace_categories')  // Should return false
   Schema::hasTable('marketplace_subcategories')  // Should return false
   Schema::hasTable('marketplace_products')  // Should return false
   ```

2. The superadmin sidebar no longer shows the "Marketplace" menu item

3. Accessing marketplace routes returns 404:
   - `/superadmin/marketplace/categories`
   - `/superadmin/marketplace/subcategories`
   - `/superadmin/marketplace/products`

4. No errors appear in the logs

## Summary of Changes

### Files Added:
- 3 Migration files
- 3 Model files
- 3 Controller files
- 3 View files (in new directory)
- This revert documentation file

### Files Modified:
- `routes/web.php` (added marketplace routes)
- `resources/views/landlord/layout/main.blade.php` (added sidebar links)

### Database Changes:
- Created 3 new tables (can be dropped)

## Notes

- This integration is completely independent of the existing tenant inventory system
- Reverting will not affect any existing functionality
- All marketplace data will be lost when migrations are rolled back
- No backup is needed as this is a new feature addition

---

**Created:** 2025-11-17  
**Integration Type:** Superadmin Marketplace CRUD Management  
**Impact:** Low (isolated feature, no dependencies on existing systems)

