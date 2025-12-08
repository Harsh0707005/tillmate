@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding: 24px 20px; background: #F9FAFB; min-height: calc(100vh - 80px); display: flex;">
    <div style="max-width: 1100px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; flex: 1 0 0;">
        <div style="display: flex; flex-direction: column; gap: 8px;">
            <div style="color: #030712; font-size: 28px; font-weight: 500; line-height: 120%;">{{__('db.Mail Setting')}}</div>
            <div style="color: #6A7282; font-size: 14px; font-weight: 400; line-height: 150%;">Configure SMTP details for transactional and notification emails.</div>
            <div style="color: #6A7282; font-size: 12px; font-weight: 400; line-height: 150%;">{{__('db.The field labels marked with * are required input fields')}}.</div>
        </div>

        {!! Form::open(['route' => 'setting.mailStore', 'files' => true, 'method' => 'post', 'style' => 'display: flex; flex-direction: column; gap: 16px; height: 100%;']) !!}
            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; align-items: stretch;">
                @php
                    $fields = [
                        ['name' => 'driver', 'label' => __('db.Mail Driver')],
                        ['name' => 'host', 'label' => __('db.Mail Host')],
                        ['name' => 'port', 'label' => __('db.Mail Port')],
                        ['name' => 'from_address', 'label' => __('db.Mail Address')],
                        ['name' => 'from_name', 'label' => __('db.Mail From Name')],
                        ['name' => 'username', 'label' => 'Username'],
                        ['name' => 'password', 'label' => __('db.Password'), 'type' => 'password'],
                        ['name' => 'encryption', 'label' => __('db.Encryption')],
                    ];
                @endphp

                @foreach($fields as $field)
                    <div style="display: flex; flex-direction: column; gap: 6px; align-self: stretch; height: 100%;">
                        <label style="color: #030712; font-size: 14px; font-weight: 500; line-height: 140%; margin: 0;">{{ $field['label'] }} *</label>
                        <input
                            type="{{ $field['type'] ?? 'text' }}"
                            name="{{ $field['name'] }}"
                            value="{{ $mail_setting_data ? $mail_setting_data->{$field['name']} : '' }}"
                            required
                            style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); color: #030712; font-size: 16px; font-weight: 400; line-height: normal; letter-spacing: -0.16px; outline: none;"
                        >
                    </div>
                @endforeach
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <button type="submit" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; border-top: 1px solid rgba(255, 255, 255, 0.30); background: #2D71F8; box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05); color: #FFF; font-size: 16px; font-weight: 500; letter-spacing: -0.16px; cursor: pointer; border: none;">Save</button>
            </div>
        {!! Form::close() !!}
    </div>
</section>
@endsection

@push('scripts')
<script type="text/javascript">
    $("ul#setting").siblings('a').attr('aria-expanded','true');
    $("ul#setting").addClass("show");
    $("ul#setting #mail-setting-menu").addClass("active");
</script>
@endpush
