# POS Product Display Issues Analysis

## Issues Identified

### 1. Featured Products Not Showing Up

**Root Cause:**
Products are filtered by multiple conditions in the `getProducts` method (`app/Http/Controllers/SaleController.php`, lines 1822-1889):

1. **Featured Flag**: `products.featured = true` (line 1840)
2. **Active Status**: `products.is_active = true` (lines 1846, 1853)
3. **Warehouse Match**: `product_warehouse.warehouse_id = $warehouse_id` (lines 1847, 1854)
4. **Stock Quantity** (if `without_stock` config is 'no'): `product_warehouse.qty > 0` (line 1848)

**Products won't show in Featured if:**
- ❌ `featured` field is not set to `true` in the database
- ❌ Product is inactive (`is_active = false`)
- ❌ Product is not assigned to the selected warehouse
- ❌ Product has 0 stock quantity AND `without_stock` setting is 'no'

### 2. Category Shows "X items" but No Products When Opened

**Root Cause:**
There's a **mismatch between the product count displayed and the actual filtering logic**:

**Product Count Display (Line 1667 in SaleController.php):**
```php
$lims_category_list = Cache::remember('category_list_with_count', 60*60*24*30, function () {
    return Category::where('is_active',true)->withCount('product')->get();
});
```
This counts **ALL products** in the category, regardless of:
- Active/inactive status
- Warehouse assignment
- Stock quantity

**Actual Product Filtering (Lines 1844-1856 in SaleController.php):**
When clicking a category, products are filtered by:
1. ✅ Category match (line 1829-1830)
2. ✅ `products.is_active = true` (lines 1846, 1853)
3. ✅ `product_warehouse.warehouse_id = $warehouse_id` (lines 1847, 1854)
4. ✅ `product_warehouse.qty > 0` (if `without_stock` is 'no') (line 1848)

**Result:** The count includes products that won't actually be displayed, causing the "X items" but empty list issue.

## Code Locations

### Frontend (pos.blade.php):
- **Featured Products Loading**: Lines 5691, 5813
- **Category Products Loading**: Lines 5755, 9530
- **Category Count Display**: Line 9500
- **Product Population**: Lines 6268-6299 (`populateProduct` function)

### Backend (SaleController.php):
- **Product Filtering Logic**: Lines 1822-1889 (`getProducts` method)
- **Category List with Count**: Line 1667

## Recommended Fixes

### Fix 1: Update Category Product Count to Match Filtering Logic

The category count should use the same filtering conditions as the actual product query. Update the category list query in `SaleController.php` to count products that would actually be displayed:

```php
// Current (line 1667):
$lims_category_list = Cache::remember('category_list_with_count', 60*60*24*30, function () {
    return Category::where('is_active',true)->withCount('product')->get();
});

// Should be:
$lims_category_list = Cache::remember('category_list_with_count_' . $warehouse_id, 60*60*24*30, function () use ($warehouse_id) {
    return Category::where('is_active', true)
        ->withCount(['product' => function($query) use ($warehouse_id) {
            $query->where('products.is_active', true)
                  ->join('product_warehouse', 'products.id', '=', 'product_warehouse.product_id')
                  ->where('product_warehouse.warehouse_id', $warehouse_id);
            if(config('without_stock') == 'no') {
                $query->where('product_warehouse.qty', '>', 0);
            }
        }])
        ->get();
});
```

**Note:** This requires passing `$warehouse_id` to the cache key and query, and may need to be adjusted based on how the POS page loads the warehouse.

### Fix 2: Verify Featured Products Configuration

Check the database to ensure products have:
- `featured = 1` (or `true`)
- `is_active = 1` (or `true`)
- Proper warehouse assignment in `product_warehouse` table
- Stock quantity > 0 (if `without_stock` setting is 'no')

### Fix 3: Add Debugging/Logging

Add logging to the `getProducts` method to see what's being filtered:

