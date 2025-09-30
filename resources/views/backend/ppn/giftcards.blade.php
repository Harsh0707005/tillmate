<div class="ppn-giftcards-content">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-header bg-light border-bottom">
            <strong class="text-dark">Gift Card SKUs</strong>
        </div>
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th style="padding: 12px 8px;">SKU</th>
                            <th style="padding: 12px 8px;">Name</th>
                            <th style="padding: 12px 8px;">Country</th>
                            <th style="padding: 12px 8px;">Operator</th>
                            <th style="padding: 12px 8px;">Min</th>
                            <th style="padding: 12px 8px;">Max</th>
                            <th style="padding: 12px 8px;">Currency</th>
                            <th style="padding: 12px 8px;">Buy</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($skus ?? []) as $item)
                            <tr style="height: 50px;">
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $item['skuId'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;" class="small">{{ $item['skuName'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $item['countryCode'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $item['operatorName'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ data_get($item, 'min.faceValue', '-') }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ data_get($item, 'max.faceValue', '-') }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ data_get($item, 'min.faceValueCurrency', data_get($item, 'max.faceValueCurrency', '-')) }}</td>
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
                                            <span class="badge badge-info mr-1">Fixed: {{ number_format($minVal, 2) }} {{ $curr }}</span>
                                        @else
                                            <input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mr-1" placeholder="Amount" required>
                                            <span class="badge badge-secondary mr-1">Min {{ number_format($minVal, 2) }} {{ $curr }} • Max {{ number_format($maxVal, 2) }} {{ $curr }}</span>
                                        @endif
                                        <input type="email" name="recipient" class="form-control form-control-sm mr-1" placeholder="Recipient email" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Buy</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted p-3">No SKUs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')
</div>


