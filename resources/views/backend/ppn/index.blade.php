@extends('backend.layout.main')

@section('content')
<div class="container-fluid">
    @if(session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    @if(session('ppn_resp'))
        @php
            $ppn = session('ppn_resp');
            $pl = $ppn['payLoad'] ?? [];
            $product = $pl['product'] ?? [];
            $gift = $pl['giftCardDetail'] ?? [];
        @endphp
        <!-- Gift Card Result Modal -->
        <div id="ppn-giftcard-modal" tabindex="-1" role="dialog" aria-labelledby="ppnGiftcardLabel" aria-hidden="true" class="modal fade text-left">
            <div role="document" class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 id="ppnGiftcardLabel" class="modal-title">Gift Card Purchase Details</h5>
                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">Transaction ID</div>
                                <div class="font-weight-bold">{{ $pl['transactionId'] ?? '-' }}</div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">Transaction Date</div>
                                <div class="font-weight-bold">{{ $pl['transactionDate'] ?? '-' }}</div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">Gift Card Amount (Face Value)</div>
                                <div class="font-weight-bold">{{ $pl['faceValue'] ?? ($product['faceValue'] ?? '-') }}</div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">SKU ID</div>
                                <div class="font-weight-bold">{{ $product['skuId'] ?? '-' }}</div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="text-muted small">Product Name</div>
                                <div class="font-weight-bold">{{ $product['productName'] ?? '-' }}</div>
                            </div>
                        </div>

                        <hr>
                        <h6 class="mb-3">Gift Card Details</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">Card Number</div>
                                <div class="font-weight-bold">{{ $gift['cardNumber'] ?? '-' }}</div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">PIN</div>
                                <div class="font-weight-bold">{{ $gift['pin'] ?? '-' }}</div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="text-muted small">Expiration Date</div>
                                <div class="font-weight-bold">{{ $gift['expirationDate'] ?? '-' }}</div>
                            </div>
                            <div class="col-md-12 mb-2">
                                <div class="text-muted small">Certificate Link</div>
                                @if(!empty($gift['certificateLink']))
                                    <a href="{{ $gift['certificateLink'] }}" target="_blank">{{ $gift['certificateLink'] }}</a>
                                @else
                                    <div class="font-weight-bold">-</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Gift Card SKUs</strong>
            <span class="text-muted small">Select a SKU below to purchase</span>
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

    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Mobile Topup Products</strong>
            <span class="text-muted small">Category: RTR (categoryId=2)</span>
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
                            <th>Buy</th>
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
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#skus-{{ $p['productId'] }}" aria-expanded="false" aria-controls="skus-{{ $p['productId'] }}">View SKUs</button>
                                </td>
                            </tr>
                            <tr class="collapse" id="skus-{{ $p['productId'] }}">
                                <td colspan="5" class="bg-light">
                                    @php
                                        // We reuse the already fetched catalog SKUs list passed indirectly; for brevity, make a lazy client-side call ideally
                                    @endphp
                                    <form method="POST" action="{{ route('ppn.topup.submit') }}" class="form-inline mb-2">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $p['productId'] ?? '' }}">
                                        <input type="number" step="1" min="1" name="skuId" class="form-control form-control-sm mr-2" placeholder="SKU ID" required>
                                        <input type="text" name="mobile" class="form-control form-control-sm mr-2" placeholder="Mobile (intl format)" required>
                                        <input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mr-2" placeholder="Amount" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Topup with SKU</button>
                                        <span class="small text-muted ml-2">Tip: Use the product SKUs endpoint to see min/max and codes.</span>
                                    </form>
                                    <div class="small text-muted">Use the Products row to identify Product ID, then fetch SKUs by product in the system.</div>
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
</div>
@endsection

@push('scripts')
<script>
(function(){
    $(document).ready(function(){
        var hasModal = {{ session('ppn_resp') ? 'true' : 'false' }};
        if(hasModal){
            $('#ppn-giftcard-modal').modal('show');
        }
    });
})();
</script>
@endpush


