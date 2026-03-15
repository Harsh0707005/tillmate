@extends('backend.layout.main') @section('content')

<x-validation-error fieldName="name" />
<x-validation-error fieldName="rate" />
<x-success-message key="message" />
<x-error-message key="not_permitted" />

<style>
/* ==================== TAX PAGE STYLES ==================== */

/* Page Header */
.tax-page-header {
    display: flex;
    padding: 20px;
    align-items: center;
    gap: 20px;
    align-self: stretch;
    margin-bottom: 0;
}

.tax-page-title {
    align-self: stretch;
    color: var(--text-black-900, #000);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 28px;
    font-style: normal;
    font-weight: 500;
    line-height: 120%;
    letter-spacing: -0.56px;
    margin: 0;
    flex: 1;
}

.tax-header-buttons {
    display: flex;
    align-items: center;
    gap: 12px;
}

.tax-add-btn {
    display: flex;
    height: 40px;
    padding: 0 20px;
    justify-content: center;
    align-items: center;
    gap: 8px;
    border-radius: 10px;
    border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
    background: var(--Primary-500---Base, #2D71F8);
    box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
    color: var(--Greyscale-0, #FFF);
    text-align: center;
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.14px;
    border: none;
    border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
    transition: all 0.2s ease;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
}

.tax-add-btn:hover {
    background: #1e5fd8;
    box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    color: var(--Greyscale-0, #FFF);
    text-decoration: none;
}

.tax-import-btn {
    display: flex;
    height: 40px;
    padding: 0 20px;
    justify-content: center;
    align-items: center;
    gap: 8px;
    border-radius: 10px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    color: var(--Greyscale-900, #030712);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    text-align: center;
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.14px;
    transition: all 0.2s ease;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
}

.tax-import-btn:hover {
    background: var(--Greyscale-50, #F3F4F6);
    border-color: var(--Greyscale-200, #D1D5DB);
    color: var(--Greyscale-900, #030712);
}

/* Tax Navigation Container */
.tax-nav-container {
    display: flex;
    padding: 0 20px 16px 20px;
    justify-content: space-between;
    align-items: center;
    align-self: stretch;
}

/* Tax Navigation Left Side (Search) */
.tax-nav-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Tax Navigation Right Side (Show Row + Export) */
.tax-nav-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Tax Navigation Dropdown Container */
.tax-nav-dropdown {
    position: relative;
}

/* Tax Navigation Dropdown Button */
.tax-nav-dropdown-btn {
    display: flex;
    height: 40px;
    padding: 0 20px;
    justify-content: center;
    align-items: center;
    gap: 8px;
    border-radius: 10px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--bg-white-0, #FFF);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    color: var(--Greyscale-900, #030712);
    text-align: center;
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.14px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.tax-nav-dropdown-btn:hover {
    background: var(--Greyscale-50, #F3F4F6);
    border-color: var(--Greyscale-200, #D1D5DB);
}

.tax-nav-dropdown-btn:focus {
    outline: none;
    border-color: var(--Greyscale-200, #D1D5DB);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
}

/* Dropdown Icon */
.tax-nav-dropdown-icon {
    display: flex;
    width: 20px;
    height: 20px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

.tax-nav-dropdown-icon svg {
    width: 20px;
    height: 20px;
}

/* Dropdown Text */
.tax-nav-dropdown-text {
    white-space: nowrap;
}

/* Dropdown Arrow */
.tax-nav-dropdown-arrow {
    display: flex;
    width: 20px;
    height: 20px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

.tax-nav-dropdown-arrow svg {
    width: 20px;
    height: 20px;
}

/* Show Row Button - Different text color */
.tax-nav-dropdown-btn-show {
    color: var(--text-black-900, #000);
}

/* Tax Navigation Search Container */
.tax-nav-search {
    display: flex;
    width: 200px;
    height: 40px;
    padding: 0 12px 0 16px;
    align-items: center;
    gap: 8px;
    border-radius: 10px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    position: relative;
}

/* Search Icon */
.tax-nav-search-icon {
    display: flex;
    width: 16px;
    height: 16px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
    aspect-ratio: 1/1;
}

.tax-nav-search-icon svg {
    width: 16px;
    height: 16px;
}

/* Search Input */
.tax-nav-search-input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    color: var(--Greyscale-900, #030712);
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.14px;
    padding: 0;
}

.tax-nav-search-input::placeholder {
    color: var(--Greyscale-300, #99A1AF);
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.14px;
}

.tax-nav-search-input:focus {
    outline: none;
}

.tax-nav-search:focus-within {
    border-color: var(--Greyscale-200, #D1D5DB);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
}

/* Show Row Container */
.tax-show-row-container {
    position: relative;
}

/* Show Row Dropdown */
.tax-show-row-dropdown {
    display: none;
    position: absolute;
    width: 163px;
    padding: 8px;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    border-radius: 12px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
    top: calc(100% + 8px);
    right: 0;
    z-index: 1000;
}

.tax-show-row-dropdown.show {
    display: flex;
}

/* Show Row Option */
.tax-show-row-option {
    display: flex;
    height: 36px;
    padding: 12px;
    align-items: center;
    gap: 8px;
    align-self: stretch;
    border-radius: 8px;
    background: var(--Greyscale-0, #FFF);
    cursor: pointer;
    transition: background 0.2s ease;
}

.tax-show-row-option:hover {
    background: var(--Greyscale-50, #F3F4F6);
}

/* Show Row Checkmark */
.tax-show-row-checkmark {
    display: flex;
    width: 16px;
    height: 16px;
    padding: 2.667px;
    justify-content: center;
    align-items: center;
    border-radius: 5.333px;
    background: var(--Primary-500---Base, #2D71F8);
    flex-shrink: 0;
}

.tax-show-row-checkmark svg {
    width: 10.667px;
    height: 10.667px;
}

/* Show Row Text */
.tax-show-row-text {
    flex: 1 0 0;
    color: var(--Greyscale-900, #030712);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 12px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.12px;
}

/* Show Row Option - Unchecked State */
.tax-show-row-option.unchecked .tax-show-row-checkmark {
    background: var(--Greyscale-200, #D1D5DB);
}

.tax-show-row-option.unchecked .tax-show-row-checkmark svg {
    display: none;
}

/* Export Container */
.tax-export-container {
    position: relative;
}

/* Export Dropdown */
.tax-export-dropdown {
    display: none;
    position: absolute;
    width: 202px;
    padding: 8px;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    border-radius: 12px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
    top: calc(100% + 8px);
    right: 0;
    z-index: 1000;
}

.tax-export-dropdown.show {
    display: flex;
}

/* Export Option */
.tax-export-option {
    display: flex;
    height: 36px;
    padding: 12px;
    align-items: center;
    gap: 8px;
    align-self: stretch;
    border-radius: 8px;
    background: var(--Greyscale-0, #FFF);
    cursor: pointer;
    transition: background 0.2s ease;
}

.tax-export-option:hover {
    background: var(--Greyscale-50, #F3F4F6);
}

/* Export Icon */
.tax-export-icon {
    display: flex;
    width: 16px;
    height: 16px;
    padding: 2px 2.667px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

.tax-export-icon svg {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
}

/* Specific icon sizes */
.tax-export-option[data-export="pdf"] .tax-export-icon svg {
    width: 12px;
    height: 13px;
}

.tax-export-option[data-export="xlsx"] .tax-export-icon svg {
    width: 16.007px;
    height: 16.007px;
}

.tax-export-option[data-export="csv"] .tax-export-icon svg {
    width: 13px;
    height: 10px;
}

.tax-export-option[data-export="print"] .tax-export-icon svg {
    width: 12.158px;
    height: 12.159px;
}

/* Export Text */
.tax-export-text {
    flex: 1 0 0;
    color: var(--Greyscale-900, #030712);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 12px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.12px;
}

/* Table Responsive Container - No border */
.table-responsive {
    border: none !important;
    box-shadow: none !important;
}

/* Modern Table Design */
.modern-table {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    position: relative;
}

.modern-table tbody td:last-child,
.modern-table thead th:last-child {
    overflow: visible;
}

.modern-table thead {
    background: #f8f9fa;
    border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
}

.modern-table thead th {
    font-weight: 600;
    font-size: 13px;
    color: #030712;
    padding: 12px 16px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    text-transform: none;
    letter-spacing: 0;
    vertical-align: middle;
}

.modern-table thead th:not(.not-exported) {
    cursor: pointer;
    position: relative;
    user-select: none;
}

.modern-table thead th:not(.not-exported):hover {
    background: #f1f3f5;
}

.modern-table tbody td {
    padding: 14px 16px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    font-size: 14px;
    color: #374151;
    vertical-align: middle;
}

.modern-table tbody tr {
    transition: background-color 0.15s ease;
}

.modern-table tbody tr:hover {
    background: #f9fafb;
}

.modern-table tbody tr.selected {
    background: #eff6ff;
}

/* Checkbox styling */
.modern-table .checkbox {
    margin: 0;
}

.modern-table .checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #2d71f8;
}

/* Hide default DataTables elements */
.dataTables_wrapper .dataTables_filter {
    display: none !important;
}

.dataTables_wrapper .dataTables_length {
    display: none !important;
}

.dataTables_wrapper .dt-buttons {
    display: none !important;
}

/* Mobile Cards */
.tax-cards-mobile {
    display: none;
    width: 100%;
    padding: 0;
    margin-top: 16px;
}

.tax-card-mobile {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    border-left: none;
    border-right: none;
    border-radius: 0;
    margin-bottom: 0px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.tax-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    cursor: pointer;
    background-color: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

.tax-card-header.expanded {
    background-color: #f3f4f6;
}

.tax-card-title {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.tax-card-name {
    font-weight: 600;
    color: #030712;
    font-size: 14px;
}

.tax-card-rate {
    font-size: 12px;
    color: #059669;
    font-weight: 500;
}

.tax-card-toggle-icon {
    transition: transform 0.3s ease;
}

.tax-card-mobile.expanded .tax-card-toggle-icon {
    transform: rotate(180deg);
}

.tax-card-body {
    display: none;
    padding: 12px 16px;
    border-top: 1px solid #f3f4f6;
    background-color: #fff;
}

.tax-card-mobile.expanded .tax-card-body {
    display: block;
}

.tax-card-detail-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px dashed #e5e7eb;
}

.tax-card-detail-row:last-of-type {
    border-bottom: none;
}

.tax-card-detail-label {
    font-weight: 500;
    color: #4b5563;
    font-size: 13px;
}

.tax-card-detail-value {
    color: #030712;
    font-size: 13px;
    text-align: right;
}

.tax-card-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #e5e7eb;
}

.tax-card-action-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 12px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
    background: #fff;
    color: #374151;
    cursor: pointer;
    transition: all 0.2s ease;
}

.tax-card-action-btn:hover {
    background: #f3f4f6;
}

.tax-card-action-delete {
    border-color: #fecaca;
    color: #dc2626;
}

.tax-card-action-delete:hover {
    background: #fef2f2;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .tax-cards-mobile {
        display: block;
    }
    .table-responsive {
        display: none !important;
    }
    
    .tax-page-header {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 16px;
    }
    
    .tax-page-title {
        font-size: 22px;
        text-align: left;
    }
    
    .tax-header-buttons {
        width: 100%;
        display: flex;
        flex-direction: row;
        gap: 8px;
    }
    
    .tax-add-btn,
    .tax-import-btn {
        flex: 1;
        width: 50%;
    }
    
    .tax-nav-container {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 0 16px 16px 16px;
    }
    
    .tax-nav-left {
        width: 100%;
    }
    
    .tax-nav-search {
        width: 100%;
    }
    
    .tax-nav-right {
        flex-direction: column;
        width: 100%;
        gap: 8px;
    }
    
    .tax-nav-dropdown {
        width: 100%;
    }
    
    .tax-nav-dropdown-btn {
        width: 100%;
        justify-content: center;
    }
    
    .tax-show-row-container {
        width: 100%;
    }
    
    .tax-export-container {
        width: 100%;
    }
    
    .tax-show-row-dropdown,
    .tax-export-dropdown {
        width: 100%;
        right: 0;
        left: 0;
    }
}

/* Tax Import Modal Styles */
#importTax.modal {
    display: none;
}

#importTax.modal.show {
    display: flex !important;
    width: 100vw;
    height: 100vh;
    padding: 12px;
    justify-content: center;
    align-items: center;
    gap: 8px;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1050;
}

#importTax.modal.fade:not(.show) {
    display: none !important;
}

#importTax .modal-dialog {
    max-width: 656px;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
}

#importTax .modal-content {
    display: flex;
    width: 656px;
    flex-direction: column;
    align-items: flex-start;
    flex-shrink: 0;
    border-radius: 12px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: none;
}

.tax-import-modal-header {
    display: flex;
    padding: 24px;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
}

.tax-import-modal-title {
    color: var(--Greyscale-900, #030712);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 18px;
    font-style: normal;
    font-weight: 500;
    line-height: 120%;
    letter-spacing: -0.36px;
    margin: 0;
}

.tax-import-close-btn {
    width: 20px;
    height: 20px;
    padding: 0;
    margin: 0;
    border: none;
    background: transparent;
    opacity: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.tax-import-close-btn:hover {
    opacity: 0.7;
}

.tax-import-modal-body {
    display: flex;
    padding: 24px;
    flex-direction: column;
    align-items: flex-start;
    gap: 24px;
    align-self: stretch;
}

/* Upload CSV File Card */
.tax-import-upload-card {
    display: flex;
    padding: 16px 24px 16px 16px;
    align-items: center;
    gap: 16px;
    align-self: stretch;
    border-radius: 16px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
}

.tax-import-upload-content {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1 0 0;
}

.tax-import-upload-icon {
    display: flex;
    width: 64px;
    padding: 16px;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    align-self: stretch;
    aspect-ratio: 1/1;
    border-radius: 8px;
    background: var(--Greyscale-50, #F3F4F6);
}

.tax-import-upload-icon svg {
    width: 32px;
    height: 32px;
}

.tax-import-upload-info {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
    flex: 1 0 0;
}

.tax-import-upload-title {
    color: var(--Greyscale-800, #161924);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 16px;
    font-style: normal;
    font-weight: 500;
    line-height: 150%;
    letter-spacing: -0.16px;
    margin: 0;
}

.tax-import-upload-instructions {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 233px;
}

.tax-import-upload-instructions li {
    color: var(--Greyscale-600, #5A5C66);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 12px;
    font-style: normal;
    font-weight: 400;
    line-height: 150%;
    letter-spacing: -0.12px;
    position: relative;
    padding-left: 16px;
}

.tax-import-upload-instructions li::before {
    content: "•";
    position: absolute;
    left: 0;
    color: var(--Greyscale-600, #5A5C66);
}

.tax-import-upload-btn {
    display: flex;
    height: 36px;
    padding: 0 16px;
    justify-content: center;
    align-items: center;
    gap: 8px;
    border-radius: 9px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    color: var(--Greyscale-900, #030712);
    text-align: center;
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 12px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.12px;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
    text-decoration: none;
    position: relative;
}

.tax-import-upload-btn:hover {
    background: var(--Greyscale-50, #F3F4F6);
    border-color: var(--Greyscale-300, #9CA3AF);
    text-decoration: none;
    color: var(--Greyscale-900, #030712);
}

.tax-import-file-input {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
    top: 0;
    left: 0;
}

/* File Formatting Instructions Section */
.tax-import-instructions-section {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    align-self: stretch;
}

.tax-import-instructions-title {
    display: flex;
    width: 584px;
    height: 21px;
    flex-direction: column;
    justify-content: center;
    color: var(--Greyscale-70, #434343);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 16px;
    font-style: normal;
    font-weight: 600;
    line-height: 120%;
    letter-spacing: -0.32px;
    margin: 0;
}

.tax-import-instructions-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
    align-self: stretch;
}

.tax-import-instructions-list li {
    color: var(--Greyscale-400, #6A7282);
    font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 400;
    line-height: 150%;
    position: relative;
    padding-left: 16px;
}

.tax-import-instructions-list li::before {
    content: "•";
    position: absolute;
    left: 0;
    color: var(--Greyscale-400, #6A7282);
}

/* Download Sample CSV Card */
.tax-import-download-card {
    display: flex;
    padding: 24px;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    gap: 24px;
    align-self: stretch;
    border-top: 1px solid var(--Greyscale-100, #E5E7EB);
}

.tax-import-download-btn {
    display: flex;
    height: 48px;
    padding: 0 24px;
    justify-content: center;
    align-items: center;
    gap: 8px;
    align-self: stretch;
    border-radius: 12px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset;
    color: var(--Greyscale-900, #030712);
    text-align: center;
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 16px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.16px;
    text-decoration: none;
    transition: opacity 0.2s ease;
}

.tax-import-download-btn:hover {
    opacity: 0.7;
    text-decoration: none;
    color: var(--Greyscale-900, #030712);
}

.tax-import-download-btn svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
}

/* Import Tax Modal Backdrop - Only apply when import modal is open */
body:has(#importTax.show) .modal-backdrop.show {
    background: var(--Overlay, rgba(10, 10, 10, 0.20)) !important;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}
</style>

<section style="padding:0;">
    <div class="container-fluid" style="padding: 0;">
        <!-- Tax Page Header -->
        <div class="tax-page-header">
            <h1 class="tax-page-title">{{__('db.Tax')}}</h1>
            <div class="tax-header-buttons">
                <button class="tax-add-btn" data-toggle="modal" data-target="#createModal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 3.33301V12.6663" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.33325 8H12.6666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{__('db.Add Tax')}}
                </button>
                <button class="tax-import-btn" data-toggle="modal" data-target="#importTax">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M14 10V12.6667C14 13.0203 13.8595 13.3594 13.6095 13.6095C13.3594 13.8595 13.0203 14 12.6667 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M11.3333 5.33333L8 2L4.66667 5.33333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 2V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{__('db.Import Tax')}}
                </button>
            </div>
        </div>
        
        <!-- Tax Navigation Container - Search/Filter Row -->
        <div class="tax-nav-container">
            <!-- Left Group: Search -->
            <div class="tax-nav-left">
                <!-- Search Input -->
                <div class="tax-nav-search">
                    <span class="tax-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="tax-nav-search-input" placeholder="Search by name or rate">
                </div>
            </div>
            
            <!-- Right Group: Show Row and Export -->
            <div class="tax-nav-right">
                <!-- Show Row Dropdown -->
                <div class="tax-nav-dropdown tax-show-row-container">
                    <button class="tax-nav-dropdown-btn tax-nav-dropdown-btn-show" type="button" id="tax-show-row-btn">
                        <span class="tax-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="tax-nav-dropdown-text">Show Row</span>
                        <span class="tax-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="tax-show-row-dropdown" id="tax-show-row-dropdown">
                        <div class="tax-show-row-option" data-column="all">
                            <span class="tax-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="tax-show-row-text">Show all</span>
                        </div>
                        <div class="tax-show-row-option" data-column="name">
                            <span class="tax-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="tax-show-row-text">Name</span>
                        </div>
                        <div class="tax-show-row-option" data-column="rate">
                            <span class="tax-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="tax-show-row-text">Rate</span>
                        </div>
                        <div class="tax-show-row-option" data-column="actions">
                            <span class="tax-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="tax-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="tax-nav-dropdown tax-export-container">
                    <button class="tax-nav-dropdown-btn" type="button" id="tax-export-btn">
                        <span class="tax-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="tax-nav-dropdown-text">Export/Print List</span>
                        <span class="tax-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="tax-export-dropdown" id="tax-export-dropdown">
                        <div class="tax-export-option" data-export="pdf">
                            <span class="tax-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="tax-export-text">Export as .PDF</span>
                        </div>
                        <div class="tax-export-option" data-export="xlsx">
                            <span class="tax-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M4.6687 4.66778V3.33389C4.6687 2.5972 5.2659 2 6.00259 2H12.672C13.4087 2 14.0059 2.5972 14.0059 3.33389V12.6711C14.0059 13.4078 13.4087 14.005 12.672 14.005H6.00259C5.2659 14.005 4.6687 13.4078 4.6687 12.6711V11.3372" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="2.66772" y="4.66797" width="6.66944" height="6.66944" rx="1.33333" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.0058 6.05613H9.33716" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.0058 10.0034H9.33716" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.33713 2V14.005" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M7.04771 9.17024L5.04688 6.83594" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.04688 9.17024L7.04771 6.83594" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="tax-export-text">Export as .XLSX</span>
                        </div>
                        <div class="tax-export-option" data-export="csv">
                            <span class="tax-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="tax-export-text">Export as .CSV</span>
                        </div>
                        <div class="tax-export-option" data-export="print">
                            <span class="tax-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <path d="M3.29175 3.95833V1.29167C3.29175 0.923667 3.59041 0.625 3.95841 0.625H9.29175C9.65975 0.625 9.95841 0.923667 9.95841 1.29167V3.95833" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M3.29167 9.95898H1.95833C1.22167 9.95898 0.625 9.36232 0.625 8.62565V5.29232C0.625 4.55565 1.22167 3.95898 1.95833 3.95898H11.2917C12.0283 3.95898 12.625 4.55565 12.625 5.29232V5.95898" stroke="#030712" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M3.29175 5.95833H3.95841" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.95841 12.6257H3.95841C3.59041 12.6257 3.29175 12.335 3.29175 11.9777V7.95898H5.95841" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12.4504 12.2755C12.3537 12.2755 12.2757 12.3549 12.2757 12.4509C12.2757 12.5469 12.3544 12.6255 12.4504 12.6255C12.5464 12.6255 12.625 12.5469 12.6244 12.4502C12.625 12.3542 12.547 12.2755 12.4504 12.2755" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12.6251 10.291C11.2591 10.321 10.3217 11.2583 10.2917 12.6243" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M7.95825 12.6257C7.96492 12.0357 8.06492 11.4823 8.24359 10.9763C8.70092 9.68098 9.68025 8.70232 10.9756 8.24432C11.4816 8.06565 12.0349 7.96565 12.6249 7.95898" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="tax-export-text">Print Tax List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mobile Cards View -->
        <div class="tax-cards-mobile">
            @foreach($lims_tax_all as $key=>$tax)
            <div class="tax-card-mobile" data-tax-id="{{$tax->id}}">
                <div class="tax-card-header" onclick="toggleTaxCard(this)">
                    <div class="tax-card-title">
                        <span class="tax-card-name">{{ $tax->name }}</span>
                        <span class="tax-card-rate">{{ $tax->rate }}%</span>
                    </div>
                    <div class="tax-card-toggle-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9L10 13L14 9" stroke="#4B5563" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <div class="tax-card-body">
                    <div class="tax-card-detail-row">
                        <span class="tax-card-detail-label">Tax Name:</span>
                        <span class="tax-card-detail-value">{{ $tax->name }}</span>
                    </div>
                    <div class="tax-card-detail-row">
                        <span class="tax-card-detail-label">Rate:</span>
                        <span class="tax-card-detail-value">{{ $tax->rate }}%</span>
                    </div>
                    <div class="tax-card-actions">
                        <button type="button" data-id="{{$tax->id}}" class="tax-card-action-btn open-EdittaxDialog" data-toggle="modal" data-target="#editModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Edit
                        </button>
                        {{ Form::open(['route' => ['tax.destroy', $tax->id], 'method' => 'DELETE', 'style' => 'flex: 1;'] ) }}
                        <button type="submit" class="tax-card-action-btn tax-card-action-delete" onclick="return confirmDelete()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8.00008 7.33398V11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.66675 4.66732H13.3334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10.2867 7.33398L10.0001 11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.71344 7.33398L6.0001 11.334" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Delete
                        </button>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="tax-table" class="table tax-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.name')}}</th>
                    <th>{{__('db.Rate')}}(%)</th>
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_tax_all as $key=>$tax)
                <tr data-id="{{$tax->id}}">
                    <td>{{$key}}</td>
                    <td>{{ $tax->name }}</td>
                    <td>{{ $tax->rate }}</td>
                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{__('db.action')}}
                                <span class="caret"></span>
                                <span class="sr-only">Toggle Dropdown</span>
                            </button>
                            <ul class="dropdown-menu edit-options dropdown-menu-right dropdown-default" user="menu">
                                <li>
                                    <button type="button" data-id="{{$tax->id}}" class="open-EdittaxDialog btn btn-link" data-toggle="modal" data-target="#editModal"><i class="dripicons-document-edit"></i> {{__('db.edit')}}
                                </button>
                                </li>
                                <li class="divider"></li>
                                {{ Form::open(['route' => ['tax.destroy', $tax->id], 'method' => 'DELETE'] ) }}
                                <li>
                                    <button type="submit" class="btn btn-link" onclick="return confirmDelete()"><i class="dripicons-trash"></i> {{__('db.delete')}}</button>
                                </li>
                                {{ Form::close() }}
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<div id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => 'tax.store', 'method' => 'post']) !!}
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Tax')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                <form>
                    <div class="form-group">
                    <label>{{__('db.Tax Name')}} *</label>
                    {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control'))}}
                    </div>
                    <div class="form-group">
                        <label>{{__('db.Rate')}}(%) *</label>
                        {{Form::number('rate',null,array('required' => 'required', 'class' => 'form-control', 'step' => 'any'))}}
                    </div>
                    <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary">
            	</form>
        	</div>
        {{ Form::close() }}
    	</div>
	</div>
</div>

<div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
	<div role="document" class="modal-dialog">
		  <div class="modal-content">
		    {!! Form::open(['route' => ['tax.update',1], 'method' => 'put']) !!}
		    <div class="modal-header">
		      <h5 id="exampleModalLabel" class="modal-title"> {{__('db.Update Tax')}}</h5>
		      <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
		    </div>
		    <div class="modal-body">
		      <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
		        <form>
		            <input type="hidden" name="tax_id">
		            <div class="form-group">
		                <label>{{__('db.Tax Name')}} *</label>
		                {{Form::text('name',null,array('required' => 'required', 'class' => 'form-control'))}}
		            </div>
		            <div class="form-group">
		                <label>{{__('db.Rate')}}(%) *</label>
		                {{Form::number('rate',null,array('required' => 'required', 'class' => 'form-control', 'step' => 'any'))}}
		            </div>
		            <input type="submit" value="{{__('db.submit')}}" class="btn btn-primary">
		        </form>
		    </div>
		    {{ Form::close() }}
		  </div>
	</div>
</div>

<div id="importTax" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
      <div class="modal-content">
        {!! Form::open(['route' => 'tax.import', 'method' => 'post', 'files' => true]) !!}
        <div class="modal-header tax-import-modal-header">
          <h5 id="exampleModalLabel" class="modal-title tax-import-modal-title">{{__('db.Import Tax')}}</h5>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close tax-import-close-btn">
            <span aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </button>
        </div>
        <div class="modal-body tax-import-modal-body">
          <!-- Upload CSV File Card -->
          <div class="tax-import-upload-card">
            <div class="tax-import-upload-content">
              <div class="tax-import-upload-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                  <path d="M28 6H4C3.73478 6 3.48043 6.10536 3.29289 6.29289C3.10536 6.48043 3 6.73478 3 7V24C3 24.5304 3.21071 25.0391 3.58579 25.4142C3.96086 25.7893 4.46957 26 5 26H27C27.5304 26 28.0391 25.7893 28.4142 25.4142C28.7893 25.0391 29 24.5304 29 24V7C29 6.73478 28.8946 6.48043 28.7071 6.29289C28.5196 6.10536 28.2652 6 28 6ZM5 14H10V18H5V14ZM12 14H27V18H12V14ZM27 8V12H5V8H27ZM5 20H10V24H5V20ZM27 24H12V20H27V24Z" fill="#707070"/>
                </svg>
                    </div>
              <div class="tax-import-upload-info">
                <h6 class="tax-import-upload-title">Upload CSV file</h6>
                <ul class="tax-import-upload-instructions">
                  <li>Formats allowed is .CSV</li>
                  <li>Follow instructions below</li>
                </ul>
                </div>
                    </div>
            <label for="tax-csv-file-input" class="tax-import-upload-btn">
              <span class="tax-import-upload-btn-text">Upload</span>
              {{Form::file('file', array('id' => 'tax-csv-file-input', 'name' => 'file', 'class' => 'tax-import-file-input','required', 'accept' => '.csv'))}}
            </label>
                </div>

          <!-- File Formatting Instructions -->
          <div class="tax-import-instructions-section">
            <h6 class="tax-import-instructions-title">File formatting instructions</h6>
            <ul class="tax-import-instructions-list">
              <li>The correct column order is (name*, rate*) {{__('db.and you must follow this')}}.</li>
              <li>Download and modify the sample file below to make sure the .CSV file meet the requirements</li>
            </ul>
            </div>

          <!-- Download Sample CSV Card -->
          <div class="tax-import-download-card">
            <a href="sample_file/sample_tax.csv" class="tax-import-download-btn" download>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M9.99967 14.1667V2.5" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16.6663 17.5002H3.33301" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14.1662 10L9.9987 14.1675L5.83203 10" stroke="black" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>Download Sample CSV</span>
            </a>
        </div>

          <!-- Hidden Submit Button -->
          <input type="submit" value="submit" class="tax-import-submit-btn" id="tax-submit-button" style="display: none;">
        </div>
        {!! Form::close() !!}
      </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    // Mobile Card Toggle Function
    function toggleTaxCard(headerElement) {
        const card = headerElement.closest('.tax-card-mobile');
        card.classList.toggle('expanded');
    }

    $("ul#setting").siblings('a').attr('aria-expanded','true');
    $("ul#setting").addClass("show");
    $("ul#setting #tax-menu").addClass("active");
    
    $(document).ready(function() {
        // Connect search input to DataTables
        var searchTimeout;
        $('.tax-nav-search-input').on('keyup', function() {
            var value = $(this).val();
            var table = $('#tax-table').DataTable();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.search(value).draw();
            }, 300);
        });

        // Clear search on escape key
        $('.tax-nav-search-input').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                var table = $('#tax-table').DataTable();
                table.search('').draw();
            }
        });

        // Show Row Dropdown Toggle
        $('#tax-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#tax-show-row-dropdown').toggleClass('show');
        });

        // Close show row dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.tax-show-row-container').length) {
                $('#tax-show-row-dropdown').removeClass('show');
            }
            if (!$(e.target).closest('.tax-export-container').length) {
                $('#tax-export-dropdown').removeClass('show');
            }
        });

        // Show Row Option Click Handler
        $(document).on('click', '.tax-show-row-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var column = option.data('column');
            var table = $('#tax-table').DataTable();
            
            if (option.hasClass('unchecked')) {
                option.removeClass('unchecked');
            } else {
                option.addClass('unchecked');
            }
            
            if (column === 'all') {
                if (!option.hasClass('unchecked')) {
                    $('.tax-show-row-option').removeClass('unchecked');
                } else {
                    $('.tax-show-row-option').addClass('unchecked');
                }
            } else {
                if (option.hasClass('unchecked')) {
                    $('.tax-show-row-option[data-column="all"]').addClass('unchecked');
                } else {
                    var allChecked = true;
                    $('.tax-show-row-option').not('[data-column="all"]').each(function() {
                        if ($(this).hasClass('unchecked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    if (allChecked) {
                        $('.tax-show-row-option[data-column="all"]').removeClass('unchecked');
                    }
                }
            }
            
            var columnMap = {
                'name': 1,
                'rate': 2,
                'actions': 3
            };
            
            var columnIndex = -1;
            
            if (column === 'all') {
                var show = !option.hasClass('unchecked');
                table.columns(':gt(0)').visible(show);
            } else {
                columnIndex = columnMap[column];
                if (columnIndex !== undefined && columnIndex >= 0) {
                    var show = !option.hasClass('unchecked');
                    table.column(columnIndex).visible(show);
                }
            }
        });

        // Export Dropdown Toggle
        $('#tax-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#tax-export-dropdown').toggleClass('show');
        });

        // Export Option Click Handler
        $(document).on('click', '.tax-export-option', function(e) {
            e.stopPropagation();
            var option = $(this);
            var exportType = option.data('export');
            var table = $('#tax-table').DataTable();
            
            $('#tax-export-dropdown').removeClass('show');
            
            var buttonIndex = -1;
            switch(exportType) {
                case 'pdf':
                    buttonIndex = 0;
                    break;
                case 'xlsx':
                    buttonIndex = 1;
                    break;
                case 'csv':
                    buttonIndex = 2;
                    break;
                case 'print':
                    buttonIndex = 3;
                    break;
            }
            
            if (buttonIndex >= 0) {
                table.button(buttonIndex).trigger();
            }
        });
    });

    var tax_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

	 function confirmDelete() {
        if (confirm("Are you sure want to delete?")) {
            return true;
        }
        return false;
    }

$(document).ready(function() {
    $(document).on('click', '.open-EdittaxDialog', function() {
        var url = "tax/"
        var id = $(this).data('id').toString();
        url = url.concat(id).concat("/edit");

        $.get(url, function(data) {
            $("#editModal input[name='name']").val(data['name']);
            $("#editModal input[name='rate']").val(data['rate']);
            $("#editModal input[name='tax_id']").val(data['id']);
        });
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#tax-table').DataTable( {
        "order": [],
        'language': {
            'lengthMenu': '_MENU_ {{__("db.records per page")}}',
             "info":      '<small>{{__("db.Showing")}} _START_ - _END_ (_TOTAL_)</small>',
            "search":  '{{__("db.Search")}}',
            'paginate': {
                    'previous': '<i class="dripicons-chevron-left"></i>',
                    'next': '<i class="dripicons-chevron-right"></i>'
            }
        },
        'columnDefs': [
            {
                "orderable": false,
                'targets': [0, 3]
            },
            {
                'render': function(data, type, row, meta){
                    if(type === 'display'){
                        data = '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>';
                    }

                   return data;
                },
                'checkboxes': {
                   'selectRow': true,
                   'selectAllRender': '<div class="checkbox"><input type="checkbox" class="dt-checkboxes"><label></label></div>'
                },
                'targets': [0]
            }
        ],
        'select': {
            'style': 'multi'
        },
        'select': { style: 'multi',  selector: 'td:first-child'},
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f><"d-none"B>>rtip',
        buttons: [
            {
                extend: 'pdf',
                text: '<i title="export to pdf" class="fa fa-file-pdf-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                extend: 'excel',
                text: '<i title="export to excel" class="dripicons-document-new"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                extend: 'csv',
                text: '<i title="export to csv" class="fa fa-file-text-o"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                extend: 'print',
                text: '<i title="print" class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
            },
            {
                text: '<i title="delete" class="dripicons-cross"></i>',
                className: 'buttons-delete',
                action: function ( e, dt, node, config ) {
                    if(user_verified == '1') {
                        tax_id.length = 0;
                        $(':checkbox:checked').each(function(i){
                            if(i){
                                tax_id[i-1] = $(this).closest('tr').data('id');
                            }
                        });
                        if(tax_id.length && confirm("Are you sure want to delete?")) {
                            $.ajax({
                                type:'POST',
                                url:'tax/deletebyselection',
                                data:{
                                    taxIdArray: tax_id
                                },
                                success:function(data){
                                    alert(data);
                                }
                            });
                            dt.rows({ page: 'current', selected: true }).remove().draw(false);
                        }
                        else if(!tax_id.length)
                            alert('No tax is selected!');
                    }
                    else
                        alert('This feature is disable for demo!');
                }
            },
            {
                extend: 'colvis',
                text: '<i title="column visibility" class="fa fa-eye"></i>',
                columns: ':gt(0)'
            },
        ],
    } );

    // Import Tax Modal - Handle backdrop and centering
    $('#importTax').on('shown.bs.modal', function() {
        $('body').addClass('tax-import-modal-open');
        var $modal = $(this);
        var $dialog = $modal.find('.modal-dialog');
        $dialog.css({
            'margin-top': '0',
            'margin-bottom': '0'
        });
        
        // Style backdrop
        $('.modal-backdrop').css({
            'background': 'rgba(10, 10, 10, 0.20)',
            'backdrop-filter': 'blur(4px)',
            '-webkit-backdrop-filter': 'blur(4px)'
        });
    });

    $('#importTax').on('hidden.bs.modal', function() {
        $('body').removeClass('tax-import-modal-open');
        
        // Reset backdrop
        $('.modal-backdrop').css({
            'background': '',
            'backdrop-filter': '',
            '-webkit-backdrop-filter': ''
        });
    });

    // Import Tax Modal - Handle file selection
    $('#tax-csv-file-input').on('change', function(e) {
        var fileInput = this;
        var fileName = fileInput.files[0]?.name;
        if (fileName) {
            // Validate file extension
            var fileExtension = fileName.split('.').pop().toLowerCase();
            if (fileExtension !== 'csv') {
                alert('Please select a CSV file. Selected file: ' + fileName);
                $(fileInput).val('');
                return;
            }
            
            // Update button text to show selected file
            $('.tax-import-upload-btn-text').text(fileName.length > 20 ? fileName.substring(0, 20) + '...' : fileName);
            
            // Auto-submit form when file is selected
            setTimeout(function() {
                var form = $('#importTax form')[0];
                if (form.checkValidity()) {
                    form.submit();
                } else {
                    form.reportValidity();
                }
            }, 100);
        }
    });
    
    // Reset import modal when closed
    $('#importTax').on('hidden.bs.modal', function() {
        $('#tax-csv-file-input').val('');
        $('.tax-import-upload-btn-text').text("Upload");
    });
    
    // Handle form submission errors
    $('#importTax form').on('submit', function(e) {
        var fileInput = $('#tax-csv-file-input')[0];
        if (!fileInput.files || !fileInput.files[0]) {
            e.preventDefault();
            alert('Please select a CSV file to upload.');
            return false;
        }
    });

});
</script>
@endpush
