<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ReturnDetails;
use App\Models\Account;
use App\Models\CashRegister;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductReturn;
use App\Models\ProductVariant;
use App\Models\Product_Warehouse;
use App\Models\Returns;
use App\Models\Sale;
use App\Models\Product_Sale;
use App\Models\Tax;
use App\Models\Unit;
use App\Models\Variant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use App\Models\MailSetting;
use App\Traits\MailInfo;
use App\Traits\TenantInfo;

class ReturnSaleController extends Controller
{
    use TenantInfo, MailInfo;

    /**
     * DataTables-compatible listing for app.
     * Accepts DataTables params (draw/start/length/search) and returns {rows, recordsTotal}.
     */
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

            // Search param can arrive as "search" (app/export) or "search.value" (DataTables)
            $search = (string) ($request->input('search') ?? $request->input('search.value') ?? '');
            $search = trim($search);

            // Base query with staff access restrictions
            $baseQuery = Returns::query();
            if ($user->role_id > 2 && config('staff_access') === 'own') {
                $baseQuery->where('user_id', $user->id);
            } elseif ($user->role_id > 2 && config('staff_access') === 'warehouse' && $user->warehouse_id) {
                $baseQuery->where('warehouse_id', $user->warehouse_id);
            }

            // Apply web-like filters: date range + warehouse (if allowed)
            $starting_date = $request->input('starting_date');
            $ending_date = $request->input('ending_date');
            if ($starting_date) {
                $starting_date = date('Y-m-d', strtotime($starting_date));
            } else {
                $starting_date = date('Y-m-d', strtotime('-30 days'));
            }
            if ($ending_date) {
                $ending_date = date('Y-m-d', strtotime($ending_date));
            } else {
                $ending_date = date('Y-m-d');
            }

            $baseQuery
                ->whereDate('created_at', '>=', $starting_date)
                ->whereDate('created_at', '<=', $ending_date);

            $warehouse_id = (int) $request->input('warehouse_id', 0);
            // If staff access is "warehouse", baseQuery already pins warehouse_id; ignore incoming filter.
            if (!($user->role_id > 2 && config('staff_access') === 'warehouse') && $warehouse_id !== 0) {
                $baseQuery->where('warehouse_id', $warehouse_id);
            }

            // Mode A: simple page/per_page (used by export helpers in app)
            if ($request->has('page') || $request->has('per_page')) {
                $page = (int) $request->input('page', 1);
                if ($page < 1) $page = 1;
                $perPage = (int) $request->input('per_page', 20);
                if ($perPage <= 0) $perPage = 20;

                $query = (clone $baseQuery)->with(['warehouse', 'biller', 'customer']);
                if ($search !== '') {
                    $query->where('reference_no', 'like', "%{$search}%");
                }

                $total = (clone $query)->count();
                $returns = $query->orderBy('id', 'desc')
                    ->skip(($page - 1) * $perPage)
                    ->take($perPage)
                    ->get();

                $rows = $returns->map(function (Returns $return) {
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
                })->values();

                return response()->json([
                    'success' => true,
                    'title' => 'Sale Refunds',
                    'add_url' => '/api/return-sale/create',
                    'data' => $rows,
                    'rows' => $rows, // keep compatible with DataTableScreen renderer
                    'pagination' => [
                        'current_page' => $page,
                        'per_page' => $perPage,
                        'total' => $total,
                        'last_page' => (int) ceil($total / $perPage),
                        'from' => ($page - 1) * $perPage + 1,
                        'to' => min($page * $perPage, $total),
                    ],
                ]);
            }

