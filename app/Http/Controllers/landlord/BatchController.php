<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use App\Models\landlord\Batch;
use App\Models\landlord\TillmateToPpnTransaction;
use App\Models\landlord\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BatchController extends Controller
{
    public function index()
    {
        $pendingBatches = Batch::on('saleprosaas_landlord')
            ->where('status', 'pending')
            ->with(['transactions' => function ($q) {
                $q->orderBy('id', 'desc');
            }])
            ->orderBy('id', 'asc')
            ->get();

        $processingBatches = Batch::on('saleprosaas_landlord')
            ->where('status', 'processing')
            ->with(['transactions' => function ($q) {
                $q->orderBy('id', 'desc');
            }])
            ->orderBy('id', 'asc')
            ->get();

        return view('landlord.batches.index', compact('pendingBatches', 'processingBatches'));
    }

    public function markProcessing(Request $request, int $batchId)
    {
        DB::connection('saleprosaas_landlord')->transaction(function () use ($batchId) {
            $batch = Batch::on('saleprosaas_landlord')->lockForUpdate()->findOrFail($batchId);
            if ($batch->status !== 'pending') {
                return;
            }
            $batch->status = 'processing';
            // Recalculate total from linked non-hold transactions (still pending)
            $recomputed = TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('batch_id', $batch->id)
                ->where('isHoldTransaction', false)
                ->where('status', 'pending')
                ->sum('amount');
            $batch->total = round((float) $recomputed, 2);
            $batch->save();

            TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('batch_id', $batch->id)
                ->whereIn('status', ['pending'])
                ->update(['status' => 'processing']);
        });

        return redirect()->route('superadmin.batches.index')->with('message', 'Batch moved to processing');
    }

    public function markCompleted(Request $request, int $batchId)
    {
        DB::connection('saleprosaas_landlord')->transaction(function () use ($batchId) {
            $batch = Batch::on('saleprosaas_landlord')->lockForUpdate()->findOrFail($batchId);
            if (!in_array($batch->status, ['processing', 'pending'])) {
                return;
            }

            // Fetch non-hold transactions in this batch that are not yet completed
            $transactions = TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('batch_id', $batch->id)
                ->where('isHoldTransaction', false)
                ->whereIn('status', ['pending', 'processing'])
                ->get();

            // Credit wallets grouped by wallet_id
            $amountsByWallet = [];
            foreach ($transactions as $tx) {
                $amountsByWallet[$tx->wallet_id] = ($amountsByWallet[$tx->wallet_id] ?? 0) + (float) $tx->amount;
            }

            if (!empty($amountsByWallet)) {
                $wallets = Wallet::on('saleprosaas_landlord')
                    ->whereIn('id', array_keys($amountsByWallet))
                    ->lockForUpdate()
                    ->get();

                foreach ($wallets as $wallet) {
                    $wallet->balance = ((float) $wallet->balance) + ($amountsByWallet[$wallet->id] ?? 0);
                    $wallet->save();
                }
            }

            // Mark all transactions in this batch as completed (non-hold only should be present)
            TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('batch_id', $batch->id)
                ->where('isHoldTransaction', false)
                ->whereIn('status', ['pending', 'processing'])
                ->update(['status' => 'completed']);

            // Recompute total to reflect completion (should become 0)
            $remaining = TillmateToPpnTransaction::on('saleprosaas_landlord')
                ->where('batch_id', $batch->id)
                ->where('isHoldTransaction', false)
                ->whereIn('status', ['pending', 'processing'])
                ->sum('amount');
            $batch->total = round((float) $remaining, 2);
            $batch->status = 'completed';
            $batch->save();
        });

        return redirect()->route('superadmin.batches.index')->with('message', 'Batch completed and wallets credited');
    }
}


