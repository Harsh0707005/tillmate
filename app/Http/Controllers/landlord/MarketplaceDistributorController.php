<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceDistributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MarketplaceDistributorController extends Controller
{
    /**
     * Display a listing of the distributors.
     */
    public function index()
    {
        $distributors = MarketplaceDistributor::withCount('products')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('landlord.marketplace.distributors.index', compact('distributors'));
    }

    /**
     * Store a newly created distributor in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marketplace_distributors,name',
            'image' => 'nullable|url',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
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
                $uploadPath = public_path('images/distributor');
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
                if (strpos($image, $centralDomain . '/images/distributor/') !== false) {
                    // Extract just the filename
                    $imageUrl = basename(parse_url($image, PHP_URL_PATH));
                } else {
                    // It's an external URL or already a filename, use as-is
                    $imageUrl = $image;
                }
            }

            $distributor = MarketplaceDistributor::create([
                'name' => $request->name,
                'image' => $imageUrl,
                'description' => $request->description,
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'website' => $request->website,
                'is_active' => $request->has('is_active') ? $request->is_active : true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Distributor created successfully',
                'distributor' => $distributor,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create distributor', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to create distributor',
            ], 500);
        }
    }

    /**
     * Display the specified distributor.
     */
    public function show($id)
    {
        try {
            $distributor = MarketplaceDistributor::with('products')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'distributor' => $distributor,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Distributor not found',
            ], 404);
        }
    }

    /**
     * Update the specified distributor in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:marketplace_distributors,name,' . $id,
            'image' => 'nullable|url',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ]);

        try {
            $distributor = MarketplaceDistributor::findOrFail($id);
            
            $imageUrl = $distributor->image; // Keep existing image by default

            // Handle image deletion
            if ($request->has('delete_image') && $request->delete_image) {
                // Delete old image if it's a local file (not a URL)
                if ($distributor->image && !filter_var($distributor->image, FILTER_VALIDATE_URL) && strpos($distributor->image, 'http://') !== 0 && strpos($distributor->image, 'https://') !== 0 && strpos($distributor->image, '//') !== 0) {
                    $oldImagePath = public_path('images/distributor/' . $distributor->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $imageUrl = null;
            }
            // Handle file upload
            elseif ($request->hasFile('image_file')) {
                // Delete old image if it's a local file (not a URL)
                if ($distributor->image && !filter_var($distributor->image, FILTER_VALIDATE_URL) && strpos($distributor->image, 'http://') !== 0 && strpos($distributor->image, 'https://') !== 0 && strpos($distributor->image, '//') !== 0) {
                    $oldImagePath = public_path('images/distributor/' . $distributor->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }

                $image = $request->file('image_file');
                $ext = $image->getClientOriginalExtension();
                $imageName = date("Ymdhis") . '_' . uniqid() . '.' . $ext;

                // Ensure directory exists
                $uploadPath = public_path('images/distributor');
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
                if (strpos($image, $centralDomain . '/images/distributor/') !== false) {
                    // Extract just the filename
                    $imageUrl = basename(parse_url($image, PHP_URL_PATH));
                } else {
                    // It's an external URL or already a filename, use as-is
                    $imageUrl = $image;
                }
            } elseif ($request->has('image') && $request->image === '') {
                // Empty string means remove image
                if ($distributor->image && !filter_var($distributor->image, FILTER_VALIDATE_URL) && strpos($distributor->image, 'http://') !== 0 && strpos($distributor->image, 'https://') !== 0 && strpos($distributor->image, '//') !== 0) {
                    $oldImagePath = public_path('images/distributor/' . $distributor->image);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $imageUrl = null;
            }
            
            $distributor->update([
                'name' => $request->name,
                'image' => $imageUrl,
                'description' => $request->description,
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'website' => $request->website,
                'is_active' => $request->has('is_active') ? $request->is_active : $distributor->is_active,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Distributor updated successfully',
                'distributor' => $distributor->fresh(),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Distributor not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to update distributor', [
                'error' => $e->getMessage(),
                'distributor_id' => $id,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to update distributor',
            ], 500);
        }
    }

    /**
     * Remove the specified distributor from storage.
     */
    public function destroy($id)
    {
        try {
            $distributor = MarketplaceDistributor::findOrFail($id);
            
            // Check if distributor has products
            if ($distributor->products()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot delete distributor with existing products. Please delete or reassign products first.',
                ], 400);
            }
            
            $distributor->delete();

            return response()->json([
                'success' => true,
                'message' => 'Distributor deleted successfully',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Distributor not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to delete distributor', [
                'error' => $e->getMessage(),
                'distributor_id' => $id,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to delete distributor',
            ], 500);
        }
    }

    /**
     * Get all distributors for API/AJAX requests.
     */
    public function getAll()
    {
        try {
            $distributors = MarketplaceDistributor::withCount('products')
                ->orderBy('name', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'distributors' => $distributors,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch distributors', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch distributors',
            ], 500);
        }
    }

    /**
     * Get only active distributors for dropdowns.
     */
    public function getActive()
    {
        try {
            $distributors = MarketplaceDistributor::active()
                ->orderBy('name', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'distributors' => $distributors,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch active distributors', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch active distributors',
            ], 500);
        }
    }
}
