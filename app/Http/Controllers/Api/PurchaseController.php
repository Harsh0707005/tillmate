<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\CustomField;
use App\Models\Currency;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases (DataTables format)
     * Fetches actual data from database
     */
    public function index(Request $request)
    {
        $columns = array(
            1 => 'created_at',
            2 => 'reference_no',
            6 => 'grand_total',
            8 => 'paid_amount',
        );

        // Set default date range if not provided
        $starting_date = $request->input('starting_date') ?? date('Y-m-01');
        $ending_date = $request->input('ending_date') ?? date('Y-m-d');
        
        $warehouse_id = $request->input('warehouse_id');
        $purchase_status = $request->input('purchase_status');
        $payment_status = $request->input('payment_status');

        // Build base query
        $q = Purchase::with('supplier', 'warehouse')
            ->where(DB::raw('DATE(created_at)'), '>=', $starting_date)
            ->where(DB::raw('DATE(created_at)'), '<=', $ending_date);

        // Apply staff access restrictions
        if(Auth::user()->role_id > 2 && config('staff_access') == 'own')
            $q = $q->where('user_id', Auth::id());
        elseif(Auth::user()->role_id > 2 && config('staff_access') == 'warehouse')
            $q = $q->where('warehouse_id', Auth::user()->warehouse_id);
        
        // Apply filters
        if($warehouse_id)
            $q = $q->where('warehouse_id', $warehouse_id);
        if($purchase_status)
            $q = $q->where('status', $purchase_status);
        if($payment_status)
            $q = $q->where('payment_status', $payment_status);

        $totalData = $q->count();
        $totalFiltered = $totalData;

        // Pagination
        $limit = $request->input('length') != -1 ? $request->input('length') : $totalData;
        $start = $request->input('start') ?? 0;
        $orderColumnIndex = $request->input('order.0.column') ?? 1;
        $orderColumn = $columns[$orderColumnIndex] ?? 'created_at';
        $order = $orderColumn; // Use column name directly since we're querying purchases table
        $dir = $request->input('order.0.dir') ?? 'desc';

        // Fetch custom fields
        $custom_fields = CustomField::where([
            ['belongs_to', 'purchase'],
            ['is_table', true]
        ])->pluck('name');
        $field_names = [];
        foreach($custom_fields as $fieldName) {
            $field_names[] = str_replace(" ", "_", strtolower($fieldName));
        }

        // Handle search
        $search = $request->input('search.value');
        if(empty($search)) {
            $purchases = $q->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $searchDate = date('Y-m-d', strtotime(str_replace('/', '-', $search)));
            
            $q = Purchase::join('product_purchases', 'purchases.id', '=', 'product_purchases.purchase_id')
                ->leftJoin('suppliers', 'purchases.supplier_id', '=', 'suppliers.id')
                ->leftJoin('products', 'product_purchases.product_id', '=', 'products.id')
                ->whereNull('purchases.deleted_at')
                ->where(DB::raw('DATE(purchases.created_at)'), '>=', $starting_date)
                ->where(DB::raw('DATE(purchases.created_at)'), '<=', $ending_date)
                ->select('purchases.*');

            // Apply filters
            if(Auth::user()->role_id > 2 && config('staff_access') == 'own')
                $q = $q->where('purchases.user_id', Auth::id());
            elseif(Auth::user()->role_id > 2 && config('staff_access') == 'warehouse')
                $q = $q->where('purchases.warehouse_id', Auth::user()->warehouse_id);
            if($warehouse_id)
                $q = $q->where('purchases.warehouse_id', $warehouse_id);
            if($purchase_status)
                $q = $q->where('purchases.status', $purchase_status);
            if($payment_status)
                $q = $q->where('purchases.payment_status', $payment_status);

            // Search conditions
            $q->where(function($query) use ($search, $searchDate, $field_names) {
                if (strtotime($searchDate)) {
                    $query->orWhereDate('purchases.created_at', $searchDate);
                }
                $query->orWhere('purchases.reference_no', 'LIKE', "%{$search}%")
                    ->orWhere('suppliers.name', 'LIKE', "%{$search}%")
                    ->orWhere('product_purchases.imei_number', 'LIKE', "%{$search}%")
                    ->orWhere('products.name', 'LIKE', "%{$search}%");
                
                foreach ($field_names as $field_name) {
                    $query->orWhere('purchases.' . $field_name, 'LIKE', "%{$search}%");
                }
            });

            $totalFiltered = $q->distinct('purchases.id')->count('purchases.id');
            
            // Fix order column to use purchases prefix when we have joins
            $orderWithPrefix = 'purchases.' . $orderColumn;
            
            $purchases = $q->groupBy('purchases.id')
                ->offset($start)
                ->limit($limit)
                ->orderBy($orderWithPrefix, $dir)
                ->get();
        }

        // Build response data
        $data = array();
        foreach ($purchases as $key => $purchase) {
            $nestedData['id'] = $purchase->id;
            $nestedData['key'] = $key;
            $nestedData['date'] = date(config('date_format'), strtotime($purchase->created_at->toDateString()));
            $nestedData['reference_no'] = $purchase->reference_no;

            $supplier = $purchase->supplier ?? new Supplier();
            $nestedData['supplier'] = $supplier->name ?? '';

            // Purchase status
            if($purchase->status == 1){
                $nestedData['purchase_status'] = '<div class="badge badge-success">Received</div>';
                $purchase_status = 'Received';
            }
            elseif($purchase->status == 2){
                $nestedData['purchase_status'] = '<div class="badge badge-success">Partial</div>';
                $purchase_status = 'Partial';
            }
            elseif($purchase->status == 3){
                $nestedData['purchase_status'] = '<div class="badge badge-danger">Pending</div>';
                $purchase_status = 'Pending';
            }
            else{
                $nestedData['purchase_status'] = '<div class="badge badge-danger">Ordered</div>';
                $purchase_status = 'Ordered';
            }

            // Payment status
            if($purchase->payment_status == 1)
                $nestedData['payment_status'] = '<div class="badge badge-danger">Due</div>';
            else
                $nestedData['payment_status'] = '<div class="badge badge-success">Paid</div>';

            $nestedData['grand_total'] = number_format($purchase->grand_total, config('decimal'));
            $returned_amount = DB::table('return_purchases')->where('purchase_id', $purchase->id)->sum('grand_total');
            $nestedData['returned_amount'] = number_format($returned_amount, config('decimal'));
            $nestedData['paid_amount'] = number_format($purchase->paid_amount, config('decimal'));
            $nestedData['due'] = number_format($purchase->grand_total - $returned_amount - $purchase->paid_amount, config('decimal'));

            // Custom fields
            foreach($field_names as $field_name) {
                $nestedData[$field_name] = $purchase->$field_name ?? '';
            }

            // Additional purchase data
            $user = User::find($purchase->user_id);
            if($purchase->currency_id) {
                $currency = Currency::select('code')->find($purchase->currency_id);
                $currency_code = $currency ? $currency->code : 'N/A';
            } else {
                $currency_code = 'N/A';
            }

            $nestedData['purchase'] = array(
                date(config('date_format'), strtotime($purchase->created_at->toDateString())),
                $purchase->reference_no,
                $purchase_status,
                $purchase->id,
                $purchase->warehouse->name ?? '',
                $purchase->warehouse->phone ?? '',
                preg_replace('/\s+/S', " ", $purchase->warehouse->address ?? ''),
                $supplier->name ?? '',
                $supplier->company_name ?? '',
                $supplier->email ?? '',
                $supplier->phone_number ?? '',
                preg_replace('/\s+/S', " ", $supplier->address ?? ''),
                $supplier->city ?? '',
                $purchase->total_tax,
                $purchase->total_discount,
                $purchase->total_cost,
                $purchase->order_tax,
                $purchase->order_tax_rate,
                $purchase->order_discount,
                $purchase->shipping_cost,
                $purchase->grand_total,
                $purchase->paid_amount,
                preg_replace('/\s+/S', " ", $purchase->note ?? ''),
                $user->name ?? '',
                $user->email ?? '',
                $purchase->document,
                $currency_code,
                $purchase->exchange_rate
            );

            $data[] = $nestedData;
        }

        $json_data = array(
            "draw" => intval($request->input('draw') ?? 1),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        );

        return response()->json($json_data);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function show($id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function destroy($id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }
}
