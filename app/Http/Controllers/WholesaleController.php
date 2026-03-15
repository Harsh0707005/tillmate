<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceProduct;
use App\Models\MarketplaceCategory;
use App\Models\MarketplaceBrand;
use App\Models\MarketplaceDistributor;
use App\Models\MarketplaceOrder;
use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use App\Models\Purchase;
use App\Models\ProductPurchase;
use App\Models\Payment;
use App\Models\Warehouse;
use App\Models\Currency;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WholesaleController extends Controller
{
    /**
     * Show wholesale product catalog for merchants.
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'categories'); // 'categories', 'brands', or 'distributors'
        $search = $request->get('search');
        
        // Fetch categories with product counts
        $categoriesQuery = MarketplaceCategory::withCount('products');
        
        if ($search) {
            $like = '%' . $search . '%';
            $categoriesQuery->where('name', 'like', $like);
        }
        
        $categories = $categoriesQuery->get()->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'image' => $category->image_url, // Use image_url accessor for proper URL resolution
                'items_count' => $category->products_count,
            ];
        });
        
        // Fetch brands with product counts using proper relationship
        $brandsQuery = MarketplaceBrand::withCount('products')
            ->where('is_active', true);
        
        if ($search) {
            $like = '%' . $search . '%';
            $brandsQuery->where('name', 'like', $like);
        }
        
        $brands = $brandsQuery->get()->map(function ($brand) {
            return [
                'id' => $brand->id,
                'name' => $brand->name,
                'image' => $brand->image_url, // Use image_url accessor for proper URL resolution
                'items_count' => $brand->products_count,
            ];
        })->filter(function ($brand) {
            return $brand['items_count'] > 0; // Only show brands with marketplace products
        })->values();

        // Fetch distributors with product counts using proper relationship
        $distributorsQuery = MarketplaceDistributor::withCount('products')
            ->where('is_active', true);
        
        if ($search) {
            $like = '%' . $search . '%';
            $distributorsQuery->where('name', 'like', $like);
        }
        
        $distributors = $distributorsQuery->get()->map(function ($distributor) {
            return [
                'id' => $distributor->id,
                'name' => $distributor->name,
                'image' => $distributor->image_url, // Use image_url accessor for proper URL resolution
                'items_count' => $distributor->products_count,
            ];
        })->filter(function ($distributor) {
            return $distributor['items_count'] > 0; // Only show distributors with marketplace products
        })->values();

        return view('backend.wholesale.index', compact('categories', 'brands', 'distributors', 'tab', 'search'));
    }

    /**
     * Show products for a specific category.
     */
    public function showCategory($id, Request $request)
    {
        $category = MarketplaceCategory::findOrFail($id);
        $brand = null; // Not used in category view, but needed for shared template
        $search = $request->get('search');

        $query = MarketplaceProduct::where('category_id', $id)
            ->with(['category', 'subcategory', 'brand', 'distributor']);
        
        if ($search) {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('description', 'like', $like);
            });
        }
        
        $products = $query->orderBy('name')->get();
        $type = 'category';
        
        // Get wallet balance
        $walletBalance = $this->getWalletBalance();
        
        return view('backend.wholesale.products', compact('category', 'brand', 'products', 'search', 'type', 'walletBalance'));
    }

    /**
     * Show products for a specific brand.
     */
    public function showBrand($id, Request $request)
    {
        $brand = MarketplaceBrand::findOrFail($id);
        $category = null; // Not used in brand view, but needed for shared template
        $search = $request->get('search');
        $type = 'brand';
        
        // Use proper brand_id relationship
        $query = MarketplaceProduct::where('brand_id', $id)
            ->with(['category', 'subcategory', 'brand', 'distributor']);

        if ($search) {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('description', 'like', $like);
            });
        }

        $products = $query->orderBy('name')->get();
        
        // Get wallet balance
        $walletBalance = $this->getWalletBalance();

        return view('backend.wholesale.products', compact('category', 'brand', 'products', 'search', 'type', 'walletBalance'));
    }

    /**
     * Show products for a specific distributor.
     */
    public function showDistributor($id, Request $request)
    {
        $distributor = MarketplaceDistributor::findOrFail($id);
        $category = null; // Not used in distributor view, but needed for shared template
        $brand = null; // Not used in distributor view, but needed for shared template
        $search = $request->get('search');
        $type = 'distributor';
        
        // Use proper distributor_id relationship
        $query = MarketplaceProduct::where('distributor_id', $id)
            ->with(['category', 'subcategory', 'brand', 'distributor']);

        if ($search) {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('description', 'like', $like);
            });
        }

        $products = $query->orderBy('name')->get();
        
        // Get wallet balance
        $walletBalance = $this->getWalletBalance();

        return view('backend.wholesale.products', compact('category', 'brand', 'distributor', 'products', 'search', 'type', 'walletBalance'));
    }

    /**
     * Place a wholesale order for a product.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:saleprosaas_landlord.marketplace_products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = MarketplaceProduct::findOrFail($request->input('product_id'));

        $tenantId = tenant()->id ?? null;
        $merchantId = Auth::id();
        $quantity = (int) $request->input('quantity');
        $unitPrice = (float) $product->price;
        $totalPrice = $unitPrice * $quantity;

        MarketplaceOrder::create([
            'product_id' => $product->id,
            'tenant_id' => $tenantId,
            'merchant_id' => $merchantId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $totalPrice,
            'status' => 'PENDING',
            'read_by_superadmin' => false,
            'notes' => null,
        ]);

        return redirect()
            ->route('wholesale.index')
            ->with('message', 'Order placed successfully.');
    }

    /**
     * Get wallet balance for the current tenant.
     */
    private function getWalletBalance()
    {
        $walletBalance = 0;
        if(config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if($tenantId) {
                $wallet = Wallet::where('tenant_id', $tenantId)->first();
                if($wallet) {
                    $walletBalance = (float) $wallet->balance;
                }
            }
        }
        return $walletBalance;
    }

    /**
     * Create a Purchase record from wholesale order.
     */
    private function createPurchaseFromWholesaleOrder($tenantId, $merchantId, $orderItems, $totalAmount, $orderDetails)
    {
        try {
            // Get default warehouse (user's warehouse or first active warehouse)
            $warehouse = null;
            if (Auth::user()->warehouse_id) {
                $warehouse = Warehouse::where('id', Auth::user()->warehouse_id)->where('is_active', true)->first();
            }
            if (!$warehouse) {
                $warehouse = Warehouse::where('is_active', true)->first();
            }
            $warehouseId = $warehouse ? $warehouse->id : 0;

            // Get default currency (first active currency or default to USD)
            $currency = Currency::where('is_active', true)->first();
            $currencyId = $currency ? $currency->id : 0;
            $exchangeRate = $currency ? (float) $currency->exchange_rate : 1.0;

            // Get or create "Wholesale Marketplace" supplier
            $supplier = Supplier::where('name', 'Wholesale Marketplace')->where('is_active', true)->first();
            if (!$supplier) {
                $supplier = Supplier::create([
                    'user_id' => auth()->id(),
                    'name' => 'Wholesale Marketplace',
                    'company_name' => 'Wholesale Marketplace',
                    'email' => 'wholesale@marketplace.com',
                    'phone_number' => 'N/A',
                    'address' => 'N/A',
                    'city' => 'N/A',
                    'country' => 'N/A',
                    'is_active' => true,
                ]);
            }
            $supplierId = $supplier->id;

            // Calculate totals
            $totalQty = array_sum(array_column($orderItems, 'quantity'));
            $itemCount = count($orderItems);

            // Create purchase note with order details
            $purchaseNote = "Wholesale Marketplace Order\n";
            $purchaseNote .= "Customer: " . ($orderDetails['customer_name'] ?? 'N/A') . "\n";
            $purchaseNote .= "Recipient: " . ($orderDetails['recipient_name'] ?? 'N/A') . "\n";
            $purchaseNote .= "Address: " . ($orderDetails['detailed_address'] ?? 'N/A') . "\n";
            $purchaseNote .= "Items: " . $itemCount . "\n";
            $purchaseNote .= "Reference: " . ($orderDetails['sales_reference'] ?? 'N/A');

            // Create Purchase record
            $purchase = Purchase::create([
                'reference_no' => 'wh-' . date("Ymd") . '-' . date("his"),
                'user_id' => $merchantId,
                'warehouse_id' => $warehouseId,
                'supplier_id' => $supplierId,
                'currency_id' => $currencyId,
                'exchange_rate' => $exchangeRate,
                'item' => $itemCount,
                'total_qty' => $totalQty,
                'total_discount' => 0,
                'total_tax' => 0,
                'total_cost' => $totalAmount,
                'order_tax_rate' => 0,
                'order_tax' => 0,
                'order_discount' => 0,
                'shipping_cost' => 0,
                'grand_total' => $totalAmount,
                'paid_amount' => $totalAmount,
                'status' => 0, // Pending (products not received yet)
                'payment_status' => 1, // Paid (wallet was deducted)
                'note' => $purchaseNote,
            ]);

            // Get default unit (first active unit or unit with id 1)
            $defaultUnit = Unit::where('is_active', true)->first() ?? Unit::find(1);
            $defaultUnitId = $defaultUnit ? $defaultUnit->id : 1;

            // Get default category (first active category or category with id 1)
            $defaultCategory = Category::where('is_active', true)->first() ?? Category::find(1);
            $defaultCategoryId = $defaultCategory ? $defaultCategory->id : 1;

            // Create ProductPurchase records for each item
            foreach ($orderItems as $item) {
                $marketplaceProduct = $item['product'];
                
                // Try to find matching product in tenant system by name
                $tenantProduct = Product::where('name', $marketplaceProduct->name)->first();

                // If product doesn't exist, create a placeholder product
                if (!$tenantProduct) {
                    $tenantProduct = Product::create([
                        'name' => $marketplaceProduct->name,
                        'code' => 'WH-' . $marketplaceProduct->id . '-' . time(),
                        'type' => 'standard',
                        'barcode_symbology' => 'C128',
                        'brand_id' => null,
                        'category_id' => $defaultCategoryId,
                        'unit_id' => $defaultUnitId,
                        'purchase_unit_id' => $defaultUnitId,
                        'sale_unit_id' => $defaultUnitId,
                        'cost' => $item['unit_price'],
                        'price' => $item['unit_price'],
                        'qty' => 0,
                        'alert_quantity' => 10,
                        'tax_id' => null,
                        'tax_method' => 1,
                        'is_variant' => false,
                        'is_active' => true,
                    ]);
                }

                // Create ProductPurchase record
                ProductPurchase::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $tenantProduct->id,
                    'qty' => $item['quantity'],
                    'recieved' => 0, // Not received yet (status = 0)
                    'purchase_unit_id' => $tenantProduct->purchase_unit_id ?? $defaultUnitId,
                    'net_unit_cost' => $item['unit_price'],
                    'discount' => 0,
                    'tax_rate' => 0,
                    'tax' => 0,
                    'total' => $item['total_price'],
                ]);
            }

            // Create Payment record
            Payment::create([
                'payment_reference' => 'wh-' . date("Ymd") . '-' . date("his"),
                'user_id' => $merchantId,
                'purchase_id' => $purchase->id,
                'account_id' => 0,
                'amount' => $totalAmount,
                'change' => 0,
                'paying_method' => 'Wallet',
                'payment_note' => 'Wholesale Marketplace Order - Paid via Wallet',
            ]);

        } catch (\Exception $e) {
            // Log error but don't fail the wholesale order
            \Log::error('Failed to create purchase record from wholesale order: ' . $e->getMessage());
            // Optionally, you could throw the exception to rollback the transaction
            // throw $e;
        }
    }

    /**
     * Get wallet balance via AJAX.
     */
    public function getWalletBalanceAjax()
    {
        $walletBalance = $this->getWalletBalance();
        return response()->json([
            'success' => true,
            'wallet_balance' => number_format($walletBalance, 2),
        ]);
    }

    /**
     * Place a wholesale order for products from cart and deduct wallet balance.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'cart_data' => 'required|string',
            'customer_name' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'parish_state' => 'required|string|max:255',
            'town_city' => 'required|string|max:255',
            'detailed_address' => 'required|string',
        ]);
        
        $cartData = $request->input('cart_data');
        $cartItems = json_decode($cartData, true);

        if (empty($cartItems)) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        $tenantId = tenant()->id ?? null;
        $merchantId = Auth::id();
        
        // Collect order details for notes
        $orderDetails = [
            'customer_name' => $request->input('customer_name'),
            'sales_reference' => $request->input('sales_reference'),
            'recipient_name' => $request->input('recipient_name'),
            'whatsapp_number' => $request->input('whatsapp_number'),
            'country' => $request->input('country'),
            'parish_state' => $request->input('parish_state'),
            'town_city' => $request->input('town_city'),
            'detailed_address' => $request->input('detailed_address'),
        ];
        
        // Calculate total order amount
        $totalAmount = 0;
        $orderItems = [];
        
        foreach ($cartItems as $item) {
            $product = MarketplaceProduct::find($item['product_id']);
            if (!$product) continue;

            $quantity = (int) $item['quantity'];
            $unitPrice = (float) $item['price'];
            $totalPrice = $unitPrice * $quantity;
            $totalAmount += $totalPrice;
            
            $orderItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
            ];
        }

        if ($totalAmount <= 0) {
            return redirect()->back()->with('error', 'Invalid order total');
        }

        // Process payment and create orders in a transaction
        try {
            DB::connection('saleprosaas_landlord')->transaction(function () use ($tenantId, $merchantId, $orderItems, $totalAmount, $orderDetails) {
                // Get or create wallet
                $wallet = Wallet::where('tenant_id', $tenantId)->first();
                
                if (!$wallet) {
                    throw new \Exception('Wallet not found for this merchant.');
                }

                // Lock wallet for update
                $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

                // Check balance
                if ((float) $wallet->balance < $totalAmount) {
                    throw new \Exception('Insufficient wallet balance.');
                }

                // Deduct from wallet
                $wallet->balance = (float) $wallet->balance - $totalAmount;
                $wallet->save();

                // Create WalletTransaction (DEBIT)
                $reference = 'WO-' . strtoupper(uniqid());
                $walletTx = WalletTransaction::create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $wallet->id,
                    'amount' => -$totalAmount, // Negative for debit
                    'currency' => 'USD',
                    'status' => 'completed',
                    'type' => 'debit',
                    'reference' => $reference,
                    'description' => 'Wholesale Marketplace Order',
                    'meta' => [
                        'order_type' => 'wholesale',
                        'items_count' => count($orderItems),
                    ],
                    'initiated_by' => $merchantId,
                ]);

                // Create marketplace orders with order details in notes
                $notesJson = json_encode($orderDetails, JSON_PRETTY_PRINT);
                foreach ($orderItems as $item) {
                    MarketplaceOrder::create([
                        'product_id' => $item['product']->id,
                        'tenant_id' => $tenantId,
                        'merchant_id' => $merchantId,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['total_price'],
                        'status' => 'PENDING',
                        'read_by_superadmin' => false,
                        'notes' => $notesJson,
                    ]);
                }

                // Create Purchase record for the tenant
                $this->createPurchaseFromWholesaleOrder($tenantId, $merchantId, $orderItems, $totalAmount, $orderDetails);
            });

            return redirect()
                ->route('wholesale.index')
                ->with('message', 'Order placed successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}


