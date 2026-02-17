<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\PurchaseController as WebPurchaseController;
use App\Models\Currency;
use App\Models\Product;
use App\Models\ProductPurchase;
use App\Models\Product_Warehouse;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Tax;
use App\Models\Warehouse;
use App\Models\CustomField;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class PurchaseController extends Controller
{
    /**
     * Prepare request with required data for web controller
     */
    private function prepareRequest(Request $request)
    {
        // Convert GET request to POST format expected by purchaseData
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
     * Display a listing of purchases (DataTables format)
     * Uses the same method as web to ensure consistency
     */
    public function index(Request $request)
    {
        \Log::info('[API] PurchaseController: index called', [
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
            $webController = app(WebPurchaseController::class);
            $webController->purchaseData($request);
            $output = ob_get_clean();
            
            \Log::info('[API] PurchaseController: Web controller output captured', [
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
                    'title' => 'Purchases',
                    'rows' => $rows,
                    'columns' => $columns,
                    'draw' => $jsonData['draw'] ?? 1,
                    'recordsTotal' => $jsonData['recordsTotal'] ?? count($rows),
                    'recordsFiltered' => $jsonData['recordsFiltered'] ?? count($rows),
                ];
                
                \Log::info('[API] PurchaseController: Response transformed', [
                    'rows_count' => count($rows),
                    'columns_count' => count($columns),
                    'column_names' => array_column($columns, 'name')
                ]);
                
                return response()->json($transformedData)
                    ->header('X-API-Version', '2.0')
                    ->header('X-Debug-Source', 'Api\PurchaseController');
            }
            
            // If no data or invalid format, return empty structure
            $emptyData = [
                'title' => 'Purchases',
                'rows' => [],
                'columns' => [],
                'draw' => isset($jsonData['draw']) ? (int)$jsonData['draw'] : 1,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
            ];
            
            \Log::info('[API] PurchaseController: No data found, returning empty structure');
            return response()->json($emptyData)
                ->header('X-API-Version', '2.0')
                ->header('X-Debug-Source', 'Api\PurchaseController');
        } catch (\Exception $e) {
            ob_end_clean();
            \Log::error('[API] PurchaseController: Error calling web controller', [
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
     * Handle POST requests to purchase-data endpoint
     * Delegates to web controller to ensure consistency
     */
    public function purchaseData(Request $request)
    {
        \Log::info('[API] PurchaseController: purchaseData called', [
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
            $webController = app(WebPurchaseController::class);
            $webController->purchaseData($request);
            $output = ob_get_clean();
            
            \Log::info('[API] PurchaseController: Web controller output captured (purchaseData)', [
                'output_length' => strlen($output),
                'output_preview' => substr($output, 0, 200),
                'is_json' => json_decode($output) !== null
            ]);
            
            // Parse the DataTables response
            $jsonData = json_decode($output, true);
            
            // Return raw DataTables format (same as web page) so mobile app can use it directly
            if ($jsonData && isset($jsonData['data'])) {
                // Add app metadata (does not affect web DataTables usage)
                $jsonData['title'] = 'Purchase List';
                $jsonData['add_url'] = '/api/purchases/create-form';

                \Log::info('[API] PurchaseController: Returning raw DataTables format (purchaseData)', [
                    'data_count' => is_array($jsonData['data']) ? count($jsonData['data']) : 0,
                    'recordsTotal' => $jsonData['recordsTotal'] ?? 0,
                    'recordsFiltered' => $jsonData['recordsFiltered'] ?? 0,
                ]);
                
                // Return the raw DataTables format - same as web page uses
                return response()->json($jsonData)
                    ->header('X-API-Version', '2.0')
                    ->header('X-Debug-Source', 'Api\PurchaseController@purchaseData');
            }
            
            // If no data or invalid format, return empty DataTables structure
            $emptyData = [
                'draw' => isset($jsonData['draw']) ? (int)$jsonData['draw'] : intval($request->input('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ];
            
            \Log::info('[API] PurchaseController: No data found, returning empty DataTables structure (purchaseData)');
            return response()->json($emptyData)
                ->header('X-API-Version', '2.0')
                ->header('X-Debug-Source', 'Api\PurchaseController@purchaseData');
        } catch (\Exception $e) {
            ob_end_clean();
            \Log::error('[API] PurchaseController: Error calling web controller (purchaseData)', [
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
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role || !$role->hasPermissionTo('purchases-add')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'warehouse_id' => 'required|exists:warehouses,id',
                'supplier_id' => 'nullable|exists:suppliers,id',
                'status' => 'required|integer|min:1|max:4',
                'payment_status' => 'required|integer|min:1|max:2',
                'currency_id' => 'nullable|exists:currencies,id',
                'exchange_rate' => 'nullable|numeric|min:0',
                'created_at' => 'nullable',
                'products' => 'required|array|min:1',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.qty' => 'required|numeric|min:0.01',
                'products.*.unit_cost' => 'required|numeric|min:0',
                'order_tax_rate' => 'nullable|numeric|min:0',
                'order_discount' => 'nullable|numeric|min:0',
                'shipping_cost' => 'nullable|numeric|min:0',
                'note' => 'nullable|string',
            ]);

            \DB::beginTransaction();

            $reference_no = $request->input('reference_no');
            if (!$reference_no) {
                $reference_no = 'pr-' . date("Ymd") . '-' . date("his");
            }

            $total_qty = 0;
            $total_cost = 0;
            $total_tax = 0;
            $total_discount = 0;

            foreach ($request->products as $line) {
                $qty = (float) ($line['qty'] ?? 0);
                $unit_cost = (float) ($line['unit_cost'] ?? 0);
                $discount = 0.0;
                $tax_rate = 0.0;

                $line_cost = $qty * $unit_cost;
                $line_tax = 0.0;

                $total_qty += $qty;
                $total_cost += $line_cost;
                $total_tax += $line_tax;
                $total_discount += $discount;
            }

            $order_tax_rate = (float) ($request->order_tax_rate ?? 0);
            $order_discount = (float) ($request->order_discount ?? 0);
            $shipping_cost = (float) ($request->shipping_cost ?? 0);

            $order_tax = ($total_cost - $total_discount - $order_discount) * ($order_tax_rate / 100);
            $grand_total = ($total_cost + $total_tax + $order_tax + $shipping_cost) - $total_discount - $order_discount;

            $currency_id = $request->input('currency_id');
            if (!$currency_id) {
                $currency = Currency::where('is_active', true)->first();
                $currency_id = $currency ? $currency->id : null;
            }

            $exchange_rate = $request->input('exchange_rate');
            if (!$exchange_rate || (float) $exchange_rate <= 0) {
                $exchange_rate = 1;
            }

            // Document upload (optional)
            $documentName = null;
            if ($request->hasFile('document')) {
                $document = $request->file('document');
                $ext = strtolower($document->getClientOriginalExtension());
                $allowed = ['jpg','jpeg','png','gif','pdf','csv','docx','xlsx','txt'];
                if (!in_array($ext, $allowed, true)) {
                    \DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid document type',
                    ], 422);
                }
                $documentName = date("Ymdhis") . '.' . $ext;
                $document->move(public_path('documents/purchase'), $documentName);
            }

            // created_at handling (web uses created_at date picker)
            $createdAt = null;
            if ($request->filled('created_at')) {
                try {
                    $createdAt = \Carbon\Carbon::parse($request->input('created_at'))->format('Y-m-d H:i:s');
                } catch (\Exception $e) {
                    $createdAt = null;
                }
            }

            $purchase = Purchase::create([
                'reference_no' => $reference_no,
                'user_id' => $user->id,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'currency_id' => $currency_id,
                'exchange_rate' => $exchange_rate,
                'item' => count($request->products),
                'total_qty' => $total_qty,
                'total_discount' => $total_discount,
                'total_tax' => $total_tax,
                'total_cost' => $total_cost,
                'order_tax_rate' => $order_tax_rate,
                'order_tax' => $order_tax,
                'order_discount' => $order_discount,
                'shipping_cost' => $shipping_cost,
                'grand_total' => $grand_total,
                'paid_amount' => ((int) $request->payment_status === 2) ? $grand_total : 0,
                'status' => (int) $request->status,
                'payment_status' => (int) $request->payment_status,
                'document' => $documentName,
                'note' => (string) ($request->note ?? ''),
                'created_at' => $createdAt,
            ]);

            // Save custom fields (same naming convention as web: snake_case custom field name)
            $customFieldData = [];
            $customFields = CustomField::where('belongs_to', 'purchase')->select('name', 'type', 'is_admin')->get();
            foreach ($customFields as $cf) {
                if ($cf->is_admin && $user->role_id != 1) {
                    continue;
                }
                $fieldName = str_replace(' ', '_', strtolower($cf->name));
                if ($request->has($fieldName)) {
                    $customFieldData[$fieldName] = $request->input($fieldName);
                }
            }
            if (!empty($customFieldData)) {
                \DB::table('purchases')->where('id', $purchase->id)->update($customFieldData);
            }

            // Add products and update inventory
            foreach ($request->products as $line) {
                $productId = (int) $line['product_id'];
                $qty = (float) $line['qty'];
                $unit_cost = (float) $line['unit_cost'];
                $discount = 0.0;
                $tax_rate = 0.0;

                $line_cost = $qty * $unit_cost;
                $tax = 0.0;
                $line_total = ($line_cost + $tax) - $discount;

                ProductPurchase::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $productId,
                    'product_batch_id' => null,
                    'variant_id' => null,
                    'imei_number' => null,
                    'qty' => $qty,
                    'recieved' => ((int) $request->status === 1) ? $qty : 0,
                    'return_qty' => 0,
                    'purchase_unit_id' => 0,
                    'net_unit_cost' => $unit_cost,
                    'discount' => $discount,
                    'tax_rate' => $tax_rate,
                    'tax' => $tax,
                    'total' => $line_total,
                ]);

                // Update global product qty (increase)
                $productData = Product::find($productId);
                if ($productData) {
                    $productData->qty += $qty;
                    $productData->save();
                }

                // Update warehouse product qty (increase)
                $pw = Product_Warehouse::where([
                    ['product_id', $productId],
                    ['warehouse_id', $request->warehouse_id],
                ])->whereNull('variant_id')->whereNull('product_batch_id')->first();

                if ($pw) {
                    $pw->qty += $qty;
                    $pw->save();
                } else {
                    Product_Warehouse::create([
                        'product_id' => $productId,
                        'warehouse_id' => $request->warehouse_id,
                        'qty' => $qty,
                        'price' => $productData ? $productData->price : 0,
                        'variant_id' => null,
                        'product_batch_id' => null,
                    ]);
                }
            }

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase created successfully',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('[API] PurchaseController: store failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create purchase',
            ], 500);
        }
    }

    /**
     * Mobile dynamic form schema for creating a purchase.
     * GET /api/purchases/create-form
     */
    public function createForm(Request $request)
    {
        $user = Auth::user();
        $role = Role::find($user->role_id);

        if (!$role || !$role->hasPermissionTo('purchases-add')) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to access this module'
            ], 403);
        }

        $warehouses = Warehouse::where('is_active', true)->get();
        $suppliers = Supplier::where('is_active', true)->get();
        $taxes = Tax::where('is_active', true)->get();
        $currencies = Currency::where('is_active', true)->get();
        $customFields = CustomField::where('belongs_to', 'purchase')->get();

        $warehouseOptions = $warehouses->map(fn($w) => ['value' => (string) $w->id, 'label' => (string) $w->name])->values()->all();
        $supplierOptions = array_merge(
            [['value' => '', 'label' => 'No Supplier']],
            $suppliers->map(fn($s) => ['value' => (string) $s->id, 'label' => (string) $s->name])->values()->all()
        );
        $currencyOptions = $currencies->map(fn($c) => ['value' => (string) $c->id, 'label' => (string) $c->code])->values()->all();

        $taxOptions = array_merge(
            [['value' => '0', 'label' => 'No Tax']],
            $taxes->map(fn($t) => ['value' => (string) $t->rate, 'label' => (string) $t->name])->values()->all()
        );

        $purchaseDetailsItems = [
            ['name' => 'created_at', 'type' => 'datepicker', 'label' => 'Date', 'value' => null, 'required' => true],
            ['name' => 'reference_no', 'type' => 'text', 'label' => 'Reference No', 'value' => ''],
            [
                'name' => 'warehouse_id',
                'type' => 'select',
                'label' => 'Warehouse',
                'value' => count($warehouseOptions) ? $warehouseOptions[0]['value'] : null,
                'options' => $warehouseOptions,
                'required' => true,
            ],
            [
                'name' => 'supplier_id',
                'type' => 'select',
                'label' => 'Supplier',
                'value' => '',
                'options' => $supplierOptions,
            ],
            [
                'name' => 'status',
                'type' => 'select',
                'label' => 'Purchase Status',
                'value' => '1',
                'options' => [
                    ['value' => '1', 'label' => 'Received'],
                    ['value' => '2', 'label' => 'Partial'],
                    ['value' => '3', 'label' => 'Pending'],
                    ['value' => '4', 'label' => 'Ordered'],
                ],
                'required' => true,
            ],
            [
                'name' => 'currency_id',
                'type' => 'select',
                'label' => 'Currency',
                'value' => count($currencyOptions) ? $currencyOptions[0]['value'] : null,
                'options' => $currencyOptions,
                'required' => true,
            ],
            [
                'name' => 'exchange_rate',
                'type' => 'number',
                'label' => 'Exchange Rate',
                'value' => '1',
                'keyboard_type' => 'number',
                'required' => true,
            ],
            [
                'name' => 'document',
                'type' => 'file',
                'label' => 'Attach Document',
                'allowed_extensions' => ['jpg','jpeg','png','gif','pdf','csv','docx','xlsx','txt'],
            ],
        ];

        // Add custom fields (purchase) like web modal
        foreach ($customFields as $cf) {
            if ($cf->is_admin && $user->role_id != 1) continue;
            $name = str_replace(' ', '_', strtolower($cf->name));
            $type = $cf->type;
            $field = [
                'name' => $name,
                'label' => $cf->name,
                'value' => $cf->default_value,
                'required' => (bool) $cf->is_required,
            ];
            if ($type === 'textarea') {
                $field['type'] = 'text';
                $field['multiline'] = true;
            } elseif ($type === 'number') {
                $field['type'] = 'number';
                $field['keyboard_type'] = 'number';
            } elseif ($type === 'select') {
                $field['type'] = 'select';
                $opts = array_filter(array_map('trim', explode(',', (string) $cf->option_value)));
                $field['options'] = array_map(fn($v) => ['value' => $v, 'label' => $v], $opts);
            } elseif ($type === 'date_picker') {
                $field['type'] = 'datepicker';
            } else {
                $field['type'] = 'text';
            }
            $purchaseDetailsItems[] = $field;
        }

        $fields = [
            [
                'name' => 'step_purchase_details',
                'type' => 'group',
                'label' => 'Purchase Details',
                'items' => $purchaseDetailsItems,
            ],
            [
                'name' => 'step_products',
                'type' => 'group',
                'label' => 'Add Products',
                'items' => [
                    [
                        'name' => 'products',
                        'type' => 'table_generator',
                        'label' => 'Products',
                        'search_url' => '/products/search',
                        'search_depends_on' => 'warehouse_id',
                        'duplicate_handling' => [
                            'strategy' => 'update_quantity',
                            'identifier_field' => 'id',
                            'update_fields' => ['qty'],
                        ],
                        'columns' => [
                            ['name' => 'product_id', 'label' => 'Product ID', 'type' => 'number', 'source' => 'product.id', 'readonly' => true],
                            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'source' => 'product.name', 'readonly' => true],
                            ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'source' => 'product.code', 'readonly' => true],
                            ['name' => 'purchase_unit', 'label' => 'Unit', 'type' => 'text', 'source' => 'product.unit_name', 'readonly' => true],
                            ['name' => 'qty', 'label' => 'Qty', 'type' => 'number', 'default' => 1, 'editable' => true, 'decimal_places' => 2],
                            ['name' => 'recieved', 'label' => 'Recieved', 'type' => 'number', 'default' => 0, 'editable' => true, 'decimal_places' => 2],
                            ['name' => 'batch_no', 'label' => 'Batch No', 'type' => 'text', 'default' => '', 'editable' => true],
                            ['name' => 'expired_date', 'label' => 'Expired Date', 'type' => 'text', 'default' => '', 'editable' => true],
                            ['name' => 'unit_cost', 'label' => 'Net Unit Cost', 'type' => 'number', 'source' => 'product.cost', 'editable' => true, 'decimal_places' => 2],
                            ['name' => 'total', 'label' => 'Subtotal', 'type' => 'formula', 'formula' => '(qty * unit_cost)', 'decimal_places' => 2],
                        ],
                        'totals' => [
                            ['label' => 'Total Qty', 'formula' => 'SUM(qty)'],
                            ['label' => 'Total Amount', 'formula' => 'SUM(total)'],
                        ],
                        'validation' => [
                            'min_rows' => 1,
                            'min_rows_message' => 'Please add at least one product',
                        ],
                    ],
                ],
            ],
            [
                'name' => 'step_finalize',
                'type' => 'group',
                'label' => 'Finalize Order',
                'items' => [
                    [
                        'name' => 'order_tax_rate',
                        'type' => 'select',
                        'label' => 'Order Tax',
                        'value' => '0',
                        'options' => $taxOptions,
                    ],
                    [
                        'name' => 'order_discount',
                        'type' => 'number',
                        'label' => 'Discount',
                        'value' => '0',
                        'keyboard_type' => 'number',
                    ],
                    [
                        'name' => 'shipping_cost',
                        'type' => 'number',
                        'label' => 'Shipping Cost',
                        'value' => '0',
                        'keyboard_type' => 'number',
                    ],
                    [
                        'name' => 'note',
                        'type' => 'text',
                        'label' => 'Note',
                        'value' => '',
                        'multiline' => true,
                    ],
                    ['name' => 'paid_amount', 'type' => 'hidden', 'label' => 'paid_amount', 'value' => '0'],
                    ['name' => 'payment_status', 'type' => 'hidden', 'label' => 'payment_status', 'value' => '1'],
                ],
            ],
        ];

        return response()->json([
            'title' => 'Add Purchase',
            'method' => 'POST',
            'submit_url' => 'purchases',
            'fields' => $fields,
            'ui' => ['type' => 'stepper'],
        ]);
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
