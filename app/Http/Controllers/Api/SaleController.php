<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\SaleController as WebSaleController;
use Illuminate\Support\Facades\Auth;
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
                'payment_method' => 'required|string',
                'paid_amount' => 'required|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',
                'tax' => 'nullable|numeric|min:0',
                'note' => 'nullable|string',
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
                'sale_status' => 1, // Completed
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

                // Update product quantity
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

            return response()->json([
                'success' => true,
                'message' => 'Sale created successfully',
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

    public function show($id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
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
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }
}
