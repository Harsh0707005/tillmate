<div class="ppn-sims-content">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-header bg-light border-bottom">
            <strong class="text-dark">SIM Products</strong>
        </div>
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th style="padding: 12px 8px;">Product ID</th>
                            <th style="padding: 12px 8px;">Name</th>
                            <th style="padding: 12px 8px;">Country</th>
                            <th style="padding: 12px 8px;">Operator</th>
                            <th style="padding: 12px 8px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($products ?? []) as $p)
                            <tr style="height: 50px;">
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $p['productId'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;" class="small">{{ $p['productName'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $p['countryCode'] ?? '-' }}</td>
                                <td style="padding: 12px 8px; vertical-align: middle;">{{ $p['operatorName'] ?? '-' }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-outline-primary" type="button" data-toggle="collapse" data-target="#sim-activate-{{ $p['productId'] }}" aria-expanded="false" aria-controls="sim-activate-{{ $p['productId'] }}">Activate</button>
                                        <button class="btn btn-outline-secondary" type="button" data-toggle="collapse" data-target="#sim-portin-{{ $p['productId'] }}" aria-expanded="false" aria-controls="sim-portin-{{ $p['productId'] }}">Port-In</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="collapse" id="sim-activate-{{ $p['productId'] }}">
                                <td colspan="5" class="bg-light">
                                    <form method="POST" action="{{ route('ppn.sim.activate') }}" class="form-inline">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $p['productId'] ?? '' }}">
                                        <input type="text" name="simNumber" class="form-control form-control-sm mr-1" placeholder="SIM Number" required>
                                        <input type="number" name="zipCode" class="form-control form-control-sm mr-1" placeholder="Zip Code" required>
                                        <input type="text" name="language" class="form-control form-control-sm mr-1" placeholder="Language (opt)">
                                        <input type="email" name="email" class="form-control form-control-sm mr-1" placeholder="Email (opt)">
                                        <input type="number" name="numberOfPlanMonths" class="form-control form-control-sm mr-1" placeholder="Plan Months (opt)">
                                        <button type="submit" class="btn btn-sm btn-primary">Submit Activation</button>
                                    </form>
                                </td>
                            </tr>
                            <tr class="collapse" id="sim-portin-{{ $p['productId'] }}">
                                <td colspan="5" class="bg-light">
                                    <form method="POST" action="{{ route('ppn.sim.portin') }}" class="form-inline">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $p['productId'] ?? '' }}">
                                        <input type="text" name="simNumber" class="form-control form-control-sm mr-1" placeholder="SIM Number" required>
                                        <input type="number" name="zipCode" class="form-control form-control-sm mr-1" placeholder="Zip Code" required>
                                        <input type="text" name="language" class="form-control form-control-sm mr-1" placeholder="Language (opt)">
                                        <input type="email" name="email" class="form-control form-control-sm mr-1" placeholder="Email (opt)">
                                        <input type="number" name="numberOfPlanMonths" class="form-control form-control-sm mr-1" placeholder="Plan Months (opt)">
                                        <input type="text" name="areaCode" class="form-control form-control-sm mr-1" placeholder="Area Code (opt)">
                                        <input type="text" name="imei" class="form-control form-control-sm mr-1" placeholder="IMEI (opt)">
                                        <input type="text" name="operatorCode" class="form-control form-control-sm mr-1" placeholder="Operator Code (opt)">
                                        <input type="text" name="mobileNumber" class="form-control form-control-sm mr-1" placeholder="Mobile Number (opt)">
                                        <input type="text" name="accountNumber" class="form-control form-control-sm mr-1" placeholder="Account Number (opt)">
                                        <input type="text" name="passwordPin" class="form-control form-control-sm mr-1" placeholder="Password/PIN (opt)">
                                        <input type="text" name="firstName" class="form-control form-control-sm mr-1" placeholder="First Name (opt)">
                                        <input type="text" name="lastName" class="form-control form-control-sm mr-1" placeholder="Last Name (opt)">
                                        <input type="text" name="address" class="form-control form-control-sm mr-1" placeholder="Address (opt)">
                                        <input type="text" name="city" class="form-control form-control-sm mr-1" placeholder="City (opt)">
                                        <input type="text" name="state" class="form-control form-control-sm mr-1" placeholder="State (opt)">
                                        <input type="text" name="accountHolderZip" class="form-control form-control-sm mr-1" placeholder="Account Zip (opt)">
                                        <input type="text" name="equipmentType" class="form-control form-control-sm mr-1" placeholder="Equipment Type (opt)">
                                        <input type="text" name="streetNumber" class="form-control form-control-sm mr-1" placeholder="Street Number (opt)">
                                        <input type="text" name="streetName" class="form-control form-control-sm mr-1" placeholder="Street Name (opt)">
                                        <input type="text" name="contactNumber" class="form-control form-control-sm mr-1" placeholder="Contact Number (opt)">
                                        <button type="submit" class="btn btn-sm btn-primary">Submit Port-In</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-3">No SIM products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')
</div>


