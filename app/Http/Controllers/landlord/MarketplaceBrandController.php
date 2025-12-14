<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MarketplaceBrandController extends Controller
{
    /**
     * Display a listing of the brands.
     */
    public function index()
    {
        $brands = MarketplaceBrand::withCount('products')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('landlord.marketplace.brands.index', compact('brands'));
    }

    /**
     * Store a newly created brand in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marketplace_brands,name',
            'image' => 'nullable|url',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        try {
            $brand = MarketplaceBrand::create([
                'name' => $request->name,
                'image' => $request->image,
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? $request->is_active : true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Brand created successfully',
                'brand' => $brand,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create brand', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to create brand',
            ], 500);
        }
    }

    /**
     * Display the specified brand.
     */
    public function show($id)
    {
        try {
            $brand = MarketplaceBrand::with('products')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'brand' => $brand,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Brand not found',
            ], 404);
        }
    }

    /**
     * Update the specified brand in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marketplace_brands,name,' . $id,
            'image' => 'nullable|url',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        try {
            $brand = MarketplaceBrand::findOrFail($id);
            
            $brand->update([
                'name' => $request->name,
                'image' => $request->image,
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? $request->is_active : $brand->is_active,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Brand updated successfully',
                'brand' => $brand->fresh(),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Brand not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to update brand', [
                'error' => $e->getMessage(),
                'brand_id' => $id,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to update brand',
            ], 500);
        }
    }

    /**
     * Remove the specified brand from storage.
     */
    public function destroy($id)
    {
        try {
            $brand = MarketplaceBrand::findOrFail($id);
            
            // Check if brand has products
            if ($brand->products()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot delete brand with existing products. Please delete or reassign products first.',
                ], 400);
            }
            
            $brand->delete();

            return response()->json([
                'success' => true,
                'message' => 'Brand deleted successfully',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Brand not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to delete brand', [
                'error' => $e->getMessage(),
                'brand_id' => $id,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to delete brand',
            ], 500);
        }
    }

    /**
     * Get all brands for API/AJAX requests.
     */
    public function getAll()
    {
        try {
            $brands = MarketplaceBrand::withCount('products')
                ->orderBy('name', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'brands' => $brands,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch brands', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch brands',
            ], 500);
        }
    }

    /**
     * Get only active brands for dropdowns.
     */
    public function getActive()
    {
        try {
            $brands = MarketplaceBrand::active()
                ->orderBy('name', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'brands' => $brands,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch active brands', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch active brands',
            ], 500);
        }
    }
}
