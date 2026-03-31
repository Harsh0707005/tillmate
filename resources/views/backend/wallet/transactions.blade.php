@extends('backend.layout.main')

@section('content')
<style>
    .wallet-transactions-page {
        background: #fff;
        border-radius: 12px;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .breadcrumb-section {
        background: #f3f4f6;
        padding: 6px 20px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .breadcrumb-section a {
        color: #6a7282;
        text-decoration: none;
        font-weight: 500;
    }
    
    .breadcrumb-section .active {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 6px 8px;
        color: #000000;
        font-weight: 500;
    }
    
    .page-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    
    .page-title-section {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
    }
    
    .page-title {
        font-weight: 600;
        font-size: 28px;
        line-height: 1.2;
        color: #000000;
        margin: 0;
    }
    
    .add-balance-btn {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .add-balance-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }
    
    .summary-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        margin: 20px;
    }
    
    .summary-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .summary-title {
        font-size: 14px;
        color: #6b7280;
        margin: 0;
    }
    
    .summary-amount {
        font-size: 24px;
        font-weight: 600;
        color: #000;
        margin: 0;
    }
    
    .progress-bar-container {
        height: 16px;
        background: #f3f4f6;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        margin-bottom: 12px;
    }
    
    .progress-segment {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .progress-segment.pending {
        background: #f97316;
    }
    
    .progress-segment.processing {
        background: #3b82f6;
    }
    
    .progress-segment.completed {
        background: #10b981;
    }
    
    .status-cards {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }
    
    .status-card {
        flex: 1;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
        text-align: center;
        position: relative;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .status-card:hover {
        background: #f9fafb;
    }
    
    .status-card.active {
        border-bottom: 2px solid #2563eb;
    }
    
    .status-card-title {
        font-size: 14px;
        color: #6b7280;
        margin: 0 0 4px 0;
    }
    
    .status-card-amount {
        font-size: 18px;
        font-weight: 600;
        color: #000;
        margin: 0;
    }
    
    .status-card-label {
        font-size: 12px;
        color: #6b7280;
        margin: 4px 0 0 0;
    }
    
    .table-section {
        padding: 20px;
    }
    
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    
    .table-title {
        font-size: 16px;
        font-weight: 600;
        color: #000;
        margin: 0;
    }
    
    .search-filter-section {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    
    .search-input {
        width: 200px;
        height: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0 16px;
        font-size: 14px;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #2563eb;
    }
    
    .filter-btn {
        height: 40px;
        padding: 0 16px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
        color: #000;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .filter-btn:hover {
        background: #f9fafb;
    }
    
    .export-btn {
        height: 40px;
        padding: 0 16px;
        border: none;
        border-radius: 8px;
        background: #2563eb;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .export-btn:hover {
        background: #1d4ed8;
    }
    
    .transactions-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .transactions-table thead {
        background: #f9fafb;
    }
    
    .transactions-table th {
        padding: 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .transactions-table td {
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        color: #000;
    }
    
    .transactions-table tbody tr:hover {
        background: #f9fafb;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-badge.processing {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-badge.completed {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-badge.paid {
        background: #d1fae5;
        color: #065f46;
    }
    
    .pagination-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-top: 1px solid #e5e7eb;
    }
    
    .pagination-info {
        font-size: 14px;
        color: #6b7280;
    }
    
    .pagination-controls {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    
    .pagination-btn {
        width: 32px;
        height: 32px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        background: #fff;
        color: #000;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .pagination-btn:hover:not(:disabled) {
        background: #f9fafb;
    }
    
    .pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .pagination-btn.active {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }
    
    .rows-per-page {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .rows-per-page select {
        height: 32px;
        padding: 0 12px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        font-size: 14px;
    }
</style>

<!-- Breadcrumbs - Full Width -->
<div class="breadcrumb-section" style="width: 100%; margin: 0; margin-top: 0;">
    <a href="{{ url('/dashboard') }}">{{ __('custom.Core Modules') }}</a>
    <span style="color: #6a7282;">›</span>
    <a href="{{ route('wallet.index') }}">{{ __('custom.Digital Wallet') }}</a>
    <span style="color: #6a7282;">›</span>
    <span class="active">{{ __('custom.Wallet Transactions') }}</span>
</div>

<div class="container-fluid">
    <div class="wallet-transactions-page">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title-section">
                <i class="dripicons-wallet" style="font-size: 20px;"></i>
                <h1 class="page-title">{{ __('custom.Wallet Transactions') }}</h1>
            </div>
            <button class="add-balance-btn" id="btn-add-to-wallet">
                <i class="dripicons-plus"></i> {{ __('custom.Add Balance') }}
            </button>
        </div>
        
        <!-- Summary Card -->
        <div class="summary-card">
            <div class="summary-header">
                <p class="summary-title">{{ $totalTransactions }} {{ __('custom.Transactions') }}</p>
                <h2 class="summary-amount">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) abs($totalAmount), 2) }}</h2>
            </div>
            
            <div class="progress-bar-container">
                @php
                    $total = abs($pendingAmount) + abs($processingAmount) + abs($completedAmount);
                    $pendingPercent = $total > 0 ? (abs($pendingAmount) / $total) * 100 : 0;
                    $processingPercent = $total > 0 ? (abs($processingAmount) / $total) * 100 : 0;
                    $completedPercent = $total > 0 ? (abs($completedAmount) / $total) * 100 : 0;
                @endphp
                @if($pendingPercent > 0)
                <div class="progress-segment pending" style="width: {{ $pendingPercent }}%"></div>
                @endif
                @if($processingPercent > 0)
                <div class="progress-segment processing" style="width: {{ $processingPercent }}%"></div>
                @endif
                @if($completedPercent > 0)
                <div class="progress-segment completed" style="width: {{ $completedPercent }}%"></div>
                @endif
            </div>
            
            <div class="status-cards">
                <div class="status-card {{ $status == 'pending' ? 'active' : '' }}" onclick="window.location.href='{{ route('wallet.transactions', ['status' => 'pending']) }}'">
                    <p class="status-card-title">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) abs($pendingAmount), 2) }}</p>
                    <p class="status-card-amount">{{ $pendingCount }}</p>
                    <p class="status-card-label">{{ __('db.Pending') }}</p>
                </div>
                <div class="status-card {{ $status == 'processing' ? 'active' : '' }}" onclick="window.location.href='{{ route('wallet.transactions', ['status' => 'processing']) }}'">
                    <p class="status-card-title">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) abs($processingAmount), 2) }}</p>
                    <p class="status-card-amount">{{ $processingCount }}</p>
                    <p class="status-card-label">{{ __('db.Processing') }}</p>
                </div>
                <div class="status-card {{ $status == 'completed' ? 'active' : '' }}" onclick="window.location.href='{{ route('wallet.transactions', ['status' => 'completed']) }}'">
                    <p class="status-card-title">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) abs($completedAmount), 2) }}</p>
                    <p class="status-card-amount">{{ $completedCount }}</p>
                    <p class="status-card-label">{{ __('custom.Completed') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Table Section -->
        <div class="table-section">
            <div class="table-header">
                <h3 class="table-title">{{ __('custom.Transactions') }}</h3>
                <div class="search-filter-section" style="position: relative;">
                    <form method="GET" action="{{ route('wallet.transactions') }}" style="display: flex; gap: 12px; align-items: center;">
                        <input type="text" name="search" class="search-input" placeholder="{{ __('custom.Search data') }}" value="{{ $search }}" onkeypress="if(event.key === 'Enter') this.form.submit();">
                        @if($status)
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <div style="position: relative;">
                            <button type="button" class="filter-btn" onclick="toggleFilter()">
                                <i class="dripicons-filter"></i> {{ __('custom.Filter') }}
                            </button>
                            <div id="status-filter" style="display: none; position: absolute; top: 100%; right: 0; margin-top: 8px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1); min-width: 180px;">
                                <label style="display: block; margin-bottom: 8px; font-size: 12px; font-weight: 600; color: #6b7280;">{{ __('db.Status') }}</label>
                                <select name="status" id="status-select" style="width: 100%; height: 32px; padding: 0 8px; border: 1px solid #e5e7eb; border-radius: 6px; margin-bottom: 8px;">
                                    <option value="">{{ __('custom.All Status') }}</option>
                                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>{{ __('db.Pending') }}</option>
                                    <option value="processing" {{ $status == 'processing' ? 'selected' : '' }}>{{ __('db.Processing') }}</option>
                                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>{{ __('custom.Completed') }}</option>
                                </select>
                                <div style="display: flex; gap: 8px;">
                                    <button type="submit" style="flex: 1; padding: 8px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">{{ __('custom.Apply') }}</button>
                                    <button type="button" onclick="clearFilter()" style="flex: 1; padding: 8px; background: #f3f4f6; color: #000; border: 1px solid #e5e7eb; border-radius: 6px; cursor: pointer; font-size: 14px;">{{ __('db.Clear') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <button class="export-btn" onclick="exportToCSV()">
                        <i class="dripicons-download"></i> {{ __('custom.Export CSV') }}
                    </button>
                </div>
            </div>
            
            <table class="transactions-table">
                <thead>
                    <tr>
                        <th>
                            {{ __('custom.Order ID') }}
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            {{ __('db.date') }}
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            {{ __('custom.Product/Item') }}
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            {{ __('db.Amount') }}
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            {{ __('db.Status') }}
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            {{ __('db.Currency') }}
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            {{ __('custom.Batch') }}
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->reference ?? '#ORD-' . $transaction->id }}</td>
                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if(isset($transaction->ppn_details) && $transaction->ppn_details)
                                <div style="font-weight: 500;">{{ $transaction->ppn_details->product_name }}</div>
                                <div style="font-size: 12px; color: #6b7280;">
                                    {{ $transaction->ppn_details->ppn_type }}
                                    @if($transaction->ppn_details->product_code)
                                        &middot; {{ $transaction->ppn_details->product_code }}
                                    @endif
                                </div>
                            @else
                                <div style="font-weight: 500;">{{ $transaction->description ?? __('custom.Wallet Top-up') }}</div>
                                @if($transaction->type)
                                    <div style="font-size: 12px; color: #6b7280;">{{ ucfirst($transaction->type) }}</div>
                                @endif
                            @endif
                        </td>
                        <td>{{ $transaction->currency }} {{ number_format((float) abs($transaction->amount), 2) }}</td>
                        <td>
                            <span class="status-badge {{ strtolower($transaction->status) }}">
                                @if($transaction->status == 'completed')
                                    <i class="dripicons-checkmark"></i>
                                @elseif($transaction->status == 'pending')
                                    <i class="dripicons-clock"></i>
                                @elseif($transaction->status == 'processing')
                                    <i class="dripicons-media-play"></i>
                                @endif
                                {{ $transaction->status == 'completed' ? __('custom.Completed') : ($transaction->status == 'pending' ? __('db.Pending') : ($transaction->status == 'processing' ? __('db.Processing') : ucfirst($transaction->status))) }}
                            </span>
                        </td>
                        <td>{{ $transaction->currency }}</td>
                        <td>
                            @if(isset($transaction->meta['batch_id']))
                                {{ __('custom.Batch') }} #{{ $transaction->meta['batch_id'] }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #6b7280;">
                            {{ __('custom.No transactions found') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div class="pagination-section">
                <div class="pagination-info">
                    Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} entries
                </div>
                <div class="pagination-controls">
                    <div style="display: flex; gap: 8px; align-items: center;">
                        @if($transactions->onFirstPage())
                            <button class="pagination-btn" disabled>
                                <i class="dripicons-chevron-left"></i>
                            </button>
                        @else
                            <a href="{{ $transactions->previousPageUrl() }}" class="pagination-btn">
                                <i class="dripicons-chevron-left"></i>
                            </a>
                        @endif
                        
                        @foreach($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
                            @if($page == $transactions->currentPage())
                                <span class="pagination-btn active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="pagination-btn">{{ $page }}</a>
                            @endif
                        @endforeach
                        
                        @if($transactions->hasMorePages())
                            <a href="{{ $transactions->nextPageUrl() }}" class="pagination-btn">
                                <i class="dripicons-chevron-right"></i>
                            </a>
                        @else
                            <button class="pagination-btn" disabled>
                                <i class="dripicons-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                    <div class="rows-per-page">
                        <form method="GET" action="{{ route('wallet.transactions') }}" style="display: flex; align-items: center; gap: 8px;">
                            @if($search)
                                <input type="hidden" name="search" value="{{ $search }}">
                            @endif
                            @if($status)
                                <input type="hidden" name="status" value="{{ $status }}">
                            @endif
                            <span style="font-size: 14px; color: #6b7280;">{{ __('custom.Rows per page:') }}</span>
                            <select name="per_page" onchange="this.form.submit()" style="height: 32px; padding: 0 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 14px;">
                                <option value="10" {{ $transactions->perPage() == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ $transactions->perPage() == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ $transactions->perPage() == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ $transactions->perPage() == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFilter() {
    const filter = document.getElementById('status-filter');
    filter.style.display = filter.style.display === 'block' ? 'none' : 'block';
}

function clearFilter() {
    document.getElementById('status-select').value = '';
    const form = document.getElementById('status-select').closest('form');
    const searchInput = form.querySelector('input[name="search"]');
    const searchValue = searchInput ? searchInput.value : '';
    window.location.href = '{{ route("wallet.transactions") }}' + (searchValue ? '?search=' + encodeURIComponent(searchValue) : '');
}

// Close filter dropdown when clicking outside
document.addEventListener('click', function(event) {
    const filter = document.getElementById('status-filter');
    const filterBtn = event.target.closest('.filter-btn');
    if (!filter.contains(event.target) && !filterBtn) {
        filter.style.display = 'none';
    }
});

function exportToCSV() {
    // Get table data
    const table = document.querySelector('.transactions-table');
    const rows = table.querySelectorAll('tr');
    let csv = [];
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        cols.forEach(col => {
            let text = col.innerText.trim();
            // Remove status badge icons and keep only text
            text = text.replace(/\s+/g, ' ');
            rowData.push('"' + text + '"');
        });
        csv.push(rowData.join(','));
    });
    
    // Create CSV content
    const csvContent = csv.join('\n');
    
    // Create download link
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'wallet_transactions_' + new Date().toISOString().split('T')[0] + '.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<!-- Add to Wallet Modal -->
<div id="wallet-topup-modal" tabindex="-1" role="dialog" aria-labelledby="walletTopupLabel" aria-hidden="true" class="modal fade wallet-modal text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="walletTopupLabel" class="modal-title">{{ __('custom.Add Balance') }}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i class="dripicons-cross"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Info Banner -->
                <div class="modal-info-banner">
                    <p>Top-ups clear in 24–48 hours for digital products. Store Credit is available immediately for other Tillmate purchases.</p>
                </div>
                
                <!-- Amount Field -->
                <div class="modal-form-group">
                    <label for="wallet-topup-amount">Amount</label>
                    <input 
                        type="number" 
                        min="0.5" 
                        step="0.01" 
                        id="wallet-topup-amount" 
                        placeholder="Specify the amount you would like to add to your store credits"
                        autocomplete="off"
                    >
                    <small id="wallet-topup-error" class="modal-error d-none"></small>
                </div>
                
                <!-- Card Details (Hidden until amount is entered) -->
                <div id="stripe-card-container" class="d-none">
                    <!-- Card Number -->
                    <div class="modal-form-group">
                        <label for="card-number-element">Card Number</label>
                        <div class="stripe-input-wrapper" id="card-number-wrapper">
                            <div id="card-number-element" style="flex: 1;"></div>
                            <div id="card-brand-icon" class="card-brand-icon" style="display: none;"></div>
                        </div>
                        <small id="card-number-error" class="modal-error"></small>
                    </div>
                    
                    <!-- Card Owner Name -->
                    <div class="modal-form-group">
                        <label for="cardholder-name">Card Owner Name</label>
                        <input 
                            type="text" 
                            id="cardholder-name" 
                            placeholder="Card Owner Name"
                            autocomplete="cc-name"
                        >
                    </div>
                    
                    <!-- Expiry Date and CVV -->
                    <div class="modal-form-row">
                        <div class="modal-form-group">
                            <label for="card-expiry-element">Expiry Date</label>
                            <div class="stripe-input-wrapper">
                                <div id="card-expiry-element" style="flex: 1;"></div>
                            </div>
                            <small id="card-expiry-error" class="modal-error"></small>
                        </div>
                        <div class="modal-form-group">
                            <label for="card-cvc-element">CVV</label>
                            <div class="stripe-input-wrapper">
                                <div id="card-cvc-element" style="flex: 1;"></div>
                            </div>
                            <small id="card-cvc-error" class="modal-error"></small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-btn-cancel" data-dismiss="modal">Cancel</button>
                <button type="button" class="modal-btn-submit" id="btn-topup-start">{{ __('custom.Add Balance') }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Wallet Result Modal -->
<div id="wallet-alert-modal" tabindex="-1" role="dialog" aria-labelledby="walletAlertLabel" aria-hidden="true" class="modal fade wallet-alert-modal text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="walletAlertLabel" class="modal-title">Payment Status</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i class="dripicons-cross"></i>
                </button>
            </div>
            <div class="modal-body" id="wallet-alert-body">
                <!-- Content will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-btn-primary" data-dismiss="modal">Continue</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modal Styles */
    .wallet-modal .modal-dialog {
        max-width: 656px;
        margin: 1.75rem auto;
    }
    
    .wallet-modal .modal-content {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .wallet-modal .modal-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .wallet-modal .modal-title {
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        margin: 0;
        letter-spacing: -0.36px;
    }
    
    .wallet-modal .close {
        padding: 0;
        margin: 0;
        background: none;
        border: none;
        font-size: 20px;
        color: #030712;
        opacity: 1;
        cursor: pointer;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .wallet-modal .close:hover {
        opacity: 0.7;
    }
    
    .wallet-modal .modal-body {
        padding: 24px;
    }
    
    .wallet-modal .modal-footer {
        border-top: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        gap: 12px;
    }
    
    .modal-info-banner {
        background: #f3f3f3;
        border-radius: 4px;
        padding: 8px 12px;
        margin-bottom: 24px;
    }
    
    .modal-info-banner p {
        font-size: 14px;
        color: #434343;
        margin: 0;
        line-height: 1.5;
    }
    
    .modal-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 24px;
    }
    
    .modal-form-group label {
        font-size: 14px;
        font-weight: 500;
        color: #030712;
        line-height: 1.5;
    }
    
    .modal-form-group input,
    .modal-form-group .stripe-input-wrapper {
        height: 48px;
        padding: 8px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 16px;
        color: #030712;
        background: #fff;
        transition: border-color 0.2s;
    }
    
    .modal-form-group input:focus,
    .modal-form-group .stripe-input-wrapper:focus-within {
        outline: none;
        border-color: #2563eb;
    }
    
    .modal-form-group input::placeholder {
        color: #6a7282;
    }
    
    .modal-form-row {
        display: flex;
        gap: 16px;
    }
    
    .modal-form-row .modal-form-group {
        flex: 1;
        margin-bottom: 0;
    }
    
    .stripe-input-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .stripe-input-wrapper .StripeElement {
        flex: 1;
        height: 100%;
    }
    
    .card-brand-icon {
        width: 16.67px;
        height: 16.67px;
        flex-shrink: 0;
    }
    
    .modal-btn-cancel {
        flex: 1;
        height: 48px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        color: #030712;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
    }
    
    .modal-btn-cancel:hover {
        background: #f9fafb;
    }
    
    .modal-btn-submit {
        flex: 1;
        height: 48px;
        background: #2d71f8;
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05), 0px 0px 0px 2px #105AC9, 0px 0px 0px 1px #1F75F6;
    }
    
    .modal-btn-submit:hover:not(:disabled) {
        background: #2563eb;
    }
    
    .modal-btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .modal-error {
        color: #dc2626;
        font-size: 14px;
        margin-top: 4px;
    }
    
    /* Alert Modal Styles */
    .wallet-alert-modal .modal-dialog {
        max-width: 500px;
        margin: 1.75rem auto;
    }
    
    .wallet-alert-modal .modal-content {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .wallet-alert-modal .modal-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .wallet-alert-modal .modal-title {
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        margin: 0;
        letter-spacing: -0.36px;
    }
    
    .wallet-alert-modal .close {
        padding: 0;
        margin: 0;
        background: none;
        border: none;
        font-size: 20px;
        color: #030712;
        opacity: 1;
        cursor: pointer;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .wallet-alert-modal .close:hover {
        opacity: 0.7;
    }
    
    .wallet-alert-modal .modal-body {
        padding: 32px 24px;
        text-align: center;
    }
    
    .wallet-alert-modal .modal-footer {
        border-top: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        justify-content: center;
    }
    
    .alert-icon-container {
        width: 80px;
        height: 80px;
        margin: 0 auto 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .alert-icon-container.success {
        background: #d1fae5;
        color: #10b981;
    }
    
    .alert-icon-container.error {
        background: #fee2e2;
        color: #ef4444;
    }
    
    .alert-icon-container.warning {
        background: #fef3c7;
        color: #f59e0b;
    }
    
    .alert-icon-container i {
        font-size: 40px;
    }
    
    .alert-title {
        font-size: 20px;
        font-weight: 600;
        color: #030712;
        margin: 0 0 12px 0;
    }
    
    .alert-message {
        font-size: 16px;
        color: #6b7280;
        line-height: 1.5;
        margin: 0 0 16px 0;
    }
    
    .alert-reference {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px 16px;
        margin: 16px 0;
        display: inline-block;
    }
    
    .alert-reference-label {
        font-size: 12px;
        color: #6b7280;
        margin: 0 0 4px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .alert-reference-value {
        font-size: 14px;
        font-weight: 600;
        color: #030712;
        font-family: 'Courier New', monospace;
        margin: 0;
    }
    
    .alert-note {
        font-size: 14px;
        color: #6b7280;
        margin: 16px 0 0 0;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }
    
    .modal-btn-primary {
        min-width: 120px;
        height: 48px;
        background: #2d71f8;
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05), 0px 0px 0px 2px #105AC9, 0px 0px 0px 1px #1F75F6;
        padding: 0 24px;
    }
    
    .modal-btn-primary:hover:not(:disabled) {
        background: #2563eb;
    }
    
    .modal-btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
(function(){
    let stripe, elements, cardNumber, cardExpiry, cardCvc, clientSecret = null, currentTxRef;
    const publicKey = '{{ env("STRIPE_PUBLIC_KEY") }}';
    
    // Stripe Element styling to match design
    const stripeElementStyle = {
        base: {
            fontSize: '16px',
            color: '#030712',
            fontFamily: 'system-ui, -apple-system, sans-serif',
            '::placeholder': {
                color: '#6a7282',
            },
        },
        invalid: {
            color: '#dc2626',
        },
    };
    
    function initStripe(){
        if(!stripe){
            stripe = Stripe(publicKey);
            elements = stripe.elements();
            
            // Create separate elements for card number, expiry, and CVC
            cardNumber = elements.create('cardNumber', {
                style: stripeElementStyle,
                placeholder: '5105 1051 0510 5100'
            });
            cardNumber.mount('#card-number-element');
            
            cardExpiry = elements.create('cardExpiry', {
                style: stripeElementStyle,
                placeholder: 'MM/YY'
            });
            cardExpiry.mount('#card-expiry-element');
            
            cardCvc = elements.create('cardCvc', {
                style: stripeElementStyle,
                placeholder: '***'
            });
            cardCvc.mount('#card-cvc-element');
            
            // Handle card number changes to show card brand icon
            cardNumber.on('change', function(event) {
                const errorElement = document.getElementById('card-number-error');
                if (event.error) {
                    errorElement.textContent = event.error.message;
                    errorElement.style.display = 'block';
                } else {
                    errorElement.textContent = '';
                    errorElement.style.display = 'none';
                }
                
                // Show card brand icon if available
                if (event.brand) {
                    const iconElement = document.getElementById('card-brand-icon');
                    if (event.brand === 'visa' || event.brand === 'mastercard' || event.brand === 'amex') {
                        // You can add card brand icons here if needed
                        iconElement.style.display = 'block';
                    }
                }
            });
            
            cardExpiry.on('change', function(event) {
                const errorElement = document.getElementById('card-expiry-error');
                if (event.error) {
                    errorElement.textContent = event.error.message;
                    errorElement.style.display = 'block';
                } else {
                    errorElement.textContent = '';
                    errorElement.style.display = 'none';
                }
            });
            
            cardCvc.on('change', function(event) {
                const errorElement = document.getElementById('card-cvc-error');
                if (event.error) {
                    errorElement.textContent = event.error.message;
                    errorElement.style.display = 'block';
                } else {
                    errorElement.textContent = '';
                    errorElement.style.display = 'none';
                }
            });
        }
    }

    $(document).on('click', '#btn-add-to-wallet', function(e){
        e.preventDefault();
        // Reset form
        $('#wallet-topup-error').addClass('d-none').text('');
        $('#card-number-error').text('').hide();
        $('#card-expiry-error').text('').hide();
        $('#card-cvc-error').text('').hide();
        $('#stripe-card-container').addClass('d-none');
        $('#wallet-topup-amount').val('');
        $('#cardholder-name').val('');
        clientSecret = null;
        currentTxRef = null;
        
        // Unmount Stripe elements if they exist
        if (cardNumber) {
            try { cardNumber.unmount(); } catch(e) {}
            cardNumber = null;
        }
        if (cardExpiry) {
            try { cardExpiry.unmount(); } catch(e) {}
            cardExpiry = null;
        }
        if (cardCvc) {
            try { cardCvc.unmount(); } catch(e) {}
            cardCvc = null;
        }
        stripe = null;
        elements = null;
        
        $('#btn-topup-start').text(@json(__('custom.Add Balance'))).prop('disabled', false);
        $('#wallet-topup-modal').modal('show');
    });

    $(document).on('click', '#btn-topup-start', async function(){
        if(!clientSecret){
            // Step 1: Validate and create payment intent
            const amt = parseFloat($('#wallet-topup-amount').val());
            if(isNaN(amt) || amt < 0.5){
                $('#wallet-topup-error').removeClass('d-none').text('Please enter a valid amount (minimum 0.50).');
                return;
            }
            $(this).prop('disabled', true).text('Initializing...');
            try{
                const resp = await fetch(@json(route('wallet.createPaymentIntent')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    body: JSON.stringify({ amount: amt })
                });
                if(!resp.ok){ 
                    const errorData = await resp.json().catch(() => ({}));
                    throw new Error(errorData.message || 'Failed to create payment intent'); 
                }
                const data = await resp.json();
                clientSecret = data.client_secret;
                currentTxRef = data.reference;
                
                // Initialize Stripe and show card fields
                initStripe();
                $('#stripe-card-container').removeClass('d-none');
                $('#btn-topup-start').text(@json(__('custom.Add Balance')));
                
                // Scroll to card fields
                $('#stripe-card-container')[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }catch(err){
                $('#wallet-topup-error').removeClass('d-none').text('Error: ' + err.message);
            } finally {
                $(this).prop('disabled', false);
            }
            return;
        }
        
        // Step 2: Confirm payment with card details
        $(this).prop('disabled', true).text(@json(__('db.Processing')));
        await confirmCardPayment();
        $(this).prop('disabled', false).text(@json(__('custom.Add Balance')));
    });

    async function confirmCardPayment(){
        // Get cardholder name (optional but good for records)
        const cardholderName = $('#cardholder-name').val() || 'Cardholder';
        
        // Clear previous errors
        $('#card-number-error').text('').hide();
        $('#card-expiry-error').text('').hide();
        $('#card-cvc-error').text('').hide();
        
        try {
            const {paymentIntent, error} = await stripe.confirmCardPayment(clientSecret, {
                payment_method: {
                    card: cardNumber,
                    billing_details: {
                        name: cardholderName,
                    }
                }
            });
            
            if(error){
                // Show error in appropriate field
                if (error.type === 'card_error') {
                    $('#card-number-error').text(error.message).show();
                } else {
                    $('#wallet-topup-error').removeClass('d-none').text(error.message);
                }
                return;
            }
            
            if(paymentIntent && paymentIntent.status === 'succeeded'){
                $('#wallet-topup-modal').modal('hide');
                const successHtml = `
                    <div class="alert-icon-container success">
                        <i class="dripicons-checkmark"></i>
                    </div>
                    <h3 class="alert-title">{{ __('custom.Payment Successful!') }}</h3>
                    <p class="alert-message">{{ __('custom.Your payment has been processed successfully.') }}</p>
                    <div class="alert-reference">
                        <p class="alert-reference-label">{{ __('custom.Transaction Reference') }}</p>
                        <p class="alert-reference-value">${currentTxRef}</p>
                    </div>
                    <p class="alert-note">
                        <i class="dripicons-information" style="margin-right: 6px;"></i>
                        {{ __('custom.Your balance will be updated once the transaction is verified. This usually takes 24-48 hours for digital products.') }}
                    </p>
                `;
                $('#walletAlertLabel').text(@json(__('custom.Payment Successful')));
                $('#wallet-alert-body').html(successHtml);
                $('#wallet-alert-modal').modal('show');
                $('#wallet-alert-modal').on('hidden.bs.modal', function(){ 
                    window.location.reload(); 
                });
            }else{
                const errorHtml = `
                    <div class="alert-icon-container error">
                        <i class="dripicons-cross"></i>
                    </div>
                    <h3 class="alert-title">{{ __('custom.Payment Incomplete') }}</h3>
                    <p class="alert-message">{{ __('custom.Your payment could not be completed.') }}</p>
                    <div class="alert-reference">
                        <p class="alert-reference-label">{{ __('db.Status') }}</p>
                        <p class="alert-reference-value">${paymentIntent ? paymentIntent.status : @json(__('custom.Unknown'))}</p>
                    </div>
                    <p class="alert-note">
                        {{ __('custom.Please try again or contact support if the problem persists.') }}
                    </p>
                `;
                $('#walletAlertLabel').text(@json(__('custom.Payment Failed')));
                $('#wallet-alert-body').html(errorHtml);
                $('#wallet-alert-modal').modal('show');
            }
        } catch(err) {
            $('#wallet-topup-error').removeClass('d-none').text(@json(__('custom.Error processing payment:')) + ' ' + err.message);
        }
    }
    
    // Close modal on backdrop click
    $('#wallet-topup-modal').on('hidden.bs.modal', function() {
        // Clean up Stripe elements
        if (cardNumber) {
            try { cardNumber.unmount(); } catch(e) {}
            cardNumber = null;
        }
        if (cardExpiry) {
            try { cardExpiry.unmount(); } catch(e) {}
            cardExpiry = null;
        }
        if (cardCvc) {
            try { cardCvc.unmount(); } catch(e) {}
            cardCvc = null;
        }
        stripe = null;
        elements = null;
        clientSecret = null;
    });
})();
</script>
@endpush
@endsection
