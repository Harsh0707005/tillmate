<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Returns;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class ReturnSaleController extends Controller
{
    public function returnSaleData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('returns-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $page = (int) $request->input('page', 1);
            $perPage = (int) $request->input('per_page', 20);
            $search = $request->input('search', '');
            $sortBy = $request->input('sort_by', 'id');
            $sortOrder = $request->input('sort_order', 'desc');

            $query = Returns::query();

            if ($user->role_id > 2 && config('staff_access') == 'own') {
                $query->where('user_id', $user->id);
            }

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $returns = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $returns->load(['warehouse', 'biller', 'customer']);

            $formattedData = $returns->map(function ($return) {
                return [
                    'id' => $return->id,
                    'reference_no' => $return->reference_no,
                    'warehouse' => $return->warehouse ? $return->warehouse->name : null,
                    'biller' => $return->biller ? $return->biller->name : null,
                    'customer' => $return->customer ? $return->customer->name : null,
                    'total_qty' => $return->total_qty,
                    'total_tax' => $return->total_tax,
                    'total_price' => $return->total_price,
                    'grand_total' => $return->grand_total,
                    'created_at' => $return->created_at ? $return->created_at->toISOString() : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => ceil($total / $perPage),
                    'from' => ($page - 1) * $perPage + 1,
                    'to' => min($page * $perPage, $total),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Return sale data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch return sale data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('returns-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $return = Returns::with(['warehouse', 'biller', 'customer'])->findOrFail($id);

            if ($user->role_id > 2 && config('staff_access') == 'own' && $return->user_id != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this return'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $return->id,
                    'reference_no' => $return->reference_no,
                    'warehouse' => $return->warehouse ? $return->warehouse->name : null,
                    'biller' => $return->biller ? $return->biller->name : null,
                    'customer' => $return->customer ? $return->customer->name : null,
                    'total_qty' => $return->total_qty,
                    'total_tax' => $return->total_tax,
                    'total_price' => $return->total_price,
                    'grand_total' => $return->grand_total,
                    'note' => $return->note,
                    'created_at' => $return->created_at ? $return->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Return sale show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Return sale not found'
            ], 404);
        }
    }

    public function getSaleByReference(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('returns-add')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $referenceNo = $request->input('reference_no');

            $sale = \App\Models\Sale::where([
                ['reference_no', $referenceNo],
                ['sale_status', 1] // Only completed sales
            ])->with(['customer', 'warehouse', 'biller'])->first();

            if (!$sale) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sale not found or not completed'
                ], 404);
            }

            // Get products from this sale
            $productSales = \App\Models\Product_Sale::where('sale_id', $sale->id)->get();

            $products = [];
            foreach ($productSales as $productSale) {
                $product = \App\Models\Product::find($productSale->product_id);
                if (!$product)
                    continue;

                $code = $product->code;
                if ($productSale->variant_id) {
                    $variant = \App\Models\ProductVariant::select('item_code')
                        ->FindExactProduct($product->id, $productSale->variant_id)
                        ->first();
                    if ($variant) {
                        $code = $variant->item_code;
                    }
                }

                $unitName = 'n/a';
                if ($product->type == 'standard' && $productSale->sale_unit_id) {
                    $unit = \App\Models\Unit::find($productSale->sale_unit_id);
                    if ($unit) {
                        $unitName = $unit->unit_name;
                    }
                }

                $productBatchNo = null;
                if ($productSale->product_batch_id) {
                    $batch = \App\Models\ProductBatch::find($productSale->product_batch_id);
                    if ($batch) {
                        $productBatchNo = $batch->batch_no;
                    }
                }

                $availableQty = $productSale->qty - $productSale->return_qty;

                if ($availableQty > 0) {
                    $products[] = [
                        'product_sale_id' => $productSale->id,
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'code' => $code,
                        'batch_no' => $productBatchNo,
                        'product_batch_id' => $productSale->product_batch_id,
                        'variant_id' => $productSale->variant_id,
                        'available_qty' => $availableQty,
                        'net_unit_price' => $productSale->net_unit_price,
                        'discount' => $productSale->discount,
                        'tax' => $productSale->tax,
                        'tax_rate' => $productSale->tax_rate,
                        'total' => $productSale->total,
                        'sale_unit' => $unitName,
                        'sale_unit_id' => $productSale->sale_unit_id,
                        'unit_price' => $productSale->total / $productSale->qty,
                        'unit_tax' => $productSale->tax / $productSale->qty,
                        'imei_number' => $productSale->imei_number,
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'sale' => [
                    'id' => $sale->id,
                    'reference_no' => $sale->reference_no,
                    'customer' => $sale->customer ? $sale->customer->name : null,
                    'warehouse' => $sale->warehouse ? $sale->warehouse->name : null,
                    'biller' => $sale->biller ? $sale->biller->name : null,
                    'warehouse_id' => $sale->warehouse_id,
                    'customer_id' => $sale->customer_id,
                    'biller_id' => $sale->biller_id,
                    'currency_id' => $sale->currency_id,
                    'exchange_rate' => $sale->exchange_rate,
                ],
                'products' => $products
            ]);

        } catch (\Exception $e) {
            Log::error('Get sale by reference error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch sale data'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('returns-add')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'sale_id' => 'required|exists:sales,id',
                'products' => 'required|array|min:1',
                'products.*.product_sale_id' => 'required',
                'products.*.qty' => 'required|numeric|min:0.01',
            ]);

            $saleData = \App\Models\Sale::find($request->sale_id);

            $data = [
                'reference_no' => 'rr-' . date("Ymd") . '-' . date("his"),
                'user_id' => $user->id,
                'sale_id' => $request->sale_id,
                'customer_id' => $saleData->customer_id,
                'warehouse_id' => $saleData->warehouse_id,
                'biller_id' => $saleData->biller_id,
                'currency_id' => $saleData->currency_id,
                'exchange_rate' => $saleData->exchange_rate,
                'order_tax_rate' => $request->input('order_tax_rate', 0),
                'return_note' => $request->input('return_note', ''),
                'staff_note' => $request->input('staff_note', ''),
            ];

            // Find default account
            $account = \App\Models\Account::where('is_default', true)->first();
            if ($account) {
                $data['account_id'] = $account->id;
            }

            // Calculate totals
            $totalQty = 0;
            $totalDiscount = 0;
            $totalTax = 0;
            $totalPrice = 0;
            $itemCount = 0;

            foreach ($request->products as $product) {
                $totalQty += $product['qty'];
                $unitPrice = $product['unit_price'];
                $unitTax = $product['unit_tax'];

                $totalPrice += $unitPrice * $product['qty'];
                $totalTax += $unitTax * $product['qty'];
                $itemCount++;
            }

            $orderTax = $totalPrice * ($data['order_tax_rate'] / 100);
            $grandTotal = $totalPrice + $orderTax;

            $data['item'] = $itemCount;
            $data['total_qty'] = $totalQty;
            $data['total_discount'] = $totalDiscount;
            $data['total_tax'] = $totalTax;
            $data['total_price'] = $totalPrice;
            $data['order_tax'] = $orderTax;
            $data['grand_total'] = $grandTotal;

            // Create return
            $return = Returns::create($data);

            // Add products to return
            foreach ($request->products as $product) {
                $productSale = \App\Models\Product_Sale::find($product['product_sale_id']);

                $unitPrice = $product['unit_price'];
                $unitTax = $product['unit_tax'];
                $qty = $product['qty'];

                \App\Models\ProductReturn::create([
                    'return_id' => $return->id,
                    'product_id' => $product['product_id'],
                    'product_batch_id' => $product['product_batch_id'] ?? null,
                    'variant_id' => $product['variant_id'] ?? null,
                    'imei_number' => $product['imei_number'] ?? null,
                    'qty' => $qty,
                    'sale_unit_id' => $product['sale_unit_id'] ?? 0,
                    'net_unit_price' => $product['net_unit_price'],
                    'discount' => $product['discount'] ?? 0,
                    'tax_rate' => $product['tax_rate'],
                    'tax' => $unitTax * $qty,
                    'total' => $unitPrice * $qty,
                ]);

                // Update product_sale return_qty
                $productSale->return_qty += $qty;
                $productSale->save();

                // Update product quantities
                $productData = \App\Models\Product::find($product['product_id']);

                if ($product['sale_unit_id']) {
                    $unit = \App\Models\Unit::find($product['sale_unit_id']);
                    if ($unit) {
                        if ($unit->operator == '*') {
                            $quantity = $qty * $unit->operation_value;
                        } else {
                            $quantity = $qty / $unit->operation_value;
                        }
                    } else {
                        $quantity = $qty;
                    }
                } else {
                    $quantity = $qty;
                }

                // Update product and warehouse quantities
                $productData->qty += $quantity;
                $productData->save();

                if ($product['variant_id']) {
                    $productVariant = \App\Models\ProductVariant::FindExactProduct($product['product_id'], $product['variant_id'])->first();
                    if ($productVariant) {
                        $productVariant->qty += $quantity;
                        $productVariant->save();
                    }

                    $productWarehouse = \App\Models\Product_Warehouse::FindProductWithVariant($product['product_id'], $product['variant_id'], $data['warehouse_id'])->first();
                } elseif ($product['product_batch_id']) {
                    $productBatch = \App\Models\ProductBatch::find($product['product_batch_id']);
                    if ($productBatch) {
                        $productBatch->qty += $quantity;
                        $productBatch->save();
                    }

                    $productWarehouse = \App\Models\Product_Warehouse::where([
                        ['product_batch_id', $product['product_batch_id']],
                        ['warehouse_id', $data['warehouse_id']]
                    ])->first();
                } else {
                    $productWarehouse = \App\Models\Product_Warehouse::FindProductWithoutVariant($product['product_id'], $data['warehouse_id'])->first();
                }

                if ($productWarehouse) {
                    $productWarehouse->qty += $quantity;
                    $productWarehouse->save();
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Return created successfully',
                'data' => $return
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Return create error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create return: ' . $e->getMessage()
            ], 500);
        }
    }
}
