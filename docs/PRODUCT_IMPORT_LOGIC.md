# Product Import Logic – Complete Flow & Table Usage

This document describes the full flow for importing products into the Tillmate POS tenant database via SQL, including all tables used and how they interact so products appear correctly in the Backend Product List and POS.

---

## 1. Overview

Products in Tillmate POS are stored across several related tables. A product is only usable (visible in POS, stock reports, etc.) when:

1. A row exists in `products`
2. At least one row exists in `product_warehouse` for each active warehouse where the product should appear

The Backend Product List uses `products` and aggregated data from `product_warehouse`. The POS uses `products` joined with `product_warehouse` and filtered by warehouse. **Without `product_warehouse` rows, products do not appear in POS.**

---

## 2. Tables Involved

### 2.1 `units`

| Column          | Type   | Purpose                          |
|-----------------|--------|----------------------------------|
| id              | int    | Primary key                      |
| unit_code       | string | Short code (e.g. `pc`)           |
| unit_name       | string | Display name (e.g. `Piece`)      |
| base_unit       | int    | NULL for base units              |
| operator        | string | For conversions (e.g. `*`)       |
| operation_value | double | Conversion factor                |
| is_active       | bool   | Whether unit is active           |

**Role:** Every product must have a unit. Typically use `pc` / `Piece` for screen/device imports.

---

### 2.2 `categories`

| Column     | Type   | Purpose                     |
|------------|--------|-----------------------------|
| id         | int    | Primary key                 |
| name       | string | Category name               |
| parent_id  | int    | NULL for top-level          |
| is_active  | bool   | Whether category is active  |

**Role:** Products are grouped by category. Backend and POS both use category for filtering.

---

### 2.3 `warehouses`

| Column     | Type   | Purpose                     |
|------------|--------|-----------------------------|
| id         | int    | Primary key                 |
| name       | string | Warehouse name              |
| is_active  | bool   | Whether warehouse is active |

**Role:** Stock is tracked per warehouse. POS uses the warehouse selected in POS settings.

---

### 2.4 `products`

| Column           | Type   | Purpose                                      |
|------------------|--------|----------------------------------------------|
| id               | int    | Primary key                                  |
| name             | string | Display name                                 |
| code             | string | Unique identifier (SKU)                      |
| type             | string | `standard`, `combo`, `digital`, `service`    |
| barcode_symbology| string | Usually `C128`                               |
| brand_id         | int    | NULL if no brand                             |
| category_id      | int    | FK to `categories`                           |
| unit_id          | int    | FK to `units`                                |
| purchase_unit_id | int    | Usually same as `unit_id`                    |
| sale_unit_id     | int    | Usually same as `unit_id`                    |
| cost             | double | Cost price                                   |
| price            | double | Sale price                                   |
| qty              | double | Total qty (sum across warehouses, legacy)    |
| alert_quantity   | double | Low-stock alert threshold                    |
| tax_id           | int    | NULL for no tax                              |
| tax_method       | int    | 1 = Exclusive, 0 = Inclusive                 |
| image            | string | Image filename                               |
| is_active        | bool   | Must be 1 for product to appear              |
| created_at       | timestamp |                                          |
| updated_at       | timestamp |                                          |

**Role:** Main product record. All screens and reports read from here for name, code, price, cost, category, unit, etc.

---

### 2.5 `product_warehouse`

| Column          | Type   | Purpose                                      |
|-----------------|--------|----------------------------------------------|
| id              | int    | Primary key                                  |
| product_id      | int    | FK to `products.id`                          |
| warehouse_id    | int    | FK to `warehouses.id`                        |
| qty             | double | Stock quantity in this warehouse             |
| variant_id      | int    | NULL for non-variant products                |
| product_batch_id| int    | NULL for non-batch products                  |
| price           | double | Optional warehouse-specific price            |
| created_at      | timestamp |                                         |
| updated_at      | timestamp |                                         |

**Role:** Links products to warehouses and holds per-warehouse stock. This is the **critical** table for POS visibility.

- Backend Product List uses `products.qty` or aggregations from `product_warehouse`
- POS uses `products` **joined** with `product_warehouse` filtered by the selected warehouse
- Without a `product_warehouse` row for the active POS warehouse, the product does not appear in POS

