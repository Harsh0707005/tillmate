<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceProduct;
use App\Models\MarketplaceCategory;
use App\Models\MarketplaceBrand;
use App\Models\MarketplaceDistributor;
use App\Models\MarketplaceOrder;
use App\Models\landlord\Wallet;
use App\Models\landlord\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class WholesaleController extends Controller
{
    /**
     * Get wholesale data (categories, brands, distributors) for mobile app.
     */
    public function wholesaleData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            // if (!$role->hasPermissionTo('wholesale')) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'You are not allowed to access this module'
            //     ], 403);
            // }

            $tab = $request->input('tab', 'categories');
            $search = $request->input('search', '');

            // Fetch categories with product counts
            $categoriesQuery = MarketplaceCategory::withCount('products');

            if (!empty($search)) {
                $categoriesQuery->where('name', 'like', "%{$search}%");
            }

            $categories = $categoriesQuery->get()->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'image' => $category->image_url,
                    'items_count' => $category->products_count,
                ];
            });

            // Fetch brands with product counts
            $brandsQuery = MarketplaceBrand::withCount('products')
                ->where('is_active', true);

            if (!empty($search)) {
                $brandsQuery->where('name', 'like', "%{$search}%");
            }

            $brands = $brandsQuery->get()->map(function ($brand) {
                return [
                    'id' => $brand->id,
                    'name' => $brand->name,
                    'image' => $brand->image_url,
                    'items_count' => $brand->products_count,
                ];
            })->filter(function ($brand) {
                return $brand['items_count'] > 0;
            })->values();

            // Fetch distributors with product counts
            $distributorsQuery = MarketplaceDistributor::withCount('products')
                ->where('is_active', true);

            if (!empty($search)) {
                $distributorsQuery->where('name', 'like', "%{$search}%");
            }

            $distributors = $distributorsQuery->get()->map(function ($distributor) {
                return [
                    'id' => $distributor->id,
                    'name' => $distributor->name,
                    'image' => $distributor->image_url,
                    'items_count' => $distributor->products_count,
                ];
            })->filter(function ($distributor) {
                return $distributor['items_count'] > 0;
            })->values();

            // Get wallet balance
            $walletBalance = $this->getWalletBalance();

            return response()->json([
                'success' => true,
                'data' => [
                    'categories' => $categories,
                    'brands' => $brands,
                    'distributors' => $distributors,
                    'wallet_balance' => $walletBalance,
                    'current_tab' => $tab,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Wholesale data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch wholesale data'
            ], 500);
        }
    }

    /**
     * Get products for a specific category, brand, or distributor.
     */
    public function getProducts(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            // if (!$role->hasPermissionTo('wholesale')) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'You are not allowed to access this module'
            //     ], 403);
            // }

            $type = $request->input('type'); // 'category', 'brand', or 'distributor'
            $id = $request->input('id');
            $search = $request->input('search', '');

            $query = MarketplaceProduct::with(['category', 'subcategory', 'brand', 'distributor']);

            // Filter by type
            switch ($type) {
                case 'category':
                    $query->where('category_id', $id);
                    $entity = MarketplaceCategory::find($id);
                    break;
                case 'brand':
                    $query->where('brand_id', $id);
                    $entity = MarketplaceBrand::find($id);
                    break;
                case 'distributor':
                    $query->where('distributor_id', $id);
                    $entity = MarketplaceDistributor::find($id);
                    break;
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid type'
                    ], 400);
            }

            if (!$entity) {
                return response()->json([
                    'success' => false,
                    'message' => ucfirst($type) . ' not found'
                ], 404);
            }

            // Apply search filter
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            $products = $query->orderBy('name')->get()->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => (float) $product->price,
                    'image' => $product->image_url,
                    'category' => $product->category ? $product->category->name : null,
                    'brand' => $product->brand ? $product->brand->name : null,
                    'distributor' => $product->distributor ? $product->distributor->name : null,
                ];
            });

            // Get wallet balance
            $walletBalance = $this->getWalletBalance();

            return response()->json([
                'success' => true,
                'data' => [
                    'entity' => [
                        'id' => $entity->id,
                        'name' => $entity->name,
                        'image' => $entity->image_url ?? null,
                    ],
                    'products' => $products,
                    'wallet_balance' => $walletBalance,
                    'type' => $type,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Wholesale products fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch products'
            ], 500);
        }
    }

    /**
     * Get wallet balance for the current tenant.
     */
    private function getWalletBalance()
    {
        $walletBalance = 0;
        if (config('database.connections.saleprosaas_landlord')) {
            $tenantId = tenant()->id ?? null;
            if ($tenantId) {
                $wallet = Wallet::where('tenant_id', $tenantId)->first();
                if ($wallet) {
                    $walletBalance = (float) $wallet->balance;
                }
            }
        }
        return $walletBalance;
    }

    /**
     * Place wholesale order (checkout).
     */
    public function checkout(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            // if (!$role->hasPermissionTo('wholesale')) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'You are not allowed to access this module'
            //     ], 403);
            // }

            $request->validate([
                'cart_items' => 'required|array|min:1',
                'cart_items.*.product_id' => 'required|exists:saleprosaas_landlord.marketplace_products,id',
                'cart_items.*.quantity' => 'required|integer|min:1',
                'cart_items.*.price' => 'required|numeric|min:0',
                'customer_name' => 'required|string|max:255',
                'recipient_name' => 'required|string|max:255',
                'whatsapp_number' => 'required|string|max:255',
                'country' => 'required|string|max:255',
                'parish_state' => 'required|string|max:255',
                'town_city' => 'required|string|max:255',
                'detailed_address' => 'required|string',
            ]);

            $cartItems = $request->input('cart_items');
            $tenantId = tenant()->id ?? null;
            $merchantId = Auth::id();

            // Collect order details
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

            // Calculate total
            $totalAmount = 0;
            $orderItems = [];

            foreach ($cartItems as $item) {
                $product = MarketplaceProduct::find($item['product_id']);
                if (!$product)
                    continue;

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
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid order total'
                ], 400);
            }

            // Process payment in transaction
            DB::connection('saleprosaas_landlord')->transaction(function () use ($tenantId, $merchantId, $orderItems, $totalAmount, $orderDetails) {
                // Get wallet
                $wallet = Wallet::where('tenant_id', $tenantId)->lockForUpdate()->first();

                if (!$wallet) {
                    throw new \Exception('Wallet not found for this merchant.');
                }

                // Check balance
                if ((float) $wallet->balance < $totalAmount) {
                    throw new \Exception('Insufficient wallet balance.');
                }

                // Deduct from wallet
                $wallet->balance = (float) $wallet->balance - $totalAmount;
                $wallet->save();

                // Create wallet transaction
                $reference = 'WO-' . strtoupper(uniqid());
                WalletTransaction::create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $wallet->id,
                    'amount' => -$totalAmount,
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

                // Create marketplace orders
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

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'data' => [
                    'total_amount' => $totalAmount,
                    'items_count' => count($orderItems),
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Wholesale checkout error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
