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

            // Pending and processing non-hold amounts (to be sent to PPN)
            $pendingNonHold = (float) TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('wallet_id', $walletId)
                ->where('tenant_id', $tenantId)
                ->where('isHoldTransaction', false)
                ->where('status', 'pending')
                ->sum('amount');
            $processingNonHold = (float) TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('wallet_id', $walletId)
                ->where('tenant_id', $tenantId)
                ->where('isHoldTransaction', false)
                ->where('status', 'processing')
                ->sum('amount');
            $nonHoldInFlight = $pendingNonHold + $processingNonHold;

            $newAmount = (float) $amount;
            // Include amount already on hold (pending hold transactions)
            $existingHoldPending = (float) TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('wallet_id', $walletId)
                ->where('tenant_id', $tenantId)
                ->where('isHoldTransaction', true)
                ->whereIn('status', ['pending', 'processing'])
                ->sum('amount');

            // Total exposure used for hold calculation
            $total = $balance + $newAmount + $nonHoldInFlight + $existingHoldPending;
            $holdTarget = round($total * 0.20, 2);
            $currentHold = (float) ($wallet->ppn_hold ?? 0);

            $createdNonHoldTx = null;
            $createdHoldTx = null;

            // 1) Cancel old PENDING (not processing) non-hold transactions
            if ($pendingNonHold > 0) {
                // Fetch to-cancel rows to compute per-batch deductions
                $toCancel = TillmateToPpnTransaction::on('saleprosaas_landlord')
                    ->where('wallet_id', $walletId)
                    ->where('tenant_id', $tenantId)
                    ->where('isHoldTransaction', false)
                    ->where('status', 'pending')
                    ->get(['id', 'batch_id', 'amount']);

                if ($toCancel->count() > 0) {
                    $ids = $toCancel->pluck('id')->all();

                    // Group by batch_id and sum amounts
                    $deductions = [];
                    foreach ($toCancel as $row) {
                        if ($row->batch_id) {
                            $deductions[$row->batch_id] = ($deductions[$row->batch_id] ?? 0) + (float) $row->amount;
                        }
                    }

                    // Cancel and detach from batches
                    TillmateToPpnTransaction::on('saleprosaas_landlord')
                        ->whereIn('id', $ids)
                        ->update(['status' => 'cancelled', 'batch_id' => null]);

                    // Apply per-batch deductions
                    foreach ($deductions as $batchId => $sumAmount) {
                        $batch = Batch::on('saleprosaas_landlord')->lockForUpdate()->find($batchId);
                        if ($batch) {
                            $batch->total = max(0, round(((float) $batch->total) - (float) $sumAmount, 2));
                            $batch->save();
                        }
                    }
                }
            }

            // Target non-hold outstanding amount (pending + processing) after this operation
            $nonHoldTarget = round($total - $holdTarget, 2);
            // New pending non-hold we need to create, after accounting for already-processing amounts
            $nonHoldToCreate = round(max(0, $nonHoldTarget - $processingNonHold), 2);

            if ($nonHoldToCreate > 0) {
                $createdNonHoldTx = TillmateToPpnTransaction::on('saleprosaas_landlord')->create([
                    'tenant_id' => $tenantId,
                    'wallet_id' => $walletId,
                    'batch_id' => null, // to be set by batching step
                    'amount' => $nonHoldToCreate,
                    'currency' => strtoupper($currency),
                    'isHoldTransaction' => false,
                    'status' => 'pending',
                ]);
            }

            // 2) Update Hold Transactions to exactly match holdTarget (up or down)
            $holdDelta = abs($holdTarget - $currentHold);
            if ($holdDelta >= 0.01) {
                // Cancel any existing pending hold rows
                TillmateToPpnTransaction::on('saleprosaas_landlord')
                    ->where('wallet_id', $walletId)
                    ->where('tenant_id', $tenantId)
                    ->where('isHoldTransaction', true)
                    ->where('status', 'pending')
                    ->update(['status' => 'cancelled']);

                // Create a fresh pending hold row reflecting new target
                if ($holdTarget > 0) {
                    $createdHoldTx = TillmateToPpnTransaction::on('saleprosaas_landlord')->create([
                        'tenant_id' => $tenantId,
                        'wallet_id' => $walletId,
                        'batch_id' => null,
                        'amount' => $holdTarget,
                        'currency' => strtoupper($currency),
                        'isHoldTransaction' => true,
                        'status' => 'pending',
                    ]);
                } else {
                    $createdHoldTx = null;
                }

                $wallet->ppn_hold = $holdTarget;
                $wallet->save();
            }

            // 3) Batch assignment for non-hold transaction only
            if (isset($createdNonHoldTx) && $createdNonHoldTx) {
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
                $batch->total = round(((float) $batch->total) + $createdNonHoldTx->amount, 2);
                $batch->save();
            }

            return [
                'wallet' => $wallet->fresh(),
                'non_hold_transaction' => $createdNonHoldTx,
                'hold_transaction' => $createdHoldTx,
                'computed' => [
                    'balance' => $balance,
                    'pendingNonHold' => $pendingNonHold,
                    'processingNonHold' => $processingNonHold,
                    'existingHoldPending' => $existingHoldPending,
                    'newAmount' => $newAmount,
                    'totalForHold' => $total,
                    'holdTarget' => $holdTarget,
                    'currentHold' => $currentHold,
                    'nonHoldTarget' => $nonHoldTarget,
                    'nonHoldToCreate' => $nonHoldToCreate,
                ],
            ];
        });
    }
}


