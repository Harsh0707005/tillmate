<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\PurchaseController as WebPurchaseController;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases (DataTables format)
     * Uses the same method as web to ensure consistency
     */
    public function index(Request $request)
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
        
        // Use Laravel's service container to resolve the web controller with its dependencies
        $webController = app(WebPurchaseController::class);
        return $webController->purchaseData($request);
    }
    
    /**
     * Handle POST requests to purchase-data endpoint
     * Delegates to web controller to ensure consistency
     */
    public function purchaseData(Request $request)
    {
        // Use Laravel's service container to resolve the web controller with its dependencies
        $webController = app(WebPurchaseController::class);
        return $webController->purchaseData($request);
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
