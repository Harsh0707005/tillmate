# Digital Items Integration - Testing Guide

## Quick Start Testing

### 1. Access the Page

**URL**: `https://yourdomain.com/digital-items`

Or click **"Digital Items"** in the sidebar (between Products and Wallet)

### 2. Expected Behavior

#### First Load
- ✅ Page should load with "Digital Products" header
- ✅ Two tabs visible: "Gift Cards" and "Mobile Topups"
- ✅ Search bar and country dropdown present
- ✅ Gift cards displayed in a responsive grid
- ✅ Each card shows: image, name, category, and "Send" button

#### If PPN API Configured
- Gift cards will be fetched and displayed
- Country filter will be populated
- Pagination will work

#### If PPN API Not Configured
- Error message: "Unable to load digital items. Please try again later."
- This is expected and safe

## Testing Scenarios

### Scenario 1: Basic Navigation
```
1. Login to dashboard
2. Look for "Digital Items" in sidebar (should be between Products and Wallet)
3. Click "Digital Items"
4. Verify page loads successfully
5. Check browser console for errors (should be none)
```

**Expected Result**: Page loads with gift cards grid

---

### Scenario 2: Search Functionality
```
1. Go to Digital Items page
2. Type a search term in the search box (e.g., "Amazon")
3. Click "Search" button
4. Observe results
```

**Expected Result**: Only matching gift cards displayed

---

### Scenario 3: Country Filter
```
1. Go to Digital Items page
2. Click country dropdown
3. Select a country
4. Page reloads with filtered results
```

**Expected Result**: Only gift cards for selected country shown

---

### Scenario 4: Pagination
```
1. Go to Digital Items page
2. Scroll to bottom
3. Click "Next" button
4. Verify next page loads
5. Click "Previous" button
6. Verify previous page loads
```

**Expected Result**: Different gift cards on each page

---

### Scenario 5: Gift Card Modal
```
1. Go to Digital Items page
2. Click "Send" button on any gift card
3. Modal should open
4. Fill in recipient email
5. Select amount
6. Click "Send Gift Card"
```

**Expected Result**: Modal opens, form validates, alert shows (backend not yet connected)

---

### Scenario 6: Mobile Topups Tab
```
1. Go to Digital Items page
2. Click "Mobile Topups" tab
3. Observe message
```

**Expected Result**: "Mobile topups feature coming soon" message

---

### Scenario 7: Existing Functionality
```
1. Test all other dashboard pages:
   - Dashboard
   - Products
   - Wallet
   - PPN Portal
   - Sale
   - Purchase
   etc.
```

**Expected Result**: All pages work normally, no errors

---

## Verification Checklist

### Visual Checks
- [ ] Sidebar has "Digital Items" menu item
- [ ] Menu item appears between "Products" and "Wallet"
- [ ] Page has proper header and navigation
- [ ] Gift cards display in a grid layout
- [ ] Cards have hover effect (lift up slightly)
- [ ] Images load correctly (or show fallback icon)
- [ ] Search bar and dropdown are aligned properly
- [ ] Modal opens correctly when clicking "Send"
- [ ] Tabs switch properly

### Functional Checks
- [ ] Page loads without errors
- [ ] Search functionality works
- [ ] Country filter works
- [ ] Pagination works (if multiple pages)
- [ ] Modal form validation works
- [ ] Browser console shows no JavaScript errors
- [ ] Laravel logs show no PHP errors

### Existing Features Checks
- [ ] Dashboard main page works
- [ ] Products page works
- [ ] Wallet page works
- [ ] PPN Portal works
- [ ] All other menu items work
- [ ] User can still perform normal tasks

## Troubleshooting

### Problem: Page shows 404 error

**Solution**:
```bash
cd /home/tillmatepos/public_html
php artisan route:clear
php artisan cache:clear
```

---

### Problem: No gift cards showing

**Check**:
1. Are PPN API credentials configured in `.env`?
2. Check Laravel logs: `tail -f storage/logs/laravel.log`
3. Try clearing cache: `php artisan cache:clear`

---

### Problem: Sidebar menu item not visible

