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
     * Display a listing of products (DataTables format)
     */
    public function index(Request $request)
    {
        // Set default pagination if not provided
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
                'draw' => isset($jsonData['draw']) ? (int)$jsonData['draw'] : intval($request->input('draw', 1)),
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

