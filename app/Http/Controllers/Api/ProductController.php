<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ProductController as WebProductController;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tax;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Keygen\Keygen;
use Spatie\Permission\Models\Role;

class ProductController extends Controller
{
    /**
     * Prepare request with required data for web controller
     */
    private function prepareRequest(Request $request)
    {
        // Convert GET request to POST format expected by productData
        if ($request->isMethod('get')) {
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
                $request->merge(['order' => [['column' => 2, 'dir' => 'asc']]]);
            }
            if (!$request->has('warehouse_id')) {
                $request->merge(['warehouse_id' => 0]);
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
     * Display a listing of products (POS format for mobile app)
     */
    public function index(Request $request)
    {
        // Check if this is a POS request (has paginate parameter)
        if ($request->has('paginate') && $request->input('paginate') === 'true') {
            return $this->posProductList($request);
        }

        // Otherwise, use DataTables format for backward compatibility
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
            $request->merge(['order' => [['column' => 2, 'dir' => 'asc']]]);
        }

        // Delegate to web controller's productData method
        $webController = new WebProductController();
        return $webController->productData($request);
    }

    /**
     * Get products for POS (mobile app format)
     */
    private function posProductList(Request $request)
    {
        $perPage = (int) $request->input('per_page', 20);
        $page = (int) $request->input('page', 1);
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $featured = $request->input('featured');

        \Log::info('[POS API] Product list request', [
            'per_page' => $perPage,
            'page' => $page,
            'search' => $search,
            'category_id' => $categoryId,
            'featured' => $featured,
            'has_featured' => $request->has('featured')
        ]);

        // Get warehouse_id from POS settings or use first warehouse
        $warehouseId = null;
        $posSettings = \App\Models\PosSetting::latest()->first();
        if ($posSettings && $posSettings->warehouse_id) {
            $warehouseId = $posSettings->warehouse_id;
        } else {
            $warehouse = \App\Models\Warehouse::where('is_active', true)->first();
            if ($warehouse) {
                $warehouseId = $warehouse->id;
            }
        }

        if (!$warehouseId) {
            \Log::error('[POS API] No warehouse configured');
            return response()->json([
                'success' => false,
                'message' => 'No warehouse configured',
                'data' => []
            ], 400);
        }

        \Log::info('[POS API] Using warehouse', ['warehouse_id' => $warehouseId]);

        // Build query
        $query = \App\Models\Product::query()
            ->join('product_warehouse', 'products.id', '=', 'product_warehouse.product_id')
            ->where('products.is_active', true)
            ->where('product_warehouse.warehouse_id', $warehouseId);

        // Filter by stock if required
        if (config('without_stock') == 'no') {
            $query->where('product_warehouse.qty', '>', 0);
        }

        // Apply filters
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'LIKE', "%{$search}%")
                    ->orWhere('products.code', 'LIKE', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('products.category_id', $categoryId);
        }

        // Featured filter - check for any truthy value
        if ($featured && ($featured === '1' || $featured === 1 || $featured === true || $featured === 'true')) {
            $query->where('products.featured', true);
            \Log::info('[POS API] Filtering by featured products');
        }

        // Select fields and paginate
        $products = $query->select(
            'products.id',
            'products.name',
            'products.code',
            'products.image',
            'products.price',
            'products.cost',
            'products.category_id',
            'products.is_variant',
            'products.featured',
            'product_warehouse.qty'
        )
            ->groupBy('products.id')
            ->orderBy('products.name', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);

        \Log::info('[POS API] Query results', [
            'total_products' => $products->total(),
            'current_page_count' => $products->count()
        ]);

        // Format response
        $data = $products->map(function ($product) {
            $imageUrl = null;
            if ($product->image) {
                $imageName = explode(',', $product->image)[0];
                $imageUrl = url('images/product/' . $imageName);
            }

            return [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
                'image' => $imageUrl,
                'price' => (float) $product->price,
                'cost' => (float) $product->cost,
                'category_id' => $product->category_id,
                'is_variant' => (bool) $product->is_variant,
                'featured' => (bool) $product->featured,
                'qty' => (float) $product->qty,
                'stock_status' => $product->qty > 0 ? 'in_stock' : 'out_of_stock',
                'tax' => 0, // Default tax, can be calculated based on product tax settings
            ];
        });

        \Log::info('[POS API] Returning products', [
            'count' => $data->count(),
            'sample' => $data->first()
        ]);

        return response()->json([
            'success' => true,
            'data' => $data,
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'per_page' => $products->perPage(),
            'total' => $products->total()
        ]);
    }

