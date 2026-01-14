<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SaleController as WebSaleController;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /**
     * Display a listing of sales (DataTables format)
     */
    public function index(Request $request)
    {
        // Set default date range if not provided
        if (!$request->has('starting_date')) {
            $request->merge(['starting_date' => date('Y-m-01')]);
        }
        if (!$request->has('ending_date')) {
            $request->merge(['ending_date' => date('Y-m-d')]);
        }
        
        // Set default draw for DataTables
        if (!$request->has('draw')) {
            $request->merge(['draw' => 1]);
        }
        
        // Set default pagination if not provided
        if (!$request->has('start')) {
            $request->merge(['start' => 0]);
        }
        if (!$request->has('length')) {
            $request->merge(['length' => 10]);
        }
        if (!$request->has('order.0.column')) {
            $request->merge(['order' => [['column' => 2, 'dir' => 'desc']]]);
        }
        
        // Delegate to web controller's saleData method
        $webController = new WebSaleController();
        return $webController->saleData($request);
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

