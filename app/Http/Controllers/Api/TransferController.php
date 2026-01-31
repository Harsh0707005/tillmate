<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

use App\Models\Tax;
use App\Models\Unit;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\ProductBatch;
use App\Models\ProductVariant;
use App\Models\ProductTransfer;
use App\Models\Product_Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransferController extends Controller
{
    public function transferData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('transfers-index')) {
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

            $query = Transfer::query();

            if ($user->role_id > 2 && config('staff_access') == 'own') {
                $query->where('user_id', $user->id);
            } elseif ($user->role_id > 2 && config('staff_access') == 'warehouse') {
                $query->where(function ($q) use ($user) {
                    $q->where('from_warehouse_id', $user->warehouse_id)
                        ->orWhere('to_warehouse_id', $user->warehouse_id);
                });
            }

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $transfers = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $transfers->load(['fromWarehouse', 'toWarehouse', 'user']);

            $formattedData = $transfers->map(function ($transfer) {
                $status = 'Pending';
                if ($transfer->status == 1)
                    $status = 'Completed';
                elseif ($transfer->status == 3)
                    $status = 'Sent';

                return [
                    'id' => $transfer->id,
                    'reference_no' => $transfer->reference_no,
                    'from_warehouse' => $transfer->fromWarehouse ? $transfer->fromWarehouse->name : null,
                    'to_warehouse' => $transfer->toWarehouse ? $transfer->toWarehouse->name : null,
                    'status' => $status,
                    'status_code' => $transfer->status,
                    'total_qty' => $transfer->total_qty,
                    'total_cost' => $transfer->total_cost,
                    'total_tax' => $transfer->total_tax,
                    'grand_total' => $transfer->grand_total,
                    'is_sent' => $transfer->is_sent,
                    'created_at' => $transfer->created_at ? $transfer->created_at->toISOString() : null,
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
            Log::error('Transfer data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch transfer data'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $data = $request->except('document');
        $data['user_id'] = Auth::id();
        $data['reference_no'] = 'tr-' . date("Ymd") . '-' . date("his");
        if (isset($data['created_at']))
            $data['created_at'] = date("Y-m-d H:i:s", strtotime($data['created_at']));
        else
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
            $document->move(public_path('documents/transfer'), $documentName);
            $data['document'] = $documentName;
        }

        try {
            DB::beginTransaction();

            $lims_transfer_data = Transfer::create($data);

            $product_id = $data['product_id'] ?? [];
            $imei_number = $data['imei_number'] ?? array_fill(0, count($product_id), null);
            $product_batch_id = $data['product_batch_id'] ?? array_fill(0, count($product_id), null);
            $product_code = $data['product_code'] ?? [];
            $qty = $data['qty'] ?? [];
            $purchase_unit = $data['purchase_unit'] ?? [];
            $net_unit_cost = $data['net_unit_cost'] ?? [];
            $tax_rate = $data['tax_rate'] ?? [];
            $tax = $data['tax'] ?? [];
            $total = $data['subtotal'] ?? [];
            $product_transfer = [];

            foreach ($product_id as $i => $id) {
                $product_transfer['variant_id'] = null;
                $product_transfer['product_batch_id'] = null;

                // Resolve purchase unit: by name (case-insensitive), then by id, then from product
                $lims_purchase_unit_data = Unit::whereRaw('LOWER(unit_name) = ?', [strtolower($purchase_unit[$i])])->first();
                if (!$lims_purchase_unit_data && is_numeric($purchase_unit[$i])) {
                    $lims_purchase_unit_data = Unit::find($purchase_unit[$i]);
                }
                if (!$lims_purchase_unit_data) {
                    $productForUnit = Product::select('purchase_unit_id')->find($id);
                    if ($productForUnit && $productForUnit->purchase_unit_id) {
                        $lims_purchase_unit_data = Unit::find($productForUnit->purchase_unit_id);
                    }
                }
                if (!$lims_purchase_unit_data) {
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => 'Unit not found for product (index ' . $i . '). Expected unit name or id, got: ' . (isset($purchase_unit[$i]) ? $purchase_unit[$i] : 'empty') . '. Please ensure the product has a valid purchase unit.'
                    ], 422);
                }

                //get product data
                $lims_product_data = Product::select('is_variant')->find($id);
                if (!$lims_product_data) {
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => 'Product not found (id: ' . $id . ').'
                    ], 422);
                }
                if ($lims_product_data->is_variant) {
                    $lims_product_variant_data = ProductVariant::select('variant_id')->FindExactProductWithCode($id, $product_code[$i])->first();
                    $lims_product_warehouse_data = Product_Warehouse::FindProductWithVariant($id, $lims_product_variant_data->variant_id, $data['from_warehouse_id'])->first();
                    $product_transfer['variant_id'] = $lims_product_variant_data->variant_id;
                } elseif ($product_batch_id[$i]) {
                    $lims_product_warehouse_data = Product_Warehouse::where([
                        ['product_batch_id', $product_batch_id[$i]],
                        ['warehouse_id', $data['from_warehouse_id']]
                    ])->first();
                    $product_transfer['product_batch_id'] = $product_batch_id[$i];
                } else {
                    $lims_product_warehouse_data = Product_Warehouse::where([
                        ['product_id', $id],
                        ['warehouse_id', $data['from_warehouse_id']],
                    ])->first();
                }

                if ($data['status'] != 2) {
                    if ($lims_purchase_unit_data->operator == '*')
                        $quantity = $qty[$i] * $lims_purchase_unit_data->operation_value;
                    else
                        $quantity = $qty[$i] / $lims_purchase_unit_data->operation_value;
                    //deduct imei number if available
                    if ($imei_number[$i]) {
                        $imei_numbers = explode(",", $imei_number[$i]);
                        $all_imei_numbers = explode(",", $lims_product_warehouse_data->imei_number);
                        foreach ($imei_numbers as $number) {
                            if (($j = array_search($number, $all_imei_numbers)) !== false) {
                                unset($all_imei_numbers[$j]);
                            }
                        }
                        $lims_product_warehouse_data->imei_number = implode(",", $all_imei_numbers);
                    }
                } else
                    $quantity = 0;
                //deduct quantity from sending warehouse
                if ($lims_product_warehouse_data) {
                    $lims_product_warehouse_data->qty -= $quantity;
                    $lims_product_warehouse_data->save();
                }

                if ($data['status'] == 1) {
                    if ($lims_product_data->is_variant) {
                        $lims_product_warehouse_data = Product_Warehouse::FindProductWithVariant($id, $product_transfer['variant_id'], $data['to_warehouse_id'])->first();
                    } elseif ($product_batch_id[$i]) {
                        $lims_product_warehouse_data = Product_Warehouse::where([
                            ['product_batch_id', $product_batch_id[$i]],
                            ['warehouse_id', $data['to_warehouse_id']]
                        ])->first();
                    } else {
                        $lims_product_warehouse_data = Product_Warehouse::where([
                            ['product_id', $id],
                            ['warehouse_id', $data['to_warehouse_id']],
                        ])->first();
                    }

                    if ($lims_product_warehouse_data) {
                        $lims_product_warehouse_data->qty += $quantity;
                        $lims_product_warehouse_data->save();
                    } else {
                        $product_warehouse_data = new Product_Warehouse();
                        $product_warehouse_data->product_id = $id;
                        $product_warehouse_data->product_batch_id = $product_transfer['product_batch_id'];
                        $product_warehouse_data->variant_id = $product_transfer['variant_id'];
                        $product_warehouse_data->warehouse_id = $data['to_warehouse_id'];
                        $product_warehouse_data->qty = $quantity;
                        $product_warehouse_data->save();
                    }
                }

                $product_transfer['transfer_id'] = $lims_transfer_data->id;
                $product_transfer['product_id'] = $id;
                $product_transfer['imei_number'] = $imei_number[$i];
                $product_transfer['qty'] = $qty[$i];
                $product_transfer['purchase_unit_id'] = $lims_purchase_unit_data->id;
                $product_transfer['net_unit_cost'] = $net_unit_cost[$i];
                $product_transfer['tax_rate'] = $tax_rate[$i];
                $product_transfer['tax'] = $tax[$i];
                $product_transfer['total'] = $total[$i];
                ProductTransfer::create($product_transfer);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Transfer created successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Transfer create error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create transfer: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('transfers-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $transfer = Transfer::with(['fromWarehouse', 'toWarehouse', 'user'])->findOrFail($id);

            if ($user->role_id > 2 && config('staff_access') == 'own' && $transfer->user_id != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this transfer'
                ], 403);
            }

            $status = 'Pending';
            if ($transfer->status == 1)
                $status = 'Completed';
            elseif ($transfer->status == 3)
                $status = 'Sent';

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $transfer->id,
                    'reference_no' => $transfer->reference_no,
                    'from_warehouse' => $transfer->fromWarehouse ? $transfer->fromWarehouse->name : null,
                    'to_warehouse' => $transfer->toWarehouse ? $transfer->toWarehouse->name : null,
                    'status' => $status,
                    'status_code' => $transfer->status,
                    'total_qty' => $transfer->total_qty,
                    'total_cost' => $transfer->total_cost,
                    'total_tax' => $transfer->total_tax,
                    'grand_total' => $transfer->grand_total,
                    'is_sent' => $transfer->is_sent,
                    'note' => $transfer->note,
                    'created_at' => $transfer->created_at ? $transfer->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Transfer show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Transfer not found'
            ], 404);
        }
    }
}
