<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PowertranzController extends Controller
{
    /**
     * Create a Powertranz transaction for QR payment (mobile app).
     */
    public function createTransaction(Request $request)
    {
        try {
            $orderId = $request->input('order_id', 'POS-' . time());
            $amount = (float) $request->input('amount', 0);
            $description = $request->input('description', 'POS QR Payment');

            if ($amount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Amount must be greater than 0',
                ], 400);
            }

            $existingTransaction = \App\Models\TenantPowertranzTransaction::where('order_id', $orderId)->first();

            if ($existingTransaction) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaction already exists',
                    'transaction' => [
                        'id' => $existingTransaction->id,
                        'order_id' => $existingTransaction->order_id,
                        'amount' => $existingTransaction->amount,
                        'status' => $existingTransaction->status,
                    ],
                ]);
            }

            $transaction = \App\Models\TenantPowertranzTransaction::create([
                'order_id' => $orderId,
                'amount' => $amount,
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Powertranz transaction created successfully',
                'transaction' => [
                    'id' => $transaction->id,
                    'order_id' => $transaction->order_id,
                    'amount' => $transaction->amount,
                    'status' => $transaction->status,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('[API] Powertranz createTransaction error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get Powertranz transaction status (for polling).
     */
    public function getStatus($order_id)
    {
        try {
            $transaction = \App\Models\TenantPowertranzTransaction::where('order_id', $order_id)->first();

            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found',
                    'order_id' => $order_id,
                ], 404);
            }

            return response()->json([
                'success' => true,
                'transaction' => [
                    'id' => $transaction->id,
                    'order_id' => $transaction->order_id,
                    'amount' => $transaction->amount,
                    'status' => $transaction->status,
                    'created_at' => $transaction->created_at?->toDateTimeString(),
                    'updated_at' => $transaction->updated_at?->toDateTimeString(),
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('[API] Powertranz getStatus error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
