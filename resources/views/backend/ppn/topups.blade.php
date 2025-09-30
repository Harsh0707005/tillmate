@extends('backend.layout.main')

@section('content')
<div class="container-fluid">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Mobile Topup Products</strong>
            <a href="{{ route('ppn.giftcards') }}" class="btn btn-sm btn-outline-secondary">Go to Gift Cards</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Name</th>
                            <th>Country</th>
                            <th>Operator</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($products ?? []) as $p)
                            <tr>
                                <td>{{ $p['productId'] ?? '-' }}</td>
                                <td>{{ $p['productName'] ?? '-' }}</td>
                                <td>{{ $p['countryCode'] ?? '-' }}</td>
                                <td>{{ $p['operatorName'] ?? '-' }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#skus-{{ $p['productId'] }}" aria-expanded="false" aria-controls="skus-{{ $p['productId'] }}">Topup</button>
                                </td>
                            </tr>
                            <tr class="collapse" id="skus-{{ $p['productId'] }}">
                                <td colspan="5" class="bg-light">
                                    <form method="POST" action="{{ route('ppn.topup.submit') }}" class="form-inline">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $p['productId'] ?? '' }}">
                                        <input type="text" name="mobile" class="form-control form-control-sm mr-2" placeholder="Mobile with country code (no + or spaces)" required>
                                        <input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mr-2" placeholder="Amount" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Proceed</button>
                                        <span class="small text-muted ml-2">Note: Enter phone with country code, no + or spaces.</span>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-4">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')
</div>
@endsection


