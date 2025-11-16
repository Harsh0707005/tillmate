<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceCategory;
use App\Models\MarketplaceSubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MarketplaceSubcategoryController extends Controller
{
    /**
     * Display a listing of the subcategories.
     */
    public function index(Request $request)
    {
        $query = MarketplaceSubcategory::with('category')
            ->withCount('products');

        // Filter by category if provided
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $subcategories = $query->orderBy('created_at', 'desc')->get();
        $categories = MarketplaceCategory::orderBy('name')->get();

        return view('landlord.marketplace.subcategories.index', compact('subcategories', 'categories'));
    }

    /**
     * Store a newly created subcategory in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:marketplace_categories,id',
            'image' => 'nullable|url',
        ]);

        try {
            // Verify category exists
            $category = MarketplaceCategory::findOrFail($request->category_id);

            $subcategory = MarketplaceSubcategory::create([
                'name' => $request->name,
                'image' => $request->image,
                'category_id' => $request->category_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Subcategory created successfully',
                'subcategory' => $subcategory->load('category'),
            ], 201);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Category not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to create subcategory', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to create subcategory',
            ], 500);
        }
    }

    /**
     * Display the specified subcategory.
     */
    public function show($id)
    {
        try {
            $subcategory = MarketplaceSubcategory::with(['category', 'products'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'subcategory' => $subcategory,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Subcategory not found',
            ], 404);
        }
    }

    /**
     * Update the specified subcategory in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'sometimes|required|exists:marketplace_categories,id',
            'image' => 'nullable|url',
        ]);

        try {
            $subcategory = MarketplaceSubcategory::findOrFail($id);

            $updateData = [
                'name' => $request->name,
            ];

            if ($request->has('image')) {
                $updateData['image'] = $request->image;
            }

            if ($request->has('category_id')) {
                // Verify category exists
                $category = MarketplaceCategory::findOrFail($request->category_id);
                $updateData['category_id'] = $request->category_id;
            }

            $subcategory->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Subcategory updated successfully',
                'subcategory' => $subcategory->fresh(['category']),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Subcategory or Category not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to update subcategory', [
                'error' => $e->getMessage(),
                'subcategory_id' => $id,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to update subcategory',
            ], 500);
        }
    }

    /**
     * Remove the specified subcategory from storage.
     */
    public function destroy($id)
    {
        try {
            $subcategory = MarketplaceSubcategory::findOrFail($id);
            
            // Check if subcategory has products
            if ($subcategory->products()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot delete subcategory with existing products. Please delete or reassign products first.',
                ], 400);
            }
            
            $subcategory->delete();

            return response()->json([
                'success' => true,
                'message' => 'Subcategory deleted successfully',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Subcategory not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to delete subcategory', [
                'error' => $e->getMessage(),
                'subcategory_id' => $id,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to delete subcategory',
            ], 500);
        }
    }

    /**
     * Get subcategories by category for API/AJAX requests.
     */
    public function getByCategory($categoryId)
    {
        try {
            $subcategories = MarketplaceSubcategory::where('category_id', $categoryId)
                ->withCount('products')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'subcategories' => $subcategories,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch subcategories by category', [
                'error' => $e->getMessage(),
                'category_id' => $categoryId,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch subcategories',
            ], 500);
        }
    }
}
