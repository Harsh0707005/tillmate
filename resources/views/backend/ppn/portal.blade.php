@extends('backend.layout.main')

@section('title', 'PPN Portal - Transaction History')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fa fa-credit-card"></i> PPN Portal - Transaction History
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Transactions</span>
                                    <span class="info-box-number">{{ $stats['total_transactions'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Amount</span>
                                    <span class="info-box-number">${{ number_format($stats['total_amount'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="info-box">
                                <div class="info-box-content">
                                    <span class="info-box-text">Gift Cards</span>
                                    <span class="info-box-number">{{ $stats['gift_cards'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="info-box">
                                <div class="info-box-content">
                                    <span class="info-box-text">Topups</span>
                                    <span class="info-box-number">{{ $stats['topups'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="info-box">
                                <div class="info-box-content">
                                    <span class="info-box-text">SIMs</span>
                                    <span class="info-box-number">{{ $stats['sims'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('ppn.portal') }}" class="form-inline">
                                <div class="form-group mr-3">
                                    <label for="type" class="mr-2">Type:</label>
                                    <select name="type" id="type" class="form-control">
                                        <option value="all" {{ $type == 'all' ? 'selected' : '' }}>All Types</option>
                                        <option value="Gift Card" {{ $type == 'Gift Card' ? 'selected' : '' }}>Gift Cards</option>
                                        <option value="Mobile Topup" {{ $type == 'Mobile Topup' ? 'selected' : '' }}>Mobile Topups</option>
                                        <option value="SIM" {{ $type == 'SIM' ? 'selected' : '' }}>SIMs</option>
                                    </select>
                                </div>
                                <div class="form-group mr-3">
                                    <label for="status" class="mr-2">Status:</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Status</option>
                                        <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="failed" {{ $status == 'failed' ? 'selected' : '' }}>Failed</option>
                                        <option value="refunded" {{ $status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                    </select>
                                </div>
                                <div class="form-group mr-3">
                                    <label for="search" class="mr-2">Search:</label>
                                    <input type="text" name="search" id="search" class="form-control" 
                                           placeholder="Product name, code, or transaction ID" 
                                           value="{{ $search }}">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                                <a href="{{ route('ppn.portal') }}" class="btn btn-secondary ml-2">
                                    <i class="fa fa-refresh"></i> Clear
                                </a>
                            </form>
                        </div>
                    </div>

                    <!-- Transactions Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Type</th>
                                    <th>Product</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr>
                                    <td>
                                        <code>{{ $transaction->transaction_id }}</code>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $transaction->ppn_type == 'Gift Card' ? 'warning' : ($transaction->ppn_type == 'Mobile Topup' ? 'primary' : 'secondary') }}">
                                            {{ $transaction->ppn_type }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong>{{ $transaction->product_name }}</strong><br>
                                        <small class="text-muted">{{ $transaction->product_code }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $transaction->formatted_amount }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $transaction->status == 'completed' ? 'success' : ($transaction->status == 'pending' ? 'warning' : ($transaction->status == 'failed' ? 'danger' : 'info')) }}">
                                            {{ ucfirst($transaction->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $transaction->created_at->format('M d, Y H:i') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('ppn.portal.show', $transaction->id) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fa fa-eye"></i> View Details
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="py-4">
                                            <i class="fa fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5>No PPN transactions found</h5>
                                            <p class="text-muted">You haven't made any PPN purchases yet.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($transactions->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $transactions->appends(request()->query())->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-submit form on filter change
    $('#type, #status').change(function() {
        $(this).closest('form').submit();
    });
});
</script>
@endpush
