<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories (for POS)
     */
    public function index(Request $request)
    {
        try {
            // Check if paginate=false (POS request)
            if ($request->input('paginate') === 'false') {
                $categories = Category::where('is_active', true)
                    ->orderBy('name', 'asc')
                    ->get();

                $formattedData = $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'parent_id' => $category->parent_id,
                        'image' => $category->image ? url('images/category/' . $category->image) : null,
                        'icon' => $category->icon ? url('images/category/icons/' . $category->icon) : null,
                        'is_active' => $category->is_active,
                    ];
                });

                return response()->json([
                    'success' => true,
                    'data' => $formattedData
                ]);
            }

            // Otherwise delegate to categoryData for paginated results
            return $this->categoryData($request);

        } catch (\Exception $e) {
            Log::error('Category index error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch categories'
            ], 500);
        }
    }

    /**
     * Get categories data for mobile app data table
     */
    public function categoryData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('category')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            // Get pagination parameters
            $page = (int) $request->input('page', 1);
            $perPage = (int) $request->input('per_page', 20);
            $search = $request->input('search', '');
            $sortBy = $request->input('sort_by', 'id');
            $sortOrder = $request->input('sort_order', 'desc');

            // Build query
            $query = Category::where('is_active', true);

            // Apply search filter
            if (!empty($search)) {
                $query->where('name', 'like', "%{$search}%");
            }

            // Get total count before pagination
            $total = $query->count();

            // Apply sorting and pagination
            $categories = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            // Load parent relationship
            $categories->load('parent');

            // Format data for mobile app
            $formattedData = $categories->map(function ($category) {
                $productCount = $category->product()->where('is_active', true)->count();

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'parent_id' => $category->parent_id,
                    'parent_name' => $category->parent ? $category->parent->name : null,
                    'image' => $category->image ? url('images/category/' . $category->image) : null,
                    'icon' => $category->icon ? url('images/category/icons/' . $category->icon) : null,
                    'number_of_products' => $productCount,
                    'is_active' => $category->is_active,
                    'created_at' => $category->created_at ? $category->created_at->toISOString() : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => ceil($total / $perPage),
                    'from' => ($page - 1) * $perPage + 1,
                    'to' => min($page * $perPage, $total),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Category data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch categories data'
            ], 500);
        }
    }

    /**
     * Get single category details
     */
    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('category')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $category = Category::with('parent')->where('is_active', true)->findOrFail($id);
            $productCount = $category->product()->where('is_active', true)->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'parent_id' => $category->parent_id,
                    'parent_name' => $category->parent ? $category->parent->name : null,
                    'image' => $category->image ? url('images/category/' . $category->image) : null,
                    'icon' => $category->icon ? url('images/category/icons/' . $category->icon) : null,
                    'number_of_products' => $productCount,
                    'is_active' => $category->is_active,
                    'created_at' => $category->created_at ? $category->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Category show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }
    }
}
