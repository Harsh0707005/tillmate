<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\SaleController as WebSaleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

class SaleController extends Controller
{
    /**
     * Generate invoice reference like web SaleController.
     * Copied (with minor adaptations) to keep numbering consistent.
     */
    private function generateInvoiceName($default)
    {
        $invoice_settings = \App\Models\InvoiceSetting::active_setting();
        if (!$invoice_settings) {
            return $default . date("Ymd") . '-' . date("his");
        }
        $invoice_schema = \App\Models\InvoiceSchema::latest()->first();
        $show_active_status = json_decode($invoice_settings->show_column ?? '');
        $prefix = $invoice_settings->prefix ?? $default;

        if (isset($show_active_status) && $show_active_status->active_generat_settings == 1) {
            if ($invoice_settings->numbering_type == "sequential") {
                if ($invoice_schema == null) {
                    \App\Models\InvoiceSchema::query()->create(['last_invoice_number' => $invoice_settings->start_number]);
                    return $prefix . '-' . $invoice_settings->start_number;
                } else {
                    $invoice_schema->update(['last_invoice_number' => $invoice_schema->last_invoice_number + 1]);
                    return $prefix . '-' . ($invoice_schema->last_invoice_number + 1);
                }
            } elseif ($invoice_settings->numbering_type == "random") {
                return $prefix . '-' . rand($invoice_settings->start_number, str_repeat('9', (int) $invoice_settings->number_of_digit));
            } else {
                return $prefix . date("Ymd") . '-' . date("his");
            }
        } else {
            return $prefix . date("Ymd") . '-' . date("his");
        }
    }

    private function tenantPrefix()
    {
        // Match web behavior where documents are prefixed in landlord mode.
        if (!config('database.connections.saleprosaas_landlord')) {
            return null;
        }
        try {
            if (function_exists('tenant')) {
                return tenant('id');
            }
        } catch (\Throwable $e) {
            // ignore
        }
        return null;
    }
    /**
     * Prepare request with required data for web controller
     */
    private function prepareRequest(Request $request)
    {
        // Convert GET request to POST format expected by saleData
        if ($request->isMethod('get')) {
            // Set default date range if not provided
            if (!$request->has('starting_date')) {
                $request->merge(['starting_date' => date('Y-m-01')]);
            }
            if (!$request->has('ending_date')) {
                $request->merge(['ending_date' => date('Y-m-d')]);
            }
            if (!$request->has('draw')) {
                $request->merge(['draw' => 1]);
            }
            if (!$request->has('start')) {
                $request->merge(['start' => 0]);
            }
            if (!$request->has('length')) {
                $request->merge(['length' => 10]);
            }
            if (!$request->has('order.0.column')) {
                $request->merge(['order' => [['column' => 1, 'dir' => 'desc']]]);
            }
        }
        
        // Add all_permission array if not present (required by web controller)
        if (!$request->has('all_permission') || !is_array($request->input('all_permission'))) {
            $all_permission = [];
            if (Auth::check() && Auth::user()->role_id) {
                $role = Role::find(Auth::user()->role_id);
                if ($role) {
                    // Get permissions directly from the role model
                    $permissions = $role->permissions;
                    foreach ($permissions as $permission) {
                        $all_permission[] = $permission->name;
                    }
                }
            }
            if (empty($all_permission)) {
                $all_permission[] = 'dummy text';
            }
            $request->merge(['all_permission' => $all_permission]);
        }
        
        return $request;
    }
    
    /**
     * Display a listing of sales (DataTables format)
     * Uses the same method as web to ensure consistency
     */
    public function index(Request $request)
    {
        \Log::info('[API] SaleController: index called', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'has_starting_date' => $request->has('starting_date'),
            'has_ending_date' => $request->has('ending_date'),
            'starting_date' => $request->input('starting_date'),
            'ending_date' => $request->input('ending_date'),
            'has_draw' => $request->has('draw'),
            'has_start' => $request->has('start'),
            'has_length' => $request->has('length')
        ]);
        
        $request = $this->prepareRequest($request);
        
        \Log::info('[API] SaleController: Request prepared', [
            'starting_date' => $request->input('starting_date'),
            'ending_date' => $request->input('ending_date'),
            'draw' => $request->input('draw'),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'has_all_permission' => $request->has('all_permission')
        ]);
        
