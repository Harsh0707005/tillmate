<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Adjustment;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Product_Warehouse;
use App\Models\StockCount;
use App\Models\ProductAdjustment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AdjustmentController extends Controller
{
    public function adjustmentData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('adjustment')) {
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

            $query = Adjustment::query();

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $adjustments = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $adjustments->map(function ($adjustment) {
                $warehouse = Warehouse::find($adjustment->warehouse_id);

                return [
                    'id' => $adjustment->id,
                    'reference_no' => $adjustment->reference_no,
                    'warehouse_id' => $adjustment->warehouse_id,
                    'warehouse_name' => $warehouse ? $warehouse->name : null,
                    'total_qty' => $adjustment->total_qty,
                    'item' => $adjustment->item,
                    'note' => $adjustment->note,
                    'created_at' => $adjustment->created_at ? $adjustment->created_at->toISOString() : null,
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
            Log::error('Adjustment data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch adjustment data'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $data = $request->except('document');
        if (isset($data['stock_count_id'])) {
            $lims_stock_count_data = StockCount::find($data['stock_count_id']);
            $lims_stock_count_data->is_adjusted = true;
            $lims_stock_count_data->save();
        }
        $data['reference_no'] = 'adr-' . date("Ymd") . '-' . date("his");
        $data['created_at'] = date("Y-m-d H:i:s");

        $document = $request->document;
        if ($document) {
            $v = Validator::make(
                [
                    'extension' => strtolower($request->document->getClientOriginalExtension()),
                ],
                [
                    'extension' => 'in:jpg,jpeg,png,gif,pdf,csv,docx,xlsx,txt',
                ]
            );
            if ($v->fails()) {
                return response()->json(['success' => false, 'message' => $v->errors()->first()], 422);
            }
            $documentName = $document->getClientOriginalName();
            $document->move(public_path('documents/adjustment'), $documentName);
            $data['document'] = $documentName;
        }

        try {
            DB::beginTransaction();

            $lims_adjustment_data = Adjustment::create($data);

            $product_id = $data['product_id'] ?? [];
            $product_code = $data['product_code'] ?? [];
            $qty = $data['qty'] ?? [];
            $unit_cost = $data['unit_cost'] ?? [];
            $action = $data['action'] ?? [];

            foreach ($product_id as $key => $pro_id) {
                $lims_product_data = Product::find($pro_id);
                if ($lims_product_data->is_variant) {
                    $lims_product_variant_data = ProductVariant::select('id', 'variant_id', 'qty')->FindExactProductWithCode($pro_id, $product_code[$key])->first();
                    $lims_product_warehouse_data = Product_Warehouse::where([
                        ['product_id', $pro_id],
                        ['variant_id', $lims_product_variant_data->variant_id],
                        ['warehouse_id', $data['warehouse_id']],
                    ])->first();

                    if ($action[$key] == '-') {
                        $lims_product_variant_data->qty -= $qty[$key];
                    } elseif ($action[$key] == '+') {
                        $lims_product_variant_data->qty += $qty[$key];
                    }
                    $lims_product_variant_data->save();
                    $variant_id = $lims_product_variant_data->variant_id;
                } else {
                    $lims_product_warehouse_data = Product_Warehouse::where([
                        ['product_id', $pro_id],
                        ['warehouse_id', $data['warehouse_id']],
                    ])->first();
                    $variant_id = null;
                }

                if ($action[$key] == '-') {
                    $lims_product_data->qty -= $qty[$key];
                    $lims_product_warehouse_data->qty -= $qty[$key];
                } elseif ($action[$key] == '+') {
                    $lims_product_data->qty += $qty[$key];
                    $lims_product_warehouse_data->qty += $qty[$key];
                }
                $lims_product_data->save();
                $lims_product_warehouse_data->save();

                $product_adjustment['product_id'] = $pro_id;
                $product_adjustment['variant_id'] = $variant_id;
                $product_adjustment['adjustment_id'] = $lims_adjustment_data->id;
                $product_adjustment['qty'] = $qty[$key];
                $product_adjustment['unit_cost'] = $unit_cost[$key];
                $product_adjustment['action'] = $action[$key];
                ProductAdjustment::create($product_adjustment);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Adjustment created successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Adjustment create error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create adjustment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('adjustment')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $adjustment = Adjustment::findOrFail($id);
            $warehouse = Warehouse::find($adjustment->warehouse_id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $adjustment->id,
                    'reference_no' => $adjustment->reference_no,
                    'warehouse_id' => $adjustment->warehouse_id,
                    'warehouse_name' => $warehouse ? $warehouse->name : null,
                    'total_qty' => $adjustment->total_qty,
                    'item' => $adjustment->item,
                    'note' => $adjustment->note,
                    'created_at' => $adjustment->created_at ? $adjustment->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Adjustment show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Adjustment not found'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('adjustment')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $adjustment = Adjustment::findOrFail($id);

            // Reverse stock adjustments
            $productAdjustments = ProductAdjustment::where('adjustment_id', $id)->get();
            foreach ($productAdjustments as $pa) {
                $product = Product::find($pa->product_id);
                $pw = Product_Warehouse::where([
                    ['product_id', $pa->product_id],
                    ['warehouse_id', $adjustment->warehouse_id],
                ])->first();

                if ($product && $pw) {
                    if ($pa->action == '+') {
                        $product->qty -= $pa->qty;
                        $pw->qty -= $pa->qty;
                    } elseif ($pa->action == '-') {
                        $product->qty += $pa->qty;
                        $pw->qty += $pa->qty;
                    }
                    $product->save();
                    $pw->save();
                }

                if ($pa->variant_id) {
                    $variant = ProductVariant::where([
                        ['product_id', $pa->product_id],
                        ['variant_id', $pa->variant_id],
                    ])->first();
                    if ($variant) {
                        if ($pa->action == '+') {
                            $variant->qty -= $pa->qty;
                        } elseif ($pa->action == '-') {
                            $variant->qty += $pa->qty;
                        }
                        $variant->save();
                    }
                }
            }

            ProductAdjustment::where('adjustment_id', $id)->delete();
            $adjustment->delete();

            return response()->json(['success' => true, 'message' => 'Adjustment deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Adjustment delete error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete adjustment'], 500);
        }
    }
}
