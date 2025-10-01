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
            <div id="giftcards-grid" class="row"></div>
            <div id="giftcards-empty" class="text-center text-muted p-3">Start typing to see results.</div>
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
            var $grid = $('#giftcards-grid');
            var $empty = $('#giftcards-empty');
            if(!items || !items.length){
                $grid.html('');
                $empty.text('No SKUs found.').show();
                return;
            }
            $empty.hide();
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
                    '<form method="POST" action="{{ route('ppn.giftcard') }}" class="d-flex flex-column w-100" style="width:100%;">'+
                        '@csrf'.replace('@csrf','<?php echo csrf_field(); ?>')+
                        '<input type="hidden" name="skuId" value="'+skuId+'">'+
                        (fixed
                          ? ('<input type="hidden" name="amount" value="'+fmt2(minVal)+'">'+
                             '<span class="badge badge-info mb-2">Fixed: '+fmt2(minVal)+' '+curr+'</span>')
                          : ('<input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mb-2 w-100" placeholder="Amount" required>'+
                             '<span class="badge badge-secondary mb-2">Min '+fmt2(minVal)+' '+curr+' • Max '+fmt2(maxVal)+' '+curr+'</span>')
                        )+
                        '<input type="email" name="recipient" class="form-control form-control-sm mb-2 w-100" placeholder="Recipient email" required>'+
                        '<button type="submit" class="btn btn-sm btn-primary w-100">Buy</button>'+
                    '</form>';

                var safeName = $('<div>').text(skuName).html();
                return ''+
                  '<div class="col-6 mb-3">'
                    + '<div class="card h-100 shadow-sm">'
                      + '<div class="card-body" style="padding:10px;">'
                        + '<div class="d-flex justify-content-between align-items-start">'
                          + '<div>'
                            + '<div class="text-muted" style="font-size:12px;">SKU: '+skuId+'</div>'
                            + '<h6 class="mb-1">'+safeName+'</h6>'
                            + '<div class="text-secondary" style="font-size:12px;">'+operator+' • '+country+'</div>'
                          + '</div>'
                        + '</div>'
                        + '<div class="my-2">'
                          + '<span class="badge badge-light mr-2">Min '+fmt2(minVal)+' '+curr+'</span>'
                          + '<span class="badge badge-light">Max '+fmt2(maxVal)+' '+curr+'</span>'
                        + '</div>'
                        + buyHtml
                      + '</div>'
                    + '</div>'
                  + '</div>';
            }).join('');
            $grid.html(rows);
        }

        function doFilter(q){
            q = (q||'').toLowerCase();
            if(!q){ $('#giftcards-grid').html(''); $('#giftcards-empty').text('Start typing to see results.').show(); return; }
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


