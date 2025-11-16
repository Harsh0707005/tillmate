@extends('landlord.layout.main')

@section('content')
<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">Marketplace Orders</h4>
            <p class="text-muted mb-0">Wholesale orders placed by merchants</p>
        </div>
    </div>

    @if(session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('superadmin.marketplace.orders.index') }}">
                <div class="form-row">
                    <div class="col-md-3 mb-2">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by ID, product, notes..."
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <select name="status" class="form-control">
                            <option value="">All Statuses</option>
                            @foreach($statusOptions as $opt)
                                <option value="{{ $opt }}" {{ $status === $opt ? 'selected' : '' }}>
                                    {{ $opt }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> Filter
                        </button>
                        <a href="{{ route('superadmin.marketplace.orders.index') }}" class="btn btn-light">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Tenant</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>
                                @if($order->product)
                                    <div class="d-flex align-items-center">
                                        @if($order->product->image)
                                            <img src="{{ $order->product->image }}"
                                                 alt="{{ $order->product->name }}"
                                                 style="width:40px;height:40px;object-fit:cover;border-radius:4px;margin-right:8px;">
                                        @endif
                                        <div>
                                            <div>{{ $order->product->name }}</div>
                                            <small class="text-muted">
                                                {{ optional($order->product->category)->name }} /
                                                {{ optional($order->product->subcategory)->name }}
                                            </small>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($order->tenant_id && isset($tenants[$order->tenant_id]))
                                    {{ $tenants[$order->tenant_id] }}
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>{{ $order->quantity }}</td>
                            <td>{{ number_format($order->unit_price, 2) }}</td>
                            <td>{{ number_format($order->total_price, 2) }}</td>
                            <td>
                                <span class="badge badge-secondary">{{ $order->status }}</span>
                            </td>
                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td style="max-width: 200px;">
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($order->notes, 60) }}</small>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('superadmin.marketplace.orders.update-status', $order->id) }}" class="form-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="filter_status" value="{{ $status }}">
                                    <select name="status" class="form-control form-control-sm mr-1">
                                        @foreach($statusOptions as $opt)
                                            <option value="{{ $opt }}" {{ $order->status === $opt ? 'selected' : '' }}>
                                                {{ $opt }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted p-4">
                                No orders found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($orders->hasPages())
        <div class="card-footer">
            {{ $orders->appends(['status' => $status, 'search' => $search])->links() }}
        </div>
        @endif
    </div>
</div>
@endsection


