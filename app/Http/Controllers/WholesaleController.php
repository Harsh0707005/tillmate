<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceProduct;
use App\Models\MarketplaceOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WholesaleController extends Controller
{
    /**
     * Show wholesale product catalog for merchants.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = MarketplaceProduct::with(['category', 'subcategory'])
            ->orderBy('name');

        if ($search) {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('description', 'like', $like);
            });
        }

        $products = $query->paginate(24);

        return view('backend.wholesale.index', compact('products', 'search'));
    }

    /**
     * Place a wholesale order for a product.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:saleprosaas_landlord.marketplace_products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = MarketplaceProduct::findOrFail($request->input('product_id'));

        $tenantId = tenant()->id ?? null;
        $merchantId = Auth::id();
        $quantity = (int) $request->input('quantity');
        $unitPrice = (float) $product->price;
        $totalPrice = $unitPrice * $quantity;

        MarketplaceOrder::create([
            'product_id' => $product->id,
            'tenant_id' => $tenantId,
            'merchant_id' => $merchantId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $totalPrice,
            'status' => 'PENDING',
            'read_by_superadmin' => false,
            'notes' => null,
        ]);

        return redirect()
            ->route('wholesale.index')
            ->with('message', 'Order placed successfully. The superadmin will process it shortly.');
    }
}


