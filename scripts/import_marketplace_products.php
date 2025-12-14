#!/usr/bin/env php
<?php

/**
 * Standalone script to import products from CSV into marketplace
 * 
 * Usage: php scripts/import_marketplace_products.php path/to/products.csv
 * 
 * CSV Structure:
 * source_product_id, source_product_url, category_lvl_1, category_lvl_2, 
 * category_path_raw, product_name_raw, brand, units_per_pack, unit_size_value,
 * unit_size_unit, total_pack_weight_gml, source_price, source_currency,
 * image_url_main, image_url_alt1
 */

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\MarketplaceBrand;
use App\Models\MarketplaceCategory;
use App\Models\MarketplaceProduct;
use App\Models\MarketplaceSubcategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

// Get CSV file path from command line argument
if ($argc < 2) {
    echo "Usage: php scripts/import_marketplace_products.php <csv_file_path>\n";
    echo "Example: php scripts/import_marketplace_products.php /path/to/products.csv\n";
    exit(1);
}

$csvFile = $argv[1];

if (!file_exists($csvFile)) {
    echo "ERROR: CSV file not found: {$csvFile}\n";
    exit(1);
}

echo "========================================\n";
echo "Marketplace Product Import Script\n";
echo "========================================\n";
echo "CSV File: {$csvFile}\n";
echo "Started at: " . date('Y-m-d H:i:s') . "\n\n";

// Generate unique batch ID for this import
$batchId = 'IMPORT-' . date('YmdHis') . '-' . Str::random(8);
echo "Import Batch ID: {$batchId}\n\n";

