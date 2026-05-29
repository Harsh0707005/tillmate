<?php

namespace App\Support;

use App\Models\Roles;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashierAccess
{
    public static function isPosOnlyCashier(?User $user = null): bool
    {
        $user = $user ?? Auth::user();
        if (!$user || !$user->role_id) {
            return false;
        }

        $role = Roles::find($user->role_id);
        if (!$role || !$role->is_active) {
            return false;
        }

        return strcasecmp(trim((string) $role->name), 'Cashier') === 0;
    }

    public static function posUrl(): string
    {
        return url('/pos');
    }

    public static function isAllowedRequest(Request $request): bool
    {
        $path = trim($request->path(), '/');

        if ($path === '' || $path === 'dashboard') {
            return false;
        }

        if ($path === 'pos' || str_starts_with($path, 'pos/')) {
            return true;
        }

        $routeName = $request->route()?->getName() ?? '';
        if ($routeName !== '' && in_array($routeName, self::allowedRouteNames(), true)) {
            return true;
        }

        foreach (self::allowedPathPatterns() as $pattern) {
            if (fnmatch($pattern, $path)) {
                return true;
            }
        }

        if ($request->isMethod('POST') && $path === 'sales') {
            return true;
        }

        if (preg_match('#^sales/\d+$#', $path) && in_array($request->method(), ['PUT', 'PATCH', 'DELETE'], true)) {
            return true;
        }

        return false;
    }

    /**
     * @return list<string>
     */
    public static function allowedRouteNames(): array
    {
        return [
            'sale.pos',
            'logout',
            'session',
            'sale.getproduct',
            'sale.getcustomergroup',
            'product_sale.search',
            'sale.search',
            'customer.store',
            'sale.add-payment',
            'sale.get-payment',
            'sale.update-payment',
            'sale.delete-payment',
            'sale.sendmail',
            'sale.sendsms',
            'sale.wappnotification',
            'sale.invoice',
            'sales.printLastReciept',
            'sales.convert-usd-to-jmd',
            'sales.search_products',
            'cashRegister.index',
            'cashRegister.checkAvailability',
            'cashRegister.store',
            'cashRegister.close',
            'notifications.index',
            'notifications.store',
            'database.count',
            'powertranz.create',
            'powertranz.status',
            'stripe.create_transaction',
            'stripe.transaction_status',
            'ppn.giftcards',
            'ppn.topups',
            'ppn.sims',
            'ppn.topup',
            'ppn.giftcard',
            'ppn.topup.submit',
            'digital-items.purchase-gift-card',
            'digital-items.topups-send',
            'digital-items.customers-search',
            'digital-items.customer-groups',
            'digital-items.customers-create',
            'digital-items.wallet-balance',
        ];
    }

    /**
     * @return list<string>
     */
    public static function allowedPathPatterns(): array
    {
        return [
            'logout',
            'session-renew',
            'pos',
            'pos/*',
            'sales/getproduct/*',
            'sales/getproducts/*',
            'sales/getcustomergroup/*',
            'sales/lims_product_search',
            'sales/lims_sale_search',
            'sales/search-products',
            'sales/recent-sale',
            'sales/recent-draft',
            'sales/add_payment',
            'sales/getpayment/*',
            'sales/updatepayment',
            'sales/deletepayment',
            'sales/sendmail',
            'sales/sendsms',
            'sales/whatsapp-notification',
            'sales/gen_invoice/*',
            'sales/print-last-reciept',
            'sales/today-sale',
            'sales/today-profit/*',
            'sales/get-sale/*',
            'sales/product_sale/*',
            'sales/get_gift_card',
            'sales/check-discount',
            'sales/convert-usd-to-jmd',
            'sales/*/create',
            'customer/lims_customer_search',
            'customers/customer-data',
            'biller/lims_biller_search',
            'cash-register',
            'cash-register/*',
            'notifications',
            'notifications/*',
            'check-batch-availability/*',
            'create-powertranz-transaction',
            'powertranz-transaction-status/*',
            'database-count',
            'create-stripe-transaction',
            'stripe-transaction-status/*',
            'ppn/giftcards',
            'ppn/topups',
            'ppn/sims',
            'ppn/topup',
            'ppn/giftcard',
            'ppn/topup/submit',
            'digital-items/purchase-gift-card',
            'digital-items/topups-send',
            'digital-items/customers/search',
            'digital-items/customer-groups',
            'digital-items/customers/create',
            'digital-items/wallet-balance',
            'logo/*',
            'images/*',
            'beep/*',
        ];
    }
}
