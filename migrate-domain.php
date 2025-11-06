<?php
/**
 * Domain Migration Helper Script
 * 
 * This script helps migrate from tillmatepos.com to usetillmatepos.com
 * 
 * Usage: php migrate-domain.php
 * 
 * WARNING: Always backup your database before running this script!
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

echo "========================================\n";
echo "Domain Migration Helper Script\n";
echo "========================================\n\n";

// Configuration
$oldDomain = 'tillmatepos.com';
$newDomain = 'usetillmatepos.com';

echo "This script will help migrate from: {$oldDomain} → {$newDomain}\n";
echo "WARNING: Make sure you have backed up your database!\n\n";

// Step 1: Check current CENTRAL_DOMAIN
echo "Step 1: Checking current CENTRAL_DOMAIN configuration...\n";
$currentDomain = env('CENTRAL_DOMAIN');
echo "Current CENTRAL_DOMAIN: " . ($currentDomain ?: 'NOT SET') . "\n";

if ($currentDomain !== $newDomain) {
    echo "⚠️  WARNING: CENTRAL_DOMAIN in .env is not set to {$newDomain}\n";
    echo "   Please update .env file first:\n";
    echo "   CENTRAL_DOMAIN={$newDomain}\n\n";
} else {
    echo "✅ CENTRAL_DOMAIN is correctly set to {$newDomain}\n\n";
}

// Step 2: Check database connection
echo "Step 2: Checking database connection...\n";
try {
    DB::connection()->getPdo();
    echo "✅ Database connection successful\n\n";
} catch (\Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "   Please check your database configuration.\n\n";
    exit(1);
}

// Step 3: Count domains to migrate
echo "Step 3: Analyzing domains table...\n";
try {
    $oldDomainCount = DB::table('domains')
        ->where('domain', 'LIKE', "%{$oldDomain}")
        ->count();
    
    $newDomainCount = DB::table('domains')
        ->where('domain', 'LIKE', "%{$newDomain}")
        ->count();
    
    echo "Domains with {$oldDomain}: {$oldDomainCount}\n";
    echo "Domains with {$newDomain}: {$newDomainCount}\n\n";
    
    if ($oldDomainCount > 0) {
        echo "⚠️  Found {$oldDomainCount} domain(s) that need migration\n";
        echo "   Sample domains to migrate:\n";
        $sampleDomains = DB::table('domains')
            ->where('domain', 'LIKE', "%{$oldDomain}")
            ->limit(5)
            ->get(['id', 'domain', 'tenant_id']);
        
        foreach ($sampleDomains as $domain) {
            $newDomainName = str_replace($oldDomain, $newDomain, $domain->domain);
            echo "   - {$domain->domain} → {$newDomainName}\n";
        }
        echo "\n";
    } else {
        echo "✅ No domains found with {$oldDomain}\n\n";
    }
} catch (\Exception $e) {
    echo "❌ Error querying domains table: " . $e->getMessage() . "\n";
    echo "   Make sure you're connected to the landlord database.\n\n";
    exit(1);
}

// Step 4: Ask for confirmation
echo "========================================\n";
echo "MIGRATION OPTIONS\n";
echo "========================================\n\n";
echo "1. Preview changes (dry run - no database changes)\n";
echo "2. Migrate domains in database\n";
echo "3. Clear application cache\n";
echo "4. Exit\n\n";

$choice = readline("Enter your choice (1-4): ");

switch ($choice) {
    case '1':
        echo "\n--- PREVIEW MODE (No changes will be made) ---\n\n";
        if ($oldDomainCount > 0) {
            $domains = DB::table('domains')
                ->where('domain', 'LIKE', "%{$oldDomain}")
                ->get(['id', 'domain', 'tenant_id']);
            
            echo "Domains that would be updated:\n";
            foreach ($domains as $domain) {
                $newDomainName = str_replace($oldDomain, $newDomain, $domain->domain);
                echo "  ID: {$domain->id} | {$domain->domain} → {$newDomainName}\n";
            }
        } else {
            echo "No domains to migrate.\n";
        }
        break;
        
    case '2':
        if ($oldDomainCount == 0) {
            echo "\n✅ No domains to migrate.\n";
            break;
        }
        
        echo "\n⚠️  WARNING: This will update the database!\n";
        $confirm = readline("Type 'yes' to confirm: ");
        
        if ($confirm !== 'yes') {
            echo "Migration cancelled.\n";
            exit(0);
        }
        
        echo "\nMigrating domains...\n";
        try {
            $updated = DB::table('domains')
                ->where('domain', 'LIKE', "%{$oldDomain}")
                ->update([
                    'domain' => DB::raw("REPLACE(domain, '{$oldDomain}', '{$newDomain}')"),
                    'updated_at' => now()
                ]);
            
            echo "✅ Successfully updated {$updated} domain(s)\n";
            
            // Verify
            $remaining = DB::table('domains')
                ->where('domain', 'LIKE', "%{$oldDomain}")
                ->count();
            
            if ($remaining > 0) {
                echo "⚠️  Warning: {$remaining} domain(s) still contain {$oldDomain}\n";
            } else {
                echo "✅ All domains migrated successfully!\n";
            }
        } catch (\Exception $e) {
            echo "❌ Error updating domains: " . $e->getMessage() . "\n";
        }
        break;
        
    case '3':
        echo "\nClearing application cache...\n";
        try {
            Artisan::call('config:clear');
            echo "✅ Config cache cleared\n";
            
            Artisan::call('cache:clear');
            echo "✅ Application cache cleared\n";
            
            Artisan::call('route:clear');
            echo "✅ Route cache cleared\n";
            
            Artisan::call('view:clear');
            echo "✅ View cache cleared\n";
            
            echo "\n✅ All caches cleared successfully!\n";
        } catch (\Exception $e) {
            echo "❌ Error clearing cache: " . $e->getMessage() . "\n";
        }
        break;
        
    case '4':
        echo "\nExiting...\n";
        exit(0);
        
    default:
        echo "\nInvalid choice. Exiting...\n";
        exit(1);
}

echo "\n========================================\n";
echo "Migration helper completed.\n";
echo "========================================\n";
echo "\nNext steps:\n";
echo "1. Update DNS records\n";
echo "2. Update web server configuration\n";
echo "3. Install SSL certificates\n";
echo "4. Recreate subdomains in cPanel/Plesk\n";
echo "5. Test the application\n";
echo "\nSee DOMAIN_MIGRATION_GUIDE.md for detailed instructions.\n";

