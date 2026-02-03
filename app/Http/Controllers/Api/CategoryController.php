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
                // Get warehouse_id from request or use default
                $warehouseId = $request->input('warehouse_id');

                // Use withCount to efficiently get product counts (like web POS does)
                $query = Category::where('is_active', true);

                // Add product count - similar to web's SaleController POS logic
                $query->withCount(['product' => function($q) use ($warehouseId) {
                    $q->where('products.is_active', true);
                    if ($warehouseId) {
                        $q->join('product_warehouse', 'products.id', '=', 'product_warehouse.product_id')
                          ->where('product_warehouse.warehouse_id', $warehouseId);
                        if (config('without_stock') == 'no') {
                            $q->where('product_warehouse.qty', '>', 0);
                        }
                    }
                }]);

                $categories = $query->orderBy('name', 'asc')->get();

                $formattedData = $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'parent_id' => $category->parent_id,
                        'image' => $category->image ? url('images/category/' . $category->image) : null,
                        'icon' => $category->icon ? url('images/category/icons/' . $category->icon) : null,
                        'is_active' => $category->is_active,
                        'product_count' => $category->product_count ?? 0, // Added product count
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

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => [
                'required',
                'max:255',
                \Illuminate\Validation\Rule::unique('categories')->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
            'image' => 'image|mimes:jpg,jpeg,png,gif|max:10000',
        ]);

        try {
            $data = $request->only('name', 'parent_id');
            $data['is_active'] = true;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $ext = $image->getClientOriginalExtension();
                $imageName = date('Ymdhis') . '.' . $ext;
                $image->move(public_path('images/category'), $imageName);
                $data['image'] = $imageName;
            }

            $category = Category::create($data);
            return response()->json([
                'success' => true,
                'message' => 'Category created successfully',
                'data' => $category
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create category: ' . $e->getMessage()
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
