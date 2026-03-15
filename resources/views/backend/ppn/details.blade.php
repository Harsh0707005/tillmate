@extends('backend.layout.main')

@section('title', 'PPN Transaction Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fa fa-credit-card"></i> PPN Transaction Details
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('ppn.portal') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Back to Portal
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Transaction Information</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Transaction ID:</strong></td>
                                            <td><code>{{ $transaction->transaction_id }}</code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Type:</strong></td>
                                            <td>
                                                <span class="badge badge-{{ $transaction->ppn_type == 'Gift Card' ? 'warning' : ($transaction->ppn_type == 'Mobile Topup' ? 'primary' : 'secondary') }}">
                                                    {{ $transaction->ppn_type }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Product Name:</strong></td>
                                            <td>{{ $transaction->product_name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Product Code:</strong></td>
                                            <td><code>{{ $transaction->product_code }}</code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Amount:</strong></td>
                                            <td><strong class="text-success">{{ $transaction->formatted_amount }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge badge-{{ $transaction->status == 'completed' ? 'success' : ($transaction->status == 'pending' ? 'warning' : ($transaction->status == 'failed' ? 'danger' : 'info')) }}">
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Transaction Date:</strong></td>
                                            <td>{{ $transaction->created_at->format('M d, Y H:i:s') }}</td>
                                        </tr>
                                        @if($transaction->sale)
                                        <tr>
                                            <td><strong>Sale Reference:</strong></td>
                                            <td>
                                                <a href="{{ route('sale.invoice', $transaction->sale->id) }}" target="_blank">
                                                    {{ $transaction->sale->reference_no }}
                                                </a>
                                            </td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- PPN Specific Details -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ $transaction->ppn_type }} Details</h4>
                                </div>
                                <div class="card-body">
                                    @if($transaction->ppn_type == 'Gift Card' && $transaction->gift_card_details)
                                        <table class="table table-borderless">
                                            @if(isset($transaction->gift_card_details['cardNumber']))
                                            <tr>
                                                <td><strong>Card Number:</strong></td>
                                                <td><code>{{ $transaction->gift_card_details['cardNumber'] }}</code></td>
                                            </tr>
                                            @endif
                                            @if(isset($transaction->gift_card_details['pin']))
                                            <tr>
                                                <td><strong>PIN:</strong></td>
                                                <td><code>{{ $transaction->gift_card_details['pin'] }}</code></td>
                                            </tr>
                                            @endif
                                            @if(isset($transaction->gift_card_details['expirationDate']))
                                            <tr>
                                                <td><strong>Expiration Date:</strong></td>
                                                <td>{{ $transaction->gift_card_details['expirationDate'] }}</td>
                                            </tr>
                                            @endif
                                            @if(isset($transaction->gift_card_details['certificateLink']))
                                            <tr>
                                                <td><strong>Certificate:</strong></td>
                                                <td>
                                                    <a href="{{ $transaction->gift_card_details['certificateLink'] }}" 
                                                       target="_blank" class="btn btn-sm btn-primary">
                                                        <i class="fa fa-external-link-alt"></i> View Certificate
                                                    </a>
                                                </td>
                                            </tr>
                                            @endif
                                        </table>
                                    @elseif($transaction->ppn_type == 'Mobile Topup' && $transaction->topup_details)
                                        <table class="table table-borderless">
                                            @if(isset($transaction->topup_details['phoneNumber']))
                                            <tr>
                                                <td><strong>Phone Number:</strong></td>
                                                <td><code>{{ $transaction->topup_details['phoneNumber'] }}</code></td>
                                            </tr>
                                            @endif
                                            @if(isset($transaction->topup_details['operator']))
                                            <tr>
                                                <td><strong>Operator:</strong></td>
                                                <td>{{ $transaction->topup_details['operator'] }}</td>
                                            </tr>
                                            @endif
                                            @if(isset($transaction->topup_details['topupAmount']))
                                            <tr>
                                                <td><strong>Topup Amount:</strong></td>
                                                <td><strong>{{ $transaction->topup_details['topupAmount'] }}</strong></td>
                                            </tr>
                                            @endif
                                        </table>
                                    @elseif($transaction->ppn_type == 'SIM' && $transaction->sim_details)
                                        <table class="table table-borderless">
                                            @if(isset($transaction->sim_details['simNumber']))
                                            <tr>
                                                <td><strong>SIM Number:</strong></td>
                                                <td><code>{{ $transaction->sim_details['simNumber'] }}</code></td>
                                            </tr>
                                            @endif
                                            @if(isset($transaction->sim_details['operator']))
                                            <tr>
                                                <td><strong>Operator:</strong></td>
                                                <td>{{ $transaction->sim_details['operator'] }}</td>
                                            </tr>
                                            @endif
                                            @if(isset($transaction->sim_details['plan']))
                                            <tr>
                                                <td><strong>Plan:</strong></td>
                                                <td>{{ $transaction->sim_details['plan'] }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    @else
                                        <p class="text-muted">No specific details available for this transaction type.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Raw PPN Response (for debugging) -->
                    @if(config('app.debug'))
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Raw PPN Response</h4>
                                </div>
                                <div class="card-body">
                                    <pre class="bg-light p-3"><code>{{ json_encode($transaction->ppn_response, JSON_PRETTY_PRINT) }}</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
