@extends('backend.layout.main')

@section('content')
<style>
    .wallet-overview-page {
        background: #fff;
        border-radius: 12px;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        overflow-x: hidden;
        max-width: 100%;
    }
    
    .breadcrumb-section {
        background: #f3f4f6;
        padding: 6px 20px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .breadcrumb-section a {
        color: #6a7282;
        text-decoration: none;
        font-weight: 500;
    }
    
    .breadcrumb-section .active {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 6px 8px;
        color: #000000;
        font-weight: 500;
    }
    
    .page-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    
    .page-title-section {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
    }
    
    .page-title {
        font-weight: 600;
        font-size: 28px;
        line-height: 1.2;
        color: #000000;
        margin: 0;
    }
    
    .action-buttons {
        display: flex;
        gap: 12px;
    }
    
    .btn-fund-business {
        background: #f3f4f6;
        color: #000;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-fund-business:hover {
        background: #e5e7eb;
        color: #000;
    }

    /* Fund My Business Modal Styles */
    .fund-business-modal .modal-dialog {
        max-width: 656px;
        margin: 1.75rem auto;
    }

    .fund-business-modal .modal-content {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .fund-business-modal .modal-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    .fund-business-modal .modal-title {
        flex: 1 0 0;
        color: #030712;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    .fund-business-modal .close {
        width: 20px;
        height: 20px;
        padding: 0;
        margin: 0;
        background: none;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #030712;
    }

    .fund-business-modal .close:hover {
        opacity: 0.7;
    }

    .fund-business-modal .modal-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
    }

    .fund-business-modal .modal-footer {
        border-top: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        align-self: stretch;
    }

    .tab-selector {
        display: flex;
        padding: 4px;
        align-items: center;
        gap: 4px;
        align-self: stretch;
        border-radius: 8px;
        background: #f3f4f6;
    }

    .tab-button {
        display: flex;
        padding: 8px 12px;
        justify-content: center;
        align-items: center;
        gap: 2px;
        flex: 1 0 0;
        border-radius: 6px;
        border: 1px solid #f5f5f5;
        opacity: 0.8;
        background: #f3f3f3;
        color: #030712;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .tab-button.active {
        opacity: 1;
        border-color: #f5f5f5;
        background: #fff;
        color: #030712;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.10);
    }

    .tab-button:hover:not(.active) {
        opacity: 1;
        background: #f9fafb;
    }

    .info-banner-fund {
        display: flex;
        padding: 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 4px;
        background: #f3f3f3;
        flex: 1 0 0;
        color: #434343;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.14px;
    }

    .form-group-fund {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        align-self: stretch;
    }

    .form-label-fund {
        display: flex;
        height: 21px;
        flex-direction: column;
        justify-content: center;
        align-self: stretch;
        color: #030712;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin: 0;
    }

    .form-input-fund {
        display: flex;
        height: 48px;
        padding: 8px 12px;
        align-items: center;
        gap: 12px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background: #fff;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        color: #6a7282;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.16px;
        width: 100%;
    }

    .form-input-fund:focus {
        outline: none;
        border-color: #2563eb;
    }

    .form-input-fund::placeholder {
        color: #6a7282;
    }

    .btn-share-via {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        background: #fff;
        box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
        color: #030712;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-share-via:hover {
        background: #f9fafb;
    }

    .share-option:hover {
        background: #f9fafb !important;
    }

    .btn-copy-link {
        display: flex;
        height: 48px;
        padding: 0 24px;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
        border-radius: 12px;
        border: none;
        background: #2d71f8;
        color: #fff;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.16px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-copy-link:hover:not(:disabled) {
        background: #2563eb;
    }

    .btn-copy-link:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-icon {
        display: flex;
        width: 20px;
        height: 20px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }
    
    .btn-add-balance {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .btn-add-balance:hover {
        background: #1d4ed8;
        color: #fff;
    }
    
    .info-banner {
        background: #F5F5F5;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 12px 16px;
        margin: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    
    .info-banner-icon {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }
    
    .info-banner-icon svg {
        width: 24px;
        height: 24px;
    }
    
    .info-banner-text {
        color: #707070;
        font-size: 14px;
        margin: 0;
        flex: 1;
    }
    
    .summary-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        padding: 20px;
    }
    
    .summary-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
    }
    
    .summary-card-title {
        font-size: 14px;
        color: #6b7280;
        margin: 0 0 12px 0;
    }
    
    .summary-card-amount {
        font-size: 24px;
        font-weight: 600;
        color: #000;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    
    .summary-card-currency {
        font-size: 14px;
        font-weight: 500;
        color: #6b7280;
        margin: 0;
    }
    
    .summary-card-value {
        font-size: 24px;
        font-weight: 600;
        color: #000;
        margin: 0;
    }
    
    .summary-sections {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        padding: 0 20px 20px;
    }
    
    .summary-section-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
    }
    
    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #000;
        margin: 0 0 20px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .section-link {
        color: #2563eb;
        text-decoration: none;
        font-size: 14px;
        font-weight: 400;
    }
    
    .section-link:hover {
        text-decoration: underline;
    }
    
    .progress-container {
        margin-bottom: 20px;
    }
    
    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .progress-label {
        font-size: 14px;
        color: #6b7280;
    }
    
    .progress-amount {
        font-size: 18px;
        font-weight: 600;
        color: #000;
    }
    
    .progress-bar-container {
        height: 16px;
        background: #f3f4f6;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
    }
    
    .progress-segment {
        height: 100%;
    }
    
    .progress-segment.completed {
        background: #10b981;
    }
    
    .progress-segment.pending {
        background: #f97316;
    }
    
    .status-cards {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        margin-top: 12px;
    }
    
    .status-card {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1 0 0;
    }
    
    .status-card-bar {
        width: 2px;
        align-self: stretch;
        border-radius: 4px;
    }
    
    .status-card-bar.completed-bar {
        background: #049228;
    }
    
    .status-card-bar.pending-bar {
        background: #f97316;
    }
    
    .status-card-content {
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: flex-start;
        flex: 1 0 0;
        align-self: stretch;
    }
    
    .status-card-amount {
        align-self: stretch;
        color: #030712;
        font-family: Geist, sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.18px;
        margin: 0;
    }
    
    .status-card-label {
        align-self: stretch;
        color: #6A7282;
        font-family: Geist, sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.12px;
        margin: 0;
    }
    
    .recent-transactions-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .recent-transactions-table thead {
        background: #f9fafb;
    }
    
    .recent-transactions-table th {
        padding: 10px 20px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .recent-transactions-table td {
        padding: 10px 20px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        color: #000;
    }
    
    .recent-transactions-table tbody tr:hover {
        background: #f9fafb;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-badge.processing {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-badge.completed {
        background: #d1fae5;
        color: #065f46;
    }
    
    .table-section {
        padding: 20px;
    }
    
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    
    .table-title {
        font-size: 16px;
        font-weight: 600;
        color: #000;
        margin: 0;
    }
    
    .search-filter-section {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    
    .search-filter-form {
        display: flex;
        gap: 12px;
        align-items: center;
        width: 100%;
    }
    
    .search-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        flex: 1;
        min-width: 0;
    }
    
    .search-icon {
        position: absolute;
        left: 16px;
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        width: 16.007px;
        height: 16.007px;
        flex-shrink: 0;
        pointer-events: none;
        z-index: 1;
    }
    
    .search-input {
        width: 100%;
        height: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0 16px 0 40px;
        font-size: 14px;
        flex: 1;
        min-width: 0;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #2563eb;
    }
    
    .filter-btn {
        height: 40px;
        padding: 0 16px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
        color: #000;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    
    .filter-btn:hover {
        background: #f9fafb;
    }
    
    .filter-icon {
        display: flex;
        width: 16px;
        height: 16px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    
    .funding-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .funding-table thead {
        background: #f9fafb;
    }
    
    .funding-table th {
        padding: 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .funding-table td {
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        color: #000;
    }
    
    .funding-table tbody tr:hover {
        background: #f9fafb;
    }
    
    /* Hide mobile cards on desktop */
    .funding-cards-mobile {
        display: none;
    }
    
    /* Show desktop table on desktop */
    .funding-table-desktop {
        display: block;
    }
    
    .pagination-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-top: 1px solid #e5e7eb;
    }
    
    .pagination-info {
        font-size: 14px;
        color: #6b7280;
    }
    
    .pagination-controls {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    
    .pagination-btn {
        width: 32px;
        height: 32px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        background: #fff;
        color: #000;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .pagination-btn:hover:not(:disabled) {
        background: #f9fafb;
    }
    
    .pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .pagination-btn.active {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }
    
    .rows-per-page {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .rows-per-page select {
        height: 32px;
        padding: 0 12px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        font-size: 14px;
    }
    
    /* Modal Styles */
    .wallet-modal .modal-dialog {
        max-width: 656px;
        margin: 1.75rem auto;
    }
    
    .wallet-modal .modal-content {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .wallet-modal .modal-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .wallet-modal .modal-title {
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        margin: 0;
        letter-spacing: -0.36px;
    }
    
    .wallet-modal .close {
        padding: 0;
        margin: 0;
        background: none;
        border: none;
        font-size: 20px;
        color: #030712;
        opacity: 1;
        cursor: pointer;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .wallet-modal .close:hover {
        opacity: 0.7;
    }
    
    .wallet-modal .modal-body {
        padding: 24px;
    }
    
    .wallet-modal .modal-footer {
        border-top: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        gap: 12px;
    }
    
    .modal-info-banner {
        background: #f3f3f3;
        border-radius: 4px;
        padding: 8px 12px;
        margin-bottom: 24px;
    }
    
    .modal-info-banner p {
        font-size: 14px;
        color: #434343;
        margin: 0;
        line-height: 1.5;
    }
    
    .modal-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 24px;
    }
    
    .modal-form-group label {
        font-size: 14px;
        font-weight: 500;
        color: #030712;
        line-height: 1.5;
    }
    
    .modal-form-group input,
    .modal-form-group .stripe-input-wrapper {
        height: 48px;
        padding: 8px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 16px;
        color: #030712;
        background: #fff;
        transition: border-color 0.2s;
    }
    
    .modal-form-group input:focus,
    .modal-form-group .stripe-input-wrapper:focus-within {
        outline: none;
        border-color: #2563eb;
    }
    
    .modal-form-group input::placeholder {
        color: #6a7282;
    }
    
    .modal-form-group input[readonly] {
        background-color: #f9fafb !important;
        cursor: not-allowed;
        color: #6b7280;
    }
    
    .modal-form-group input[readonly]:focus {
        border-color: #e5e7eb;
        outline: none;
    }
    
    .stripe-card-element {
        height: 48px;
        padding: 8px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #fff;
        transition: border-color 0.2s;
    }
    
    .stripe-card-element:focus-within {
        border-color: #2563eb;
        outline: none;
    }
    
    .modal-form-row {
        display: flex;
        gap: 16px;
    }
    
    .modal-form-row .modal-form-group {
        flex: 1;
        margin-bottom: 0;
    }
    
    .stripe-input-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .stripe-input-wrapper .StripeElement {
        flex: 1;
        height: 100%;
    }
    
    .card-brand-icon {
        width: 16.67px;
        height: 16.67px;
        flex-shrink: 0;
    }
    
    .modal-btn-cancel {
        flex: 1;
        height: 48px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        color: #030712;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
    }
    
    .modal-btn-cancel:hover {
        background: #f9fafb;
    }
    
    .modal-btn-submit {
        flex: 1;
        height: 48px;
        background: #2d71f8;
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05), 0px 0px 0px 2px #105AC9, 0px 0px 0px 1px #1F75F6;
    }
    
    .modal-btn-submit:hover:not(:disabled) {
        background: #2563eb;
    }
    
    .modal-btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .modal-error {
        color: #dc2626;
        font-size: 14px;
        margin-top: 4px;
    }
    
    /* Alert Modal Styles */
    .wallet-alert-modal .modal-dialog {
        max-width: 500px;
        margin: 1.75rem auto;
    }
    
    .wallet-alert-modal .modal-content {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .wallet-alert-modal .modal-header {
        border-bottom: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .wallet-alert-modal .modal-title {
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        margin: 0;
        letter-spacing: -0.36px;
    }
    
    .wallet-alert-modal .close {
        padding: 0;
        margin: 0;
        background: none;
        border: none;
        font-size: 20px;
        color: #030712;
        opacity: 1;
        cursor: pointer;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .wallet-alert-modal .close:hover {
        opacity: 0.7;
    }
    
    .wallet-alert-modal .modal-body {
        padding: 32px 24px;
        text-align: center;
    }
    
    .wallet-alert-modal .modal-footer {
        border-top: 1px solid #e5e7eb;
        padding: 24px;
        display: flex;
        justify-content: center;
    }
    
    .alert-icon-container {
        width: 80px;
        height: 80px;
        margin: 0 auto 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .alert-icon-container.success {
        background: #d1fae5;
        color: #10b981;
    }
    
    .alert-icon-container.error {
        background: #fee2e2;
        color: #ef4444;
    }
    
    .alert-icon-container.warning {
        background: #fef3c7;
        color: #f59e0b;
    }
    
    .alert-icon-container i {
        font-size: 40px;
    }
    
    .alert-title {
        font-size: 20px;
        font-weight: 600;
        color: #030712;
        margin: 0 0 12px 0;
    }
    
    .alert-message {
        font-size: 16px;
        color: #6b7280;
        line-height: 1.5;
        margin: 0 0 16px 0;
    }
    
    .alert-reference {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px 16px;
        margin: 16px 0;
        display: inline-block;
    }
    
    .alert-reference-label {
        font-size: 12px;
        color: #6b7280;
        margin: 0 0 4px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .alert-reference-value {
        font-size: 14px;
        font-weight: 600;
        color: #030712;
        font-family: 'Courier New', monospace;
        margin: 0;
    }
    
    .alert-note {
        font-size: 14px;
        color: #6b7280;
        margin: 16px 0 0 0;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }
    
    .modal-btn-primary {
        min-width: 120px;
        height: 48px;
        background: #2d71f8;
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05), 0px 0px 0px 2px #105AC9, 0px 0px 0px 1px #1F75F6;
        padding: 0 24px;
    }
    
    .modal-btn-primary:hover:not(:disabled) {
        background: #2563eb;
    }
    
    .modal-btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Mobile Bottom Sheet Styles */
    .mobile-bottom-sheet {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 99999;
    }
    
    .mobile-bottom-sheet.show {
        display: block;
    }
    
    .mobile-bottom-sheet-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .mobile-bottom-sheet.show .mobile-bottom-sheet-overlay {
        opacity: 1;
    }
    
    .mobile-bottom-sheet-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: #FFF;
        border-radius: 20px 20px 0 0;
        max-height: 90vh;
        overflow-y: auto;
        overflow-x: hidden;
        transform: translateY(100%);
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
        box-shadow: 0 -4px 24px rgba(0,0,0,0.15);
    }
    
    .mobile-bottom-sheet.show .mobile-bottom-sheet-content {
        transform: translateY(0);
    }
    
    .mobile-bottom-sheet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        flex-shrink: 0;
    }
    
    .mobile-bottom-sheet-title {
        font-size: 18px;
        font-weight: 500;
        color: #030712;
        margin: 0;
        letter-spacing: -0.36px;
    }
    
    .mobile-bottom-sheet-close {
        width: 24px;
        height: 24px;
        border: none;
        background: transparent;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #030712;
    }
    
    .mobile-bottom-sheet-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        min-height: 0;
    }
    
    .mobile-bottom-sheet-footer {
        display: flex;
        gap: 12px;
        padding: 20px;
        border-top: 1px solid #e5e7eb;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        background: #fff;
    }
    
    .mobile-bottom-sheet-btn-secondary {
        flex: 1;
        height: 48px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        color: #030712;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .mobile-bottom-sheet-btn-secondary:hover {
        background: #f9fafb;
    }
    
    .mobile-bottom-sheet-btn-primary {
        flex: 1;
        height: 48px;
        background: #2d71f8;
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05), 0px 0px 0px 2px #105AC9, 0px 0px 0px 1px #1F75F6;
        position: relative;
        z-index: 2;
        pointer-events: auto;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
        -webkit-user-select: none;
        user-select: none;
    }
    
    .mobile-bottom-sheet-btn-primary:active {
        background: #1e5ae6;
        transform: scale(0.98);
    }
    
    .mobile-bottom-sheet-btn-primary:hover:not(:disabled) {
        background: #2563eb;
    }
    
    .mobile-bottom-sheet-btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Hide mobile bottom sheets on desktop */
    @media (min-width: 769px) {
        .mobile-bottom-sheet {
            display: none !important;
        }
    }
    
    /* Hide desktop modals on mobile */
    @media (max-width: 768px) {
        .funding-details-modal-desktop {
            display: none !important;
        }
        
        .wallet-modal {
            display: none !important;
        }
    }
    
    /* Hide mobile bottom sheets on desktop */
    @media (min-width: 769px) {
        #wallet-alert-mobile {
            display: none !important;
        }
    }
    
    /* Funding Request Details Modal Styles */
    .funding-details-section {
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    
    .funding-details-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .funding-details-row:last-child {
        border-bottom: none;
    }
    
    .funding-details-label {
        font-size: 14px;
        font-weight: 500;
        color: #6b7280;
        flex-shrink: 0;
    }
    
    .funding-details-value {
        font-size: 14px;
        font-weight: 400;
        color: #030712;
        text-align: right;
        flex: 1;
        margin-left: 16px;
    }
    
    .funding-details-value .status-badge {
        margin: 0;
    }
    
    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .funding-cards-mobile { 
            display: block !important; 
            margin-left: -15px;
            margin-right: -15px;
            width: calc(100% + 30px);
            max-width: none;
            padding: 0;
        }
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .wallet-overview-page {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        .wallet-overview-page {
            border-radius: 8px;
            overflow-x: hidden;
        }
        
        .breadcrumb-section {
            padding: 6px 12px;
            font-size: 11px;
            flex-wrap: wrap;
            gap: 4px;
        }
        
        .breadcrumb-section span {
            font-size: 10px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            padding: 16px;
            gap: 16px;
        }
        
        .page-title {
            font-size: 22px;
        }
        
        .action-buttons {
            width: 100%;
            flex-direction: row;
            gap: 8px;
        }
        
        .btn-fund-business,
        .btn-add-balance {
            flex: 1;
            padding: 12px 16px;
            font-size: 14px;
        }
        
        .info-banner {
            margin: 16px;
            padding: 12px;
            flex-direction: row;
            align-items: flex-start;
            gap: 12px;
        }
        
        .info-banner-icon {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
        }
        
        .info-banner-icon svg {
            width: 24px;
            height: 24px;
        }
        
        .info-banner-text {
            font-size: 13px;
        }
        
        .summary-cards {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 16px;
        }
        
        .summary-card {
            padding: 16px;
        }
        
        .summary-card-title {
            font-size: 13px;
        }
        
        .summary-card-amount {
            font-size: 20px;
        }
        
        .summary-card-currency {
            font-size: 12px;
        }
        
        .summary-card-value {
            font-size: 20px;
        }
        
        .summary-sections {
            grid-template-columns: 1fr;
            gap: 16px;
            padding: 0 16px 16px;
        }
        
        .summary-section-card {
            padding: 16px;
        }
        
        .section-title {
            font-size: 15px;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        
        .section-link {
            font-size: 13px;
        }
        
        .progress-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        
        .progress-amount {
            font-size: 16px;
        }
        
        .status-cards {
            flex-direction: row;
            gap: 8px;
        }
        
        .status-card {
            width: 100%;
        }
        
        .recent-transactions-table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .recent-transactions-table thead,
        .recent-transactions-table tbody,
        .recent-transactions-table tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        
        .recent-transactions-table th,
        .recent-transactions-table td {
            padding: 8px 12px;
            font-size: 12px;
            word-wrap: break-word;
        }
        
        .table-section {
            padding: 16px;
            overflow-x: hidden;
        }
        
        .table-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        
        .table-title {
            font-size: 15px;
        }
        
        .search-filter-section {
            width: 100%;
        }
        
        .search-filter-form {
            width: 100%;
            flex-direction: row;
            gap: 12px;
        }
        
        .search-input-wrapper {
            flex: 1;
            min-width: 0;
        }
        
        .search-input {
            width: 100%;
            max-width: 100%;
        }
        
        .filter-btn {
            flex-shrink: 0;
            white-space: nowrap;
        }
        
        #status-filter {
            position: fixed;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%);
            right: auto !important;
            margin-top: 0 !important;
            width: 90%;
            max-width: 300px;
            z-index: 10000;
        }
        
        /* Hide desktop table on mobile */
        .funding-table-desktop {
            display: none;
        }
        
        /* Show mobile cards on mobile */
        .funding-cards-mobile {
            display: block;
            width: 100%;
            padding: 0;
        }
        
        .funding-card-mobile {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            border-left: none;
            border-right: none;
            border-radius: 0;
            margin-bottom: 0px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .funding-card-mobile:first-child {
            border-top: 1px solid #e5e7eb;
        }
        
        .funding-card-header {
            display: flex;
            height: 48px;
            min-width: 228px;
            padding: 16px;
            align-items: center;
            gap: 12px;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
            cursor: pointer;
            user-select: none;
            background: #fff;
            transition: background 0.2s;
        }
        
        .funding-card-header:hover {
            background: #f9fafb;
        }
        
        .funding-card-id {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
            flex: 1 0 0;
            overflow: hidden;
            color: #030712;
            text-overflow: ellipsis;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            letter-spacing: -0.14px;
            margin: 0;
        }
        
        .funding-card-arrow-icon {
            display: flex;
            width: 24px;
            height: 24px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }
        
        .funding-card-header.expanded .funding-card-arrow-icon {
            transform: rotate(180deg);
        }
        
        .funding-card-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: #FFF;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            align-self: stretch;
        }
        
        .funding-card-mobile.expanded .funding-card-content {
            max-height: 500px;
        }
        
        .funding-card-data-row {
            display: flex;
            min-width: 152px;
            padding: 16px;
            justify-content: space-between;
            align-items: center;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .funding-card-label {
            color: #6A7282;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.12px;
            flex-shrink: 0;
        }
        
        .funding-card-data {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
            overflow: hidden;
            color: #030712;
            text-overflow: ellipsis;
            font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            letter-spacing: -0.14px;
            text-align: right;
            flex: 1;
            margin-left: 16px;
        }
        
        .funding-card-data .status-badge {
            margin: 0;
        }
        
        .funding-card-actions-row {
            display: flex;
            padding: 16px;
            justify-content: flex-end;
            align-items: center;
            gap: 16px;
            align-self: stretch;
            border-bottom: 1px solid #E5E7EB;
            position: relative;
        }
        
        .funding-card-mobile:last-child .funding-card-actions-row {
            border-bottom: none;
        }
        
        .funding-card-action-btn {
            display: flex;
            width: 16px;
            height: 16px;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }
        
        .funding-card-action-btn:hover {
            opacity: 0.7;
        }
        
        .funding-card-actions-menu {
            position: absolute;
            bottom: 100%;
            right: 16px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
            min-width: 150px;
            margin-bottom: 8px;
        }
        
        .funding-card-action-item {
            display: block;
            padding: 12px 16px;
            color: #030712;
            text-decoration: none;
            font-size: 14px;
            border-bottom: 1px solid #e5e7eb;
            transition: background 0.2s;
        }
        
        .funding-card-action-item:last-child {
            border-bottom: none;
        }
        
        .funding-card-action-item:hover {
            background: #f9fafb;
        }
        
        .funding-card-empty {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
        }
        
        .pagination-section {
            flex-direction: column;
            gap: 16px;
            padding: 16px;
            align-items: flex-start;
        }
        
        .pagination-info {
            font-size: 12px;
            width: 100%;
        }
        
        .pagination-controls {
            width: 100%;
            flex-direction: column;
            gap: 12px;
        }
        
        .pagination-controls > div:first-child {
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .rows-per-page {
            width: 100%;
            justify-content: space-between;
        }
        
        .rows-per-page span {
            font-size: 12px;
        }
        
        .rows-per-page select {
            flex: 1;
            max-width: 120px;
        }
        
        /* Funding Details Modal Mobile Styles */
        .funding-details-row {
            padding: 12px 16px;
            flex-wrap: wrap;
        }
        
        .funding-details-label {
            font-size: 13px;
            width: 100%;
            margin-bottom: 4px;
        }
        
        .funding-details-value {
            font-size: 13px;
            width: 100%;
            text-align: left;
            margin-left: 0;
        }
        
        /* Modal Mobile Styles */
        .wallet-modal .modal-dialog,
        .wallet-alert-modal .modal-dialog {
            max-width: 95%;
            margin: 10px auto;
        }
        
        .wallet-modal .modal-header,
        .wallet-alert-modal .modal-header {
            padding: 16px;
        }
        
        .wallet-modal .modal-title,
        .wallet-alert-modal .modal-title {
            font-size: 16px;
        }
        
        .wallet-modal .modal-body,
        .wallet-alert-modal .modal-body {
            padding: 16px;
        }
        
        .wallet-modal .modal-footer,
        .wallet-alert-modal .modal-footer {
            padding: 16px;
            flex-direction: column;
            gap: 8px;
        }
        
        .modal-btn-cancel,
        .modal-btn-submit,
        .modal-btn-primary {
            width: 100%;
        }
        
        .modal-form-row {
            flex-direction: column;
            gap: 0;
        }
        
        .modal-form-row .modal-form-group {
            margin-bottom: 24px;
        }
        
        .alert-icon-container {
            width: 60px;
            height: 60px;
            margin-bottom: 16px;
        }
        
        .alert-icon-container i {
            font-size: 30px;
        }
        
        .alert-title {
            font-size: 18px;
        }
        
        .alert-message {
            font-size: 14px;
        }
        
        .alert-reference {
            width: 100%;
            box-sizing: border-box;
        }

        /* Fund My Business Modal Mobile Styles */
        .fund-business-modal .modal-dialog,
        .fund-business-modal .modal-content {
            max-width: 95%;
            margin: 10px auto;
        }

        .fund-business-modal .modal-header,
        .fund-business-modal .modal-body,
        .fund-business-modal .modal-footer {
            padding: 16px;
        }

        .fund-business-modal .modal-footer {
            flex-direction: column;
            gap: 8px;
        }

        .fund-business-modal .btn-share-via,
        .fund-business-modal .btn-copy-link {
            width: 100%;
        }

        .mobile-bottom-sheet .tab-selector {
            margin-bottom: 16px;
        }

        .mobile-bottom-sheet .info-banner-fund {
            margin-bottom: 16px;
        }

        .mobile-bottom-sheet .form-group-fund {
            margin-bottom: 16px;
        }

        .mobile-bottom-sheet .mobile-bottom-sheet-footer {
            gap: 8px;
        }

        .mobile-bottom-sheet .mobile-bottom-sheet-btn-secondary,
        .mobile-bottom-sheet .mobile-bottom-sheet-btn-primary {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }
    
    @media (max-width: 480px) {
        .breadcrumb-section {
            font-size: 10px;
        }
        
        .page-title {
            font-size: 20px;
        }
        
        .summary-card-amount {
            font-size: 18px;
        }
        
        .summary-card-currency {
            font-size: 11px;
        }
        
        .summary-card-value {
            font-size: 18px;
        }
        
        .funding-table th,
        .funding-table td {
            padding: 8px 4px;
            font-size: 11px;
        }
        
        .recent-transactions-table th,
        .recent-transactions-table td {
            padding: 8px 8px;
            font-size: 11px;
        }
        
        .status-badge {
            font-size: 11px;
            padding: 3px 8px;
        }
        
        .pagination-btn {
            width: 28px;
            height: 28px;
            font-size: 12px;
        }
    }
</style>

<!-- Breadcrumbs - Full Width -->
<div class="breadcrumb-section" style="width: 100%; margin: 0; margin-top: 0;">
    <a href="{{ url('/dashboard') }}">{{ __('custom.Core Modules') }}</a>
    <span style="color: #6a7282;">›</span>
    <a href="{{ route('wallet.index') }}">{{ __('custom.Digital Wallet') }}</a>
    <span style="color: #6a7282;">›</span>
    <span class="active">{{ __('custom.Wallet Overview') }}</span>
</div>

<div class="container-fluid">
    <div class="wallet-overview-page">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title-section">
                <i class="dripicons-wallet" style="font-size: 20px;"></i>
                <h1 class="page-title">{{ __('custom.Wallet Overview') }}</h1>
                            </div>
            <div class="action-buttons">
                <button class="btn-fund-business">{{ __('custom.Fund My Business') }}</button>
                <button class="btn-add-balance" id="btn-add-to-wallet">{{ __('custom.Add Balance') }}</button>
                            </div>
                        </div>
        
        <!-- Info Banner -->
        <div class="info-banner">
            <div class="info-banner-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M11.999 8C11.861 8 11.749 8.112 11.75 8.25C11.75 8.388 11.862 8.5 12 8.5C12.138 8.5 12.25 8.388 12.25 8.25C12.25 8.112 12.138 8 11.999 8" stroke="#707070" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 21.0001V21.0001C7.029 21.0001 3 16.9711 3 12.0001V12.0001C3 7.02912 7.029 3.00012 12 3.00012V3.00012C16.971 3.00012 21 7.02912 21 12.0001V12.0001C21 16.9711 16.971 21.0001 12 21.0001Z" stroke="#707070" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 11.9999V16.9999" stroke="#707070" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <p class="info-banner-text">{{ __('custom.Top-ups clear in 24-48 hours for digital products. Store Credit is available immediately for other Tillmate purchases.') }}</p>
        </div>
        
        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card">
                <p class="summary-card-title">{{ __('custom.Available Store Credits') }}</p>
                <div class="summary-card-amount">
                    <span class="summary-card-currency">{{ $wallet->currency ?? 'USD' }}</span>
                    <span class="summary-card-value">{{ number_format((float) ($wallet->balance ?? 0), 2) }}</span>
                </div>
            </div>
            <div class="summary-card">
                <p class="summary-card-title">{{ __('custom.Digital Product Spend Limit') }}</p>
                <div class="summary-card-amount">
                    <span class="summary-card-currency">{{ $wallet->currency ?? 'USD' }}</span>
                    <span class="summary-card-value">{{ number_format((float) ($digitalProductSpendLimit ?? 20000), 2) }}</span>
                </div>
                    </div>
            <div class="summary-card">
                <p class="summary-card-title">{{ __('custom.Clearing (24-48 hours)') }}</p>
                <div class="summary-card-amount">
                    <span class="summary-card-currency">{{ $wallet->currency ?? 'USD' }}</span>
                    <span class="summary-card-value">{{ number_format((float) ($clearingAmount ?? 0), 2) }}</span>
                </div>
                </div>
            <div class="summary-card">
                <p class="summary-card-title">{{ __('custom.Reserved Balance') }}</p>
                <div class="summary-card-amount">
                    <span class="summary-card-currency">{{ $wallet->currency ?? 'USD' }}</span>
                    <span class="summary-card-value">{{ number_format((float) ($reservedBalance ?? 0), 2) }}</span>
                </div>
            </div>
        </div>
        
        <!-- Summary Sections -->
        <div class="summary-sections">
            <!-- Funding Request Summary -->
            <div class="summary-section-card">
                <h3 class="section-title">{{ __('custom.Funding Request Summary') }}</h3>
                <div class="progress-container">
                    <div class="progress-header">
                        <span class="progress-label">{{ __('custom.Request Sent') }}</span>
                        <span class="progress-amount">{{ $fundingRequestTotal }}</span>
                    </div>
                    <div class="progress-bar-container">
                        @php
                            $total = $fundingRequestTotal;
                            $completedPercent = $total > 0 ? ($fundingRequestCompleted / $total) * 100 : 0;
                            $pendingPercent = $total > 0 ? ($fundingRequestPending / $total) * 100 : 0;
                        @endphp
                        @if($completedPercent > 0)
                        <div class="progress-segment completed" style="width: {{ $completedPercent }}%"></div>
                        @endif
                        @if($pendingPercent > 0)
                        <div class="progress-segment pending" style="width: {{ $pendingPercent }}%"></div>
						@endif
                    </div>
                </div>
                <div class="status-cards">
                    <div class="status-card">
                        <div class="status-card-bar completed-bar"></div>
                        <div class="status-card-content">
                            <p class="status-card-amount">{{ $fundingRequestCompleted }}</p>
                            <p class="status-card-label">{{ __('custom.Completed') }}</p>
                        </div>
                    </div>
                    <div class="status-card">
                        <div class="status-card-bar pending-bar"></div>
                        <div class="status-card-content">
                            <p class="status-card-amount">{{ $fundingRequestPending }}</p>
                            <p class="status-card-label">{{ __('db.Pending') }}</p>
                        </div>
                    </div>
			</div>
		</div>
            
            <!-- Recent Transactions -->
            <div class="summary-section-card">
                <h3 class="section-title">
                    {{ __('custom.Recent Transactions') }}
                    <!-- <a href="{{ route('wallet.transactions') }}" class="section-link">See Wallet Transactions</a> -->
                </h3>
                <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="recent-transactions-table">
						<thead>
							<tr>
                            <th>{{ __('db.Product') }}</th>
								<th>{{ __('db.Status') }}</th>
								<th>{{ __('db.Amount') }}</th>
							</tr>
						</thead>
						<tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr>
                            <td>{{ $transaction->description ?? __('custom.Wallet Top-up') }}</td>
                            <td>
                                <span class="status-badge {{ strtolower($transaction->status) }}">
                                    @if($transaction->status == 'completed')
                                        <i class="dripicons-checkmark"></i>
                                    @elseif($transaction->status == 'pending')
                                        <i class="dripicons-clock"></i>
                                    @elseif($transaction->status == 'processing')
                                        <i class="dripicons-media-play"></i>
										@endif
                                    {{ $transaction->status == 'completed' ? __('custom.Completed') : ($transaction->status == 'pending' ? __('db.Pending') : ($transaction->status == 'processing' ? __('db.Processing') : ucfirst($transaction->status))) }}
                                </span>
									</td>
                            <td>{{ $transaction->currency }} {{ number_format((float) abs($transaction->amount), 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 20px; color: #6b7280;">
                                {{ __('custom.No recent transactions') }}
									</td>
								</tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
												</div>
        
        <!-- Funding Request Table -->
        <div class="table-section">
            <div class="table-header">
                <h3 class="table-title">{{ __('custom.Funding Request') }}</h3>
                <div class="search-filter-section" style="position: relative;">
                    <form method="GET" action="{{ route('wallet.index') }}" class="search-filter-form">
                        <div class="search-input-wrapper">
                            <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <circle cx="7.37495" cy="7.37569" r="4.70796" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.3385 13.339L10.7041 10.7046" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input type="text" name="search" class="search-input" placeholder="{{ __('custom.Search data') }}" value="{{ $search }}" onkeypress="if(event.key === 'Enter') this.form.submit();">
                        </div>
                        @if($status)
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <div style="position: relative;">
                            <button type="button" class="filter-btn" onclick="toggleFilter()">
                                <svg class="filter-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M12 3.33333H14" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2 3.33333H9.33333" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M6.66699 8.00008H14.0003" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2 8.00008H4" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 12.6668H14" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2 12.6668H9.33333" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.6101 2.39052C12.1308 2.91122 12.1308 3.75544 11.6101 4.27614C11.0894 4.79684 10.2452 4.79684 9.72451 4.27614C9.20381 3.75545 9.20381 2.91122 9.72451 2.39052C10.2452 1.86983 11.0894 1.86983 11.6101 2.39052" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M6.27614 7.05727C6.79684 7.57797 6.79684 8.42219 6.27614 8.94289C5.75545 9.46359 4.91122 9.46359 4.39052 8.94289C3.86983 8.42219 3.86983 7.57797 4.39052 7.05727C4.91122 6.53657 5.75544 6.53657 6.27614 7.05727" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.6101 11.724C12.1308 12.2447 12.1308 13.0889 11.6101 13.6096C11.0894 14.1303 10.2452 14.1303 9.72451 13.6096C9.20381 13.0889 9.20381 12.2447 9.72451 11.724C10.2452 11.2033 11.0894 11.2033 11.6101 11.724" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                {{ __('custom.Filter') }}
                            </button>
                            <div id="status-filter" style="display: none; position: absolute; top: 100%; right: 0; margin-top: 8px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1); min-width: 180px;">
                                <label style="display: block; margin-bottom: 8px; font-size: 12px; font-weight: 600; color: #6b7280;">{{ __('db.Status') }}</label>
                                <select name="status" id="status-select" style="width: 100%; height: 32px; padding: 0 8px; border: 1px solid #e5e7eb; border-radius: 6px; margin-bottom: 8px;">
                                    <option value="">{{ __('custom.All Status') }}</option>
                                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>{{ __('db.Pending') }}</option>
                                    <option value="processing" {{ $status == 'processing' ? 'selected' : '' }}>{{ __('db.Processing') }}</option>
                                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>{{ __('custom.Completed') }}</option>
                                </select>
                                <div style="display: flex; gap: 8px;">
                                    <button type="submit" style="flex: 1; padding: 8px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">{{ __('custom.Apply') }}</button>
                                    <button type="button" onclick="clearFilter()" style="flex: 1; padding: 8px; background: #f3f4f6; color: #000; border: 1px solid #e5e7eb; border-radius: 6px; cursor: pointer; font-size: 14px;">{{ __('db.Clear') }}</button>
											</div>
												</div>
												</div>
                    </form>
												</div>
											</div>
            
            <!-- Desktop Table View -->
            <div style="overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%;" class="funding-table-desktop">
            <table class="funding-table">
                <thead>
                    <tr>
                        <th>
                            Request ID
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Date
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Amount
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Status
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th>
                            Payer
                            <i class="dripicons-arrow-up-down" style="margin-left: 4px;"></i>
                        </th>
                        <th style="width: 48px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fundingRequests as $request)
                    <tr>
                        <td>{{ $request->reference ?? '#ORD-' . $request->id }}</td>
                        <td>{{ $request->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $request->currency }} {{ number_format((float) abs($request->amount), 2) }}</td>
                        <td>
                            <span class="status-badge {{ strtolower($request->status) }}">
                                @if($request->status == 'completed')
                                    <i class="dripicons-checkmark"></i>
                                @elseif($request->status == 'pending')
                                    <i class="dripicons-clock"></i>
                                @elseif($request->status == 'processing')
                                    <i class="dripicons-media-play"></i>
											@endif
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td>
                            @if($request->payer_name || $request->payer_email)
                                <div style="font-size: 13px;">
                                    @if($request->payer_name)
                                        <div style="font-weight: 500; color: #030712;">{{ $request->payer_name }}</div>
                                    @endif
                                    @if($request->payer_email)
                                        <div style="color: #6b7280; font-size: 12px;">{{ $request->payer_email }}</div>
                                    @endif
                                </div>
                            @else
                                <span style="color: #9ca3af; font-size: 13px;">-</span>
                            @endif
                        </td>
                        <td>
                            <i class="dripicons-dots-3" style="cursor: pointer;"></i>
									</td>
								</tr>
							@empty
								<tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #6b7280;">
                            No funding requests found
                        </td>
								</tr>
							@endforelse
						</tbody>
					</table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="funding-cards-mobile">
                @forelse($fundingRequests as $request)
                <div class="funding-card-mobile" 
                     data-request-id="{{ $request->id }}"
                     data-request-reference="{{ $request->reference ?? '#ORD-' . $request->id }}"
                     data-request-date="{{ $request->created_at->format('d M Y H:i') }}"
                     data-request-amount="{{ number_format((float) abs($request->amount), 2) }}"
                     data-request-currency="{{ $request->currency }}"
                     data-request-status="{{ $request->status }}"
                     data-request-payer-name="{{ $request->payer_name ?? '' }}"
                     data-request-payer-email="{{ $request->payer_email ?? '' }}">
                    <div class="funding-card-header" onclick="toggleFundingCard(this)">
                        <span class="funding-card-id">{{ $request->reference ?? '#ORD-' . $request->id }}</span>
                        <svg class="funding-card-arrow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M8 10L12 14L16 10" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="funding-card-content">
                        <div class="funding-card-data-row">
                            <span class="funding-card-label">Date</span>
                            <span class="funding-card-data">{{ $request->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="funding-card-data-row">
                            <span class="funding-card-label">Amount</span>
                            <span class="funding-card-data">{{ $request->currency }} {{ number_format((float) abs($request->amount), 2) }}</span>
                        </div>
                        <div class="funding-card-data-row">
                            <span class="funding-card-label">Status</span>
                            <span class="funding-card-data">
                                <span class="status-badge {{ strtolower($request->status) }}">
                                    @if($request->status == 'completed')
                                        <i class="dripicons-checkmark"></i>
                                    @elseif($request->status == 'pending')
                                        <i class="dripicons-clock"></i>
                                    @elseif($request->status == 'processing')
                                        <i class="dripicons-media-play"></i>
                                    @endif
                                    {{ ucfirst($request->status) }}
                                </span>
                            </span>
                        </div>
                        @if($request->payer_name || $request->payer_email)
                        <div class="funding-card-data-row">
                            <span class="funding-card-label">Payer</span>
                            <span class="funding-card-data">
                                @if($request->payer_name)
                                    <div style="font-weight: 500;">{{ $request->payer_name }}</div>
                                @endif
                                @if($request->payer_email)
                                    <div style="font-size: 12px; color: #6b7280;">{{ $request->payer_email }}</div>
                                @endif
                            </span>
                        </div>
                        @endif
                        <div class="funding-card-actions-row">
                            <button type="button" class="funding-card-action-btn" onclick="event.stopPropagation(); toggleFundingCardActions(this)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M12.3378 8.00339C12.3378 8.18757 12.1885 8.33687 12.0044 8.33687C11.8202 8.33687 11.6709 8.18757 11.6709 8.00339C11.6709 7.81922 11.8202 7.66992 12.0044 7.66992C12.1885 7.66992 12.3378 7.81922 12.3378 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.33687 8.00339C8.33687 8.18757 8.18757 8.33687 8.00339 8.33687C7.81922 8.33687 7.66992 8.18757 7.66992 8.00339C7.66992 7.81922 7.81922 7.66992 8.00339 7.66992C8.18757 7.66992 8.33687 7.81922 8.33687 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.33491 8.00339C4.33491 8.18757 4.18561 8.33687 4.00144 8.33687C3.81727 8.33687 3.66797 8.18757 3.66797 8.00339C3.66797 7.81922 3.81727 7.66992 4.00144 7.66992C4.18561 7.66992 4.33491 7.81922 4.33491 8.00339" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <div class="funding-card-actions-menu" style="display: none;">
                                <a href="#" class="funding-card-action-item" onclick="event.stopPropagation(); viewFundingRequestDetails(this); return false;">View Details</a>
                                {{-- <a href="#" class="funding-card-action-item" onclick="event.stopPropagation(); downloadFundingRequestReceipt(this); return false;">Download Receipt</a> --}}
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="funding-card-empty">
                    <p style="text-align: center; padding: 40px; color: #6b7280; margin: 0;">
                        No funding requests found
                    </p>
                </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            <div class="pagination-section">
                <div class="pagination-info">
                    Showing {{ $fundingRequests->firstItem() ?? 0 }} to {{ $fundingRequests->lastItem() ?? 0 }} of {{ $fundingRequests->total() }} entries
                </div>
                <div class="pagination-controls">
                    <div style="display: flex; gap: 8px; align-items: center;">
                        @if($fundingRequests->onFirstPage())
                            <button class="pagination-btn" disabled>
                                <i class="dripicons-chevron-left"></i>
                            </button>
                        @else
                            <a href="{{ $fundingRequests->previousPageUrl() }}" class="pagination-btn">
                                <i class="dripicons-chevron-left"></i>
                            </a>
                        @endif
                        
                        @foreach($fundingRequests->getUrlRange(1, $fundingRequests->lastPage()) as $page => $url)
                            @if($page == $fundingRequests->currentPage())
                                <span class="pagination-btn active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="pagination-btn">{{ $page }}</a>
                            @endif
                        @endforeach
                        
                        @if($fundingRequests->hasMorePages())
                            <a href="{{ $fundingRequests->nextPageUrl() }}" class="pagination-btn">
                                <i class="dripicons-chevron-right"></i>
                            </a>
                        @else
                            <button class="pagination-btn" disabled>
                                <i class="dripicons-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                    <div class="rows-per-page">
                        <form method="GET" action="{{ route('wallet.index') }}" style="display: flex; align-items: center; gap: 8px;">
                            @if($search)
                                <input type="hidden" name="search" value="{{ $search }}">
                            @endif
                            @if($status)
                                <input type="hidden" name="status" value="{{ $status }}">
                            @endif
                            <span style="font-size: 14px; color: #6b7280;">Rows per page:</span>
                            <select name="per_page" onchange="this.form.submit()" style="height: 32px; padding: 0 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 14px;">
                                <option value="10" {{ $fundingRequests->perPage() == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ $fundingRequests->perPage() == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ $fundingRequests->perPage() == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ $fundingRequests->perPage() == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </form>
                    </div>
                </div>
				</div>
			</div>
		</div>
</div>

<!-- Add to Wallet Modal - Desktop -->
<div id="wallet-topup-modal" tabindex="-1" role="dialog" aria-labelledby="walletTopupLabel" aria-hidden="true" class="modal fade wallet-modal text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="walletTopupLabel" class="modal-title">{{ __('custom.Add Balance') }}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i class="dripicons-cross"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Info Banner -->
                <div class="modal-info-banner">
                    <p>Top-ups clear in 24–48 hours for digital products. Store Credit is available immediately for other Tillmate purchases.</p>
                </div>
                
                <!-- Amount Field -->
                <div class="modal-form-group">
                    <label for="wallet-topup-amount">Amount</label>
                    <input 
                        type="number" 
                        min="0.5" 
                        step="0.01" 
                        id="wallet-topup-amount" 
                        placeholder="Specify the amount you would like to add to your store credits"
                        autocomplete="off"
                    >
                    <small id="wallet-topup-error" class="modal-error d-none"></small>
                </div>
                
                <!-- Card Details (Hidden until amount is entered) -->
                <div id="stripe-card-container" class="d-none">
                    <div class="modal-form-group">
                        <label>Card Details</label>
                        <div id="card-element" class="stripe-card-element"></div>
                        <small id="card-errors" class="modal-error"></small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-btn-cancel" data-dismiss="modal">Cancel</button>
                <button type="button" class="modal-btn-submit" id="btn-topup-start">{{ __('custom.Add Balance') }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Add to Wallet Modal - Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="wallet-topup-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{ __('custom.Add Balance') }}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            <!-- Info Banner -->
            <div class="modal-info-banner">
                <p>Top-ups clear in 24–48 hours for digital products. Store Credit is available immediately for other Tillmate purchases.</p>
            </div>
            
            <!-- Amount Field -->
            <div class="modal-form-group">
                <label for="wallet-topup-amount-mobile">Amount</label>
                <input 
                    type="number" 
                    min="0.5" 
                    step="0.01" 
                    id="wallet-topup-amount-mobile" 
                    placeholder="Specify the amount you would like to add to your store credits"
                    autocomplete="off"
                >
                <small id="wallet-topup-error-mobile" class="modal-error d-none"></small>
            </div>
            
            <!-- Card Details (Hidden until amount is entered) -->
            <div id="stripe-card-container-mobile" class="d-none">
                <div class="modal-form-group">
                    <label>Card Details</label>
                    <div id="card-element-mobile" class="stripe-card-element"></div>
                    <small id="card-errors-mobile" class="modal-error"></small>
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-topup-cancel-mobile">Cancel</button>
            <button type="button" class="mobile-bottom-sheet-btn-primary" id="btn-topup-start-mobile">{{ __('custom.Add Balance') }}</button>
        </div>
    </div>
</div>

<!-- Wallet Result Modal - Desktop -->
<div id="wallet-alert-modal" tabindex="-1" role="dialog" aria-labelledby="walletAlertLabel" aria-hidden="true" class="modal fade wallet-alert-modal text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="walletAlertLabel" class="modal-title">Payment Status</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i class="dripicons-cross"></i>
                </button>
            </div>
            <div class="modal-body" id="wallet-alert-body">
                <!-- Content will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-btn-primary" data-dismiss="modal">Continue</button>
            </div>
        </div>
    </div>
</div>

<!-- Wallet Result Modal - Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="wallet-alert-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title" id="wallet-alert-title-mobile">Payment Status</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close" id="wallet-alert-close-mobile">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body" id="wallet-alert-body-mobile">
            <!-- Content will be dynamically inserted here -->
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-primary" id="wallet-alert-continue-mobile" style="width: 100%;">Continue</button>
        </div>
    </div>
</div>

<!-- Fund My Business Modal - Desktop -->
<div id="fund-business-modal" tabindex="-1" role="dialog" aria-labelledby="fundBusinessLabel" aria-hidden="true" class="modal fade fund-business-modal text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="fundBusinessLabel" class="modal-title">{{ __('custom.Fund My Business') }}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <!-- Tab Selector -->
                <div class="tab-selector">
                    <button type="button" class="tab-button active" data-tab="fixed">Fixed Amounts</button>
                    <button type="button" class="tab-button" data-tab="free">Free Inputs</button>
                </div>

                <!-- Info Banner -->
                <div class="info-banner-fund">
                    Funds will be converted to Store Credit and cannot be withdrawn.
                </div>

                <!-- Amount Input (only shown for Fixed Amounts tab) -->
                <div class="form-group-fund" id="amount-input-group">
                    <label class="form-label-fund">Amount</label>
                    <input
                        type="number"
                        class="form-input-fund"
                        id="fund-amount-input"
                        placeholder="Specify the amount you would like to request to your store credits"
                        min="0.01"
                        step="0.01"
                    >
                </div>
            </div>
            <div class="modal-footer" style="position: relative;">
                <div style="position: relative;">
                    <button type="button" class="btn-share-via" id="btn-share-via-desktop">
                        Share via ...
                    </button>
                    <div id="share-menu-desktop" style="display: none; position: absolute; bottom: 100%; left: 0; margin-bottom: 8px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; min-width: 200px; padding: 8px;">
                        <a href="#" class="share-option" data-platform="email" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #030712; text-decoration: none; border-bottom: 1px solid #e5e7eb; transition: background 0.2s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M2.5 6.66667L9.0755 11.0504C9.63533 11.4236 10.3647 11.4236 10.9245 11.0504L17.5 6.66667M4.16667 15H15.8333C16.7538 15 17.5 14.2538 17.5 13.3333V6.66667C17.5 5.74619 16.7538 5 15.8333 5H4.16667C3.24619 5 2.5 5.74619 2.5 6.66667V13.3333C2.5 14.2538 3.24619 15 4.16667 15Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Email</span>
                        </a>
                        <a href="#" class="share-option" data-platform="whatsapp" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #030712; text-decoration: none; border-bottom: 1px solid #e5e7eb; transition: background 0.2s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16.25 3.75L3.75 16.25L7.5 20L16.25 11.25M16.25 3.75L13.75 1.25M16.25 3.75L18.75 6.25" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>WhatsApp</span>
                        </a>
                        <a href="#" class="share-option" data-platform="facebook" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #030712; text-decoration: none; border-bottom: 1px solid #e5e7eb; transition: background 0.2s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M10 18.3333C14.6024 18.3333 18.3333 14.6024 18.3333 10C18.3333 5.39763 14.6024 1.66667 10 1.66667C5.39763 1.66667 1.66667 5.39763 1.66667 10C1.66667 14.6024 5.39763 18.3333 10 18.3333Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10 6.66667V13.3333M6.66667 10H13.3333" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Facebook</span>
                        </a>
                        <a href="#" class="share-option" data-platform="twitter" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #030712; text-decoration: none; transition: background 0.2s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M18.3333 2.5L11.6667 9.16667M18.3333 2.5L12.5 18.3333L9.16667 11.6667L1.66667 18.3333L3.33333 10.8333L10.8333 3.33333L18.3333 2.5Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Twitter</span>
                        </a>
                    </div>
                </div>
                <button type="button" class="btn-copy-link">
                    <div class="btn-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M9.11046 10.826C8.79843 10.5536 8.32464 10.5857 8.05222 10.8977C7.77981 11.2098 7.81192 11.6835 8.12396 11.956L8.61721 11.391L9.11046 10.826ZM14.1665 11.391L14.6597 11.956C14.6725 11.9448 14.6848 11.9333 14.6968 11.9213L14.1665 11.391ZM9.47917 3.91917C9.18319 4.20894 9.17816 4.68379 9.46793 4.97977C9.75771 5.27575 10.2326 5.28078 10.5285 4.991L10.0039 4.45509L9.47917 3.91917ZM10.8972 9.18263C11.2093 9.45505 11.6831 9.42293 11.9555 9.1109C12.2279 8.79887 12.1958 8.32509 11.8837 8.05267L11.3905 8.61765L10.8972 9.18263ZM5.84124 8.61765L5.34799 8.05267C5.33524 8.0638 5.32287 8.07536 5.3109 8.08733L5.84124 8.61765ZM10.5285 16.0895C10.8245 15.7997 10.8295 15.3249 10.5398 15.0289C10.25 14.7329 9.77514 14.7279 9.47917 15.0177L10.0039 15.5536L10.5285 16.0895ZM8.61721 11.391L8.12396 11.956C9.99601 13.5903 12.7877 13.5903 14.6597 11.956L14.1665 11.391L13.6732 10.826C12.3663 11.967 10.4174 11.967 9.11046 10.826L8.61721 11.391ZM14.1665 11.391L14.6968 11.9213L16.0834 10.5347L15.5531 10.0043L15.0228 9.47401L13.6361 10.8607L14.1665 11.391ZM15.5531 10.0043L16.089 10.529C17.8814 8.69823 17.8659 5.76569 16.0542 3.95398L15.5239 4.48431L14.9935 5.01464C16.2239 6.24495 16.2344 8.23639 15.0172 9.47965L15.5531 10.0043ZM15.5239 4.48431L16.0542 3.95398C14.2425 2.14227 11.31 2.12675 9.47917 3.91917L10.0039 4.45509L10.5285 4.991C11.7718 3.77379 13.7632 3.78434 14.9935 5.01464L15.5239 4.48431ZM11.3905 8.61765L11.8837 8.05267C10.0117 6.41829 7.22005 6.41829 5.34799 8.05267L5.84124 8.61765L6.33449 9.18263C7.64142 8.04164 9.59032 8.04164 10.8972 9.18263L11.3905 8.61765ZM5.84124 8.61765L5.3109 8.08733L3.92426 9.47402L4.4546 10.0043L4.98494 10.5347L6.37158 9.14797L5.84124 8.61765ZM4.4546 10.0043L3.91868 9.47965C2.12626 11.3104 2.14179 14.243 3.9535 16.0547L4.48383 15.5244L5.01416 14.994C3.78385 13.7637 3.77331 11.7723 4.99051 10.529L4.4546 10.0043ZM4.48383 15.5244L3.9535 16.0547C5.7652 17.8664 8.69774 17.8819 10.5285 16.0895L10.0039 15.5536L9.47917 15.0177C8.2359 16.2349 6.24446 16.2243 5.01416 14.994L4.48383 15.5244Z" fill="white"/>
                        </svg>
                    </div>
                    Copy Link
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Fund My Business Modal - Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="fund-business-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{ __('custom.Fund My Business') }}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            <!-- Tab Selector -->
            <div class="tab-selector">
                <button type="button" class="tab-button active" data-tab="fixed">Fixed Amounts</button>
                <button type="button" class="tab-button" data-tab="free">Free Inputs</button>
            </div>

            <!-- Info Banner -->
            <div class="info-banner-fund">
                Funds will be converted to Store Credit and cannot be withdrawn.
            </div>

            <!-- Amount Input (only shown for Fixed Amounts tab) -->
            <div class="form-group-fund" id="amount-input-group-mobile">
                <label class="form-label-fund">Amount</label>
                <input
                    type="number"
                    class="form-input-fund"
                    id="fund-amount-input-mobile"
                    placeholder="Specify the amount you would like to request to your store credits"
                    min="0.01"
                    step="0.01"
                >
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer" style="position: relative;">
            <div style="position: relative; flex: 1;">
                <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-share-via-mobile">Share via ...</button>
                <div id="share-menu-mobile" style="display: none; position: absolute; bottom: 100%; left: 0; margin-bottom: 8px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; min-width: 200px; padding: 8px; width: 100%;">
                    <a href="#" class="share-option" data-platform="email" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #030712; text-decoration: none; border-bottom: 1px solid #e5e7eb; transition: background 0.2s;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M2.5 6.66667L9.0755 11.0504C9.63533 11.4236 10.3647 11.4236 10.9245 11.0504L17.5 6.66667M4.16667 15H15.8333C16.7538 15 17.5 14.2538 17.5 13.3333V6.66667C17.5 5.74619 16.7538 5 15.8333 5H4.16667C3.24619 5 2.5 5.74619 2.5 6.66667V13.3333C2.5 14.2538 3.24619 15 4.16667 15Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Email</span>
                    </a>
                    <a href="#" class="share-option" data-platform="whatsapp" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #030712; text-decoration: none; border-bottom: 1px solid #e5e7eb; transition: background 0.2s;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M16.25 3.75L3.75 16.25L7.5 20L16.25 11.25M16.25 3.75L13.75 1.25M16.25 3.75L18.75 6.25" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>WhatsApp</span>
                    </a>
                    <a href="#" class="share-option" data-platform="facebook" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #030712; text-decoration: none; border-bottom: 1px solid #e5e7eb; transition: background 0.2s;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M10 18.3333C14.6024 18.3333 18.3333 14.6024 18.3333 10C18.3333 5.39763 14.6024 1.66667 10 1.66667C5.39763 1.66667 1.66667 5.39763 1.66667 10C1.66667 14.6024 5.39763 18.3333 10 18.3333Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 6.66667V13.3333M6.66667 10H13.3333" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Facebook</span>
                    </a>
                    <a href="#" class="share-option" data-platform="twitter" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #030712; text-decoration: none; transition: background 0.2s;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M18.3333 2.5L11.6667 9.16667M18.3333 2.5L12.5 18.3333L9.16667 11.6667L1.66667 18.3333L3.33333 10.8333L10.8333 3.33333L18.3333 2.5Z" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Twitter</span>
                    </a>
                </div>
            </div>
            <button type="button" class="mobile-bottom-sheet-btn-primary">
                <div class="btn-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M9.11046 10.826C8.79843 10.5536 8.32464 10.5857 8.05222 10.8977C7.77981 11.2098 7.81192 11.6835 8.12396 11.956L8.61721 11.391L9.11046 10.826ZM14.1665 11.391L14.6597 11.956C14.6725 11.9448 14.6848 11.9333 14.6968 11.9213L14.1665 11.391ZM9.47917 3.91917C9.18319 4.20894 9.17816 4.68379 9.46793 4.97977C9.75771 5.27575 10.2326 5.28078 10.5285 4.991L10.0039 4.45509L9.47917 3.91917ZM10.8972 9.18263C11.2093 9.45505 11.6831 9.42293 11.9555 9.1109C12.2279 8.79887 12.1958 8.32509 11.8837 8.05267L11.3905 8.61765L10.8972 9.18263ZM5.84124 8.61765L5.34799 8.05267C5.33524 8.0638 5.32287 8.07536 5.3109 8.08733L5.84124 8.61765ZM10.5285 16.0895C10.8245 15.7997 10.8295 15.3249 10.5398 15.0289C10.25 14.7329 9.77514 14.7279 9.47917 15.0177L10.0039 15.5536L10.5285 16.0895ZM8.61721 11.391L8.12396 11.956C9.99601 13.5903 12.7877 13.5903 14.6597 11.956L14.1665 11.391L13.6732 10.826C12.3663 11.967 10.4174 11.967 9.11046 10.826L8.61721 11.391ZM14.1665 11.391L14.6968 11.9213L16.0834 10.5347L15.5531 10.0043L15.0228 9.47401L13.6361 10.8607L14.1665 11.391ZM15.5531 10.0043L16.089 10.529C17.8814 8.69823 17.8659 5.76569 16.0542 3.95398L15.5239 4.48431L14.9935 5.01464C16.2239 6.24495 16.2344 8.23639 15.0172 9.47965L15.5531 10.0043ZM15.5239 4.48431L16.0542 3.95398C14.2425 2.14227 11.31 2.12675 9.47917 3.91917L10.0039 4.45509L10.5285 4.991C11.7718 3.77379 13.7632 3.78434 14.9935 5.01464L15.5239 4.48431ZM11.3905 8.61765L11.8837 8.05267C10.0117 6.41829 7.22005 6.41829 5.34799 8.05267L5.84124 8.61765L6.33449 9.18263C7.64142 8.04164 9.59032 8.04164 10.8972 9.18263L11.3905 8.61765ZM5.84124 8.61765L5.3109 8.08733L3.92426 9.47402L4.4546 10.0043L4.98494 10.5347L6.37158 9.14797L5.84124 8.61765ZM4.4546 10.0043L3.91868 9.47965C2.12626 11.3104 2.14179 14.243 3.9535 16.0547L4.48383 15.5244L5.01416 14.994C3.78385 13.7637 3.77331 11.7723 4.99051 10.529L4.4546 10.0043ZM4.48383 15.5244L3.9535 16.0547C5.7652 17.8664 8.69774 17.8819 10.5285 16.0895L10.0039 15.5536L9.47917 15.0177C8.2359 16.2349 6.24446 16.2243 5.01416 14.994L4.48383 15.5244Z" fill="white"/>
                    </svg>
                </div>
                Copy Link
            </button>
        </div>
    </div>
</div>

<!-- Funding Request Details Modal - Desktop -->
<div id="funding-request-details-modal" tabindex="-1" role="dialog" aria-labelledby="fundingRequestDetailsLabel" aria-hidden="true" class="modal fade wallet-modal text-left funding-details-modal-desktop">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="fundingRequestDetailsLabel" class="modal-title">{{ __('custom.Funding Request Details') }}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i class="dripicons-cross"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="funding-details-section">
                    <div class="funding-details-row">
                        <span class="funding-details-label">Request ID</span>
                        <span class="funding-details-value" id="detail-request-id">-</span>
                    </div>
                    <div class="funding-details-row">
                        <span class="funding-details-label">Date</span>
                        <span class="funding-details-value" id="detail-date">-</span>
                    </div>
                    <div class="funding-details-row">
                        <span class="funding-details-label">Amount</span>
                        <span class="funding-details-value" id="detail-amount">-</span>
                    </div>
                    <div class="funding-details-row">
                        <span class="funding-details-label">Status</span>
                        <span class="funding-details-value" id="detail-status">-</span>
                    </div>
                    <div class="funding-details-row" id="detail-payer-row" style="display: none;">
                        <span class="funding-details-label">Payer</span>
                        <span class="funding-details-value" id="detail-payer">-</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-btn-cancel" data-dismiss="modal">Close</button>
                {{-- <button type="button" class="modal-btn-submit" id="btn-download-receipt-modal">Download Receipt</button> --}}
            </div>
        </div>
    </div>
</div>

<!-- Funding Request Details Modal - Mobile Bottom Sheet -->
<div class="mobile-bottom-sheet" id="funding-request-details-mobile">
    <div class="mobile-bottom-sheet-overlay"></div>
    <div class="mobile-bottom-sheet-content">
        <div class="mobile-bottom-sheet-header">
            <h3 class="mobile-bottom-sheet-title">{{ __('custom.Funding Request Details') }}</h3>
            <button type="button" class="mobile-bottom-sheet-close" aria-label="Close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#030712" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <div class="mobile-bottom-sheet-body">
            <div class="funding-details-section">
                <div class="funding-details-row">
                    <span class="funding-details-label">Request ID</span>
                    <span class="funding-details-value" id="detail-request-id-mobile">-</span>
                </div>
                <div class="funding-details-row">
                    <span class="funding-details-label">Date</span>
                    <span class="funding-details-value" id="detail-date-mobile">-</span>
                </div>
                <div class="funding-details-row">
                    <span class="funding-details-label">Amount</span>
                    <span class="funding-details-value" id="detail-amount-mobile">-</span>
                </div>
                <div class="funding-details-row">
                    <span class="funding-details-label">Status</span>
                    <span class="funding-details-value" id="detail-status-mobile">-</span>
                </div>
                <div class="funding-details-row" id="detail-payer-row-mobile" style="display: none;">
                    <span class="funding-details-label">Payer</span>
                    <span class="funding-details-value" id="detail-payer-mobile">-</span>
                </div>
            </div>
        </div>
        <div class="mobile-bottom-sheet-footer">
            <button type="button" class="mobile-bottom-sheet-btn-secondary" id="btn-close-details-mobile">Close</button>
            {{-- <button type="button" class="mobile-bottom-sheet-btn-primary" id="btn-download-receipt-mobile">Download Receipt</button> --}}
        </div>
    </div>
</div>

<script>
function toggleFilter() {
    const filter = document.getElementById('status-filter');
    filter.style.display = filter.style.display === 'block' ? 'none' : 'block';
}

function clearFilter() {
    document.getElementById('status-select').value = '';
    const form = document.getElementById('status-select').closest('form');
    const searchInput = form.querySelector('input[name="search"]');
    const searchValue = searchInput ? searchInput.value : '';
    window.location.href = '{{ route("wallet.index") }}' + (searchValue ? '?search=' + encodeURIComponent(searchValue) : '');
}

// Close filter dropdown when clicking outside
document.addEventListener('click', function(event) {
    const filter = document.getElementById('status-filter');
    const filterBtn = event.target.closest('.filter-btn');
    if (filter && !filter.contains(event.target) && !filterBtn) {
        filter.style.display = 'none';
    }
});

// Toggle funding card expand/collapse on mobile
function toggleFundingCard(headerElement) {
    const card = headerElement.closest('.funding-card-mobile');
    const isExpanded = card.classList.contains('expanded');
    
    // Close any open action menus
    document.querySelectorAll('.funding-card-actions-menu').forEach(menu => {
        menu.style.display = 'none';
    });
    
    if (isExpanded) {
        card.classList.remove('expanded');
        headerElement.classList.remove('expanded');
    } else {
        // Optional: Close other expanded cards
        // document.querySelectorAll('.funding-card-mobile.expanded').forEach(c => {
        //     c.classList.remove('expanded');
        //     c.querySelector('.funding-card-header').classList.remove('expanded');
        // });
        
        card.classList.add('expanded');
        headerElement.classList.add('expanded');
    }
}

// Toggle funding card actions menu
function toggleFundingCardActions(buttonElement) {
    const actionsRow = buttonElement.closest('.funding-card-actions-row');
    const menu = actionsRow.querySelector('.funding-card-actions-menu');
    const isVisible = menu.style.display === 'block';
    
    // Close all other menus
    document.querySelectorAll('.funding-card-actions-menu').forEach(m => {
        if (m !== menu) {
            m.style.display = 'none';
        }
    });
    
    // Toggle current menu
    menu.style.display = isVisible ? 'none' : 'block';
}

// Close action menus when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.funding-card-actions-row')) {
        document.querySelectorAll('.funding-card-actions-menu').forEach(menu => {
            menu.style.display = 'none';
        });
    }
});

// Helper function to check if mobile
function isMobile() {
    return window.innerWidth <= 768;
}

// Helper functions for mobile bottom sheet
function openMobileBottomSheet(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeMobileBottomSheet(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }
}

// View funding request details
function viewFundingRequestDetails(linkElement) {
    // Close the action menu
    const menu = linkElement.closest('.funding-card-actions-menu');
    if (menu) {
        menu.style.display = 'none';
    }
    
    // Get the card data
    const card = linkElement.closest('.funding-card-mobile');
    const requestId = card.getAttribute('data-request-id');
    const reference = card.getAttribute('data-request-reference');
    const date = card.getAttribute('data-request-date');
    const amount = card.getAttribute('data-request-amount');
    const currency = card.getAttribute('data-request-currency');
    const status = card.getAttribute('data-request-status');
    const payerName = card.getAttribute('data-request-payer-name');
    const payerEmail = card.getAttribute('data-request-payer-email');
    
    // Get status badge HTML
    let statusBadgeHtml = '';
    if (status === 'completed') {
        statusBadgeHtml = '<span class="status-badge completed"><i class="dripicons-checkmark"></i> Completed</span>';
    } else if (status === 'pending') {
        statusBadgeHtml = '<span class="status-badge pending"><i class="dripicons-clock"></i> Pending</span>';
    } else if (status === 'processing') {
        statusBadgeHtml = '<span class="status-badge processing"><i class="dripicons-media-play"></i> Processing</span>';
    } else {
        statusBadgeHtml = '<span class="status-badge">' + status.charAt(0).toUpperCase() + status.slice(1) + '</span>';
    }
    
    // Get payer info HTML
    let payerHtml = '';
    if (payerName || payerEmail) {
        payerHtml = '';
        if (payerName) {
            payerHtml += '<div style="font-weight: 500; margin-bottom: 4px;">' + payerName + '</div>';
        }
        if (payerEmail) {
            payerHtml += '<div style="font-size: 13px; color: #6b7280;">' + payerEmail + '</div>';
        }
    }
    
    // Check if mobile or desktop
    if (isMobile()) {
        // Populate mobile modal
        document.getElementById('detail-request-id-mobile').textContent = reference;
        document.getElementById('detail-date-mobile').textContent = date;
        document.getElementById('detail-amount-mobile').textContent = currency + ' ' + amount;
        document.getElementById('detail-status-mobile').innerHTML = statusBadgeHtml;
        
        // Populate payer info
        if (payerHtml) {
            document.getElementById('detail-payer-mobile').innerHTML = payerHtml;
            document.getElementById('detail-payer-row-mobile').style.display = 'flex';
        } else {
            document.getElementById('detail-payer-row-mobile').style.display = 'none';
        }
        
        // Store request ID for download
        // document.getElementById('btn-download-receipt-mobile').setAttribute('data-request-id', requestId);
        
        // Show mobile modal
        openMobileBottomSheet('funding-request-details-mobile');
    } else {
        // Populate desktop modal
        document.getElementById('detail-request-id').textContent = reference;
        document.getElementById('detail-date').textContent = date;
        document.getElementById('detail-amount').textContent = currency + ' ' + amount;
        document.getElementById('detail-status').innerHTML = statusBadgeHtml;
        
        // Populate payer info
        if (payerHtml) {
            document.getElementById('detail-payer').innerHTML = payerHtml;
            document.getElementById('detail-payer-row').style.display = 'flex';
        } else {
            document.getElementById('detail-payer-row').style.display = 'none';
        }
        
        // Store request ID for download
        // document.getElementById('btn-download-receipt-modal').setAttribute('data-request-id', requestId);
        
        // Show desktop modal
        $('#funding-request-details-modal').modal('show');
    }
}

// Download funding request receipt
function downloadFundingRequestReceipt(linkElement) {
    // Close the action menu
    const menu = linkElement.closest('.funding-card-actions-menu');
    if (menu) {
        menu.style.display = 'none';
    }
    
    // Get the card data
    const card = linkElement.closest('.funding-card-mobile');
    const requestId = card.getAttribute('data-request-id');
    
    // Trigger download
    downloadReceipt(requestId);
}

// Download receipt function (can be called from modal button too)
function downloadReceipt(requestId) {
    if (!requestId) {
        console.error('Request ID is required for download');
        alert('Unable to download receipt: Request ID not found');
        return;
    }
    
    // Use the wallet receipt download route
    const downloadUrl = '{{ url("/wallet/transaction") }}/' + requestId + '/receipt';
    
    // Try fetch approach first to handle errors properly
    fetch(downloadUrl, {
        method: 'GET',
        headers: {
            'Accept': 'application/json, application/pdf, */*',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            if (response.status === 404) {
                throw new Error('Transaction not found');
            }
            throw new Error('Failed to download receipt: ' + response.status);
        }
        
        // Check if response is JSON (error message) or PDF
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return response.json().then(data => {
                throw new Error(data.message || 'Receipt download is not yet implemented');
            });
        }
        
        // If it's a PDF, return blob
        return response.blob();
    })
    .then(blob => {
        // Create download link
        const url = window.URL.createObjectURL(blob);
        const downloadLink = document.createElement('a');
        downloadLink.href = url;
        downloadLink.download = 'receipt-' + requestId + '.pdf';
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
        window.URL.revokeObjectURL(url);
    })
    .catch(error => {
        console.error('Download error:', error);
        alert(error.message || @json(__('custom.Failed to download receipt. Please try again or contact support.')));
    });
}

// Handle download button click in desktop modal
document.addEventListener('DOMContentLoaded', function() {
    // const downloadBtn = document.getElementById('btn-download-receipt-modal');
    // if (downloadBtn) {
    //     downloadBtn.addEventListener('click', function() {
    //         const requestId = this.getAttribute('data-request-id');
    //         if (requestId) {
    //             downloadReceipt(requestId);
    //             $('#funding-request-details-modal').modal('hide');
    //         }
    //     });
    // }
    
    // Handle download button click in mobile modal
    // const downloadBtnMobile = document.getElementById('btn-download-receipt-mobile');
    // if (downloadBtnMobile) {
    //     downloadBtnMobile.addEventListener('click', function() {
    //         const requestId = this.getAttribute('data-request-id');
    //         if (requestId) {
    //             downloadReceipt(requestId);
    //             closeMobileBottomSheet('funding-request-details-mobile');
    //         }
    //     });
    // }
    
    // Handle close button in mobile details modal
    const closeDetailsMobile = document.getElementById('btn-close-details-mobile');
    if (closeDetailsMobile) {
        closeDetailsMobile.addEventListener('click', function() {
            closeMobileBottomSheet('funding-request-details-mobile');
        });
    }
    
    // Close mobile bottom sheets when clicking overlay or close button
    document.querySelectorAll('.mobile-bottom-sheet-overlay, .mobile-bottom-sheet-close').forEach(function(element) {
        element.addEventListener('click', function() {
            const modal = this.closest('.mobile-bottom-sheet');
            if (modal) {
                // For wallet alert modal, check if it's a success message and reload
                if (modal.id === 'wallet-alert-mobile') {
                    const title = document.getElementById('wallet-alert-title-mobile');
                    if (title && title.textContent === @json(__('custom.Payment Successful'))) {
                        closeMobileBottomSheet(modal.id);
                        window.location.reload();
                        return;
                    }
                }
                closeMobileBottomSheet(modal.id);
            }
        });
    });
    
    // Prevent closing when clicking on content (but allow button clicks)
    document.querySelectorAll('.mobile-bottom-sheet-content').forEach(function(element) {
        element.addEventListener('click', function(e) {
            // Don't stop propagation for buttons - let them handle their own clicks
            if (!e.target.closest('button')) {
                e.stopPropagation();
            }
        });
    });
});
</script>
@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
(function(){
    let stripe, elements, card, cardMobile;
    let clientSecret = null, currentTxRef;
    const publicKey = '{{ $stripePublicKey ?? env("STRIPE_PUBLIC_KEY") }}';
    
    function initStripe(isMobile = false){
        if(!stripe){
            stripe = Stripe(publicKey);
            elements = stripe.elements();
        }
        
        if(isMobile) {
            // Initialize mobile Stripe card element
            if(!cardMobile && document.getElementById('card-element-mobile')) {
                cardMobile = elements.create('card');
                cardMobile.mount('#card-element-mobile');
                cardMobile.on('change', function(event) {
                    const displayError = document.getElementById('card-errors-mobile');
                    if (event.error) {
                        displayError.textContent = event.error.message;
                    } else {
                        displayError.textContent = '';
                    }
                });
            }
        } else {
            // Initialize desktop Stripe card element
            if(!card && document.getElementById('card-element')) {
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
    }

    // Helper function to reset form (used by both desktop and mobile)
    function resetWalletTopupForm() {
        // Reset desktop form
        $('#wallet-topup-error').addClass('d-none').text('');
        $('#card-errors').text('');
        $('#stripe-card-container').addClass('d-none');
        $('#wallet-topup-amount').val('').prop('readonly', false).css('background-color', '');
        
        // Reset mobile form
        $('#wallet-topup-error-mobile').addClass('d-none').text('');
        $('#card-errors-mobile').text('');
        $('#stripe-card-container-mobile').addClass('d-none');
        $('#wallet-topup-amount-mobile').val('').prop('readonly', false).css('background-color', '');
        
        clientSecret = null;
        currentTxRef = null;
        
        // Reset button text
        $('#btn-topup-start').text(@json(__('custom.Add Balance')));
        $('#btn-topup-start-mobile').text(@json(__('custom.Add Balance')));
        
        // Unmount Stripe elements if they exist
        if (card) {
            try { card.unmount(); } catch(e) {}
            card = null;
        }
        if (cardMobile) {
            try { cardMobile.unmount(); } catch(e) {}
            cardMobile = null;
        }
        stripe = null;
        elements = null;
    }
    
    $(document).on('click', '#btn-add-to-wallet', function(e){
        e.preventDefault();
        resetWalletTopupForm();
        
        // Check if mobile
        if (window.innerWidth <= 768) {
            $('#btn-topup-start-mobile').text(@json(__('custom.Add Balance'))).prop('disabled', false);
            openMobileBottomSheet('wallet-topup-mobile');
        } else {
            $('#btn-topup-start').text(@json(__('custom.Add Balance'))).prop('disabled', false);
            $('#wallet-topup-modal').modal('show');
        }
    });
    
    // Handle cancel button in mobile modal
    $(document).on('click', '#btn-topup-cancel-mobile', function(e){
        e.preventDefault();
        resetWalletTopupForm();
        closeMobileBottomSheet('wallet-topup-mobile');
    });

    // Handle Fund My Business button
    $(document).on('click', '.btn-fund-business', function(e){
        e.preventDefault();

        // Check if mobile
        if (window.innerWidth <= 768) {
            openMobileBottomSheet('fund-business-mobile');
        } else {
            $('#fund-business-modal').modal('show');
        }
    });

    // Initialize modal state when opened
    $(document).on('shown.bs.modal', '#fund-business-modal', function(){
        const container = $(this);
        const activeTab = container.find('.tab-button.active').data('tab');
        const amountGroup = container.find('#amount-input-group');
        if (activeTab === 'free') {
            amountGroup.hide();
        } else {
            amountGroup.show();
        }
    });

    // Initialize mobile modal state when opened
    $(document).on('click', '.btn-fund-business', function(){
        setTimeout(function(){
            const mobileModal = $('#fund-business-mobile');
            if (mobileModal.hasClass('show')) {
                const activeTab = mobileModal.find('.tab-button.active').data('tab');
                const amountGroup = mobileModal.find('#amount-input-group-mobile');
                if (activeTab === 'free') {
                    amountGroup.hide();
                } else {
                    amountGroup.show();
                }
            }
        }, 100);
    });

    // Handle tab switching in fund business modal
    $(document).on('click', '.tab-button', function(){
        const tab = $(this).data('tab');
        const container = $(this).closest('.modal-content, .mobile-bottom-sheet-content');

        // Update active tab
        $(this).siblings('.tab-button').removeClass('active');
        $(this).addClass('active');

        // Show/hide amount input based on tab
        const amountGroup = container.find('#amount-input-group, #amount-input-group-mobile');
        if (tab === 'free') {
            // Hide amount input for free input tab
            amountGroup.hide();
        } else {
            // Show amount input for fixed amount tab
            amountGroup.show();
        }
    });

    // Helper function to generate funding link
    function generateFundingLink(container) {
        const activeTab = container.find('.tab-button.active').data('tab');
        const amountInput = container.find('#fund-amount-input, #fund-amount-input-mobile');
        const amount = amountInput.val();
        
        // Get tenant ID from PHP
        const tenantId = '{{ tenant()->id ?? "" }}';
        if (!tenantId) {
            alert(@json(__('custom.Unable to generate link: Tenant not found')));
            return null;
        }
        
        const baseUrl = window.location.origin;
        let fundingLink;
        
        if (activeTab === 'fixed') {
            // Fixed amount: require amount to be entered
            if (!amount || parseFloat(amount) < 0.5) {
                alert(@json(__('custom.Please enter a valid amount (minimum 0.50) before copying the link.')));
                amountInput.focus();
                return null;
            }
            fundingLink = `${baseUrl}/wallet/fund/${tenantId}?amount=${amount}`;
        } else {
            // Free input: no amount in URL, user will enter it on the page
            fundingLink = `${baseUrl}/wallet/fund/${tenantId}`;
        }
        
        return fundingLink;
    }

    // Handle copy link functionality
    $(document).on('click', '.btn-copy-link', function(){
        const container = $(this).closest('.modal-content, .mobile-bottom-sheet-content');
        const fundingLink = generateFundingLink(container);
        
        if (!fundingLink) {
            return;
        }

        // Copy to clipboard
        const btn = $(this);
        const originalText = btn.html();
        
        navigator.clipboard.writeText(fundingLink).then(function() {
            // Show success feedback
            btn.html(@json(__('custom.Copied!'))).prop('disabled', true);
            setTimeout(function() {
                btn.html(originalText).prop('disabled', false);
            }, 2000);
        }.bind(this)).catch(function(err) {
            console.error('Failed to copy: ', err);
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = fundingLink;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);

            // Show success feedback
            btn.html(@json(__('custom.Copied!'))).prop('disabled', true);
            setTimeout(function() {
                btn.html(originalText).prop('disabled', false);
            }, 2000);
        }.bind(this));
    });

    // Handle share via button click
    $(document).on('click', '#btn-share-via-desktop, #btn-share-via-mobile', function(e){
        e.stopPropagation();
        const container = $(this).closest('.modal-content, .mobile-bottom-sheet-content');
        const isMobile = $(this).attr('id') === 'btn-share-via-mobile';
        const menuId = isMobile ? '#share-menu-mobile' : '#share-menu-desktop';
        const menu = $(menuId);
        
        // Toggle menu visibility
        const isVisible = menu.is(':visible');
        
        // Close all share menus
        $('.share-menu').hide();
        
        if (!isVisible) {
            menu.show();
        }
    });

    // Close share menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#btn-share-via-desktop, #btn-share-via-mobile, #share-menu-desktop, #share-menu-mobile').length) {
            $('#share-menu-desktop, #share-menu-mobile').hide();
        }
    });

    // Handle share option clicks
    $(document).on('click', '.share-option', function(e){
        e.preventDefault();
        e.stopPropagation();
        
        const platform = $(this).data('platform');
        const container = $(this).closest('.modal-content, .mobile-bottom-sheet-content');
        const fundingLink = generateFundingLink(container);
        
        if (!fundingLink) {
            return;
        }
        
        // Get business name for share text
        const businessName = '{{ $businessName ?? "Business" }}';
        const shareText = `Support ${businessName} by adding funds to their wallet!`;
        
        let shareUrl = '';
        
        switch(platform) {
            case 'email':
                shareUrl = `mailto:?subject=Support ${businessName}&body=${encodeURIComponent(shareText + '\n\n' + fundingLink)}`;
                window.location.href = shareUrl;
                break;
            case 'whatsapp':
                shareUrl = `https://wa.me/?text=${encodeURIComponent(shareText + ' ' + fundingLink)}`;
                window.open(shareUrl, '_blank');
                break;
            case 'facebook':
                shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(fundingLink)}`;
                window.open(shareUrl, '_blank', 'width=600,height=400');
                break;
            case 'twitter':
                shareUrl = `https://twitter.com/intent/tweet?text=${encodeURIComponent(shareText)}&url=${encodeURIComponent(fundingLink)}`;
                window.open(shareUrl, '_blank', 'width=600,height=400');
                break;
        }
        
        // Close menu
        $('#share-menu-desktop, #share-menu-mobile').hide();
    });

    // Unified payment handler for both desktop and mobile
    async function handleTopupPayment(isMobile = false) {
        const amountInput = isMobile ? $('#wallet-topup-amount-mobile') : $('#wallet-topup-amount');
        const errorElement = isMobile ? $('#wallet-topup-error-mobile') : $('#wallet-topup-error');
        const cardContainer = isMobile ? $('#stripe-card-container-mobile') : $('#stripe-card-container');
        const submitBtn = isMobile ? $('#btn-topup-start-mobile') : $('#btn-topup-start');
        
        if(!clientSecret){
            // Step 1: Validate and create payment intent
            const amt = parseFloat(amountInput.val());
            if(isNaN(amt) || amt < 0.5){
                errorElement.removeClass('d-none').text(@json(__('custom.Please enter a valid amount (minimum 0.50).')));
                return;
            }
            submitBtn.prop('disabled', true).text(@json(__('custom.Initializing...')));
            try{
                const resp = await fetch(@json(route('wallet.createPaymentIntent')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    body: JSON.stringify({ amount: amt })
                });
                if(!resp.ok){ 
                    const errorData = await resp.json().catch(() => ({}));
                    throw new Error(errorData.message || 'Failed to create payment intent'); 
                }
                const data = await resp.json();
                clientSecret = data.client_secret;
                currentTxRef = data.reference;
                
                // Make amount field readonly
                amountInput.prop('readonly', true).css('background-color', '#f9fafb');
                
                // Initialize Stripe and show card fields
                initStripe(isMobile);
                cardContainer.removeClass('d-none');
                submitBtn.text(@json(__('custom.Confirm Payment')));
                
                // Scroll to card fields
                cardContainer[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }catch(err){
                errorElement.removeClass('d-none').text(@json(__('custom.Error:')) + ' ' + err.message);
                // Reset clientSecret on error so user can edit amount
                clientSecret = null;
                currentTxRef = null;
                // Keep amount field editable on error
                amountInput.prop('readonly', false).css('background-color', '');
            } finally {
                submitBtn.prop('disabled', false);
            }
            return;
        }
        
        // Step 2: Confirm payment with card details
        submitBtn.prop('disabled', true).text(@json(__('custom.Confirming...')));
        await confirmCardPayment(isMobile);
        submitBtn.prop('disabled', false).text(@json(__('custom.Confirm Payment')));
    }
    
    $(document).on('click', '#btn-topup-start', async function(){
        await handleTopupPayment(false);
    });
    
    // Mobile Pay button handler - handle both click and touchstart for better mobile support
    let mobilePayButtonClicked = false;
    
    function handleMobilePayButton(e) {
        if (mobilePayButtonClicked) {
            return; // Prevent double-firing
        }
        
        e.preventDefault();
        e.stopPropagation();
        
        const btn = $('#btn-topup-start-mobile');
        // Don't proceed if button is disabled
        if (btn.prop('disabled')) {
            return;
        }
        
        mobilePayButtonClicked = true;
        setTimeout(() => { mobilePayButtonClicked = false; }, 500);
        
        handleTopupPayment(true).catch(function(err) {
            console.error('Error in mobile pay button:', err);
            const errorElement = $('#wallet-topup-error-mobile');
            errorElement.removeClass('d-none').text(@json(__('custom.An error occurred. Please try again.')));
            btn.prop('disabled', false);
        });
    }
    
    $(document).on('click touchstart', '#btn-topup-start-mobile', handleMobilePayButton);

    async function confirmCardPayment(isMobile = false){
        // Get the appropriate card element
        const cardElement = isMobile ? cardMobile : card;
        
        // Clear previous errors
        const errorElement = isMobile ? $('#card-errors-mobile') : $('#card-errors');
        errorElement.text('');
        
        try {
            const {paymentIntent, error} = await stripe.confirmCardPayment(clientSecret, {
                payment_method: {
                    card: cardElement
                }
            });
            
            if(error){
                // Show error in card errors field
                errorElement.text(error.message);
                return;
            }
            
            if(paymentIntent && paymentIntent.status === 'succeeded'){
                // Close the appropriate modal
                if(isMobile) {
                    closeMobileBottomSheet('wallet-topup-mobile');
                } else {
                    $('#wallet-topup-modal').modal('hide');
                }
                
                const successHtml = `
                    <div class="alert-icon-container success">
                        <i class="dripicons-checkmark"></i>
                    </div>
                    <h3 class="alert-title">{{ __('custom.Payment Successful!') }}</h3>
                    <p class="alert-message">{{ __('custom.Your payment has been processed successfully.') }}</p>
                    <div class="alert-reference">
                        <p class="alert-reference-label">{{ __('custom.Transaction Reference') }}</p>
                        <p class="alert-reference-value">${currentTxRef}</p>
                    </div>
                    <p class="alert-note">
                        <i class="dripicons-information" style="margin-right: 6px;"></i>
                        {{ __('custom.Your balance will be updated once the transaction is verified. This usually takes 24-48 hours for digital products.') }}
                    </p>
                `;
                
                if(isMobile) {
                    // Show mobile bottom sheet
                    $('#wallet-alert-title-mobile').text(@json(__('custom.Payment Successful')));
                    $('#wallet-alert-body-mobile').html(successHtml);
                    openMobileBottomSheet('wallet-alert-mobile');
                    
                    // Handle continue button click
                    $('#wallet-alert-continue-mobile').off('click').on('click', function() {
                        closeMobileBottomSheet('wallet-alert-mobile');
                        window.location.reload();
                    });
                    
                    // Handle close button click
                    $('#wallet-alert-close-mobile').off('click').on('click', function() {
                        closeMobileBottomSheet('wallet-alert-mobile');
                        window.location.reload();
                    });
                } else {
                    // Show desktop modal
                    $('#walletAlertLabel').text(@json(__('custom.Payment Successful')));
                    $('#wallet-alert-body').html(successHtml);
                    $('#wallet-alert-modal').modal('show');
                    $('#wallet-alert-modal').on('hidden.bs.modal', function(){ 
                        window.location.reload(); 
                    });
                }
            }else{
                const errorHtml = `
                    <div class="alert-icon-container error">
                        <i class="dripicons-cross"></i>
                    </div>
                    <h3 class="alert-title">{{ __('custom.Payment Incomplete') }}</h3>
                    <p class="alert-message">{{ __('custom.Your payment could not be completed.') }}</p>
                    <div class="alert-reference">
                        <p class="alert-reference-label">{{ __('db.Status') }}</p>
                        <p class="alert-reference-value">${paymentIntent ? paymentIntent.status : @json(__('custom.Unknown'))}</p>
                    </div>
                    <p class="alert-note">
                        {{ __('custom.Please try again or contact support if the problem persists.') }}
                    </p>
                `;
                
                if(isMobile) {
                    // Show mobile bottom sheet for error
                    $('#wallet-alert-title-mobile').text(@json(__('custom.Payment Failed')));
                    $('#wallet-alert-body-mobile').html(errorHtml);
                    openMobileBottomSheet('wallet-alert-mobile');
                    
                    // Handle continue button click
                    $('#wallet-alert-continue-mobile').off('click').on('click', function() {
                        closeMobileBottomSheet('wallet-alert-mobile');
                    });
                    
                    // Handle close button click
                    $('#wallet-alert-close-mobile').off('click').on('click', function() {
                        closeMobileBottomSheet('wallet-alert-mobile');
                    });
                } else {
                    // Show desktop modal
                    $('#walletAlertLabel').text(@json(__('custom.Payment Failed')));
                    $('#wallet-alert-body').html(errorHtml);
                    $('#wallet-alert-modal').modal('show');
                }
            }
        } catch(err) {
            const errorElement = isMobile ? $('#wallet-topup-error-mobile') : $('#wallet-topup-error');
            errorElement.removeClass('d-none').text(@json(__('custom.Error processing payment:')) + ' ' + err.message);
        }
    }
    
    // Close modal on backdrop click - Desktop
    $('#wallet-topup-modal').on('hidden.bs.modal', function() {
        resetWalletTopupForm();
    });
    
    // Close mobile modal handler
    document.addEventListener('DOMContentLoaded', function() {
        const mobileModal = document.getElementById('wallet-topup-mobile');
        if (mobileModal) {
            // Clean up when mobile modal closes
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (!mobileModal.classList.contains('show')) {
                        resetWalletTopupForm();
                    }
                });
            });
            observer.observe(mobileModal, { attributes: true, attributeFilter: ['class'] });
        }
    });
})();
</script>
@endpush
