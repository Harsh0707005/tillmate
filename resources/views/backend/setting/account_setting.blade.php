@extends('backend.layout.main') @section('content')

@push('styles')
<style>
    .integration-item > div {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 2px solid #e9ecef !important;
    }
    .integration-item > div:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 8px 25px rgba(33, 150, 243, 0.15) !important;
        border-color: #2196F3 !important;
    }
    .integration-item:hover .integration-glow {
        opacity: 1 !important;
    }
    #powertranz-integration-modal form {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    #powertranz-integration-modal .modal-content > div {
        width: 100% !important;
    }
    .integration-item > div::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #2196F3 0%, #21CBF3 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .integration-item > div:hover::before {
        opacity: 1;
    }
    
    /* Regional Settings Select Styling */
    .regional-select {
        border: none !important;
        outline: none !important;
        color: #030712 !important;
        font-size: 16px !important;
        font-family: Geist, sans-serif !important;
        font-weight: 400 !important;
        background: transparent !important;
        padding: 0 !important;
        box-shadow: none !important;
    }
    
    .bootstrap-select.regional-select .dropdown-toggle {
        border: none !important;
        background: transparent !important;
        padding: 0 !important;
        height: auto !important;
        line-height: normal !important;
    }
    
    .bootstrap-select.regional-select .dropdown-toggle:focus {
        outline: none !important;
        box-shadow: none !important;
    }
    
    .bootstrap-select.regional-select .filter-option {
        color: #030712 !important;
        font-size: 16px !important;
        font-family: Geist, sans-serif !important;
        font-weight: 400 !important;
    }
    
    /* Cancel Subscription Modal Styling */
    #cancel-subscription-modal {
        z-index: 1050;
    }
    
    #cancel-subscription-modal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
        z-index: 1051;
        position: relative;
    }
    
    #cancel-subscription-modal .modal-dialog-centered {
        min-height: calc(100% - 1rem);
        display: flex;
        align-items: center;
    }
    
    #cancel-subscription-modal .modal-content {
        border: none;
        box-shadow: none;
        z-index: 1052;
        position: relative;
    }
    
    #cancel-subscription-modal .modal-backdrop {
        z-index: 1049;
    }
    
    #cancel-subscription-modal .modal-dialog > div {
        position: relative;
        z-index: 1052;
        pointer-events: auto;
        background: #FFF;
    }
    
    #cancel-subscription-modal .modal {
        pointer-events: none;
    }
    
    #cancel-subscription-modal .modal-dialog {
        pointer-events: auto;
    }
    
    #cancel-subscription-modal .close {
        opacity: 1;
        padding: 0;
        margin: 0;
    }
    
    #cancel-subscription-modal .close:hover {
        opacity: 0.7;
    }
    
    #delete-confirmation-input::placeholder {
        color: #6A7282;
    }
    
    #confirm-delete-btn:disabled {
        opacity: 0.5 !important;
        cursor: not-allowed !important;
    }
    
    #confirm-delete-btn:not(:disabled):hover {
        opacity: 0.9;
    }
    
    .btn-cancel-modal:hover {
        background: #F9FAFB !important;
    }
    
    /* Powertranz Info Modal Styling */
    #powertranz-info-modal .modal-dialog {
        max-width: 700px;
    }

    #powertranz-info-modal .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(149, 157, 165, 0.25);
    }

    #powertranz-info-modal .modal-header {
        border-bottom: 1px solid #E5E7EB;
        padding: 24px;
    }

    #powertranz-info-modal .modal-title {
        font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        font-size: 18px;
        color: #030712;
        margin: 0;
    }

    #powertranz-info-modal .modal-body {
        padding: 24px;
        color: #374151;
        font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        line-height: 1.5;
    }

    #powertranz-info-modal .modal-body h6 {
        margin: 0 0 12px 0;
        color: #030712;
        font-weight: 600;
        font-size: 16px;
    }

    #powertranz-info-modal .modal-footer {
        border-top: 1px solid #E5E7EB;
        padding: 20px 24px;
        gap: 12px;
        justify-content: space-between;
    }

    #powertranz-info-modal .modal-footer .btn:first-child {
        flex: 1;
        height: 48px;
        background: #2196F3;
        color: white;
        border: none;
        border-radius: 12px;
        font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    #powertranz-info-modal .modal-footer .btn:first-child:hover {
        background: #1976D2;
        transform: translateY(-1px);
    }

    #powertranz-info-modal .modal-footer .btn:last-child {
        flex: 1;
        height: 48px;
        background: white;
        color: #030712;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    #powertranz-info-modal .modal-footer .btn:last-child:hover {
        background: #F9FAFB;
        border-color: #D1D5DB;
    }

    /* Powertranz Modal Styling - High z-index to appear on top */
    #powertranz-integration-modal {
        z-index: 99999 !important;
        pointer-events: auto !important;
    }

    #powertranz-integration-modal.show {
        pointer-events: auto !important;
    }

    #powertranz-integration-modal .modal-dialog {
        max-width: 656px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
        z-index: 99999 !important;
        position: relative;
        pointer-events: auto !important;
    }

    #powertranz-integration-modal .modal-dialog-centered {
        min-height: calc(100% - 1rem);
        display: flex;
        align-items: center;
        pointer-events: auto !important;
    }

    #powertranz-integration-modal .modal-content {
        border: none;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        z-index: 99999 !important;
        position: relative;
        pointer-events: auto !important;
    }

    #powertranz-integration-modal .modal-dialog > div,
    #powertranz-integration-modal .modal-dialog > .modal-content {
        position: relative;
        z-index: 99999 !important;
        pointer-events: auto !important;
        background: #FFF;
    }

    /* Ensure all interactive elements are clickable */
    #powertranz-integration-modal input,
    #powertranz-integration-modal button,
    #powertranz-integration-modal select,
    #powertranz-integration-modal textarea,
    #powertranz-integration-modal form,
    #powertranz-integration-modal label {
        pointer-events: auto !important;
        position: relative;
    }

    /* Fix Bootstrap backdrop z-index */
    body.modal-open .modal-backdrop {
        z-index: 99998 !important;
    }

    /* Hide footer when modal is open */
    body.modal-open #account-settings-footer {
        z-index: 1 !important;
        pointer-events: none !important;
    }
    
    #powertranz-integration-modal .close {
        opacity: 1;
        padding: 0;
        margin: 0;
    }
    
    #powertranz-integration-modal .close:hover {
        opacity: 0.7;
    }
    
    #powertranz-integration-modal input::placeholder,
    #powertranz-integration-modal textarea::placeholder {
        color: #6A7282;
    }
    
    #powertranz-integration-modal button[type="submit"]:hover {
        background: #2563EB !important;
        opacity: 0.9;
    }
    
    .btn-cancel-powertranz:hover {
        background: #F9FAFB !important;
    }
    
    /* Sticky Footer Styling */
    #account-settings-footer {
        margin-left: 0;
        margin-right: 0;
        box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.05) !important;
        visibility: visible !important;
        display: flex !important;
    }
    
    /* Add padding to bottom of content to prevent overlap with sticky footer */
    .container-fluid {
        padding-bottom: 120px !important;
    }
    
    /* Ensure footer is positioned correctly and visible */
    body {
        padding-bottom: 100px;
    }
    
    /* Make sure footer is above other content but below modals */
    #account-settings-footer {
        z-index: 100 !important;
    }
    
    #save-settings-btn:hover {
        background: #2563EB !important;
        opacity: 0.9;
    }
    
    #cancel-settings-btn:hover {
        background: #F9FAFB !important;
    }
    
    /* Add Card Modal Styling - Ensure it's clickable */
    #add-card-modal {
        z-index: 1050 !important;
    }

    #add-card-modal.show {
        z-index: 1050 !important;
        pointer-events: auto !important;
    }

    #add-card-modal .modal-dialog {
        z-index: 1051 !important;
        position: relative;
        pointer-events: auto !important;
    }

    #add-card-modal .modal-content-wrapper {
        position: relative;
        z-index: 1052 !important;
        pointer-events: auto !important;
        background: #FFF;
    }

    /* Ensure all interactive elements are clickable */
    #add-card-modal input,
    #add-card-modal button,
    #add-card-modal select,
    #add-card-modal textarea,
    #add-card-modal form,
    #add-card-modal label,
    #add-card-modal #card-element,
    #add-card-modal .modal-content-wrapper,
    #add-card-modal .modal-content-wrapper * {
        pointer-events: auto !important;
        position: relative;
    }
    
    /* Ensure modal backdrop doesn't block interactions - backdrop should be below modal */
    body.modal-open #add-card-modal ~ .modal-backdrop,
    #add-card-modal + .modal-backdrop {
        z-index: 1049 !important;
    }
    
    /* Make sure modal content is above backdrop */
    #add-card-modal.show .modal-dialog {
        z-index: 1051 !important;
        pointer-events: auto !important;
    }

    #add-card-modal.show .modal-content-wrapper {
        z-index: 1052 !important;
        pointer-events: auto !important;
    }

    /* Subscription Card Modal Styles */
    #subscription-card-modal {
        z-index: 1060 !important;
    }

    #subscription-card-modal.show {
        z-index: 1060 !important;
        pointer-events: auto !important;
    }

    #subscription-card-modal .modal-dialog {
        z-index: 1061 !important;
        position: relative;
        pointer-events: auto !important;
    }

    #subscription-card-modal .modal-content-wrapper {
        position: relative;
        z-index: 1062 !important;
        pointer-events: auto !important;
        background: #FFF;
    }

    /* Ensure all interactive elements are clickable */
    #subscription-card-modal input,
    #subscription-card-modal button,
    #subscription-card-modal select,
    #subscription-card-modal textarea,
    #subscription-card-modal form,
    #subscription-card-modal label,
    #subscription-card-modal #subscription-card-element,
    #subscription-card-modal #subscription-card-element *,
    #subscription-card-modal .modal-content-wrapper,
    #subscription-card-modal .modal-content-wrapper *,
    #subscription-card-modal .modal-dialog,
    #subscription-card-modal .modal-dialog * {
        pointer-events: auto !important;
        position: relative !important;
        z-index: 1063 !important;
    }

    /* Specifically target Stripe Elements iframe */
    #subscription-card-modal iframe {
        pointer-events: auto !important;
        position: relative !important;
        z-index: 1064 !important;
    }

    /* Ensure modal backdrop doesn't block interactions - backdrop should be below modal */
    body.modal-open #subscription-card-modal ~ .modal-backdrop,
    #subscription-card-modal + .modal-backdrop {
        z-index: 1059 !important;
        pointer-events: none !important;
    }

    /* Override Bootstrap modal-backdrop for subscription modal */
    #subscription-card-modal ~ .modal-backdrop {
        pointer-events: none !important;
        opacity: 0.5 !important;
    }

    /* Make sure modal content is above backdrop */
    #subscription-card-modal.show .modal-dialog {
        z-index: 1061 !important;
        pointer-events: auto !important;
    }

    #subscription-card-modal.show .modal-content-wrapper {
        z-index: 1062 !important;
        pointer-events: auto !important;
    }

    /* Mobile Responsive Styles for Subscription Cards */
    @media (max-width: 768px) {
        /* Make subscription info cards stack vertically on mobile */
        #tab-content-subscriptions > div > div:first-of-type > div:first-of-type {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }

        /* Reduce padding and font sizes for mobile */
        #tab-content-subscriptions > div > div:first-of-type > div:first-of-type > div {
            padding: 12px !important;
        }

        /* Adjust font sizes for better mobile readability */
        #tab-content-subscriptions > div > div:first-of-type > div:first-of-type > div div:last-child {
            font-size: 16px !important;
            line-height: 19px !important;
        }

        /* Make plan cards more compact on mobile */
        .plan-card {
            padding: 16px !important;
        }

        .plan-card .plan-name {
            font-size: 18px !important;
        }

        /* Adjust pricing options for mobile */
        .plan-card .pricing-options {
            flex-direction: column !important;
            gap: 12px !important;
        }

        .plan-card .pricing-option {
            min-width: 100% !important;
        }
    }

    @media (max-width: 480px) {
        /* Extra small screens - make pricing cards even more compact */
        #tab-content-subscriptions > div > div:first-of-type > div:first-of-type > div:first-of-type > div:first-of-type > div {
            padding: 8px !important;
        }

        /* Smaller font for very small screens */
        #tab-content-subscriptions > div > div:first-of-type > div:first-of-type > div div:last-child {
            font-size: 14px !important;
            line-height: 17px !important;
        }
    }
