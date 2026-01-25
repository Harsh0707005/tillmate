<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ProductController as WebProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            'product_warehouse.qty'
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

    public function store(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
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

