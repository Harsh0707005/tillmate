@extends('backend.layout.main')

@section('content')
<div class="container-fluid">
	<section class="mb-4">
        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Wallet Balance</h5>
                    <h3 class="mb-0">
                        {{ $wallet ? number_format((float) $wallet->balance, 2) : number_format(0, 2) }}
                        @if($wallet && $wallet->currency)
                            <span class="text-muted" style="font-size: 0.85em;">{{ $wallet->currency }}</span>
                        @endif
                    </h3>
                </div>
                <button id="btn-add-to-wallet" class="btn btn-primary">Add to Wallet</button>
            </div>
        </div>
	</section>

	<section>
		<div class="card">
			<div class="card-header"><strong>Transactions</strong></div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-striped mb-0">
						<thead>
							<tr>
								<th>Date</th>
								<th>Type</th>
								<th>Status</th>
								<th>Amount</th>
								<th>Reference</th>
								<th>Description</th>
							</tr>
						</thead>
						<tbody>
							@forelse($transactions as $tx)
								<tr>
									<td>{{ $tx->created_at?->format('Y-m-d H:i') }}</td>
									<td>{{ ucfirst($tx->type) }}</td>
									<td><span class="badge badge-{{ $tx->status === 'completed' ? 'success' : ($tx->status === 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($tx->status) }}</span></td>
									<td>{{ number_format((float) $tx->amount, 2) }} {{ $tx->currency }}</td>
									<td>{{ $tx->reference ?? '-' }}</td>
									<td>{{ $tx->description ?? '-' }}</td>
								</tr>
							@empty
								<tr>
									<td colspan="6" class="text-center text-muted p-4">No transactions yet.</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</section>
</div>
<!-- Add to Wallet Modal -->
<div id="wallet-topup-modal" tabindex="-1" role="dialog" aria-labelledby="walletTopupLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="walletTopupLabel" class="modal-title">Add to Wallet</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Amount (USD)</label>
                    <input type="number" min="0.5" step="0.01" class="form-control" id="wallet-topup-amount" placeholder="Enter amount">
                    <small id="wallet-topup-error" class="text-danger d-none"></small>
                </div>
                <div id="stripe-card-container" class="d-none">
                    <label>Card details</label>
                    <div id="card-element" class="form-control" style="height:auto; padding:10px 12px;"></div>
                    <div id="card-errors" class="text-danger mt-2"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btn-topup-start">Pay with Stripe</button>
            </div>
        </div>
    </div>
</div>
<!-- Wallet Result Modal -->
<div id="wallet-alert-modal" tabindex="-1" role="dialog" aria-labelledby="walletAlertLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="walletAlertLabel" class="modal-title">Notice</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body" id="wallet-alert-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
(function(){
    let stripe, elements, card, clientSecret = null, currentTxRef;
    // Hardcoded publishable key aligned with landing page test key
    const publicKey = 'pk_test_51S7fFPRrKFSsR8bjhYNdeqDUJccpWFwD6ip4lGc98H2cHlrTRzgj1BG4nbbWZ4MUEOAi4IzYoDtfWPnooXcQhUJt007PUDpspM';
    
    function initStripe(){
        if(!stripe){
            stripe = Stripe(publicKey);
            elements = stripe.elements();
            card = elements.create('card');
            card.mount('#card-element');
            card.on('change', function(event) {
                const displayError = document.getElementById('card-errors');
                if (event.error) {
                    displayError.textContent = event.error.message;
                } else {
                    displayError.textContent = '';
                }
            });
        }
    }

    $(document).on('click', '#btn-add-to-wallet', function(e){
        e.preventDefault();
        $('#wallet-topup-error').addClass('d-none').text('');
        $('#stripe-card-container').addClass('d-none');
        $('#wallet-topup-amount').val('');
        clientSecret = null;
        currentTxRef = null;
        $('#btn-topup-start').text('Pay with Stripe').prop('disabled', false);
        $('#wallet-topup-modal').modal('show');
    });

    $(document).on('click', '#btn-topup-start', async function(){
        if(!clientSecret){
            const amt = parseFloat($('#wallet-topup-amount').val());
            if(isNaN(amt) || amt < 0.5){
                $('#wallet-topup-error').removeClass('d-none').text('Please enter a valid amount (minimum 0.50).');
                return;
            }
            $(this).prop('disabled', true).text('Initializing...');
            try{
                const resp = await fetch(@json(route('wallet.createPaymentIntent')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    body: JSON.stringify({ amount: amt })
                });
                if(!resp.ok){ throw new Error('Failed to create payment intent'); }
                const data = await resp.json();
                clientSecret = data.client_secret;
                currentTxRef = data.reference;
                initStripe();
                $('#stripe-card-container').removeClass('d-none');
                $('#btn-topup-start').text('Confirm Payment');
            }catch(err){
                $('#wallet-topup-error').removeClass('d-none').text('Error: ' + err.message);
            } finally {
                $('#btn-topup-start').prop('disabled', false);
            }
            return;
        }
        // Client secret exists -> confirm payment using mounted Element
        $('#btn-topup-start').prop('disabled', true).text('Confirming...');
        await confirmCardPayment();
        $('#btn-topup-start').prop('disabled', false).text('Confirm Payment');
    });

    async function confirmCardPayment(){
        const {paymentIntent, error} = await stripe.confirmCardPayment(clientSecret, {
            payment_method: { card: card }
        });
        if(error){
            $('#card-errors').text(error.message);
            return;
        }
        if(paymentIntent && paymentIntent.status === 'succeeded'){
            $('#wallet-topup-modal').modal('hide');
            const msg = 'Payment successful.<br>Reference: <strong>' + currentTxRef + '</strong><br><small class="text-muted">Note: Transaction is pending until verified.</small>';
            $('#walletAlertLabel').text('Wallet Top-up');
            $('#wallet-alert-body').html(msg);
            $('#wallet-alert-modal').modal('show');
            $('#wallet-alert-modal').on('hidden.bs.modal', function(){ window.location.reload(); });
        }else{
            $('#walletAlertLabel').text('Payment Incomplete');
            $('#wallet-alert-body').html('Payment not completed. Status: <strong>' + paymentIntent.status + '</strong>');
            $('#wallet-alert-modal').modal('show');
        }
    }
})();
</script>
@endpush
