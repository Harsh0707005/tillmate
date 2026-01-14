<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\PurchaseController as WebPurchaseController;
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
     * Transform DataTables format to Flutter app format
     */
    private function transformToFlutterFormat($datatablesResponse)
    {
        // Parse the JSON response if it's a string
        if (is_string($datatablesResponse)) {
            $data = json_decode($datatablesResponse, true);
        } else {
            $data = $datatablesResponse;
        }
        
        if (!isset($data['data']) || !is_array($data['data'])) {
            return [
                'rows' => [],
                'columns' => [],
                'title' => 'Purchases'
            ];
        }
        
        $rows = $data['data'];
        
        // Generate columns from the first row's keys
        $columns = [];
        if (!empty($rows)) {
            $firstRow = $rows[0];
            foreach ($firstRow as $key => $value) {
                // Skip internal fields that shouldn't be displayed
                if (in_array($key, ['key', 'purchase', 'options'])) {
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
        
        return [
            'rows' => $rows,
            'columns' => $columns,
            'title' => 'Purchases',
            'recordsTotal' => $data['recordsTotal'] ?? count($rows),
            'recordsFiltered' => $data['recordsFiltered'] ?? count($rows)
        ];
    }
    
    /**
     * Display a listing of purchases (DataTables format)
     * Uses the same method as web to ensure consistency
     */
    public function index(Request $request)
    {
        $request = $this->prepareRequest($request);
        
        // Use output buffering to capture the web controller's echo output
        ob_start();
        $webController = app(WebPurchaseController::class);
        $webController->purchaseData($request);
        $output = ob_get_clean();
        
        // Transform DataTables format to Flutter format
        $transformed = $this->transformToFlutterFormat($output);
        
        return response()->json($transformed);
    }
    
    /**
     * Handle POST requests to purchase-data endpoint
     * Delegates to web controller to ensure consistency
     */
    public function purchaseData(Request $request)
    {
        $request = $this->prepareRequest($request);
        
        // Use output buffering to capture the web controller's echo output
        ob_start();
        $webController = app(WebPurchaseController::class);
        $webController->purchaseData($request);
        $output = ob_get_clean();
        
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