    /**
     * Search products for POS autocomplete
     */
    public function search(Request $request)
    {
        $query = $request->input('query', '');
        if (empty($query)) {
            // Support /api/products/search/{query} style used by the mobile table generator
            $query = (string) $request->route('query', '');
        }
        $warehouseId = $request->input('warehouse_id');

        if (empty($query)) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        // Get warehouse_id from POS settings if not provided
        if (!$warehouseId) {
            $posSettings = \App\Models\PosSetting::latest()->first();
            if ($posSettings && $posSettings->warehouse_id) {
                $warehouseId = $posSettings->warehouse_id;
            } else {
                $warehouse = \App\Models\Warehouse::where('is_active', true)->first();
                if ($warehouse) {
                    $warehouseId = $warehouse->id;
                }
            }
        }

        if (!$warehouseId) {
            return response()->json([
                'success' => false,
                'message' => 'No warehouse configured',
                'data' => []
            ], 400);
        }

        // Search products
        $products = \App\Models\Product::query()
            ->join('product_warehouse', 'products.id', '=', 'product_warehouse.product_id')
            ->leftJoin('units', 'units.id', '=', 'products.unit_id')
            ->where('products.is_active', true)
            ->where('product_warehouse.warehouse_id', $warehouseId)
            ->where(function ($q) use ($query) {
                $q->where('products.name', 'LIKE', "%{$query}%")
                    ->orWhere('products.code', 'LIKE', "%{$query}%");
            });

        // Filter by stock if required
        if (config('without_stock') == 'no') {
            $products->where('product_warehouse.qty', '>', 0);
        }

        $products = $products->select(
            'products.id',
            'products.name',
            'products.code',
            'products.image',
            'products.price',
            'products.cost',
            'products.category_id',
            'products.is_variant',
            'product_warehouse.qty',
            'units.unit_name as unit_name'
        )
            ->groupBy('products.id')
            ->orderBy('products.name', 'asc')
            ->limit(10)
            ->get();

        $data = $products->map(function ($product) {
            $imageUrl = null;
            if ($product->image) {
                $imageName = explode(',', $product->image)[0];
                $imageUrl = url('images/product/' . $imageName);
            }

            return [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
                'image' => $imageUrl,
                'price' => (float) $product->price,
                'cost' => (float) $product->cost,
                'category_id' => $product->category_id,
                'is_variant' => (bool) $product->is_variant,
                'qty' => (float) $product->qty,
                'unit_name' => $product->unit_name,
                'stock_status' => $product->qty > 0 ? 'in_stock' : 'out_of_stock',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Display a listing of products (DataTables format) - product-data endpoint
     * Uses the same method as web to ensure consistency
     */
    public function productData(Request $request)
    {
        \Log::info('[API] ProductController: productData called', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'has_warehouse_id' => $request->has('warehouse_id'),
            'warehouse_id' => $request->input('warehouse_id'),
        ]);

        $request = $this->prepareRequest($request);

        // Use output buffering to capture the web controller's echo output
        ob_start();
        try {
            $webController = app(WebProductController::class);
            $webController->productData($request);
            $output = ob_get_clean();

            \Log::info('[API] ProductController: Web controller output captured', [
                'output_length' => strlen($output),
                'output_preview' => substr($output, 0, 200),
                'is_json' => json_decode($output) !== null
            ]);

            // Parse the DataTables response
            $jsonData = json_decode($output, true);

            // Return raw DataTables format (same as web page) so mobile app can use it directly
            if ($jsonData && isset($jsonData['data'])) {
                \Log::info('[API] ProductController: Returning raw DataTables format', [
                    'data_count' => is_array($jsonData['data']) ? count($jsonData['data']) : 0,
                    'recordsTotal' => $jsonData['recordsTotal'] ?? 0,
                    'recordsFiltered' => $jsonData['recordsFiltered'] ?? 0,
                ]);

                // Return the raw DataTables format - same as web page uses
                return response()->json($jsonData)
                    ->header('X-API-Version', '2.0')
                    ->header('X-Debug-Source', 'Api\ProductController@productData');
            }

            // If no data or invalid format, return empty DataTables structure
            $emptyData = [
                'draw' => isset($jsonData['draw']) ? (int) $jsonData['draw'] : intval($request->input('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ];

            \Log::info('[API] ProductController: No data found, returning empty DataTables structure');
            return response()->json($emptyData)
                ->header('X-API-Version', '2.0')
                ->header('X-Debug-Source', 'Api\ProductController@productData');
        } catch (\Exception $e) {
            ob_end_clean();
            \Log::error('[API] ProductController: Error calling web controller', [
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
     * Return add-product form schema as JSON for mobile app (GET /api/products/create-form).
     */
    public function createForm()
    {
        $brands = Brand::where('is_active', true)->orderBy('title')->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $units = Unit::where('is_active', true)->orderBy('unit_name')->get();
        $taxes = Tax::where('is_active', true)->orderBy('name')->get();

        $brandOptions = $brands->map(fn ($b) => ['value' => (string) $b->id, 'label' => $b->title ?? (string) $b->id])->values()->all();
        $categoryOptions = $categories->map(fn ($c) => ['value' => (string) $c->id, 'label' => $c->name])->values()->all();
        $unitOptions = $units->map(fn ($u) => ['value' => (string) $u->id, 'label' => $u->unit_name])->values()->all();
        $taxOptions = $taxes->map(fn ($t) => ['value' => (string) $t->id, 'label' => $t->name])->values()->all();

        // Step 1: About the Product (type, name, code, barcode_symbology, product_details)
        // Step 2: Product Groupings (category_id, brand_id, unit_id)
        // Step 3: Price And Tax (cost, price, wholesale_price, daily_sale_objective, qty, alert_quantity, tax_id, tax_method)
        // Step 4: Advanced Options (warranty, warranty_type)
        $barcodeOptions = [
            ['value' => 'C128', 'label' => 'Code 128'],
            ['value' => 'C39', 'label' => 'Code 39'],
            ['value' => 'UPCA', 'label' => 'UPC-A'],
            ['value' => 'UPCE', 'label' => 'UPC-E'],
            ['value' => 'EAN8', 'label' => 'EAN-8'],
            ['value' => 'EAN13', 'label' => 'EAN-13'],
        ];
        $fields = [
            ['name' => 'type', 'type' => 'select', 'label' => 'Product Type', 'value' => 'standard', 'options' => [
                ['value' => 'standard', 'label' => 'Standard'],
                ['value' => 'combo', 'label' => 'Combo'],
                ['value' => 'digital', 'label' => 'Digital'],
                ['value' => 'service', 'label' => 'Service'],
            ]],
            ['name' => 'name', 'type' => 'text', 'label' => 'Product Name', 'value' => '', 'required' => true],
            ['name' => 'code', 'type' => 'text', 'label' => 'Product Code', 'value' => '', 'required' => true],
            ['name' => 'barcode_symbology', 'type' => 'select', 'label' => 'Barcode Symbology', 'value' => 'C128', 'required' => true, 'options' => $barcodeOptions],
            ['name' => 'product_details', 'type' => 'text', 'label' => 'Product Details', 'value' => '', 'multiline' => true],
            ['name' => 'category_id', 'type' => 'select', 'label' => 'Category', 'value' => null, 'options' => $categoryOptions, 'required' => true],
            ['name' => 'brand_id', 'type' => 'select', 'label' => 'Brand', 'value' => null, 'options' => $brandOptions, 'required' => true],
            ['name' => 'unit_id', 'type' => 'select', 'label' => 'Product Unit', 'value' => null, 'options' => $unitOptions, 'required' => true],
            ['name' => 'cost', 'type' => 'number', 'label' => 'Product Cost', 'value' => '0', 'keyboard_type' => 'number', 'required' => true],
            ['name' => 'price', 'type' => 'number', 'label' => 'Product Price', 'value' => '0', 'keyboard_type' => 'number', 'required' => true],
            ['name' => 'wholesale_price', 'type' => 'number', 'label' => 'Wholesale Price', 'value' => '', 'keyboard_type' => 'number'],
            ['name' => 'daily_sale_objective', 'type' => 'number', 'label' => 'Daily Sale Objective', 'value' => '', 'keyboard_type' => 'number'],
            ['name' => 'qty', 'type' => 'number', 'label' => 'Quantity', 'value' => '0', 'keyboard_type' => 'number', 'required' => true],
            ['name' => 'alert_quantity', 'type' => 'number', 'label' => 'Alert Quantity', 'value' => '10', 'keyboard_type' => 'number'],
            ['name' => 'tax_id', 'type' => 'select', 'label' => 'Tax', 'value' => null, 'options' => $taxOptions],
            ['name' => 'tax_method', 'type' => 'select', 'label' => 'Tax Method', 'value' => '1', 'options' => [
                ['value' => '1', 'label' => 'Exclusive'],
                ['value' => '0', 'label' => 'Inclusive'],
            ]],
            ['name' => 'warranty', 'type' => 'number', 'label' => 'Warranty', 'value' => '', 'keyboard_type' => 'number'],
            ['name' => 'warranty_type', 'type' => 'select', 'label' => 'Warranty Type', 'value' => 'months', 'options' => [
                ['value' => 'days', 'label' => 'Days'],
                ['value' => 'months', 'label' => 'Months'],
                ['value' => 'years', 'label' => 'Years'],
            ]],
            ['name' => 'featured', 'type' => 'checkbox', 'label' => 'Featured', 'value' => 0, 'description' => 'Featured product will be displayed in POS'],
            ['name' => 'is_embeded', 'type' => 'checkbox', 'label' => 'Embedded Barcode', 'value' => 0, 'description' => 'Check if this product will be used in weight scale machine'],
            ['name' => 'is_imei', 'type' => 'checkbox', 'label' => 'This product has IMEI or Serial numbers', 'value' => 0],
        ];

        return response()->json([
            'title' => 'Add Product',
            'method' => 'POST',
            'submit_url' => 'products',
            'fields' => $fields,
        ]);
    }

    /**
     * Generate unique product code for mobile app. GET /api/products/gencode
     */
    public function generateCode()
    {
        $code = Keygen::numeric(8)->generate();

        return response()->json(['code' => (string) $code]);
    }

    /**
     * Create product from mobile app (JSON body). POST /api/products
     */
    public function store(Request $request)
    {
        $input = $request->all();
        if (isset($input['image']) && $input['image'] instanceof \Illuminate\Http\UploadedFile) {
            unset($input['image']);
        }
        $validator = Validator::make($input, [
            'name' => 'required|max:255',
            'code' => [
                'required',
                'max:255',
                \Illuminate\Validation\Rule::unique('products')->where(function ($query) {
                    return $query->where('is_active', true);
                }),
            ],
            'barcode_symbology' => 'required|string|max:20',
            'category_id' => 'required',
            'brand_id' => 'required',
            'unit_id' => 'required',
            'cost' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $allowed = [
            'name', 'code', 'type', 'barcode_symbology', 'brand_id', 'category_id', 'unit_id',
            'cost', 'price', 'wholesale_price', 'daily_sale_objective', 'qty', 'alert_quantity',
            'tax_id', 'tax_method', 'product_details', 'warranty', 'warranty_type',
            'featured', 'is_embeded', 'is_imei',
        ];
        $data = array_intersect_key($input, array_flip($allowed));

        foreach (['brand_id', 'category_id', 'unit_id', 'tax_id'] as $key) {
            if (array_key_exists($key, $data) && ($data[$key] === '' || $data[$key] === null)) {
                $data[$key] = null;
            }
        }
        foreach (['cost', 'price', 'wholesale_price', 'daily_sale_objective', 'qty', 'alert_quantity', 'warranty'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== null && $data[$key] !== '') {
                $data[$key] = is_numeric($data[$key]) ? (float) $data[$key] : 0;
            }
        }
        if (!isset($data['type'])) {
            $data['type'] = 'standard';
        }
        if (array_key_exists('tax_method', $data) && $data['tax_method'] !== null) {
            $data['tax_method'] = in_array($data['tax_method'], ['1', 1, true], true) ? 1 : 0;
        }
        foreach (['featured', 'is_embeded', 'is_imei'] as $key) {
            $data[$key] = array_key_exists($key, $data) && in_array($data[$key], [1, '1', true], true) ? 1 : 0;
        }

        $data['is_active'] = true;
        $data['barcode_symbology'] = $data['barcode_symbology'] ?? 'C128';

        // Handle image upload from app (multipart/form-data with field "image")
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
            $imageName = date('Ymdhis') . '.' . $ext;
            $this->ensureProductImageDirsExist();
            $file->move(public_path('images/product'), $imageName);
            try {
                $manager = new ImageManager(new GdDriver());
                $image = $manager->read(public_path('images/product/' . $imageName));
                $this->storeProductImageSizes($image, $imageName);
            } catch (\Throwable $e) {
                // Keep main image even if resize fails
            }
            $data['image'] = $imageName;
        } else {
            $data['image'] = 'zummXD2dvAtI.png';
        }

        // Match web: purchase/sale unit same as unit_id for standard products
        if (isset($data['unit_id']) && $data['unit_id']) {
            $data['purchase_unit_id'] = $data['unit_id'];
            $data['sale_unit_id'] = $data['unit_id'];
        } else {
            $data['purchase_unit_id'] = null;
            $data['sale_unit_id'] = null;
        }

        // Ensure numeric defaults for fields the web create uses
        if (!isset($data['cost'])) {
            $data['cost'] = 0;
        }
        if (!isset($data['price'])) {
            $data['price'] = 0;
        }
        if (!isset($data['qty'])) {
            $data['qty'] = 0;
        }
        if (!isset($data['alert_quantity'])) {
            $data['alert_quantity'] = 10;
        }

        try {
            $product = Product::create($data);

            // Create product_warehouse rows so product appears in stock (one per active warehouse)
            $warehouses = \App\Models\Warehouse::where('is_active', true)->get();
            foreach ($warehouses as $warehouse) {
                \App\Models\Product_Warehouse::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'warehouse_id' => $warehouse->id,
                    ],
                    ['qty' => (float) ($data['qty'] ?? 0)]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'id' => $product->id,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create product: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function ensureProductImageDirsExist(): void
    {
        $dirs = ['xlarge', 'large', 'medium', 'small'];
        foreach ($dirs as $dir) {
            $path = public_path('images/product/' . $dir);
            if (! is_dir($path)) {
                mkdir($path, 0755, true);
            }
        }
    }

    private function storeProductImageSizes($image, string $imageName): void
    {
        $basePath = public_path('images/product/' . $imageName);
        $manager = new ImageManager(new GdDriver());
        $image->resize(1000, 1250)->save(public_path('images/product/xlarge/' . $imageName));
        $manager->read($basePath)->resize(500, 500)->save(public_path('images/product/large/' . $imageName));
        $manager->read($basePath)->resize(250, 250)->save(public_path('images/product/medium/' . $imageName));
        $manager->read($basePath)->resize(100, 100)->save(public_path('images/product/small/' . $imageName));
    }

    /**
     * Return product edit form schema as JSON for mobile app (same shape as create-form, with product values).
     * GET /api/products/{id}
     */
    public function show($id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $brands = Brand::where('is_active', true)->orderBy('title')->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $units = Unit::where('is_active', true)->orderBy('unit_name')->get();
        $taxes = Tax::where('is_active', true)->orderBy('name')->get();

        $brandOptions = $brands->map(fn ($b) => ['value' => (string) $b->id, 'label' => $b->title ?? (string) $b->id])->values()->all();
        $categoryOptions = $categories->map(fn ($c) => ['value' => (string) $c->id, 'label' => $c->name])->values()->all();
        $unitOptions = $units->map(fn ($u) => ['value' => (string) $u->id, 'label' => $u->unit_name])->values()->all();
        $taxOptions = $taxes->map(fn ($t) => ['value' => (string) $t->id, 'label' => $t->name])->values()->all();

        $barcodeOptions = [
            ['value' => 'C128', 'label' => 'Code 128'],
            ['value' => 'C39', 'label' => 'Code 39'],
            ['value' => 'UPCA', 'label' => 'UPC-A'],
            ['value' => 'UPCE', 'label' => 'UPC-E'],
            ['value' => 'EAN8', 'label' => 'EAN-8'],
            ['value' => 'EAN13', 'label' => 'EAN-13'],
        ];

        // Same field set as create-form so step modal can use one schema for add/edit
        $fields = [
            ['name' => 'type', 'type' => 'select', 'label' => 'Product Type', 'value' => $product->type ?? 'standard', 'options' => [
                ['value' => 'standard', 'label' => 'Standard'],
                ['value' => 'combo', 'label' => 'Combo'],
                ['value' => 'digital', 'label' => 'Digital'],
                ['value' => 'service', 'label' => 'Service'],
            ]],
            ['name' => 'name', 'type' => 'text', 'label' => 'Product Name', 'value' => $product->name ?? '', 'required' => true],
            ['name' => 'code', 'type' => 'text', 'label' => 'Product Code', 'value' => $product->code ?? '', 'required' => true],
            ['name' => 'barcode_symbology', 'type' => 'select', 'label' => 'Barcode Symbology', 'value' => $product->barcode_symbology ?? 'C128', 'required' => true, 'options' => $barcodeOptions],
            ['name' => 'product_details', 'type' => 'text', 'label' => 'Product Details', 'value' => $product->product_details ?? '', 'multiline' => true],
            ['name' => 'category_id', 'type' => 'select', 'label' => 'Category', 'value' => $product->category_id ? (string) $product->category_id : null, 'options' => $categoryOptions, 'required' => true],
            ['name' => 'brand_id', 'type' => 'select', 'label' => 'Brand', 'value' => $product->brand_id ? (string) $product->brand_id : null, 'options' => $brandOptions, 'required' => true],
            ['name' => 'unit_id', 'type' => 'select', 'label' => 'Product Unit', 'value' => $product->unit_id ? (string) $product->unit_id : null, 'options' => $unitOptions, 'required' => true],
            ['name' => 'cost', 'type' => 'number', 'label' => 'Product Cost', 'value' => $product->cost !== null ? (string) $product->cost : '0', 'keyboard_type' => 'number', 'required' => true],
            ['name' => 'price', 'type' => 'number', 'label' => 'Product Price', 'value' => $product->price !== null ? (string) $product->price : '0', 'keyboard_type' => 'number', 'required' => true],
            ['name' => 'wholesale_price', 'type' => 'number', 'label' => 'Wholesale Price', 'value' => $product->wholesale_price !== null ? (string) $product->wholesale_price : '', 'keyboard_type' => 'number'],
            ['name' => 'daily_sale_objective', 'type' => 'number', 'label' => 'Daily Sale Objective', 'value' => $product->daily_sale_objective !== null ? (string) $product->daily_sale_objective : '', 'keyboard_type' => 'number'],
            ['name' => 'qty', 'type' => 'number', 'label' => 'Quantity', 'value' => $product->qty !== null ? (string) $product->qty : '0', 'keyboard_type' => 'number', 'required' => true],
            ['name' => 'alert_quantity', 'type' => 'number', 'label' => 'Alert Quantity', 'value' => $product->alert_quantity !== null ? (string) $product->alert_quantity : '0', 'keyboard_type' => 'number'],
            ['name' => 'tax_id', 'type' => 'select', 'label' => 'Tax', 'value' => $product->tax_id ? (string) $product->tax_id : null, 'options' => $taxOptions],
            ['name' => 'tax_method', 'type' => 'select', 'label' => 'Tax Method', 'value' => (string) ($product->tax_method ?? '1'), 'options' => [
                ['value' => '1', 'label' => 'Exclusive'],
                ['value' => '0', 'label' => 'Inclusive'],
            ]],
            ['name' => 'warranty', 'type' => 'number', 'label' => 'Warranty', 'value' => $product->warranty !== null ? (string) $product->warranty : '', 'keyboard_type' => 'number'],
            ['name' => 'warranty_type', 'type' => 'select', 'label' => 'Warranty Type', 'value' => $product->warranty_type ?? 'months', 'options' => [
                ['value' => 'days', 'label' => 'Days'],
                ['value' => 'months', 'label' => 'Months'],
                ['value' => 'years', 'label' => 'Years'],
            ]],
            ['name' => 'featured', 'type' => 'checkbox', 'label' => 'Featured', 'value' => (int) $product->featured, 'description' => 'Featured product will be displayed in POS'],
            ['name' => 'is_embeded', 'type' => 'checkbox', 'label' => 'Embedded Barcode', 'value' => (int) $product->is_embeded, 'description' => 'Check if this product will be used in weight scale machine'],
            ['name' => 'is_imei', 'type' => 'checkbox', 'label' => 'This product has IMEI or Serial numbers', 'value' => (int) $product->is_imei],
        ];

        return response()->json([
            'title' => 'Edit Product',
            'method' => 'PUT',
            'submit_url' => 'products/' . $id,
            'fields' => $fields,
        ]);
    }

    /**
     * Update product from mobile app (JSON body).
     * PUT /api/products/{id}
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $input = $request->all();
        if (isset($input['image']) && $input['image'] instanceof \Illuminate\Http\UploadedFile) {
            unset($input['image']);
        }

        $validator = Validator::make($input, [
            'name' => 'sometimes|max:255',
            'code' => [
                'sometimes',
                'max:255',
                \Illuminate\Validation\Rule::unique('products')->ignore($id)->where(function ($query) {
                    return $query->where('is_active', true);
                }),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $allowed = [
            'name', 'code', 'type', 'barcode_symbology', 'brand_id', 'category_id', 'unit_id',
            'cost', 'price', 'wholesale_price', 'daily_sale_objective', 'qty', 'alert_quantity',
            'tax_id', 'tax_method', 'product_details', 'warranty', 'warranty_type',
            'featured', 'is_embeded', 'is_imei',
        ];
        $data = array_intersect_key($input, array_flip($allowed));

        foreach (['brand_id', 'category_id', 'unit_id', 'tax_id'] as $key) {
            if (array_key_exists($key, $data) && ($data[$key] === '' || $data[$key] === null)) {
                $data[$key] = null;
            }
        }
        foreach (['cost', 'price', 'wholesale_price', 'daily_sale_objective', 'qty', 'alert_quantity', 'warranty'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== null && $data[$key] !== '') {
                $data[$key] = is_numeric($data[$key]) ? (float) $data[$key] : null;
            }
        }
        if (array_key_exists('tax_method', $data) && $data['tax_method'] !== null) {
            $data['tax_method'] = in_array($data['tax_method'], ['1', 1, true], true) ? 1 : 0;
        }
        foreach (['featured', 'is_embeded', 'is_imei'] as $key) {
            $data[$key] = array_key_exists($key, $data) && in_array($data[$key], [1, '1', true], true) ? 1 : 0;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
            $imageName = date('Ymdhis') . '.' . $ext;
            $this->ensureProductImageDirsExist();
            $file->move(public_path('images/product'), $imageName);
            try {
                $manager = new ImageManager(new GdDriver());
                $image = $manager->read(public_path('images/product/' . $imageName));
                $this->storeProductImageSizes($image, $imageName);
            } catch (\Throwable $e) {
                // keep main image
            }
            $data['image'] = $imageName;
        }

        try {
            $product->update($data);
            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update product: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete product (soft delete by marking as inactive).
     * DELETE /api/products/{id}
     */
    public function destroy($id)
    {
        try {
            $product = Product::find($id);
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found',
                ], 404);
            }

            // Soft delete by marking as inactive (matching web behavior)
            $product->is_active = false;
            $product->save();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete product: ' . $e->getMessage(),
            ], 500);
        }
    }
}

