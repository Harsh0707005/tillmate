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
        // Set default date range if not provided (match web controller default: 1 year ago to today)
        if (!$request->has('starting_date') || empty($request->input('starting_date'))) {
            $request->merge(['starting_date' => date("Y-m-d", strtotime(date('Y-m-d', strtotime('-1 year', strtotime(date('Y-m-d'))))))]);
        }
        if (!$request->has('ending_date') || empty($request->input('ending_date'))) {
            $request->merge(['ending_date' => date('Y-m-d')]);
        }
        
        // Convert GET request to POST format expected by saleData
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
                $request->merge(['order' => [['column' => 1, 'dir' => 'desc']]]);
            }
        }
        
        // Ensure POST request has all required DataTables parameters
        if ($request->isMethod('post')) {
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
     * Transform DataTables format to Flutter app format
     */
    private function transformToFlutterFormat($datatablesResponse)
    {
        \Log::info('[API] SaleController: Transforming response', [
            'response_type' => gettype($datatablesResponse),
            'response_length' => is_string($datatablesResponse) ? strlen($datatablesResponse) : 'N/A',
            'response_preview' => is_string($datatablesResponse) ? substr($datatablesResponse, 0, 200) : 'N/A'
        ]);
        
        // Parse the JSON response if it's a string
        if (is_string($datatablesResponse)) {
            $data = json_decode($datatablesResponse, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                \Log::error('[API] SaleController: JSON decode error', [
                    'error' => json_last_error_msg(),
                    'response_preview' => substr($datatablesResponse, 0, 500)
                ]);
                return [
                    'rows' => [],
                    'columns' => [],
                    'title' => 'Sales'
                ];
            }
        } else {
            $data = $datatablesResponse;
        }
        
        \Log::info('[API] SaleController: Parsed data structure', [
            'has_data' => isset($data['data']),
            'data_type' => isset($data['data']) ? gettype($data['data']) : 'N/A',
            'data_count' => isset($data['data']) && is_array($data['data']) ? count($data['data']) : 0,
            'recordsTotal' => $data['recordsTotal'] ?? 'N/A',
            'recordsFiltered' => $data['recordsFiltered'] ?? 'N/A'
        ]);
        
        if (!isset($data['data']) || !is_array($data['data'])) {
            \Log::warning('[API] SaleController: No data found in response');
            return [
                'rows' => [],
                'columns' => [],
                'title' => 'Sales'
            ];
        }
        
        $rows = $data['data'];
        
        \Log::info('[API] SaleController: Processing rows', [
            'row_count' => count($rows),
            'first_row_keys' => !empty($rows) ? array_keys($rows[0]) : []
        ]);
        
        // Generate columns from the first row's keys
        $columns = [];
        if (!empty($rows)) {
            $firstRow = $rows[0];
            foreach ($firstRow as $key => $value) {
                // Skip internal fields that shouldn't be displayed
                if (in_array($key, ['key', 'sale', 'options'])) {
                    continue;
                }
                
                // Determine column type
                $type = 'text';
                if (in_array($key, ['grand_total', 'returned_amount', 'paid_amount', 'due'])) {
                    $type = 'number';
                } elseif (in_array($key, ['date', 'created_at', 'updated_at'])) {
                    $type = 'date';
                }
                
                // Generate label from key
                $label = ucwords(str_replace(['_', '-'], ' ', $key));
                
                $columns[] = [
                    'label' => $label,
                    'field' => $key,
                    'type' => $type
                ];
            }
        }
        
        // Clean up HTML from rows for mobile display
        foreach ($rows as &$row) {
            foreach ($row as $key => &$value) {
                if (is_string($value)) {
                    // Remove HTML tags but keep text content
                    $value = strip_tags($value);
                    // Clean up extra whitespace
                    $value = preg_replace('/\s+/', ' ', trim($value));
                }
            }
        }
        
        $result = [
            'rows' => $rows,
            'columns' => $columns,
            'title' => 'Sales',
            'recordsTotal' => $data['recordsTotal'] ?? count($rows),
            'recordsFiltered' => $data['recordsFiltered'] ?? count($rows)
        ];
        
        \Log::info('[API] SaleController: Transformation complete', [
            'rows_count' => count($result['rows']),
            'columns_count' => count($result['columns']),
            'column_names' => array_column($result['columns'], 'field')
        ]);
        
        return $result;
    }
    
    /**
     * Display a listing of sales (DataTables format)
     * Uses the same method as web to ensure consistency
     */
    public function index(Request $request)
    {
        $request = $this->prepareRequest($request);
        
        \Log::info('[API] SaleController: index called', [
            'method' => $request->method(),
            'has_starting_date' => $request->has('starting_date'),
            'has_ending_date' => $request->has('ending_date'),
            'starting_date' => $request->input('starting_date'),
            'ending_date' => $request->input('ending_date')
        ]);
        
        // Convert GET request to POST for web controller
        // The web controller's saleData method expects POST with DataTables parameters
        $postRequest = Request::create('/sales/sale-data', 'POST', $request->all());
        $postRequest->headers->replace($request->headers->all());
        $postRequest->setMethod('POST');
        
        // Use output buffering to capture the web controller's echo output
        ob_start();
        try {
            $webController = app(WebSaleController::class);
            $webController->saleData($postRequest);
            $output = ob_get_clean();
            
            \Log::info('[API] SaleController: Web controller output captured', [
                'output_length' => strlen($output),
                'output_preview' => substr($output, 0, 500),
                'is_json' => json_decode($output) !== null
            ]);
            
            if (empty($output)) {
                \Log::warning('[API] SaleController: Empty output from web controller');
                return response()->json([
                    'rows' => [],
                    'columns' => [],
                    'title' => 'Sales',
                    'error' => 'Empty response from server'
                ], 500);
            }
        } catch (\Exception $e) {
            ob_end_clean();
            \Log::error('[API] SaleController: Error calling web controller', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'rows' => [],
                'columns' => [],
                'title' => 'Sales',
                'error' => 'Failed to fetch data: ' . $e->getMessage()
            ], 500);
        }
        
        // Transform DataTables format to Flutter format
        $transformed = $this->transformToFlutterFormat($output);
        
        return response()->json($transformed);
    }
    
    /**
     * Handle POST requests to sale-data endpoint
     * Delegates to web controller to ensure consistency
     */
    public function saleData(Request $request)
    {
        $request = $this->prepareRequest($request);
        
        \Log::info('[API] SaleController: saleData called', [
            'method' => $request->method(),
            'has_starting_date' => $request->has('starting_date'),
            'has_ending_date' => $request->has('ending_date'),
            'starting_date' => $request->input('starting_date'),
            'ending_date' => $request->input('ending_date')
        ]);
        
        // Use output buffering to capture the web controller's echo output
        ob_start();
        try {
            $webController = app(WebSaleController::class);
            $webController->saleData($request);
            $output = ob_get_clean();
            
            \Log::info('[API] SaleController: Web controller output captured (saleData)', [
                'output_length' => strlen($output),
                'output_preview' => substr($output, 0, 500),
                'is_json' => json_decode($output) !== null
            ]);
            
            if (empty($output)) {
                \Log::warning('[API] SaleController: Empty output from web controller (saleData)');
                return response()->json([
                    'rows' => [],
                    'columns' => [],
                    'title' => 'Sales',
                    'error' => 'Empty response from server'
                ], 500);
            }
        } catch (\Exception $e) {
            ob_end_clean();
            \Log::error('[API] SaleController: Error calling web controller (saleData)', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'rows' => [],
                'columns' => [],
                'title' => 'Sales',
                'error' => 'Failed to fetch data: ' . $e->getMessage()
            ], 500);
        }
        
        // Transform DataTables format to Flutter format
        $transformed = $this->transformToFlutterFormat($output);
        
        return response()->json($transformed);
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
