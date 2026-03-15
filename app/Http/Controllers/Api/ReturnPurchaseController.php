<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReturnPurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class ReturnPurchaseController extends Controller
{
    public function returnPurchaseData(Request $request)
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

            $query = ReturnPurchase::query();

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

            $returns->load(['warehouse', 'supplier']);

            $formattedData = $returns->map(function ($return) {
                return [
                    'id' => $return->id,
                    'reference_no' => $return->reference_no,
                    'warehouse' => $return->warehouse ? $return->warehouse->name : null,
                    'supplier' => $return->supplier ? $return->supplier->name : null,
                    'total_qty' => $return->total_qty,
                    'total_tax' => $return->total_tax,
                    'total_cost' => $return->total_cost,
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
            Log::error('Return purchase data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch return purchase data'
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

            $return = ReturnPurchase::with(['warehouse', 'supplier'])->findOrFail($id);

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
                    'supplier' => $return->supplier ? $return->supplier->name : null,
                    'total_qty' => $return->total_qty,
                    'total_tax' => $return->total_tax,
                    'total_cost' => $return->total_cost,
                    'grand_total' => $return->grand_total,
                    'note' => $return->note,
                    'created_at' => $return->created_at ? $return->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Return purchase show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Return purchase not found'
            ], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('purchase-return-add')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'warehouse_id' => 'required|exists:warehouses,id',
                'supplier_id' => 'required|exists:suppliers,id',
                'products' => 'required|array|min:1',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.qty' => 'required|numeric|min:0.01',
                'products.*.unit_cost' => 'required|numeric|min:0',
            ]);

            \DB::beginTransaction();

            // Generate reference number
            $reference_no = 'prr-' . date("Ymd") . '-' . date("his");

            // Calculate totals
            $total_qty = 0;
            $total_cost = 0;
            $total_tax = 0;
            $total_discount = 0;

            foreach ($request->products as $product) {
                $qty = $product['qty'];
                $unit_cost = $product['unit_cost'];
                $tax = $product['tax'] ?? 0;
                $discount = $product['discount'] ?? 0;

                $total_qty += $qty;
                $subtotal = ($qty * $unit_cost);
                $total_cost += $subtotal;
                $total_tax += $tax;
                $total_discount += $discount;
            }

            $order_tax_rate = $request->order_tax_rate ?? 0;
            $order_tax = ($total_cost - $total_discount) * ($order_tax_rate / 100);
            $grand_total = ($total_cost + $total_tax + $order_tax) - $total_discount;

            // Create return purchase
            $returnPurchase = ReturnPurchase::create([
                'reference_no' => $reference_no,
                'user_id' => $user->id,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'purchase_id' => $request->purchase_id ?? null,
                'account_id' => $request->account_id ?? null,
                'item' => count($request->products),
                'total_qty' => $total_qty,
                'total_discount' => $total_discount,
                'total_tax' => $total_tax,
                'total_cost' => $total_cost,
                'order_tax_rate' => $order_tax_rate,
                'order_tax' => $order_tax,
                'grand_total' => $grand_total,
                'return_note' => $request->return_note ?? '',
                'staff_note' => $request->staff_note ?? '',
            ]);

            // Add products and update inventory
            foreach ($request->products as $product) {
                $productId = $product['product_id'];
                $qty = $product['qty'];
                $unit_cost = $product['unit_cost'];
                $tax = $product['tax'] ?? 0;
                $tax_rate = $product['tax_rate'] ?? 0;
                $discount = $product['discount'] ?? 0;
                $subtotal = ($qty * $unit_cost + $tax) - $discount;

                // Create purchase product return record
                \DB::table('purchase_product_return')->insert([
                    'return_id' => $returnPurchase->id,
                    'product_id' => $productId,
                    'qty' => $qty,
                    'purchase_unit_id' => 0,
                    'net_unit_cost' => $unit_cost,
                    'discount' => $discount,
                    'tax_rate' => $tax_rate,
                    'tax' => $tax,
                    'total' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Update product quantity (decrease)
                $productData = \App\Models\Product::find($productId);
                if ($productData) {
                    $productData->qty -= $qty;
                    $productData->save();
                }

                // Update warehouse product quantity (decrease)
                $productWarehouse = \App\Models\Product_Warehouse::where([
                    ['product_id', $productId],
                    ['warehouse_id', $request->warehouse_id]
                ])->whereNull('variant_id')->first();

                if ($productWarehouse) {
                    $productWarehouse->qty -= $qty;
                    $productWarehouse->save();
                }
            }

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase return created successfully',
                'data' => $returnPurchase
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \DB::rollBack();
            Log::error('Purchase return create error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create purchase return: ' . $e->getMessage()
            ], 500);
        }
    }
}
