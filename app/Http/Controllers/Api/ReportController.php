<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Returns;
use App\Models\ReturnPurchase;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Payroll;
use App\Models\Product;
use App\Models\Product_Sale;
use App\Models\ProductPurchase;
use App\Models\ProductReturn;
use App\Models\PurchaseProductReturn;
use App\Models\ProductVariant;
use App\Models\Product_Warehouse;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function summaryReport(Request $request)
    {
        try {
            $start_date = $request->input('start_date', date('Y-01-01'));
            $end_date = $request->input('end_date', date('Y-m-d'));

            $query1 = array(
                'SUM(grand_total) AS grand_total',
                'SUM(shipping_cost) AS shipping_cost',
                'SUM(paid_amount) AS paid_amount',
                'SUM(total_tax + order_tax) AS tax',
                'SUM(total_discount + order_discount) AS discount'
            );
            $query2 = array(
                'SUM(grand_total) AS grand_total',
                'SUM(total_tax + order_tax) AS tax'
            );

            config()->set('database.connections.mysql.strict', false);
            DB::reconnect();
            $product_sale_data = Product_Sale::join('sales', 'product_sales.sale_id', '=', 'sales.id')
                ->select(DB::raw('product_sales.product_id, product_sales.product_batch_id, product_sales.sale_unit_id, sum(product_sales.qty) as sold_qty, sum(product_sales.return_qty) as return_qty, sum(product_sales.total) as sold_amount'))
                ->whereDate('sales.created_at', '>=', $start_date)
                ->whereDate('sales.created_at', '<=', $end_date)
                ->groupBy('product_sales.product_id', 'product_sales.product_batch_id')
                ->get();

            config()->set('database.connections.mysql.strict', true);
            DB::reconnect();

            // Calculate COGS
            $data = $this->calculateAverageCOGS($product_sale_data);
            $product_cost = $data[0];
            $product_tax = $data[1];

            $purchase = Purchase::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->selectRaw(implode(',', $query1))->get();
            $sale = Sale::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->selectRaw(implode(',', $query1))->get();
            $return = Returns::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->selectRaw(implode(',', $query2))->get();
            $purchase_return = ReturnPurchase::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->selectRaw(implode(',', $query2))->get();
            $expense = Expense::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->sum('amount');
            $income = Income::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->sum('amount');
            $payroll = Payroll::whereDate('created_at', '>=', $start_date)->whereDate('created_at', '<=', $end_date)->sum('amount');

            // Set default values and ensure numerics (Eloquent can return null for SUM with no rows)
            $purchase_data = isset($purchase[0]) ? $purchase[0] : (object) ['grand_total' => 0, 'paid_amount' => 0, 'tax' => 0, 'discount' => 0, 'shipping_cost' => 0];
            $sale_data = isset($sale[0]) ? $sale[0] : (object) ['grand_total' => 0, 'paid_amount' => 0, 'tax' => 0, 'discount' => 0, 'shipping_cost' => 0];
            $return_data = isset($return[0]) ? $return[0] : (object) ['grand_total' => 0, 'tax' => 0];
            $purchase_return_data = isset($purchase_return[0]) ? $purchase_return[0] : (object) ['grand_total' => 0, 'tax' => 0];

            $purchase_grand_total = (float) ($purchase_data->grand_total ?? 0);
            $purchase_paid = (float) ($purchase_data->paid_amount ?? 0);
            $purchase_tax = (float) ($purchase_data->tax ?? 0);
            $purchase_discount = (float) ($purchase_data->discount ?? 0);
            $sale_grand_total = (float) ($sale_data->grand_total ?? 0);
            $sale_paid = (float) ($sale_data->paid_amount ?? 0);
            $sale_tax = (float) ($sale_data->tax ?? 0);
            $sale_discount = (float) ($sale_data->discount ?? 0);
            $sale_shipping = (float) ($sale_data->shipping_cost ?? 0);
            $return_grand_total = (float) ($return_data->grand_total ?? 0);
            $return_tax = (float) ($return_data->tax ?? 0);
            $purchase_return_grand_total = (float) ($purchase_return_data->grand_total ?? 0);
            $purchase_return_tax = (float) ($purchase_return_data->tax ?? 0);
            $expense_val = (float) ($expense ?? 0);
            $income_val = (float) ($income ?? 0);
            $payroll_val = (float) ($payroll ?? 0);
            $product_cost = (float) $product_cost;
            $product_tax = (float) $product_tax;

            // Net Profit/Loss (same as web): Revenue - Costs
            // Revenue = Sales - Sale Returns + Income
            $revenue = $sale_grand_total - $return_grand_total + $income_val;
            // Costs = Product Cost (COGS) - Purchase Returns + Expense + Payroll
            $costs = $product_cost - $purchase_return_grand_total + $expense_val + $payroll_val;
            $net_profit_loss = $revenue - $costs;

            return response()->json([
                'success' => true,
                'data' => [
                    'net_profit_loss' => round($net_profit_loss, 2),
                    'revenue' => round($revenue, 2),
                    'costs' => round($costs, 2),
                    'purchases' => [
                        'grand_total' => $purchase_grand_total,
                        'paid_amount' => $purchase_paid,
                        'tax' => $purchase_tax,
                        'discount' => $purchase_discount,
                    ],
                    'sales' => [
                        'grand_total' => $sale_grand_total,
                        'paid_amount' => $sale_paid,
                        'tax' => $sale_tax,
                        'discount' => $sale_discount,
                        'shipping_cost' => $sale_shipping,
                    ],
                    'sale_returns' => [
                        'grand_total' => $return_grand_total,
                        'tax' => $return_tax,
                    ],
                    'purchase_returns' => [
                        'grand_total' => $purchase_return_grand_total,
                        'tax' => $purchase_return_tax,
                    ],
                    'expense' => $expense_val,
                    'income' => $income_val,
                    'payroll' => $payroll_val,
                    'product_cost' => $product_cost,
                    'product_tax' => $product_tax,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Summary report error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch summary report'
            ], 500);
        }
    }

    private function calculateAverageCOGS($product_sale_data)
    {
        $product_cost = 0;
        $product_tax = 0;

        foreach ($product_sale_data as $product_sale) {
            if ($product_sale->product_batch_id)
                $product_purchase_data = ProductPurchase::where([
                    ['product_id', $product_sale->product_id],
                    ['product_batch_id', $product_sale->product_batch_id]
                ])->get();
            else
                $product_purchase_data = ProductPurchase::where('product_id', $product_sale->product_id)->get();

            $purchased_qty = 0;
            $purchased_amount = 0;
            $purchased_tax = 0;
            $sold_qty = $product_sale->sold_qty;

            foreach ($product_purchase_data as $product_purchase) {
                $purchased_qty += $product_purchase->qty;
                $purchased_amount += $product_purchase->total;
                $purchased_tax += $product_purchase->tax;
                if ($purchased_qty >= $sold_qty) {
                    $qty_diff = $purchased_qty - $sold_qty;
                    $unit_cost = $product_purchase->total / $product_purchase->qty;
                    $unit_tax = $product_purchase->tax / $product_purchase->qty;
                    $purchased_amount -= ($qty_diff * $unit_cost);
                    $purchased_tax -= ($qty_diff * $unit_tax);
                    break;
                }
            }
            $product_cost += $purchased_amount;
            $product_tax += $purchased_tax;
        }

        return [$product_cost, $product_tax];
    }

    public function dailySaleData(Request $request)
    {
        try {
            $year = $request->input('year', date('Y'));
            $month = $request->input('month', date('m'));
            $warehouse_id = $request->input('warehouse_id', 0);

            $number_of_day = date('t', mktime(0, 0, 0, $month, 1, $year));
            $order_discount = [];
            $total_tax = [];
            $order_tax = [];
            $grand_total = [];

            for ($start = 1; $start <= $number_of_day; $start++) {
                $date = sprintf('%s-%s-%02d', $year, $month, $start);

                $query = \App\Models\Sale::whereDate('created_at', $date);

                if ($warehouse_id > 0) {
                    $query->where('warehouse_id', $warehouse_id);
                }

                $sale_data = $query->selectRaw('
                    SUM(order_discount) AS order_discount,
                    SUM(total_tax) AS total_tax,
                    SUM(order_tax) AS order_tax,
                    SUM(grand_total) AS grand_total
                ')->first();

                $order_discount[$start] = $sale_data && $sale_data->order_discount !== null ? number_format((float) $sale_data->order_discount, 2, '.', '') : null;
                $total_tax[$start] = $sale_data && $sale_data->total_tax !== null ? number_format((float) $sale_data->total_tax, 2, '.', '') : null;
                $order_tax[$start] = $sale_data && $sale_data->order_tax !== null ? number_format((float) $sale_data->order_tax, 2, '.', '') : null;
                $grand_total[$start] = $sale_data && $sale_data->grand_total !== null ? number_format((float) $sale_data->grand_total, 2, '.', '') : null;
            }

            $prev_date = strtotime('-1 month', strtotime($year . '-' . $month . '-01'));
            $next_date = strtotime('+1 month', strtotime($year . '-' . $month . '-01'));

            return response()->json([
                'success' => true,
                'data' => [
                    'number_of_day' => $number_of_day,
                    'order_discount' => $order_discount,
                    'total_tax' => $total_tax,
                    'order_tax' => $order_tax,
                    'grand_total' => $grand_total,
                    'year' => $year,
                    'month' => $month,
                    'month_name' => date('F', mktime(0, 0, 0, $month, 1, $year)),
                    'prev_month_name' => date('F', $prev_date),
                    'next_month_name' => date('F', $next_date),
                    'today_date' => date('Y-m-d'),
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Daily sale data error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch daily sale data'
            ], 500);
        }
    }

    public function monthlySaleData(Request $request)
    {
        try {
            $year = $request->input('year', date('Y'));
            $warehouse_id = $request->input('warehouse_id', 0);

            $order_discount = [];
            $total_tax = [];
            $order_tax = [];
            $total = [];

            for ($month = 1; $month <= 12; $month++) {
                $number_of_day = date('t', mktime(0, 0, 0, $month, 1, $year));
                $start_date = sprintf('%s-%02d-01', $year, $month);
                $end_date = sprintf('%s-%02d-%s', $year, $month, $number_of_day);

                $query = \App\Models\Sale::whereDate('created_at', '>=', $start_date)
                    ->whereDate('created_at', '<=', $end_date);

                if ($warehouse_id > 0) {
                    $query->where('warehouse_id', $warehouse_id);
                }

                $temp_order_discount = $query->sum('order_discount');
                $order_discount[] = $temp_order_discount > 0 ? number_format((float) $temp_order_discount, 2, '.', '') : 0;

                $temp_total_tax = (clone $query)->sum('total_tax');
                $total_tax[] = $temp_total_tax > 0 ? number_format((float) $temp_total_tax, 2, '.', '') : 0;

                $temp_order_tax = (clone $query)->sum('order_tax');
                $order_tax[] = $temp_order_tax > 0 ? number_format((float) $temp_order_tax, 2, '.', '') : 0;

                $temp_total = (clone $query)->sum('grand_total');
                $total[] = $temp_total > 0 ? number_format((float) $temp_total, 2, '.', '') : 0;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'order_discount' => $order_discount,
                    'total_tax' => $total_tax,
                    'order_tax' => $order_tax,
                    'total' => $total,
                    'year' => $year,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Monthly sale data error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch monthly sale data'
            ], 500);
        }
    }

    public function dailyPurchaseData(Request $request)
    {
        try {
            $year = $request->input('year', date('Y'));
            $month = $request->input('month', date('m'));
            $warehouse_id = $request->input('warehouse_id', 0);

            $number_of_day = date('t', mktime(0, 0, 0, $month, 1, $year));
            $order_discount = [];
            $total_tax = [];
            $order_tax = [];
            $grand_total = [];

            for ($start = 1; $start <= $number_of_day; $start++) {
                $date = sprintf('%s-%s-%02d', $year, $month, $start);

                $query = \App\Models\Purchase::whereDate('created_at', $date);

                if ($warehouse_id > 0) {
                    $query->where('warehouse_id', $warehouse_id);
                }

                $purchase_data = $query->selectRaw('
                    SUM(order_discount) AS order_discount,
                    SUM(total_tax) AS total_tax,
                    SUM(order_tax) AS order_tax,
                    SUM(grand_total) AS grand_total
                ')->first();

                $order_discount[$start] = $purchase_data->order_discount ? number_format((float) $purchase_data->order_discount, 2, '.', '') : null;
                $total_tax[$start] = $purchase_data->total_tax ? number_format((float) $purchase_data->total_tax, 2, '.', '') : null;
                $order_tax[$start] = $purchase_data->order_tax ? number_format((float) $purchase_data->order_tax, 2, '.', '') : null;
                $grand_total[$start] = $purchase_data->grand_total ? number_format((float) $purchase_data->grand_total, 2, '.', '') : null;
            }

            $prev_date = strtotime('-1 month', strtotime($year . '-' . $month . '-01'));
            $next_date = strtotime('+1 month', strtotime($year . '-' . $month . '-01'));

            return response()->json([
                'success' => true,
                'data' => [
                    'number_of_day' => $number_of_day,
                    'order_discount' => $order_discount,
                    'total_tax' => $total_tax,
                    'order_tax' => $order_tax,
                    'grand_total' => $grand_total,
                    'year' => $year,
                    'month' => $month,
                    'month_name' => date('F', mktime(0, 0, 0, $month, 1, $year)),
                    'prev_month_name' => date('F', $prev_date),
                    'next_month_name' => date('F', $next_date),
                    'today_date' => date('Y-m-d'),
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Daily purchase data error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch daily purchase data'
            ], 500);
        }
    }

    public function monthlyPurchaseData(Request $request)
    {
        try {
            $year = $request->input('year', date('Y'));
            $warehouse_id = $request->input('warehouse_id', 0);

            $order_discount = [];
            $total_tax = [];
            $order_tax = [];
            $grand_total = [];

            for ($month = 1; $month <= 12; $month++) {
                $number_of_day = date('t', mktime(0, 0, 0, $month, 1, $year));
                $start_date = sprintf('%s-%02d-01', $year, $month);
                $end_date = sprintf('%s-%02d-%s', $year, $month, $number_of_day);

                $query = \App\Models\Purchase::whereDate('created_at', '>=', $start_date)
                    ->whereDate('created_at', '<=', $end_date);

                if ($warehouse_id > 0) {
                    $query->where('warehouse_id', $warehouse_id);
                }

                $temp_order_discount = $query->sum('order_discount');
                $order_discount[] = $temp_order_discount > 0 ? number_format((float) $temp_order_discount, 2, '.', '') : 0;

                $temp_total_tax = (clone $query)->sum('total_tax');
                $total_tax[] = $temp_total_tax > 0 ? number_format((float) $temp_total_tax, 2, '.', '') : 0;

                $temp_order_tax = (clone $query)->sum('order_tax');
                $order_tax[] = $temp_order_tax > 0 ? number_format((float) $temp_order_tax, 2, '.', '') : 0;

                $temp_grand_total = (clone $query)->sum('grand_total');
                $grand_total[] = $temp_grand_total > 0 ? number_format((float) $temp_grand_total, 2, '.', '') : 0;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'order_discount' => $order_discount,
                    'total_tax' => $total_tax,
                    'order_tax' => $order_tax,
                    'grand_total' => $grand_total,
                    'year' => $year,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Monthly purchase data error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch monthly purchase data'
            ], 500);
        }
    }

    public function paymentReportData(Request $request)
    {
        try {
            $start_date = $request->input('start_date', date('Y-m-d'));
            $end_date = $request->input('end_date', date('Y-m-d'));

            $payments = \App\Models\Payment::whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date)
                ->orderBy('created_at', 'desc')
                ->get();

            $data = [];
            foreach ($payments as $payment) {
                $sale = $payment->sale_id ? DB::table('sales')->find($payment->sale_id) : null;
                $purchase = $payment->purchase_id ? DB::table('purchases')->find($payment->purchase_id) : null;
                $user = DB::table('users')->find($payment->user_id);

                $data[] = [
                    'id' => $payment->id,
                    'date' => date('d-m-Y H:i:s', strtotime($payment->created_at)),
                    'payment_reference' => $payment->payment_reference,
                    'sale_reference' => $sale ? $sale->reference_no : 'N/A',
                    'purchase_reference' => $purchase ? $purchase->reference_no : 'N/A',
                    'paid_by' => $payment->paying_method,
                    'amount' => $payment->amount,
                    'created_by' => $user ? $user->name . ' (' . $user->email . ')' : 'N/A',
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            \Log::error('Payment report data error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch payment report data'
            ], 500);
        }
    }

    public function getWarehouses()
    {
        $warehouses = \App\Models\Warehouse::where('is_active', true)->select('id', 'name')->get();
        return response()->json([
            'success' => true,
            'data' => $warehouses
        ]);
    }

    public function productReportData(Request $request)
    {
        try {
            $start_date = $request->input('start_date', date('Y-m-d'));
            $end_date = $request->input('end_date', date('Y-m-d'));
            $warehouse_id = (int) $request->input('warehouse_id', 0);
            $search = $request->input('search');
            $start = (int) $request->input('start', 0);
            $limit = (int) $request->input('limit', 10);
            $limit = $limit > 0 ? min($limit, 100) : 10;

            \Log::info("Product Report Request: Start=$start_date, End=$end_date, Warehouse=$warehouse_id, Search=$search, Start=$start, Limit=$limit");

            if ($search && trim((string) $search) !== '') {
                $searchTerm = '%' . trim($search) . '%';
                $totalData = \App\Models\Product::where([
                    ['name', 'LIKE', $searchTerm],
                    ['is_active', true]
                ])->count();

                $lims_product_all = \App\Models\Product::with('category')
                    ->select('id', 'name', 'code', 'category_id', 'qty', 'is_variant', 'price', 'cost')
                    ->where([
                        ['name', 'LIKE', $searchTerm],
                        ['is_active', true]
                    ])->offset($start)
                    ->limit($limit)
                    ->orderBy('name', 'asc')
                    ->get();
            } else {
                $totalData = \App\Models\Product::where('is_active', true)->count();

                $lims_product_all = \App\Models\Product::with('category')
                    ->select('id', 'name', 'code', 'category_id', 'qty', 'is_variant', 'price', 'cost')
                    ->where('is_active', true)
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('name', 'asc')
                    ->get();
            }

            $data = [];
            foreach ($lims_product_all as $product) {
            $variant_id_all = [];
            if($warehouse_id == 0) {
                if($product->is_variant) {
                    $variant_id_all = \App\Models\ProductVariant::where('product_id', $product->id)->pluck('variant_id', 'item_code');
                    foreach ($variant_id_all as $item_code => $variant_id) {
                        $variant_data = \App\Models\Variant::select('name')->find($variant_id);
                        $variant_name = $variant_data ? $variant_data->name : 'N/A';
                        $nestedData = $this->prepareProductData($product, $variant_id, $item_code, $variant_name, $start_date, $end_date, 0);
                        $data[] = $nestedData;
                    }
                }
                else {
                    $nestedData = $this->prepareProductData($product, null, $product->code, '', $start_date, $end_date, 0);
                    $data[] = $nestedData;
                }
            }
            else {
                if($product->is_variant) {
                    $variant_id_all = \App\Models\ProductVariant::where('product_id', $product->id)->pluck('variant_id', 'item_code');
                    foreach ($variant_id_all as $item_code => $variant_id) {
                        $product_warehouse = \App\Models\Product_Warehouse::where([
                            ['product_id', $product->id],
                            ['variant_id', $variant_id],
                            ['warehouse_id', $warehouse_id]
                        ])->first();
                        
                        if($product_warehouse) {
                            $variant_data = \App\Models\Variant::select('name')->find($variant_id);
                            $variant_name = $variant_data ? $variant_data->name : 'N/A';
                            $nestedData = $this->prepareProductData($product, $variant_id, $item_code, $variant_name, $start_date, $end_date, $warehouse_id);
                            $data[] = $nestedData;
                        }
                    }
                }
                else {
                    $product_warehouse = \App\Models\Product_Warehouse::where([
                        ['product_id', $product->id],
                        ['warehouse_id', $warehouse_id]
                    ])->first();
                    
                    if($product_warehouse) {
                        $nestedData = $this->prepareProductData($product, null, $product->code, '', $start_date, $end_date, $warehouse_id);
                        $data[] = $nestedData;
                    }
                }
            }
        }

            return response()->json([
                'success' => true,
                'data' => $data,
                'total' => $totalData
            ]);
        } catch (\Exception $e) {
            \Log::error('Product report data error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch product report data',
                'data' => []
            ], 500);
        }
    }

    private function prepareProductData($product, $variant_id, $code, $variant_name, $start_date, $end_date, $warehouse_id)
    {
        $nestedData = [];
        $nestedData['name'] = $product->name . ($variant_name ? ' [' . $variant_name . ']' : '') . "\n" . $code;
        $nestedData['category'] = $product->category ? $product->category->name : 'N/A';

        $purchaseQuery = ProductPurchase::where('product_id', $product->id)
            ->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($variant_id) {
            $purchaseQuery->where('variant_id', $variant_id);
        }
        $nestedData['purchased_amount'] = (float) $purchaseQuery->sum('total');

        $lims_product_purchase_data = ProductPurchase::select('purchase_unit_id', 'qty')
            ->where('product_id', $product->id)
            ->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($variant_id) {
            $lims_product_purchase_data->where('variant_id', $variant_id);
        }
        $lims_product_purchase_data = $lims_product_purchase_data->get();
        $purchased_qty = 0;
        foreach ($lims_product_purchase_data as $product_purchase) {
            $unit = DB::table('units')->find($product_purchase->purchase_unit_id);
            if ($unit && isset($unit->operator, $unit->operation_value)) {
                if ($unit->operator == '*') {
                    $purchased_qty += $product_purchase->qty * $unit->operation_value;
                } elseif ($unit->operator == '/') {
                    $purchased_qty += $product_purchase->qty / $unit->operation_value;
                } else {
                    $purchased_qty += $product_purchase->qty;
                }
            } else {
                $purchased_qty += $product_purchase->qty;
            }
        }
        $nestedData['purchased_qty'] = $purchased_qty;

        $saleQuery = Product_Sale::where('product_id', $product->id)
            ->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($variant_id) {
            $saleQuery->where('variant_id', $variant_id);
        }
        $nestedData['sold_amount'] = (float) $saleQuery->sum('total');

        $lims_product_sale_data = Product_Sale::select('sale_unit_id', 'qty')
            ->where('product_id', $product->id)
            ->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);
        if ($variant_id) {
            $lims_product_sale_data->where('variant_id', $variant_id);
        }
        $lims_product_sale_data = $lims_product_sale_data->get();
        $sold_qty = 0;
        foreach ($lims_product_sale_data as $product_sale) {
            if ($product_sale->sale_unit_id > 0) {
                $unit = DB::table('units')->find($product_sale->sale_unit_id);
                if ($unit && isset($unit->operator, $unit->operation_value)) {
                    if ($unit->operator == '*') {
                        $sold_qty += $product_sale->qty * $unit->operation_value;
                    } elseif ($unit->operator == '/') {
                        $sold_qty += $product_sale->qty / $unit->operation_value;
                    } else {
                        $sold_qty += $product_sale->qty;
                    }
                } else {
                    $sold_qty += $product_sale->qty;
                }
            } else {
                $sold_qty += $product_sale->qty;
            }
        }
        $nestedData['sold_qty'] = $sold_qty;

        if ($nestedData['purchased_qty'] > 0) {
            $nestedData['profit'] = $nestedData['sold_amount'] - (($nestedData['purchased_amount'] / $nestedData['purchased_qty']) * $nestedData['sold_qty']);
        } else {
            $nestedData['profit'] = $nestedData['sold_amount'];
        }
        $nestedData['profit'] = number_format((float) $nestedData['profit'], config('decimal', 2), '.', '');

        if ($warehouse_id == 0) {
            if ($variant_id) {
                $pw = \App\Models\ProductVariant::where([['product_id', $product->id], ['variant_id', $variant_id]])->first();
                $in_stock = $pw ? (float) $pw->qty : 0;
            } else {
                $in_stock = (float) $product->qty;
            }
        } else {
            $pwQuery = \App\Models\Product_Warehouse::where([
                ['product_id', $product->id],
                ['warehouse_id', $warehouse_id]
            ]);
            if ($variant_id) {
                $pwQuery->where('variant_id', $variant_id);
            }
            $in_stock = (float) ($pwQuery->value('qty') ?? 0);
        }
        $nestedData['in_stock'] = $in_stock;
        $nestedData['stock_worth'] = $in_stock * (float) $product->price;

        return $nestedData;
    }

    public function saleReportChart(Request $request)
    {
        try {
            $start_date  = $request->input('start_date', date('Y-01-01'));
            $end_date_ts = strtotime($request->input('end_date', date('Y-m-d')));
            $warehouse_id = (int) $request->input('warehouse_id', 0);
            $time_period  = $request->input('time_period', 'weekly');
            $product_list = $request->input('product_list');

            $date_points = [];

            if ($time_period === 'monthly') {
                for ($i = strtotime($start_date); $i <= $end_date_ts; $i = strtotime('+1 month', $i)) {
                    $date_points[] = date('Y-m-d', $i);
                }
            } else {
                // weekly – anchor on next Saturday from start_date
                for ($i = strtotime('Saturday', strtotime($start_date)); $i <= $end_date_ts; $i = strtotime('+1 week', $i)) {
                    $date_points[] = date('Y-m-d', $i);
                }
            }
            $date_points[] = $request->input('end_date', date('Y-m-d'));

            $sold_qty    = [];
            $grand_total = [];
            $loop_start  = $start_date;

            // Resolve product IDs from comma-separated codes if provided
            $product_ids = [];
            if ($product_list) {
                $codes = array_map('trim', explode(',', $product_list));
                $product_ids = Product::whereIn('code', $codes)->pluck('id')->toArray();
            }

            foreach ($date_points as $key => $date_point) {
                $q = DB::table('sales')
                    ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                    ->whereDate('sales.created_at', '>=', $loop_start)
                    ->whereDate('sales.created_at', '<',  $date_point);

                if ($warehouse_id) {
                    $q->where('sales.warehouse_id', $warehouse_id);
                }
                if (!empty($product_ids)) {
                    $q->whereIn('product_sales.product_id', $product_ids);
                }

                $sold_qty[$key] = (float) $q->sum('product_sales.qty');

                // Grand total: sum sales.grand_total for matching sales in this interval
                $grand_total[$key] = (float) DB::table('sales')
                    ->whereDate('created_at', '>=', $loop_start)
                    ->whereDate('created_at', '<',  $date_point)
                    ->when($warehouse_id, fn($sq) => $sq->where('warehouse_id', $warehouse_id))
                    ->when(!empty($product_ids), fn($sq) => $sq->whereIn('id', function ($sub) use ($product_ids) {
                        $sub->select('sale_id')->from('product_sales')->whereIn('product_id', $product_ids);
                    }))
                    ->sum('grand_total');

                $loop_start = $date_point;
            }

            return response()->json([
                'success'     => true,
                'sold_qty'    => array_values($sold_qty),
                'grand_total' => array_values($grand_total),
                'date_points' => array_values($date_points),
                'total'       => array_sum($sold_qty),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function purchaseReportData(Request $request)
    {
        try {
            $start_date   = $request->input('start_date', date('Y-01-01'));
            $end_date     = $request->input('end_date', date('Y-m-d'));
            $warehouse_id = (int) $request->input('warehouse_id', 0);

            $columns = [1 => 'name'];
            $limit   = $request->input('length', 500);
            if ($limit == -1) $limit = 10000;
            $start   = (int) $request->input('start', 0);
            $col     = $columns[$request->input('order.0.column', 1)] ?? 'name';
            $dir     = $request->input('order.0.dir', 'asc');
            $search  = $request->input('search.value', '');

            $query = Product::with('category')
                ->select('id', 'name', 'code', 'category_id', 'qty', 'is_variant', 'price', 'cost')
                ->where('is_active', true);

            if ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            }

            $totalData     = $query->count();
            $totalFiltered = $totalData;
            $products      = $query->offset($start)->limit($limit)->orderBy($col, $dir)->get();

            $data = [];
            foreach ($products as $product) {
                if ($product->is_variant) {
                    $variants = ProductVariant::where('product_id', $product->id)->pluck('variant_id', 'item_code');
                    foreach ($variants as $item_code => $variant_id) {
                        $vName = optional(Variant::select('name')->find($variant_id))->name ?? '';
                        $row   = [];
                        $row['name']     = $product->name . ' [' . $vName . '] — ' . $item_code;
                        $row['category'] = optional($product->category)->name ?? '';

                        if ($warehouse_id == 0) {
                            $row['purchased_amount'] = ProductPurchase::where('product_id', $product->id)
                                ->where('variant_id', $variant_id)
                                ->whereDate('created_at', '>=', $start_date)
                                ->whereDate('created_at', '<=', $end_date)
                                ->sum('total');
                            $purchase_rows = ProductPurchase::select('purchase_unit_id', 'qty')
                                ->where('product_id', $product->id)
                                ->where('variant_id', $variant_id)
                                ->whereDate('created_at', '>=', $start_date)
                                ->whereDate('created_at', '<=', $end_date)
                                ->get();
                            $row['in_stock'] = optional(ProductVariant::where('product_id', $product->id)->where('variant_id', $variant_id)->select('qty')->first())->qty ?? 0;
                        } else {
                            $row['purchased_amount'] = DB::table('purchases')
                                ->join('product_purchases', 'purchases.id', '=', 'product_purchases.purchase_id')
                                ->where('product_purchases.product_id', $product->id)
                                ->where('product_purchases.variant_id', $variant_id)
                                ->where('purchases.warehouse_id', $warehouse_id)
                                ->whereDate('purchases.created_at', '>=', $start_date)
                                ->whereDate('purchases.created_at', '<=', $end_date)
                                ->sum('product_purchases.total');
                            $purchase_rows = DB::table('purchases')
                                ->join('product_purchases', 'purchases.id', '=', 'product_purchases.purchase_id')
                                ->where('product_purchases.product_id', $product->id)
                                ->where('product_purchases.variant_id', $variant_id)
                                ->where('purchases.warehouse_id', $warehouse_id)
                                ->whereDate('purchases.created_at', '>=', $start_date)
                                ->whereDate('purchases.created_at', '<=', $end_date)
                                ->select('product_purchases.purchase_unit_id', 'product_purchases.qty')
                                ->get();
                            $pw = Product_Warehouse::where('product_id', $product->id)->where('variant_id', $variant_id)->where('warehouse_id', $warehouse_id)->select('qty')->first();
                            $row['in_stock'] = $pw ? $pw->qty : 0;
                        }

                        $purchased_qty = 0;
                        foreach ($purchase_rows as $pp) {
                            $unit = DB::table('units')->find($pp->purchase_unit_id);
                            if ($unit) {
                                $purchased_qty += $unit->operator === '*'
                                    ? $pp->qty * $unit->operation_value
                                    : $pp->qty / $unit->operation_value;
                            } else {
                                $purchased_qty += $pp->qty;
                            }
                        }
                        $row['purchased_qty'] = $purchased_qty;
                        $data[] = $row;
                    }
                } else {
                    $row = [];
                    $row['name']     = $product->name . ' — ' . $product->code;
                    $row['category'] = optional($product->category)->name ?? '';

                    if ($warehouse_id == 0) {
                        $row['purchased_amount'] = ProductPurchase::where('product_id', $product->id)
                            ->whereDate('created_at', '>=', $start_date)
                            ->whereDate('created_at', '<=', $end_date)
                            ->sum('total');
                        $purchase_rows = ProductPurchase::select('purchase_unit_id', 'qty')
                            ->where('product_id', $product->id)
                            ->whereDate('created_at', '>=', $start_date)
                            ->whereDate('created_at', '<=', $end_date)
                            ->get();
                        $row['in_stock'] = $product->qty;
                    } else {
                        $row['purchased_amount'] = DB::table('purchases')
                            ->join('product_purchases', 'purchases.id', '=', 'product_purchases.purchase_id')
                            ->where('product_purchases.product_id', $product->id)
                            ->where('purchases.warehouse_id', $warehouse_id)
                            ->whereDate('purchases.created_at', '>=', $start_date)
                            ->whereDate('purchases.created_at', '<=', $end_date)
                            ->sum('product_purchases.total');
                        $purchase_rows = DB::table('purchases')
                            ->join('product_purchases', 'purchases.id', '=', 'product_purchases.purchase_id')
                            ->where('product_purchases.product_id', $product->id)
                            ->where('purchases.warehouse_id', $warehouse_id)
                            ->whereDate('purchases.created_at', '>=', $start_date)
                            ->whereDate('purchases.created_at', '<=', $end_date)
                            ->select('product_purchases.purchase_unit_id', 'product_purchases.qty')
                            ->get();
                        $pw = Product_Warehouse::where('product_id', $product->id)->where('warehouse_id', $warehouse_id)->select('qty')->first();
                        $row['in_stock'] = $pw ? $pw->qty : 0;
                    }

                    $purchased_qty = 0;
                    foreach ($purchase_rows as $pp) {
                        if ($pp->purchase_unit_id) {
                            $unit = DB::table('units')->find($pp->purchase_unit_id);
                            if ($unit) {
                                $purchased_qty += $unit->operator === '*'
                                    ? $pp->qty * $unit->operation_value
                                    : $pp->qty / $unit->operation_value;
                            } else {
                                $purchased_qty += $pp->qty;
                            }
                        } else {
                            $purchased_qty += $pp->qty;
                        }
                    }
                    $row['purchased_qty'] = $purchased_qty;
                    $data[] = $row;
                }
            }

            return response()->json([
                'draw'            => intval($request->input('draw', 1)),
                'recordsTotal'    => $totalData,
                'recordsFiltered' => $totalFiltered,
                'data'            => $data,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function saleReportData(Request $request)
    {
        try {
            $start_date   = $request->input('start_date', date('Y-01-01'));
            $end_date     = $request->input('end_date', date('Y-m-d'));
            $warehouse_id = (int) $request->input('warehouse_id', 0);

            $columns = [1 => 'name'];
            $limit   = $request->input('length', 500);
            if ($limit == -1) $limit = 10000;
            $start   = (int) $request->input('start', 0);
            $col     = $columns[$request->input('order.0.column', 1)] ?? 'name';
            $dir     = $request->input('order.0.dir', 'asc');
            $search  = $request->input('search.value', '');

            $query = Product::with('category')
                ->select('id', 'name', 'code', 'category_id', 'qty', 'is_variant', 'price', 'cost')
                ->where('is_active', true);

            if ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            }

            $totalData     = $query->count();
            $totalFiltered = $totalData;
            $products      = $query->offset($start)->limit($limit)->orderBy($col, $dir)->get();

            $data = [];
            foreach ($products as $product) {
                if ($product->is_variant) {
                    $variants = ProductVariant::where('product_id', $product->id)->pluck('variant_id', 'item_code');
                    foreach ($variants as $item_code => $variant_id) {
                        $vName = optional(Variant::select('name')->find($variant_id))->name ?? '';
                        $row   = [];
                        $row['name']     = $product->name . ' [' . $vName . '] — ' . $item_code;
                        $row['category'] = optional($product->category)->name ?? '';

                        if ($warehouse_id == 0) {
                            $row['sold_amount'] = Product_Sale::where('product_id', $product->id)
                                ->where('variant_id', $variant_id)
                                ->whereDate('created_at', '>=', $start_date)
                                ->whereDate('created_at', '<=', $end_date)
                                ->sum('total');
                            $sales_rows = Product_Sale::select('sale_unit_id', 'qty')
                                ->where('product_id', $product->id)
                                ->where('variant_id', $variant_id)
                                ->whereDate('created_at', '>=', $start_date)
                                ->whereDate('created_at', '<=', $end_date)
                                ->get();
                            $row['in_stock'] = optional(ProductVariant::where('product_id', $product->id)->where('variant_id', $variant_id)->select('qty')->first())->qty ?? 0;
                        } else {
                            $row['sold_amount'] = DB::table('sales')
                                ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                                ->where('product_sales.product_id', $product->id)
                                ->where('product_sales.variant_id', $variant_id)
                                ->where('sales.warehouse_id', $warehouse_id)
                                ->whereDate('sales.created_at', '>=', $start_date)
                                ->whereDate('sales.created_at', '<=', $end_date)
                                ->sum('product_sales.total');
                            $sales_rows = DB::table('sales')
                                ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                                ->where('product_sales.product_id', $product->id)
                                ->where('product_sales.variant_id', $variant_id)
                                ->where('sales.warehouse_id', $warehouse_id)
                                ->whereDate('sales.created_at', '>=', $start_date)
                                ->whereDate('sales.created_at', '<=', $end_date)
                                ->select('product_sales.sale_unit_id', 'product_sales.qty')
                                ->get();
                            $pw = Product_Warehouse::where('product_id', $product->id)->where('variant_id', $variant_id)->where('warehouse_id', $warehouse_id)->select('qty')->first();
                            $row['in_stock'] = $pw ? $pw->qty : 0;
                        }

                        $sold_qty = 0;
                        foreach ($sales_rows as $ps) {
                            $unit = DB::table('units')->find($ps->sale_unit_id);
                            if ($unit) {
                                $sold_qty += $unit->operator === '*'
                                    ? $ps->qty * $unit->operation_value
                                    : $ps->qty / $unit->operation_value;
                            } else {
                                $sold_qty += $ps->qty;
                            }
                        }
                        $row['sold_qty'] = $sold_qty;
                        $data[] = $row;
                    }
                } else {
                    $row = [];
                    $row['name']     = $product->name . ' — ' . $product->code;
                    $row['category'] = optional($product->category)->name ?? '';

                    if ($warehouse_id == 0) {
                        $row['sold_amount'] = Product_Sale::where('product_id', $product->id)
                            ->whereDate('created_at', '>=', $start_date)
                            ->whereDate('created_at', '<=', $end_date)
                            ->sum('total');
                        $sales_rows = Product_Sale::select('sale_unit_id', 'qty')
                            ->where('product_id', $product->id)
                            ->whereDate('created_at', '>=', $start_date)
                            ->whereDate('created_at', '<=', $end_date)
                            ->get();
                        $row['in_stock'] = $product->qty;
                    } else {
                        $row['sold_amount'] = DB::table('sales')
                            ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                            ->where('product_sales.product_id', $product->id)
                            ->where('sales.warehouse_id', $warehouse_id)
                            ->whereDate('sales.created_at', '>=', $start_date)
                            ->whereDate('sales.created_at', '<=', $end_date)
                            ->sum('product_sales.total');
                        $sales_rows = DB::table('sales')
                            ->join('product_sales', 'sales.id', '=', 'product_sales.sale_id')
                            ->where('product_sales.product_id', $product->id)
                            ->where('sales.warehouse_id', $warehouse_id)
                            ->whereDate('sales.created_at', '>=', $start_date)
                            ->whereDate('sales.created_at', '<=', $end_date)
                            ->select('product_sales.sale_unit_id', 'product_sales.qty')
                            ->get();
                        $pw = Product_Warehouse::where('product_id', $product->id)->where('warehouse_id', $warehouse_id)->select('qty')->first();
                        $row['in_stock'] = $pw ? $pw->qty : 0;
                    }

                    $sold_qty = 0;
                    foreach ($sales_rows as $ps) {
                        if ($ps->sale_unit_id) {
                            $unit = DB::table('units')->find($ps->sale_unit_id);
                            if ($unit) {
                                $sold_qty += $unit->operator === '*'
                                    ? $ps->qty * $unit->operation_value
                                    : $ps->qty / $unit->operation_value;
                            } else {
                                $sold_qty += $ps->qty;
                            }
                        } else {
                            $sold_qty += $ps->qty;
                        }
                    }
                    $row['sold_qty'] = $sold_qty;
                    $data[] = $row;
                }
            }

            return response()->json([
                'draw'            => intval($request->input('draw', 1)),
                'recordsTotal'    => $totalData,
                'recordsFiltered' => $totalFiltered,
                'data'            => $data,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
