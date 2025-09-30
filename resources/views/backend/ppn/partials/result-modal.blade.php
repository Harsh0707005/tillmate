@if(session('ppn_resp'))
    @php
        $ppn = session('ppn_resp');
        $pl = $ppn['payLoad'] ?? [];
        $product = $pl['product'] ?? [];
        $gift = $pl['giftCardDetail'] ?? [];
        $top = $pl['topupDetail'] ?? [];
        $sim = $pl['simInfo'] ?? [];
    @endphp
    <div id="ppn-result-modal" tabindex="-1" role="dialog" aria-labelledby="ppnResultLabel" aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="ppnResultLabel" class="modal-title">PPN Transaction Result</h5>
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
                            <div class="text-muted small">Amount (Face Value)</div>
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

                    @if(!empty($gift))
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
                                <a href="{{ $gift['certificateLink'] }}" target="_blank" class="btn btn-sm btn-outline-primary">View Certificate</a>
                            @else
                                <div class="font-weight-bold">-</div>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if(!empty($top))
                    <hr>
                    <h6 class="mb-3">Topup Details</h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="text-muted small">Local Currency Amount</div>
                            <div class="font-weight-bold">{{ $top['localCurrencyAmount'] ?? '-' }}</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="text-muted small">Destination Currency</div>
                            <div class="font-weight-bold">{{ $top['destinationCurrency'] ?? '-' }}</div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="text-muted small">Operator Transaction ID</div>
                            <div class="font-weight-bold">{{ $top['operatorTransactionId'] ?? '-' }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($sim))
                    <hr>
                    <h6 class="mb-3">SIM Details</h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="text-muted small">SIM Number</div>
                            <div class="font-weight-bold">{{ $sim['simNumber'] ?? '-' }}</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="text-muted small">Language</div>
                            <div class="font-weight-bold">{{ $sim['language'] ?? '-' }}</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="text-muted small">Zip Code</div>
                            <div class="font-weight-bold">{{ $sim['zipCode'] ?? '-' }}</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="text-muted small">Mobile Number</div>
                            <div class="font-weight-bold">{{ $sim['mobileNumber'] ?? '-' }}</div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
    (function(){
        $(document).ready(function(){
            $('#ppn-result-modal').modal('show');
        });
    })();
    </script>
    @endpush
@endif

