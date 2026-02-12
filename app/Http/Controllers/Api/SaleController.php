<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\SaleController as WebSaleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

class SaleController extends Controller
{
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
                'customer_id' => 'required|integer',
                'warehouse_id' => 'required|integer',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|integer',
                'items.*.qty' => 'required|numeric|min:0.01',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.discount' => 'nullable|numeric|min:0',
                'items.*.tax' => 'nullable|numeric|min:0',
                'items.*.code' => 'nullable|string',
                'items.*.unit' => 'nullable|string',
                'items.*.name' => 'nullable|string', // For hold transactions - not saved, just validated
                'items.*.image' => 'nullable|string', // For hold transactions - not saved, just validated
                'payment_method' => 'required|string',
                'paid_amount' => 'required|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'note' => 'nullable|string',
                'sale_status' => 'nullable|integer|in:1,2,3', // 1=Completed, 2=Pending, 3=Draft/Held
            ]);

            // Calculate totals
            $totalQty = 0;
            $totalPrice = 0;
            $totalDiscount = $request->input('discount', 0);
            $totalTax = $request->input('tax', 0);

            foreach ($validated['items'] as $item) {
                $totalQty += $item['qty'];
                $itemTotal = $item['qty'] * $item['price'];
                $itemDiscount = $item['discount'] ?? 0;
                $itemTax = $item['tax'] ?? 0;
                $totalPrice += ($itemTotal - $itemDiscount + $itemTax);
            }

            $grandTotal = $validated['total_amount'];
            $paidAmount = $validated['paid_amount'];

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

            // Generate reference number
            $referenceNo = 'posr-' . date('Ymd') . '-' . date('His') . '-' . rand(100, 999);

            // Get default biller
            $biller = \App\Models\Biller::where('is_active', true)->first();
            $billerId = $biller ? $biller->id : 1;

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
                'coupon_id' => null,
                'coupon_discount' => 0,
                'shipping_cost' => 0,
                'sale_status' => $request->input('sale_status', 1), // Use provided status or default to Completed
                'payment_status' => $paymentStatus,
                'paid_amount' => $paidAmount,
                'sale_note' => $validated['note'] ?? null,
                'staff_note' => null,
                'created_at' => now(),
            ];

            $sale = \App\Models\Sale::create($saleData);

            \Log::info('[API] SaleController: Sale created', [
                'sale_id' => $sale->id,
                'reference_no' => $sale->reference_no,
            ]);

            // Create product sale records
            foreach ($validated['items'] as $item) {
                $product = \App\Models\Product::find($item['product_id']);
                if (!$product) {
                    continue;
                }

                // Get sale unit
                $unitName = $item['unit'] ?? 'pc';
                $unit = \App\Models\Unit::where('unit_name', $unitName)->orWhere('unit_code', $unitName)->first();
                $saleUnitId = $unit ? $unit->id : null;

                $netUnitPrice = $item['price'];
                $discount = $item['discount'] ?? 0;
                $taxRate = 0;
                $tax = $item['tax'] ?? 0;
                $subtotal = ($item['qty'] * $netUnitPrice) - $discount + $tax;

                $productSaleData = [
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'product_batch_id' => null,
                    'variant_id' => null,
                    'imei_number' => null,
                    'qty' => $item['qty'],
                    'sale_unit_id' => $saleUnitId,
                    'net_unit_price' => $netUnitPrice,
                    'discount' => $discount,
                    'tax_rate' => $taxRate,
                    'tax' => $tax,
                    'total' => $subtotal,
                ];

                \App\Models\Product_Sale::create($productSaleData);

                // Update product quantity (skip for draft/held transactions)
                $saleStatus = $request->input('sale_status', 1);
                if ($saleStatus != 3) {
                    $product->qty -= $item['qty'];
                    $product->save();

                    // Update warehouse quantity
                    $productWarehouse = \App\Models\Product_Warehouse::where([
                        ['product_id', $item['product_id']],
                        ['warehouse_id', $validated['warehouse_id']],
                    ])->first();

                    if ($productWarehouse) {
                        $productWarehouse->qty -= $item['qty'];
                        $productWarehouse->save();
                    }
                }
            }

            // Create payment record if paid
            if ($paidAmount > 0) {
                // Determine paying method
                $paymentMethod = strtolower($validated['payment_method']);
                $payingMethod = 'Cash';
                if (strpos($paymentMethod, 'qr') !== false) {
                    $payingMethod = 'QR';
                } elseif (strpos($paymentMethod, 'card') !== false || strpos($paymentMethod, 'credit') !== false) {
                    $payingMethod = 'Credit Card';
                } elseif (strpos($paymentMethod, 'wallet') !== false) {
                    $payingMethod = 'Deposit';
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
                    'payment_note' => null,
                ];

                \App\Models\Payment::create($paymentData);

                \Log::info('[API] SaleController: Payment created', [
                    'sale_id' => $sale->id,
                    'amount' => $paidAmount,
                    'method' => $payingMethod,
                ]);
            }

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
            \Log::error('[API] SaleController: Validation error', [
                'errors' => $e->errors(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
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
}
