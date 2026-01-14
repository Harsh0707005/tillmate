<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerController as WebCustomerController;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers (DataTables format)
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
            $request->merge(['order' => [['column' => 0, 'dir' => 'desc']]]);
        }
        
        // Delegate to web controller's customerData method
        $webController = new WebCustomerController();
        return $webController->customerData($request);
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

