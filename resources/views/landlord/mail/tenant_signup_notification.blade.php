<p>Hello,</p>

<p>A new tenant has signed up for Tillmate!</p>

<p><strong>Signup Details:</strong></p>

<ul>
    <li><strong>Tenant Email:</strong> {{ $data['email'] }}</li>
    <li><strong>Company Name:</strong> {{ $data['company_name'] ?? 'N/A' }}</li>
    <li><strong>Contact Name:</strong> {{ $data['name'] ?? 'N/A' }}</li>
    <li><strong>Tenant Subdomain:</strong> {{ $data['subdomain'] }}</li>
    <li><strong>Merchant Access URL:</strong> <a href="{{ $data['merchant_url'] }}">{{ $data['merchant_url'] }}</a></li>
    @if(!empty($data['phone_number']))
    <li><strong>Phone Number:</strong> {{ $data['phone_number'] }}</li>
    @endif
    @if(!empty($data['package_id']))
    <li><strong>Package ID:</strong> {{ $data['package_id'] }}</li>
    @endif
    @if(!empty($data['subscription_type']))
    <li><strong>Subscription Type:</strong> {{ $data['subscription_type'] }}</li>
    @endif
    <li><strong>Signup Date:</strong> {{ $data['signup_date'] ?? now()->format('Y-m-d H:i:s') }}</li>
</ul>

<p>You can view and manage this tenant from the superadmin dashboard.</p>

<p>— Tillmate System</p>