</style>
@endpush

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="align-self: stretch; height: 32px; padding-left: 20px; padding-right: 20px; padding-top: 4px; padding-bottom: 4px; background: #F3F4F6; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex; width: 100%; margin: 0; margin-top: 0; border-bottom: 1px solid #e5e7eb;">
        <div style="justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex">
            <div style="justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">MENU</div>
            <div style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div style="justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">SETTINGS</div>
            <div style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div style="height: 20px; padding-left: 8px; padding-right: 8px; padding-top: 6px; padding-bottom: 6px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); overflow: hidden; border-radius: 4px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; gap: 2px; display: flex">
                <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">ACCOUNT SETTINGS</div>
            </div>
        </div>
    </div>

    @if(isset($subscriptionExpired) && $subscriptionExpired)
    <div class="subscription-expired-banner-wrap" style="padding: 20px 20px 0 20px;">
        <div style="width: 100%; padding: 20px 24px; background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%); border-radius: 12px; border: 1px solid #FECACA; display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
            <div style="width: 48px; height: 48px; background: #FEE2E2; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 8V12M12 16H12.01M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <div style="color: #991B1B; font-size: 18px; font-family: Geist, sans-serif; font-weight: 600; line-height: 24px; margin-bottom: 4px;">
                    Your {{ ($isOnTrial ?? false) || ($trialExpired ?? false) ? 'Free Trial' : 'Subscription' }} Has Expired
                </div>
                <div style="color: #B91C1C; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 20px;">
                    @if($lims_general_setting_data && $lims_general_setting_data->expiry_date)
                        Expired on {{ date($lims_general_setting_data->date_format ?? 'd-m-Y', strtotime($lims_general_setting_data->expiry_date)) }}.
                    @endif
                    Your access has been paused. Please subscribe to a plan below to restore full access to Tillmate.
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <div class="container-fluid account-settings-container" style="padding: 0;">
        <!-- Header Section -->
        <div style="align-self: stretch; padding: 20px; justify-content: flex-start; align-items: center; gap: 20px; display: inline-flex; width: 100%;">
            <div style="flex: 1 1 0; align-self: stretch; overflow: hidden; border-radius: 12px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex">
                <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 28px; font-family: Geist, sans-serif; font-weight: 500; line-height: 33.60px; word-wrap: break-word">Account Settings</div>
                <div style="align-self: stretch; color: var(--Text-Normal-(600), #707070); font-size: 16px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">Manage your store details, billing, and subscription</div>
            </div>
        </div>

        <!-- Tab Navigation Section -->
        <div style="align-self: stretch; padding-bottom: 20px; padding-left: 20px; padding-right: 20px; border-bottom: 1px #E5E7EB solid; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex; width: 100%;">
            <div style="flex: 1 1 0; padding: 4px; background: #F3F4F6; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 4px; display: flex">
                <div id="tab-general" class="account-tab active" style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.10); overflow: hidden; border-radius: 6px; outline: 1px #F5F5F5 solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer;">
                    <div style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; word-wrap: break-word">General Settings</div>
                </div>
                <div id="tab-subscriptions" class="account-tab" data-allow-expired="1" style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; overflow: hidden; border-radius: 6px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer;">
                    <div style="align-self: stretch; padding-left: 4px; padding-right: 4px; justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <div style="color: #303030; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; word-wrap: break-word">Subscriptions Settings</div>
                    </div>
                </div>
                <div id="tab-integrations" class="account-tab" style="flex: 1 1 0; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; opacity: 0.80; overflow: hidden; border-radius: 6px; justify-content: center; align-items: center; gap: 2px; display: flex; cursor: pointer;">
                    <div style="align-self: stretch; padding-left: 4px; padding-right: 4px; justify-content: flex-start; align-items: center; gap: 8px; display: flex">
                        <div style="color: #303030; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; word-wrap: break-word">Integrations</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Content Area -->
        <div id="tab-content-general" class="tab-content" style="display: block; padding: 20px;">
            {!! Form::open(['route' => 'setting.generalStore', 'files' => true, 'method' => 'post', 'id' => 'general-settings-form']) !!}
                <!-- System Configuration Section -->
                <div style="width: 100%; padding: 16px; background: white; border-radius: 8px; outline: 1px #EFEFEF solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex; margin-bottom: 20px;">
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                        <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 20px; font-family: Geist, sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word">System Configuration</div>
                        <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Basic system settings and branding</div>
                    </div>
                    
                    <!-- Logo Upload Section -->
                    <div style="display: flex; width: 547px; padding: 16px 24px 16px 16px; align-items: center; gap: 16px; border-radius: 16px; border: 1px solid #E5E7EB; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); max-width: 100%; flex-wrap: wrap;">
                        <div id="logo-preview-container" data-background="None" data-image="None" data-type="Empty" style="display: flex; width: 64px; padding: @if($lims_general_setting_data && $lims_general_setting_data->site_logo)0@else 19.2px @endif; justify-content: center; align-items: center; align-self: stretch; aspect-ratio: 1/1; border-radius: 100px; background: #F3F4F6; position: relative; overflow: hidden; flex-shrink: 0;">
                            @if($lims_general_setting_data && $lims_general_setting_data->site_logo)
                                <img id="logo-preview" src="{{ url('logo/' . $lims_general_setting_data->site_logo) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 100px; position: absolute; top: 0; left: 0;" onerror="handleLogoError(this);">
                            @else
                                <div id="logo-placeholder" style="width: 25.6px; height: 25.6px; flex-shrink: 0;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
                                        <path d="M21.3323 23.4669H4.26562V21.3336C4.26562 18.3881 6.65344 16.0002 9.59896 16.0002H15.999C18.9445 16.0002 21.3323 18.3881 21.3323 21.3336V23.4669ZM12.799 13.8669C9.26433 13.8669 6.39896 11.0015 6.39896 7.46689C6.39896 3.93227 9.26433 1.06689 12.799 1.06689C16.3336 1.06689 19.199 3.93227 19.199 7.46689C19.199 11.0015 16.3336 13.8669 12.799 13.8669Z" fill="#6A7282"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                            <div style="display: flex; align-items: center; gap: 0;">
                                <span style="color: #161924; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: 150%; letter-spacing: -0.16px;">Upload Logo Store </span>
                                <span style="color: #F14437; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 500; line-height: 150%; letter-spacing: -0.16px;">*</span>
                            </div>
                            <div style="width: 233px; color: #5A5C66; font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 400; line-height: 150%; letter-spacing: -0.12px;">Formats allowed are *png, *jpg. up to 10 MB with a minimum size of 400px by 400px</div>
                            @if($errors->has('site_logo'))
                                <div style="color: #F14437; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; margin-top: 4px;">{{ $errors->first('site_logo') }}</div>
                            @endif
                        </div>
                        <div style="justify-content: flex-start; align-items: center; gap: 12px; display: flex; flex-shrink: 0;">
                            @if($lims_general_setting_data && $lims_general_setting_data->site_logo)
                                <button type="button" id="remove-logo-btn" style="display: flex; height: 36px; padding: 0 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 9px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                                    <div style="color: #D54033; text-align: center; font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">Remove</div>
                                </button>
                            @else
                                <label for="site_logo" style="display: flex; height: 36px; padding: 0 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 9px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer; margin: 0;">
                                    <div style="color: #030712; text-align: center; font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">Upload</div>
                                </label>
                            @endif
                            <input type="file" name="site_logo" id="site_logo" accept="image/png,image/jpeg,image/jpg" style="display: none;" />
                        </div>
                    </div>
                    
                    <!-- Input Fields Section -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: inline-flex">
                        <!-- Store Name -->
                        <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                            <div style="align-self: stretch; height: 21px; justify-content: flex-start; align-items: center; display: flex; flex-direction: row; gap: 0;">
                                <span style="color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Store Name </span>
                                <span style="color: var(--Red-500, #F14437); font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">*</span>
                            </div>
                            <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M14.1654 8.61133C14.1666 9.10834 13.9021 9.56812 13.4719 9.81698C13.0417 10.0658 12.5113 10.0658 12.0811 9.81698C11.6508 9.56812 11.3864 9.10834 11.3876 8.61133C11.3876 9.37839 10.7658 10.0002 9.9987 10.0002C9.23164 10.0002 8.60981 9.37839 8.60981 8.61133C8.61103 9.10834 8.34657 9.56812 7.91635 9.81698C7.48613 10.0658 6.95572 10.0658 6.5255 9.81698C6.09527 9.56812 5.83082 9.10834 5.83204 8.61133" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.1654 8.61127V7.93204C14.1654 7.6488 14.0932 7.37023 13.9556 7.12264L13.7157 6.69075C13.4217 6.16165 12.864 5.83349 12.2588 5.8335H7.73863C7.13335 5.83349 6.57565 6.16165 6.2817 6.69075L6.04177 7.12266C5.90422 7.37025 5.83203 7.64881 5.83203 7.93204V8.61127" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M6.76042 13.3333V9.9209" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.2393 13.3332H6.75781" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.2409 9.9209V13.3333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.1654 13.3332H5.83203" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="2.5" y="2.5" width="15" height="15" rx="5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input type="text" name="site_title" id="site_title" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->site_title}}@endif" required placeholder="Enter your Store Name" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                            </div>
                        </div>
                        
                        <!-- Company Name -->
                        <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                            <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Company Name</div>
                            <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M3.33368 3.33447H11.6705C12.1309 3.33447 12.5042 3.70772 12.5042 4.16815V16.6734H3.33368C2.87325 16.6734 2.5 16.3001 2.5 15.8397V4.16815C2.5 3.70772 2.87325 3.33447 3.33368 3.33447Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.5078 6.66943H16.6762C17.1366 6.66943 17.5099 7.04269 17.5099 7.50311V15.8399C17.5099 16.3003 17.1366 16.6736 16.6762 16.6736H12.5078V6.66943Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.83481 6.56507C5.77726 6.56507 5.7306 6.61173 5.7306 6.66928C5.7306 6.72684 5.77726 6.77349 5.83481 6.77349C5.89236 6.77349 5.93902 6.72684 5.93902 6.66928C5.93902 6.61173 5.89236 6.56507 5.83481 6.56507" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.17075 6.56507C9.11319 6.56507 9.06654 6.61173 9.06654 6.66928C9.06654 6.72684 9.11319 6.77349 9.17075 6.77349C9.2283 6.77349 9.27496 6.72684 9.27496 6.66928C9.27496 6.61173 9.2283 6.56507 9.17075 6.56507" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.83481 9.90003C5.77726 9.90003 5.7306 9.94669 5.7306 10.0042C5.7306 10.0618 5.77726 10.1085 5.83481 10.1085C5.89236 10.1085 5.93902 10.0618 5.93902 10.0042C5.93902 9.94669 5.89236 9.90003 5.83481 9.90003" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.17075 9.90003C9.11319 9.90003 9.06654 9.94669 9.06654 10.0042C9.06654 10.0618 9.11319 10.1085 9.17075 10.1085C9.2283 10.1085 9.27496 10.0618 9.27496 10.0042C9.27496 9.94669 9.2283 9.90003 9.17075 9.90003" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.83481 13.2345C5.77726 13.2345 5.7306 13.2812 5.7306 13.3387C5.7306 13.3963 5.77726 13.4429 5.83481 13.4429C5.89236 13.4429 5.93902 13.3963 5.93902 13.3387C5.93902 13.2812 5.89236 13.2345 5.83481 13.2345" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.17075 13.2345C9.11319 13.2345 9.06654 13.2812 9.06654 13.3387C9.06654 13.3963 9.11319 13.4429 9.17075 13.4429C9.2283 13.4429 9.27496 13.3963 9.27496 13.3387C9.27496 13.2812 9.2283 13.2345 9.17075 13.2345" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M15.0067 9.90003C14.9491 9.90003 14.9025 9.94669 14.9025 10.0042C14.9025 10.0618 14.9491 10.1085 15.0067 10.1085C15.0642 10.1085 15.1109 10.0618 15.1109 10.0042C15.1109 9.94669 15.0642 9.90003 15.0067 9.90003" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M15.0067 13.2345C14.9491 13.2345 14.9025 13.2812 14.9025 13.3387C14.9025 13.3963 14.9491 13.4429 15.0067 13.4429C15.0642 13.4429 15.1109 13.3963 15.1109 13.3387C15.1109 13.2812 15.0642 13.2345 15.0067 13.2345" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input type="text" name="company_name" id="company_name" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->company_name}}@endif" placeholder="Enter your company name" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                            </div>
                        </div>
                        
                        <!-- Tax Number -->
                        <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                            <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Tax Number</div>
                            <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M4.7952 12.2968C4.68017 12.2971 4.58713 12.3905 4.58733 12.5056C4.58753 12.6206 4.68089 12.7137 4.79593 12.7136C4.91096 12.7135 5.00417 12.6203 5.00417 12.5052C5.00392 12.39 4.91042 12.2967 4.7952 12.2968" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.33646 11.2544C9.0271 11.2544 9.58698 11.8143 9.58698 12.5049C9.58698 13.1956 9.0271 13.7554 8.33646 13.7554C7.64581 13.7554 7.08594 13.1956 7.08594 12.5049C7.08594 11.8143 7.64581 11.2544 8.33646 11.2544" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.1715 10.0038V15.0059C14.1715 15.9267 13.425 16.6732 12.5042 16.6732H4.16644C3.72435 16.6731 3.30042 16.4974 2.9879 16.1847C2.67538 15.872 2.49988 15.448 2.5 15.0059V10.0029C2.50012 9.56078 2.67586 9.13684 2.98855 8.82432C3.30124 8.5118 3.72527 8.3363 4.16736 8.33643H12.5051C12.9472 8.33655 13.3711 8.51228 13.6836 8.82497C13.9961 9.13766 14.1717 9.5617 14.1715 10.0038Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.8822 12.7136C11.9973 12.7133 12.0903 12.6199 12.0901 12.5049C12.0899 12.3898 11.9965 12.2967 11.8815 12.2968C11.7665 12.2969 11.6733 12.3902 11.6733 12.5052C11.6735 12.6204 11.767 12.7137 11.8822 12.7136" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.16797 8.33661L6.17699 4.57087L6.17725 4.57004C6.29178 4.14303 6.57125 3.77902 6.95417 3.55807C7.3371 3.33712 7.79211 3.27734 8.21911 3.39188L16.2718 5.54955L16.2726 5.5498C16.6996 5.66433 17.0637 5.9438 17.2846 6.32673C17.5055 6.70966 17.5653 7.16468 17.4508 7.59167L16.1562 12.4233C15.9232 13.2888 15.0466 13.8143 14.1734 13.612" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input type="text" name="vat_registration_number" id="vat_registration_number" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->vat_registration_number}}@endif" placeholder="Enter your tax number" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Regional Settings Section -->
                <div style="width: 100%; padding-left: 16px; padding-right: 16px; padding-top: 24px; padding-bottom: 24px; background: white; border-radius: 8px; outline: 1px #EFEFEF solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex; margin-bottom: 20px;">
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                        <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 20px; font-family: Geist, sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word">Regional Settings</div>
                        <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Localization and formatting preferences</div>
                    </div>
                    
                    <!-- Time Zone and Date Format Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex; flex-wrap: wrap;">
                        <!-- Time Zone -->
                        <div style="flex: 1 1 300px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; color: #030712; font-size: 14px; font-family: Inter, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">Time Zone</div>
                            <div style="position: relative; width: 100%;">
                                @if($lims_general_setting_data)
                                <input type="hidden" name="timezone_hidden" value="{{env('APP_TIMEZONE')}}">
                                <input type="hidden" name="timezone" id="timezone-input" value="{{env('APP_TIMEZONE')}}">
                                @else
                                <input type="hidden" name="timezone" id="timezone-input" value="{{env('APP_TIMEZONE', 'UTC')}}">
                                @endif
                                <div id="timezone-trigger" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); cursor: pointer; justify-content: space-between; overflow: hidden;">
                                    <span id="timezone-display" style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        @php
                                            $currentTimezone = env('APP_TIMEZONE', 'UTC');
                                            $displayText = $currentTimezone;
                                            foreach($zones_array as $zone) {
                                                if($zone['zone'] == $currentTimezone) {
                                                    $displayText = $zone['diff_from_GMT'] . ' - ' . $zone['zone'];
                                                    break;
                                                }
                                            }
                                            echo $displayText;
                                        @endphp
                                    </span>
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div id="timezone-dropdown" class="custom-dropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; width: 100%; padding: 8px; background: white; box-shadow: 0px 4px 6px -2px rgba(13, 13, 18, 0.03); overflow-y: auto; max-height: 300px; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 20px; z-index: 1000;">
                                    @php
                                        $selectedTimezone = env('APP_TIMEZONE', 'UTC');
                                    @endphp
                                    @foreach($zones_array as $zone)
                                    <div class="timezone-option" data-value="{{$zone['zone']}}" style="align-self: stretch; height: 40px; padding: 8px 12px; background: white; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex; cursor: pointer;">
                                        <div data-active="{{$selectedTimezone == $zone['zone'] ? 'True' : 'False'}}" data-size="Medium" data-state="Default" style="width: 20px; height: 20px; position: relative; background: {{$selectedTimezone == $zone['zone'] ? '#2D71F8' : 'white'}}; {{$selectedTimezone == $zone['zone'] ? '' : 'box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border: 1px #E5E7EB solid;'}} overflow: hidden; border-radius: 10px; flex-shrink: 0;">
                                            @if($selectedTimezone == $zone['zone'])
                                            <div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>
                                            @endif
                                        </div>
                                        <div style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; word-wrap: break-word; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{$zone['diff_from_GMT'] . ' - ' . $zone['zone']}}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        
                        <!-- Date Format -->
                        <div style="flex: 1 1 200px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; display: flex; flex-direction: row; align-items: center; gap: 0;">
                                <span style="color: #030712; font-size: 14px; font-family: Inter, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">Date Format </span>
                                <span style="color: var(--Red-500, #F14437); font-size: 14px; font-family: Inter, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">*</span>
                            </div>
                            <div style="position: relative; width: 100%;">
                                @if($lims_general_setting_data)
                                <input type="hidden" name="date_format_hidden" value="{{$lims_general_setting_data->date_format}}">
                                <input type="hidden" name="date_format" id="date-format-input" value="{{$lims_general_setting_data->date_format}}">
                                @else
                                <input type="hidden" name="date_format" id="date-format-input" value="d-m-Y">
                                @endif
                                <div id="date-format-trigger" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); cursor: pointer; justify-content: space-between; overflow: hidden;">
                                    <span id="date-format-display" style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">@if($lims_general_setting_data)@php
                                        $formats = ['d-m-Y' => 'dd-mm-yyyy', 'd/m/Y' => 'dd/mm/yyyy', 'd.m.Y' => 'dd.mm.yyyy', 'm-d-Y' => 'mm-dd-yyyy', 'm/d/Y' => 'mm/dd/yyyy', 'm.d.Y' => 'mm.dd.yyyy', 'Y-m-d' => 'yyyy-mm-dd', 'Y/m/d' => 'yyyy/mm/dd', 'Y.m.d' => 'yyyy.mm.dd'];
                                        echo $formats[$lims_general_setting_data->date_format] ?? 'dd-mm-yyyy';
                                    @endphp@else dd-mm-yyyy @endif</span>
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div id="date-format-dropdown" class="custom-dropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; width: 100%; padding: 8px; background: white; box-shadow: 0px 4px 6px -2px rgba(13, 13, 18, 0.03); overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; z-index: 1000;">
                                    @php
                                        $dateFormats = [
                                            'd-m-Y' => 'dd-mm-yyyy',
                                            'd/m/Y' => 'dd/mm/yyyy',
                                            'd.m.Y' => 'dd.mm.yyyy',
                                            'm-d-Y' => 'mm-dd-yyyy',
                                            'm/d/Y' => 'mm/dd/yyyy',
                                            'm.d.Y' => 'mm.dd.yyyy',
                                            'Y-m-d' => 'yyyy-mm-dd',
                                            'Y/m/d' => 'yyyy/mm/dd',
                                            'Y.m.d' => 'yyyy.mm.dd'
                                        ];
                                        $selectedFormat = $lims_general_setting_data ? $lims_general_setting_data->date_format : 'd-m-Y';
                                    @endphp
                                    @foreach($dateFormats as $value => $label)
                                    <div class="date-format-option" data-value="{{$value}}" style="align-self: stretch; height: 40px; padding: 8px 12px; background: white; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex; cursor: pointer;">
                                        <div data-active="{{$selectedFormat == $value ? 'True' : 'False'}}" data-size="Medium" data-state="Default" style="width: 20px; height: 20px; position: relative; background: {{$selectedFormat == $value ? '#2D71F8' : 'white'}}; {{$selectedFormat == $value ? '' : 'box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border: 1px #E5E7EB solid;'}} overflow: hidden; border-radius: 10px; flex-shrink: 0;">
                                            @if($selectedFormat == $value)
                                            <div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>
                                            @endif
                                        </div>
                                        <div style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; word-wrap: break-word; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{$label}}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Currency Position Row -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: inline-flex">
                        <div style="width: 364px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                            <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Currency Position</div>
                            <div style="justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex">
                                <label style="justify-content: flex-end; align-items: center; gap: 6px; display: flex; cursor: pointer; margin: 0;">
                                    <input type="radio" name="currency_position" value="prefix" @if($lims_general_setting_data && $lims_general_setting_data->currency_position == 'prefix') checked @endif style="display: none;">
                                    <div class="currency-position-radio" data-value="prefix" style="width: 24px; height: 24px; position: relative; background: @if($lims_general_setting_data && $lims_general_setting_data->currency_position == 'prefix') #2D71F8 @else white @endif; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border-radius: 100px; border: 1px #E5E7EB solid; display: flex; align-items: center; justify-content: center;">
                                        @if($lims_general_setting_data && $lims_general_setting_data->currency_position == 'prefix')
                                        <div style="width: 12px; height: 12px; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>
                                        @endif
                                    </div>
                                    <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Prefix</div>
                                </label>
                                <label style="justify-content: flex-end; align-items: center; gap: 6px; display: flex; cursor: pointer; margin: 0;">
                                    <input type="radio" name="currency_position" value="suffix" @if(!$lims_general_setting_data || $lims_general_setting_data->currency_position == 'suffix') checked @endif style="display: none;">
                                    <div class="currency-position-radio" data-value="suffix" style="width: 24px; height: 24px; position: relative; background: @if(!$lims_general_setting_data || $lims_general_setting_data->currency_position == 'suffix') #2D71F8 @else white @endif; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border-radius: 100px; border: 1px #E5E7EB solid; display: flex; align-items: center; justify-content: center;">
                                        @if(!$lims_general_setting_data || $lims_general_setting_data->currency_position == 'suffix')
                                        <div style="width: 12px; height: 12px; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>
                                        @endif
                                    </div>
                                    <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Suffix</div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Transaction Defaults Section -->
                <div style="width: 100%; padding-left: 16px; padding-right: 16px; padding-top: 24px; padding-bottom: 24px; background: white; border-radius: 8px; outline: 1px #EFEFEF solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex; margin-bottom: 20px;">
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                        <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 20px; font-family: Geist, sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word">Transaction Defaults</div>
                        <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Default values for transactions and calculations</div>
                    </div>
                    
                    <!-- First Row: Digits after decimal point and Default Tax Rate -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex; flex-wrap: wrap;">
                        <!-- Digits after decimal point -->
                        <div style="flex: 1 1 300px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; height: 21px; justify-content: flex-start; align-items: center; display: flex; flex-direction: row; gap: 0;">
                                <span style="color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Digits after decimal point </span>
                                <span style="color: var(--Red-500, #F14437); font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">*</span>
                            </div>
                            <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                                <input type="number" name="decimal" id="decimal" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->decimal}}@endif" max="6" min="0" placeholder="Enter your preference decimal" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                            </div>
                        </div>
                        
                        <!-- Default Tax Rate -->
                        <div style="flex: 1 1 300px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Default Tax Rate (%)</div>
                            <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                                <input type="number" step="0.01" name="default_tax_rate" id="default_tax_rate" class="form-control" value="{{ $lims_general_setting_data->default_tax_rate ?? '' }}" placeholder="Enter your default tax" style="flex: 1 1 0; border: none; outline: none; color: @if($lims_general_setting_data && $lims_general_setting_data->default_tax_rate) #030712 @else #6A7282 @endif; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                            </div>
                            <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex">
                                <div style="flex: 1 1 0; justify-content: flex-start; align-items: center; gap: 6px; display: flex">
                                    <div style="width: 16px; height: 16px; position: relative; overflow: hidden; flex-shrink: 0;">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="8" cy="8" r="6.67" fill="#4A5565"/>
                                        </svg>
                                    </div>
                                    <div style="flex: 1 1 0; color: #4A5565; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">This tax will be applied to all POS transactions</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Second Row: Expiry Duration Type and Expiry Value -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex; flex-wrap: wrap;">
                        <!-- Expiry Duration Type -->
                        <div style="flex: 1 1 300px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; color: #030712; font-size: 14px; font-family: Inter, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">Expiry Duration Type</div>
                            <div style="position: relative; width: 100%;">
                                <input type="hidden" name="expiry_type" id="expiry-type-input" value="{{ $lims_general_setting_data->expiry_type ?? 'days' }}">
                                <div id="expiry-type-trigger" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); cursor: pointer; justify-content: space-between; overflow: hidden;">
                                    <span id="expiry-type-display" style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ ucfirst($lims_general_setting_data->expiry_type ?? 'days') }}</span>
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div id="expiry-type-dropdown" class="custom-dropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; width: 100%; padding: 8px; background: white; box-shadow: 0px 4px 6px -2px rgba(13, 13, 18, 0.03); overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; z-index: 1000;">
                                    @php
                                        $expiryTypeOptions = ['days' => 'Days', 'months' => 'Months', 'years' => 'Years'];
                                        $selectedExpiryType = $lims_general_setting_data->expiry_type ?? 'days';
                                    @endphp
                                    @foreach($expiryTypeOptions as $value => $label)
                                    <div class="expiry-type-option" data-value="{{$value}}" style="align-self: stretch; height: 40px; padding: 8px 12px; background: white; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex; cursor: pointer;">
                                        <div data-active="{{$selectedExpiryType == $value ? 'True' : 'False'}}" data-size="Medium" data-state="Default" style="width: 20px; height: 20px; position: relative; background: {{$selectedExpiryType == $value ? '#2D71F8' : 'white'}}; {{$selectedExpiryType == $value ? '' : 'box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border: 1px #E5E7EB solid;'}} overflow: hidden; border-radius: 10px; flex-shrink: 0;">
                                            @if($selectedExpiryType == $value)
                                            <div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>
                                            @endif
                                        </div>
                                        <div style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; word-wrap: break-word; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{$label}}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        
                        <!-- Expiry Value -->
                        <div style="flex: 1 1 300px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Inter, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">Expiry Value</div>
                            <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                                <input type="number" name="expiry_value" id="expiry_value" class="form-control" value="{{ $lims_general_setting_data->expiry_value ?? '0' }}" placeholder="Enter expiry value" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                            </div>
                        </div>
                    </div>
                    
                    <!-- Third Row: Default Discount Type and Default Discount Value -->
                    <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex; flex-wrap: wrap;">
                        <!-- Default Discount Type -->
                        <div style="flex: 1 1 300px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; color: #030712; font-size: 14px; font-family: Inter, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">Default Discount Type</div>
                            <div style="position: relative; width:100%;">
                                <input type="hidden" name="default_discount_type" id="default-discount-type-input" value="{{ $lims_general_setting_data->default_discount_type ?? 'Flat' }}">
                                <div id="default-discount-type-trigger" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); cursor: pointer; justify-content: space-between; overflow: hidden;">
                                    <span id="default-discount-type-display" style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $lims_general_setting_data->default_discount_type ?? 'Flat' }}</span>
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div id="default-discount-type-dropdown" class="custom-dropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; width: 100%; padding: 8px; background: white; box-shadow: 0px 4px 6px -2px rgba(13, 13, 18, 0.03); overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; z-index: 1000;">
                                    @php
                                        $discountTypeOptions = ['Flat' => 'Flat', 'Percentage' => 'Percentage'];
                                        $selectedDiscountType = $lims_general_setting_data->default_discount_type ?? 'Flat';
                                    @endphp
                                    @foreach($discountTypeOptions as $value => $label)
                                    <div class="default-discount-type-option" data-value="{{$value}}" style="align-self: stretch; height: 40px; padding: 8px 12px; background: white; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex; cursor: pointer;">
                                        <div data-active="{{$selectedDiscountType == $value ? 'True' : 'False'}}" data-size="Medium" data-state="Default" style="width: 20px; height: 20px; position: relative; background: {{$selectedDiscountType == $value ? '#2D71F8' : 'white'}}; {{$selectedDiscountType == $value ? '' : 'box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border: 1px #E5E7EB solid;'}} overflow: hidden; border-radius: 10px; flex-shrink: 0;">
                                            @if($selectedDiscountType == $value)
                                            <div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>
                                            @endif
                                        </div>
                                        <div style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; word-wrap: break-word; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{$label}}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        
                        <!-- Default Discount Value -->
                        <div style="flex: 1 1 300px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Default Discount (%)</div>
                            <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                                <input type="number" step="0.01" name="default_discount_value" id="default_discount_value" class="form-control" value="{{ $lims_general_setting_data->default_discount_value ?? '0' }}" placeholder="Enter your default discount" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Staff Access Section -->
                <div style="width: 100%; padding-left: 16px; padding-right: 16px; padding-top: 24px; padding-bottom: 24px; background: white; border-radius: 8px; outline: 1px #EFEFEF solid; outline-offset: -1px; justify-content: flex-start; align-items: center; gap: 16px; display: flex; flex-wrap: wrap; margin-bottom: 20px;">
                    <div style="flex: 1 1 300px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: inline-flex; min-width: 0;">
                        <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 20px; font-family: Geist, sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word">Staff Access</div>
                        <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Control staff permissions and data access</div>
                    </div>
                    <div style="flex: 1 1 300px; justify-content: flex-start; align-items: flex-start; gap: 12px; display: flex; min-width: 0;">
                        <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex; min-width: 0;">
                            <div style="align-self: stretch; display: flex; flex-direction: row; align-items: center; gap: 0;">
                                <span style="color: #030712; font-size: 14px; font-family: Inter, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">Staff Access </span>
                                <span style="color: var(--Red-500, #F14437); font-size: 14px; font-family: Inter, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">*</span>
                            </div>
                            <div style="position: relative; width: 100%">
                                @if($lims_general_setting_data)
                                <input type="hidden" name="staff_access_hidden" value="{{$lims_general_setting_data->staff_access}}">
                                <input type="hidden" name="staff_access" id="staff-access-input" value="{{$lims_general_setting_data->staff_access}}">
                                @else
                                <input type="hidden" name="staff_access" id="staff-access-input" value="all">
                                @endif
                                <div id="staff-access-trigger" style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03); cursor: pointer; justify-content: space-between; overflow: hidden;">
                                    <span id="staff-access-display" style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        @if($lims_general_setting_data)
                                            @if($lims_general_setting_data->staff_access == 'all')
                                                {{__('db.All Records')}}
                                            @elseif($lims_general_setting_data->staff_access == 'own')
                                                {{__('db.Own Records')}}
                                            @else
                                                {{__('db.Warehouse Wise')}}
                                            @endif
                                        @else
                                            {{__('db.All Records')}}
                                        @endif
                                    </span>
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div id="staff-access-dropdown" class="custom-dropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; width: 100%; padding: 8px; background: white; box-shadow: 0px 4px 6px -2px rgba(13, 13, 18, 0.03); overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; z-index: 1000;">
                                    @php
                                        $staffAccessOptions = [
                                            'all' => __('db.All Records'),
                                            'own' => __('db.Own Records'),
                                            'warehouse' => __('db.Warehouse Wise')
                                        ];
                                        $selectedStaffAccess = $lims_general_setting_data ? $lims_general_setting_data->staff_access : 'all';
                                    @endphp
                                    @foreach($staffAccessOptions as $value => $label)
                                    <div class="staff-access-option" data-value="{{$value}}" style="align-self: stretch; height: 40px; padding: 8px 12px; background: white; overflow: hidden; border-radius: 8px; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex; cursor: pointer;">
                                        <div data-active="{{$selectedStaffAccess == $value ? 'True' : 'False'}}" data-size="Medium" data-state="Default" style="width: 20px; height: 20px; position: relative; background: {{$selectedStaffAccess == $value ? '#2D71F8' : 'white'}}; {{$selectedStaffAccess == $value ? '' : 'box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); border: 1px #E5E7EB solid;'}} overflow: hidden; border-radius: 10px; flex-shrink: 0;">
                                            @if($selectedStaffAccess == $value)
                                            <div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>
                                            @endif
                                        </div>
                                        <div style="flex: 1 1 0; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; line-height: 24px; word-wrap: break-word; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{$label}}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div style="align-self: stretch; height: 21px; justify-content: flex-start; align-items: center; gap: 6px; display: inline-flex">
                                <div style="width: 16px; height: 16px; position: relative; overflow: hidden">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="8" cy="8" r="6.67" fill="#4A5565"/>
                                    </svg>
                                </div>
                                <div style="color: #727272; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Determines what data staff members can view and modify</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Hidden fields required by the controller (fields not already visible in the form) -->
                <input type="hidden" name="currency" id="currency_hidden" value="@if($lims_general_setting_data){{$lims_general_setting_data->currency}}@endif">
                <input type="hidden" name="without_stock" value="@if($lims_general_setting_data){{$lims_general_setting_data->without_stock ?? 'no'}}@else{{'no'}}@endif">
                <input type="hidden" name="is_packing_slip" value="@if($lims_general_setting_data){{$lims_general_setting_data->is_packing_slip ?? '0'}}@else{{'0'}}@endif">
                <input type="hidden" name="invoice_format" value="@if($lims_general_setting_data){{$lims_general_setting_data->invoice_format ?? 'standard'}}@else{{'standard'}}@endif">
                <input type="hidden" name="developed_by" value="@if($lims_general_setting_data){{$lims_general_setting_data->developed_by}}@endif">
                <input type="hidden" name="app_key" value="@if($lims_general_setting_data){{$lims_general_setting_data->app_key}}@endif">
                <input type="hidden" name="default_discount_type" value="@if($lims_general_setting_data){{$lims_general_setting_data->default_discount_type ?? 'Flat'}}@else{{'Flat'}}@endif">
                <input type="hidden" name="default_discount_value" value="@if($lims_general_setting_data){{$lims_general_setting_data->default_discount_value ?? '0'}}@else{{'0'}}@endif">
                <input type="hidden" name="powertranz_id" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_id}}@endif">
                <input type="hidden" name="powertranz_password" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_password}}@endif">
                <input type="hidden" name="powertranz_hosted_page" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_hosted_page}}@endif">
                <input type="hidden" name="powertranz_page_name" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_page_name}}@endif">
                <input type="hidden" name="powertranz_details" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_details}}@endif">
                
                <!-- Save Button Section -->
                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; padding: 20px 0; margin-top: 20px; border-top: 1px solid #E5E7EB;">
                    <button type="submit" id="save-settings-btn" style="display: flex; height: 48px; padding: 0 24px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; border: none; border-top: 1px solid rgba(255, 255, 255, 0.30); background: #2D71F8; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05); cursor: pointer; transition: all 0.2s ease;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15.8333 17.5H4.16667C3.24619 17.5 2.5 16.7538 2.5 15.8333V4.16667C2.5 3.24619 3.24619 2.5 4.16667 2.5H13.3333L17.5 6.66667V15.8333C17.5 16.7538 16.7538 17.5 15.8333 17.5Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.1667 17.5V10.8333H5.83333V17.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.83333 2.5V6.66667H12.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span style="color: white; text-align: center; font-family: Geist, sans-serif; font-size: 16px; font-weight: 500; line-height: normal; letter-spacing: -0.16px;">Save</span>
                    </button>
                </div>
            {!! Form::close() !!}
            </div>
        </div>
        <div id="tab-content-subscriptions" class="tab-content" style="display: none; padding: 20px;">
            @if(config('database.connections.saleprosaas_landlord'))
            <div style="align-self: stretch; padding: 20px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 20px; display: inline-flex; width: 100%;">
                @if(isset($subscriptionExpired) && $subscriptionExpired)
                <div style="align-self: stretch; padding: 20px; background: linear-gradient(90deg, #FEF2F2 0%, #FEE2E2 100%); border-radius: 12px; border: 1px solid #FECACA; flex-direction: row; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex; margin-bottom: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 8V12M12 16H12.01M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex">
                        <div style="align-self: stretch; color: #991B1B; font-size: 16px; font-family: Geist, sans-serif; font-weight: 600; line-height: 21px; word-wrap: break-word">
                            Your {{ ($isOnTrial ?? false) || ($trialExpired ?? false) ? 'free trial' : 'subscription' }} has expired
                            @if($lims_general_setting_data && $lims_general_setting_data->expiry_date)
                                &mdash; {{ date($lims_general_setting_data->date_format ?? 'd-m-Y', strtotime($lims_general_setting_data->expiry_date)) }}
                            @endif
                        </div>
                        <div style="align-self: stretch; color: #B91C1C; font-size: 13px; font-family: Geist, sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word">
                            Your access has been paused. Subscribe to a plan below to restore full access to all Tillmate features.
                        </div>
                    </div>
                </div>
                @elseif($isOnTrial ?? false)
                <div style="align-self: stretch; padding: 16px; background: linear-gradient(90deg, #FEF3C7 0%, #FDE68A 100%); border-radius: 12px; border: 1px solid #FCD34D; flex-direction: row; justify-content: flex-start; align-items: center; gap: 12px; display: inline-flex; margin-bottom: 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2ZM12 7C12.5523 7 13 7.44772 13 8V12C13 12.5523 12.5523 13 12 13C11.4477 13 11 12.5523 11 12V8C11 7.44772 11.4477 7 12 7ZM12 17C11.4477 17 11 16.5523 11 16C11 15.4477 11.4477 15 12 15C12.5523 15 13 15.4477 13 16C13 16.5523 12.5523 17 12 17Z" fill="#D97706"/>
                    </svg>
                    <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 4px; display: inline-flex">
                        <div style="align-self: stretch; color: #92400E; font-size: 14px; font-family: Geist, sans-serif; font-weight: 600; line-height: 21px; word-wrap: break-word">
                            You are on a free trial @if(($trialDaysRemaining ?? null) !== null) ({{$trialDaysRemaining}} days remaining) @endif
                        </div>
                        <div style="align-self: stretch; color: #78350F; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word">
                            @if(($trialDaysRemaining ?? 0) > 0)
                                Your trial expires on {{$trialEndsAt ? $trialEndsAt->format($lims_general_setting_data->date_format ?? "d-m-Y") : "N/A"}}. Subscribe to a plan below to continue using the platform after your trial ends.
                            @else
                                Your trial has expired. Please subscribe to a plan below to continue using the platform.
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Subscription Info Cards -->
                <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                    <!-- Subscription Type -->
                    <div style="flex: 1 1 0; padding: 16px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                            <div style="flex: 1 1 0; color: #5A5C66; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word">Subscription Type</div>
                        </div>
                        <div style="align-self: stretch; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 600; line-height: 21.60px; word-wrap: break-word">
                        @if(isset($subscriptionExpired) && $subscriptionExpired)
                            <span style="color: #DC2626;">Expired</span>
                        @elseif($isOnTrial ?? false)
                            <span style="color: #D97706;">Free Trial</span>
                        @elseif($hasActiveSubscription ?? false)
                            {{ucfirst($lims_general_setting_data->subscription_type ?? 'Active')}}
                        @else
                            {{$lims_general_setting_data->subscription_type ?? 'N/A'}}
                        @endif
                    </div>
                    </div>
                    
                    <!-- Package Name -->
                    <div style="flex: 1 1 0; padding: 16px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                            <div style="flex: 1 1 0; color: #5A5C66; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word">Current Plan</div>
                        </div>
                        <div style="align-self: stretch; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 600; line-height: 21.60px; word-wrap: break-word" id="package-name-subscription">
                            @if($isOnTrial ?? false)
                                {{$package->name ?? 'Free Trial'}}
                            @else
                                Loading...
                            @endif
                        </div>
                    </div>
                    
                    <!-- Monthly Fee -->
                    <div style="flex: 1 1 0; padding: 16px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                            <div style="flex: 1 1 0; color: #5A5C66; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word">Monthly Fee</div>
                        </div>
                        <div style="align-self: stretch; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 600; line-height: 21.60px; word-wrap: break-word" id="monthly-fee-subscription">
                        @if($isOnTrial ?? false)
                            <span style="color: #10B981;">Free</span>
                        @else
                            Loading...
                        @endif
                    </div>
                    </div>
                    
                    <!-- Yearly Fee -->
                    <div style="flex: 1 1 0; padding: 16px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                            <div style="flex: 1 1 0; color: #5A5C66; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word">Yearly Fee</div>
                        </div>
                        <div style="align-self: stretch; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 600; line-height: 21.60px; word-wrap: break-word" id="yearly-fee-subscription">
                        @if($isOnTrial ?? false)
                            <span style="color: #10B981;">Free</span>
                        @else
                            Loading...
                        @endif
                    </div>
                    </div>
                    
                    <!-- Subscription Ends -->
                    <div style="flex: 1 1 0; padding: 16px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E8E8E9 solid; outline-offset: -1px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex">
                        <div style="align-self: stretch; justify-content: space-between; align-items: center; display: inline-flex">
                            <div style="flex: 1 1 0; color: #5A5C66; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; line-height: 18px; word-wrap: break-word">
                            @if(isset($subscriptionExpired) && $subscriptionExpired) Expired On @elseif($isOnTrial ?? false) Trial Ends @else Subscription Ends @endif
                        </div>
                        </div>
                        <div style="align-self: stretch; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 600; line-height: 21.60px; word-wrap: break-word">@if($lims_general_setting_data && $lims_general_setting_data->expiry_date){{date($lims_general_setting_data->date_format, strtotime($lims_general_setting_data->expiry_date))}}@else N/A @endif</div>
                    </div>
                </div>
                
                <!-- Upgrade Plan Section (Show for trial users and expired subscriptions) -->
                @if(($isOnTrial ?? false) || (isset($subscriptionExpired) && $subscriptionExpired))
                @php
                    $plansToShow = ($availablePackages ?? collect())->count() > 0
                        ? $availablePackages
                        : collect($package ? [$package] : []);
                    // Check if any package has weekly pricing
                    $hasWeeklyPricing = $plansToShow->whereNotNull('weekly_fee')->where('weekly_fee', '>', 0)->count() > 0;
                @endphp
                @if($plansToShow->count() > 0)
                <div style="align-self: stretch; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; display: flex; margin-top: 20px;">
                    <div style="padding: 16px; border-bottom: 1px solid #E5E7EB;">
                        <div style="color: black; font-size: 16px; font-family: Geist, sans-serif; font-weight: 600; line-height: 19.20px; word-wrap: break-word">Upgrade to a Paid Plan</div>
                        <div style="color: #6A7282; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word; margin-top: 4px;">
                            Choose a plan to continue using the platform after your trial ends
                        </div>
                    </div>
                    <div style="padding: 20px; display: flex; flex-direction: column; gap: 20px;" id="available-plans">
                        @foreach($plansToShow as $availablePackage)
                        <div style="padding: 24px; border-radius: 12px; border: 1px solid #E5E7EB; background: white; transition: all 0.2s ease;" class="plan-card" onmouseover="this.style.borderColor='#2D71F8'; this.style.boxShadow='0 4px 12px rgba(45, 113, 248, 0.1)';" onmouseout="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';">
                            <div style="display: flex; flex-direction: column; gap: 16px;">
                                <!-- Plan Name and Description -->
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <div style="color: #030712; font-size: 20px; font-family: Geist, sans-serif; font-weight: 600;">{{$availablePackage->name ?? 'Plan'}}</div>
                                    @if($availablePackage->description)
                                    <div style="color: #6A7282; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 20px;">
                                        {{$availablePackage->description}}
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- Pricing Section: Weekly, Monthly, Yearly -->
                                <div style="display: flex; flex-direction: column; gap: 12px; padding: 16px; background: #F9FAFB; border-radius: 8px;">
                                    <div style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500; margin-bottom: 4px;">Pricing Options</div>
                                    <div 
                                     style="display: flex; flex-wrap: wrap; gap: 16px; align-items: center;justify-content: center;">
                                        @if($hasWeeklyPricing && $availablePackage->weekly_fee && $availablePackage->weekly_fee > 0)
                                        <div onclick="selectPricingOption({{$availablePackage->id}}, '{{$availablePackage->name}}', 'weekly', {{$availablePackage->weekly_fee}})" style="display: flex; flex-direction: column; gap: 4px; padding: 12px; background: white; border-radius: 8px; border: 1px solid #E5E7EB; min-width: 120px; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.borderColor='#2D71F8'; this.style.boxShadow='0 2px 8px rgba(45, 113, 248, 0.15)';" onmouseout="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';">
                                            <div style="color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400;">Weekly</div>
                                            <div style="color: #030712; font-size: 20px; font-family: Geist, sans-serif; font-weight: 700;">${{number_format($availablePackage->weekly_fee, 0)}}<span style="color: #6A7282; font-size: 14px; font-weight: 400;">/week</span></div>
                                        </div>
                                        @endif
                                        <div onclick="selectPricingOption({{$availablePackage->id}}, '{{$availablePackage->name}}', 'monthly', {{$availablePackage->monthly_fee ?? 0}})" style="display: flex; flex-direction: column; gap: 4px; padding: 12px; background: white; border-radius: 8px; border: 1px solid #2D71F8; min-width: 120px; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.borderColor='#1E5FE6'; this.style.boxShadow='0 2px 8px rgba(45, 113, 248, 0.2)';" onmouseout="this.style.borderColor='#2D71F8'; this.style.boxShadow='none';">
                                            <div style="color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400;">Monthly</div>
                                            <div style="color: #2D71F8; font-size: 20px; font-family: Geist, sans-serif; font-weight: 700;">${{number_format($availablePackage->monthly_fee ?? 0, 0)}}<span style="color: #6A7282; font-size: 14px; font-weight: 400;">/mo</span></div>
                                        </div>
                                        <div onclick="selectPricingOption({{$availablePackage->id}}, '{{$availablePackage->name}}', 'yearly', {{$availablePackage->yearly_fee ?? 0}})" style="display: flex; flex-direction: column; gap: 4px; padding: 12px; background: white; border-radius: 8px; border: 1px solid #10B981; min-width: 120px; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.borderColor='#059669'; this.style.boxShadow='0 2px 8px rgba(16, 185, 129, 0.2)';" onmouseout="this.style.borderColor='#10B981'; this.style.boxShadow='none';">
                                            <div style="color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400;">Yearly</div>
                                            <div style="color: #10B981; font-size: 20px; font-family: Geist, sans-serif; font-weight: 700;">${{number_format($availablePackage->yearly_fee ?? 0, 0)}}<span style="color: #6A7282; font-size: 14px; font-weight: 400;">/yr</span></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Plan Features -->
                                <div style="display: flex; flex-wrap: wrap; gap: 8px; padding-top: 8px;">
                                    <div style="padding: 6px 12px; background: #F3F4F6; border-radius: 6px; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400;">
                                        {{$availablePackage->number_of_warehouse ? $availablePackage->number_of_warehouse . ' Locations' : 'Unlimited Locations'}}
                                    </div>
                                    <div style="padding: 6px 12px; background: #F3F4F6; border-radius: 6px; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400;">
                                        {{$availablePackage->number_of_product ? $availablePackage->number_of_product . ' Products' : 'Unlimited Products'}}
                                    </div>
                                    <div style="padding: 6px 12px; background: #F3F4F6; border-radius: 6px; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400;">
                                        {{$availablePackage->number_of_user_account ? $availablePackage->number_of_user_account . ' Users' : 'Unlimited Users'}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @endif
                
                <!-- Plan Details Table -->
                <div style="align-self: stretch; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: flex">
                        <!-- Table Header -->
                        <div style="align-self: stretch; background: #F9FAFB; overflow: hidden; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; display: inline-flex">
                            <div style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; justify-content: flex-start; align-items: center; gap: 10px; display: flex">
                                <div style="color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; word-wrap: break-word">Plan Details</div>
                            </div>
                            <div style="flex: 1 1 0; padding-left: 20px; padding-right: 20px; padding-top: 10px; padding-bottom: 10px; justify-content: flex-start; align-items: flex-start; gap: 10px; display: flex">
                                <div style="color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400; word-wrap: break-word">Limit</div>
                            </div>
                        </div>
                        
                        <!-- Table Rows -->
                        <div style="align-self: stretch; padding-top: 8px; padding-bottom: 8px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                            <!-- Number of Locations (Warehouses) -->
                            <div style="align-self: stretch; padding-top: 8px; padding-bottom: 8px; justify-content: flex-start; align-items: center; display: inline-flex">
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: center; gap: 12px; display: flex">
                                    <div style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Number of Locations</div>
                                </div>
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: flex-start; gap: 10px; display: flex">
                                    <div style="text-align: center; color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word" id="number-of-warehouse-subscription">Loading...</div>
                                </div>
                            </div>
                            
                            <!-- Number of Invoices -->
                            <div style="align-self: stretch; padding-top: 8px; padding-bottom: 8px; justify-content: flex-start; align-items: center; display: inline-flex">
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: center; gap: 12px; display: flex">
                                    <div style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Number of Invoices</div>
                                </div>
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: flex-start; gap: 10px; display: flex">
                                    <div style="text-align: center; color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word" id="number-of-invoice-subscription">Loading...</div>
                                </div>
                            </div>
                            
                            <!-- Number of Employees -->
                            <div style="align-self: stretch; padding-top: 8px; padding-bottom: 8px; justify-content: flex-start; align-items: center; display: inline-flex">
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: center; gap: 12px; display: flex">
                                    <div style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Number of Employees</div>
                                </div>
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: flex-start; gap: 10px; display: flex">
                                    <div style="text-align: center; color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word" id="number-of-employee-subscription">Loading...</div>
                                </div>
                            </div>
                            
                            <!-- Number of Products -->
                            <div style="align-self: stretch; padding-top: 8px; padding-bottom: 8px; justify-content: flex-start; align-items: center; display: inline-flex">
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: center; gap: 12px; display: flex">
                                    <div style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Number of Products</div>
                                </div>
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: flex-start; gap: 10px; display: flex">
                                    <div style="text-align: center; color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word" id="number-of-product-subscription">Loading...</div>
                                </div>
                            </div>
                            
                            <!-- Number of User Accounts -->
                            <div style="align-self: stretch; padding-top: 8px; padding-bottom: 8px; justify-content: flex-start; align-items: center; display: inline-flex">
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: center; gap: 12px; display: flex">
                                    <div style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Number of User Accounts</div>
                                </div>
                                <div style="flex: 1 1 0; align-self: stretch; padding-left: 20px; padding-right: 20px; justify-content: flex-start; align-items: flex-start; gap: 10px; display: flex">
                                    <div style="text-align: center; color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word" id="number-of-user-account-subscription">Loading...</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods Card -->
                <div id="payment-method-container" style="align-self: stretch; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; display: flex;">
                    <div style="padding: 16px; border-bottom: 1px solid #E5E7EB; display: flex; justify-content: space-between; align-items: center;">
                        <div style="color: black; font-size: 16px; font-family: Geist, sans-serif; font-weight: 600; line-height: 19.20px; word-wrap: break-word">Payment Methods</div>
                        <button id="add-card-btn" style="display: flex; padding: 8px 12px; align-items: center; gap: 6px; border-radius: 8px; border: 1px solid #E5E7EB; background: white; cursor: pointer; transition: all 0.2s ease;">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 3.33333V12.6667" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.33333 8H12.6667" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500;">Add Card</span>
                        </button>
                    </div>
                    <div style="padding: 20px;">
                        <div id="cards-loading" style="text-align: center; padding: 20px;">
                            <div style="color: #6A7282; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400;">Loading payment methods...</div>
                        </div>
                        <div id="cards-error" style="display: none; text-align: center; padding: 20px;">
                            <div style="color: #D54033; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400;" id="cards-error-message">No payment methods found</div>
                        </div>
                        <div id="cards-list" style="display: none; flex-direction: column; gap: 12px;">
                            <!-- Cards will be dynamically added here -->
                        </div>
                    </div>
                </div>

                <!-- Danger Zone -->
                <div id="danger-zone-container" style="align-self: stretch; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; display: flex;">
                    <!-- Danger Zone Header (Clickable) -->
                    <div id="danger-zone-header" style="padding: 16px; justify-content: space-between; align-items: center; display: flex; cursor: pointer; transition: background-color 0.2s ease;">
                        <div id="danger-zone-header-text" style="color: black; font-size: 16px; font-family: Geist, sans-serif; font-weight: 600; line-height: 19.20px; word-wrap: break-word">Danger Zone</div>
                        <svg id="danger-zone-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="transition: transform 0.3s ease;">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="#6A7282" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    
                    <!-- Danger Zone Content (Collapsible) -->
                    <div id="danger-zone-content" style="display: none; padding: 0 16px 16px 16px; flex-direction: column; gap: 16px;">
                        <div style="display: flex; align-items: flex-start; gap: 16px; justify-content: space-between;">
                            <div style="display: flex; align-items: flex-start; gap: 16px; flex: 1;">
                                <div style="width: 24px; height: 24px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM11 15H13V17H11V15ZM11 7H13V13H11V7Z" fill="#F14437"/>
                                    </svg>
                                </div>
                                <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                                    <div style="width: 100%; color: #D54033; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Cancel your subscription and permanently delete your account. This action cannot be undone.</div>
                                </div>
                            </div>
                            <div style="display: flex; justify-content: flex-end; flex-shrink: 0;">
                                <button type="button" data-toggle="modal" data-target="#cancel-subscription-modal" style="height: 36px; padding-left: 16px; padding-right: 16px; background: var(--Red-500, #F14437); overflow: hidden; border-radius: 9px; border: none; border-top: 1px rgba(255, 255, 255, 0.30) solid; justify-content: center; align-items: center; gap: 8px; display: flex; cursor: pointer;">
                                    <div style="text-align: center; color: white; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">Cancel Subscription & Delete Account</div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div style="padding: 20px; text-align: center; color: #6A7282; font-size: 14px; font-family: Geist, sans-serif;">
                Subscription settings are only available for tenant accounts.
            </div>
            @endif
        </div>
        <div id="tab-content-integrations" class="tab-content" style="display: none; padding: 20px;">
            <!-- Integrations Section -->
            <div style="width: 100%; padding: 16px; background: white; border-radius: 8px; outline: 1px #F5F5F5 solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex; margin-bottom: 20px;">
                <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                    <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 20px; font-family: Geist, sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word">Integrations</div>
                    <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Connect with third-party services and tools</div>
                </div>
                <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 20px; display: inline-flex; flex-wrap: wrap;">
                    <!-- Powertranz Integration Card -->
                    <div class="integration-item" style="width: 169.33px; border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex; cursor: pointer;" data-toggle="modal" data-target="#powertranz-info-modal">
                        <img src="{{ url('/images/integrations/powertranz_logo.png') }}" alt="Powertranz" style="align-self: stretch; height: 169.34px; object-fit: contain; position: relative; border-radius: 16px; border: 1px #DFDFDF solid; background: white; padding: 16px;" onerror="this.src='https://placehold.co/169x169?text=Powertranz'; this.style.background='#F3F4F6';" />
                        <div style="align-self: stretch; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; display: flex">
                            <div style="align-self: stretch; text-align: center; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Powertranz</div>
                            <div style="align-self: stretch; text-align: center; justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">Payment Gateway</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- More Available Integrations Section -->
            <div style="width: 100%; padding: 16px; border-radius: 16px; outline: 1px #F5F5F5 solid; outline-offset: -1px; backdrop-filter: blur(5.20px); flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: inline-flex;">
                <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
                    <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 20px; font-family: Geist, sans-serif; font-weight: 500; line-height: 24px; word-wrap: break-word">More Available Integrations (Coming soon)</div>
                    <div style="align-self: stretch; color: var(--Text-Black-(900), black); font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Popular integrations to get you started</div>
                </div>
                <div style="width: 100%; padding-left: 16px; padding-right: 16px; padding-top: 20px; padding-bottom: 20px; opacity: 0.25; box-shadow: 8px 8px 8px; filter: blur(4px); justify-content: flex-start; align-items: flex-start; gap: 20px; display: inline-flex; flex-wrap: wrap;">
                    <div style="flex: 1 1 0; min-width: 150px; max-width: 169.33px; justify-content: flex-start; align-items: center; gap: 20px; display: flex; flex-direction: column;">
                        <div style="width: 100%; border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex">
                            <div style="align-self: stretch; height: 137.72px; position: relative; background: #DFDFDF; border-radius: 16px"></div>
                            <div style="align-self: stretch; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; display: flex">
                                <div style="align-self: stretch; text-align: center; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Starbucks</div>
                                <div style="align-self: stretch; text-align: center; justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">United States</div>
                            </div>
                        </div>
                    </div>
                    <div style="flex: 1 1 0; min-width: 150px; max-width: 169.33px; justify-content: flex-start; align-items: center; gap: 20px; display: flex; flex-direction: column;">
                        <div style="width: 100%; border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex">
                            <div style="align-self: stretch; height: 137.72px; position: relative; background: #DFDFDF; border-radius: 16px"></div>
                            <div style="align-self: stretch; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; display: flex">
                                <div style="align-self: stretch; text-align: center; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Burger King</div>
                                <div style="align-self: stretch; text-align: center; justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">United States</div>
                            </div>
                        </div>
                    </div>
                    <div style="flex: 1 1 0; min-width: 150px; max-width: 169.33px; justify-content: flex-start; align-items: center; gap: 20px; display: flex; flex-direction: column;">
                        <div style="width: 100%; border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex">
                            <div style="align-self: stretch; height: 137.72px; position: relative; background: #DFDFDF; border-radius: 16px"></div>
                            <div style="align-self: stretch; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; display: flex">
                                <div style="align-self: stretch; text-align: center; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Playstation</div>
                                <div style="align-self: stretch; text-align: center; justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">All Regions</div>
                            </div>
                        </div>
                    </div>
                    <div style="flex: 1 1 0; min-width: 150px; max-width: 169.33px; justify-content: flex-start; align-items: center; gap: 20px; display: flex; flex-direction: column;">
                        <div style="width: 100%; border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex">
                            <div style="align-self: stretch; height: 137.72px; position: relative; background: #DFDFDF; border-radius: 16px"></div>
                            <div style="align-self: stretch; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; display: flex">
                                <div style="align-self: stretch; text-align: center; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Playstation</div>
                                <div style="align-self: stretch; text-align: center; justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">All Regions</div>
                            </div>
                        </div>
                    </div>
                    <div style="flex: 1 1 0; min-width: 150px; max-width: 169.33px; justify-content: flex-start; align-items: center; gap: 20px; display: flex; flex-direction: column;">
                        <div style="width: 100%; border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex">
                            <div style="align-self: stretch; height: 137.72px; position: relative; background: #DFDFDF; border-radius: 16px"></div>
                            <div style="align-self: stretch; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; display: flex">
                                <div style="align-self: stretch; text-align: center; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Playstation</div>
                                <div style="align-self: stretch; text-align: center; justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">All Regions</div>
                            </div>
                        </div>
                    </div>
                    <div style="flex: 1 1 0; min-width: 150px; max-width: 169.33px; justify-content: flex-start; align-items: center; gap: 20px; display: flex; flex-direction: column;">
                        <div style="width: 100%; border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex">
                            <div style="align-self: stretch; height: 137.72px; position: relative; background: #DFDFDF; border-radius: 16px"></div>
                            <div style="align-self: stretch; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; display: flex">
                                <div style="align-self: stretch; text-align: center; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Nintendo eShop</div>
                                <div style="align-self: stretch; text-align: center; justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">Japan</div>
                            </div>
                        </div>
                    </div>
                    <div style="flex: 1 1 0; min-width: 150px; max-width: 169.33px; justify-content: flex-start; align-items: center; gap: 20px; display: flex; flex-direction: column;">
                        <div style="width: 100%; border-radius: 12px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex">
                            <div style="align-self: stretch; height: 137.72px; position: relative; background: #DFDFDF; border-radius: 16px"></div>
                            <div style="align-self: stretch; padding-top: 16px; padding-bottom: 16px; flex-direction: column; justify-content: center; align-items: flex-start; gap: 4px; display: flex">
                                <div style="align-self: stretch; text-align: center; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Netflix</div>
                                <div style="align-self: stretch; text-align: center; justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">United States</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cancel Subscription Modal -->
<div id="cancel-subscription-modal" tabindex="-1" role="dialog" aria-labelledby="cancelSubscriptionLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog modal-dialog-centered">
        <div style="display: flex; width: 656px; flex-direction: column; align-items: flex-start; flex-shrink: 0; border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF; max-width: 100%; margin: auto;">
            <!-- Modal Header -->
            <div style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid #E5E7EB;">
                <div style="flex: 1 1 0; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Confirm Account Deletion</div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="width: 20px; height: 20px; position: relative; overflow: hidden; background: transparent; border: none; padding: 0; cursor: pointer;">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="position: absolute; left: 5px; top: 5px;">
                        <path d="M5 5L15 15M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 16px; align-self: stretch; padding: 24px;">
                <!-- Warning Icon and Content -->
                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 16px; align-self: stretch;">
                    <!-- Warning Icon -->
                    <div style="width: 72px; height: 72px; aspect-ratio: 1/1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72" viewBox="0 0 72 72" fill="none">
                            <g clip-path="url(#clip0_506_27199)">
                                <path d="M69.8245 18.2616C67.9345 11.3048 60.6994 4.06828 53.7412 2.17828C49.4747 1.11516 43.7597 0.0196875 36 0C28.2431 0.0196875 22.5281 1.11516 18.2616 2.17828C11.3048 4.06828 4.06828 11.3034 2.17828 18.2616C1.11516 22.5267 0.0196875 28.2431 0 36C0.0182812 43.7583 1.11375 49.4733 2.17687 53.7398C4.06687 60.698 11.3034 67.9331 18.2602 69.8231C22.5267 70.8862 28.2445 71.9817 36 72C43.7569 71.9817 49.4733 70.8862 53.7398 69.8231C60.698 67.9331 67.9331 60.698 69.8231 53.7398C70.8862 49.4733 71.9817 43.7555 72.0014 36C71.9831 28.2431 70.8877 22.5281 69.8245 18.2616Z" fill="#FFE5E5"/>
                                <path d="M21.1996 59.1495C31.04 60.2042 40.965 60.2042 50.8054 59.1495C54.8273 58.6826 58.6804 54.8253 59.1515 50.8034C60.2062 40.963 60.2062 31.0381 59.1515 21.1977C58.6846 17.1758 54.8273 13.3227 50.8054 12.8516C40.965 11.7969 31.04 11.7969 21.1996 12.8516C17.1777 13.3184 13.3246 17.1758 12.8535 21.1977C11.7988 31.0381 11.7988 40.963 12.8535 50.8034C13.3204 54.8253 17.1777 58.6826 21.1996 59.1495Z" fill="url(#paint0_linear_506_27199)"/>
                                <path d="M32.3511 22.7334C32.3698 21.7785 32.7623 20.8691 33.4443 20.2004C34.1262 19.5318 35.0431 19.1572 35.9982 19.1572C36.9533 19.1572 37.8702 19.5318 38.5522 20.2004C39.2341 20.8691 39.6266 21.7785 39.6453 22.7334V38.5045C39.6266 39.4594 39.2341 40.3688 38.5522 41.0375C37.8702 41.7061 36.9533 42.0807 35.9982 42.0807C35.0431 42.0807 34.1262 41.7061 33.4443 41.0375C32.7623 40.3688 32.3698 39.4594 32.3511 38.5045V22.7334ZM32.4116 47.3104C32.4992 46.8882 32.7085 46.5007 33.0136 46.1959C33.3186 45.8911 33.7062 45.6821 34.1286 45.5948C35.3704 45.4027 36.6344 45.4027 37.8763 45.5948C38.2984 45.6824 38.6857 45.8916 38.9904 46.1968C39.295 46.5019 39.5036 46.8895 39.5905 47.3119C39.7817 48.5533 39.7817 49.8167 39.5905 51.0581C39.5024 51.4801 39.293 51.8671 38.988 52.1716C38.6829 52.4762 38.2955 52.685 37.8734 52.7723C37.2545 52.8706 36.6284 52.9176 36.0017 52.9129C35.3741 52.9175 34.7471 52.8705 34.1272 52.7723C33.705 52.6848 33.3177 52.4755 33.0131 52.1704C32.7085 51.8653 32.4998 51.4776 32.413 51.0553C32.2217 49.8139 32.2217 48.5505 32.413 47.309L32.4116 47.3104Z" fill="url(#paint1_linear_506_27199)"/>
                            </g>
                            <defs>
                                <linearGradient id="paint0_linear_506_27199" x1="56.3123" y1="56.3103" x2="15.6927" y2="15.6908" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#EF3739"/>
                                    <stop offset="0.54" stop-color="#EF3739"/>
                                    <stop offset="1" stop-color="#FF8C8B"/>
                                </linearGradient>
                                <linearGradient id="paint1_linear_506_27199" x1="45.3969" y1="45.765" x2="26.6023" y2="26.9719" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FFD2D2"/>
                                    <stop offset="0.57" stop-color="white"/>
                                    <stop offset="1" stop-color="white"/>
                                </linearGradient>
                                <clipPath id="clip0_506_27199">
                                    <rect width="72" height="72" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    
                    <!-- Heading -->
                    <div style="display: flex; width: 584px; height: 21px; flex-direction: column; justify-content: center; color: #434343; font-family: Geist, sans-serif; font-size: 18px; font-style: normal; font-weight: 600; line-height: 120%; letter-spacing: -0.36px;">Are you sure you want to delete your account?</div>
                    
                    <!-- Warning List with Bullet Points -->
                    <div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex;">
                        <div style="align-self: stretch; color: #6A7282; font-family: Inter, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; display: flex; align-items: flex-start; gap: 8px;">
                            <span style="color: #6A7282; margin-right: 8px;">•</span>
                            <span>Your subscription will be canceled immediately</span>
                        </div>
                        <div style="align-self: stretch; color: #6A7282; font-family: Inter, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; display: flex; align-items: flex-start; gap: 8px;">
                            <span style="color: #6A7282; margin-right: 8px;">•</span>
                            <span>Your data will be deleted permanently</span>
                        </div>
                        <div style="align-self: stretch; color: #6A7282; font-family: Inter, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; display: flex; align-items: flex-start; gap: 8px;">
                            <span style="color: #6A7282; margin-right: 8px;">•</span>
                            <span>All users, products, and transactions data will be removed</span>
                        </div>
                        <div style="align-self: stretch; color: #6A7282; font-family: Inter, sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 150%; display: flex; align-items: flex-start; gap: 8px;">
                            <span style="color: #6A7282; margin-right: 8px;">•</span>
                            <span>This action cannot be undone</span>
                        </div>
                    </div>
                </div>
                
                <!-- DELETE Confirmation Input (40px gap from above) -->
                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px; align-self: stretch; margin-top: 40px;">
                    <div style="display: flex; height: 21px; flex-direction: row; align-items: center; justify-content: flex-start; align-self: stretch; white-space: nowrap;">
                        <span style="color: #030712; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">Type&nbsp;</span>
                        <span style="color: #F14437; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">DELETE&nbsp;</span>
                        <span style="color: #030712; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">to Confirm&nbsp;</span>
                    </div>
                    <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 12px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                        <input type="text" id="delete-confirmation-input" placeholder="Type DELETE here" style="flex: 1 0 0; border: none; outline: none; color: #6A7282; font-family: Geist, sans-serif; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px; background: transparent; padding: 0;" />
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div style="display: flex; padding: 24px; align-items: flex-start; gap: 12px; align-self: stretch; border-top: 1px solid #E5E7EB;">
                <button type="button" class="btn-cancel-modal" data-dismiss="modal" style="display: flex; height: 40px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;">
                    <div style="color: #030712; text-align: center; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">Cancel</div>
                </button>
                <button type="button" id="confirm-delete-btn" disabled style="display: flex; height: 40px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 10px; border-top: 1px solid rgba(255, 255, 255, 0.30); background: #F14437; cursor: pointer; opacity: 0.5;">
                    <div style="color: #FFF; text-align: center; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.14px;">Cancel Subscription & Delete Account</div>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add Card Modal -->
<div id="add-card-modal" tabindex="-1" role="dialog" aria-labelledby="addCardModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" class="modal fade text-left">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content-wrapper" style="display: flex; flex-direction: column; align-items: flex-start; border-radius: 16px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 24px 48px 0 rgba(17, 12, 34, 0.12), 0 8px 16px 0 rgba(17, 12, 34, 0.08); width: 100%;">

            <!-- Modal Header -->
            <div style="display: flex; padding: 24px; align-items: center; gap: 16px; align-self: stretch; border-bottom: 1px solid #E5E7EB;">
                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                    <div style="color: #030712; font-family: 'Public Sans', sans-serif; font-size: 20px; font-style: normal; font-weight: 600; line-height: normal; letter-spacing: -0.2px;">Add New Card</div>
                    <div style="color: #6A7282; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 21px;">Add a payment method for your subscription</div>
                </div>
                <button type="button" data-dismiss="modal" aria-label="Close" style="display: flex; width: 32px; height: 32px; justify-content: center; align-items: center; border-radius: 8px; border: 1px solid #E5E7EB; background: #FFF; cursor: pointer;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div style="display: flex; padding: 24px; flex-direction: column; align-items: flex-start; gap: 20px; align-self: stretch;">
                <form id="add-card-form" style="width: 100%; display: flex; flex-direction: column; gap: 16px;">
                    <!-- Card Element Container -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="color: #030712; font-family: Geist, sans-serif; font-size: 14px; font-weight: 500;">Card Information</label>
                        <div id="card-element" style="padding: 12px; border-radius: 8px; border: 1px solid #E5E7EB; background: #FFF;"></div>
                        <div id="card-errors" style="color: #D54033; font-size: 12px; font-family: Geist, sans-serif; margin-top: 4px; display: none;"></div>
                    </div>

                    <!-- Set as Default Checkbox -->
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" id="set-as-default" style="width: 16px; height: 16px; cursor: pointer;">
                        <label for="set-as-default" style="color: #030712; font-family: Geist, sans-serif; font-size: 14px; font-weight: 400; cursor: pointer; margin: 0;">Set as default payment method</label>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div style="display: flex; padding: 24px; align-items: flex-start; gap: 12px; align-self: stretch; border-top: 1px solid #E5E7EB;">
                <button type="button" data-dismiss="modal" style="display: flex; height: 40px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; cursor: pointer;">
                    <span style="color: #030712; font-family: 'Public Sans', sans-serif; font-size: 14px; font-weight: 500;">Cancel</span>
                </button>
                <button type="button" id="submit-card-btn" style="display: flex; height: 40px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; flex: 1 0 0; border-radius: 10px; background: #2196F3; cursor: pointer; border: none;">
                    <span style="color: #FFF; font-family: 'Public Sans', sans-serif; font-size: 14px; font-weight: 500;">Add Card</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Powertranz Info Modal -->
<div id="powertranz-info-modal" tabindex="-1" role="dialog" aria-labelledby="powertranzInfoModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 20px 60px rgba(149, 157, 165, 0.25);">
            <!-- Modal Header -->
            <div class="modal-header" style="border-bottom: 1px solid #E5E7EB; padding: 24px;">
                <h5 class="modal-title" id="powertranzInfoModalLabel" style="font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 500; font-size: 18px; color: #030712; margin: 0;">
                    Powertranz (Payment Gateway) — quick intro for merchants
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="border: none; background: none; font-size: 20px; color: #6B7280; padding: 0; margin: 0; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                    <span aria-hidden="true" style="font-size: 24px; line-height: 1;">×</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body" style="padding: 24px;">
                <div style="margin-bottom: 24px;">
                    <p style="margin: 0 0 16px 0; color: #374151; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 16px; line-height: 1.5;">
                        <strong>Powertranz</strong> (formerly First Atlantic Commerce) is a multi-currency payment gateway built for the Caribbean and Central America, founded in 1998 and headquartered in Bermuda.
                    </p>

                    <p style="margin: 0 0 16px 0; color: #374151; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 16px; line-height: 1.5;">
                        It's integrated with <strong>20+ acquiring banks/processors across 30 countries</strong> (plus 80+ shopping carts & plug-ins), helping merchants accept cards online through one integration.
                    </p>
                </div>

                <div style="margin-bottom: 24px;">
                    <h6 style="margin: 0 0 12px 0; color: #030712; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 600; font-size: 16px;">
                        What it lets you do
                    </h6>
                    <p style="margin: 0 0 8px 0; color: #374151; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.5;">
                        Accept Visa, Mastercard, American Express, Discover online (and related security/fraud tools).
                    </p>
                    <p style="margin: 0; color: #374151; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.5;">
                        Powertranz says it powers <strong>10,000+ merchants</strong> across the region.
                    </p>
                </div>

                <div style="margin-bottom: 24px;">
                    <h6 style="margin: 0 0 12px 0; color: #030712; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 600; font-size: 16px;">
                        Common markets served (examples; availability can vary by bank/acquirer)
                    </h6>
                    <p style="margin: 0; color: #374151; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.5;">
                        Antigua & Barbuda, Aruba, Bahamas, Barbados, Belize, Costa Rica, Dominica, Dominican Republic, El Salvador, Grenada, Guatemala, Honduras, Jamaica, Nicaragua, Panama, Saint Kitts & Nevis, Saint Lucia, Saint Vincent & the Grenadines, Suriname, Trinidad & Tobago, US Virgin Islands.
                    </p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer" style="border-top: 1px solid #E5E7EB; padding: 20px 24px; gap: 12px; justify-content: space-between;">
                <button type="button" class="btn" data-dismiss="modal" style="flex: 1; height: 48px; background: #2196F3; color: white; border: none; border-radius: 12px; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 500; font-size: 14px; cursor: pointer; transition: all 0.2s ease;" onclick="$('#powertranz-info-modal').modal('hide'); $('#powertranz-integration-modal').modal('show');">
                    Login
                </button>
                <button type="button" class="btn" style="flex: 1; height: 48px; background: white; color: #030712; border: 1px solid #E5E7EB; border-radius: 12px; font-family: 'Geist', 'Geist Sans Variable', 'Geist Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-weight: 500; font-size: 14px; cursor: pointer; transition: all 0.2s ease;" onclick="window.open('https://powertranz.com', '_blank');">
                    Create Account
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Powertranz Integration Modal -->
<div id="powertranz-integration-modal" tabindex="-1" role="dialog" aria-labelledby="powertranzModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" class="modal fade text-left" style="z-index: 99999 !important;">
    <div role="document" class="modal-dialog modal-dialog-centered" style="z-index: 99999 !important; pointer-events: auto !important;">
        <div class="modal-content" style="width: 656px; background: white; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; display: inline-flex; max-width: 100%; margin: auto; pointer-events: auto !important; position: relative; z-index: 99999;">
            <!-- Modal Header -->
            <div style="align-self: stretch; padding: 24px; border-bottom: 1px #E5E7EB solid; justify-content: space-between; align-items: center; display: inline-flex">
                <div style="flex: 1 1 0; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 18px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21.60px; word-wrap: break-word">Powertranz Payment Gateway Configuration</div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="width: 20px; height: 20px; position: relative; overflow: hidden; background: transparent; border: none; padding: 0; cursor: pointer;">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="position: absolute; left: 5px; top: 5px;">
                        <path d="M5 5L15 15M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            {!! Form::open(['route' => 'setting.generalStore', 'files' => true, 'method' => 'post', 'id' => 'powertranz-form', 'style' => 'width: 100%; display: flex; flex-direction: column;']) !!}
            <!-- Modal Body -->
            <div style="align-self: stretch; padding: 24px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: flex; width: 100%;">
                <!-- Info Banner -->
                <div style="align-self: stretch; height: 36px; padding-left: 12px; padding-right: 12px; padding-top: 8px; padding-bottom: 8px; background: #F3F3F3; border-radius: 4px; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex">
                    <div style="flex: 1 1 0; justify-content: center; display: flex; flex-direction: column; color: #434343; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500; line-height: 21px; word-wrap: break-word">Configure your Powertranz payment gateway settings below:</div>
                </div>
                
                <!-- First Row: Powertranz ID and Password -->
                <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
                    <!-- Powertranz ID -->
                    <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                        <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Powertranz ID</div>
                        <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                            <input type="text" name="powertranz_id" id="powertranz_id" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_id}}@endif" placeholder="Enter your ID" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                        </div>
                    </div>
                    
                    <!-- Powertranz Password -->
                    <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                        <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Powertranz Password</div>
                        <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                            <input type="password" name="powertranz_password" id="powertranz_password" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_password}}@endif" placeholder="Enter your Password" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                        </div>
                    </div>
                </div>
                
                <!-- Second Row: Hosted Page PageSet and Page Name -->
                <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
                    <!-- Hosted Page PageSet -->
                    <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                        <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Hosted Page PageSet</div>
                        <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                            <span style="color: #6A7282; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; word-wrap: break-word; white-space: nowrap;">PTZ/</span>
                            <input type="text" name="powertranz_hosted_page" id="powertranz_hosted_page" class="form-control" value="@if($lims_general_setting_data && $lims_general_setting_data->powertranz_hosted_page){{ str_replace('PTZ/', '', $lims_general_setting_data->powertranz_hosted_page) }}@endif" placeholder="TEST2" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                        </div>
                        <div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex">
                            <div style="flex: 1 1 0; justify-content: flex-start; align-items: center; gap: 6px; display: flex">
                                <div style="width: 16px; height: 16px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M7.9987 14.6668C4.3168 14.6668 1.33203 11.682 1.33203 8.00016C1.33203 4.31826 4.3168 1.3335 7.9987 1.3335C11.6806 1.3335 14.6654 4.31826 14.6654 8.00016C14.6654 11.682 11.6806 14.6668 7.9987 14.6668ZM7.9987 13.3335C10.9442 13.3335 13.332 10.9457 13.332 8.00016C13.332 5.05464 10.9442 2.66683 7.9987 2.66683C5.05318 2.66683 2.66536 5.05464 2.66536 8.00016C2.66536 10.9457 5.05318 13.3335 7.9987 13.3335ZM7.33203 10.0002H8.66536V11.3335H7.33203V10.0002ZM7.33203 4.66683H8.66536V8.66683H7.33203V4.66683Z" fill="#4A5565"/>
                                    </svg>
                                </div>
                                <div style="flex: 1 1 0; color: #4A5565; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400; line-height: 21px; word-wrap: break-word">Full PageSet will be: PTZ/[your_input]</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Page Name -->
                    <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                        <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Page Name</div>
                        <div style="display: flex; height: 48px; padding: 8px 12px; align-items: center; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                            <input type="text" name="powertranz_page_name" id="powertranz_page_name" class="form-control" value="@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_page_name}}@endif" placeholder="Enter your Page Name" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 400; background: transparent; padding: 0;" />
                        </div>
                    </div>
                </div>
                
                <!-- Third Row: Powertranz Details -->
                <div style="align-self: stretch; justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
                    <div style="flex: 1 1 0; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 6px; display: inline-flex">
                        <div style="align-self: stretch; height: 21px; justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 14px; font-family: Public Sans, sans-serif; font-weight: 500; word-wrap: break-word">Powertranz Details</div>
                        <div style="display: flex; height: 120px; padding: 12px; align-items: flex-start; gap: 8px; align-self: stretch; border-radius: 10px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);">
                            <textarea name="powertranz_details" id="powertranz_details" class="form-control" rows="4" placeholder="Enter your Powertranz Details" style="flex: 1 1 0; border: none; outline: none; color: #030712; font-size: 16px; font-family: Inter Tight, sans-serif; font-weight: 400; line-height: 24px; background: transparent; padding: 0; resize: none;">@if($lims_general_setting_data){{$lims_general_setting_data->powertranz_details}}@endif</textarea>
                        </div>
                    </div>
                </div>
                <!-- Copy all other hidden fields from main form -->
                <input type="hidden" name="site_title" value="@if($lims_general_setting_data){{$lims_general_setting_data->site_title}}@endif">
                <input type="hidden" name="company_name" value="@if($lims_general_setting_data){{$lims_general_setting_data->company_name}}@endif">
                <input type="hidden" name="vat_registration_number" value="@if($lims_general_setting_data){{$lims_general_setting_data->vat_registration_number}}@endif">
                <input type="hidden" name="timezone" value="@if($lims_general_setting_data){{env('APP_TIMEZONE')}}@endif">
                <input type="hidden" name="without_stock" value="no">
                <input type="hidden" name="is_packing_slip" value="0">
                <input type="hidden" name="currency" id="modal_currency" value="@if($lims_general_setting_data){{$lims_general_setting_data->currency}}@endif">
                <input type="hidden" name="currency_position" id="modal_currency_position" value="@if($lims_general_setting_data){{$lims_general_setting_data->currency_position}}@endif">
                <input type="hidden" name="decimal" value="@if($lims_general_setting_data){{$lims_general_setting_data->decimal}}@endif">
                <input type="hidden" name="staff_access" value="@if($lims_general_setting_data){{$lims_general_setting_data->staff_access}}@endif">
                <input type="hidden" name="invoice_format" value="standard">
                <input type="hidden" name="date_format" value="@if($lims_general_setting_data){{$lims_general_setting_data->date_format}}@endif">
                <input type="hidden" name="developed_by" value="@if($lims_general_setting_data){{$lims_general_setting_data->developed_by}}@endif">
                <input type="hidden" name="expiry_type" value="@if($lims_general_setting_data){{$lims_general_setting_data->expiry_type}}@endif">
                <input type="hidden" name="expiry_value" value="@if($lims_general_setting_data){{$lims_general_setting_data->expiry_value}}@endif">
                <input type="hidden" name="app_key" value="@if($lims_general_setting_data){{$lims_general_setting_data->app_key}}@endif">
                <input type="hidden" name="default_tax_rate" id="modal_default_tax_rate" value="@if($lims_general_setting_data){{$lims_general_setting_data->default_tax_rate ?? '0'}}@endif">
                <input type="hidden" name="default_discount_type" id="modal_default_discount_type" value="@if($lims_general_setting_data){{$lims_general_setting_data->default_discount_type ?? 'Flat'}}@endif">
                <input type="hidden" name="default_discount_value" id="modal_default_discount_value" value="@if($lims_general_setting_data){{$lims_general_setting_data->default_discount_value ?? '0'}}@endif">
            </div>
            
            <!-- Modal Footer -->
            <div style="align-self: stretch; padding: 24px; border-top: 1px #E5E7EB solid; justify-content: flex-start; align-items: flex-start; gap: 12px; display: inline-flex">
                <button type="button" class="btn-cancel-powertranz" data-dismiss="modal" style="flex: 1 1 0; height: 48px; padding-left: 24px; padding-right: 24px; background: white; box-shadow: 0px 1.5px 0.5px rgba(255, 255, 255, 0.30) inset; overflow: hidden; border-radius: 12px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: center; align-items: center; gap: 8px; display: flex; border: none; cursor: pointer;">
                    <div style="text-align: center; color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">Cancel</div>
                </button>
                <button type="submit" style="flex: 1 1 0; height: 48px; padding-left: 24px; padding-right: 24px; background: #2D71F8; box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05); overflow: hidden; border-radius: 12px; border: none; border-top: 1px rgba(255, 255, 255, 0.30) solid; justify-content: center; align-items: center; gap: 8px; display: flex; cursor: pointer;">
                    <div style="text-align: center; color: white; font-size: 16px; font-family: Geist, sans-serif; font-weight: 500; word-wrap: break-word">Add Integration</div>
                </button>
            </div>
            
            {!! Form::close() !!}
        </div>
    </div>
