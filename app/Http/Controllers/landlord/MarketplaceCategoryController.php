<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class MarketplaceCategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index()
    {
        $categories = MarketplaceCategory::withCount('products')
            ->with('subcategories')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('landlord.marketplace.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('landlord.marketplace.categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marketplace_categories,name',
            'image' => 'nullable|url',
        ]);

        try {
            $category = MarketplaceCategory::create([
                'name' => $request->name,
                'image' => $request->image,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category created successfully',
                'category' => $category->load('subcategories'),
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create category', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to create category',
            ], 500);
        }
    }

    /**
     * Display the specified category.
     */
    public function show($id)
    {
        try {
            $category = MarketplaceCategory::with(['subcategories', 'products'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'category' => $category,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Category not found',
            ], 404);
        }
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marketplace_categories,name,' . $id,
            'image' => 'nullable|url',
        ]);

        try {
            $category = MarketplaceCategory::findOrFail($id);
            
            $category->update([
                'name' => $request->name,
                'image' => $request->image,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully',
                'category' => $category->fresh(['subcategories']),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Category not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to update category', [
                'error' => $e->getMessage(),
                'category_id' => $id,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to update category',
            ], 500);
        }
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy($id)
    {
        try {
            $category = MarketplaceCategory::findOrFail($id);
            
            // Check if category has products
            if ($category->products()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot delete category with existing products. Please delete or reassign products first.',
                ], 400);
            }
            
            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Category not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to delete category', [
                'error' => $e->getMessage(),
                'category_id' => $id,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to delete category',
            ], 500);
        }
    }

    /**
     * Get all categories for API/AJAX requests.
     */
    public function getAll()
    {
        try {
            $categories = MarketplaceCategory::withCount('products')
                ->with('subcategories')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'categories' => $categories,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch categories', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch categories',
            ], 500);
        }
    }
}
