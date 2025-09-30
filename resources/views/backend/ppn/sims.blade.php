@extends('backend.layout.main')

@section('content')
<div class="container-fluid">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>SIM Products</strong>
            <a href="{{ route('ppn.topups') }}" class="btn btn-sm btn-outline-secondary">Go to Mobile Topups</a>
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
                            <th>Actions</th>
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
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#sim-activate-{{ $p['productId'] }}" aria-expanded="false" aria-controls="sim-activate-{{ $p['productId'] }}">Activate</button>
                                    <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="collapse" data-target="#sim-portin-{{ $p['productId'] }}" aria-expanded="false" aria-controls="sim-portin-{{ $p['productId'] }}">Port-In</button>
                                </td>
                            </tr>
                            <tr class="collapse" id="sim-activate-{{ $p['productId'] }}">
                                <td colspan="5" class="bg-light">
                                    <form method="POST" action="{{ route('ppn.sim.activate') }}" class="form-inline">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $p['productId'] ?? '' }}">
                                        <input type="text" name="simNumber" class="form-control form-control-sm mr-2" placeholder="SIM Number" required>
                                        <input type="number" name="zipCode" class="form-control form-control-sm mr-2" placeholder="Zip Code" required>
                                        <input type="text" name="language" class="form-control form-control-sm mr-2" placeholder="Language (optional)">
                                        <input type="email" name="email" class="form-control form-control-sm mr-2" placeholder="Email (optional)">
                                        <input type="number" name="numberOfPlanMonths" class="form-control form-control-sm mr-2" placeholder="Plan Months (optional)">
                                        <button type="submit" class="btn btn-sm btn-primary">Submit Activation</button>
                                    </form>
                                </td>
                            </tr>
                            <tr class="collapse" id="sim-portin-{{ $p['productId'] }}">
                                <td colspan="5" class="bg-light">
                                    <form method="POST" action="{{ route('ppn.sim.portin') }}" class="form-inline">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $p['productId'] ?? '' }}">
                                        <input type="text" name="simNumber" class="form-control form-control-sm mr-2" placeholder="SIM Number" required>
                                        <input type="number" name="zipCode" class="form-control form-control-sm mr-2" placeholder="Zip Code" required>
                                        <input type="text" name="language" class="form-control form-control-sm mr-2" placeholder="Language (optional)">
                                        <input type="email" name="email" class="form-control form-control-sm mr-2" placeholder="Email (optional)">
                                        <input type="number" name="numberOfPlanMonths" class="form-control form-control-sm mr-2" placeholder="Plan Months (optional)">
                                        <input type="text" name="areaCode" class="form-control form-control-sm mr-2" placeholder="Area Code (optional)">
                                        <input type="text" name="imei" class="form-control form-control-sm mr-2" placeholder="IMEI (optional)">
                                        <input type="text" name="operatorCode" class="form-control form-control-sm mr-2" placeholder="Operator Code (optional)">
                                        <input type="text" name="mobileNumber" class="form-control form-control-sm mr-2" placeholder="Mobile Number (optional)">
                                        <input type="text" name="accountNumber" class="form-control form-control-sm mr-2" placeholder="Account Number (optional)">
                                        <input type="text" name="passwordPin" class="form-control form-control-sm mr-2" placeholder="Password/PIN (optional)">
                                        <input type="text" name="firstName" class="form-control form-control-sm mr-2" placeholder="First Name (optional)">
                                        <input type="text" name="lastName" class="form-control form-control-sm mr-2" placeholder="Last Name (optional)">
                                        <input type="text" name="address" class="form-control form-control-sm mr-2" placeholder="Address (optional)">
                                        <input type="text" name="city" class="form-control form-control-sm mr-2" placeholder="City (optional)">
                                        <input type="text" name="state" class="form-control form-control-sm mr-2" placeholder="State (optional)">
                                        <input type="text" name="accountHolderZip" class="form-control form-control-sm mr-2" placeholder="Account Zip (optional)">
                                        <input type="text" name="equipmentType" class="form-control form-control-sm mr-2" placeholder="Equipment Type (optional)">
                                        <input type="text" name="streetNumber" class="form-control form-control-sm mr-2" placeholder="Street Number (optional)">
                                        <input type="text" name="streetName" class="form-control form-control-sm mr-2" placeholder="Street Name (optional)">
                                        <input type="text" name="contactNumber" class="form-control form-control-sm mr-2" placeholder="Contact Number (optional)">
                                        <button type="submit" class="btn btn-sm btn-primary">Submit Port-In</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-4">No SIM products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')
</div>
@endsection


