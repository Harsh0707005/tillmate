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
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        try {
            $imageUrl = null;

            // Handle file upload
            if ($request->hasFile('image_file')) {
                $image = $request->file('image_file');
                $ext = $image->getClientOriginalExtension();
                $imageName = date("Ymdhis") . '_' . uniqid() . '.' . $ext;

                // Ensure directory exists
                $uploadPath = public_path('images/brand');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                // Move uploaded file
                $image->move($uploadPath, $imageName);
                
                // Store just the filename (view will handle URL generation)
                $imageUrl = $imageName;
            } elseif ($request->filled('image')) {
                // Use provided URL
                $imageUrl = $request->image;
            }

            $brand = MarketplaceBrand::create([
                'name' => $request->name,
                'image' => $imageUrl,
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
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        try {
            $brand = MarketplaceBrand::findOrFail($id);
            
            $imageUrl = $brand->image; // Keep existing image by default

            // Handle image deletion
            if ($request->has('delete_image') && $request->delete_image) {
                // Delete old image if it's a local file (not a URL)
                if ($brand->image && !filter_var($brand->image, FILTER_VALIDATE_URL) && strpos($brand->image, 'http://') !== 0 && strpos($brand->image, 'https://') !== 0 && strpos($brand->image, '//') !== 0) {
                    $oldImagePath = public_path('images/brand/' . $brand->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $imageUrl = null;
            }
            // Handle file upload
            elseif ($request->hasFile('image_file')) {
                // Delete old image if it's a local file (not a URL)
                if ($brand->image && !filter_var($brand->image, FILTER_VALIDATE_URL) && strpos($brand->image, 'http://') !== 0 && strpos($brand->image, 'https://') !== 0 && strpos($brand->image, '//') !== 0) {
                    $oldImagePath = public_path('images/brand/' . $brand->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }

                $image = $request->file('image_file');
                $ext = $image->getClientOriginalExtension();
                $imageName = date("Ymdhis") . '_' . uniqid() . '.' . $ext;

                // Ensure directory exists
                $uploadPath = public_path('images/brand');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                // Move uploaded file
                $image->move($uploadPath, $imageName);
                
                // Store just the filename (view will handle URL generation)
                $imageUrl = $imageName;
            } elseif ($request->filled('image')) {
                // Use provided URL (only update if explicitly provided)
                $imageUrl = $request->image;
            } elseif ($request->has('image') && $request->image === '') {
                // Empty string means remove image
                // Delete old image if it's a local file (not a URL)
                if ($brand->image && !filter_var($brand->image, FILTER_VALIDATE_URL) && strpos($brand->image, 'http://') !== 0 && strpos($brand->image, 'https://') !== 0 && strpos($brand->image, '//') !== 0) {
                    $oldImagePath = public_path('images/brand/' . $brand->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $imageUrl = null;
            }
            
            $brand->update([
                'name' => $request->name,
                'image' => $imageUrl,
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
