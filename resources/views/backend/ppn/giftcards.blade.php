<div class="ppn-giftcards-content">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-header bg-light border-bottom d-flex align-items-center justify-content-between">
            <strong class="text-dark">Gift Card SKUs</strong>
            <div class="input-group input-group-sm" style="max-width: 340px;">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                </div>
                <input type="text" id="giftcard-search" class="form-control" placeholder="Search by name, operator, country or SKU">
            </div>
        </div>
        <div class="card-body p-3">
            <div class="text-muted mb-2" style="font-size:12px;">Type to search. Results will appear below.</div>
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
                    <tbody id="giftcards-tbody">
                        <tr class="no-results">
                            <td colspan="8" class="text-center text-muted p-3">Start typing to see results.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')

    <script>
    (function(){
        var GIFT_SKUS = @json($skus ?? []);

        function toStr(v){ return (v===undefined||v===null)?'':String(v); }
        function num(v){ var n = parseFloat(v); return isNaN(n)?0:n; }
        function fmt2(v){ return num(v).toFixed(2); }

        function renderGiftcards(items){
            var $tb = $('#giftcards-tbody');
            if(!items || !items.length){
                $tb.html('<tr class="no-results"><td colspan="8" class="text-center text-muted p-3">No SKUs found.</td></tr>');
                return;
            }
            var rows = items.map(function(it){
                var skuId = toStr(it.skuId);
                var skuName = toStr(it.skuName);
                var country = toStr(it.countryCode);
                var operator = toStr(it.operatorName);
                var minVal = (it.min && (it.min.faceValueInWalletCurrency??it.min.faceValue)) ?? 0;
                var maxVal = (it.max && (it.max.faceValueInWalletCurrency??it.max.faceValue)) ?? 0;
                var curr = (it.min && (it.min.faceValueCurrency)) || (it.max && (it.max.faceValueCurrency)) || '';
                var fixed = (num(minVal) > 0 && Math.abs(num(minVal) - num(maxVal)) < 0.00001);

                var buyHtml = ''+
                    '<form method="POST" action="{{ route('ppn.giftcard') }}" class="form-inline">'+
                        '@csrf'.replace('@csrf','<?php echo csrf_field(); ?>')+
                        '<input type="hidden" name="skuId" value="'+skuId+'">'+
                        (fixed
                          ? ('<input type="hidden" name="amount" value="'+fmt2(minVal)+'">'+
                             '<span class="badge badge-info mr-1">Fixed: '+fmt2(minVal)+' '+curr+'</span>')
                          : ('<input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mr-1" placeholder="Amount" required>'+
                             '<span class="badge badge-secondary mr-1">Min '+fmt2(minVal)+' '+curr+' • Max '+fmt2(maxVal)+' '+curr+'</span>')
                        )+
                        '<input type="email" name="recipient" class="form-control form-control-sm mr-1" placeholder="Recipient email" required>'+
                        '<button type="submit" class="btn btn-sm btn-primary">Buy</button>'+
                    '</form>';

                return '<tr style="height:50px;">'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+skuId+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;" class="small">'+$('<div>').text(skuName).html()+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+country+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+operator+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+fmt2(minVal)+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+fmt2(maxVal)+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+curr+'</td>'
                    + '<td>'+buyHtml+'</td>'
                    + '</tr>';
            }).join('');
            $tb.html(rows);
        }

        function doFilter(q){
            q = (q||'').toLowerCase();
            if(!q){
                $('#giftcards-tbody').html('<tr class="no-results"><td colspan="8" class="text-center text-muted p-3">Start typing to see results.</td></tr>');
                return;
            }
            var filtered = GIFT_SKUS.filter(function(it){
                var skuId = toStr(it.skuId);
                var name = toStr(it.skuName).toLowerCase();
                var op = toStr(it.operatorName).toLowerCase();
                var country = toStr(it.countryCode).toLowerCase();
                return skuId.indexOf(q) !== -1 || name.indexOf(q) !== -1 || op.indexOf(q) !== -1 || country.indexOf(q) !== -1;
            });
            renderGiftcards(filtered);
        }

        var debounceTimer=null;
        $(document).on('input', '#giftcard-search', function(){
            var val = this.value;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function(){ doFilter(val); }, 200);
        });
    })();
    </script>
</div>


