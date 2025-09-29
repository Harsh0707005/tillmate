@extends('landlord.layout.main')

@section('content')
<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Batches</h4>
        @if(session('message'))
            <span class="badge badge-success">{{ session('message') }}</span>
        @endif
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Pending</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Total</th>
                                    <th>Transactions</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingBatches as $batch)
                                    <tr>
                                        <td>#{{ $batch->id }}</td>
                                        <td>{{ number_format((float) $batch->total, 2) }}</td>
                                        <td>
                                            <details>
                                                <summary>{{ $batch->transactions->count() }} items</summary>
                                                <ul class="mb-0">
                                                    @foreach($batch->transactions as $tx)
                                                        <li>
                                                            {{ $tx->created_at?->format('Y-m-d H:i') }} — {{ number_format((float) $tx->amount, 2) }} {{ $tx->currency }} ({{ ucfirst($tx->status) }})
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('superadmin.batches.markProcessing', $batch->id) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-primary" type="submit">Mark Processing</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted p-4">No pending batches.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Processing</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Total</th>
                                    <th>Transactions</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($processingBatches as $batch)
                                    <tr>
                                        <td>#{{ $batch->id }}</td>
                                        <td>{{ number_format((float) $batch->total, 2) }}</td>
                                        <td>
                                            <details>
                                                <summary>{{ $batch->transactions->count() }} items</summary>
                                                <ul class="mb-0">
                                                    @foreach($batch->transactions as $tx)
                                                        <li>
                                                            {{ $tx->created_at?->format('Y-m-d H:i') }} — {{ number_format((float) $tx->amount, 2) }} {{ $tx->currency }} ({{ ucfirst($tx->status) }})
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('superadmin.batches.markCompleted', $batch->id) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-success" type="submit">Mark Completed</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted p-4">No processing batches.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


