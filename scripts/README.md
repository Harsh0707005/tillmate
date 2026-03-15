# Marketplace Product Import Scripts

## Import Products from CSV

**Script:** `import_marketplace_products.php`

**Usage:**
```bash
php scripts/import_marketplace_products.php /path/to/products.csv
```

**CSV Structure:**
The CSV file must have the following headers (case-insensitive):
- `source_product_id` (required)
- `source_product_url`
- `category_lvl_1` (required) - Will be created as Category
- `category_lvl_2` (required) - Will be created as Subcategory
- `category_path_raw` (ignored)
- `product_name_raw` (required)
- `brand` - Will be created if doesn't exist
- `units_per_pack`
- `unit_size_value`
- `unit_size_unit`
- `total_pack_weight_gml`
- `source_price` (required)
- `source_currency`
- `image_url_main` (required)
- `image_url_alt1`

**What the script does:**
1. Reads the CSV file
2. Creates unique categories from `category_lvl_1`
3. Creates unique subcategories from `category_lvl_2` (linked to their parent category)
4. Creates unique brands from `brand` column
5. Imports products and associates them with categories, subcategories, and brands
6. Skips duplicate products (based on `source_product_id`)
7. Creates log files for tracking

**Output:**
- Creates `import_log_YYYYMMDDHHMMSS.txt` with import summary
- Creates `import_product_ids_YYYYMMDDHHMMSS.txt` with product IDs (for revert)

## Revert/Delete Imported Products

**Script:** `revert_marketplace_import.php`

**Usage:**

Delete products from a specific import:
```bash
php scripts/revert_marketplace_import.php --file=scripts/import_product_ids_20251215123456.txt
```

Delete ALL products with source_product_id (all imported products):
```bash
php scripts/revert_marketplace_import.php --all
```

Dry run (see what would be deleted without deleting):
```bash
php scripts/revert_marketplace_import.php --file=scripts/import_product_ids_20251215123456.txt --dry-run
php scripts/revert_marketplace_import.php --all --dry-run
```

**Safety:**
- Script will ask for confirmation before deleting
- Use `--dry-run` to preview what will be deleted
- Product IDs file from import script ensures precise deletion

## Notes

- Both scripts require Laravel to be bootstrapped (they include the bootstrap code)
- Scripts use the `saleprosaas_landlord` database connection
- Duplicate products (same `source_product_id`) are skipped during import
- Categories, subcategories, and brands are created only if they don't exist
- All operations are wrapped in database transactions for safety

---

## SSL renewal (usetillmate.com + dynamic subdomains)

Nginx uses cPanel SSL paths: `usetillmate.com` (main) and `*.usetillmate.com` (wildcard for tenant subdomains).

### 1. Renew main domain only (already done)

```bash
sudo certbot certonly --manual --preferred-challenges dns -d usetillmate.com
# Add TXT record _acme-challenge.usetillmate.com, then press Enter
sudo ./scripts/install_ssl_to_cpanel.sh /etc/letsencrypt/live/usetillmate.com-0001 main
```

### 2. Renew main + wildcard (covers dynamic subdomains)

One cert for `usetillmate.com` and `*.usetillmate.com`:

```bash
sudo certbot certonly --manual --preferred-challenges dns -d usetillmate.com -d "*.usetillmate.com"
```

When prompted, add **one** DNS TXT record:

- **Name:** `_acme-challenge.usetillmate.com`
- **Value:** (the value certbot prints)

After the certificate is issued, install it to both cPanel paths and reload nginx:

```bash
# Cert is usually saved as usetillmate.com-0002 when you already have 0001
sudo ./scripts/install_ssl_to_cpanel.sh /etc/letsencrypt/live/usetillmate.com-0002 both
```

To install only to the wildcard path (e.g. you already installed main with 0001):

```bash
sudo ./scripts/install_ssl_to_cpanel.sh /etc/letsencrypt/live/usetillmate.com-0002 wildcard
```

### Script usage

```bash
sudo ./scripts/install_ssl_to_cpanel.sh <cert-dir> [main|wildcard|both]
```

- **main** – only `/var/cpanel/ssl/apache_tls/usetillmate.com`
- **wildcard** – only `/var/cpanel/ssl/apache_tls/*.usetillmate.com`
- **both** – both (default)

Manual certs do not auto-renew; repeat the certbot command before expiry (e.g. every ~80 days).
