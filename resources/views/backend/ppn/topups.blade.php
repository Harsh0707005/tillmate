<div class="ppn-topups-content">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-header bg-light border-bottom d-flex align-items-center justify-content-between">
            <strong class="text-dark">Mobile Topup Products</strong>
            <div class="input-group input-group-sm" style="max-width: 340px;">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                </div>
                <input type="text" id="topup-search" class="form-control" placeholder="Search by name, operator, country or ID">
            </div>
        </div>
        <div class="card-body p-3">
            <div class="text-muted mb-2" style="font-size:12px;">Type to search. Results will appear below.</div>
            <div id="topups-grid" class="row"></div>
            <div id="topups-empty" class="text-center text-muted p-3">Start typing to see results.</div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')

    <script>
    (function(){
        var TOPUP_PRODUCTS = @json($products ?? []);

        function toStr(v){ return (v===undefined||v===null)?'':String(v); }

        function renderTopups(items){
            var $grid = $('#topups-grid');
            var $empty = $('#topups-empty');
            if(!items || !items.length){
                $grid.html('');
                $empty.text('No products found.').show();
                return;
            }
            $empty.hide();
            var rows = items.map(function(p){
                var id = toStr(p.productId);
                var name = toStr(p.productName);
                var country = toStr(p.countryCode);
                var operator = toStr(p.operatorName);

                var formHtml = ''+
                    '<form method="POST" action="{{ route('ppn.topup.submit') }}" class="form-inline d-flex flex-wrap align-items-center">'+
                        '@csrf'.replace('@csrf','<?php echo csrf_field(); ?>')+
                        '<input type="hidden" name="productId" value="'+id+'">'+
                        '<input type="text" name="mobile" class="form-control form-control-sm mr-2 mb-2" placeholder="Mobile (no +)" required>'+ 
                        '<input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mr-2 mb-2" placeholder="Amount" required>'+ 
                        '<button type="submit" class="btn btn-sm btn-primary mb-2">Topup</button>'+ 
                    '</form>';

                var safeName = $('<div>').text(name).html();
                return ''+
                '<div class="col-6 mb-3">'
                  + '<div class="card h-100 shadow-sm">'
                    + '<div class="card-body" style="padding:10px;">'
                      + '<div class="text-muted" style="font-size:12px;">ID: '+id+'</div>'
                      + '<h6 class="mb-1">'+safeName+'</h6>'
                      + '<div class="text-secondary" style="font-size:12px;">'+operator+' • '+country+'</div>'
                      + '<div class="mt-3">'+formHtml+'</div>'
                    + '</div>'
                  + '</div>'
                + '</div>';
            }).join('');
            $grid.html(rows);
        }

        function doFilter(q){
            q = (q||'').toLowerCase();
            if(!q){ $('#topups-grid').html(''); $('#topups-empty').text('Start typing to see results.').show(); return; }
            var filtered = TOPUP_PRODUCTS.filter(function(p){
                var id = toStr(p.productId).toLowerCase();
                var name = toStr(p.productName).toLowerCase();
                var op = toStr(p.operatorName).toLowerCase();
                var country = toStr(p.countryCode).toLowerCase();
                return id.indexOf(q) !== -1 || name.indexOf(q) !== -1 || op.indexOf(q) !== -1 || country.indexOf(q) !== -1;
            });
            renderTopups(filtered);
        }

        var debounceTimer=null;
        $(document).on('input', '#topup-search', function(){
            var val = this.value;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function(){ doFilter(val); }, 200);
        });
    })();
    </script>
</div>


