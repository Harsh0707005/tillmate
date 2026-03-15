# Delete All Products and Categories - Database Analysis

## Database Structure Analysis

### Main Tables
- **`products`** - Main products table
  - Has `category_id` foreign key to `categories`
  - Has `brand_id`, `unit_id`, `tax_id` foreign keys (but these won't be deleted)
  
- **`categories`** - Main categories table
  - Has `parent_id` self-reference (parent category)
  - Products reference categories via `category_id`

### Related Tables (with `product_id` foreign key)

These tables store relationships between products and other entities:

1. **`product_sales`** - Links products to sales transactions
   - Columns: `sale_id`, `product_id`, `qty`, `net_unit_price`, `discount`, `tax`, `total`
   - May also have: `variant_id`, `product_batch_id`, `return_qty`, `imei_number`

2. **`product_warehouse`** - Links products to warehouses (inventory)
   - Columns: `product_id`, `warehouse_id`, `qty`, `price`
   - May also have: `variant_id`, `product_batch_id`, `imei_number`

3. **`product_variants`** - Links products to variant options
   - Columns: `product_id`, `variant_id`, `item_code`, `additional_price`, `qty`

4. **`product_purchases`** - Links products to purchase orders
   - Columns: `purchase_id`, `product_id`, `qty`, `net_unit_cost`, `discount`, `tax`, `total`
   - May also have: `variant_id`, `product_batch_id`

5. **`product_returns`** - Links products to return transactions
   - Columns: `return_id`, `product_id`
   - May also have: `variant_id`, `product_batch_id`, `imei_number`

6. **`product_quotation`** - Links products to quotations
   - Columns: `quotation_id`, `product_id`
   - May also have: `variant_id`, `product_batch_id`

7. **`product_adjustments`** - Links products to stock adjustments
   - Columns: `adjustment_id`, `product_id`
   - May also have: `variant_id`

8. **`product_transfer`** - Links products to warehouse transfers
   - Columns: `transfer_id`, `product_id`
   - May also have: `variant_id`, `product_batch_id`, `imei_number`

9. **`product_batches`** - Product batch tracking
   - Columns: `product_id`, `batch_no`, `expired_date`, `qty`

10. **`purchase_product_return`** - Links products to purchase returns
    - Columns: `purchase_return_id`, `product_id`
    - May also have: `variant_id`, `product_batch_id`

11. **`packing_slip_products`** - Links products to packing slips
    - Columns: `packing_slip_id`, `product_id`
    - May also have: `variant_id`

12. **`stock_counts`** - Stock count records (may have product_id)
    - Check if this table has `product_id` column

## MySQL Commands

### Option 1: Simple Delete (No Transaction)
```bash
mysql -u your_username -p your_database_name < delete_all_products_and_categories.sql
```

### Option 2: Safe Delete (With Transaction)
```bash
mysql -u your_username -p your_database_name < delete_all_products_and_categories_safe.sql
```

### Option 3: Manual Execution
1. Connect to MySQL:
   ```bash
   mysql -u your_username -p your_database_name
   ```

2. Run the SQL commands from the file, or copy-paste them

3. For the safe version, review results and then:
   - If OK: `COMMIT;`
   - If error: `ROLLBACK;`

## Important Notes

⚠️ **WARNING**: This will permanently delete:
- ALL products
- ALL categories
- ALL related records in junction tables
- This action CANNOT be undone without a backup!

### Before Running:
1. ✅ **BACKUP YOUR DATABASE FIRST!**
   ```bash
   mysqldump -u your_username -p your_database_name > backup_before_delete.sql
   ```

2. ✅ Verify you're connected to the correct database
3. ✅ Check if you have any foreign key constraints that might cause issues
4. ✅ Consider if you want to keep any products/categories (modify the DELETE statements)

### After Running:
- Verify deletion with the verification queries in the SQL file
- Check that no orphaned records remain
- If using transactions, commit only after verification

## Foreign Key Considerations

Laravel migrations in this project typically don't define explicit foreign key constraints with CASCADE DELETE. The script:
- Temporarily disables foreign key checks (`SET FOREIGN_KEY_CHECKS = 0`)
- Deletes related records first
- Deletes main records
- Re-enables foreign key checks

This approach ensures deletion works even if foreign keys aren't properly configured.

## Verification Queries

After running the deletion, verify with:

```sql
-- Check remaining products
SELECT COUNT(*) as remaining_products FROM products;

-- Check remaining categories  
SELECT COUNT(*) as remaining_categories FROM categories;

-- Check remaining product_sales
SELECT COUNT(*) as remaining_product_sales FROM product_sales;

-- Check remaining product_warehouse
SELECT COUNT(*) as remaining_product_warehouse FROM product_warehouse;
```

All should return 0 if deletion was successful.


