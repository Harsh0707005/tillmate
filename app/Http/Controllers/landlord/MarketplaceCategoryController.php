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
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ]);

        try {
            $imageUrl = null;

            // Handle file upload
            if ($request->hasFile('image_file')) {
                $image = $request->file('image_file');
                $ext = $image->getClientOriginalExtension();
                $imageName = date("Ymdhis") . '_' . uniqid() . '.' . $ext;

                // Ensure directory exists
                $uploadPath = public_path('images/category');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                // Move uploaded file
                $image->move($uploadPath, $imageName);
                
                // Store just the filename
                $imageUrl = $imageName;
            } elseif ($request->filled('image')) {
                // Use provided URL, but extract filename if it's a local file URL
                $image = $request->image;
                $centralDomain = env('CENTRAL_DOMAIN', 'usetillmate.com');
                // Check if it's a local file URL from our domain
                if (strpos($image, $centralDomain . '/images/category/') !== false) {
                    // Extract just the filename
                    $imageUrl = basename(parse_url($image, PHP_URL_PATH));
                } else {
                    // It's an external URL or already a filename, use as-is
                    $imageUrl = $image;
                }
            }

            $category = MarketplaceCategory::create([
                'name' => $request->name,
                'image' => $imageUrl,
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
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ]);

        try {
            $category = MarketplaceCategory::findOrFail($id);
            
            $imageUrl = $category->image; // Keep existing image by default

            // Handle image deletion
            if ($request->has('delete_image') && $request->delete_image) {
                // Delete old image if it's a local file (not a URL)
                if ($category->image && !filter_var($category->image, FILTER_VALIDATE_URL) && strpos($category->image, 'http://') !== 0 && strpos($category->image, 'https://') !== 0 && strpos($category->image, '//') !== 0) {
                    $oldImagePath = public_path('images/category/' . $category->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $imageUrl = null;
            }
            // Handle file upload
            elseif ($request->hasFile('image_file')) {
                // Delete old image if it's a local file (not a URL)
                if ($category->image && !filter_var($category->image, FILTER_VALIDATE_URL) && strpos($category->image, 'http://') !== 0 && strpos($category->image, 'https://') !== 0 && strpos($category->image, '//') !== 0) {
                    $oldImagePath = public_path('images/category/' . $category->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }

                $image = $request->file('image_file');
                $ext = $image->getClientOriginalExtension();
                $imageName = date("Ymdhis") . '_' . uniqid() . '.' . $ext;

                // Ensure directory exists
                $uploadPath = public_path('images/category');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                // Move uploaded file
                $image->move($uploadPath, $imageName);
                
                // Store just the filename
                $imageUrl = $imageName;
            } elseif ($request->filled('image')) {
                // Use provided URL, but extract filename if it's a local file URL
                $image = $request->image;
                $centralDomain = env('CENTRAL_DOMAIN', 'usetillmate.com');
                // Check if it's a local file URL from our domain
                if (strpos($image, $centralDomain . '/images/category/') !== false) {
                    // Extract just the filename
                    $imageUrl = basename(parse_url($image, PHP_URL_PATH));
                } else {
                    // It's an external URL or already a filename, use as-is
                    $imageUrl = $image;
                }
            } elseif ($request->has('image') && $request->image === '') {
                // Empty string means remove image
                if ($category->image && !filter_var($category->image, FILTER_VALIDATE_URL) && strpos($category->image, 'http://') !== 0 && strpos($category->image, 'https://') !== 0 && strpos($category->image, '//') !== 0) {
                    $oldImagePath = public_path('images/category/' . $category->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $imageUrl = null;
            }
            
            $category->update([
                'name' => $request->name,
                'image' => $imageUrl,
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
