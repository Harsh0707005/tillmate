<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceBrand;
use App\Models\MarketplaceDistributor;
use App\Models\MarketplaceCategory;
use App\Models\MarketplaceSubcategory;
use App\Models\MarketplaceProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MarketplaceProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(Request $request)
    {
        $query = MarketplaceProduct::with(['category', 'subcategory', 'brand', 'distributor']);

        // Filter by category if provided
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by subcategory if provided
        if ($request->has('subcategory_id') && $request->subcategory_id) {
            $query->where('subcategory_id', $request->subcategory_id);
        }

        // Filter by brand if provided
        if ($request->has('brand_id') && $request->brand_id) {
            $query->where('brand_id', $request->brand_id);
        }

        // Filter by distributor if provided
        if ($request->has('distributor_id') && $request->distributor_id) {
            $query->where('distributor_id', $request->distributor_id);
        }

        // Search by name or description
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('created_at', 'desc')->get();
        $categories = MarketplaceCategory::orderBy('name')->get();
        $brands = MarketplaceBrand::active()->orderBy('name')->get();
        $distributors = MarketplaceDistributor::active()->orderBy('name')->get();

        return view('landlord.marketplace.products.index', compact('products', 'categories', 'brands', 'distributors'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|url',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:marketplace_categories,id',
            'subcategory_id' => 'required|exists:marketplace_subcategories,id',
            'brand_id' => 'nullable|exists:marketplace_brands,id',
            'distributor_id' => 'nullable|exists:marketplace_distributors,id',
            'units_per_pack' => 'nullable|integer|min:1',
            'unit_size_value' => 'nullable|numeric|min:0',
            'unit_size_unit' => 'nullable|string|max:20',
            'total_pack_weight_gml' => 'nullable|numeric|min:0',
            'source_currency' => 'nullable|string|max:10',
            'source_product_id' => 'nullable|string|max:255',
            'source_product_url' => 'nullable|url|max:500',
            'image_url_alt1' => 'nullable|url',
        ]);

        try {
            // Verify category and subcategory exist
            $category = MarketplaceCategory::findOrFail($request->category_id);
            $subcategory = MarketplaceSubcategory::findOrFail($request->subcategory_id);

            // Verify subcategory belongs to category
            if ($subcategory->category_id != $request->category_id) {
                return response()->json([
                    'success' => false,
                    'error' => 'Subcategory does not belong to the specified category',
                ], 400);
            }

            $product = MarketplaceProduct::create([
                'name' => $request->name,
                'image' => $request->image,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'brand_id' => $request->brand_id,
                'distributor_id' => $request->distributor_id,
                'units_per_pack' => $request->units_per_pack,
                'unit_size_value' => $request->unit_size_value,
                'unit_size_unit' => $request->unit_size_unit,
                'total_pack_weight_gml' => $request->total_pack_weight_gml,
                'source_currency' => $request->source_currency ?? 'USD',
                'source_product_id' => $request->source_product_id,
                'source_product_url' => $request->source_product_url,
                'image_url_alt1' => $request->image_url_alt1,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'product' => $product->load(['category', 'subcategory', 'brand', 'distributor']),
            ], 201);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Category or Subcategory not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to create product', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to create product',
            ], 500);
        }
    }

    /**
     * Display the specified product.
     */
    public function show($id)
    {
        try {
            $product = MarketplaceProduct::with(['category', 'subcategory', 'brand', 'distributor'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'product' => $product,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Product not found',
            ], 404);
        }
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|url',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:marketplace_categories,id',
            'subcategory_id' => 'sometimes|required|exists:marketplace_subcategories,id',
            'brand_id' => 'nullable|exists:marketplace_brands,id',
            'distributor_id' => 'nullable|exists:marketplace_distributors,id',
            'units_per_pack' => 'nullable|integer|min:1',
            'unit_size_value' => 'nullable|numeric|min:0',
            'unit_size_unit' => 'nullable|string|max:20',
            'total_pack_weight_gml' => 'nullable|numeric|min:0',
            'source_currency' => 'nullable|string|max:10',
            'source_product_id' => 'nullable|string|max:255',
            'source_product_url' => 'nullable|url|max:500',
            'image_url_alt1' => 'nullable|url',
        ]);

        try {
            $product = MarketplaceProduct::findOrFail($id);

            $updateData = [
                'name' => $request->name,
                'image' => $request->image,
                'description' => $request->description,
                'price' => $request->price,
                'brand_id' => $request->brand_id,
                'distributor_id' => $request->distributor_id,
                'units_per_pack' => $request->units_per_pack,
                'unit_size_value' => $request->unit_size_value,
                'unit_size_unit' => $request->unit_size_unit,
                'total_pack_weight_gml' => $request->total_pack_weight_gml,
                'source_currency' => $request->source_currency ?? $product->source_currency ?? 'USD',
                'source_product_id' => $request->source_product_id,
                'source_product_url' => $request->source_product_url,
                'image_url_alt1' => $request->image_url_alt1,
            ];

            if ($request->has('category_id') && $request->has('subcategory_id')) {
                // Verify category and subcategory exist
                $category = MarketplaceCategory::findOrFail($request->category_id);
                $subcategory = MarketplaceSubcategory::findOrFail($request->subcategory_id);

                // Verify subcategory belongs to category
                if ($subcategory->category_id != $request->category_id) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Subcategory does not belong to the specified category',
                    ], 400);
                }

                $updateData['category_id'] = $request->category_id;
                $updateData['subcategory_id'] = $request->subcategory_id;
            }

            $product->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'product' => $product->fresh(['category', 'subcategory', 'brand', 'distributor']),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Product, Category, or Subcategory not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to update product', [
                'error' => $e->getMessage(),
                'product_id' => $id,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to update product',
            ], 500);
        }
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy($id)
    {
        try {
            $product = MarketplaceProduct::findOrFail($id);
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Product not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to delete product', [
                'error' => $e->getMessage(),
                'product_id' => $id,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to delete product',
            ], 500);
        }
    }

    /**
     * Get all products for API/AJAX requests.
     */
    public function getAll(Request $request)
    {
        try {
            $query = MarketplaceProduct::with(['category', 'subcategory', 'brand', 'distributor']);

            // Filter by category if provided
            if ($request->has('category_id') && $request->category_id) {
                $query->where('category_id', $request->category_id);
            }

            // Filter by subcategory if provided
            if ($request->has('subcategory_id') && $request->subcategory_id) {
                $query->where('subcategory_id', $request->subcategory_id);
            }

            // Filter by brand if provided
            if ($request->has('brand_id') && $request->brand_id) {
                $query->where('brand_id', $request->brand_id);
            }

            // Filter by distributor if provided
            if ($request->has('distributor_id') && $request->distributor_id) {
                $query->where('distributor_id', $request->distributor_id);
            }

            $products = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'products' => $products,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch products', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch products',
            ], 500);
        }
    }
}
