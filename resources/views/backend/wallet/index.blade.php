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
        gap: 12px;
        margin-top: 12px;
    }
    
    .status-card {
        flex: 1;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
        text-align: center;
    }
    
    .status-card-amount {
        font-size: 18px;
        font-weight: 600;
        color: #000;
        margin: 0 0 4px 0;
    }
    
    .status-card-label {
        font-size: 12px;
        color: #6b7280;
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
    
    .search-input {
        width: 200px;
        height: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0 16px;
        font-size: 14px;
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
    }
    
    .filter-btn:hover {
        background: #f9fafb;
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
    
    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .container-fluid {
            padding-left: 10px;
            padding-right: 10px;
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
            flex-direction: column;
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
            flex-direction: column;
            gap: 8px;
        }
        
        .search-filter-section form {
            width: 100%;
            flex-direction: column;
            gap: 8px;
        }
        
        .search-input {
            width: 100%;
            max-width: 100%;
        }
        
        .filter-btn {
            width: 100%;
            justify-content: center;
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
        
        .funding-table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            width: 100%;
        }
        
        .funding-table thead,
        .funding-table tbody,
        .funding-table tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        
        .funding-table th,
        .funding-table td {
            padding: 12px 8px;
            font-size: 12px;
            word-wrap: break-word;
        }
        
        .funding-table th:first-child,
        .funding-table td:first-child {
            min-width: 120px;
        }
        
        .funding-table th:nth-child(2),
        .funding-table td:nth-child(2) {
            min-width: 100px;
        }
        
        .funding-table th:nth-child(3),
        .funding-table td:nth-child(3) {
            min-width: 80px;
        }
        
        .funding-table th:nth-child(4),
        .funding-table td:nth-child(4) {
            min-width: 90px;
        }
        
        .funding-table th:last-child,
        .funding-table td:last-child {
            min-width: 40px;
            width: 40px;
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
    <a href="{{ url('/dashboard') }}">MENU</a>
    <span style="color: #6a7282;">›</span>
    <a href="{{ route('wallet.index') }}">DIGITAL WALLET</a>
    <span style="color: #6a7282;">›</span>
    <span class="active">WALLET OVERVIEW</span>
</div>

<div class="container-fluid">
    <div class="wallet-overview-page">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title-section">
                <i class="dripicons-wallet" style="font-size: 20px;"></i>
                <h1 class="page-title">Wallet Overview</h1>
                            </div>
            <div class="action-buttons">
                <button class="btn-fund-business">Fund My Business</button>
                <button class="btn-add-balance" id="btn-add-to-wallet">Add Balance</button>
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
            <p class="info-banner-text">Top-ups clear in 24–48 hours for digital products. Store Credit is available immediately for other Tillmate purchases.</p>
        </div>
        
        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card">
                <p class="summary-card-title">Available Store Credits</p>
                <div class="summary-card-amount">
                    <span class="summary-card-currency">{{ $wallet->currency ?? 'USD' }}</span>
                    <span class="summary-card-value">{{ number_format((float) ($wallet->balance ?? 0), 2) }}</span>
                </div>
            </div>
            <div class="summary-card">
                <p class="summary-card-title">Digital Product Spend Limit</p>
                <div class="summary-card-amount">
                    <span class="summary-card-currency">{{ $wallet->currency ?? 'USD' }}</span>
                    <span class="summary-card-value">{{ number_format((float) ($digitalProductSpendLimit ?? 20000), 2) }}</span>
                </div>
                    </div>
            <div class="summary-card">
                <p class="summary-card-title">Clearing (24-48 hours)</p>
                <div class="summary-card-amount">
                    <span class="summary-card-currency">{{ $wallet->currency ?? 'USD' }}</span>
                    <span class="summary-card-value">{{ number_format((float) ($clearingAmount ?? 0), 2) }}</span>
                </div>
                </div>
            <div class="summary-card">
                <p class="summary-card-title">Reserved Balance</p>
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
                <h3 class="section-title">Funding Request Summary</h3>
                <div class="progress-container">
                    <div class="progress-header">
                        <span class="progress-label">Request Sent</span>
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
                        <p class="status-card-amount">{{ $fundingRequestCompleted }}</p>
                        <p class="status-card-label">Completed</p>
                    </div>
                    <div class="status-card">
                        <p class="status-card-amount">{{ $fundingRequestPending }}</p>
                        <p class="status-card-label">Pending</p>
                    </div>
			</div>
		</div>
            
            <!-- Recent Transactions -->
            <div class="summary-section-card">
                <h3 class="section-title">
                    Recent Transactions
                    <a href="{{ route('wallet.transactions') }}" class="section-link">See Wallet Transactions</a>
                </h3>
                <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="recent-transactions-table">
						<thead>
							<tr>
                            <th>Product</th>
								<th>Status</th>
								<th>Amount</th>
							</tr>
						</thead>
						<tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr>
                            <td>{{ $transaction->description ?? 'Wallet Top-up' }}</td>
                            <td>
                                <span class="status-badge {{ strtolower($transaction->status) }}">
                                    @if($transaction->status == 'completed')
                                        <i class="dripicons-checkmark"></i>
                                    @elseif($transaction->status == 'pending')
                                        <i class="dripicons-clock"></i>
                                    @elseif($transaction->status == 'processing')
                                        <i class="dripicons-media-play"></i>
										@endif
                                    {{ ucfirst($transaction->status) }}
                                </span>
									</td>
                            <td>{{ $transaction->currency }} {{ number_format((float) abs($transaction->amount), 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 20px; color: #6b7280;">
                                No recent transactions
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
                <h3 class="table-title">Funding Request</h3>
                <div class="search-filter-section" style="position: relative;">
                    <form method="GET" action="{{ route('wallet.index') }}" style="display: flex; gap: 12px; align-items: center;">
                        <input type="text" name="search" class="search-input" placeholder="Search data" value="{{ $search }}" onkeypress="if(event.key === 'Enter') this.form.submit();">
                        @if($status)
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <div style="position: relative;">
                            <button type="button" class="filter-btn" onclick="toggleFilter()">
                                <i class="dripicons-filter"></i> Filter
                            </button>
                            <div id="status-filter" style="display: none; position: absolute; top: 100%; right: 0; margin-top: 8px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1); min-width: 180px;">
                                <label style="display: block; margin-bottom: 8px; font-size: 12px; font-weight: 600; color: #6b7280;">Status</label>
                                <select name="status" id="status-select" style="width: 100%; height: 32px; padding: 0 8px; border: 1px solid #e5e7eb; border-radius: 6px; margin-bottom: 8px;">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                <div style="display: flex; gap: 8px;">
                                    <button type="submit" style="flex: 1; padding: 8px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">Apply</button>
                                    <button type="button" onclick="clearFilter()" style="flex: 1; padding: 8px; background: #f3f4f6; color: #000; border: 1px solid #e5e7eb; border-radius: 6px; cursor: pointer; font-size: 14px;">Clear</button>
											</div>
												</div>
												</div>
                    </form>
												</div>
											</div>
            
            <div style="overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%;">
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
                            <i class="dripicons-dots-3" style="cursor: pointer;"></i>
									</td>
								</tr>
							@empty
								<tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #6b7280;">
                            No funding requests found
                        </td>
								</tr>
							@endforelse
						</tbody>
					</table>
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

<!-- Add to Wallet Modal -->
<div id="wallet-topup-modal" tabindex="-1" role="dialog" aria-labelledby="walletTopupLabel" aria-hidden="true" class="modal fade wallet-modal text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="walletTopupLabel" class="modal-title">Add Balance</h5>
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
                    <!-- Card Number -->
                    <div class="modal-form-group">
                        <label for="card-number-element">Card Number</label>
                        <div class="stripe-input-wrapper" id="card-number-wrapper">
                            <div id="card-number-element" style="flex: 1;"></div>
                            <div id="card-brand-icon" class="card-brand-icon" style="display: none;"></div>
                        </div>
                        <small id="card-number-error" class="modal-error"></small>
                    </div>
                    
                    <!-- Card Owner Name -->
                    <div class="modal-form-group">
                        <label for="cardholder-name">Card Owner Name</label>
                        <input 
                            type="text" 
                            id="cardholder-name" 
                            placeholder="Card Owner Name"
                            autocomplete="cc-name"
                        >
                    </div>
                    
                    <!-- Expiry Date and CVV -->
                    <div class="modal-form-row">
                        <div class="modal-form-group">
                            <label for="card-expiry-element">Expiry Date</label>
                            <div class="stripe-input-wrapper">
                                <div id="card-expiry-element" style="flex: 1;"></div>
                            </div>
                            <small id="card-expiry-error" class="modal-error"></small>
                        </div>
                        <div class="modal-form-group">
                            <label for="card-cvc-element">CVV</label>
                            <div class="stripe-input-wrapper">
                                <div id="card-cvc-element" style="flex: 1;"></div>
                            </div>
                            <small id="card-cvc-error" class="modal-error"></small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-btn-cancel" data-dismiss="modal">Cancel</button>
                <button type="button" class="modal-btn-submit" id="btn-topup-start">Add Balance</button>
            </div>
        </div>
    </div>
</div>

<!-- Wallet Result Modal -->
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
</script>
@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
(function(){
    let stripe, elements, cardNumber, cardExpiry, cardCvc, clientSecret = null, currentTxRef;
    const publicKey = '{{ $stripePublicKey ?? env("STRIPE_PUBLIC_KEY") }}';
    
    // Stripe Element styling to match design
    const stripeElementStyle = {
        base: {
            fontSize: '16px',
            color: '#030712',
            fontFamily: 'system-ui, -apple-system, sans-serif',
            '::placeholder': {
                color: '#6a7282',
            },
        },
        invalid: {
            color: '#dc2626',
        },
    };
    
    function initStripe(){
        if(!stripe){
            stripe = Stripe(publicKey);
            elements = stripe.elements();
            
            // Create separate elements for card number, expiry, and CVC
            cardNumber = elements.create('cardNumber', {
                style: stripeElementStyle,
                placeholder: '5105 1051 0510 5100'
            });
            cardNumber.mount('#card-number-element');
            
            cardExpiry = elements.create('cardExpiry', {
                style: stripeElementStyle,
                placeholder: 'MM/YY'
            });
            cardExpiry.mount('#card-expiry-element');
            
            cardCvc = elements.create('cardCvc', {
                style: stripeElementStyle,
                placeholder: '***'
            });
            cardCvc.mount('#card-cvc-element');
            
            // Handle card number changes to show card brand icon
            cardNumber.on('change', function(event) {
                const errorElement = document.getElementById('card-number-error');
                if (event.error) {
                    errorElement.textContent = event.error.message;
                    errorElement.style.display = 'block';
                } else {
                    errorElement.textContent = '';
                    errorElement.style.display = 'none';
                }
                
                // Show card brand icon if available
                if (event.brand) {
                    const iconElement = document.getElementById('card-brand-icon');
                    if (event.brand === 'visa' || event.brand === 'mastercard' || event.brand === 'amex') {
                        // You can add card brand icons here if needed
                        iconElement.style.display = 'block';
                    }
                }
            });
            
            cardExpiry.on('change', function(event) {
                const errorElement = document.getElementById('card-expiry-error');
                if (event.error) {
                    errorElement.textContent = event.error.message;
                    errorElement.style.display = 'block';
                } else {
                    errorElement.textContent = '';
                    errorElement.style.display = 'none';
                }
            });
            
            cardCvc.on('change', function(event) {
                const errorElement = document.getElementById('card-cvc-error');
                if (event.error) {
                    errorElement.textContent = event.error.message;
                    errorElement.style.display = 'block';
                } else {
                    errorElement.textContent = '';
                    errorElement.style.display = 'none';
                }
            });
        }
    }

    $(document).on('click', '#btn-add-to-wallet', function(e){
        e.preventDefault();
        // Reset form
        $('#wallet-topup-error').addClass('d-none').text('');
        $('#card-number-error').text('').hide();
        $('#card-expiry-error').text('').hide();
        $('#card-cvc-error').text('').hide();
        $('#stripe-card-container').addClass('d-none');
        $('#wallet-topup-amount').val('');
        $('#cardholder-name').val('');
        clientSecret = null;
        currentTxRef = null;
        
        // Unmount Stripe elements if they exist
        if (cardNumber) {
            try { cardNumber.unmount(); } catch(e) {}
            cardNumber = null;
        }
        if (cardExpiry) {
            try { cardExpiry.unmount(); } catch(e) {}
            cardExpiry = null;
        }
        if (cardCvc) {
            try { cardCvc.unmount(); } catch(e) {}
            cardCvc = null;
        }
        stripe = null;
        elements = null;
        
        $('#btn-topup-start').text('Add Balance').prop('disabled', false);
        $('#wallet-topup-modal').modal('show');
    });

    $(document).on('click', '#btn-topup-start', async function(){
        if(!clientSecret){
            // Step 1: Validate and create payment intent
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
                if(!resp.ok){ 
                    const errorData = await resp.json().catch(() => ({}));
                    throw new Error(errorData.message || 'Failed to create payment intent'); 
                }
                const data = await resp.json();
                clientSecret = data.client_secret;
                currentTxRef = data.reference;
                
                // Initialize Stripe and show card fields
                initStripe();
                $('#stripe-card-container').removeClass('d-none');
                $('#btn-topup-start').text('Add Balance');
                
                // Scroll to card fields
                $('#stripe-card-container')[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }catch(err){
                $('#wallet-topup-error').removeClass('d-none').text('Error: ' + err.message);
            } finally {
                $(this).prop('disabled', false);
            }
            return;
        }
        
        // Step 2: Confirm payment with card details
        $(this).prop('disabled', true).text('Processing...');
        await confirmCardPayment();
        $(this).prop('disabled', false).text('Add Balance');
    });

    async function confirmCardPayment(){
        // Get cardholder name (optional but good for records)
        const cardholderName = $('#cardholder-name').val() || 'Cardholder';
        
        // Clear previous errors
        $('#card-number-error').text('').hide();
        $('#card-expiry-error').text('').hide();
        $('#card-cvc-error').text('').hide();
        
        try {
        const {paymentIntent, error} = await stripe.confirmCardPayment(clientSecret, {
                payment_method: {
                    card: cardNumber,
                    billing_details: {
                        name: cardholderName,
                    }
                }
            });
            
        if(error){
                // Show error in appropriate field
                if (error.type === 'card_error') {
                    $('#card-number-error').text(error.message).show();
                } else {
                    $('#wallet-topup-error').removeClass('d-none').text(error.message);
                }
            return;
        }
            
            if(paymentIntent && paymentIntent.status === 'succeeded'){
                $('#wallet-topup-modal').modal('hide');
                const successHtml = `
                    <div class="alert-icon-container success">
                        <i class="dripicons-checkmark"></i>
                    </div>
                    <h3 class="alert-title">Payment Successful!</h3>
                    <p class="alert-message">Your payment has been processed successfully.</p>
                    <div class="alert-reference">
                        <p class="alert-reference-label">Transaction Reference</p>
                        <p class="alert-reference-value">${currentTxRef}</p>
                    </div>
                    <p class="alert-note">
                        <i class="dripicons-information" style="margin-right: 6px;"></i>
                        Your balance will be updated once the transaction is verified. This usually takes 24-48 hours for digital products.
                    </p>
                `;
                $('#walletAlertLabel').text('Payment Successful');
                $('#wallet-alert-body').html(successHtml);
                $('#wallet-alert-modal').modal('show');
                $('#wallet-alert-modal').on('hidden.bs.modal', function(){ 
                    window.location.reload(); 
                });
            }else{
                const errorHtml = `
                    <div class="alert-icon-container error">
                        <i class="dripicons-cross"></i>
                    </div>
                    <h3 class="alert-title">Payment Incomplete</h3>
                    <p class="alert-message">Your payment could not be completed.</p>
                    <div class="alert-reference">
                        <p class="alert-reference-label">Status</p>
                        <p class="alert-reference-value">${paymentIntent ? paymentIntent.status : 'Unknown'}</p>
                    </div>
                    <p class="alert-note">
                        Please try again or contact support if the problem persists.
                    </p>
                `;
                $('#walletAlertLabel').text('Payment Failed');
                $('#wallet-alert-body').html(errorHtml);
                $('#wallet-alert-modal').modal('show');
            }
        } catch(err) {
            $('#wallet-topup-error').removeClass('d-none').text('Error processing payment: ' + err.message);
        }
    }
    
    // Close modal on backdrop click
    $('#wallet-topup-modal').on('hidden.bs.modal', function() {
        // Clean up Stripe elements
        if (cardNumber) {
            try { cardNumber.unmount(); } catch(e) {}
            cardNumber = null;
        }
        if (cardExpiry) {
            try { cardExpiry.unmount(); } catch(e) {}
            cardExpiry = null;
        }
        if (cardCvc) {
            try { cardCvc.unmount(); } catch(e) {}
            cardCvc = null;
        }
        stripe = null;
        elements = null;
        clientSecret = null;
    });
})();
</script>
@endpush
