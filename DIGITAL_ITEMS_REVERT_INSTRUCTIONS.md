# Digital Items Integration - Revert Instructions

This document explains how to revert the Digital Items integration if needed.

## Changes Made

The following files were **ADDED** (safe to delete):
1. `/app/Http/Controllers/DigitalItemsController.php` - New controller for digital items
2. `/app/Services/GiftCardPurchaseService.php` - New service for gift card purchases
3. `/app/Mail/GiftCardPurchase.php` - New mailable for email notifications
4. `/resources/views/backend/digital_items/index.blade.php` - New view for digital items page
5. `/resources/views/backend/mail/gift_card_purchase.blade.php` - New email template

The following files were **MODIFIED** (need manual revert):
1. `/resources/views/backend/layout/sidebar.blade.php` - Added menu item
2. `/routes/tenant.php` - Added routes

## How to Revert

### Option 1: Quick Revert (Remove Everything)

Run these commands to completely remove the integration:

```bash
# Delete new files
rm -f /home/tillmatepos/public_html/app/Http/Controllers/DigitalItemsController.php
rm -f /home/tillmatepos/public_html/app/Services/GiftCardPurchaseService.php
rm -f /home/tillmatepos/public_html/app/Mail/GiftCardPurchase.php
rm -f /home/tillmatepos/public_html/resources/views/backend/mail/gift_card_purchase.blade.php
rm -rf /home/tillmatepos/public_html/resources/views/backend/digital_items/

# Delete documentation (optional)
rm -f /home/tillmatepos/public_html/*DIGITAL*.md
rm -f /home/tillmatepos/public_html/*EMAIL*.md
rm -f /home/tillmatepos/public_html/*WALLET*.md
rm -f /home/tillmatepos/public_html/*COMPLETE*.txt
rm -f /home/tillmatepos/public_html/QUICK_START_GUIDE.md
rm -f /home/tillmatepos/public_html/README_DIGITAL_ITEMS.md

# The modified files need manual editing (see Option 2)
```

### Option 2: Manual Revert (Recommended)

#### 1. Revert sidebar.blade.php

**File**: `/resources/views/backend/layout/sidebar.blade.php`

**Find this line (around line 168):**
```php
<li><a href="{{ route('digital-items.index') }}"> <i class="dripicons-cart"></i><span>Digital Items</span></a></li>
```

**Delete that line entirely.**

#### 2. Revert tenant.php

**File**: `/routes/tenant.php`

**Find these lines (around line 135-140):**
```php
// Digital Items routes
Route::get('digital-items', [\App\Http\Controllers\DigitalItemsController::class, 'index'])->name('digital-items.index');
Route::get('digital-items/gift-cards', [\App\Http\Controllers\DigitalItemsController::class, 'getGiftCards'])->name('digital-items.gift-cards');
Route::get('digital-items/countries', [\App\Http\Controllers\DigitalItemsController::class, 'getCountries'])->name('digital-items.countries');
Route::post('digital-items/purchase-gift-card', [\App\Http\Controllers\DigitalItemsController::class, 'purchaseGiftCard'])->name('digital-items.purchase-gift-card');
Route::get('digital-items/wallet-balance', [\App\Http\Controllers\DigitalItemsController::class, 'getWalletBalance'])->name('digital-items.wallet-balance');

```

**Delete those 7 lines entirely (including comments and blank line).**

#### 3. Clear Laravel cache

```bash
cd /home/tillmatepos/public_html
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### Option 3: Keep Files but Disable (Temporary)

If you want to keep the files but just disable access:

1. Comment out the menu item in `sidebar.blade.php`:
```php
{{-- <li><a href="{{ route('digital-items.index') }}"> <i class="dripicons-cart"></i><span>Digital Items</span></a></li> --}}
```

2. Comment out the routes in `tenant.php`:
```php
// Digital Items routes (DISABLED)
// Route::get('digital-items', [\App\Http\Controllers\DigitalItemsController::class, 'index'])->name('digital-items.index');
// Route::get('digital-items/gift-cards', [\App\Http\Controllers\DigitalItemsController::class, 'getGiftCards'])->name('digital-items.gift-cards');
// Route::get('digital-items/countries', [\App\Http\Controllers\DigitalItemsController::class, 'getCountries'])->name('digital-items.countries');
```

## Verification

After reverting:
1. Visit your dashboard
2. The "Digital Items" menu item should be gone
3. Accessing `/digital-items` should return 404
4. All other functionality should work normally

## Backup Locations

Original file backups (if created):
- Check for `.bak` files in the same directories

## Support

If you encounter any issues during revert:
1. Check Laravel logs: `/storage/logs/laravel.log`
2. Clear all caches as shown above
3. Restart your web server if needed

---
**Note**: This integration was designed to be easily revertable without affecting existing functionality.

