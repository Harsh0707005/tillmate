<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceProduct;
use App\Models\MarketplaceCategory;
use App\Models\MarketplaceOrder;
use App\Models\Brand;
use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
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
        $tab = $request->get('tab', 'categories'); // 'categories' or 'brands'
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
                'image' => $category->image,
                'items_count' => $category->products_count,
            ];
        });
        
        // Fetch brands with product counts
        // Note: Since marketplace_products doesn't have brand_id yet, we'll count by matching brand names in product names
        // This is a temporary solution until brand_id is added to marketplace_products table
        $brandsQuery = Brand::where('is_active', true);
        
        if ($search) {
            $like = '%' . $search . '%';
            $brandsQuery->where('title', 'like', $like);
        }
        
        $brands = $brandsQuery->get()->map(function ($brand) {
            // Count marketplace products that contain the brand name
            // This is a workaround until brand_id is added to marketplace_products
            $marketplaceCount = MarketplaceProduct::where(function($query) use ($brand) {
                $query->where('name', 'like', '%' . $brand->title . '%')
                      ->orWhere('description', 'like', '%' . $brand->title . '%');
            })->count();
            
            return [
                'id' => $brand->id,
                'name' => $brand->title,
                'image' => $brand->image,
                'items_count' => $marketplaceCount,
            ];
        })->filter(function ($brand) {
            return $brand['items_count'] > 0; // Only show brands with marketplace products
        })->values();

        return view('backend.wholesale.index', compact('categories', 'brands', 'tab', 'search'));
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
            ->with(['category', 'subcategory']);
        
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
        $brand = Brand::findOrFail($id);
        $category = null; // Not used in brand view, but needed for shared template
        $search = $request->get('search');
        $type = 'brand';
        
        // Since marketplace_products doesn't have brand_id, we'll match by brand name
        $query = MarketplaceProduct::where(function($q) use ($brand) {
            $q->where('name', 'like', '%' . $brand->title . '%')
              ->orWhere('description', 'like', '%' . $brand->title . '%');
        })->with(['category', 'subcategory']);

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
            ->with('message', 'Order placed successfully. The superadmin will process it shortly.');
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
            });

            return redirect()
                ->route('wholesale.index')
                ->with('message', 'Order placed successfully. The superadmin will process it shortly.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}


