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
use App\Models\Unit;
use App\Models\Warehouse;
use App\Models\CustomField;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class PurchaseController extends Controller
{
    private function getTenantId()
    {
        if (function_exists('tenant') && tenant()) {
            return tenant()->id;
        }
        $host = request()->getHost();
        $subdomain = explode('.', $host)[0];
        if ($subdomain && $subdomain !== 'www' && $subdomain !== config('app.central_domain', 'www')) {
            return $subdomain;
        }
        return null;
    }

    private function isImeiExist(string $imei, string $product_id): bool
    {
        $product_warehouses = Product_Warehouse::where('product_id', $product_id)->get();
        foreach ($product_warehouses as $p) {
            $imeis = explode(',', (string) $p->imei_number);
            if (in_array(trim($imei), array_map('trim', $imeis))) {
                return true;
            }
        }
        return false;
    }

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

    /**
     * Export purchases data as CSV, XLSX, or PDF for mobile app.
     * GET /api/purchases/export?format=csv|xlsx|pdf&starting_date=&ending_date=&warehouse_id=&purchase_status=&payment_status=&search=
     */
    public function export(Request $request)
    {
        $format = strtolower($request->input('format', 'csv'));
        $search = $request->input('search', '');
        $startingDate = $request->input('starting_date', date('Y-m-01'));
        $endingDate   = $request->input('ending_date', date('Y-m-d'));
        $warehouseId  = (int) $request->input('warehouse_id', 0);
        $purchaseStatus = (int) $request->input('purchase_status', 0);
        $paymentStatus  = (int) $request->input('payment_status', 0);

        try {
            $query = \App\Models\Purchase::with(['supplier', 'warehouse'])
                ->withSum('returns', 'grand_total')
                ->whereBetween(\DB::raw('DATE(created_at)'), [$startingDate, $endingDate])
                ->orderByDesc('created_at');

            if ($warehouseId > 0) {
                $query->where('warehouse_id', $warehouseId);
            }
            if ($purchaseStatus > 0) {
                $query->where('status', $purchaseStatus);
            }
            if ($paymentStatus > 0) {
                $query->where('payment_status', $paymentStatus);
            }
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('reference_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('supplier', fn($s) => $s->where('name', 'LIKE', "%{$search}%"));
                });
            }

            $purchases = $query->get();

            $statusLabel = function ($v) {
                return match ((int) $v) {
                    1 => 'Received',
                    2 => 'Partial',
                    3 => 'Pending',
                    4 => 'Ordered',
                    default => '',
                };
            };
            $paymentLabel = function ($v) {
                return match ((int) $v) {
                    1 => 'Due',
                    2 => 'Paid',
                    default => '',
                };
            };

            $rows = $purchases->map(function ($p) use ($statusLabel, $paymentLabel) {
                $returned = (float) ($p->returns_sum_grand_total ?? 0);
                $grand = (float) ($p->grand_total ?? 0);
                $paid = (float) ($p->paid_amount ?? 0);
                $due = $grand - $returned - $paid;

                return [
                    'Date'            => optional($p->created_at)->format('Y-m-d') ?? '',
                    'Reference'       => $p->reference_no ?? '',
                    'Supplier'        => optional($p->supplier)->name ?? '',
                    'Purchase Status' => $statusLabel($p->status),
                    'Grand Total'     => number_format($grand, 2, '.', ''),
                    'Returned Amount' => number_format($returned, 2, '.', ''),
                    'Paid'            => number_format($paid, 2, '.', ''),
                    'Due'             => number_format($due, 2, '.', ''),
                    'Payment Status'  => $paymentLabel($p->payment_status),
                ];
            })->toArray();

            if ($format === 'csv') {
                $filename = 'purchases_export_' . date('Ymd_His') . '.csv';
                $headers  = [
                    'Content-Type'        => 'text/csv; charset=UTF-8',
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
            } elseif ($format === 'xlsx') {
                $filename = 'purchases_export_' . date('Ymd_His') . '.csv';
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
                return response()->json([
                    'success' => true,
                    'format'  => 'pdf',
                    'title'   => 'Purchases Export',
                    'period'  => "$startingDate to $endingDate",
                    'headers' => ['Date', 'Reference', 'Supplier', 'Purchase Status', 'Grand Total', 'Paid', 'Due', 'Payment Status'],
                    'rows'    => $purchases->map(function ($p) use ($statusLabel, $paymentLabel) {
                        $returned = (float) ($p->returns_sum_grand_total ?? 0);
                        $grand = (float) ($p->grand_total ?? 0);
                        $paid = (float) ($p->paid_amount ?? 0);
                        $due = $grand - $returned - $paid;
                        return [
                            optional($p->created_at)->format('Y-m-d') ?? '',
                            $p->reference_no ?? '',
                            optional($p->supplier)->name ?? '',
                            $statusLabel($p->status),
                            number_format($grand, 2),
                            number_format($paid, 2),
                            number_format($due, 2),
                            $paymentLabel($p->payment_status),
                        ];
                    })->toArray(),
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('[API] PurchaseController: export error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Import purchase by CSV (mobile app).
     * Mirrors WebPurchaseController::importPurchase, but returns JSON instead of redirects.
     *
     * Expects multipart/form-data with:
     * - file (csv) required
     * - warehouse_id required
     * - supplier_id optional
     * - status optional (1 received, 3 pending, 4 ordered)
     * - document optional
     * - order_tax_rate, order_discount, shipping_cost optional
     * - note optional
     */
    public function importPurchase(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $role = Role::find($user->role_id);
        if (!$role || !$role->hasPermissionTo('purchases-add')) {
            return response()->json(['success' => false, 'message' => 'Sorry! You are not allowed to access this module'], 403);
        }

        $validator = Validator::make($request->all(), [
            'warehouse_id' => 'required|integer|min:1',
            'file' => 'required|file',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first(), 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $upload = $request->file('file');
            $ext = strtolower(pathinfo($upload->getClientOriginalName(), PATHINFO_EXTENSION));
            if ($ext !== 'csv') {
                return response()->json(['success' => false, 'message' => 'Please upload a CSV file'], 422);
            }

            $filePath = $upload->getRealPath();
            $file_handle = fopen($filePath, 'r');
            $i = 0;
            $product_data = [];
            $unit = [];
            $tax = [];
            $qty = [];
            $cost = [];
            $discount = [];

            while (!feof($file_handle)) {
                $current_line = fgetcsv($file_handle);
                if ($current_line && $i > 0) {
                    if (count($current_line) < 6) {
                        fclose($file_handle);
                        return response()->json(['success' => false, 'message' => 'Invalid CSV format. Expected 6 columns.'], 422);
                    }
                    $product = Product::where([['code', $current_line[0]], ['is_active', true]])->first();
                    if (!$product) {
                        fclose($file_handle);
                        return response()->json(['success' => false, 'message' => 'Product with this code ' . $current_line[0] . ' does not exist!'], 422);
                    }
                    $purchaseUnit = Unit::where('unit_code', $current_line[2])->first();
                    if (!$purchaseUnit) {
                        fclose($file_handle);
                        return response()->json(['success' => false, 'message' => 'Purchase unit does not exist!'], 422);
                    }

                    $taxRate = 0;
                    $taxName = trim((string) $current_line[5]);
                    if (strtolower($taxName) !== 'no tax') {
                        $taxRow = Tax::where('name', $taxName)->first();
                        if (!$taxRow) {
                            fclose($file_handle);
                            return response()->json(['success' => false, 'message' => 'Tax name does not exist!'], 422);
                        }
                        $taxRate = (float) $taxRow->rate;
                    }

                    $product_data[] = $product;
                    $unit[] = $purchaseUnit;
                    $tax[] = ['rate' => $taxRate];
                    $qty[] = $current_line[1];
                    $cost[] = $current_line[3];
                    $discount[] = $current_line[4];

                    if (isset($current_line[6]) && $product->is_imei) {
                        $product->imei_number = $current_line[6];
                    }
                }
                $i++;
            }
            fclose($file_handle);

            $data = $request->except('file');
            if (isset($data['created_at'])) {
                $dateNow = str_replace("/", "-", $data['created_at']);
                $data['created_at'] = date("Y-m-d H:i:s", strtotime($dateNow));
                $data['updated_at'] = date("Y-m-d H:i:s", strtotime($dateNow));
            } else {
                $data['created_at'] = date("Y-m-d H:i:s");
                $data['updated_at'] = date("Y-m-d H:i:s");
            }
            if (!isset($data['reference_no']) || !$data['reference_no']) {
                $data['reference_no'] = 'pr-' . date("Ymd") . '-' . date("his");
            }

            // Document upload (optional)
            $document = $request->document;
            if ($document) {
                $v = Validator::make(
                    ['extension' => strtolower($document->getClientOriginalExtension())],
                    ['extension' => 'in:jpg,jpeg,png,gif,pdf,csv,docx,xlsx,txt']
                );
                if ($v->fails()) {
                    return response()->json(['success' => false, 'message' => $v->errors()->first(), 'errors' => $v->errors()], 422);
                }

                $ext = pathinfo($document->getClientOriginalName(), PATHINFO_EXTENSION);
                $documentName = date("Ymdhis");
                if (config('database.connections.saleprosaas_landlord')) {
                    $tenant = $this->getTenantId();
                    if ($tenant) {
                        $documentName = $tenant . '_' . $documentName;
                    }
                }
                $documentName = $documentName . '.' . $ext;
                $document->move(public_path('documents/purchase'), $documentName);
                $data['document'] = $documentName;
            }

            $data['user_id'] = $user->id;
            $data['status'] = isset($data['status']) ? (int) $data['status'] : 1;
            $data['order_tax_rate'] = isset($data['order_tax_rate']) ? (float) $data['order_tax_rate'] : 0;
            $data['order_discount'] = isset($data['order_discount']) ? (float) $data['order_discount'] : 0;
            $data['shipping_cost'] = isset($data['shipping_cost']) ? (float) $data['shipping_cost'] : 0;
            $data['paid_amount'] = isset($data['paid_amount']) ? (float) $data['paid_amount'] : 0;
            $data['payment_status'] = isset($data['payment_status']) ? (int) $data['payment_status'] : 1;

            // Create purchase with placeholder totals; update after line items
            $purchase = Purchase::create([
                'reference_no' => $data['reference_no'],
                'user_id' => $data['user_id'],
                'warehouse_id' => (int) $data['warehouse_id'],
                'supplier_id' => isset($data['supplier_id']) && $data['supplier_id'] ? (int) $data['supplier_id'] : null,
                'currency_id' => $data['currency_id'] ?? null,
                'exchange_rate' => $data['exchange_rate'] ?? null,
                'item' => 0,
                'total_qty' => 0,
                'total_discount' => 0,
                'total_tax' => 0,
                'total_cost' => 0,
                'order_tax_rate' => $data['order_tax_rate'],
                'order_tax' => 0,
                'order_discount' => $data['order_discount'],
                'shipping_cost' => $data['shipping_cost'],
                'grand_total' => 0,
                'paid_amount' => $data['paid_amount'],
                'status' => $data['status'],
                'payment_status' => $data['payment_status'],
                'document' => $data['document'] ?? null,
                'note' => $data['note'] ?? null,
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]);

            $total_qty = 0;
            $total_discount = 0;
            $total_tax = 0;
            $total_cost = 0;

            foreach ($product_data as $key => $product) {
                if (isset($product->imei_number) && $product->imei_number) {
                    if ($this->isImeiExist($product->imei_number, (string) $product->id)) {
                        DB::rollBack();
                        return response()->json(['success' => false, 'message' => 'Duplicate IMEI not allowed!'], 422);
                    }
                }

                $lineQty = (float) str_replace(",", "", $qty[$key]);
                $lineCost = (float) str_replace(",", "", $cost[$key]);
                $lineDiscount = (float) str_replace(",", "", $discount[$key]);

                if ((int) $product->tax_method === 1) {
                    $net_unit_cost = $lineCost - $lineDiscount;
                    $product_tax = $net_unit_cost * ($tax[$key]['rate'] / 100) * $lineQty;
                    $lineTotal = ($net_unit_cost * $lineQty) + $product_tax;
                } else {
                    $net_unit_cost = (100 / (100 + $tax[$key]['rate'])) * ($lineCost - $lineDiscount);
                    $product_tax = ($lineCost - $lineDiscount - $net_unit_cost) * $lineQty;
                    $lineTotal = ($lineCost - $lineDiscount) * $lineQty;
                }

                // Stock quantity conversion (unit operator)
                $quantityForStock = $lineQty;
                if ($unit[$key]->operator === '*') {
                    $quantityForStock = $lineQty * (float) $unit[$key]->operation_value;
                } elseif ($unit[$key]->operator === '/') {
                    $quantityForStock = $lineQty / (float) $unit[$key]->operation_value;
                }

                if ((int) $purchase->status === 1) {
                    $product->qty += $quantityForStock;
                    $product->save();

                    $product_warehouse = Product_Warehouse::where([
                        ['product_id', $product->id],
                        ['warehouse_id', $purchase->warehouse_id],
                    ])->first();
                    if (!$product_warehouse) {
                        $product_warehouse = Product_Warehouse::create([
                            'product_id' => $product->id,
                            'warehouse_id' => $purchase->warehouse_id,
                            'qty' => 0,
                        ]);
                    }
                    $product_warehouse->qty += $quantityForStock;
                    if ($product->is_imei && isset($product->imei_number) && $product->imei_number) {
                        $existing = trim((string) $product_warehouse->imei_number);
                        $append = trim((string) $product->imei_number);
                        $product_warehouse->imei_number = $existing ? ($existing . ',' . $append) : $append;
                    }
                    $product_warehouse->save();
                }

                ProductPurchase::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'qty' => $lineQty,
                    'recieved' => ((int) $purchase->status === 1) ? $lineQty : 0,
                    'return_qty' => 0,
                    'purchase_unit_id' => $unit[$key]->id,
                    'net_unit_cost' => $net_unit_cost,
                    'discount' => $lineDiscount,
                    'tax_rate' => (float) $tax[$key]['rate'],
                    'tax' => $product_tax,
                    'total' => $lineTotal,
                    'imei_number' => ($product->is_imei && isset($product->imei_number)) ? $product->imei_number : null,
                ]);

                $total_qty += $lineQty;
                $total_discount += $lineDiscount * $lineQty;
                $total_tax += $product_tax;
                $total_cost += $net_unit_cost * $lineQty;
            }

            $purchase->item = count($product_data);
            $purchase->total_qty = $total_qty;
            $purchase->total_discount = $total_discount;
            $purchase->total_tax = $total_tax;
            $purchase->total_cost = $total_cost;
            $purchase->order_tax = ($purchase->total_cost - (float) $purchase->order_discount) * ((float) $purchase->order_tax_rate / 100);
            $purchase->grand_total = ($purchase->total_cost + (float) $purchase->order_tax + (float) $purchase->shipping_cost) - (float) $purchase->order_discount;
            $purchase->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase imported successfully',
                'purchase_id' => $purchase->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('[API] PurchaseController: importPurchase error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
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