        // Use output buffering to capture the web controller's echo output
        ob_start();
        try {
            $webController = app(WebSaleController::class);
            $webController->saleData($request);
            $output = ob_get_clean();
            
            \Log::info('[API] SaleController: Web controller output captured', [
                'output_length' => strlen($output),
                'output_preview' => substr($output, 0, 200),
                'is_json' => json_decode($output) !== null
            ]);

            // Parse the DataTables response
            $jsonData = json_decode($output, true);

            // Transform DataTables format to Flutter app format
            if ($jsonData && isset($jsonData['data']) && is_array($jsonData['data']) && !empty($jsonData['data'])) {
                // Extract columns from first data row
                $firstRow = $jsonData['data'][0];
                $columns = [];
                foreach (array_keys($firstRow) as $key) {
                    // Skip internal keys
                    if (!in_array($key, ['sale', 'purchase', 'return', 'options'])) {
                        $columns[] = [
                            'name' => $key,
                            'label' => ucfirst(str_replace('_', ' ', $key)),
                            'type' => 'text'
                        ];
                    }
                }

                // Add manage column with actions
                $columns[] = [
                    'name' => 'manage',
                    'label' => 'Manage',
                    'type' => 'row',
                    'children' => [
                        [
                            'type' => 'action',
                            'icon' => 'view',
                            'action' => [
                                'type' => 'sale_items',
                                'api_url' => '/api/sales/{id}'
                            ]
                        ]
                    ]
                ];

                // Transform data rows - remove HTML and clean up
                $rows = [];
                foreach ($jsonData['data'] as $row) {
                    $cleanRow = [];
                    foreach ($row as $key => $value) {
                        // Skip internal keys
                        if (!in_array($key, ['sale', 'purchase', 'return', 'options'])) {
                            // Remove HTML tags
                            $cleanValue = strip_tags($value);
                            // Decode HTML entities
                            $cleanValue = html_entity_decode($cleanValue, ENT_QUOTES, 'UTF-8');
                            $cleanRow[$key] = $cleanValue;
                        }
                    }

                    $rows[] = $cleanRow;
                }
                
                // Build response in Flutter app format
                $transformedData = [
                    'title' => 'Sales',
                    'rows' => $rows,
                    'columns' => $columns,
                    'draw' => $jsonData['draw'] ?? 1,
                    'recordsTotal' => $jsonData['recordsTotal'] ?? count($rows),
                    'recordsFiltered' => $jsonData['recordsFiltered'] ?? count($rows),
                ];
                
                \Log::info('[API] SaleController: Response transformed', [
                    'rows_count' => count($rows),
                    'columns_count' => count($columns),
                    'column_names' => array_column($columns, 'name')
                ]);
                
                return response()->json($transformedData)
                    ->header('X-API-Version', '2.0')
                    ->header('X-Debug-Source', 'Api\SaleController');
            }
            
            // If no data or invalid format, return empty structure
            $emptyData = [
                'title' => 'Sales',
                'rows' => [],
                'columns' => [],
                'draw' => isset($jsonData['draw']) ? (int)$jsonData['draw'] : 1,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
            ];
            
            \Log::info('[API] SaleController: No data found, returning empty structure');
            return response()->json($emptyData)
                ->header('X-API-Version', '2.0')
                ->header('X-Debug-Source', 'Api\SaleController');
        } catch (\Exception $e) {
            ob_end_clean();
            \Log::error('[API] SaleController: Error calling web controller', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'draw' => intval($request->input('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'Failed to fetch data: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Handle POST requests to sale-data endpoint
     * Delegates to web controller to ensure consistency
     */
    public function saleData(Request $request)
    {
        \Log::info('[API] SaleController: saleData called', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'has_starting_date' => $request->has('starting_date'),
            'has_ending_date' => $request->has('ending_date'),
            'starting_date' => $request->input('starting_date'),
            'ending_date' => $request->input('ending_date')
        ]);
        
        $request = $this->prepareRequest($request);
        
        // Use output buffering to capture the web controller's echo output
        ob_start();
        try {
            $webController = app(WebSaleController::class);
            $webController->saleData($request);
            $output = ob_get_clean();
            
            \Log::info('[API] SaleController: Web controller output captured (saleData)', [
                'output_length' => strlen($output),
                'output_preview' => substr($output, 0, 200),
                'is_json' => json_decode($output) !== null
            ]);
            
            // Parse the DataTables response
            $jsonData = json_decode($output, true);

            // Transform DataTables format to Flutter app format
            if ($jsonData && isset($jsonData['data']) && is_array($jsonData['data']) && !empty($jsonData['data'])) {
                // Extract columns from first data row
                $firstRow = $jsonData['data'][0];
                $columns = [];
                foreach (array_keys($firstRow) as $key) {
                    // Skip internal keys
                    if (!in_array($key, ['sale', 'purchase', 'return', 'options'])) {
                        $columns[] = [
                            'name' => $key,
                            'label' => ucfirst(str_replace('_', ' ', $key)),
                            'type' => 'text'
                        ];
                    }
                }

                // Add manage column with actions
                $columns[] = [
                    'name' => 'manage',
                    'label' => 'Manage',
                    'type' => 'row',
                    'children' => [
                        [
                            'type' => 'action',
                            'icon' => 'view',
                            'action' => [
                                'type' => 'sale_items',
                                'api_url' => '/api/sales/{id}'
                            ]
                        ]
                    ]
                ];

                // Transform data rows - remove HTML and clean up
                $rows = [];
                foreach ($jsonData['data'] as $row) {
                    $cleanRow = [];
                    foreach ($row as $key => $value) {
                        // Skip internal keys
                        if (!in_array($key, ['sale', 'purchase', 'return', 'options'])) {
                            // Remove HTML tags
                            $cleanValue = strip_tags($value);
                            // Decode HTML entities
                            $cleanValue = html_entity_decode($cleanValue, ENT_QUOTES, 'UTF-8');
                            $cleanRow[$key] = $cleanValue;
                        }
                    }

                    $rows[] = $cleanRow;
                }

                // Build response in Flutter app format
                $transformedData = [
                    'title' => 'Sales',
                    'rows' => $rows,
                    'columns' => $columns,
                    'draw' => $jsonData['draw'] ?? 1,
                    'recordsTotal' => $jsonData['recordsTotal'] ?? count($rows),
                    'recordsFiltered' => $jsonData['recordsFiltered'] ?? count($rows),
                ];

                \Log::info('[API] SaleController: Response transformed (saleData)', [
                    'rows_count' => count($rows),
                    'columns_count' => count($columns),
                    'column_names' => array_column($columns, 'name')
                ]);
                
                return response()->json($transformedData)
                    ->header('X-API-Version', '2.0')
                    ->header('X-Debug-Source', 'Api\SaleController@saleData');
            }
            
            // If no data or invalid format, return empty structure
            $emptyData = [
                'title' => 'Sales',
                'rows' => [],
                'columns' => [],
                'draw' => isset($jsonData['draw']) ? (int)$jsonData['draw'] : 1,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
            ];
            
            \Log::info('[API] SaleController: No data found, returning empty structure (saleData)');
            return response()->json($emptyData)
                ->header('X-API-Version', '2.0')
                ->header('X-Debug-Source', 'Api\SaleController@saleData');
        } catch (\Exception $e) {
            ob_end_clean();
            \Log::error('[API] SaleController: Error calling web controller (saleData)', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'draw' => intval($request->input('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'Failed to fetch data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        \Log::info('[API] SaleController: store called', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'data' => $request->all(),
        ]);

        DB::beginTransaction();
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Validate request
            $validated = $request->validate([
                'customer_id' => 'required|integer|exists:customers,id',
                'warehouse_id' => 'required|integer|exists:warehouses,id',
                'biller_id' => 'nullable|integer|exists:billers,id',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|integer|exists:products,id',
                'items.*.product_code' => 'nullable|string',
                'items.*.product_batch_id' => 'nullable|integer',
                'items.*.variant_id' => 'nullable|integer',
                'items.*.imei_number' => 'nullable|string',
                'items.*.qty' => 'required|numeric|min:0.01',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.discount' => 'nullable|numeric|min:0',
                'items.*.tax_rate' => 'nullable|numeric|min:0',
                'items.*.tax' => 'nullable|numeric|min:0',
                'items.*.unit' => 'nullable|string',
                'items.*.name' => 'nullable|string',
                'items.*.image' => 'nullable|string',
                'payment_method' => 'required|string',
                'paid_amount' => 'required|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'order_discount' => 'nullable|numeric|min:0',
                'order_tax' => 'nullable|numeric|min:0',
                'shipping_cost' => 'nullable|numeric|min:0',
                'coupon_id' => 'nullable|integer',
                'coupon_discount' => 'nullable|numeric|min:0',
                'note' => 'nullable|string',
                'staff_note' => 'nullable|string',
                'sale_status' => 'nullable|integer|in:1,2,3,5', // 1=Completed, 2=Pending, 3=Draft/Held, 5=Processing
                'reference_no' => 'nullable|string|max:191|unique:sales',
            ]);

            // Calculate totals
            $totalQty = 0;
            $totalPrice = 0;
            $totalDiscount = $request->input('order_discount', 0);
            $totalTax = $request->input('order_tax', 0);

            foreach ($validated['items'] as $item) {
                $totalQty += $item['qty'];
                $itemTotal = $item['qty'] * $item['price'];
                $itemDiscount = $item['discount'] ?? 0;
                $itemTax = $item['tax'] ?? 0;
                $totalPrice += ($itemTotal - $itemDiscount + $itemTax);
            }

            $grandTotal = $validated['total_amount'];
            $paidAmount = $validated['paid_amount'];
            $shippingCost = $request->input('shipping_cost', 0);
            $couponDiscount = $request->input('coupon_discount', 0);

            // Determine payment status
            // 1=pending, 2=partial, 3=due, 4=paid
            if ($paidAmount >= $grandTotal) {
                $paymentStatus = 4; // Paid
            } elseif ($paidAmount > 0) {
                $paymentStatus = 2; // Partial
            } else {
                $paymentStatus = 3; // Due
            }

            // Get cash register if available
            $cashRegisterId = null;
            $cashRegister = \App\Models\CashRegister::where([
                ['user_id', $user->id],
                ['warehouse_id', $validated['warehouse_id']],
                ['status', true]
            ])->first();
            if ($cashRegister) {
                $cashRegisterId = $cashRegister->id;
            }

            // Generate reference number if not provided
            $referenceNo = $validated['reference_no'] ?? 'posr-' . date('Ymd') . '-' . date('His') . '-' . rand(100, 999);

            // Get biller
            $billerId = $validated['biller_id'] ?? null;
            if (!$billerId) {
                $biller = \App\Models\Biller::where('is_active', true)->first();
                $billerId = $biller ? $biller->id : 1;
            }

            // Handle coupon if provided
            if (!empty($validated['coupon_id'])) {
                $coupon = \App\Models\Coupon::find($validated['coupon_id']);
                if ($coupon) {
                    $coupon->used += 1;
                    $coupon->save();
                }
            }

            // Create sale record
            $saleData = [
                'reference_no' => $referenceNo,
                'user_id' => $user->id,
                'customer_id' => $validated['customer_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'biller_id' => $billerId,
                'cash_register_id' => $cashRegisterId,
                'item' => count($validated['items']),
                'total_qty' => $totalQty,
                'total_discount' => $totalDiscount,
                'total_tax' => $totalTax,
                'total_price' => $totalPrice,
                'grand_total' => $grandTotal,
                'order_tax_rate' => 0,
                'order_tax' => $totalTax,
                'order_discount' => $totalDiscount,
                'order_discount_type' => 'Flat',
                'coupon_id' => $validated['coupon_id'] ?? null,
                'coupon_discount' => $couponDiscount,
                'shipping_cost' => $shippingCost,
                'sale_status' => $request->input('sale_status', 1),
                'payment_status' => $paymentStatus,
                'paid_amount' => $paidAmount,
                'sale_note' => $validated['note'] ?? null,
                'staff_note' => $validated['staff_note'] ?? null,
                'created_at' => now(),
            ];

            $sale = \App\Models\Sale::create($saleData);

            \Log::info('[API] SaleController: Sale created', [
                'sale_id' => $sale->id,
                'reference_no' => $sale->reference_no,
            ]);

            // Get customer for reward points
            $customer = \App\Models\Customer::find($validated['customer_id']);

            // Check reward points eligibility
            $rewardPointSetting = \App\Models\RewardPointSetting::latest()->first();
            if ($rewardPointSetting && $rewardPointSetting->is_active && $grandTotal >= $rewardPointSetting->minimum_amount) {
                $points = (int)($grandTotal / $rewardPointSetting->per_point_amount);
                $customer->points += $points;
                $customer->save();
            }

            // Create product sale records
            foreach ($validated['items'] as $item) {
                $product = \App\Models\Product::find($item['product_id']);
                if (!$product) {
                    continue;
                }

                // Determine sale unit and get quantity multiplier
                $saleUnitId = null;
                $quantity = $item['qty'];
                $unitOperator = '*';
                $unitOperationValue = 1;

                if (!empty($item['unit']) && $item['unit'] != 'n/a') {
                    $unit = \App\Models\Unit::where('unit_name', $item['unit'])
                        ->orWhere('unit_code', $item['unit'])
                        ->first();
                    if ($unit) {
                        $saleUnitId = $unit->id;
                        $unitOperator = $unit->operator;
                        $unitOperationValue = $unit->operation_value;
                        
                        // Calculate actual quantity for inventory deduction
                        if ($unitOperator == '*') {
                            $quantity = $item['qty'] * $unitOperationValue;
                        } elseif ($unitOperator == '/') {
                            $quantity = $item['qty'] / $unitOperationValue;
                        }
                    }
                }

                $netUnitPrice = $item['price'];
                $discount = $item['discount'] ?? 0;
                $taxRate = $item['tax_rate'] ?? 0;
                $tax = $item['tax'] ?? 0;
                $subtotal = ($item['qty'] * $netUnitPrice) - $discount + $tax;

                // Handle product variants
                $variantId = null;
                if ($product->is_variant && !empty($item['product_code'])) {
                    $productVariant = \App\Models\ProductVariant::select('id', 'variant_id', 'qty')
                        ->where('product_id', $item['product_id'])
                        ->whereHas('product', function($query) use ($item) {
                            $query->where('code', $item['product_code']);
                        })
                        ->orWhere(function($query) use ($item) {
                            $query->where('item_code', $item['product_code']);
                        })
                        ->first();
                    
                    if ($productVariant) {
                        $variantId = $productVariant->variant_id;
                    }
                } elseif (!empty($item['variant_id'])) {
                    $variantId = $item['variant_id'];
                }

                $productSaleData = [
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'product_batch_id' => $item['product_batch_id'] ?? null,
                    'variant_id' => $variantId,
                    'imei_number' => $item['imei_number'] ?? null,
                    'qty' => $item['qty'],
                    'sale_unit_id' => $saleUnitId,
                    'net_unit_price' => $netUnitPrice,
                    'discount' => $discount,
                    'tax_rate' => $taxRate,
                    'tax' => $tax,
                    'total' => $subtotal,
                ];

                \App\Models\Product_Sale::create($productSaleData);

                // Update inventory (skip for draft/held/pending transactions)
                $saleStatus = $request->input('sale_status', 1);
                if ($saleStatus == 1) { // Only for completed sales
                    // Update main product quantity
                    $product->qty -= $quantity;
                    $product->save();

                    // Update product variant quantity if exists
                    if ($variantId) {
                        $productVariant = \App\Models\ProductVariant::where([
                            ['product_id', $item['product_id']],
                            ['variant_id', $variantId]
                        ])->first();
                        
                        if ($productVariant) {
                            $productVariant->qty -= $quantity;
                            $productVariant->save();
                        }

                        // Update warehouse variant quantity
                        $productWarehouse = \App\Models\Product_Warehouse::where([
                            ['product_id', $item['product_id']],
                            ['variant_id', $variantId],
                            ['warehouse_id', $validated['warehouse_id']],
                        ])->first();
                    } elseif (!empty($item['product_batch_id'])) {
                        // Update batch quantity
                        $productBatch = \App\Models\ProductBatch::find($item['product_batch_id']);
                        if ($productBatch) {
                            $productBatch->qty -= $quantity;
                            $productBatch->save();
                        }

                        // Update warehouse batch quantity
                        $productWarehouse = \App\Models\Product_Warehouse::where([
                            ['product_batch_id', $item['product_batch_id']],
                            ['warehouse_id', $validated['warehouse_id']],
                        ])->first();
                    } else {
                        // Update warehouse quantity (no variant, no batch)
                        $productWarehouse = \App\Models\Product_Warehouse::where([
                            ['product_id', $item['product_id']],
                            ['warehouse_id', $validated['warehouse_id']],
                        ])->whereNull('variant_id')->first();
                    }

                    if ($productWarehouse) {
                        $productWarehouse->qty -= $quantity;
                        $productWarehouse->save();

                        // Handle IMEI number deduction if provided
                        if (!empty($item['imei_number']) && $productWarehouse->imei_number) {
                            $imeiNumbers = explode(',', $item['imei_number']);
                            $allImeiNumbers = explode(',', $productWarehouse->imei_number);
                            foreach ($imeiNumbers as $number) {
                                if (($key = array_search(trim($number), $allImeiNumbers)) !== false) {
                                    unset($allImeiNumbers[$key]);
                                }
                            }
                            $productWarehouse->imei_number = implode(',', $allImeiNumbers);
                            $productWarehouse->save();
                        }
                    }
                }
            }

            // Create payment record if paid
            if ($paidAmount > 0) {
                // Determine paying method
                $paymentMethod = strtolower($validated['payment_method']);
                $payingMethod = 'Cash';
                
                // Map common payment method strings
                if (strpos($paymentMethod, 'qr') !== false || strpos($paymentMethod, 'powertranz') !== false) {
                    $payingMethod = 'QR';
                } elseif (strpos($paymentMethod, 'card') !== false || strpos($paymentMethod, 'credit') !== false) {
                    $payingMethod = 'Credit Card';
                } elseif (strpos($paymentMethod, 'wallet') !== false || strpos($paymentMethod, 'deposit') !== false) {
                    $payingMethod = 'Deposit';
                    // Deduct from customer deposit balance
                    $customer->expense += $paidAmount;
                    $customer->save();
                } elseif (strpos($paymentMethod, 'gift') !== false || strpos($paymentMethod, 'giftcard') !== false) {
                    $payingMethod = 'Gift Card';
                    // Handle gift card deduction if gift_card_id is provided
                    if ($request->has('gift_card_id')) {
                        $giftCard = \App\Models\GiftCard::find($request->gift_card_id);
                        if ($giftCard) {
                            $giftCard->expense += $paidAmount;
                            $giftCard->save();
                        }
                    }
                } elseif (strpos($paymentMethod, 'cheque') !== false) {
                    $payingMethod = 'Cheque';
                } elseif (strpos($paymentMethod, 'paypal') !== false) {
                    $payingMethod = 'Paypal';
                } elseif (strpos($paymentMethod, 'points') !== false) {
                    $payingMethod = 'Points';
                    // Deduct points from customer
                    if ($request->has('used_points')) {
                        $customer->points -= $request->used_points;
                        $customer->save();
                    }
                }

                // Get default account
                $account = \App\Models\Account::where('is_default', true)->first();
                $accountId = $account ? $account->id : 1;

                $paymentData = [
                    'payment_reference' => 'spr-' . date('Ymd') . '-' . date('His'),
                    'user_id' => $user->id,
                    'sale_id' => $sale->id,
                    'account_id' => $accountId,
                    'cash_register_id' => $cashRegisterId,
                    'amount' => $paidAmount,
                    'change' => max(0, $paidAmount - $grandTotal),
                    'paying_method' => $payingMethod,
                    'payment_note' => $validated['note'] ?? null,
                ];

                \App\Models\Payment::create($paymentData);

                \Log::info('[API] SaleController: Payment created', [
                    'sale_id' => $sale->id,
                    'amount' => $paidAmount,
                    'method' => $payingMethod,
                ]);
            }

            DB::commit();

            $saleStatus = $request->input('sale_status', 1);
            $message = $saleStatus == 3 ? 'Sale successfully added to draft' : 'Sale created successfully';

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'sale_id' => $sale->id,
                    'reference_no' => $sale->reference_no,
                    'grand_total' => $grandTotal,
                    'paid_amount' => $paidAmount,
                    'change' => max(0, $paidAmount - $grandTotal),
                    'payment_status' => $paymentStatus == 4 ? 'Paid' : ($paymentStatus == 2 ? 'Partial' : 'Due'),
                ],
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            \Log::error('[API] SaleController: Validation error', [
                'errors' => $e->errors(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('[API] SaleController: Error creating sale', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create sale: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Today's sale summary for POS quick actions
     */
    public function todaySale()
    {
        try {
            $data = [];
            $data['total_sale_amount'] = \App\Models\Sale::whereDate('created_at', date("Y-m-d"))->sum('grand_total');
            $data['total_payment'] = \App\Models\Payment::whereDate('created_at', date("Y-m-d"))->sum('amount');
            $data['cash_payment'] = \App\Models\Payment::where('paying_method', 'Cash')->whereDate('created_at', date("Y-m-d"))->sum('amount');
            $data['credit_card_payment'] = \App\Models\Payment::where('paying_method', 'Credit Card')->whereDate('created_at', date("Y-m-d"))->sum('amount');
            $data['gift_card_payment'] = \App\Models\Payment::where('paying_method', 'Gift Card')->whereDate('created_at', date("Y-m-d"))->sum('amount');
            $data['deposit_payment'] = \App\Models\Payment::where('paying_method', 'Deposit')->whereDate('created_at', date("Y-m-d"))->sum('amount');
            $data['cheque_payment'] = \App\Models\Payment::where('paying_method', 'Cheque')->whereDate('created_at', date("Y-m-d"))->sum('amount');
            $data['paypal_payment'] = \App\Models\Payment::where('paying_method', 'Paypal')->whereDate('created_at', date("Y-m-d"))->sum('amount');
            $data['total_sale_return'] = \App\Models\Returns::whereDate('created_at', date("Y-m-d"))->sum('grand_total');
            $data['total_expense'] = \App\Models\Expense::whereDate('created_at', date("Y-m-d"))->sum('amount');
            $data['total_cash'] = $data['total_payment'] - ($data['total_sale_return'] + $data['total_expense']);

            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: todaySale error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Today's profit summary for POS quick actions
     */
    public function todayProfit($warehouse_id)
    {
        try {
            if ($warehouse_id == 0) {
                $product_sale_data = \App\Models\Product_Sale::select(DB::raw('product_id, product_batch_id, sum(qty) as sold_qty, sum(total) as sold_amount'))
                    ->whereDate('created_at', date("Y-m-d"))
                    ->groupBy('product_id', 'product_batch_id')
                    ->get();
            } else {
                $product_sale_data = \App\Models\Sale::join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                    ->select(DB::raw('product_sales.product_id, product_sales.product_batch_id, sum(product_sales.qty) as sold_qty, sum(product_sales.total) as sold_amount'))
                    ->where('sales.warehouse_id', $warehouse_id)
                    ->whereDate('sales.created_at', date("Y-m-d"))
                    ->groupBy('product_sales.product_id', 'product_sales.product_batch_id')
                    ->get();
            }

            $product_revenue = 0;
            $product_cost = 0;
            $profit = 0;

            foreach ($product_sale_data as $product_sale) {
                if ($warehouse_id == 0) {
                    if ($product_sale->product_batch_id) {
                        $product_purchase_data = \App\Models\ProductPurchase::where([
                            ['product_id', $product_sale->product_id],
                            ['product_batch_id', $product_sale->product_batch_id]
                        ])->get();
                    } else {
                        $product_purchase_data = \App\Models\ProductPurchase::where('product_id', $product_sale->product_id)->get();
                    }
                } else {
                    if ($product_sale->product_batch_id) {
                        $product_purchase_data = \App\Models\Purchase::join('product_purchases', 'purchases.id', '=', 'product_purchases.purchase_id')
                            ->where([
                                ['product_purchases.product_id', $product_sale->product_id],
                                ['product_purchases.product_batch_id', $product_sale->product_batch_id],
                                ['purchases.warehouse_id', $warehouse_id]
                            ])->select('product_purchases.*')->get();
                    } else {
                        $product_purchase_data = \App\Models\Purchase::join('product_purchases', 'purchases.id', '=', 'product_purchases.purchase_id')
                            ->where([
                                ['product_purchases.product_id', $product_sale->product_id],
                                ['purchases.warehouse_id', $warehouse_id]
                            ])->select('product_purchases.*')->get();
                    }
                }

                $purchased_qty = 0;
                $purchased_amount = 0;
                $sold_qty = $product_sale->sold_qty;
                $product_revenue += $product_sale->sold_amount;

                foreach ($product_purchase_data as $product_purchase) {
                    $purchased_qty += $product_purchase->qty;
                    $purchased_amount += $product_purchase->total;
                    if ($purchased_qty >= $sold_qty) {
                        $qty_diff = $purchased_qty - $sold_qty;
                        $unit_cost = $product_purchase->total / $product_purchase->qty;
                        $purchased_amount -= ($qty_diff * $unit_cost);
                        break;
                    }
                }

                $product_cost += $purchased_amount;
                $profit += $product_sale->sold_amount - $purchased_amount;
            }

            $data = [];
            $data['product_revenue'] = $product_revenue;
            $data['product_cost'] = $product_cost;
            if ($warehouse_id == 0) {
                $data['expense_amount'] = \App\Models\Expense::whereDate('created_at', date("Y-m-d"))->sum('amount');
            } else {
                $data['expense_amount'] = \App\Models\Expense::where('warehouse_id', $warehouse_id)->whereDate('created_at', date("Y-m-d"))->sum('amount');
            }
            $data['profit'] = $profit - $data['expense_amount'];

            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: todayProfit error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Recent completed sales for POS quick actions
     */
    public function recentSale()
    {
        try {
            $user = Auth::user();
            $general_setting = Cache::get('general_setting') ?? \App\Models\GeneralSetting::latest()->first();
            $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';

            if ($isLimitedAccess) {
                $recent_sale = \App\Models\Sale::join('customers', 'sales.customer_id', '=', 'customers.id')
                    ->select('sales.id', 'sales.reference_no', 'sales.customer_id', 'sales.grand_total', 'sales.created_at', 'customers.name')
                    ->where([
                        ['sales.sale_status', 1],
                        ['sales.user_id', $user->id]
                    ])
                    ->orderBy('sales.id', 'desc')
                    ->take(10)
                    ->get();
            } else {
                $recent_sale = \App\Models\Sale::join('customers', 'sales.customer_id', '=', 'customers.id')
                    ->select('sales.id', 'sales.reference_no', 'sales.customer_id', 'sales.grand_total', 'sales.created_at', 'customers.name')
                    ->where('sale_status', 1)
                    ->orderBy('sales.id', 'desc')
                    ->take(10)
                    ->get();
            }

            return response()->json($recent_sale);
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: recentSale error', ['error' => $e->getMessage()]);
            return response()->json([], 200);
        }
    }

    /**
     * Recent draft/held transactions for POS quick actions
     */
    public function recentDraft()
    {
        try {
            $user = Auth::user();
            $general_setting = Cache::get('general_setting') ?? \App\Models\GeneralSetting::latest()->first();
            $isLimitedAccess = $user->role_id > 2 && $general_setting->staff_access == 'own';

            if ($isLimitedAccess) {
                $recent_draft = \App\Models\Sale::join('customers', 'sales.customer_id', '=', 'customers.id')
                    ->select('sales.id', 'sales.reference_no', 'sales.customer_id', 'sales.grand_total', 'sales.created_at', 'customers.name')
                    ->where([
                        ['sales.sale_status', 3],
                        ['sales.user_id', $user->id]
                    ])
                    ->orderBy('sales.id', 'desc')
                    ->take(10)
                    ->get();
            } else {
                $recent_draft = \App\Models\Sale::join('customers', 'sales.customer_id', '=', 'customers.id')
                    ->select('sales.id', 'sales.reference_no', 'sales.customer_id', 'sales.grand_total', 'sales.created_at', 'customers.name')
                    ->where('sale_status', 3)
                    ->orderBy('sales.id', 'desc')
                    ->take(10)
                    ->get();
            }

            return response()->json($recent_draft);
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: recentDraft error', ['error' => $e->getMessage()]);
            return response()->json([], 200);
        }
    }

    /**
     * Cash register details for POS quick actions
     */
    public function cashRegisterDetails($warehouse_id)
    {
        try {
            $cash_register_data = \App\Models\CashRegister::where([
                ['user_id', Auth::id()],
                ['warehouse_id', $warehouse_id],
                ['status', true]
            ])->first();

            if (!$cash_register_data) {
                return response()->json(['error' => 'No open cash register found', 'id' => null], 404);
            }

            $data = [];
            $data['cash_in_hand'] = $cash_register_data->cash_in_hand;
            $data['total_sale_amount'] = \App\Models\Sale::where([
                ['cash_register_id', $cash_register_data->id],
                ['sale_status', 1]
            ])->sum('grand_total');
            $data['total_payment'] = \App\Models\Payment::where('cash_register_id', $cash_register_data->id)->sum('amount');
            $data['cash_payment'] = \App\Models\Payment::where([
                ['cash_register_id', $cash_register_data->id],
                ['paying_method', 'Cash']
            ])->sum('amount');
            $data['credit_card_payment'] = \App\Models\Payment::where([
                ['cash_register_id', $cash_register_data->id],
                ['paying_method', 'Credit Card']
            ])->sum('amount');
            $data['gift_card_payment'] = \App\Models\Payment::where([
                ['cash_register_id', $cash_register_data->id],
                ['paying_method', 'Gift Card']
            ])->sum('amount');
            $data['deposit_payment'] = \App\Models\Payment::where([
                ['cash_register_id', $cash_register_data->id],
                ['paying_method', 'Deposit']
            ])->sum('amount');
            $data['cheque_payment'] = \App\Models\Payment::where([
                ['cash_register_id', $cash_register_data->id],
                ['paying_method', 'Cheque']
            ])->sum('amount');
            $data['paypal_payment'] = \App\Models\Payment::where([
                ['cash_register_id', $cash_register_data->id],
                ['paying_method', 'Paypal']
            ])->sum('amount');
            $data['total_sale_return'] = \App\Models\Returns::where('cash_register_id', $cash_register_data->id)->sum('grand_total');
            $data['total_expense'] = \App\Models\Expense::where('cash_register_id', $cash_register_data->id)->sum('amount');
            $data['total_cash'] = $data['cash_in_hand'] + $data['total_payment'] - ($data['total_sale_return'] + $data['total_expense']);
            $data['id'] = $cash_register_data->id;
            $data['status'] = $cash_register_data->status;

            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: cashRegisterDetails error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get last receipt data for printing
     */
    public function printLastReceipt()
    {
        try {
            $general_setting = DB::table('general_settings')->select('modules')->first();
            if (in_array('restaurant', explode(',', $general_setting->modules ?? ''))) {
                $sale = \App\Models\Sale::where('sale_status', 5)->latest()->first();
            } else {
                $sale = \App\Models\Sale::where('sale_status', 1)->latest()->first();
            }

            if (!$sale) {
                return response()->json(['error' => 'No recent sale found'], 404);
            }

            // Get sale items
            $items = \App\Models\Product_Sale::join('products', 'product_sales.product_id', '=', 'products.id')
                ->where('product_sales.sale_id', $sale->id)
                ->select('product_sales.*', 'products.name')
                ->get()
                ->map(function ($item) {
                    return [
                        'name' => $item->name,
                        'quantity' => $item->qty,
                        'price' => $item->net_unit_price,
                        'total' => $item->total,
                        'tax' => $item->tax,
                        'discount' => $item->discount,
                    ];
                });

            // Get payment info
            $payment = \App\Models\Payment::where('sale_id', $sale->id)->first();

            return response()->json([
                'sale' => [
                    'id' => $sale->id,
                    'reference_no' => $sale->reference_no,
                    'grand_total' => $sale->grand_total,
                    'total_discount' => $sale->total_discount,
                    'total_tax' => $sale->total_tax,
                    'paid_amount' => $payment ? $payment->amount : $sale->paid_amount,
                    'payment_method' => $payment ? $payment->paying_method : 'Cash',
                    'created_at' => $sale->created_at,
                ],
                'items' => $items,
            ]);
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: printLastReceipt error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            \Log::info('[API] SaleController: show called', ['id' => $id, 'user_id' => \Auth::id()]);

            $sale = \App\Models\Sale::find($id);

            if (!$sale) {
                \Log::warning('[API] SaleController: Sale not found', ['id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Sale not found'
                ], 404);
            }

            \Log::info('[API] SaleController: Sale found', ['sale_id' => $sale->id, 'reference' => $sale->reference_no]);

            // Get sale items with product details
            $items = \App\Models\Product_Sale::join('products', 'product_sales.product_id', '=', 'products.id')
                ->where('product_sales.sale_id', $sale->id)
                ->select(
                    'product_sales.*',
                    'products.name as product_name',
                    'products.code as product_code',
                    'products.image as product_image'
                )
                ->get();

            \Log::info('[API] SaleController: Items fetched', [
                'sale_id' => $id,
                'items_count' => $items->count(),
                'first_item_sample' => $items->isNotEmpty() ? $items[0]->toArray() : null,
                'first_item_image' => $items->isNotEmpty() ? $items[0]->product_image : null
            ]);

            // Transform items to include full image URLs
            $transformedItems = $items->map(function($item) {
                $imageUrl = null;
                if ($item->product_image) {
                    // Check if it's already a full URL
                    if (strpos($item->product_image, 'http://') === 0 || strpos($item->product_image, 'https://') === 0) {
                        $imageUrl = $item->product_image;
                    } else {
                        // Construct full URL for local image
                        $imageUrl = url('images/product/' . $item->product_image);
                    }
                }

                $itemArray = $item->toArray();
                $itemArray['product_image'] = $imageUrl;
                return $itemArray;
            });

            \Log::info('[API] SaleController: Items transformed', [
                'first_item_transformed_image' => $transformedItems->isNotEmpty() ? $transformedItems[0]['product_image'] : null
            ]);

            // Get customer info
            $customer = \App\Models\Customer::find($sale->customer_id);

            $response = [
                'success' => true,
                'data' => [
                    'sale' => [
                        'id' => $sale->id,
                        'reference_no' => $sale->reference_no,
                        'customer_id' => $sale->customer_id,
                        'customer_name' => $customer ? $customer->name : 'Walk-in Customer',
                        'grand_total' => $sale->grand_total,
                        'total_discount' => $sale->total_discount,
                        'total_tax' => $sale->total_tax,
                        'paid_amount' => $sale->paid_amount,
                        'sale_status' => $sale->sale_status,
                        'sale_note' => $sale->sale_note,
                        'created_at' => $sale->created_at,
                    ],
                    'items' => $transformedItems,
                ]
            ];

            \Log::info('[API] SaleController: Returning response', ['has_items' => count($items) > 0]);

            return response()->json($response);
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: show error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function destroy($id)
    {
        try {
            $sale = \App\Models\Sale::find($id);

            if (!$sale) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sale not found'
                ], 404);
            }

            // Only allow deleting draft/held transactions (status 3)
            if ($sale->sale_status != 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only draft/held transactions can be deleted'
                ], 403);
            }

            // Delete product sales first (foreign key constraint)
            \App\Models\Product_Sale::where('sale_id', $sale->id)->delete();

            // Delete the sale
            $sale->delete();

            \Log::info('[API] SaleController: Held transaction deleted', ['sale_id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Draft transaction deleted successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: destroy error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export sales data as CSV, XLSX, or PDF for mobile app.
     * GET /api/sales/export?format=csv|xlsx|pdf&starting_date=&ending_date=&search=
     */
    public function export(Request $request)
    {
        $format = strtolower($request->input('format', 'csv'));
        $search = $request->input('search', '');
        $startingDate = $request->input('starting_date', date('Y-m-01'));
        $endingDate   = $request->input('ending_date', date('Y-m-d'));

        try {
            $query = \App\Models\Sale::with(['customer', 'biller', 'warehouse'])
                ->whereBetween(\DB::raw('DATE(created_at)'), [$startingDate, $endingDate])
                ->orderByDesc('created_at');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('reference_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('customer', fn($c) => $c->where('name', 'LIKE', "%{$search}%"));
                });
            }

            $sales = $query->get();

            $rows = $sales->map(function ($sale) {
                return [
                    'Reference No'    => $sale->reference_no ?? '',
                    'Date'            => optional($sale->created_at)->format('Y-m-d') ?? '',
                    'Customer'        => optional($sale->customer)->name ?? 'Walk-in',
                    'Biller'          => optional($sale->biller)->name ?? '',
                    'Warehouse'       => optional($sale->warehouse)->name ?? '',
                    'Grand Total'     => number_format((float) $sale->grand_total, 2, '.', ''),
                    'Paid'            => number_format((float) $sale->paid_amount, 2, '.', ''),
                    'Payment Status'  => $sale->payment_status ?? '',
                    'Sale Status'     => $sale->sale_status ?? '',
                    'Payment Method'  => $sale->payment_method ?? '',
                ];
            })->toArray();

            if ($format === 'csv') {
                $filename = 'sales_export_' . date('Ymd_His') . '.csv';
                $headers  = [
                    'Content-Type'        => 'text/csv; charset=UTF-8',
                    'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                    'Cache-Control'       => 'no-cache, no-store',
                ];

                $callback = function () use ($rows) {
                    $handle = fopen('php://output', 'w');
                    // BOM for Excel UTF-8 compatibility
                    fwrite($handle, "\xEF\xBB\xBF");
                    if (!empty($rows)) {
                        fputcsv($handle, array_keys($rows[0]));
                        foreach ($rows as $row) {
                            fputcsv($handle, $row);
                        }
                    }
                    fclose($handle);
                };

                return response()->stream($callback, 200, $headers);

            } elseif ($format === 'xlsx') {
                // Return CSV with xlsx content-type — Excel opens it fine
                $filename = 'sales_export_' . date('Ymd_His') . '.csv';
                $headers  = [
                    'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                    'Cache-Control'       => 'no-cache, no-store',
                ];

                $callback = function () use ($rows) {
                    $handle = fopen('php://output', 'w');
                    fwrite($handle, "\xEF\xBB\xBF");
                    if (!empty($rows)) {
                        fputcsv($handle, array_keys($rows[0]));
                        foreach ($rows as $row) {
                            fputcsv($handle, $row);
                        }
                    }
                    fclose($handle);
                };

                return response()->stream($callback, 200, $headers);

            } else {
                // PDF — return JSON data for the app to render into PDF using the pdf package
                return response()->json([
                    'success' => true,
                    'format'  => 'pdf',
                    'title'   => 'Sales Export',
                    'period'  => "$startingDate to $endingDate",
                    'headers' => ['Reference No', 'Date', 'Customer', 'Grand Total', 'Paid', 'Payment Status'],
                    'rows'    => $sales->map(function ($sale) {
                        return [
                            $sale->reference_no ?? '',
                            optional($sale->created_at)->format('Y-m-d') ?? '',
                            optional($sale->customer)->name ?? 'Walk-in',
                            number_format((float) $sale->grand_total, 2),
                            number_format((float) $sale->paid_amount, 2),
                            $sale->payment_status ?? '',
                        ];
                    })->toArray(),
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('[API] SaleController: export error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Import sale by CSV (mobile app).
     * Mirrors WebSaleController::importSale, but returns JSON instead of redirects.
     *
     * Expects multipart/form-data with:
     * - file (csv) required
     * - customer_id, warehouse_id, biller_id, sale_status required
     * - order_tax_rate, order_discount, shipping_cost optional (defaults to 0)
     * - document optional
     * - sale_note, staff_note optional
     * - hidden fields used by web modal (total_* etc) are accepted
     */
    public function importSale(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);
            if (!$role || !$role->hasPermissionTo('sales-add')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'customer_id' => 'required|integer',
                'warehouse_id' => 'required|integer',
                'biller_id' => 'required|integer',
                'sale_status' => 'required|in:1,2',
                'file' => 'required|file',
            ]);

            if (!$request->hasFile('file')) {
                return response()->json(['success' => false, 'message' => 'Please upload a CSV file'], 422);
            }

            $upload = $request->file('file');
            $ext = strtolower(pathinfo($upload->getClientOriginalName(), PATHINFO_EXTENSION));
            if ($ext !== 'csv') {
                return response()->json(['success' => false, 'message' => 'Please upload a CSV file'], 422);
            }

            $filePath = $upload->getRealPath();
            $file_handle = fopen($filePath, 'r');
            if ($file_handle === false) {
                return response()->json(['success' => false, 'message' => 'Unable to read uploaded file'], 422);
            }

            $i = 0;
            $product_data = [];
            $unit = [];
            $tax = [];
            $qty = [];
            $price = [];
            $discount = [];

            while (!feof($file_handle)) {
                $current_line = fgetcsv($file_handle);
                if ($current_line && $i > 0) {
                    $product = \App\Models\Product::where('code', $current_line[0])->first();
                    if (!$product) {
                        fclose($file_handle);
                        return response()->json(['success' => false, 'message' => 'Product does not exist!'], 422);
                    }
                    $product_data[] = $product;

                    $saleUnit = \App\Models\Unit::where('unit_code', $current_line[2])->first();
                    if (!$saleUnit && strtolower($current_line[2]) === 'n/a') {
                        $saleUnit = 'n/a';
                    } elseif (!$saleUnit) {
                        fclose($file_handle);
                        return response()->json(['success' => false, 'message' => 'Sale unit does not exist!'], 422);
                    }
                    $unit[] = $saleUnit;

                    if (strtolower($current_line[5]) != "no tax") {
                        $t = \App\Models\Tax::where('name', $current_line[5])->first();
                        if (!$t) {
                            fclose($file_handle);
                            return response()->json(['success' => false, 'message' => 'Tax name does not exist!'], 422);
                        }
                        $tax[] = $t;
                    } else {
                        $tax[] = ['rate' => 0];
                    }

                    $qty[] = (float) $current_line[1];
                    $price[] = (float) $current_line[3];
                    $discount[] = (float) $current_line[4];
                }
                $i++;
            }
            fclose($file_handle);

            if (empty($product_data)) {
                return response()->json(['success' => false, 'message' => 'CSV file has no rows'], 422);
            }

            // Mirror web form defaults if fields are missing
            $data = $request->except('document');
            $data['reference_no'] = $this->generateInvoiceName('sr-');
            $data['user_id'] = $user->id;
            $data['order_tax_rate'] = $data['order_tax_rate'] ?? 0;
            $data['order_discount'] = $data['order_discount'] ?? 0;
            $data['shipping_cost'] = $data['shipping_cost'] ?? 0;
            $data['total_qty'] = $data['total_qty'] ?? 0;
            $data['total_discount'] = $data['total_discount'] ?? 0;
            $data['total_tax'] = $data['total_tax'] ?? 0;
            $data['total_price'] = $data['total_price'] ?? 0;
            $data['item'] = $data['item'] ?? 0;
            $data['order_tax'] = $data['order_tax'] ?? 0;
            $data['grand_total'] = $data['grand_total'] ?? 0;
            $data['paid_amount'] = $data['paid_amount'] ?? 0;
            $data['payment_status'] = $data['payment_status'] ?? 2;

            // Document upload (optional)
            $document = $request->document;
            if ($document) {
                $v = Validator::make(
                    ['extension' => strtolower($request->document->getClientOriginalExtension())],
                    ['extension' => 'in:jpg,jpeg,png,gif,pdf,csv,docx,xlsx,txt']
                );
                if ($v->fails()) {
                    return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $v->errors()], 422);
                }

                $docExt = pathinfo($document->getClientOriginalName(), PATHINFO_EXTENSION);
                $documentName = date("Ymdhis");
                $tenantPrefix = $this->tenantPrefix();
                if ($tenantPrefix) {
                    $documentName = $tenantPrefix . '_' . $documentName . '.' . $docExt;
                } else {
                    $documentName = $documentName . '.' . $docExt;
                }
                $document->move(public_path('documents/sale'), $documentName);
                $data['document'] = $documentName;
            }

            // Create sale
            \App\Models\Sale::create($data);
            $lims_sale_data = \App\Models\Sale::latest()->first();
            $lims_customer_data = \App\Models\Customer::find($lims_sale_data->customer_id);

            foreach ($product_data as $key => $product) {
                $taxRate = is_array($tax[$key]) ? ($tax[$key]['rate'] ?? 0) : ($tax[$key]->rate ?? 0);

                if ($product['tax_method'] == 1) {
                    $net_unit_price = $price[$key] - $discount[$key];
                    $product_tax = $net_unit_price * ($taxRate / 100) * $qty[$key];
                    $total = ($net_unit_price * $qty[$key]) + $product_tax;
                } elseif ($product['tax_method'] == 2) {
                    $net_unit_price = (100 / (100 + $taxRate)) * ($price[$key] - $discount[$key]);
                    $product_tax = ($price[$key] - $discount[$key] - $net_unit_price) * $qty[$key];
                    $total = ($price[$key] - $discount[$key]) * $qty[$key];
                } else {
                    $net_unit_price = $price[$key] - $discount[$key];
                    $product_tax = 0;
                    $total = ($net_unit_price * $qty[$key]);
                }

                if ($data['sale_status'] == 1 && $unit[$key] != 'n/a') {
                    $sale_unit_id = $unit[$key]['id'];
                    if ($unit[$key]['operator'] == '*') {
                        $quantity = $qty[$key] * $unit[$key]['operation_value'];
                    } elseif ($unit[$key]['operator'] == '/') {
                        $quantity = $qty[$key] / $unit[$key]['operation_value'];
                    } else {
                        $quantity = $qty[$key];
                    }
                    $product['qty'] -= $quantity;
                    $product_warehouse = \App\Models\Product_Warehouse::where([
                        ['product_id', $product['id']],
                        ['warehouse_id', $data['warehouse_id']]
                    ])->first();
                    if ($product_warehouse) {
                        $product_warehouse->qty -= $quantity;
                        $product_warehouse->save();
                    }
                    $product->save();
                } else {
                    $sale_unit_id = 0;
                }

                $product_sale = new \App\Models\Product_Sale();
                $product_sale->sale_id = $lims_sale_data->id;
                $product_sale->product_id = $product['id'];
                $product_sale->qty = $qty[$key];
                $product_sale->sale_unit_id = $sale_unit_id;
                $product_sale->net_unit_price = number_format((float) $net_unit_price, config('decimal'), '.', '');
                $product_sale->discount = $discount[$key] * $qty[$key];
                $product_sale->tax_rate = $taxRate;
                $product_sale->tax = number_format((float) $product_tax, config('decimal'), '.', '');
                $product_sale->total = number_format((float) $total, config('decimal'), '.', '');
                $product_sale->save();

                $lims_sale_data->total_qty += $qty[$key];
                $lims_sale_data->total_discount += $discount[$key] * $qty[$key];
                $lims_sale_data->total_tax += number_format((float) $product_tax, config('decimal'), '.', '');
                $lims_sale_data->total_price += number_format((float) $total, config('decimal'), '.', '');
            }

            $lims_sale_data->item = $key + 1;
            $lims_sale_data->order_tax = ($lims_sale_data->total_price - $lims_sale_data->order_discount) * ($data['order_tax_rate'] / 100);
            $lims_sale_data->grand_total = ($lims_sale_data->total_price + $lims_sale_data->order_tax + $lims_sale_data->shipping_cost) - $lims_sale_data->order_discount;
            $lims_sale_data->save();

            $message = 'Sale imported successfully';
            $mail_setting = \App\Models\MailSetting::latest()->first();
            if ($lims_customer_data && $lims_customer_data->email && $mail_setting) {
                try {
                    // Minimal mail payload (web sends richer mail_data, but this preserves side-effect)
                    $mail_data = [
                        'email' => $lims_customer_data->email,
                        'reference_no' => $lims_sale_data->reference_no,
                        'sale_status' => $lims_sale_data->sale_status,
                        'payment_status' => $lims_sale_data->payment_status,
                        'total_qty' => $lims_sale_data->total_qty,
                        'total_price' => $lims_sale_data->total_price,
                        'order_tax' => $lims_sale_data->order_tax,
                        'order_tax_rate' => $lims_sale_data->order_tax_rate,
                        'order_discount' => $lims_sale_data->order_discount,
                        'shipping_cost' => $lims_sale_data->shipping_cost,
                        'grand_total' => $lims_sale_data->grand_total,
                        'paid_amount' => $lims_sale_data->paid_amount,
                        'products' => [],
                        'qty' => [],
                        'total' => [],
                        'unit' => [],
                        'file' => [],
                    ];
                    Mail::to($mail_data['email'])->send(new \App\Mail\SaleDetails($mail_data));
                } catch (\Exception $e) {
                    $message = 'Sale imported successfully (mail not sent)';
                }
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'sale_id' => $lims_sale_data->id,
                'reference_no' => $lims_sale_data->reference_no,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('[API] SaleController: importSale error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Email sale receipt — delegates to web SaleController (same as POS web `sales/sendmail`).
     */
    public function sendMail(Request $request)
    {
        $webController = app(WebSaleController::class);

        return $webController->sendMail($request);
    }
}