---

## 3. Data Flow Diagram

```
┌─────────────┐     ┌──────────────────┐     ┌─────────────────────┐
│   units     │     │    categories    │     │     warehouses      │
│  (pc, etc)  │     │ (Samsung Screens,│     │  (Main Store, etc)  │
│             │     │  iPhone Screens) │     │                     │
└──────┬──────┘     └────────┬─────────┘     └──────────┬──────────┘
       │                     │                          │
       │  unit_id            │ category_id              │ warehouse_id
       │  purchase_unit_id   │                          │
       │  sale_unit_id       │                          │
       ▼                     ▼                          │
┌─────────────────────────────────────────┐             │
│              products                    │             │
│  (name, code, price, cost, qty, ...)    │◄────────────┘
└──────────────────────┬──────────────────┘    product_id
                       │
                       │ product_id
                       ▼
┌─────────────────────────────────────────┐
│           product_warehouse              │
│  (product_id, warehouse_id, qty)        │  ← Required for POS
└─────────────────────────────────────────┘
```

---

## 4. Import Logic – Step by Step

### Step 1: Ensure Unit Exists

Create the `pc` (Piece) unit if it does not exist, then store its `id` in a variable:

```sql
INSERT INTO units (unit_code, unit_name, base_unit, operator, operation_value, is_active, created_at, updated_at)
SELECT 'pc', 'Piece', NULL, '*', 1, 1, NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM units WHERE unit_code = 'pc' LIMIT 1);
SET @unit_id = (SELECT id FROM units WHERE unit_code = 'pc' LIMIT 1);
```

---

### Step 2: Ensure Category Exists

Create the category if it does not exist, then store its `id`:

```sql
INSERT INTO categories (name, parent_id, is_active, created_at, updated_at)
SELECT 'Your Category Name', NULL, 1, NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Your Category Name' LIMIT 1);
SET @cat_id = (SELECT id FROM categories WHERE name = 'Your Category Name' LIMIT 1);
```

---

### Step 3: Insert Products

Insert one or more rows into `products` using `@unit_id` and `@cat_id`:

```sql
INSERT INTO products (name, code, type, barcode_symbology, brand_id, category_id, unit_id, purchase_unit_id, sale_unit_id, cost, price, qty, alert_quantity, tax_id, tax_method, image, is_active, created_at, updated_at) VALUES
('Product Name', 'UNIQUECODE', 'standard', 'C128', NULL, @cat_id, @unit_id, @unit_id, @unit_id, 100, 100, 23, 0, NULL, 1, 'zummXD2dvAtI.png', 1, NOW(), NOW()),
...
```

Rules:

- `code` must be unique across products.
- `qty` is the total quantity (usually sum across warehouses).
- `is_active = 1` so the product appears in lists and POS.

---

### Step 4: Link Products to Warehouses (Required for POS)

Insert rows into `product_warehouse` for each product and each active warehouse:

```sql
INSERT INTO product_warehouse (product_id, warehouse_id, qty, variant_id, product_batch_id, created_at, updated_at)
SELECT p.id, w.id, p.qty, NULL, NULL, NOW(), NOW()
FROM products p
CROSS JOIN warehouses w
WHERE w.is_active = 1
  AND p.code IN ('CODE1','CODE2',...)
  AND NOT EXISTS (
    SELECT 1 FROM product_warehouse pw
    WHERE pw.product_id = p.id AND pw.warehouse_id = w.id
      AND pw.variant_id IS NULL AND pw.product_batch_id IS NULL
  );
```

Important points:

- Create one `product_warehouse` row per product per active warehouse.
- For non-variant, non-batch products: `variant_id = NULL`, `product_batch_id = NULL`.
- `qty` can come from `products.qty` or a fixed value.
- The `NOT EXISTS` clause avoids duplicate links.

---

## 5. POS Visibility Rules

Products appear in POS only when:

1. `products.is_active = 1`
2. A `product_warehouse` row exists for the product and the warehouse selected in POS settings
3. If `general_settings.without_stock = 'no'`, then `product_warehouse.qty > 0` for that warehouse

So:

- Always create `product_warehouse` rows for all active warehouses.
- Use a non-zero `qty` when `without_stock = 'no'` and you want the product shown in POS.

---

