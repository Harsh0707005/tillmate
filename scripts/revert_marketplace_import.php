#!/usr/bin/env php
<?php

/**
 * Standalone script to revert/delete products imported from CSV
 * 
 * Usage: 
 *   php scripts/revert_marketplace_import.php --file=scripts/import_product_ids_20251215123456.txt
 *   php scripts/revert_marketplace_import.php --all
 *   php scripts/revert_marketplace_import.php --file=scripts/import_product_ids_20251215123456.txt --dry-run
 */

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\MarketplaceProduct;
use Illuminate\Support\Facades\DB;

// Parse command line arguments
$options = [
    'file' => null,
    'all' => false,
    'dry-run' => false,
];

for ($i = 1; $i < $argc; $i++) {
    if (strpos($argv[$i], '--file=') === 0) {
        $options['file'] = substr($argv[$i], 7);
    } elseif ($argv[$i] === '--all') {
        $options['all'] = true;
    } elseif ($argv[$i] === '--dry-run') {
        $options['dry-run'] = true;
    }
}

echo "========================================\n";
echo "Marketplace Product Revert Script\n";
echo "========================================\n";
echo "Started at: " . date('Y-m-d H:i:s') . "\n\n";

try {
    if ($options['file']) {
        // Delete products from a specific import file
        if (!file_exists($options['file'])) {
            echo "ERROR: Product IDs file not found: {$options['file']}\n";
            exit(1);
        }

        $productIds = array_filter(array_map('trim', file($options['file'])));
        $productIds = array_filter($productIds, function($id) {
            return !empty($id) && is_numeric($id);
        });

        if (empty($productIds)) {
            echo "No valid product IDs found in file.\n";
            exit(0);
        }

        $count = count($productIds);

        if ($options['dry-run']) {
            echo "DRY RUN MODE\n";
            echo "Would delete {$count} products from file: {$options['file']}\n\n";
            
            $samples = MarketplaceProduct::whereIn('id', array_slice($productIds, 0, 10))
                ->select('id', 'name', 'source_product_id')
                ->get();
            
            echo "Sample products that would be deleted:\n";
            foreach ($samples as $product) {
                echo "  - ID: {$product->id}, Name: {$product->name}, Source ID: {$product->source_product_id}\n";
            }
            if ($count > 10) {
                echo "  ... and " . ($count - 10) . " more products\n";
            }
            exit(0);
        }

        echo "WARNING: This will delete {$count} products!\n";
        echo "This action cannot be undone!\n";
        echo "Type 'yes' to confirm: ";
        $handle = fopen("php://stdin", "r");
        $line = fgets($handle);
        fclose($handle);
        
        if (trim($line) !== 'yes') {
            echo "Operation cancelled.\n";
            exit(0);
        }

        echo "\nDeleting products...\n";
        $deleted = MarketplaceProduct::whereIn('id', $productIds)->delete();
        echo "Deleted {$deleted} products.\n";
        
    } elseif ($options['all']) {
        // Find all products that have source_product_id (likely imported)
        $query = MarketplaceProduct::whereNotNull('source_product_id');
        $count = $query->count();
        
        if ($count === 0) {
            echo "No products with source_product_id found to delete.\n";
            exit(0);
        }

        if ($options['dry-run']) {
            echo "DRY RUN MODE\n";
            echo "Would delete {$count} products with source_product_id set\n\n";
            
            // Show sample products
            $samples = $query->select('id', 'name', 'source_product_id', 'created_at')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            echo "Sample products that would be deleted:\n";
            foreach ($samples as $product) {
                echo "  - ID: {$product->id}, Name: {$product->name}, Source ID: {$product->source_product_id}\n";
            }
            if ($count > 10) {
                echo "  ... and " . ($count - 10) . " more products\n";
            }
            exit(0);
        }

        echo "WARNING: This will delete ALL {$count} products with source_product_id set!\n";
        echo "This action cannot be undone!\n";
        echo "Type 'yes' to confirm: ";
        $handle = fopen("php://stdin", "r");
        $line = fgets($handle);
        fclose($handle);
        
        if (trim($line) !== 'yes') {
            echo "Operation cancelled.\n";
            exit(0);
        }

        echo "\nDeleting all products with source_product_id...\n";
        $deleted = $query->delete();
        echo "Deleted {$deleted} products.\n";
        
    } else {
        echo "Usage:\n";
        echo "  php scripts/revert_marketplace_import.php --file=<product_ids_file>\n";
        echo "  php scripts/revert_marketplace_import.php --all\n";
        echo "  php scripts/revert_marketplace_import.php --file=<product_ids_file> --dry-run\n";
        echo "\n";
        echo "Examples:\n";
        echo "  php scripts/revert_marketplace_import.php --file=scripts/import_product_ids_20251215123456.txt\n";
        echo "  php scripts/revert_marketplace_import.php --all\n";
        echo "\n";
        echo "Note: The import script creates a product IDs file that can be used\n";
        echo "with --file option to revert a specific import.\n";
        exit(1);
    }

    echo "\n========================================\n";
    echo "Revert completed at: " . date('Y-m-d H:i:s') . "\n";
    echo "========================================\n";

    exit(0);
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
