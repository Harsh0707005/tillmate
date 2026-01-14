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
