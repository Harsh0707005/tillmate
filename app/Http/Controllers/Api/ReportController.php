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
use App\Models\Product_Sale;
use App\Models\ProductPurchase;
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
                ->whereDate('sales.created_at', '>=' , $start_date)
                ->whereDate('sales.created_at', '<=' , $end_date)
                ->groupBy('product_sales.product_id', 'product_sales.product_batch_id')
                ->get();

            config()->set('database.connections.mysql.strict', true);
            DB::reconnect();

            // Calculate COGS
            $data = $this->calculateAverageCOGS($product_sale_data);
            $product_cost = $data[0];
            $product_tax = $data[1];

            $purchase = Purchase::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->selectRaw(implode(',', $query1))->get();
            $sale = Sale::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->selectRaw(implode(',', $query1))->get();
            $return = Returns::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->selectRaw(implode(',', $query2))->get();
            $purchase_return = ReturnPurchase::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->selectRaw(implode(',', $query2))->get();
            $expense = Expense::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $income = Income::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');
            $payroll = Payroll::whereDate('created_at', '>=' , $start_date)->whereDate('created_at', '<=' , $end_date)->sum('amount');

            // Set default values
            $purchase_data = isset($purchase[0]) ? $purchase[0] : (object)['grand_total' => 0, 'paid_amount' => 0, 'tax' => 0, 'discount' => 0, 'shipping_cost' => 0];
            $sale_data = isset($sale[0]) ? $sale[0] : (object)['grand_total' => 0, 'paid_amount' => 0, 'tax' => 0, 'discount' => 0, 'shipping_cost' => 0];
            $return_data = isset($return[0]) ? $return[0] : (object)['grand_total' => 0, 'tax' => 0];
            $purchase_return_data = isset($purchase_return[0]) ? $purchase_return[0] : (object)['grand_total' => 0, 'tax' => 0];

            // Calculate Net Profit/Loss
            $revenue = $sale_data->grand_total - $return_data->grand_total + $income;
            $costs = $product_cost - $purchase_return_data->grand_total + $expense + $payroll;
            $net_profit_loss = $revenue - $costs;

            return response()->json([
                'success' => true,
                'data' => [
                    'net_profit_loss' => $net_profit_loss,
                    'revenue' => $revenue,
                    'costs' => $costs,
                    'purchases' => [
                        'grand_total' => $purchase_data->grand_total,
                        'paid_amount' => $purchase_data->paid_amount,
                        'tax' => $purchase_data->tax,
                        'discount' => $purchase_data->discount,
                    ],
                    'sales' => [
                        'grand_total' => $sale_data->grand_total,
                        'paid_amount' => $sale_data->paid_amount,
                        'tax' => $sale_data->tax,
                        'discount' => $sale_data->discount,
                        'shipping_cost' => $sale_data->shipping_cost,
                    ],
                    'sale_returns' => [
                        'grand_total' => $return_data->grand_total,
                        'tax' => $return_data->tax,
                    ],
                    'purchase_returns' => [
                        'grand_total' => $purchase_return_data->grand_total,
                        'tax' => $purchase_return_data->tax,
                    ],
                    'expense' => $expense ?? 0,
                    'income' => $income ?? 0,
                    'payroll' => $payroll ?? 0,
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
            if($product_sale->product_batch_id)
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
                if($purchased_qty >= $sold_qty) {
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
}
