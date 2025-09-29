<?php

namespace App\Services;

use App\Models\landlord\Batch;
use App\Models\landlord\TillmateToPpnTransaction;
use App\Models\landlord\Wallet;
use Illuminate\Support\Facades\DB;

class WalletFundingService
{
    /**
     * Process merchant add-funds flow following business logic.
     */
    public function addFunds(string $tenantId, int $walletId, float $amount, string $currency = 'USD'): array
    {
        return DB::connection('saleprosaas_landlord')->transaction(function () use ($tenantId, $walletId, $amount, $currency) {
            $wallet = Wallet::on('saleprosaas_landlord')->lockForUpdate()->findOrFail($walletId);

            // Compute current values
            $balance = (float) $wallet->balance;
            $pending = (float) TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('wallet_id', $walletId)
                ->where('tenant_id', $tenantId)
                ->where('isHoldTransaction', false)
                ->where('status', 'pending')
                ->sum('amount');

            $newAmount = (float) $amount;
            $total = $balance + $pending + $newAmount;
            $hold = round($total * 0.20, 2);
            $pendingHold = (float) ($wallet->ppn_hold ?? 0);

            $createdNonHoldTx = null;
            $createdHoldTx = null;

            // 1) Cancel Old Pending Non-Hold Transactions and create new one
            if ($pending > 0) {
                TillmateToPpnTransaction::on('saleprosaas_landlord')
                    ->where('wallet_id', $walletId)
                    ->where('tenant_id', $tenantId)
                    ->where('isHoldTransaction', false)
                    ->where('status', 'pending')
                    ->update(['status' => 'cancelled']);
            }

            // Create new non-hold pending transaction for total - hold
            $nonHoldAmount = round($total - $hold, 2);
            $createdNonHoldTx = TillmateToPpnTransaction::on('saleprosaas_landlord')->create([
                'tenant_id' => $tenantId,
                'wallet_id' => $walletId,
                'batch_id' => null, // to be set by batching step
                'amount' => $nonHoldAmount,
                'currency' => strtoupper($currency),
                'isHoldTransaction' => false,
                'status' => 'pending',
            ]);

            // 2) Update Hold Transactions when hold > pending_hold
            if ($hold > $pendingHold) {
                TillmateToPpnTransaction::on('saleprosaas_landlord')
                    ->where('wallet_id', $walletId)
                    ->where('tenant_id', $tenantId)
                    ->where('isHoldTransaction', true)
                    ->where('status', 'pending')
                    ->update(['status' => 'cancelled']);

                $createdHoldTx = TillmateToPpnTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $walletId,
                    'batch_id' => null,
                    'amount' => $hold,
                    'currency' => strtoupper($currency),
                    'isHoldTransaction' => true,
                    'status' => 'pending',
                ]);

                $wallet->ppn_hold = $hold;
                $wallet->save();
            }

            // 3) Batch assignment for non-hold transaction only
            if ($createdNonHoldTx) {
                $batch = Batch::on('saleprosaas_landlord')
                    ->where('status', 'pending')
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->first();

                if (!$batch) {
                    $batch = Batch::on('saleprosaas_landlord')->create([
                        'total' => 0,
                        'status' => 'pending',
                    ]);
                }

                $createdNonHoldTx->batch_id = $batch->id;
                $createdNonHoldTx->save();

                // Update batch total to include non-hold transaction amount
                $batch->total = round(((float) $batch->total) + $nonHoldAmount, 2);
                $batch->save();
            }

            return [
                'wallet' => $wallet->fresh(),
                'non_hold_transaction' => $createdNonHoldTx,
                'hold_transaction' => $createdHoldTx,
                'computed' => compact('balance', 'pending', 'newAmount', 'total', 'hold', 'pendingHold', 'nonHoldAmount'),
            ];
        });
    }
}


