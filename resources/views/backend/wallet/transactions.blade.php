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

<div class="container-fluid">
    <div class="wallet-transactions-page">
        <!-- Breadcrumbs -->
        <div class="breadcrumb-section">
            <a href="{{ route('wallet.index') }}">MENU</a>
            <span>></span>
            <a href="{{ route('wallet.index') }}">DIGITAL WALLET</a>
            <span>></span>
            <span class="active">WALLET TRANSACTIONS</span>
        </div>
        
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title-section">
                <i class="dripicons-wallet" style="font-size: 20px;"></i>
                <h1 class="page-title">Wallet Transactions</h1>
            </div>
            <button class="add-balance-btn" onclick="window.location.href='{{ route('wallet.index') }}'">
                <i class="dripicons-plus"></i> Add Balance
            </button>
        </div>
        
        <!-- Summary Card -->
        <div class="summary-card">
            <div class="summary-header">
                <p class="summary-title">{{ $totalTransactions }} transactions</p>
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
                    <p class="status-card-label">Pending</p>
                </div>
                <div class="status-card {{ $status == 'processing' ? 'active' : '' }}" onclick="window.location.href='{{ route('wallet.transactions', ['status' => 'processing']) }}'">
                    <p class="status-card-title">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) abs($processingAmount), 2) }}</p>
                    <p class="status-card-amount">{{ $processingCount }}</p>
                    <p class="status-card-label">Processing</p>
                </div>
                <div class="status-card {{ $status == 'completed' ? 'active' : '' }}" onclick="window.location.href='{{ route('wallet.transactions', ['status' => 'completed']) }}'">
                    <p class="status-card-title">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) abs($completedAmount), 2) }}</p>
                    <p class="status-card-amount">{{ $completedCount }}</p>
                    <p class="status-card-label">Completed</p>
                </div>
            </div>
        </div>
        
        <!-- Table Section -->
        <div class="table-section">
            <div class="table-header">
                <h3 class="table-title">Transactions</h3>
                <div class="search-filter-section" style="position: relative;">
                    <form method="GET" action="{{ route('wallet.transactions') }}" style="display: flex; gap: 12px; align-items: center;">
                        <input type="text" name="search" class="search-input" placeholder="Search data" value="{{ $search }}" onkeypress="if(event.key === 'Enter') this.form.submit();">
                        @if($status)
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <div style="position: relative;">
                            <button type="button" class="filter-btn" onclick="toggleFilter()">
                                <i class="dripicons-filter"></i> Filter
                            </button>
                            <div id="status-filter" style="display: none; position: absolute; top: 100%; right: 0; margin-top: 8px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1); min-width: 180px;">
                                <label style="display: block; margin-bottom: 8px; font-size: 12px; font-weight: 600; color: #6b7280;">Status</label>
                                <select name="status" id="status-select" style="width: 100%; height: 32px; padding: 0 8px; border: 1px solid #e5e7eb; border-radius: 6px; margin-bottom: 8px;">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                <div style="display: flex; gap: 8px;">
                                    <button type="submit" style="flex: 1; padding: 8px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">Apply</button>
                                    <button type="button" onclick="clearFilter()" style="flex: 1; padding: 8px; background: #f3f4f6; color: #000; border: 1px solid #e5e7eb; border-radius: 6px; cursor: pointer; font-size: 14px;">Clear</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <button class="export-btn" onclick="exportToCSV()">
                        <i class="dripicons-download"></i> Export CSV
                    </button>
                </div>
            </div>
            
            <table class="transactions-table">
                <thead>
                    <tr>
                        <th>
                            Order ID
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Date
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Amount
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Status
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Currency
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Batch
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->reference ?? '#ORD-' . $transaction->id }}</td>
                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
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
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                        <td>{{ $transaction->currency }}</td>
                        <td>
                            @if(isset($transaction->meta['batch_id']))
                                Batch #{{ $transaction->meta['batch_id'] }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #6b7280;">
                            No transactions found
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
                            <span style="font-size: 14px; color: #6b7280;">Rows per page:</span>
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
@endsection

