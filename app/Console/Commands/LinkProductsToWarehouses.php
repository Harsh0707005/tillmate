<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Product_Warehouse;
use App\Models\landlord\Tenant;
use Stancl\Tenancy\Facades\Tenancy;
use DB;

class LinkProductsToWarehouses extends Command
{
    use \App\Traits\CacheForget;

    protected $signature = 'products:link-warehouses {tenant? : The tenant ID (e.g., wizrepair)}';

    protected $description = 'Link all products to warehouses so they appear in POS';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $tenantId = $this->argument('tenant');
        
        if (!$tenantId) {
            $this->error('Please provide a tenant ID. Usage: php artisan products:link-warehouses {tenant_id}');
            $this->info('Example: php artisan products:link-warehouses wizrepair');
            return 1;
        }
        
        // Find and initialize tenant
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            $this->error("Tenant '{$tenantId}' not found!");
            return 1;
        }
        
        // Initialize tenancy
        tenancy()->initialize($tenant);
        
        $this->info("Linking products to warehouses for tenant: {$tenantId}...");
        
        $warehouse_ids = Warehouse::where('is_active', true)->pluck('id');
        
        if ($warehouse_ids->isEmpty()) {
            $this->error('No active warehouses found!');
            return 1;
        }
        
        $this->info('Found ' . $warehouse_ids->count() . ' active warehouse(s)');
        
        // Get all active products
        $products = Product::where('is_active', true)->get();
        $this->info('Found ' . $products->count() . ' active product(s)');
        
        $linkedCount = 0;
        $skippedCount = 0;
        
        foreach ($products as $product) {
            // Check if product has variants
            $hasVariants = $product->is_variant;
            
            if ($hasVariants) {
                // For variant products, check if variants are linked
                $variants = DB::table('product_variants')
                    ->where('product_id', $product->id)
                    ->pluck('variant_id');
                
                $allVariantsLinked = true;
                foreach ($variants as $variant_id) {
                    foreach ($warehouse_ids as $warehouse_id) {
                        $exists = Product_Warehouse::where([
                            'product_id' => $product->id,
                            'variant_id' => $variant_id,
                            'warehouse_id' => $warehouse_id
                        ])->exists();
                        
                        if (!$exists) {
                            Product_Warehouse::firstOrCreate([
                                'product_id' => $product->id,
                                'variant_id' => $variant_id,
                                'warehouse_id' => $warehouse_id,
                                'qty' => 0,
                            ]);
                            $linkedCount++;
                        }
                    }
                }
            } else {
                // For non-variant products, check if linked to warehouses and sync quantities
                $existingQtyTotal = Product_Warehouse::where('product_id', $product->id)
                    ->whereNull('variant_id')
                    ->whereNull('product_batch_id')
                    ->sum('qty');
                $productQty = (float) ($product->qty ?? 0);
                $firstLinkCreatedForProduct = false;

                foreach ($warehouse_ids as $warehouse_id) {
                    $existing = Product_Warehouse::where([
                        'product_id' => $product->id,
                        'warehouse_id' => $warehouse_id
                    ])
                    ->whereNull('variant_id')
                    ->whereNull('product_batch_id')
                    ->first();

                    if (!$existing) {
                        // First new link for this product: assign product's qty so it appears in POS
                        $qtyToSet = 0;
                        if (!$firstLinkCreatedForProduct && $productQty > 0 && $existingQtyTotal <= 0) {
                            $qtyToSet = $productQty;
                            $firstLinkCreatedForProduct = true;
                        }
                        Product_Warehouse::create([
                            'product_id' => $product->id,
                            'warehouse_id' => $warehouse_id,
                            'qty' => $qtyToSet,
                        ]);
                        $linkedCount++;
                    } else {
                        $skippedCount++;
                    }
                }

                // If product already had links: update quantity to match product's current qty (first warehouse gets all, rest 0)
                $links = Product_Warehouse::where('product_id', $product->id)
                    ->whereNull('variant_id')
                    ->whereNull('product_batch_id')
                    ->orderBy('warehouse_id')
                    ->get();
                if ($links->isNotEmpty()) {
                    foreach ($links as $index => $link) {
                        $link->qty = $index === 0 ? $productQty : 0;
                        $link->save();
                    }
                }
            }
        }

        // Clear product caches
        $this->cacheForget('product_list');
        $this->cacheForget('product_list_with_variant');

        $this->info("✓ Linked {$linkedCount} product-warehouse relationship(s) (with quantities where applicable)");
        if ($skippedCount > 0) {
            $this->info("✓ Skipped {$skippedCount} already linked relationship(s)");
        }
        $this->info('Done! Products should now appear in POS.');
        
        return 0;
    }
}

