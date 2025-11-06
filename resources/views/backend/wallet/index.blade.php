@extends('backend.layout.main')

@section('content')
<div class="container-fluid">
	<section class="mb-4">
        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Wallet Balance</h5>
                    <h3 class="mb-0">
                        @if($wallet && $wallet->currency)
                            <span class="text-muted" style="font-size: 0.85em; font-weight: 400;">{{ $wallet->currency }}</span>
                        @else
                            <span class="text-muted" style="font-size: 0.85em; font-weight: 400;">USD</span>
                        @endif
                        <span class="ml-1">{{ $wallet ? number_format((float) $wallet->balance, 2) : number_format(0, 2) }}</span>
                    </h3>
                    @if($wallet)
                    <div class="mt-3">
                        <div class="d-flex align-items-center">
                            <div class="mr-4 text-center">
                                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">1</div>
                                <div class="mt-2 small text-muted">Tillmate Received</div>
                                <div class="font-weight-bold">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($stripeCompleted ?? 0), 2) }}</div>
                            </div>
                            <div class="flex-fill" style="height:2px;background:linear-gradient(90deg,#ccc,#999);"></div>
                            <div class="mx-4 text-center">
                                <div class="rounded-circle bg-warning text-white d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">2</div>
                                <div class="mt-2 small text-muted">Processing Digital Items Transactions</div>
                                <div class="font-weight-bold">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($ppnPendingNonHold ?? 0), 2) }}</div>
                                <div class="small text-muted">Processing: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($ppnProcessingNonHold ?? 0), 2) }}</div>
                            </div>
                            <div class="flex-fill" style="height:2px;background:linear-gradient(90deg,#ccc,#999);"></div>
                            <div class="mx-4 text-center">
                                <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">3</div>
                                <div class="mt-2 small text-muted">Digital Items Hold</div>
                                <div class="font-weight-bold">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($wallet->ppn_hold ?? 0), 2) }}</div>
                                <div class="small text-muted">Hold Pending: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($ppnPendingHold ?? 0), 2) }}</div>
                            </div>
                            <div class="flex-fill" style="height:2px;background:linear-gradient(90deg,#ccc,#999);"></div>
                            <div class="ml-4 text-center">
                                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">4</div>
                                <div class="mt-2 small text-muted">Available</div>
                                <div class="font-weight-bold">{{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($wallet->balance ?? 0), 2) }}</div>
                            </div>
                        </div>
                        <div class="mt-2 small text-muted">Stripe Pending: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($stripePending ?? 0), 2) }}</div>
                    </div>
                    @endif
                </div>
                <button id="btn-add-to-wallet" class="btn btn-primary">Add to Wallet</button>
            </div>
        </div>
	</section>

	<section>
		<div class="card">
			<div class="card-header"><strong>Money Journey Timeline</strong></div>
			<div class="card-body">
				<ul class="timeline list-unstyled">
					<li class="mb-3">
						<strong>Stripe Payment</strong>
						<div class="small text-muted">Pending: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($stripePending ?? 0), 2) }} | Completed: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($stripeCompleted ?? 0), 2) }}</div>
					</li>
					<li class="mb-3">
                    <strong>Digital Items Transactions</strong>
						<div class="small text-muted">Pending: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($ppnPendingNonHold ?? 0), 2) }} | Processing: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($ppnProcessingNonHold ?? 0), 2) }}</div>
						@if(isset($currentBatch) && $currentBatch)
						<div class="small text-muted">Current Batch #{{ $currentBatch->id }} — Total: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) $currentBatch->total, 2) }}</div>
						@endif
					</li>
					<li class="mb-3">
						<strong>Digital Items Hold</strong>
						<div class="small text-muted">Hold: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($wallet->ppn_hold ?? 0), 2) }} | Hold Pending: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($ppnPendingHold ?? 0), 2) }}</div>
					</li>
					<li>
						<strong>Available</strong>
						<div class="small text-muted">Balance: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) ($wallet->balance ?? 0), 2) }}</div>
					</li>
				</ul>
			</div>
		</div>
	</section>

	<section class="mt-4">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<strong>Digital Items Transactions</strong>
				@if(isset($currentBatch) && $currentBatch)
					<span class="text-muted" style="font-size: 0.9em;">Current Batch: #{{ $currentBatch->id }} ({{ ucfirst($currentBatch->status) }}) — Total: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) $currentBatch->total, 2) }}</span>
				@endif
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-striped mb-0">
						<thead>
							<tr>
								<th>Date</th>
								<th>Type</th>
								<th>Status</th>
								<th>Amount</th>
								<th>Currency</th>
								<th>Batch</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							@forelse(($ppnTransactions ?? collect()) as $ptx)
								<tr>
									<td>{{ $ptx->created_at?->format('Y-m-d H:i') }}</td>
									<td>{{ $ptx->isHoldTransaction ? 'Hold' : 'Non-Hold' }}</td>
									<td><span class="badge badge-{{ $ptx->status === 'completed' ? 'success' : ($ptx->status === 'pending' ? 'warning' : ($ptx->status === 'processing' ? 'primary' : 'secondary')) }}">{{ ucfirst($ptx->status) }}</span></td>
									<td><strong>{{ $ptx->currency ?? ($wallet->currency ?? 'USD') }} {{ number_format((float) $ptx->amount, 2) }}</strong></td>
									<td>{{ $ptx->currency ?? ($wallet->currency ?? 'USD') }}</td>
									<td>
										@if($ptx->isHoldTransaction)
											<span class="text-muted">N/A</span>
										@else
											{{ $ptx->batch_id ? ('#'.$ptx->batch_id) : '-' }}
										@endif
									</td>
									<td>
										<button class="btn btn-link p-0" type="button" data-toggle="collapse" data-target="#ppn-stage-{{ $ptx->id }}" aria-expanded="false" aria-controls="ppn-stage-{{ $ptx->id }}">
											View Journey
										</button>
									</td>
								</tr>
								<tr class="collapse" id="ppn-stage-{{ $ptx->id }}">
									<td colspan="7" class="bg-light">
										@if($ptx->status === 'cancelled')
											<div class="py-3 d-flex align-items-center">
												<div class="text-center mr-4">
													<div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-danger text-white" style="width:36px;height:36px;">!</div>
													<div class="small mt-1">Cancelled</div>
												</div>
												<div class="small text-muted">This transaction was cancelled.@if(!$ptx->isHoldTransaction) Any batch linkage has been removed.@endif</div>
											</div>
										@else
											<div class="d-flex align-items-center py-3">
												@php
													$stages = ['pending' => 1, 'processing' => 2, 'completed' => 3];
													$current = $stages[$ptx->status] ?? 1;
												@endphp
												<div class="text-center mr-4">
													<div class="rounded-circle d-inline-flex align-items-center justify-content-center {{ $current >= 1 ? 'bg-primary text-white' : 'bg-secondary text-white-50' }}" style="width:36px;height:36px;">1</div>
													<div class="small mt-1">Pending</div>
												</div>
												<div class="flex-fill" style="height:2px;background: {{ $current >= 2 ? '#007bff' : '#ccc' }};"></div>
												<div class="text-center mx-4">
													<div class="rounded-circle d-inline-flex align-items-center justify-content-center {{ $current >= 2 ? 'bg-primary text-white' : 'bg-secondary text-white-50' }}" style="width:36px;height:36px;">2</div>
													<div class="small mt-1">Processing</div>
												</div>
												<div class="flex-fill" style="height:2px;background: {{ $current >= 3 ? '#28a745' : '#ccc' }};"></div>
												<div class="text-center ml-4">
													<div class="rounded-circle d-inline-flex align-items-center justify-content-center {{ $current >= 3 ? 'bg-success text-white' : 'bg-secondary text-white-50' }}" style="width:36px;height:36px;">3</div>
													<div class="small mt-1">Completed</div>
												</div>
											</div>
											@if(!$ptx->isHoldTransaction && $ptx->batch)
											<div class="small text-muted pb-3">Batch #{{ $ptx->batch->id }} — {{ ucfirst($ptx->batch->status) }} | Batch Total: {{ $wallet->currency ?? 'USD' }} {{ number_format((float) $ptx->batch->total, 2) }}</div>
											@endif
										@endif
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="7" class="text-center text-muted p-4">No Digital Items transactions yet.</td>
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