try {
    $handle = fopen($csvFile, 'r');
    if ($handle === false) {
        echo "ERROR: Failed to open CSV file\n";
        exit(1);
    }

    // Read header row
    $headers = fgetcsv($handle);
    if ($headers === false) {
        echo "ERROR: Failed to read CSV headers\n";
        fclose($handle);
        exit(1);
    }

    // Normalize headers (trim and lowercase)
    $headers = array_map(function($h) {
        return trim(strtolower($h));
    }, $headers);

    // Validate required headers
    $requiredHeaders = [
        'source_product_id',
        'source_product_url',
        'category_lvl_1',
        'category_lvl_2',
        'product_name_raw',
        'brand',
        'units_per_pack',
        'unit_size_value',
        'unit_size_unit',
        'total_pack_weight_gml',
        'source_price',
        'source_currency',
        'image_url_main',
        'image_url_alt1'
    ];

    $missingHeaders = [];
    foreach ($requiredHeaders as $required) {
        if (!in_array($required, $headers)) {
            $missingHeaders[] = $required;
        }
    }

    if (!empty($missingHeaders)) {
        echo "ERROR: Missing required headers: " . implode(', ', $missingHeaders) . "\n";
        fclose($handle);
        exit(1);
    }

    // Track unique brands, categories, and subcategories
    $brandsMap = [];
    $categoriesMap = [];
    $subcategoriesMap = [];
    
    $rowCount = 0;
    $successCount = 0;
    $errorCount = 0;
    $skippedCount = 0;
    $errors = [];
    $importedProductIds = []; // Track imported product IDs for revert

    echo "Processing CSV file...\n";

    DB::connection('saleprosaas_landlord')->beginTransaction();

    try {
        while (($row = fgetcsv($handle)) !== false) {
            $rowCount++;

            if (count($row) < count($headers)) {
                $errors[] = "Row {$rowCount}: Insufficient columns";
                $errorCount++;
                continue;
            }

            // Map row data to headers
            $data = array_combine($headers, $row);
            
            // Skip empty rows
            if (empty($data['product_name_raw']) || empty($data['source_product_id'])) {
                $skippedCount++;
                continue;
            }

            try {
                // Process Category (category_lvl_1)
                $categoryName = trim($data['category_lvl_1']);
                if (empty($categoryName)) {
                    $errors[] = "Row {$rowCount}: Missing category_lvl_1";
                    $errorCount++;
                    continue;
                }

                if (!isset($categoriesMap[$categoryName])) {
                    $category = MarketplaceCategory::firstOrCreate(
                        ['name' => $categoryName],
                        ['image' => null]
                    );
                    $categoriesMap[$categoryName] = $category->id;
                    echo "  [INFO] Created category: {$categoryName}\n";
                }
                $categoryId = $categoriesMap[$categoryName];

                // Process Subcategory (category_lvl_2)
                $subcategoryName = trim($data['category_lvl_2']);
                if (empty($subcategoryName)) {
                    $errors[] = "Row {$rowCount}: Missing category_lvl_2";
                    $errorCount++;
                    continue;
                }

                $subcategoryKey = "{$categoryId}_{$subcategoryName}";
                if (!isset($subcategoriesMap[$subcategoryKey])) {
                    $subcategory = MarketplaceSubcategory::firstOrCreate(
                        [
                            'name' => $subcategoryName,
                            'category_id' => $categoryId
                        ],
                        ['image' => null]
                    );
                    $subcategoriesMap[$subcategoryKey] = $subcategory->id;
                    echo "  [INFO] Created subcategory: {$subcategoryName} (under {$categoryName})\n";
                }
                $subcategoryId = $subcategoriesMap[$subcategoryKey];

                // Process Brand
                $brandName = trim($data['brand']);
                $brandId = null;
                if (!empty($brandName)) {
                    if (!isset($brandsMap[$brandName])) {
                        $brand = MarketplaceBrand::firstOrCreate(
                            ['name' => $brandName],
                            [
                                'image' => null,
                                'description' => null,
                                'is_active' => true
                            ]
                        );
                        $brandsMap[$brandName] = $brand->id;
                        echo "  [INFO] Created brand: {$brandName}\n";
                    }
                    $brandId = $brandsMap[$brandName];
                }

                // Check if product already exists by source_product_id
                $existingProduct = MarketplaceProduct::where('source_product_id', trim($data['source_product_id']))->first();
                
                if ($existingProduct) {
                    echo "  [SKIP] Row {$rowCount}: Product already exists (source_product_id: {$data['source_product_id']})\n";
                    $skippedCount++;
                    continue;
                }

                // Create product
                $product = MarketplaceProduct::create([
                    'name' => trim($data['product_name_raw']),
                    'image' => !empty($data['image_url_main']) ? trim($data['image_url_main']) : null,
                    'description' => trim($data['product_name_raw']), // Use product name as description
                    'price' => !empty($data['source_price']) ? (float) $data['source_price'] : 0,
                    'category_id' => $categoryId,
                    'subcategory_id' => $subcategoryId,
                    'brand_id' => $brandId,
                    'distributor_id' => null,
                    'units_per_pack' => !empty($data['units_per_pack']) ? (int) $data['units_per_pack'] : null,
                    'unit_size_value' => !empty($data['unit_size_value']) ? (float) $data['unit_size_value'] : null,
                    'unit_size_unit' => !empty($data['unit_size_unit']) ? trim($data['unit_size_unit']) : null,
                    'total_pack_weight_gml' => !empty($data['total_pack_weight_gml']) ? (float) $data['total_pack_weight_gml'] : null,
                    'source_currency' => !empty($data['source_currency']) ? trim($data['source_currency']) : 'USD',
                    'source_product_id' => trim($data['source_product_id']),
                    'source_product_url' => !empty($data['source_product_url']) ? trim($data['source_product_url']) : null,
                    'image_url_alt1' => !empty($data['image_url_alt1']) ? trim($data['image_url_alt1']) : null,
                ]);

                $successCount++;
                $importedProductIds[] = $product->id;
                
                // Progress indicator every 100 products
                if ($successCount % 100 === 0) {
                    echo "  [PROGRESS] Imported {$successCount} products...\n";
                }
            } catch (\Exception $e) {
                $errorCount++;
                $errors[] = "Row {$rowCount}: " . $e->getMessage();
                echo "  [ERROR] Row {$rowCount}: " . $e->getMessage() . "\n";
                Log::error("Product import error on row {$rowCount}", [
                    'error' => $e->getMessage(),
                    'data' => $data
                ]);
            }
        }

        DB::connection('saleprosaas_landlord')->commit();

        echo "\n========================================\n";
        echo "Import Summary\n";
        echo "========================================\n";
        echo "Total rows processed: {$rowCount}\n";
        echo "Products imported: {$successCount}\n";
        echo "Products skipped (duplicates/empty): {$skippedCount}\n";
        echo "Errors: {$errorCount}\n";
        echo "Import Batch ID: {$batchId}\n";
        echo "Completed at: " . date('Y-m-d H:i:s') . "\n";

        if (!empty($errors)) {
            echo "\n========================================\n";
            echo "Errors (showing first 20):\n";
            echo "========================================\n";
            foreach (array_slice($errors, 0, 20) as $error) {
                echo "  - {$error}\n";
            }
            if (count($errors) > 20) {
                echo "  ... and " . (count($errors) - 20) . " more errors\n";
            }
        }

        echo "\n========================================\n";
        echo "Summary by Type:\n";
        echo "========================================\n";
        echo "Categories created: " . count($categoriesMap) . "\n";
        echo "Subcategories created: " . count($subcategoriesMap) . "\n";
        echo "Brands created: " . count($brandsMap) . "\n";
        echo "\n";

        // Save batch info and product IDs to a log file for revert
        $logFile = __DIR__ . '/import_log_' . date('YmdHis') . '.txt';
        $productIdsFile = __DIR__ . '/import_product_ids_' . date('YmdHis') . '.txt';
        
        file_put_contents($logFile, "Import Batch ID: {$batchId}\n");
        file_put_contents($logFile, "CSV File: {$csvFile}\n", FILE_APPEND);
        file_put_contents($logFile, "Products Imported: {$successCount}\n", FILE_APPEND);
        file_put_contents($logFile, "Date: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);
        file_put_contents($logFile, "Product IDs File: {$productIdsFile}\n", FILE_APPEND);
        
        // Save product IDs (one per line) for revert script
        file_put_contents($productIdsFile, implode("\n", $importedProductIds));
        
        echo "Import log saved to: {$logFile}\n";
        echo "Product IDs saved to: {$productIdsFile}\n";
        echo "Use this file with revert script: php scripts/revert_marketplace_import.php --file={$productIdsFile}\n";

        exit(0);
    } catch (\Exception $e) {
        DB::connection('saleprosaas_landlord')->rollBack();
        echo "\nERROR: Import failed: " . $e->getMessage() . "\n";
        echo "Transaction rolled back.\n";
        Log::error("Product import failed", [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        exit(1);
    } finally {
        fclose($handle);
    }
} catch (\Exception $e) {
    echo "FATAL ERROR: " . $e->getMessage() . "\n";
    Log::error("Product import fatal error", [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
    exit(1);
}
