<div class="ppn-topups-content">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-header bg-light border-bottom">
            <strong class="text-dark">Mobile Topup Products</strong>
        </div>
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th style="padding: 12px 8px;">Product ID</th>
                            <th style="padding: 12px 8px;">Name</th>
                            <th style="padding: 12px 8px;">Country</th>
                            <th style="padding: 12px 8px;">Operator</th>
                            <th style="padding: 12px 8px;">Topup</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($products ?? []) as $p)
                            <tr style="height: 50px;">
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $p['productId'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;" class="small">{{ $p['productName'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $p['countryCode'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $p['operatorName'] ?? '-' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('ppn.topup.submit') }}" class="form-inline">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $p['productId'] ?? '' }}">
                                        <input type="text" name="mobile" class="form-control form-control-sm mr-1" placeholder="Mobile (no +)" required>
                                        <input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mr-1" placeholder="Amount" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Topup</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-3">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')
</div>


