<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Payment;
use App\Models\Warehouse;
use App\Models\CustomField;
use App\Models\Coupon;
use App\Models\Currency;
use App\Models\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of sales (DataTables format)
     * Fetches actual data from database
     */
    public function index(Request $request)
    {
        $columns = array(
            1 => 'created_at',
            2 => 'reference_no',
            7 => 'grand_total',
            8 => 'paid_amount',
        );

        // Set default date range if not provided
        $starting_date = $request->input('starting_date') ?? date('Y-m-01');
        $ending_date = $request->input('ending_date') ?? date('Y-m-d');
        
        $warehouse_id = $request->input('warehouse_id');
        $sale_status = $request->input('sale_status');
        $payment_status = $request->input('payment_status');
        $sale_type = $request->input('sale_type');
        $payment_method = $request->input('payment_method');

        // Build base query
        $q = Sale::with('biller', 'customer', 'warehouse', 'user')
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
        if($sale_status)
            $q = $q->where('sale_status', $sale_status);
        if($payment_status)
            $q = $q->where('payment_status', $payment_status);
        if($sale_type)
            $q = $q->where('sale_type', $sale_type);
        if($payment_method)
            $q = $q->join('payments','sales.id','=','payments.sale_id')
                ->select('sales.id','sales.*','payments.paying_method')
                ->where('payments.paying_method', $payment_method);

        $totalData = $q->count();
        $totalFiltered = $totalData;

        // Pagination
        $limit = $request->input('length') != -1 ? $request->input('length') : $totalData;
        $start = $request->input('start') ?? 0;
        $orderColumnIndex = $request->input('order.0.column') ?? 1;
        $orderColumn = $columns[$orderColumnIndex] ?? 'created_at';
        $order = $orderColumn; // Use column name directly since we're querying sales table
        $dir = $request->input('order.0.dir') ?? 'desc';

        // Fetch custom fields
        $custom_fields = CustomField::where([
            ['belongs_to', 'sale'],
            ['is_table', true]
        ])->pluck('name');
        $field_names = [];
        foreach($custom_fields as $fieldName) {
            $field_names[] = str_replace(" ", "_", strtolower($fieldName));
        }

        // Handle search
        $search = $request->input('search.value');
        if(empty($search)) {
            $sales = $q->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $searchDate = date('Y-m-d', strtotime(str_replace('/', '-', $search)));
            
            $q = Sale::join('customers', 'sales.customer_id', '=', 'customers.id')
                ->join('billers', 'sales.biller_id', '=', 'billers.id')
                ->leftJoin('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                ->where(DB::raw('DATE(sales.created_at)'), '>=', $starting_date)
                ->where(DB::raw('DATE(sales.created_at)'), '<=', $ending_date)
                ->select('sales.*')
                ->with('biller', 'customer', 'warehouse', 'user');

            // Apply filters
            if(Auth::user()->role_id > 2 && config('staff_access') == 'own')
                $q = $q->where('sales.user_id', Auth::id());
            elseif(Auth::user()->role_id > 2 && config('staff_access') == 'warehouse')
                $q = $q->where('sales.warehouse_id', Auth::user()->warehouse_id);
            if($warehouse_id)
                $q = $q->where('sales.warehouse_id', $warehouse_id);
            if($sale_status)
                $q = $q->where('sales.sale_status', $sale_status);
            if($payment_status)
                $q = $q->where('sales.payment_status', $payment_status);
            if($sale_type)
                $q = $q->where('sales.sale_type', $sale_type);

            // Search conditions
            $q->where(function($query) use ($search, $searchDate, $field_names) {
                if (strtotime($searchDate)) {
                    $query->orWhereDate('sales.created_at', $searchDate);
                }
                $query->orWhere('sales.reference_no', 'LIKE', "%{$search}%")
                    ->orWhere('customers.name', 'LIKE', "%{$search}%")
                    ->orWhere('customers.phone_number', 'LIKE', "%{$search}%")
                    ->orWhere('billers.name', 'LIKE', "%{$search}%")
                    ->orWhere('product_sales.imei_number', 'LIKE', "%{$search}%");
                
                foreach ($field_names as $field_name) {
                    $query->orWhere('sales.' . $field_name, 'LIKE', "%{$search}%");
                }
            });

            $totalFiltered = $q->distinct('sales.id')->count('sales.id');
            
            // Fix order column to use sales prefix when we have joins
            $orderWithPrefix = 'sales.' . $orderColumn;
            
            $sales = $q->groupBy('sales.id')
                ->offset($start)
                ->limit($limit)
                ->orderBy($orderWithPrefix, $dir)
                ->get();
        }

        // Build response data
        $data = array();
        foreach ($sales as $key => $sale) {
            $nestedData['id'] = $sale->id;
            $nestedData['key'] = $key;
            $nestedData['date'] = date(config('date_format').' h:i:s a', strtotime($sale->created_at));
            $nestedData['reference_no'] = $sale->reference_no;
            $nestedData['biller'] = $sale->biller->name ?? '';
            $nestedData['customer'] = ($sale->customer->name ?? '') . '<br>' . ($sale->customer->phone_number ?? '');
            
            $warehouse = Warehouse::select('name')->where('id', $sale->warehouse_id)->first();
            $nestedData['warehouse_name'] = $warehouse->name ?? '';

            $payments = Payment::where('sale_id', $sale->id)->select('amount','paying_method')->get();
            $paymentMethods = $payments->map(function ($payment) {
                return ucfirst($payment->paying_method) . '(' . number_format($payment->amount, 2) . ')';
            })->implode(', ');
            $nestedData['payment_method'] = $paymentMethods;

            // Sale status
            if($sale->sale_status == 1){
                $nestedData['sale_status'] = '<div class="badge badge-success">Completed</div>';
                $sale_status = 'Completed';
            }
            elseif($sale->sale_status == 2){
                $nestedData['sale_status'] = '<div class="badge badge-danger">Pending</div>';
                $sale_status = 'Pending';
            }
            elseif($sale->sale_status == 3){
                $nestedData['sale_status'] = '<div class="badge badge-warning">Hold</div>';
                $sale_status = 'Draft';
            }
            elseif($sale->sale_status == 4){
                $nestedData['sale_status'] = '<div class="badge badge-danger">Returned</div>';
                $sale_status = 'Returned';
            }
            else {
                $nestedData['sale_status'] = '<div class="badge badge-info">Processing</div>';
                $sale_status = 'Processing';
            }

            // Payment status
            if($sale->payment_status == 1)
                $nestedData['payment_status'] = '<div class="badge badge-danger">Pending</div>';
            elseif($sale->payment_status == 2)
                $nestedData['payment_status'] = '<div class="badge badge-danger">Due</div>';
            elseif($sale->payment_status == 3)
                $nestedData['payment_status'] = '<div class="badge badge-warning">Partial</div>';
            else
                $nestedData['payment_status'] = '<div class="badge badge-success">Paid</div>';

            $nestedData['grand_total'] = number_format($sale->grand_total, config('decimal'));
            $returned_amount = DB::table('returns')->where('sale_id', $sale->id)->sum('grand_total');
            $nestedData['returned_amount'] = number_format($returned_amount, config('decimal'));
            $nestedData['paid_amount'] = number_format($sale->paid_amount, config('decimal'));
            $nestedData['due'] = number_format($sale->grand_total - $returned_amount - $sale->paid_amount, config('decimal'));

            // Custom fields
            foreach($field_names as $field_name) {
                $nestedData[$field_name] = $sale->$field_name ?? '';
            }

            // Additional sale data
            $coupon = Coupon::find($sale->coupon_id);
            $coupon_code = $coupon ? $coupon->code : null;

            if($sale->currency_id) {
                $currency = Currency::select('code')->find($sale->currency_id);
                $currency_code = $currency ? $currency->code : 'N/A';
            } else {
                $currency_code = 'N/A';
            }

            $table_name = '';
            if(!empty($sale->table_id)){
                $table = Table::find($sale->table_id);
                $table_name = $table ? $table->name : '';
            }

            $nestedData['sale'] = array(
                date(config('date_format'), strtotime($sale->created_at->toDateString())),
                $sale->reference_no,
                $sale_status,
                $sale->biller->name ?? '',
                $sale->biller->company_name ?? '',
                $sale->biller->email ?? '',
                $sale->biller->phone_number ?? '',
                $sale->biller->address ?? '',
                $sale->biller->city ?? '',
                $sale->customer->name ?? '',
                $sale->customer->phone_number ?? '',
                $sale->customer->address ?? '',
                $sale->customer->city ?? '',
                $sale->id,
                $sale->total_tax,
                $sale->total_discount,
                $sale->total_price,
                $sale->order_tax,
                $sale->order_tax_rate,
                $sale->order_discount,
                $sale->shipping_cost,
                $sale->grand_total,
                $sale->paid_amount,
                preg_replace('/[\n\r]/', "<br>", $sale->sale_note ?? ''),
                preg_replace('/[\n\r]/', "<br>", $sale->staff_note ?? ''),
                $sale->user->name ?? '',
                $sale->user->email ?? '',
                $sale->warehouse->name ?? '',
                $coupon_code,
                $sale->coupon_discount,
                $sale->document,
                $currency_code,
                $sale->exchange_rate,
                $table_name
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
