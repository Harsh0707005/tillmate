<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceOrder;
use App\Models\landlord\Tenant;
use Illuminate\Http\Request;

class MarketplaceOrderController extends Controller
{
    /**
     * Display a listing of marketplace orders for superadmin.
     */
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = MarketplaceOrder::with(['product' => function ($q) {
            $q->with(['category', 'subcategory']);
        }])->orderByDesc('created_at');

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('id', 'like', $like)
                    ->orWhere('notes', 'like', $like)
                    ->orWhereHas('product', function ($qp) use ($like) {
                        $qp->where('name', 'like', $like);
                    });
            });
        }

        $orders = $query->paginate(20);

        // Mark all as read when viewing the page
        MarketplaceOrder::where('read_by_superadmin', false)->update(['read_by_superadmin' => true]);

        // Load tenant labels for display (optional, fall back to ID)
        $tenantIds = $orders->pluck('tenant_id')->unique()->filter()->all();
        $tenants = [];
        if (!empty($tenantIds)) {
            // Tenants table uses a JSON 'data' column; we avoid selecting non‑existent columns
            foreach (Tenant::whereIn('id', $tenantIds)->get() as $tenant) {
                $label = $tenant->id;
                $data = $tenant->data ?? [];
                if (is_array($data)) {
                    $label = $data['company_name'] ?? $data['name'] ?? $tenant->id;
                }
                $tenants[$tenant->id] = $label;
            }
        }

        $statusOptions = ['PENDING', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'];

        return view('landlord.marketplace.orders.index', compact('orders', 'status', 'search', 'tenants', 'statusOptions'));
    }

    /**
     * Update order status (simple inline update).
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $order = MarketplaceOrder::findOrFail($id);
        $order->status = $request->input('status');
        $order->notes = $request->input('notes');
        $order->save();

        return redirect()
            ->route('superadmin.marketplace.orders.index', ['status' => $request->get('filter_status')])
            ->with('message', 'Order status updated successfully.');
    }
}


