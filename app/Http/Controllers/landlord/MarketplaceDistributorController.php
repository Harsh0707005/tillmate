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
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ]);

        try {
            $distributor = MarketplaceDistributor::create([
                'name' => $request->name,
                'image' => $request->image,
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
            'description' => 'nullable|string',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ]);

        try {
            $distributor = MarketplaceDistributor::findOrFail($id);
            
            $distributor->update([
                'name' => $request->name,
                'image' => $request->image,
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