## 6. Full SQL Script Structure

```
1. USE <tenant_database>;
2. INSERT units (if not exists) → SET @unit_id
3. INSERT categories (if not exists) → SET @cat_id
4. INSERT products (one or more rows)
5. INSERT product_warehouse (for all new products × all active warehouses)
```

---

## 7. Usage

### Run against tenant database

```bash
mysql -u USER -p tillmatepos_wizrepair < import_samsung_screens.sql
```

Or from within MySQL:

```sql
USE tillmatepos_wizrepair;
SOURCE /path/to/import_samsung_screens.sql;
```

### Clear caches (recommended after import)

```bash
php artisan cache:clear
php artisan config:clear
```

---

## 8. Handling Duplicates in Source Data

When the source has multiple identical rows (same product):

- Create **one** product and set `products.qty` to the total quantity.
- Create `product_warehouse` rows with that same total (or distribute across warehouses as needed).

Example: 3× Samsung S21 128GB Black → one product with `qty = 3` and matching `product_warehouse` rows.

---

## 9. Code Naming Conventions

- Short, alphanumeric codes: `A02SUS`, `IP16`, `IPAD-B`
- Remove spaces and special characters.
- Avoid duplicates: add suffixes if needed (e.g. `IP12-G-64-85`, `IP12-G-128-85`).

---

## 10. Troubleshooting

| Issue                         | Cause                              | Fix                                                       |
|------------------------------|------------------------------------|-----------------------------------------------------------|
| Product not in POS           | No `product_warehouse` row         | Add rows for product × active warehouses                  |
| Product not in POS (stock)   | `without_stock='no'` and qty = 0   | Set `product_warehouse.qty > 0` for the POS warehouse     |
| Duplicate code error         | `code` already exists              | Use unique codes per product                              |
| Category empty in POS        | No products with warehouse link    | Ensure `product_warehouse` exists and qty > 0 if needed   |

---

## 11. Reference – Application Code

- Product creation: `app/Http/Controllers/ProductController.php` (store method)
- POS product loading: `app/Http/Controllers/SaleController.php` (getProducts)
- API product list: `app/Http/Controllers/Api/ProductController.php` (joins `product_warehouse`)

---

## 12. New POS CSV Import (Separate from legacy import)

A new dedicated importer has been added and does **not** replace the existing product CSV import flow.

- Route: `POST importproduct-pos`
- Controller method: `ProductController::importProductPos`
- UI: Product list page now has an additional button **Import POS CSV**
- Sample file: `public/sample_file/sample_products_pos.csv`

### 12.1 Why this import exists

The legacy import is kept unchanged for backward compatibility. The new POS import focuses on:

1. Covering a broader set of `products` table fields
2. Explicitly handling warehouse stock mapping (`product_warehouse`)
3. Making imported products immediately usable/visible in POS

### 12.2 Required columns

The new CSV requires:

- `name`
- `code`
- `type`
- `category`
- `unit_code`
- `cost`
- `price`

### 12.3 Supported optional columns

- `image`
- `brand`
- `wholesale_price`
- `qty`
- `alert_quantity`
- `tax_name` (must already exist in `taxes`)
- `tax_method` (`1` exclusive, `0` inclusive)
- `barcode_symbology` (default `C128`)
- `promotion` (`1/0`, `yes/no`, `true/false`)
- `promotion_price`
- `starting_date`, `last_date` (any strtotime-compatible date)
- `product_details`
- `featured`, `is_active`
- `slug`
- `daily_sale_objective`
- `warranty`, `guarantee`, `warranty_type`, `guarantee_type`

### 12.4 POS visibility behavior

For each imported product, the new importer:

1. Creates/updates the `products` row
2. Ensures `product_warehouse` rows exist for **all active warehouses**
3. Writes the same `qty` value to `product_warehouse` for all active warehouses
4. Sets `products.qty` to sum of warehouse quantities

This ensures the product is linked to warehouses used by POS and can be shown there under normal POS stock rules.

### 12.5 Tenant schema compatibility

Tenant databases can be on different migration levels.  
The POS importer now checks actual `products` table columns and only writes fields that exist in that tenant schema.

- If a CSV includes a non-existent column (for example `short_description`), the importer ignores it.
- Core required product fields still apply and must be valid.