</div>

<!-- Subscription Card Collection Modal -->
<div id="subscription-card-modal" tabindex="-1" role="dialog" aria-labelledby="subscriptionCardModalLabel" aria-hidden="true" class="modal fade text-left">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content-wrapper" style="display: flex; flex-direction: column; align-items: flex-start; border-radius: 16px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 24px 48px 0 rgba(17, 12, 34, 0.12), 0 8px 16px 0 rgba(17, 12, 34, 0.08); width: 100%;">
            <!-- Modal Header -->
            <div style="display: flex; padding: 24px; align-items: center; gap: 16px; align-self: stretch; border-bottom: 1px solid #E5E7EB;">
                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 4px; flex: 1 0 0;">
                    <div style="color: #030712; font-family: 'Public Sans', sans-serif; font-size: 20px; font-style: normal; font-weight: 600; line-height: normal; letter-spacing: -0.2px;" id="subscription-modal-title">Subscribe to Plan</div>
                    <div style="color: #6A7282; font-family: 'Public Sans', sans-serif; font-size: 14px; font-style: normal; font-weight: 400; line-height: 21px;" id="subscription-modal-subtitle">Enter your payment details to start your subscription</div>
                </div>
                <button type="button" onclick="closeSubscriptionModal()" aria-label="Close" style="display: flex; width: 32px; height: 32px; justify-content: center; align-items: center; border-radius: 8px; border: 1px solid #E5E7EB; background: #FFF; cursor: pointer;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 20px; align-self: stretch; padding: 24px;">
                <!-- Plan Summary -->
                <div style="display: flex; flex-direction: column; gap: 8px; align-self: stretch; padding: 16px; background: #F9FAFB; border-radius: 8px;">
                    <div style="color: #030712; font-size: 16px; font-family: Geist, sans-serif; font-weight: 600;" id="subscription-plan-name">Plan Name</div>
                    <div style="color: #6A7282; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400;" id="subscription-plan-price">$0/month</div>
                </div>
                
                <!-- Card Element -->
                <div style="display: flex; flex-direction: column; gap: 8px; align-self: stretch;">
                    <label style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 500;">Card Details</label>
                    <div id="subscription-card-element" style="padding: 12px; border: 1px solid #E5E7EB; border-radius: 8px; background: #FFF;">
                        <!-- Stripe Elements will mount here -->
                    </div>
                    <div id="subscription-card-errors" style="color: #D54033; font-size: 12px; font-family: Geist, sans-serif; margin-top: 4px; display: none;"></div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div style="display: flex; padding: 24px; align-items: flex-start; gap: 12px; align-self: stretch; border-top: 1px solid #E5E7EB;">
                <button type="button" onclick="closeSubscriptionModal()" style="flex: 1 1 0; height: 48px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF; cursor: pointer;">
                    <div style="color: #030712; text-align: center; font-family: Geist, sans-serif; font-size: 14px; font-weight: 500;">Cancel</div>
                </button>
                <button type="button" id="subscription-submit-btn" onclick="processSubscriptionPayment()" style="flex: 1 1 0; height: 48px; padding: 0 20px; justify-content: center; align-items: center; gap: 8px; border-radius: 12px; border: none; background: #2D71F8; cursor: pointer;">
                    <div style="color: #FFF; text-align: center; font-family: Geist, sans-serif; font-size: 14px; font-weight: 500;">Subscribe</div>
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script src="https://js.stripe.com/v3/"></script>
<script type="text/javascript">
    $("ul#setting").siblings('a').attr('aria-expanded','true');
    $("ul#setting").addClass("show");
    $("ul#setting #account-setting-menu").addClass("active");

    // Handle logo image loading errors
    function handleLogoError(img) {
        var container = $('#logo-preview-container');
        container.css('padding', '19.2px');
        container.html('<div id="logo-placeholder" style="width: 25.6px; height: 25.6px; flex-shrink: 0;"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none"><path d="M21.3323 23.4669H4.26562V21.3336C4.26562 18.3881 6.65344 16.0002 9.59896 16.0002H15.999C18.9445 16.0002 21.3323 18.3881 21.3323 21.3336V23.4669ZM12.799 13.8669C9.26433 13.8669 6.39896 11.0015 6.39896 7.46689C6.39896 3.93227 9.26433 1.06689 12.799 1.06689C16.3336 1.06689 19.199 3.93227 19.199 7.46689C19.199 11.0015 16.3336 13.8669 12.799 13.8669Z" fill="#6A7282"/></svg></div>');
        
        // Show Upload button, hide Remove button
        var removeBtn = $('#remove-logo-btn');
        if (removeBtn.length > 0) {
            removeBtn.replaceWith('<label for="site_logo" style="display: flex; height: 36px; padding: 0 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 9px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer; margin: 0;"><div style="color: #030712; text-align: center; font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">Upload</div></label>');
        }
    }

    // Logo preview functionality
    $('#site_logo').on('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            // Validate file type
            var validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Please select a valid image file (PNG or JPG)');
                $(this).val('');
                return;
            }
            
            // Validate file size (10 MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('File size must be less than 10 MB');
                $(this).val('');
                return;
            }
            
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = new Image();
                img.onload = function() {
                    // Validate minimum size (400x400)
                    if (this.width < 400 || this.height < 400) {
                        alert('Image must be at least 400px by 400px');
                        $('#site_logo').val('');
                        return;
                    }
                    
                    // Update preview
                    var previewContainer = $('#logo-preview-container');
                    previewContainer.css('padding', '0');
                    previewContainer.html('<img id="logo-preview" src="' + e.target.result + '" alt="Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 100px; position: absolute; top: 0; left: 0;">');
                    
                    // Show Remove button, hide Upload button
                    var uploadLabel = $('label[for="site_logo"]');
                    if (uploadLabel.length > 0 && $('#remove-logo-btn').length === 0) {
                        uploadLabel.replaceWith('<button type="button" id="remove-logo-btn" style="display: flex; height: 36px; padding: 0 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 9px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer;"><div style="color: #D54033; text-align: center; font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">Remove</div></button>');
                    }
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Handle Remove logo button
    $(document).on('click', '#remove-logo-btn', function() {
        // Clear file input
        $('#site_logo').val('');
        
        // Reset preview container
        var previewContainer = $('#logo-preview-container');
        previewContainer.css('padding', '19.2px');
        previewContainer.html('<div style="width: 25.6px; height: 25.6px; flex-shrink: 0;"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none"><path d="M21.3323 23.4669H4.26562V21.3336C4.26562 18.3881 6.65344 16.0002 9.59896 16.0002H15.999C18.9445 16.0002 21.3323 18.3881 21.3323 21.3336V23.4669ZM12.799 13.8669C9.26433 13.8669 6.39896 11.0015 6.39896 7.46689C6.39896 3.93227 9.26433 1.06689 12.799 1.06689C16.3336 1.06689 19.199 3.93227 19.199 7.46689C19.199 11.0015 16.3336 13.8669 12.799 13.8669Z" fill="#6A7282"/></svg></div>');
        
        // Show Upload button, hide Remove button
        var removeBtn = $('#remove-logo-btn');
        if (removeBtn.length > 0) {
            removeBtn.replaceWith('<label for="site_logo" style="display: flex; height: 36px; padding: 0 16px; justify-content: center; align-items: center; gap: 8px; border-radius: 9px; border: 1px solid #E5E7EB; background: #FFF; box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset; cursor: pointer; margin: 0;"><div style="color: #030712; text-align: center; font-family: Geist, sans-serif; font-size: 12px; font-style: normal; font-weight: 500; line-height: normal; letter-spacing: -0.12px;">Upload</div></label>');
        }
    });

    // Tab switching functionality
    $('.account-tab').on('click', function() {
        var tabId = $(this).attr('id');
        var tabName = tabId.replace('tab-', '');
        
        // Remove active class from all tabs
        $('.account-tab').removeClass('active').css({
            'background': 'transparent',
            'box-shadow': 'none',
            'outline': 'none'
        });
        
        // Add active class to clicked tab
        $(this).addClass('active').css({
            'background': 'white',
            'box-shadow': '0px 1px 2px rgba(0, 0, 0, 0.10)',
            'outline': '1px #F5F5F5 solid',
            'outline-offset': '-1px'
        });
        
        // Hide all tab contents
        $('.tab-content').hide();
        
        // Show selected tab content
        $('#tab-content-' + tabName).show();
    });

    // Check URL parameters to activate specific tab
    $(document).ready(function() {
        var urlParams = new URLSearchParams(window.location.search);
        var tabParam = urlParams.get('tab');
        var isExpired = urlParams.get('expired') === '1' || $('body').hasClass('subscription-locked');

        if (tabParam === 'subscriptions' || isExpired) {
            $('#tab-subscriptions').click();
        }

        if (isExpired) {
            $('.account-tab:not([data-allow-expired="1"])').off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            });
        }
    });

    // Initialize selectpickers (if any remain)
    $('.selectpicker').selectpicker('refresh');

    // Custom Timezone Dropdown
    $('#timezone-trigger').on('click', function(e) {
        e.stopPropagation();
        var dropdown = $('#timezone-dropdown');
        var isVisible = dropdown.is(':visible');
        
        // Close all other dropdowns
        $('.custom-dropdown').not(dropdown).hide();
        
        // Toggle this dropdown
        if (isVisible) {
            dropdown.hide();
        } else {
            dropdown.css('display', 'flex').show();
        }
    });
    
    $('.timezone-option').on('click', function(e) {
        e.stopPropagation();
        var value = $(this).data('value');
        var label = $(this).find('div:last-child').text();
        
        // Update hidden input
        $('#timezone-input').val(value);
        $('input[name="timezone_hidden"]').val(value);
        
        // Update display
        $('#timezone-display').text(label);
        
        // Update radio buttons
        $('.timezone-option').each(function() {
            var optionValue = $(this).data('value');
            var radioDiv = $(this).find('div[data-active]');
            if (optionValue === value) {
                radioDiv.attr('data-active', 'True').css({
                    'background': '#2D71F8',
                    'box-shadow': 'none',
                    'border': 'none'
                }).html('<div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>');
            } else {
                radioDiv.attr('data-active', 'False').css({
                    'background': 'white',
                    'box-shadow': '0px 1px 1.5px rgba(44, 54, 53, 0.03)',
                    'border': '1px #E5E7EB solid'
                }).html('');
            }
        });
        
        // Close dropdown
        $('#timezone-dropdown').hide();
    });
    
    // Custom Date Format Dropdown
    $('#date-format-trigger').on('click', function(e) {
        e.stopPropagation();
        var dropdown = $('#date-format-dropdown');
        var isVisible = dropdown.is(':visible');
        
        // Close all other dropdowns
        $('.custom-dropdown').not(dropdown).hide();
        
        // Toggle this dropdown
        if (isVisible) {
            dropdown.hide();
        } else {
            dropdown.css('display', 'flex').show();
        }
    });
    
    $('.date-format-option').on('click', function(e) {
        e.stopPropagation();
        var value = $(this).data('value');
        var label = $(this).find('div:last-child').text();
        
        // Update hidden input
        $('#date-format-input').val(value);
        $('input[name="date_format_hidden"]').val(value);
        
        // Update display
        $('#date-format-display').text(label);
        
        // Update radio buttons
        $('.date-format-option').each(function() {
            var optionValue = $(this).data('value');
            var radioDiv = $(this).find('div[data-active]');
            if (optionValue === value) {
                radioDiv.attr('data-active', 'True').css({
                    'background': '#2D71F8',
                    'box-shadow': 'none',
                    'border': 'none'
                }).html('<div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>');
            } else {
                radioDiv.attr('data-active', 'False').css({
                    'background': 'white',
                    'box-shadow': '0px 1px 1.5px rgba(44, 54, 53, 0.03)',
                    'border': '1px #E5E7EB solid'
                }).html('');
            }
        });
        
        // Close dropdown
        $('#date-format-dropdown').hide();
    });
    
    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#timezone-trigger, #timezone-dropdown').length) {
            $('#timezone-dropdown').hide();
        }
        if (!$(e.target).closest('#date-format-trigger, #date-format-dropdown').length) {
            $('#date-format-dropdown').hide();
        }
    });
    
    // Custom Staff Access Dropdown
    $('#staff-access-trigger').on('click', function(e) {
        e.stopPropagation();
        var dropdown = $('#staff-access-dropdown');
        var isVisible = dropdown.is(':visible');
        
        // Close all other dropdowns
        $('.custom-dropdown').not(dropdown).hide();
        
        // Toggle this dropdown
        if (isVisible) {
            dropdown.hide();
        } else {
            dropdown.css('display', 'flex').show();
        }
    });
    
    $('.staff-access-option').on('click', function(e) {
        e.stopPropagation();
        var value = $(this).data('value');
        var label = $(this).find('div:last-child').text();
        
        // Update hidden input
        $('#staff-access-input').val(value);
        $('input[name="staff_access_hidden"]').val(value);
        
        // Update display
        $('#staff-access-display').text(label);
        
        // Update radio buttons
        $('.staff-access-option').each(function() {
            var optionValue = $(this).data('value');
            var radioDiv = $(this).find('div[data-active]');
            if (optionValue === value) {
                radioDiv.attr('data-active', 'True').css({
                    'background': '#2D71F8',
                    'box-shadow': 'none',
                    'border': 'none'
                }).html('<div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>');
            } else {
                radioDiv.attr('data-active', 'False').css({
                    'background': 'white',
                    'box-shadow': '0px 1px 1.5px rgba(44, 54, 53, 0.03)',
                    'border': '1px #E5E7EB solid'
                }).html('');
            }
        });
        
        // Close dropdown
        $('#staff-access-dropdown').hide();
    });
    
    // Close staff access dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#staff-access-trigger, #staff-access-dropdown').length) {
            $('#staff-access-dropdown').hide();
        }
        if (!$(e.target).closest('#expiry-type-trigger, #expiry-type-dropdown').length) {
            $('#expiry-type-dropdown').hide();
        }
        if (!$(e.target).closest('#default-discount-type-trigger, #default-discount-type-dropdown').length) {
            $('#default-discount-type-dropdown').hide();
        }
    });
    
    // Custom Expiry Type Dropdown
    $('#expiry-type-trigger').on('click', function(e) {
        e.stopPropagation();
        var dropdown = $('#expiry-type-dropdown');
        var isVisible = dropdown.is(':visible');
        
        // Close all other dropdowns
        $('.custom-dropdown').not(dropdown).hide();
        
        // Toggle this dropdown
        if (isVisible) {
            dropdown.hide();
        } else {
            dropdown.css('display', 'flex').show();
        }
    });
    
    $('.expiry-type-option').on('click', function(e) {
        e.stopPropagation();
        var value = $(this).data('value');
        var label = $(this).find('div:last-child').text();
        
        $('#expiry-type-input').val(value);
        $('#expiry-type-display').text(label);
        
        $('.expiry-type-option').each(function() {
            var optionValue = $(this).data('value');
            var radioDiv = $(this).find('div[data-active]');
            if (optionValue === value) {
                radioDiv.attr('data-active', 'True').css({
                    'background': '#2D71F8',
                    'box-shadow': 'none',
                    'border': 'none'
                }).html('<div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>');
            } else {
                radioDiv.attr('data-active', 'False').css({
                    'background': 'white',
                    'box-shadow': '0px 1px 1.5px rgba(44, 54, 53, 0.03)',
                    'border': '1px #E5E7EB solid'
                }).html('');
            }
        });
        
        $('#expiry-type-dropdown').hide();
    });
    
    // Custom Default Discount Type Dropdown
    $('#default-discount-type-trigger').on('click', function(e) {
        e.stopPropagation();
        var dropdown = $('#default-discount-type-dropdown');
        var isVisible = dropdown.is(':visible');
        
        // Close all other dropdowns
        $('.custom-dropdown').not(dropdown).hide();
        
        // Toggle this dropdown
        if (isVisible) {
            dropdown.hide();
        } else {
            dropdown.css('display', 'flex').show();
        }
    });
    
    $('.default-discount-type-option').on('click', function(e) {
        e.stopPropagation();
        var value = $(this).data('value');
        var label = $(this).find('div:last-child').text();
        
        $('#default-discount-type-input').val(value);
        $('#default-discount-type-display').text(label);
        
        $('.default-discount-type-option').each(function() {
            var optionValue = $(this).data('value');
            var radioDiv = $(this).find('div[data-active]');
            if (optionValue === value) {
                radioDiv.attr('data-active', 'True').css({
                    'background': '#2D71F8',
                    'box-shadow': 'none',
                    'border': 'none'
                }).html('<div style="width: 10px; height: 10px; left: 5px; top: 5px; position: absolute; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>');
            } else {
                radioDiv.attr('data-active', 'False').css({
                    'background': 'white',
                    'box-shadow': '0px 1px 1.5px rgba(44, 54, 53, 0.03)',
                    'border': '1px #E5E7EB solid'
                }).html('');
            }
        });
        
        $('#default-discount-type-dropdown').hide();
    });
    
    // Custom currency position radio button handling
    $('.currency-position-radio').on('click', function() {
        var value = $(this).data('value');
        $('input[name="currency_position"][value="' + value + '"]').prop('checked', true);
        
        // Update visual state
        $('.currency-position-radio').each(function() {
            var radioValue = $(this).data('value');
            if (radioValue === value) {
                $(this).css('background', '#2D71F8');
                if ($(this).find('div').length === 0) {
                    $(this).html('<div style="width: 12px; height: 12px; background: white; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.07); border-radius: 9999px"></div>');
                }
            } else {
                $(this).css('background', 'white');
                $(this).html('');
            }
        });
    });
    

    $('.theme-option').on('click', function() {
        $.get('general_setting/change-theme/' + $(this).data('color'), function(data) {
        });
        var style_link= $('#custom-style').attr('href').replace(/([^-]*)$/, $(this).data('color') );
        $('#custom-style').attr('href', style_link);
    });

    // Function to load subscription data
    // Global variables for subscription flow
    var subscriptionCardElement = null;
    var subscriptionCard = null;
    var selectedSubscriptionData = {
        packageId: null,
        packageName: null,
        subscriptionType: null,
        price: null
    };

    // Handle pricing option selection (weekly, monthly, yearly)
    function selectPricingOption(packageId, packageName, subscriptionType, price) {
        console.log('Pricing option selected:', packageId, packageName, subscriptionType, price);
        
        // Store selected subscription data
        selectedSubscriptionData = {
            packageId: packageId,
            packageName: packageName,
            subscriptionType: subscriptionType,
            price: price
        };
        
        // Update modal content
        var priceText = '';
        switch(subscriptionType) {
            case 'weekly':
                priceText = '$' + price.toLocaleString() + '/week';
                break;
            case 'monthly':
                priceText = '$' + price.toLocaleString() + '/month';
                break;
            case 'yearly':
                priceText = '$' + price.toLocaleString() + '/year';
                break;
        }
        
        $('#subscription-plan-name').text(packageName);
        $('#subscription-plan-price').text(priceText);
        $('#subscription-modal-title').text('Subscribe to ' + packageName);
        $('#subscription-modal-subtitle').text('Enter your payment details to start your ' + subscriptionType + ' subscription');
        
        // Show modal with specific options
        $('#subscription-card-modal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });

        // Ensure modal is interactive after opening
        setTimeout(function() {
            $('#subscription-card-modal').css('pointer-events', 'auto');
            $('#subscription-card-modal .modal-dialog').css('pointer-events', 'auto');
            $('#subscription-card-modal .modal-content-wrapper').css('pointer-events', 'auto');
            $('#subscription-card-modal .modal-content-wrapper *').css('pointer-events', 'auto');
            $('#subscription-card-element').css('pointer-events', 'auto');
            $('#subscription-card-element *').css('pointer-events', 'auto');
        }, 100);

        // Initialize Stripe Elements when modal is shown
        $('#subscription-card-modal').on('shown.bs.modal', function() {
            initializeSubscriptionCardElement();
        });
    }
    
    // Initialize Stripe Elements for subscription card
    function initializeSubscriptionCardElement() {
        // Initialize Stripe if not already initialized
        if (!window.stripe) {
            // Get Stripe publishable key
            var stripePublishableKey = '{{ $lims_general_setting_data->stripe_public_key ?? env("STRIPE_PUBLIC_KEY") }}';
            
            if (!stripePublishableKey) {
                alert('Stripe configuration error. Please contact support.');
                return;
            }
            
            // Initialize Stripe
            try {
                window.stripe = Stripe(stripePublishableKey);
                console.log('Stripe initialized in subscription modal');
            } catch (error) {
                console.error('Error initializing Stripe:', error);
                alert('Failed to initialize Stripe. Please refresh the page.');
                return;
            }
        }
        
        // Clear any existing element
        $('#subscription-card-element').empty();
        
        // Ensure element is visible and clickable
        $('#subscription-card-element').css({
            'pointer-events': 'auto',
            'position': 'relative',
            'z-index': '1064'
        });
        
        // Create Stripe Elements
        var elements = window.stripe.elements();
        subscriptionCardElement = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#030712',
                    fontFamily: 'Geist, sans-serif',
                    '::placeholder': {
                        color: '#9CA3AF',
                    },
                },
                invalid: {
                    color: '#D54033',
                },
            },
        });
        
        subscriptionCard = subscriptionCardElement;
        subscriptionCard.mount('#subscription-card-element');
        
        // Force Stripe iframe to be clickable after mount
        setTimeout(function() {
            $('#subscription-card-element iframe').css({
                'pointer-events': 'auto',
                'z-index': '1064'
            });
            $('#subscription-card-element *').css('pointer-events', 'auto');
        }, 200);
        
        // Handle real-time validation errors
        subscriptionCard.on('change', function(event) {
            var displayError = $('#subscription-card-errors');
            if (event.error) {
                displayError.text(event.error.message).show();
            } else {
                displayError.hide();
            }
        });
    }
    
    // Close subscription modal
    function closeSubscriptionModal() {
        $('#subscription-card-modal').modal('hide');

        // Clean up Stripe elements
        if (subscriptionCard) {
            subscriptionCard.unmount();
            subscriptionCard = null;
            subscriptionCardElement = null;
        }

        // Clear any errors
        $('#subscription-card-errors').hide();

        // Reset selected data
        selectedSubscriptionData = {
            packageId: null,
            packageName: null,
            subscriptionType: null,
            price: null
        };
    }
    
    // Process subscription payment
    async function processSubscriptionPayment() {
        if (!selectedSubscriptionData.packageId || !selectedSubscriptionData.subscriptionType) {
            alert('Please select a plan and pricing option first.');
            return;
        }
        
        if (!subscriptionCard) {
            alert('Card element not initialized. Please refresh and try again.');
            return;
        }
        
        // Disable submit button
        var submitBtn = $('#subscription-submit-btn');
        var originalText = submitBtn.find('div').text();
        submitBtn.prop('disabled', true);
        submitBtn.find('div').text('Processing...');
        $('#subscription-card-errors').hide();
        
        try {
            // Step 1: Create payment method from card
            var {paymentMethod, error: pmError} = await window.stripe.createPaymentMethod({
                type: 'card',
                card: subscriptionCard,
                billing_details: {
                    email: '{{ auth()->check() ? auth()->user()->email : "" }}',
                }
            });
            
            if (pmError) {
                $('#subscription-card-errors').text(pmError.message).show();
                submitBtn.prop('disabled', false);
                submitBtn.find('div').text(originalText);
                return;
            }
            
            console.log('Payment method created:', paymentMethod.id);
            
            // Step 2: Create payment intent (payment-first approach)
            var paymentResponse = await $.ajax({
                url: '{{ route("subscription.createFromTrial") }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                data: JSON.stringify({
                    package_id: selectedSubscriptionData.packageId,
                    subscription_type: selectedSubscriptionData.subscriptionType,
                    payment_method_id: paymentMethod.id
                })
            });
            
            if (paymentResponse.error) {
                throw new Error(paymentResponse.error);
            }
            
            console.log('Payment intent response:', paymentResponse);
            console.log('Client secret:', paymentResponse.client_secret);
            
            // Step 3: Confirm the payment intent (NON-NEGOTIABLE - handles 3DS/SCA)
            if (paymentResponse.client_secret) {
                console.log('Confirming payment intent...');
                
                var result = await window.stripe.confirmCardPayment(paymentResponse.client_secret, {
                    payment_method: paymentMethod.id
                });
                
                console.log('Payment confirmation result:', result);
                
                if (result.error) {
                    // Handle payment errors
                    var errorMessage = result.error.message || 'Payment failed. Please try again.';
                    
                    // Provide helpful error messages for common issues
                    if (result.error.code === 'card_declined') {
                        errorMessage = 'Your card was declined. Please try a different payment method.';
                    } else if (result.error.code === 'insufficient_funds') {
                        errorMessage = 'Insufficient funds. Please use a different card.';
                    } else if (result.error.code === 'expired_card') {
                        errorMessage = 'Your card has expired. Please use a different card.';
                    }
                    
                    $('#subscription-card-errors').text(errorMessage).show();
                    submitBtn.prop('disabled', false);
                    submitBtn.find('div').text(originalText);
                    return;
                }
                
                // Check if payment requires additional action (3DS/SCA)
                if (result.paymentIntent && result.paymentIntent.status === 'requires_action') {
                    // This should not happen with confirmCardPayment, but handle it just in case
                    console.warn('Payment requires additional action after confirmation');
                    $('#subscription-card-errors').text('Payment requires additional authentication. Please complete the verification.').show();
                    submitBtn.prop('disabled', false);
                    submitBtn.find('div').text(originalText);
                    return;
                }
                
                // Payment succeeded! Webhook will create subscription
                console.log('Payment succeeded! Subscription will be created by webhook.');
                console.log('Payment Intent Status:', result.paymentIntent?.status);
            } else {
                console.warn('No client_secret returned!');
                throw new Error('No client_secret received from server');
            }
            
            // Step 4: Success - show success message and reload
            var successMessage = paymentResponse.message || 'Payment successful! Your subscription is being activated...';
            var packageName = paymentResponse.package_name || selectedSubscriptionData.packageName;
            var subscriptionType = paymentResponse.subscription_type || selectedSubscriptionData.subscriptionType;
            
            // Close the subscription modal
            $('#subscription-card-modal').modal('hide');
            
            // Show success modal
            var successModal = $(
                '<div class="modal fade" id="subscription-success-modal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">' +
                '<div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">' +
                '<div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 24px 48px 0 rgba(17, 12, 34, 0.12);">' +
                '<div style="padding: 40px; text-align: center;">' +
                '<div style="width: 80px; height: 80px; margin: 0 auto 24px; background: #ECFDF5; border-radius: 50%; display: flex; align-items: center; justify-content: center;">' +
                '<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                '<path d="M20 32L12 24L14.12 21.88L20 27.76L33.88 13.88L36 16L20 32Z" fill="#10B981"/>' +
                '</svg>' +
                '</div>' +
                '<h4 style="color: #030712; font-family: Geist, sans-serif; font-weight: 600; font-size: 24px; margin-bottom: 12px;">Payment Successful!</h4>' +
                '<p style="color: #6A7282; font-family: Geist, sans-serif; font-size: 16px; line-height: 24px; margin-bottom: 8px;">' + successMessage + '</p>' +
                '<p style="color: #030712; font-family: Geist, sans-serif; font-size: 18px; font-weight: 600; margin-top: 16px;">' + packageName + ' (' + subscriptionType.charAt(0).toUpperCase() + subscriptionType.slice(1) + ')</p>' +
                '<p style="color: #6A7282; font-family: Geist, sans-serif; font-size: 14px; margin-top: 24px;">Your subscription is being activated. Refreshing...</p>' +
                '</div></div></div></div>'
            );
            
            $('body').append(successModal);
            $('#subscription-success-modal').modal('show');
            
            // Poll for subscription activation instead of fixed delay
            var pollCount = 0;
            var maxPolls = 30; // Poll for up to 30 seconds (30 polls * 1 second)
            var pollInterval = 1000; // Poll every 1 second
            
            var pollSubscriptionStatus = setInterval(function() {
                pollCount++;
                
                $.ajax({
                    url: '{{ route("setting.subscription.status") }}',
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        console.log('Subscription status check:', data);
                        
                        // Check if subscription is now active (not on trial anymore)
                        if (data.hasActiveSubscription && !data.isOnTrial && data.stripe_status === 'active') {
                            clearInterval(pollSubscriptionStatus);
                            console.log('Subscription activated! Reloading page...');
                            $('#subscription-success-modal').find('p').last().text('Subscription activated! Reloading...');
                            setTimeout(function() {
                                window.location.reload();
                            }, 500);
                        } else if (pollCount >= maxPolls) {
                            // Timeout - reload anyway (webhook might be delayed)
                            clearInterval(pollSubscriptionStatus);
                            console.log('Polling timeout - reloading page anyway');
                            $('#subscription-success-modal').find('p').last().text('Reloading page...');
                            setTimeout(function() {
                                window.location.reload();
                            }, 500);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error checking subscription status:', error);
                        // On error, continue polling or reload after max polls
                        if (pollCount >= maxPolls) {
                            clearInterval(pollSubscriptionStatus);
                            $('#subscription-success-modal').find('p').last().text('Reloading page...');
                            setTimeout(function() {
                                window.location.reload();
                            }, 500);
                        }
                    }
                });
            }, pollInterval);
            
        } catch (error) {
            console.error('Subscription error:', error);
            var errorMsg = 'Failed to create subscription';
            if (error.responseJSON && error.responseJSON.error) {
                errorMsg = error.responseJSON.error;
            } else if (error.message) {
                errorMsg = error.message;
            } else if (error.responseText) {
                try {
                    var errorData = JSON.parse(error.responseText);
                    if (errorData.error) {
                        errorMsg = errorData.error;
                    } else if (errorData.message) {
                        errorMsg = errorData.message;
                    }
                } catch(e) {
                    // Keep default message
                }
            }
            $('#subscription-card-errors').text(errorMsg).show();
            submitBtn.prop('disabled', false);
            submitBtn.find('div').text(originalText);
        }
    }


    function loadSubscriptionData() {
        @if(config('database.connections.saleprosaas_landlord'))
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("package.fetchData", $lims_general_setting_data->package_id)}}',
            success: function(data) {
                // Update general settings tab
                $("#package-name").text(data['name']);
                $("#monthly-fee").text(data['monthly_fee']);
                $("#yearly-fee").text(data['yearly_fee']);

                if(data['number_of_warehouse'])
                    $("#number-of-warehouse").text(data['number_of_warehouse']);
                else
                    $("#number-of-warehouse").text('Unlimited');

                if(data['number_of_product'])
                    $("#number-of-product").text(data['number_of_product']);
                else
                    $("#number-of-product").text('Unlimited');

                if(data['number_of_invoice'])
                    $("#number-of-invoice").text(data['number_of_invoice']);
                else
                    $("#number-of-invoice").text('Unlimited');

                if(data['number_of_user_account'])
                    $("#number-of-user-account").text(data['number_of_user_account']);
                else
                    $("#number-of-user-account").text('Unlimited');

                if(data['number_of_employee'])
                    $("#number-of-employee").text(data['number_of_employee']);
                else
                    $("#number-of-employee").text('Unlimited');
                
                // Update subscriptions tab
                $("#package-name-subscription").text(data['name']);
                $("#monthly-fee-subscription").text(data['monthly_fee']);
                $("#yearly-fee-subscription").text(data['yearly_fee']);

                if(data['number_of_warehouse'])
                    $("#number-of-warehouse-subscription").text(data['number_of_warehouse']);
                else
                    $("#number-of-warehouse-subscription").text('Unlimited');

                if(data['number_of_product'])
                    $("#number-of-product-subscription").text(data['number_of_product']);
                else
                    $("#number-of-product-subscription").text('Unlimited');

                if(data['number_of_invoice'])
                    $("#number-of-invoice-subscription").text(data['number_of_invoice']);
                else
                    $("#number-of-invoice-subscription").text('Unlimited');

                if(data['number_of_user_account'])
                    $("#number-of-user-account-subscription").text(data['number_of_user_account']);
                else
                    $("#number-of-user-account-subscription").text('Unlimited');

                if(data['number_of_employee'])
                    $("#number-of-employee-subscription").text(data['number_of_employee']);
                else
                    $("#number-of-employee-subscription").text('Unlimited');
            }
        });
        @endif
    }
    
    // Load subscription data on page load
    loadSubscriptionData();
    
    // Load subscription data when subscriptions tab is clicked
    $('#tab-subscriptions').on('click', function() {
        loadSubscriptionData();
    });

    function generateAppKey() {
        let code = Math.floor(100000 + Math.random() * 900000); // generates a 6-digit number
        $("#app_key").val(code);
    }

    // Handle PTZ/ prefix for Powertranz hosted page
    $('form').on('submit', function() {
        var hostedPageInput = $('input[name="powertranz_hosted_page"]');
        var hostedPageValue = hostedPageInput.val().trim();
        
        // Only add PTZ/ prefix if there's a value and it doesn't already start with PTZ/
        if (hostedPageValue && !hostedPageValue.startsWith('PTZ/')) {
            hostedPageInput.val('PTZ/' + hostedPageValue);
        }
    });

    // Prevent clicks inside modal dialog/content from closing the modal
    $(document).on('click', '#powertranz-integration-modal .modal-dialog, #cancel-subscription-modal .modal-dialog, #add-card-modal .modal-dialog, #subscription-card-modal .modal-dialog', function(e) {
        e.stopPropagation();
    });

    // Prevent clicks inside modal content div from closing the modal
    $(document).on('click', '#powertranz-integration-modal .modal-dialog > div, #cancel-subscription-modal .modal-dialog > div, #add-card-modal .modal-dialog > div, #add-card-modal .modal-content-wrapper, #subscription-card-modal .modal-dialog > div, #subscription-card-modal .modal-content-wrapper', function(e) {
        e.stopPropagation();
    });
    
    // For add-card-modal and subscription-card-modal, ensure all elements are interactive (don't stop propagation on focus/input events)
    $(document).on('mousedown click', '#add-card-modal .modal-content-wrapper, #add-card-modal .modal-content-wrapper *, #subscription-card-modal .modal-content-wrapper, #subscription-card-modal .modal-content-wrapper *', function(e) {
        // Only stop propagation to prevent modal close, but allow normal interactions
        if ($(e.target).closest('[data-dismiss="modal"]').length === 0) {
            e.stopPropagation();
        }
    });
    
    // Copy form values to modal form when modal is shown
    $('#powertranz-integration-modal').on('show.bs.modal', function() {
        var mainForm = $('form[route="setting.generalStore"]').first();
        var modalForm = $('#powertranz-form');
        
        // Copy values from hidden inputs (custom dropdowns)
        if ($('#timezone-input').length) {
            modalForm.find('input[name="timezone"]').val($('#timezone-input').val());
        }
        if ($('#staff-access-input').length) {
            modalForm.find('input[name="staff_access"]').val($('#staff-access-input').val());
        }
        if ($('#date-format-input').length) {
            modalForm.find('input[name="date_format"]').val($('#date-format-input').val());
        }
        if ($('#expiry-type-input').length) {
            modalForm.find('input[name="expiry_type"]').val($('#expiry-type-input').val());
        }
        if ($('input[name="expiry_value"]').length && modalForm.find('input[name="expiry_value"]').length) {
            modalForm.find('input[name="expiry_value"]').val($('input[name="expiry_value"]').val());
        }
        
        // Copy text inputs
        if ($('input[name="site_title"]').length) {
            modalForm.find('input[name="site_title"]').val($('input[name="site_title"]').val());
        }
        if ($('input[name="company_name"]').length) {
            modalForm.find('input[name="company_name"]').val($('input[name="company_name"]').val());
        }
        if ($('input[name="vat_registration_number"]').length) {
            modalForm.find('input[name="vat_registration_number"]').val($('input[name="vat_registration_number"]').val());
        }
        if ($('input[name="decimal"]').length) {
            modalForm.find('input[name="decimal"]').val($('input[name="decimal"]').val());
        }
        
        // Copy currency select value
        if ($('select[name="currency"]').length) {
            modalForm.find('input[name="currency"]').val($('select[name="currency"]').val());
        }
        
        // Copy currency position (radio button)
        var currencyPosition = $('input[name="currency_position"]:checked').val();
        if (currencyPosition) {
            modalForm.find('input[name="currency_position"]').val(currencyPosition);
        }
        
        // Copy tax and discount values
        if ($('input[name="default_tax_rate"]').length) {
            modalForm.find('input[name="default_tax_rate"]').val($('input[name="default_tax_rate"]').val());
        }
        if ($('#default-discount-type-input').length) {
            modalForm.find('input[name="default_discount_type"]').val($('#default-discount-type-input').val());
        }
        if ($('input[name="default_discount_value"]').length) {
            modalForm.find('input[name="default_discount_value"]').val($('input[name="default_discount_value"]').val());
        }
    });

    // Handle modal form submission
    $('#powertranz-form').on('submit', function(e) {
        var hostedPageInput = $(this).find('input[name="powertranz_hosted_page"]');
        var hostedPageValue = hostedPageInput.val().trim();
        
        // Only add PTZ/ prefix if there's a value and it doesn't already start with PTZ/
        if (hostedPageValue && !hostedPageValue.startsWith('PTZ/')) {
            hostedPageInput.val('PTZ/' + hostedPageValue);
        }
    });

    @if(!empty($lims_general_setting_data->app_key))
    var installUrl = "{{ $installUrl }}?app_key={{ $lims_general_setting_data->app_key }}";
    var qrcodeElement = document.getElementById("qrcode");
    if (qrcodeElement) {
        var qrcode = new QRCode(qrcodeElement, {
            text: installUrl,
            width: 256,
            height: 256,
        });
    }
    @endif

    // Handle delete confirmation input
    $('#delete-confirmation-input').on('input', function() {
        var input = $(this).val();
        var confirmBtn = $('#confirm-delete-btn');
        if (input === 'DELETE') {
            confirmBtn.prop('disabled', false);
            confirmBtn.css('opacity', '1');
            confirmBtn.css('cursor', 'pointer');
        } else {
            confirmBtn.prop('disabled', true);
            confirmBtn.css('opacity', '0.5');
            confirmBtn.css('cursor', 'not-allowed');
        }
    });

    // Reset modal when closed
    $('#cancel-subscription-modal').on('hidden.bs.modal', function() {
        $('#delete-confirmation-input').val('');
        var confirmBtn = $('#confirm-delete-btn');
        confirmBtn.prop('disabled', true);
        confirmBtn.css('opacity', '0.5');
        confirmBtn.css('cursor', 'not-allowed');
    });

    // Handle account deletion
    $('#confirm-delete-btn').on('click', function() {
        var btn = $(this);
        if (btn.prop('disabled')) {
            return;
        }
        
        btn.prop('disabled', true);
        btn.css('opacity', '0.5');
        btn.css('cursor', 'not-allowed');
        btn.find('div').html('<i class="fa fa-spinner fa-spin mr-1"></i> Deleting...');
        
        $.ajax({
            url: '/tenant/cancel-subscription',
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            data: {},
            success: function(response) {
                if (response.success) {
                    // Show success message
                    $('#cancel-subscription-modal').modal('hide');
                    
                    // Create success modal
                    var successModal = $(
                        '<div class="modal fade" id="success-modal" tabindex="-1">' +
                        '<div class="modal-dialog modal-dialog-centered">' +
                        '<div class="modal-content" style="border-radius: 16px; text-align: center; padding: 30px;">' +
                        '<i class="fa fa-check-circle" style="font-size: 64px; color: #28a745; margin-bottom: 20px;"></i>' +
                        '<h5 style="font-weight: 600; margin-bottom: 15px;">Account Deleted Successfully</h5>' +
                        '<p style="color: #6c757d; margin-bottom: 25px;">Your subscription has been cancelled and all data has been deleted.</p>' +
                        '<p style="color: #6c757d;">Redirecting to homepage...</p>' +
                        '</div></div></div>'
                    );
                    
                    $('body').append(successModal);
                    $('#success-modal').modal({backdrop: 'static', keyboard: false});
                    
                    // Redirect after 3 seconds
                    setTimeout(function() {
                        window.location.href = response.redirect_url || '/';
                    }, 3000);
                } else {
                    alert('Error: ' + (response.message || 'Failed to delete account'));
                    btn.prop('disabled', false);
                    btn.css('opacity', '1');
                    btn.css('cursor', 'pointer');
                    btn.find('div').html('Cancel Subscription & Delete Account');
                }
            },
            error: function(xhr) {
                var errorMsg = 'An error occurred while deleting your account.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                alert('Error: ' + errorMsg);
                btn.prop('disabled', false);
                btn.css('opacity', '1');
                btn.css('cursor', 'pointer');
                btn.find('div').html('Cancel Subscription & Delete Account');
            }
        });
    });
    
    // Position sticky footer correctly
    function positionStickyFooter() {
        var footer = $('#account-settings-footer');
        if (footer.length) {
            // Find the main content area (container-fluid)
            var container = $('.container-fluid').first();
            if (container.length) {
                var containerOffset = container.offset();
                var containerWidth = container.outerWidth();
                
                // Position footer to match container
                footer.css({
                    'left': containerOffset.left + 'px',
                    'width': containerWidth + 'px'
                });
            }
        }
    }
    
    // Position footer on load and resize
    $(document).ready(function() {
        positionStickyFooter();
    });
    
    $(window).on('resize', function() {
        positionStickyFooter();
    });
    
    // Handle Cancel button in sticky footer
    $('#cancel-settings-btn').on('click', function() {
        // Reset form or navigate away
        if (confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
            window.location.reload();
        }
    });
    
    // Handle form submission
    $('#general-settings-form').on('submit', function(e) {
        // The form will submit normally via POST
        // You can add any additional validation or processing here if needed
    });
    
    // Fix Powertranz modal - ensure it's clickable
    $('#powertranz-integration-modal').on('show.bs.modal', function () {
        // Hide the footer when modal opens
        $('#account-settings-footer').css('z-index', '1');
    });
    
    $('#powertranz-integration-modal').on('shown.bs.modal', function () {
        // Ensure modal content is clickable
        $(this).find('.modal-dialog').css('pointer-events', 'auto');
        $(this).find('.modal-dialog > div').css('pointer-events', 'auto');
        $(this).find('input, button, textarea, select').css('pointer-events', 'auto');
        
        // Remove any extra backdrops
        var backdrops = $('.modal-backdrop');
        if (backdrops.length > 1) {
            backdrops.not(':last').remove();
        }
    });
    
    $('#powertranz-integration-modal').on('hidden.bs.modal', function () {
        // Restore footer z-index when modal closes
        $('#account-settings-footer').css('z-index', '100');

        // Remove any leftover backdrops
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        $('body').css('padding-right', '');
    });

    // Danger Zone Expandable Dropdown
    $(document).ready(function() {
        console.log('Danger zone handler initializing...');
        console.log('Danger zone header element:', $('#danger-zone-header').length);

        $('#danger-zone-header').on('click', function() {
            console.log('Danger zone clicked!');
            var content = $('#danger-zone-content');
            var arrow = $('#danger-zone-arrow');
            var headerText = $('#danger-zone-header-text');
            var container = $('#danger-zone-container');

            if (content.is(':visible')) {
                // Collapse - return to normal styling
                content.slideUp(300);
                arrow.css('transform', 'rotate(0deg)');
                arrow.find('path').attr('stroke', '#6A7282');
                headerText.css('color', 'black');
                container.css({
                    'background': 'white',
                    'outline': '1px #E5E7EB solid'
                });
            } else {
                // Expand - apply red styling
                content.slideDown(300);
                arrow.css('transform', 'rotate(180deg)');
                arrow.find('path').attr('stroke', '#F14437');
                headerText.css('color', '#F14437');
                container.css({
                    'background': '#FDF4F3',
                    'outline': '1px #FCD0CC solid'
                });
            }
        });

        // Mobile keyboard fix - scroll input into view when focused
        $('input, textarea, select').on('focus', function() {
            var element = $(this);

            // Small delay to allow keyboard to appear
            setTimeout(function() {
                // Check if element is still focused
                if (element.is(':focus')) {
                    // Get element position
                    var elementTop = element.offset().top;
                    var elementHeight = element.outerHeight();
                    var viewportHeight = $(window).height();

                    // Calculate scroll position to center the input in the visible area
                    // Account for keyboard height (roughly 40-50% of viewport on mobile)
                    var keyboardHeight = viewportHeight * 0.4;
                    var visibleHeight = viewportHeight - keyboardHeight;
                    var scrollTo = elementTop - (visibleHeight / 2) + (elementHeight / 2);

                    // Smooth scroll to the calculated position
                    $('html, body').animate({
                        scrollTop: scrollTo
                    }, 300);
                }
            }, 300);
        });
    });

    // Stripe Payment Methods Management
    @if(config('database.connections.saleprosaas_landlord'))
    $(document).ready(function() {
        console.log('Initializing Stripe payment methods...');

        var stripePublishableKey = '{{ $lims_general_setting_data->stripe_public_key ?? env("STRIPE_PUBLIC_KEY") }}';
        console.log('Stripe key loaded:', stripePublishableKey ? 'Yes' : 'No');
        console.log('Stripe key value:', stripePublishableKey);

        if (!stripePublishableKey) {
            console.error('Stripe publishable key not found');
            $('#cards-loading').hide();
            $('#cards-error').show();
            $('#cards-error-message').text('Stripe configuration error. Please contact support.');
            return;
        }

        var stripe = Stripe(stripePublishableKey);
        // Make stripe globally accessible for subscription functions
        window.stripe = stripe;
        var elements = stripe.elements();
        var cardElement = null;
        var cardsLoaded = false;

        // Helper function to get card brand icon
        function getCardBrandIcon(brand) {
            if (brand.toLowerCase() === 'visa') {
                return '<rect x="2" y="6" width="20" height="12" rx="2" stroke="#1434CB" stroke-width="2"/><path d="M2 10H22" stroke="#1434CB" stroke-width="2"/>';
            } else if (brand.toLowerCase() === 'mastercard') {
                return '<circle cx="10" cy="12" r="5" fill="#EB001B"/><circle cx="14" cy="12" r="5" fill="#F79E1B"/>';
            } else if (brand.toLowerCase() === 'amex') {
                return '<rect x="2" y="6" width="20" height="12" rx="2" stroke="#006FCF" stroke-width="2"/><path d="M2 10H22" stroke="#006FCF" stroke-width="2"/>';
            } else {
                return '<rect x="2" y="6" width="20" height="12" rx="2" stroke="#6A7282" stroke-width="2"/><path d="M2 10H22" stroke="#6A7282" stroke-width="2"/>';
            }
        }

        // Load all payment methods
        function loadAllCards() {
            console.log('Loading payment methods...');
            $.ajax({
                url: '{{ route("setting.listPaymentMethods") }}',
                type: 'GET',
                success: function(response) {
                    console.log('Payment methods loaded:', response);
                    $('#cards-loading').hide();

                if (response.payment_methods && response.payment_methods.length > 0) {
                    $('#cards-list').show();
                    $('#cards-error').hide();
                    renderCards(response.payment_methods, response.default_payment_method_id);
                } else {
                    $('#cards-error').show();
                    $('#cards-error-message').text('No payment methods found. Add a card to get started.');
                }
            },
            error: function(xhr) {
                console.error('Error loading payment methods:', xhr);
                $('#cards-loading').hide();
                
                // Handle 404 - No Stripe customer (this is okay, user can add first card)
                if (xhr.status === 404) {
                    $('#cards-list').hide();
                    $('#cards-error').show();
                    var errorMsg = 'No payment methods found. Add a card to get started.';
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        // If it's specifically about no customer, show friendly message
                        if (xhr.responseJSON.error.includes('No Stripe customer')) {
                            errorMsg = 'No payment methods found. Add your first card to get started.';
                        } else {
                            errorMsg = xhr.responseJSON.error;
                        }
                    }
                    $('#cards-error-message').text(errorMsg);
                } else {
                    // Other errors
                    $('#cards-error').show();
                    var errorMsg = 'Failed to load payment methods';
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    } else if (xhr.responseText) {
                        try {
                            var errorData = JSON.parse(xhr.responseText);
                            if (errorData.error) {
                                errorMsg = errorData.error;
                            } else if (errorData.message) {
                                errorMsg = errorData.message;
                            }
                        } catch(e) {
                            // Keep default message
                        }
                    }
                    $('#cards-error-message').text(errorMsg);
                }
            }
            });
        }

        // Render cards list
        function renderCards(cards, defaultId) {
            console.log('Rendering', cards.length, 'cards');
        var cardsList = $('#cards-list');
        cardsList.empty();

        cards.forEach(function(card) {
            var isDefault = card.id === defaultId;
            var expiryMonth = String(card.card.exp_month).padStart(2, '0');
            var expiryYear = String(card.card.exp_year).slice(-2);

            var cardHtml = `
                <div class="payment-card-item ${isDefault ? 'card-default' : ''}" data-card-id="${card.id}" data-default="${isDefault}" style="display: flex; align-items: center; gap: 16px; padding: 16px; border-radius: 12px; border: 1px solid #E5E7EB; background: #FFF;">
                    <div style="width: 48px; height: 32px; background: #F9FAFB; border-radius: 6px; display: flex; align-items: center; justify-content: center; outline: 1px #E5E7EB solid; outline-offset: -1px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            ${getCardBrandIcon(card.card.brand)}
                        </svg>
                    </div>

                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 600; text-transform: capitalize;">${card.card.brand}</span>
                            <span style="color: #6A7282; font-size: 14px; font-family: Geist, sans-serif; font-weight: 400;">ending in</span>
                            <span style="color: #030712; font-size: 14px; font-family: Geist, sans-serif; font-weight: 600;">${card.card.last4}</span>
                        </div>
                        <div style="color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 400;">
                            Expires ${expiryMonth}/${expiryYear}
                        </div>
                    </div>

                    ${isDefault ? `
                        <div style="padding: 4px 8px; background: #ECFDF5; border-radius: 4px;">
                            <span style="color: #059669; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500;">Default</span>
                        </div>
                    ` : `
                        <button class="set-default-card-btn" data-card-id="${card.id}" style="display: flex; padding: 6px 12px; align-items: center; gap: 6px; border-radius: 6px; border: 1px solid #E5E7EB; background: white; cursor: pointer; transition: all 0.2s ease;">
                            <span style="color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500;">Set as Default</span>
                        </button>
                    `}

                    ${!isDefault ? `
                        <button class="remove-card-btn" data-card-id="${card.id}" style="display: flex; width: 32px; height: 32px; justify-content: center; align-items: center; border-radius: 6px; border: 1px solid #E5E7EB; background: white; cursor: pointer; transition: all 0.2s ease;">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 4L4 12" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4 4L12 12" stroke="#D54033" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    ` : ''}
                </div>
            `;

            cardsList.append(cardHtml);
            });
        }

        // Open Add Card Modal
        $('#add-card-btn').on('click', function() {
            console.log('Add card button clicked');
            $('#add-card-modal').modal({
                backdrop: 'static',
                keyboard: false,
                show: true
            });
            
            // Ensure modal is interactive after opening
            setTimeout(function() {
                $('#add-card-modal').css('pointer-events', 'auto');
                $('#add-card-modal .modal-dialog').css('pointer-events', 'auto');
                $('#add-card-modal .modal-content-wrapper').css('pointer-events', 'auto');
                $('#add-card-modal .modal-content-wrapper *').css('pointer-events', 'auto');
            }, 100);
        });

    // Initialize Stripe Elements when modal opens
        $('#add-card-modal').on('shown.bs.modal', function() {
        // Ensure modal and all its elements are clickable
        var $modal = $(this);
        $modal.css({
            'pointer-events': 'auto',
            'z-index': '1050'
        });
        $modal.find('.modal-dialog').css({
            'pointer-events': 'auto',
            'z-index': '1051'
        });

        $('#subscription-card-modal').on('shown.bs.modal', function() {
            // Ensure subscription modal and all its elements are clickable
            var $subModal = $(this);
            $subModal.css({
                'pointer-events': 'auto',
                'z-index': '1060'
            });
            $subModal.find('.modal-dialog').css({
                'pointer-events': 'auto',
                'z-index': '1061'
            });
            $subModal.find('.modal-content-wrapper').css({
                'pointer-events': 'auto',
                'z-index': '1062'
            });

            // Force all child elements to be clickable
            $subModal.find('*').css('pointer-events', 'auto');
            $subModal.find('input, button, select, textarea, label, #subscription-card-element').css({
                'pointer-events': 'auto',
                'position': 'relative',
                'z-index': '1063'
            });

            // Force the backdrop to not block interactions
            setTimeout(function() {
                $subModal.next('.modal-backdrop').css({
                    'pointer-events': 'none',
                    'z-index': '1059'
                });
            }, 50);
        });
        $modal.find('.modal-content-wrapper, .modal-content-wrapper *').css({
            'pointer-events': 'auto'
        });
        
        if (!cardElement) {
            cardElement = elements.create('card', {
                style: {
                    base: {
                        fontSize: '14px',
                        color: '#030712',
                        fontFamily: 'Geist, sans-serif',
                        '::placeholder': {
                            color: '#6A7282',
                        },
                    },
                    invalid: {
                        color: '#D54033',
                    },
                },
            });
            cardElement.mount('#card-element');

            cardElement.on('change', function(event) {
                var displayError = $('#card-errors');
                if (event.error) {
                    displayError.text(event.error.message).show();
                } else {
                    displayError.hide();
                }
            });
        }
    });

    // Reset modal on close
    $('#add-card-modal').on('hidden.bs.modal', function() {
        if (cardElement) {
            cardElement.clear();
        }
        $('#card-errors').hide();
        $('#set-as-default').prop('checked', false);
        $('#submit-card-btn span').text('Add Card');
        $('#submit-card-btn').prop('disabled', false);
    });

    // Submit Card
    $('#submit-card-btn').on('click', function() {
        var btn = $(this);
        var btnText = btn.find('span');
        var originalText = btnText.text();

        btnText.text('Processing...');
        btn.prop('disabled', true);

        stripe.createPaymentMethod({
            type: 'card',
            card: cardElement,
        }).then(function(result) {
            if (result.error) {
                $('#card-errors').text(result.error.message).show();
                btnText.text(originalText);
                btn.prop('disabled', false);
            } else {
                // Get checkbox value - send as 1 or 0 for Laravel boolean validation
                var setAsDefault = $('#set-as-default').is(':checked') ? 1 : 0;
                
                // Prepare data
                var requestData = {
                    payment_method_id: result.paymentMethod.id,
                    set_as_default: setAsDefault,
                    _token: '{{ csrf_token() }}'
                };
                
                console.log('Sending payment method data:', requestData);
                
                // Send payment method to server
                $.ajax({
                    url: '{{ route("setting.addPaymentMethod") }}',
                    type: 'POST',
                    data: requestData,
                    traditional: true, // Ensure proper serialization
                    dataType: 'json',
                    success: function(response) {
                        console.log('Payment method added successfully:', response);
                        $('#add-card-modal').modal('hide');
                        loadAllCards();

                        // Show success message (you can replace with a toast notification if available)
                        if (response.message) {
                            alert(response.message);
                        } else {
                        alert('Card added successfully!');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error adding payment method:', {
                            status: xhr.status,
                            statusText: xhr.statusText,
                            responseText: xhr.responseText,
                            responseJSON: xhr.responseJSON,
                            error: error,
                            requestData: requestData
                        });
                        
                        var errorMsg = 'Failed to add card';
                        
                        // Try to extract error message from various formats
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.error) {
                                errorMsg = xhr.responseJSON.error;
                            } else if (xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            } else if (xhr.responseJSON.errors) {
                                // Laravel validation errors
                                var errors = [];
                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    if (Array.isArray(value)) {
                                        errors.push(value[0]);
                                    } else {
                                        errors.push(value);
                                    }
                                });
                                errorMsg = errors.join(', ');
                            }
                        } else if (xhr.responseText) {
                            try {
                                var errorData = JSON.parse(xhr.responseText);
                                if (errorData.error) {
                                    errorMsg = errorData.error;
                                } else if (errorData.message) {
                                    errorMsg = errorData.message;
                                } else {
                                    errorMsg = 'Server error: ' + xhr.status + ' ' + xhr.statusText;
                                }
                            } catch(e) {
                                // If response is HTML (Laravel error page), try to extract error
                                if (xhr.responseText.includes('Whoops') || xhr.responseText.includes('Error')) {
                                    // Try to find error message in HTML
                                    var match = xhr.responseText.match(/<div[^>]*class="[^"]*message[^"]*"[^>]*>([^<]+)<\/div>/i);
                                    if (match && match[1]) {
                                        errorMsg = match[1].trim();
                                    } else {
                                        errorMsg = 'Server error (500). Please check the console for details.';
                                    }
                                } else {
                                    errorMsg = 'Server error: ' + xhr.status + ' ' + xhr.statusText;
                                }
                            }
                        } else {
                            errorMsg = 'Server error: ' + xhr.status + ' ' + xhr.statusText;
                        }
                        
                        // Show error message
                        $('#card-errors').html('<div style="color: #D54033;">' + errorMsg + '</div>').show();
                        btnText.text(originalText);
                        btn.prop('disabled', false);
                    }
                });
            }
        });
    });

    // Set card as default
    $(document).on('click', '.set-default-card-btn', function() {
        var btn = $(this);
        var cardId = btn.data('card-id');
        var originalText = btn.find('span').text();

        btn.find('span').text('Setting...');
        btn.prop('disabled', true);

        $.ajax({
            url: '{{ route("setting.setDefaultPaymentMethod") }}',
            type: 'POST',
            data: {
                payment_method_id: cardId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                loadAllCards();
                // Show success message
                if (response.message) {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                var errorMsg = 'Failed to set default card';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                alert(errorMsg);
                btn.find('span').text(originalText);
                btn.prop('disabled', false);
            }
        });
    });

    // Remove card
    $(document).on('click', '.remove-card-btn', function() {
        if (!confirm('Are you sure you want to remove this card?')) {
            return;
        }

        var btn = $(this);
        var cardId = btn.data('card-id');

        btn.prop('disabled', true);

        $.ajax({
            url: '{{ route("setting.removePaymentMethod") }}',
            type: 'POST',
            data: {
                payment_method_id: cardId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                loadAllCards();
                // Show success message
                if (response.message) {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                var errorMsg = 'Failed to remove card';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                alert(errorMsg);
                btn.prop('disabled', false);
            }
        });
    });

        // Load cards when subscription tab is shown
        $('#tab-subscriptions').on('click', function() {
            console.log('Subscription tab clicked');
            if (!cardsLoaded) {
                loadAllCards();
                cardsLoaded = true;
            }
        });

        // Load cards immediately if subscription tab is active on page load
        if ($('#tab-subscriptions').hasClass('active')) {
            console.log('Subscription tab is active on load');
            loadAllCards();
            cardsLoaded = true;
        }
    });
    @endif
</script>
@endpush
