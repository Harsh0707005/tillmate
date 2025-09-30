@extends('backend.layout.main')

@section('content')
<div class="container-fluid">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Gift Card SKUs</strong>
            <a href="{{ route('ppn.topups') }}" class="btn btn-sm btn-outline-secondary">Go to Mobile Topups</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Name</th>
                            <th>Country</th>
                            <th>Operator</th>
                            <th>Min</th>
                            <th>Max</th>
                            <th>Currency</th>
                            <th>Buy</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($skus ?? []) as $item)
                            <tr>
                                <td>{{ $item['skuId'] ?? '-' }}</td>
                                <td>{{ $item['skuName'] ?? '-' }}</td>
                                <td>{{ $item['countryCode'] ?? '-' }}</td>
                                <td>{{ $item['operatorName'] ?? '-' }}</td>
                                <td>{{ data_get($item, 'min.faceValue', '-') }}</td>
                                <td>{{ data_get($item, 'max.faceValue', '-') }}</td>
                                <td>{{ data_get($item, 'min.faceValueCurrency', data_get($item, 'max.faceValueCurrency', '-')) }}</td>
                                <td>
                                    @php
                                        $minVal = (float) data_get($item, 'min.faceValue');
                                        $maxVal = (float) data_get($item, 'max.faceValue');
                                        $curr = data_get($item, 'min.faceValueCurrency', data_get($item, 'max.faceValueCurrency', ''));
                                        $fixed = ($minVal > 0 && abs($minVal - $maxVal) < 0.00001);
                                    @endphp
                                    <form method="POST" action="{{ route('ppn.giftcard') }}" class="form-inline">
                                        @csrf
                                        <input type="hidden" name="skuId" value="{{ $item['skuId'] ?? '' }}">
                                        @if($fixed)
                                            <input type="hidden" name="amount" value="{{ number_format($minVal, 2, '.', '') }}">
                                            <span class="mr-2 small text-muted">Fixed: {{ number_format($minVal, 2) }} {{ $curr }}</span>
                                        @else
                                            <input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mr-2" placeholder="Amount" required>
                                            <span class="mr-2 small text-muted">Min {{ number_format($minVal, 2) }} {{ $curr }} • Max {{ number_format($maxVal, 2) }} {{ $curr }}</span>
                                        @endif
                                        <input type="email" name="recipient" class="form-control form-control-sm mr-2" placeholder="Recipient (email)" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Purchase</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted p-4">No SKUs found.</td>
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