**Solution**:
```bash
cd /home/tillmatepos/public_html
php artisan view:clear
# Then refresh browser (hard refresh: Ctrl+Shift+R)
```

---

### Problem: CSS/Styling looks broken

**Check**:
1. Hard refresh browser (Ctrl+Shift+R)
2. Check browser console for CSS errors
3. Verify Bootstrap CSS is loading

---

### Problem: Modal doesn't open

**Check**:
1. Browser console for JavaScript errors
2. Ensure jQuery is loaded (already in dashboard)
3. Hard refresh browser

---

## Performance Testing

### Cache Verification
```bash
# Gift cards should be cached for 1 hour
# First load: Slower (fetches from API)
# Subsequent loads: Faster (uses cache)

# To test cache:
1. Load page (should take 1-2 seconds)
2. Clear cache: php artisan cache:clear
3. Load page again (should take 1-2 seconds)
4. Load page again immediately (should be instant)
```

### Load Testing
```bash
# Page should load in under 2 seconds
# If slower, check:
- PPN API response time
- Server resources
- Laravel logs for slow queries
```

## Browser Compatibility

Test in these browsers:
- [ ] Chrome/Edge (latest)
- [ ] Firefox (latest)
- [ ] Safari (if on Mac)
- [ ] Mobile browsers (Chrome/Safari)

## Mobile Responsiveness

Test on these screen sizes:
- [ ] Desktop (1920x1080)
- [ ] Laptop (1366x768)
- [ ] Tablet (768x1024)
- [ ] Mobile (375x667)

**Expected**: Layout should adapt to screen size

## Security Testing

### Authentication Check
```
1. Logout from dashboard
2. Try to access: https://yourdomain.com/digital-items
3. Should redirect to login page
```

**Expected**: Unauthenticated users cannot access

---

### CSRF Protection Check
```
1. Open browser console
2. Try to submit form without CSRF token
3. Should be rejected
```

**Expected**: Forms require valid CSRF token

---

## API Testing (If Configured)

### Test PPN API Connection
```bash
# Check if credentials are set
grep PPN_API .env

# Should see:
# DEV_PPN_API_USERNAME=...
# DEV_PPN_API_PASSWORD=...
```

### Test API Response
```php
// Test in tinker
php artisan tinker

$client = app(\App\Services\PpnApiClient::class);
$response = $client->listGiftcardSkus();
dd($response);

// Should return array with 'status' => 200 and 'data'
```

---

## Log Files to Monitor

### Laravel Application Log
```bash
tail -f /home/tillmatepos/public_html/storage/logs/laravel.log
```

Look for:
- "Digital Items Controller Error"
- "Failed to fetch gift cards"
- Any PHP errors

### Web Server Error Log
```bash
# Apache
tail -f /var/log/apache2/error.log

# Nginx
tail -f /var/log/nginx/error.log
```

---

## Success Criteria

### ✅ Integration is successful if:
1. Page loads without errors
2. Sidebar menu item appears correctly
3. Gift cards display (or error message if API not configured)
4. Search and filters work
5. Modal opens and validates
6. All existing dashboard features still work
7. No PHP/JavaScript errors in logs or console

### ⚠️ Known Limitations (Not Errors)
1. "Send" button only shows alert (wallet integration pending)
2. Mobile Topups shows "coming soon" message
3. No gift cards if PPN API not configured (expected)

---

## Next Steps After Testing

Once testing is complete:

### If Everything Works
1. ✅ Keep the integration
2. Plan wallet integration (Phase 2)
3. Plan mobile topups (Phase 3)

### If Issues Found
1. Check this guide's troubleshooting section
2. Check Laravel logs
3. Check browser console
4. If needed, revert using `DIGITAL_ITEMS_REVERT_INSTRUCTIONS.md`

### Future Enhancements
See `DIGITAL_ITEMS_INTEGRATION_SUMMARY.md` for:
- Gift card purchase flow
- Mobile topups implementation
- Transaction history
- Admin features

---

## Support

If you encounter issues not covered in this guide:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check browser console (F12)
3. Check the integration summary for architecture details
4. Check revert instructions if needed

---

**Good luck with testing! The integration is designed to be safe and easily revertable.**

