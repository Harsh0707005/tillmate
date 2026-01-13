<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function test()
    {
        return response()->json(['success' => true, 'message' => 'API test successful']);
    }

    public function index()
    {
        $items = Brand::where('is_active', true)->get();
        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    public function store(Request $request)
    {
        // Implementation needed - delegate to main controller or implement here
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function show($id)
    {
        $item = Brand::where('is_active', true)->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $item
        ]);
    }

    public function update(Request $request, $id)
    {
        // Implementation needed
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function destroy($id)
    {
        $item = Brand::findOrFail($id);
        $item->is_active = false;
        $item->save();
        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}