            // Mode B: DataTables (used by DataTableScreen)
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 20);
            if ($length <= 0) $length = 20;

            $recordsTotal = (clone $baseQuery)->count();

            $filteredQuery = (clone $baseQuery)->with(['warehouse', 'biller', 'customer']);
            if ($search !== '') {
                $filteredQuery->where('reference_no', 'like', "%{$search}%");
            }
            $recordsFiltered = (clone $filteredQuery)->count();

            $returns = $filteredQuery->orderBy('id', 'desc')
                ->skip($start)
                ->take($length)
                ->get();

            $rows = $returns->map(function (Returns $return) {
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
            })->values();

            return response()->json([
                'success' => true,
                'draw' => $draw,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'title' => 'Sale Refunds',
                'add_url' => '/api/return-sale/create',
                'rows' => $rows,
                'data' => $rows, // keep compatible with export helpers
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

    /**
     * Step-1 or Step-2 create form schema for app DynamicFormScreen.
     *
     * - GET /api/return-sale/create                      => Step-1 (enter sale reference)
     * - GET /api/return-sale/create?sale_id=123          => Step-2 (return form for that sale)
     */
    public function create(Request $request): JsonResponse
    {
        $user = Auth::user();
        $role = Role::find($user->role_id);
        if (!$role || !$role->hasPermissionTo('returns-add')) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to access this module'
            ], 403);
        }

        $saleId = $request->query('sale_id');
        if (!$saleId) {
            // Step-1 schema (same purpose as the web "Add Sale Return" modal)
            return response()->json([
                'title' => 'Add Refund',
                'method' => 'POST',
                'submit_url' => 'return-sale/resolve-reference',
                'fields' => [
                    [
                        'name' => 'reference_no',
                        'type' => 'text',
                        'label' => 'Sale Reference',
                        'placeholder' => 'Enter completed sale reference (e.g. sr-20260101-123456)',
                        'required' => true,
                    ],
                ],
            ]);
        }

        $sale = Sale::where('id', $saleId)->where('sale_status', 1)->first();
        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'This sale either does not exist or status not completed!'
            ], 422);
        }

        $productSales = Product_Sale::where('sale_id', $sale->id)->get();
        $taxes = Tax::where('is_active', true)->get();

        $taxOptions = [
            ['value' => '0', 'label' => 'No Tax'],
        ];
        foreach ($taxes as $tax) {
            $taxOptions[] = [
                'value' => (string) $tax->rate,
                'label' => (string) $tax->name,
            ];
        }

        $lineCount = $productSales->count();
        $fields = [];

        $fields[] = [
            'name' => 'sale_id',
            'type' => 'hidden',
            'value' => (string) $sale->id,
        ];
        $fields[] = [
            'name' => 'line_count',
            'type' => 'hidden',
            'value' => (string) $lineCount,
        ];

        $productGroups = [];
        foreach ($productSales as $idx => $ps) {
            $product = Product::find($ps->product_id);
            $productName = $product ? $product->name : 'Product';

            // Determine display code (variant item_code if variant)
            $code = $product ? $product->code : '';
            if ($ps->variant_id) {
                $pv = ProductVariant::select('item_code')->FindExactProduct($ps->product_id, $ps->variant_id)->first();
                if ($pv && $pv->item_code) {
                    $code = $pv->item_code;
                }
            }

            $actualQty = (float) $ps->qty - (float) $ps->return_qty;
            if ($actualQty < 0) $actualQty = 0;

            $productGroups[] = [
                'type' => 'group',
                'label' => ($productName . ($code ? " ($code)" : '')),
                'items' => [
                    [
                        'type' => 'helpertext',
                        'text' => 'Available to return: ' . $actualQty,
                    ],
                    [
                        'name' => "return_selected_$idx",
                        'type' => 'checkbox',
                        'label' => 'Return this item',
                        'value' => 0,
                    ],
                    [
                        'name' => "qty_$idx",
                        'type' => 'number',
                        'label' => 'Quantity to return',
                        'value' => (string) $actualQty,
                        'keyboard_type' => 'number',
                        'required' => false,
                    ],

                    // Hidden metadata for backend consistency
                    ['name' => "product_sale_id_$idx", 'type' => 'hidden', 'value' => (string) $ps->id],
                    ['name' => "product_id_$idx", 'type' => 'hidden', 'value' => (string) $ps->product_id],
                    ['name' => "product_batch_id_$idx", 'type' => 'hidden', 'value' => (string) ($ps->product_batch_id ?? '')],
                    ['name' => "product_code_$idx", 'type' => 'hidden', 'value' => (string) $code],
                    ['name' => "net_unit_price_$idx", 'type' => 'hidden', 'value' => (string) $ps->net_unit_price],
                    ['name' => "discount_$idx", 'type' => 'hidden', 'value' => (string) $ps->discount],
                    ['name' => "tax_rate_$idx", 'type' => 'hidden', 'value' => (string) $ps->tax_rate],
                    ['name' => "imei_number_$idx", 'type' => 'hidden', 'value' => ''],
                ],
            ];
        }

        $fields[] = [
            'type' => 'group',
            'label' => 'Items',
            'items' => $productGroups,
        ];

        $fields[] = [
            'name' => 'order_tax_rate',
            'type' => 'select',
            'label' => 'Order Tax',
            'value' => '0',
            'options' => $taxOptions,
        ];

        $fields[] = [
            'name' => 'document',
            'type' => 'file',
            'label' => 'Attach Document (optional)',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'csv', 'docx', 'xlsx', 'txt'],
        ];

        $fields[] = [
            'name' => 'return_note',
            'type' => 'text',
            'label' => 'Return Note',
            'value' => '',
            'multiline' => true,
        ];

        $fields[] = [
            'name' => 'staff_note',
            'type' => 'text',
            'label' => 'Staff Note',
            'value' => '',
            'multiline' => true,
        ];

        return response()->json([
            'title' => 'Add Refund',
            'method' => 'POST',
            'submit_url' => 'return-sale',
            'fields' => $fields,
        ]);
    }

    /**
     * Resolve sale reference to a completed sale, then instruct app to navigate to the full form.
     * POST /api/return-sale/resolve-reference
     */
    public function resolveReference(Request $request): JsonResponse
    {
        $user = Auth::user();
        $role = Role::find($user->role_id);
        if (!$role || !$role->hasPermissionTo('returns-add')) {
            return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
        }

        $validator = Validator::make($request->all(), [
            'reference_no' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $sale = Sale::where([
            ['reference_no', $request->input('reference_no')],
            ['sale_status', 1],
        ])->select('id')->first();

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'This reference either does not exist or status not completed!',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sale found. Continue to refund form.',
            'navigate_url' => '/api/return-sale/create?sale_id=' . $sale->id,
            'navigate_type' => 'form',
        ]);
    }

    /**
     * Store return (refund) from app.
     * Expects scalar fields (no [] arrays) to support multipart submissions with optional document upload.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);
            if (!$role || !$role->hasPermissionTo('returns-add')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $saleId = $request->input('sale_id');
            $lineCount = (int) $request->input('line_count', 0);
            if (!$saleId || $lineCount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid request',
                    'errors' => [
                        'sale_id' => ['sale_id is required'],
                        'line_count' => ['line_count is required'],
                    ],
                ], 422);
            }

            $sale = Sale::select('id', 'warehouse_id', 'customer_id', 'biller_id', 'currency_id', 'exchange_rate', 'sale_status', 'reference_no')
                ->find($saleId);
            if (!$sale || (int) $sale->sale_status !== 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'This sale either does not exist or status not completed!',
                ], 422);
            }

            // Validate optional document extension (same as web)
            if ($request->hasFile('document')) {
                $v = Validator::make(
                    [
                        'extension' => strtolower($request->file('document')->getClientOriginalExtension()),
                    ],
                    [
                        'extension' => 'in:jpg,jpeg,png,gif,pdf,csv,docx,xlsx,txt',
                    ]
                );
                if ($v->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => $v->errors(),
                    ], 422);
                }
            }

            // Gather selected lines
            $selected = [];
            $allSelectedAndFullQty = true;

            for ($i = 0; $i < $lineCount; $i++) {
                $isSelected = (int) $request->input("return_selected_$i", 0) === 1;

                $productSaleId = $request->input("product_sale_id_$i");
                $qtyRaw = $request->input("qty_$i");

                // Determine actual qty from DB (do not trust client)
                $ps = $productSaleId ? Product_Sale::find($productSaleId) : null;
                if (!$ps || (int) $ps->sale_id !== (int) $sale->id) {
                    // If client sends bogus line ids, treat as invalid
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid line item',
                        'errors' => [
                            "product_sale_id_$i" => ['Invalid product sale line'],
                        ],
                    ], 422);
                }

                $actualQty = (float) $ps->qty - (float) $ps->return_qty;
                if ($actualQty < 0) $actualQty = 0;

                if (!$isSelected) {
                    $allSelectedAndFullQty = false;
                    continue;
                }

                $qty = is_numeric($qtyRaw) ? (float) $qtyRaw : 0.0;
                if ($qty < 1) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => [
                            "qty_$i" => ['Quantity must be at least 1'],
                        ],
                    ], 422);
                }
                if ($qty > $actualQty) {
                    $qty = $actualQty; // mimic web: cap to actual qty
                }

                if (abs($qty - $actualQty) > 0.00001) {
                    $allSelectedAndFullQty = false;
                }

                $selected[] = [
                    'idx' => $i,
                    'product_sale' => $ps,
                    'qty' => $qty,
                    'actual_qty' => $actualQty,
                ];
            }

            if (count($selected) === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select at least one item to refund',
                ], 422);
            }

            // Build payload matching web ReturnController::store()
            $data = [];
            $data['sale_id'] = $sale->id;
            $data['reference_no'] = 'rr-' . date("Ymd") . '-' . date("his");
            $data['user_id'] = $user->id;
            $data['customer_id'] = $sale->customer_id;
            $data['warehouse_id'] = $sale->warehouse_id;
            $data['biller_id'] = $sale->biller_id;
            $data['currency_id'] = $sale->currency_id;
            $data['exchange_rate'] = $sale->exchange_rate;
            $data['return_note'] = (string) $request->input('return_note', '');
            $data['staff_note'] = (string) $request->input('staff_note', '');

            $cashRegister = CashRegister::where([
                ['user_id', $data['user_id']],
                ['warehouse_id', $data['warehouse_id']],
                ['status', true],
            ])->first();
            if ($cashRegister) {
                $data['cash_register_id'] = $cashRegister->id;
            }

            $defaultAccount = Account::where('is_default', true)->first();
            if ($defaultAccount) {
                $data['account_id'] = $defaultAccount->id;
            }

            // Document upload (optional)
            if ($request->hasFile('document')) {
                $document = $request->file('document');
                $ext = pathinfo($document->getClientOriginalName(), PATHINFO_EXTENSION);
                $documentName = date("Ymdhis");
                if (!config('database.connections.saleprosaas_landlord')) {
                    $documentName = $documentName . '.' . $ext;
                } else {
                    $documentName = $this->getTenantId() . '_' . $documentName . '.' . $ext;
                }
                $document->move(public_path('documents/sale_return'), $documentName);
                $data['document'] = $documentName;
            }

            // Totals mimic web JS behavior
            $totalQty = 0.0;
            $totalDiscount = 0.0; // NOTE: web sums full line discount, not scaled by qty
            $totalTax = 0.0;
            $totalPrice = 0.0;
            $itemCount = 0;

            // Build arrays used by ReturnController::store()
            $data['is_return'] = [];
            $data['product_sale_id'] = [];
            $data['product_id'] = [];
            $data['product_batch_id'] = [];
            $data['product_code'] = [];
            $data['qty'] = [];
            $data['sale_unit'] = [];
            $data['net_unit_price'] = [];
            $data['discount'] = [];
            $data['tax_rate'] = [];
            $data['tax'] = [];
            $data['subtotal'] = [];
            $data['imei_number'] = [];

            foreach ($selected as $sel) {
                /** @var Product_Sale $ps */
                $ps = $sel['product_sale'];
                $qty = (float) $sel['qty'];

                $product = Product::find($ps->product_id);

                // Determine product code (variant item_code if variant)
                $code = $product ? $product->code : '';
                if ($ps->variant_id) {
                    $pv = ProductVariant::select('item_code')->FindExactProduct($ps->product_id, $ps->variant_id)->first();
                    if ($pv && $pv->item_code) {
                        $code = $pv->item_code;
                    }
                }

                // Determine sale unit name (web uses unit_name or "n/a")
                $unitName = 'n/a';
                if ($product && $product->type === 'standard' && $ps->sale_unit_id) {
                    $unit = Unit::select('unit_name')->find($ps->sale_unit_id);
                    if ($unit && $unit->unit_name) {
                        $unitName = $unit->unit_name;
                    }
                }

                $unitPrice = ((float) $ps->qty > 0) ? ((float) $ps->total / (float) $ps->qty) : 0.0;
                $unitTax = ((float) $ps->qty > 0) ? ((float) $ps->tax / (float) $ps->qty) : 0.0;
                $lineTax = $unitTax * $qty;
                $lineSubtotal = $unitPrice * $qty;

                $totalQty += $qty;
                $totalDiscount += (float) $ps->discount;
                $totalTax += $lineTax;
                $totalPrice += $lineSubtotal;
                $itemCount++;

                $data['is_return'][] = $ps->id;
                $data['product_sale_id'][] = $ps->id;
                $data['product_id'][] = $ps->product_id;
                $data['product_batch_id'][] = $ps->product_batch_id;
                $data['product_code'][] = $code;
                $data['qty'][] = $qty;
                $data['sale_unit'][] = $unitName;
                $data['net_unit_price'][] = $ps->net_unit_price;
                $data['discount'][] = $ps->discount;
                $data['tax_rate'][] = $ps->tax_rate;
                $data['tax'][] = $lineTax;
                $data['subtotal'][] = $lineSubtotal;
                $data['imei_number'][] = ''; // IMEI selection not implemented in app yet
            }

            $data['total_qty'] = $totalQty;
            $data['total_discount'] = round($totalDiscount, config('decimal'));
            $data['total_tax'] = round($totalTax, config('decimal'));
            $data['total_price'] = round($totalPrice, config('decimal'));
            $data['item'] = $itemCount;

            $orderTaxRate = (float) $request->input('order_tax_rate', 0);
            $data['order_tax_rate'] = $orderTaxRate;
            $orderTax = $totalPrice * ($orderTaxRate / 100.0);
            $data['order_tax'] = round($orderTax, config('decimal'));
            $data['grand_total'] = round($totalPrice + $orderTax, config('decimal'));

            $data['change_sale_status'] = $allSelectedAndFullQty ? 1 : 0;

            // Create return
            $lims_return_data = Returns::create($data);

            // Prepare mail data (same keys as web)
            $lims_customer_data = Customer::find($data['customer_id']);
            $mail_data = [
                'email' => $lims_customer_data ? $lims_customer_data->email : null,
                'reference_no' => $lims_return_data->reference_no,
                'total_qty' => $lims_return_data->total_qty,
                'total_price' => $lims_return_data->total_price,
                'order_tax' => $lims_return_data->order_tax,
                'order_tax_rate' => $lims_return_data->order_tax_rate,
                'grand_total' => $lims_return_data->grand_total,
            ];

            // Apply stock/accounting logic (copied from web ReturnController::store)
            $product_sale_ids = $data['is_return'];
            $imei_number = $data['imei_number'];
            $product_batch_id = $data['product_batch_id'];
            $product_code = $data['product_code'];
            $qtyArr = $data['qty'];
            $sale_unit = $data['sale_unit'];
            $net_unit_price = $data['net_unit_price'];
            $discount = $data['discount'];
            $tax_rate = $data['tax_rate'];
            $tax = $data['tax'];
            $total = $data['subtotal'];

            foreach ($product_sale_ids as $product_sale_id) {
                $key = array_search($product_sale_id, $data['product_sale_id']);
                $pro_id = $data['product_id'][$key];
                $lims_product_data = Product::find($pro_id);
                $variant_id = null;

                if ($sale_unit[$key] != 'n/a') {
                    $lims_sale_unit_data = Unit::where('unit_name', $sale_unit[$key])->first();
                    $sale_unit_id = $lims_sale_unit_data ? $lims_sale_unit_data->id : 0;
                    $quantity = $qtyArr[$key];
                    if ($lims_sale_unit_data) {
                        if ($lims_sale_unit_data->operator == '*') {
                            $quantity = $qtyArr[$key] * $lims_sale_unit_data->operation_value;
                        } elseif ($lims_sale_unit_data->operator == '/') {
                            $quantity = $qtyArr[$key] / $lims_sale_unit_data->operation_value;
                        }
                    }

                    if ($lims_product_data && $lims_product_data->is_variant) {
                        $lims_product_variant_data = ProductVariant::select('id', 'variant_id', 'qty')
                            ->FindExactProductWithCode($pro_id, $product_code[$key])
                            ->first();
                        $lims_product_warehouse_data = Product_Warehouse::FindProductWithVariant($pro_id, $lims_product_variant_data->variant_id, $data['warehouse_id'])->first();
                        $lims_product_variant_data->qty += $quantity;
                        $lims_product_variant_data->save();
                        $variant_data = Variant::find($lims_product_variant_data->variant_id);
                        $variant_id = $variant_data ? $variant_data->id : null;
                    } elseif (!empty($product_batch_id[$key])) {
                        $lims_product_warehouse_data = Product_Warehouse::where([
                            ['product_batch_id', $product_batch_id[$key]],
                            ['warehouse_id', $data['warehouse_id']],
                        ])->first();
                        $lims_product_batch_data = ProductBatch::find($product_batch_id[$key]);
                        if ($lims_product_batch_data) {
                            $lims_product_batch_data->qty += $quantity;
                            $lims_product_batch_data->save();
                        }
                    } else {
                        $lims_product_warehouse_data = Product_Warehouse::FindProductWithoutVariant($pro_id, $data['warehouse_id'])->first();
                    }

                    if ($lims_product_data) {
                        $lims_product_data->qty += $quantity;
                        $lims_product_data->save();
                    }
                    if (isset($lims_product_warehouse_data) && $lims_product_warehouse_data) {
                        $lims_product_warehouse_data->qty += $quantity;
                        $lims_product_warehouse_data->save();
                    }
                } else {
                    // Non-standard product types: keep behavior consistent with web controller
                    // (Combo products adjust child stock on return)
                    if ($lims_product_data && $lims_product_data->type === 'combo') {
                        $product_list = explode(",", (string) $lims_product_data->product_list);
                        $variant_list = $lims_product_data->variant_list ? explode(",", (string) $lims_product_data->variant_list) : [];
                        $qty_list = explode(",", (string) $lims_product_data->qty_list);

                        foreach ($product_list as $index => $child_id) {
                            $child_id = (int) $child_id;
                            if (!$child_id) continue;

                            $child_data = Product::find($child_id);
                            if (!$child_data) continue;

                            $child_warehouse_data = null;
                            $childQtyDelta = (float) $qtyArr[$key] * (float) ($qty_list[$index] ?? 0);

                            if (count($variant_list) && !empty($variant_list[$index])) {
                                $child_variant_id = (int) $variant_list[$index];
                                $child_product_variant_data = ProductVariant::where([
                                    ['product_id', $child_id],
                                    ['variant_id', $child_variant_id],
                                ])->first();

                                $child_warehouse_data = Product_Warehouse::where([
                                    ['product_id', $child_id],
                                    ['variant_id', $child_variant_id],
                                    ['warehouse_id', $data['warehouse_id']],
                                ])->first();

                                if ($child_product_variant_data) {
                                    $child_product_variant_data->qty += $childQtyDelta;
                                    $child_product_variant_data->save();
                                }
                            } else {
                                $child_warehouse_data = Product_Warehouse::where([
                                    ['product_id', $child_id],
                                    ['warehouse_id', $data['warehouse_id']],
                                ])->first();
                            }

                            $child_data->qty += $childQtyDelta;
                            $child_data->save();

                            if (isset($child_warehouse_data) && $child_warehouse_data) {
                                $child_warehouse_data->qty += $childQtyDelta;
                                $child_warehouse_data->save();
                            }
                        }
                    }
                    $sale_unit_id = 0;
                }

                // add imei number if available
                if (!empty($imei_number[$key]) && !str_contains($imei_number[$key], "null") && isset($lims_product_warehouse_data) && $lims_product_warehouse_data) {
                    if ($lims_product_warehouse_data->imei_number) {
                        $lims_product_warehouse_data->imei_number .= ',' . $imei_number[$key];
                    } else {
                        $lims_product_warehouse_data->imei_number = $imei_number[$key];
                    }
                    $lims_product_warehouse_data->save();
                }

                // Mail product rows
                if ($lims_product_data && $lims_product_data->is_variant && isset($variant_data) && $variant_data) {
                    $mail_data['products'][$key] = $lims_product_data->name . ' [' . $variant_data->name . ']';
                } else {
                    $mail_data['products'][$key] = $lims_product_data ? $lims_product_data->name : 'Product';
                }

                $mail_data['unit'][$key] = (!empty($sale_unit_id) && isset($lims_sale_unit_data) && $lims_sale_unit_data) ? $lims_sale_unit_data->unit_code : '';
                $mail_data['qty'][$key] = $qtyArr[$key];
                $mail_data['total'][$key] = $total[$key];

                ProductReturn::insert([
                    'return_id' => $lims_return_data->id,
                    'product_id' => $pro_id,
                    'product_batch_id' => $product_batch_id[$key],
                    'variant_id' => $variant_id,
                    'imei_number' => $imei_number[$key],
                    'qty' => $qtyArr[$key],
                    'sale_unit_id' => $sale_unit_id,
                    'net_unit_price' => $net_unit_price[$key],
                    'discount' => $discount[$key],
                    'tax_rate' => $tax_rate[$key],
                    'tax' => $tax[$key],
                    'total' => $total[$key],
                    'created_at' => \Carbon\Carbon::now(),
                    'updated_at' => \Carbon\Carbon::now(),
                ]);

                $product_sale_data = Product_Sale::where([
                    ['product_id', $pro_id],
                    ['sale_id', $data['sale_id']],
                ])->select('id', 'return_qty')->first();
                if ($product_sale_data) {
                    $product_sale_data->return_qty += $qtyArr[$key];
                    $product_sale_data->save();
                }
            }

            $message = 'Return created successfully';
            if (!empty($data['change_sale_status'])) {
                $sale->update(['sale_status' => 4]);
            }

            $mail_setting = MailSetting::latest()->first();
            if (!empty($mail_data['email']) && $mail_setting) {
                $this->setMailInfo($mail_setting);
                try {
                    Mail::to($mail_data['email'])->send(new ReturnDetails($mail_data));
                } catch (\Exception $e) {
                    $message = 'Return created successfully. Please setup your mail setting to send mail.';
                }
            }

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        } catch (\Exception $e) {
            Log::error('Return sale store error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create return',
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
}
