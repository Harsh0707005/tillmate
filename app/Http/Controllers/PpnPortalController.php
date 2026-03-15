<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PpnTransaction;
use Illuminate\Support\Facades\Auth;

class PpnPortalController extends Controller
{
    /**
     * Display the PPN portal dashboard.
     */
    public function index(Request $request)
    {
        $merchantId = Auth::user()->id;
        
        // Get filter parameters
        $type = $request->get('type', 'all');
        $status = $request->get('status', 'all');
        $search = $request->get('search', '');
        
        // Build query
        $query = PpnTransaction::forMerchant($merchantId)
            ->with(['sale'])
            ->orderBy('created_at', 'desc');
        
        // Apply filters
        if ($type !== 'all') {
            $query->byType($type);
        }
        
        if ($status !== 'all') {
            $query->byStatus($status);
        }
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('product_code', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%");
            });
        }
        
        $transactions = $query->paginate(20);
        
        // Get summary statistics
        $stats = [
            'total_transactions' => PpnTransaction::forMerchant($merchantId)->count(),
            'total_amount' => PpnTransaction::forMerchant($merchantId)->sum('amount'),
            'gift_cards' => PpnTransaction::forMerchant($merchantId)->byType('Gift Card')->count(),
            'topups' => PpnTransaction::forMerchant($merchantId)->byType('Mobile Topup')->count(),
            'sims' => PpnTransaction::forMerchant($merchantId)->byType('SIM')->count(),
        ];
        
        return view('backend.ppn.portal', compact('transactions', 'stats', 'type', 'status', 'search'));
    }
    
    /**
     * Show details of a specific PPN transaction.
     */
    public function show($id)
    {
        $merchantId = Auth::user()->id;
        
        $transaction = PpnTransaction::forMerchant($merchantId)
            ->with(['sale'])
            ->findOrFail($id);
        
        return view('backend.ppn.details', compact('transaction'));
    }
    
    /**
     * Get PPN transactions as JSON for AJAX requests.
     */
    public function getTransactions(Request $request)
    {
        $merchantId = Auth::user()->id;
        
        $query = PpnTransaction::forMerchant($merchantId)
            ->with(['sale'])
            ->orderBy('created_at', 'desc');
        
        // Apply filters
        if ($request->has('type') && $request->type !== 'all') {
            $query->byType($request->type);
        }
        
        if ($request->has('status') && $request->status !== 'all') {
            $query->byStatus($request->status);
        }
        
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('product_name', 'like', "%{$request->search}%")
                  ->orWhere('product_code', 'like', "%{$request->search}%")
                  ->orWhere('transaction_id', 'like', "%{$request->search}%");
            });
        }
        
        $transactions = $query->paginate(20);
        
        return response()->json([
            'transactions' => $transactions->items(),
            'pagination' => [
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
            ]
        ]);
    }
}