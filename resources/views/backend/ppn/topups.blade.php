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
                    <tbody id="topups-tbody">
                        <tr class="no-results">
                            <td colspan="5" class="text-center text-muted p-3">Start typing to see results.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')

    <script>
    (function(){
        var TOPUP_PRODUCTS = @json($products ?? []);

        function toStr(v){ return (v===undefined||v===null)?'':String(v); }

        function renderTopups(items){
            var $tb = $('#topups-tbody');
            if(!items || !items.length){
                $tb.html('<tr class="no-results"><td colspan="5" class="text-center text-muted p-3">No products found.</td></tr>');
                return;
            }
            var rows = items.map(function(p){
                var id = toStr(p.productId);
                var name = toStr(p.productName);
                var country = toStr(p.countryCode);
                var operator = toStr(p.operatorName);

                var formHtml = ''+
                    '<form method="POST" action="{{ route('ppn.topup.submit') }}" class="form-inline">'+
                        '@csrf'.replace('@csrf','<?php echo csrf_field(); ?>')+
                        '<input type="hidden" name="productId" value="'+id+'">'+
                        '<input type="text" name="mobile" class="form-control form-control-sm mr-1" placeholder="Mobile (no +)" required>'+ 
                        '<input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm mr-1" placeholder="Amount" required>'+ 
                        '<button type="submit" class="btn btn-sm btn-primary">Topup</button>'+ 
                    '</form>';

                return '<tr style="height:50px;">'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+id+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;" class="small">'+$('<div>').text(name).html()+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+country+'</td>'
                    + '<td style="padding:12px 8px;vertical-align:middle;">'+operator+'</td>'
                    + '<td>'+formHtml+'</td>'
                    + '</tr>';
            }).join('');
            $tb.html(rows);
        }

        function doFilter(q){
            q = (q||'').toLowerCase();
            if(!q){
                $('#topups-tbody').html('<tr class="no-results"><td colspan="5" class="text-center text-muted p-3">Start typing to see results.</td></tr>');
                return;
            }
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