```php
// After line 1856, before line 1858:
\Log::info('Product Query Results', [
    'warehouse_id' => $warehouse_id,
    'key' => $key,
    'cat_or_brand_id' => $cat_or_brand_id,
    'count' => $query->count(),
    'without_stock' => config('without_stock')
]);
```

## Quick Checks

1. **Check `without_stock` setting**: Look in `general_settings` table for the `without_stock` value
2. **Check warehouse assignments**: Verify products are in `product_warehouse` table for the selected warehouse
3. **Check featured flag**: Query products where `featured = 1` to see which ones should appear
4. **Check active status**: Ensure products have `is_active = 1`
5. **Check stock quantities**: If `without_stock = 'no'`, products need `qty > 0` in `product_warehouse`

## Database Queries to Diagnose

```sql
-- Check featured products that should appear
SELECT p.id, p.name, p.featured, p.is_active, pw.warehouse_id, pw.qty
FROM products p
JOIN product_warehouse pw ON p.id = pw.product_id
WHERE p.featured = 1 
  AND p.is_active = 1
  AND pw.warehouse_id = [YOUR_WAREHOUSE_ID]
  AND (pw.qty > 0 OR [CHECK_WITHOUT_STOCK_SETTING]);

-- Check category product counts vs actual available
SELECT c.id, c.name, 
       COUNT(DISTINCT p.id) as total_products,
       COUNT(DISTINCT CASE WHEN p.is_active = 1 AND pw.warehouse_id = [YOUR_WAREHOUSE_ID] AND pw.qty > 0 THEN p.id END) as available_products
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
LEFT JOIN product_warehouse pw ON p.id = pw.product_id
WHERE c.is_active = 1
GROUP BY c.id, c.name;
```

## Fix: Product Missing in POS (e.g. RIBTEST) – Not in `product_warehouse`

**Cause:** POS (featured, search, category) only lists products that have at least one row in `product_warehouse` for the selected warehouse. If a product was created with “initial stock” for only one warehouse, it was only linked to that warehouse, so it does not appear when the POS uses a different warehouse.

**Code fix (done):** In `ProductController::store()`, new products are now always linked to **all** active warehouses (using `firstOrCreate` so existing rows from initial stock are kept). Only batch products are excluded.

**Fix existing products (e.g. RIBTEST):**

1. **Artisan (multi-tenant):** Link all products to all warehouses for a tenant:
   ```bash
   php artisan products:link-warehouses freshvalu
   ```
   Use your actual tenant id if different.

2. **SQL (one-off for product id 120 or any product):** Insert missing `product_warehouse` rows so the product appears in every warehouse (qty 0 where not already present). Run in your DB (e.g. `tillmatepos_freshvalu`):
   ```sql
   -- See which warehouses exist and which already have RIBTEST (product_id 120)
   SELECT w.id AS warehouse_id, w.name, pw.qty
   FROM warehouses w
   LEFT JOIN product_warehouse pw ON pw.warehouse_id = w.id AND pw.product_id = 120 AND pw.variant_id IS NULL AND pw.product_batch_id IS NULL
   WHERE w.is_active = 1;

   -- Insert missing links for product 120 (RIBTEST) with qty 0
   INSERT INTO product_warehouse (product_id, warehouse_id, qty, variant_id, product_batch_id)
   SELECT 120, w.id, 0, NULL, NULL
   FROM warehouses w
   WHERE w.is_active = 1
   AND NOT EXISTS (
     SELECT 1 FROM product_warehouse pw
     WHERE pw.product_id = 120 AND pw.warehouse_id = w.id AND pw.variant_id IS NULL AND pw.product_batch_id IS NULL
   );
   ```
   Replace `120` with another product id if needed.

After running either option, refresh POS; the product should show in featured and search (for the selected warehouse). If `without_stock` is `'no'`, the product will only show in warehouses where `product_warehouse.qty > 0` unless you also set/update qty.



