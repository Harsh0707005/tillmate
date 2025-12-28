@extends('backend.layout.main') @section('content')

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<style>
/* ==================== MONEY TRANSFER PAGE STYLES ==================== */

/* Page Header */
.money-transfer-page-header {
    display: flex;
    padding: 20px;
    align-items: center;
    gap: 20px;
    align-self: stretch;
    margin-bottom: 0;
}

.money-transfer-page-title {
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

.money-transfer-header-buttons {
    display: flex;
    align-items: center;
    gap: 12px;
}

.money-transfer-add-btn {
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
    color: var(--Greyscale-0, #FFF) !important;
    text-align: center;
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.14px;
    border: none;
    transition: all 0.2s ease;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
}

.money-transfer-add-btn:hover {
    background: #1e5fd8;
    box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    color: var(--Greyscale-0, #FFF);
    text-decoration: none;
}

/* Money Transfer Navigation Container */
.money-transfer-nav-container {
    display: flex;
    padding: 0 20px 16px 20px;
    justify-content: space-between;
    align-items: center;
    align-self: stretch;
}

/* Money Transfer Navigation Left Side (Search) */
.money-transfer-nav-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Money Transfer Navigation Right Side (Show Row + Export) */
.money-transfer-nav-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Money Transfer Navigation Dropdown Container */
.money-transfer-nav-dropdown {
    position: relative;
}

/* Money Transfer Navigation Dropdown Button */
.money-transfer-nav-dropdown-btn {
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

.money-transfer-nav-dropdown-btn:hover {
    background: var(--Greyscale-50, #F3F4F6);
    border-color: var(--Greyscale-200, #D1D5DB);
}

.money-transfer-nav-dropdown-btn:focus {
    outline: none;
    border-color: var(--Greyscale-200, #D1D5DB);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
}

/* Dropdown Icon */
.money-transfer-nav-dropdown-icon {
    display: flex;
    width: 20px;
    height: 20px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

.money-transfer-nav-dropdown-icon svg {
    width: 20px;
    height: 20px;
}

/* Dropdown Text */
.money-transfer-nav-dropdown-text {
    white-space: nowrap;
}

/* Dropdown Arrow */
.money-transfer-nav-dropdown-arrow {
    display: flex;
    width: 20px;
    height: 20px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

.money-transfer-nav-dropdown-arrow svg {
    width: 20px;
    height: 20px;
}

/* Show Row Button - Different text color */
.money-transfer-nav-dropdown-btn-show {
    color: var(--text-black-900, #000);
}

/* Money Transfer Navigation Search Container */
.money-transfer-nav-search {
    display: flex;
    width: 300px;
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
.money-transfer-nav-search-icon {
    display: flex;
    width: 16px;
    height: 16px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
    aspect-ratio: 1/1;
}

.money-transfer-nav-search-icon svg {
    width: 16px;
    height: 16px;
}

/* Search Input */
.money-transfer-nav-search-input {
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

.money-transfer-nav-search-input::placeholder {
    color: var(--Greyscale-300, #99A1AF);
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.14px;
}

.money-transfer-nav-search-input:focus {
    outline: none;
}

.money-transfer-nav-search:focus-within {
    border-color: var(--Greyscale-200, #D1D5DB);
    box-shadow: 0 1.5px 0.5px 0 rgba(255, 255, 255, 0.30) inset, 0 0 0 3px rgba(45, 113, 248, 0.1);
}

/* Show Row Container */
.money-transfer-show-row-container {
    position: relative;
}

/* Show Row Dropdown */
.money-transfer-show-row-dropdown {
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

.money-transfer-show-row-dropdown.show {
    display: flex;
}

/* Show Row Option */
.money-transfer-show-row-option {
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

.money-transfer-show-row-option:hover {
    background: var(--Greyscale-50, #F3F4F6);
}

/* Show Row Checkmark */
.money-transfer-show-row-checkmark {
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

.money-transfer-show-row-checkmark svg {
    width: 10.667px;
    height: 10.667px;
}

/* Show Row Text */
.money-transfer-show-row-text {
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
.money-transfer-show-row-option.unchecked .money-transfer-show-row-checkmark {
    background: var(--Greyscale-200, #D1D5DB);
}

.money-transfer-show-row-option.unchecked .money-transfer-show-row-checkmark svg {
    display: none;
}

/* Export Container */
.money-transfer-export-container {
    position: relative;
}

/* Export Dropdown */
.money-transfer-export-dropdown {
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

.money-transfer-export-dropdown.show {
    display: flex;
}

/* Export Option */
.money-transfer-export-option {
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

.money-transfer-export-option:hover {
    background: var(--Greyscale-50, #F3F4F6);
}

/* Export Icon */
.money-transfer-export-icon {
    display: flex;
    width: 16px;
    height: 16px;
    padding: 2px 2.667px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

.money-transfer-export-icon svg {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
}

/* Specific icon sizes */
.money-transfer-export-option[data-export="pdf"] .money-transfer-export-icon svg {
    width: 12px;
    height: 13px;
}

.money-transfer-export-option[data-export="xlsx"] .money-transfer-export-icon svg {
    width: 16.007px;
    height: 16.007px;
}

.money-transfer-export-option[data-export="csv"] .money-transfer-export-icon svg {
    width: 13px;
    height: 10px;
}

.money-transfer-export-option[data-export="print"] .money-transfer-export-icon svg {
    width: 12.158px;
    height: 12.159px;
}

/* Export Text */
.money-transfer-export-text {
    flex: 1 0 0;
    color: var(--Greyscale-900, #030712);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 12px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.12px;
}

/* Action Menu Container */
.money-transfer-action-menu-container {
    position: relative;
    display: inline-block;
}

.money-transfer-action-menu-btn {
    display: flex;
    width: 32px;
    height: 32px;
    padding: 6px;
    justify-content: center;
    align-items: center;
    border-radius: 8px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: #FFF;
    color: #4B5563;
    cursor: pointer;
    transition: all 0.2s ease;
}

.money-transfer-action-menu-btn:hover {
    background: #F3F4F6;
    color: #111827;
}

/* Action Menu Dropdown */
.money-transfer-action-menu-dropdown {
    display: none;
    position: absolute;
    width: 160px;
    padding: 6px;
    flex-direction: column;
    border-radius: 10px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: #FFF;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    top: 0;
    right: calc(100% + 8px);
    z-index: 2000;
}

.money-transfer-action-menu-dropdown.show {
    display: flex;
}

.money-transfer-action-menu-option {
    display: flex;
    padding: 8px 12px;
    align-items: center;
    gap: 10px;
    border-radius: 6px;
    color: #374151;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s ease;
}

.money-transfer-action-menu-option:hover {
    background: #F3F4F6;
    color: #111827;
}

.money-transfer-action-menu-option svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

.money-transfer-action-delete {
    color: #DC2626;
}

.money-transfer-action-delete:hover {
    background: #FEF2F2;
    color: #DC2626;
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
.money-transfer-cards-mobile {
    display: none;
    width: 100%;
    padding: 0;
    margin-top: 16px;
}

.money-transfer-card-mobile {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    border-left: none;
    border-right: none;
    border-radius: 0;
    margin-bottom: 0px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.money-transfer-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    cursor: pointer;
    background-color: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

.money-transfer-card-header.expanded {
    background-color: #f3f4f6;
}

.money-transfer-card-title {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.money-transfer-card-ref {
    font-weight: 600;
    color: #030712;
    font-size: 14px;
}

.money-transfer-card-date {
    font-size: 12px;
    color: #6a7282;
}

.money-transfer-card-toggle-icon {
    transition: transform 0.3s ease;
}

.money-transfer-card-mobile.expanded .money-transfer-card-toggle-icon {
    transform: rotate(180deg);
}

.money-transfer-card-body {
    display: none;
    padding: 12px 16px;
    border-top: 1px solid #f3f4f6;
    background-color: #fff;
}

.money-transfer-card-mobile.expanded .money-transfer-card-body {
    display: block;
}

.money-transfer-card-detail-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px dashed #e5e7eb;
}

.money-transfer-card-detail-row:last-of-type {
    border-bottom: none;
}

.money-transfer-card-detail-label {
    font-weight: 500;
    color: #4b5563;
    font-size: 13px;
}

.money-transfer-card-detail-value {
    color: #030712;
    font-size: 13px;
    text-align: right;
}

.money-transfer-amount-value {
    font-weight: 600;
    color: #059669;
}

.money-transfer-card-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #e5e7eb;
}

.money-transfer-card-action-btn {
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

.money-transfer-card-action-btn:hover {
    background: #f3f4f6;
}

.money-transfer-card-action-delete {
    border-color: #fecaca;
    color: #dc2626;
}

.money-transfer-card-action-delete:hover {
    background: #fef2f2;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .money-transfer-cards-mobile {
        display: block;
    }
    .table-responsive {
        display: none !important;
    }
    
    .money-transfer-page-header {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 16px;
    }
    
    .money-transfer-page-title {
        font-size: 22px;
        text-align: left;
    }
    
    .money-transfer-header-buttons {
        width: 100%;
        display: flex;
        flex-direction: row;
        gap: 8px;
    }
    
    .money-transfer-add-btn {
        flex: 1;
        width: 100%;
    }
    
    .money-transfer-nav-container {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 0 16px 16px 16px;
    }
    
    .money-transfer-nav-left {
        width: 100%;
    }
    
    .money-transfer-nav-search {
        width: 100%;
    }
    
    .money-transfer-nav-right {
        flex-direction: column;
        width: 100%;
        gap: 8px;
    }
    
    .money-transfer-nav-dropdown {
        width: 100%;
    }
    
    .money-transfer-nav-dropdown-btn {
        width: 100%;
        justify-content: center;
    }
    
    .money-transfer-show-row-container {
        width: 100%;
    }
    
    .money-transfer-export-container {
        width: 100%;
    }
    
    .money-transfer-show-row-dropdown,
    .money-transfer-export-dropdown {
        width: 100%;
        right: 0;
        left: 0;
    }
}
</style>

<section style="padding:0;">
    <div class="container-fluid" style="padding: 0;">
        <!-- Money Transfer Page Header -->
        <div class="money-transfer-page-header">
            <h1 class="money-transfer-page-title">Money Transfer</h1>
            <div class="money-transfer-header-buttons">
                <button class="money-transfer-add-btn" data-toggle="modal" data-target="#create-money-transfer-modal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 3.33301V12.6663" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.33325 8H12.6666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{__('db.Add Money Transfer')}}
                </button>
            </div>
        </div>
        
        <!-- Money Transfer Navigation Container - Search/Filter Row -->
        <div class="money-transfer-nav-container">
            <!-- Left Group: Search -->
            <div class="money-transfer-nav-left">
                <!-- Search Input -->
                <div class="money-transfer-nav-search">
                    <span class="money-transfer-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="money-transfer-nav-search-input" placeholder="Search by reference or account">
                </div>
            </div>
            
            <!-- Right Group: Show Row and Export -->
            <div class="money-transfer-nav-right">
                <!-- Show Row Dropdown -->
                <div class="money-transfer-nav-dropdown money-transfer-show-row-container">
                    <button class="money-transfer-nav-dropdown-btn money-transfer-nav-dropdown-btn-show" type="button" id="money-transfer-show-row-btn">
                        <span class="money-transfer-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="money-transfer-nav-dropdown-text">Show Row</span>
                        <span class="money-transfer-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="money-transfer-show-row-dropdown" id="money-transfer-show-row-dropdown">
                        <div class="money-transfer-show-row-option" data-column="all">
                            <span class="money-transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="money-transfer-show-row-text">Show all</span>
                        </div>
                        <div class="money-transfer-show-row-option" data-column="date">
                            <span class="money-transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="money-transfer-show-row-text">Date</span>
                        </div>
                        <div class="money-transfer-show-row-option" data-column="reference">
                            <span class="money-transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="money-transfer-show-row-text">Reference</span>
                        </div>
                        <div class="money-transfer-show-row-option" data-column="from_account">
                            <span class="money-transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="money-transfer-show-row-text">From Account</span>
                        </div>
                        <div class="money-transfer-show-row-option" data-column="to_account">
                            <span class="money-transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="money-transfer-show-row-text">To Account</span>
                        </div>
                        <div class="money-transfer-show-row-option" data-column="amount">
                            <span class="money-transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="money-transfer-show-row-text">Amount</span>
                        </div>
                        <div class="money-transfer-show-row-option" data-column="actions">
                            <span class="money-transfer-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="money-transfer-show-row-text">Actions</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export/Print List Dropdown -->
                <div class="money-transfer-nav-dropdown money-transfer-export-container">
                    <button class="money-transfer-nav-dropdown-btn" type="button" id="money-transfer-export-btn">
                        <span class="money-transfer-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 14.1667V2.5" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16.6667 17.5007H3.33337" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14.1667 10L9.99919 14.1675L5.83252 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="money-transfer-nav-dropdown-text">Export/Print List</span>
                        <span class="money-transfer-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="money-transfer-export-dropdown" id="money-transfer-export-dropdown">
                        <div class="money-transfer-export-option" data-export="pdf">
                            <span class="money-transfer-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 12.5H9.16667C10.2712 12.5 11.1667 11.6046 11.1667 10.5V4.08111C11.1667 3.55068 10.956 3.04197 10.5809 2.6669L8.99977 1.08579C8.62469 0.710714 8.11599 0.5 7.58555 0.5H2.5C1.39543 0.5 0.5 1.39543 0.5 2.5V10.5C0.5 11.6046 1.39543 12.5 2.5 12.5Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 9.83333H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.49984 7.49935H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.1665 5.16732H3.1665" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.1667 4.16667H8.83333C8.09695 4.16667 7.5 3.56971 7.5 2.83333V0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="money-transfer-export-text">Export as .PDF</span>
                        </div>
                        <div class="money-transfer-export-option" data-export="xlsx">
                            <span class="money-transfer-export-icon">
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
                            <span class="money-transfer-export-text">Export as .XLSX</span>
                        </div>
                        <div class="money-transfer-export-option" data-export="csv">
                            <span class="money-transfer-export-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                                    <path d="M12.5 0H0.5C0.367392 0 0.240215 0.0526785 0.146447 0.146447C0.0526784 0.240215 0 0.367392 0 0.5V9C0 9.26522 0.105357 9.51957 0.292893 9.70711C0.48043 9.89464 0.734784 10 1 10H12C12.2652 10 12.5196 9.89464 12.7071 9.70711C12.8946 9.51957 13 9.26522 13 9V0.5C13 0.367392 12.9473 0.240215 12.8536 0.146447C12.7598 0.0526785 12.6326 0 12.5 0ZM1 4H3.5V6H1V4ZM4.5 4H12V6H4.5V4ZM12 1V3H1V1H12ZM1 7H3.5V9H1V7ZM12 9H4.5V7H12V9Z" fill="black"/>
                                </svg>
                            </span>
                            <span class="money-transfer-export-text">Export as .CSV</span>
                        </div>
                        <div class="money-transfer-export-option" data-export="print">
                            <span class="money-transfer-export-icon">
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
                            <span class="money-transfer-export-text">Print Transfer List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Money Transfer List Content -->
    <div class="money-transfer-content-section" id="money-transfer-list-content">
    
    <!-- Mobile Cards View -->
    <div class="money-transfer-cards-mobile">
        @foreach($lims_money_transfer_all as $key=>$money_transfer)
        <div class="money-transfer-card-mobile" data-transfer-id="{{$money_transfer->id}}">
            <div class="money-transfer-card-header" onclick="toggleMoneyTransferCard(this)">
                <div class="money-transfer-card-title">
                    <span class="money-transfer-card-ref">{{ $money_transfer->reference_no }}</span>
                    <span class="money-transfer-card-date">{{date($general_setting->date_format, strtotime($money_transfer->created_at->toDateString()))}}</span>
                </div>
                <div class="money-transfer-card-toggle-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 9L10 13L14 9" stroke="#4B5563" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            <div class="money-transfer-card-body">
                <div class="money-transfer-card-detail-row">
                    <span class="money-transfer-card-detail-label">From Account:</span>
                    <span class="money-transfer-card-detail-value">{{ $money_transfer->fromAccount->name }}</span>
                </div>
                <div class="money-transfer-card-detail-row">
                    <span class="money-transfer-card-detail-label">To Account:</span>
                    <span class="money-transfer-card-detail-value">{{ $money_transfer->toAccount->name }}</span>
                </div>
                <div class="money-transfer-card-detail-row">
                    <span class="money-transfer-card-detail-label">Amount:</span>
                    <span class="money-transfer-card-detail-value money-transfer-amount-value">{{ number_format((float)$money_transfer->amount, $general_setting->decimal, '.', '')}}</span>
                </div>
                <div class="money-transfer-card-actions">
                    <button class="money-transfer-card-action-btn" id="edit-btn" data-id="{{$money_transfer->id}}" data-created_at="{{date(config('date_format'), strtotime($money_transfer->created_at->toDateString()))}}" data-from_id="{{$money_transfer->from_account_id}}" data-to_id="{{$money_transfer->to_account_id}}" data-amount="{{$money_transfer->amount}}" data-toggle="modal" data-target="#edit-money-transfer-modal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Edit
                    </button>
                    {{ Form::open(['route' => ['money-transfers.destroy', $money_transfer->id], 'method' => 'DELETE', 'class' => 'money-transfer-delete-form-mobile', 'style' => 'flex: 1;'] ) }}
                    <button type="submit" class="money-transfer-card-action-btn money-transfer-card-action-delete" onclick="return confirmDelete()">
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
    
    <div class="table-responsive">
        <table id="money-transfer-table" class="table money-transfer-list modern-table" style="width: 100%">
            <thead>
                <tr>
                    <th class="not-exported"></th>
                    <th>{{__('db.date')}}</th>
                    <th>{{__('db.Reference No')}}</th>
                    <th>{{__('db.From Account')}}</th>
                    <th>{{__('db.To Account')}}</th>
                    <th>{{__('db.Amount')}}</th>
                    <th class="not-exported">{{__('db.action')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lims_money_transfer_all as $key=>$money_transfer)
                <tr data-id="{{$money_transfer->id}}">
                    <td>{{$key}}</td>
                    <td>{{date($general_setting->date_format, strtotime($money_transfer->created_at->toDateString())) . ' '. $money_transfer->created_at->toTimeString() }}</td>
                    <td>{{ $money_transfer->reference_no }}</td>
                    <td>{{ $money_transfer->fromAccount->name }}</td>
                    <td>{{ $money_transfer->toAccount->name }}</td>
                    <td>{{ number_format((float)$money_transfer->amount, $general_setting->decimal, '.', '')}}</td>
                    <td>
                        <div class="money-transfer-action-menu-container" style="position: relative;">
                            <button type="button" class="money-transfer-action-menu-btn" data-transfer-id="{{$money_transfer->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                                    <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                                    <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                                </svg>
                            </button>
                            <div class="money-transfer-action-menu-dropdown">
                                <div class="money-transfer-action-menu-option money-transfer-action-edit" id="edit-btn" data-id="{{$money_transfer->id}}" data-created_at="{{date(config('date_format'), strtotime($money_transfer->created_at->toDateString()))}}" data-from_id="{{$money_transfer->from_account_id}}" data-to_id="{{$money_transfer->to_account_id}}" data-amount="{{$money_transfer->amount}}" data-toggle="modal" data-target="#edit-money-transfer-modal">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M14.0057 8.0025V10.6703C14.0057 12.512 12.5127 14.005 10.671 14.005H5.33545C3.49374 14.005 2.00073 12.512 2.00073 10.6703V5.33472C2.00073 3.49301 3.49374 2 5.33545 2H8.00323" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5911 2.41368C11.8565 2.14849 12.2164 1.99967 12.5916 2C12.9668 2.00034 13.3264 2.1498 13.5913 2.41547V2.41547C13.8567 2.68077 14.0057 3.04064 14.0057 3.41588C14.0057 3.79111 13.8565 4.15095 13.5911 4.41618C13.5907 4.41575 10.8059 7.20042 9.84285 8.16338C9.63305 8.37317 9.35904 8.50667 9.06453 8.54261L8.07892 8.66433C7.87451 8.68958 7.67 8.61815 7.52575 8.47114C7.38149 8.32412 7.31396 8.1183 7.34307 7.9144L7.48889 6.89331C7.5286 6.60885 7.65992 6.34507 7.86294 6.14191C8.5369 5.46766 10.1839 3.82062 11.5911 2.41368Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Edit Transfer</span>
                                </div>
                                {{ Form::open(['route' => ['money-transfers.destroy', $money_transfer->id], 'method' => 'DELETE', 'class' => 'money-transfer-delete-form'] ) }}
                                <div class="money-transfer-action-menu-option money-transfer-action-delete" onclick="return confirmDelete() && this.closest('form').submit()">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7585 13.9993H5.23855C4.54055 13.9993 3.96055 13.4607 3.90855 12.764L3.31055 4.66602H12.6665L12.0885 12.7607C12.0385 13.4587 11.4579 13.9993 10.7585 13.9993V13.9993Z" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.00008 7.33398V11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M2.66675 4.66732H13.3334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.3334 4.66667L10.6581 2.86533C10.4627 2.34467 9.96541 2 9.40941 2H6.59075C6.03475 2 5.53741 2.34467 5.34208 2.86533L4.66675 4.66667" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.2867 7.33398L10.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.71344 7.33398L6.0001 11.334" stroke="#D54033" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Delete Transfer</span>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="tfoot active">
                <th></th>
                <th>{{__('db.Total')}}</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tfoot>
        </table>
    </div>

    </div>
</section>

<!-- Create Money Transfer modal -->
<div id="create-money-transfer-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Add Money Transfer')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
              <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                {!! Form::open(['route' => 'money-transfers.store', 'method' => 'post']) !!}
                  <div class="row">
                      <div class="col-md-6 form-group">
                          <label> {{__('db.From Account')}} *</label>
                          <select class="form-control selectpicker" name="from_account_id" data-live-search="true" data-live-search-style="begins" title="Select from account..." required>
                          @foreach($lims_account_list as $account)
                              <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                          @endforeach
                          </select>
                      </div>
                      <div class="col-md-6 form-group">
                          <label> {{__('db.To Account')}} *</label>
                          <select class="form-control selectpicker" name="to_account_id" data-live-search="true" data-live-search-style="begins" title="Select to account..." required>
                          @foreach($lims_account_list as $account)
                              <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                          @endforeach
                          </select>
                      </div>

                      <div class="col-md-6 form-group">
                          <label>{{__('db.Amount')}} *</label>
                          <input type="number" name="amount" class="form-control" step="any" required>
                      </div>
                  </div>
                  <div class="form-group">
                      <button type="submit" class="btn btn-primary">{{__('db.submit')}}</button>
                  </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Money Transfer modal -->
<div id="edit-money-transfer-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title">{{__('db.Update Money Transfer')}}</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <p class="italic"><small>{{__('db.The field labels marked with * are required input fields')}}.</small></p>
                {!! Form::open(['route' => ['money-transfers.update', 1], 'method' => 'put']) !!}
                  <div class="row">
                        <input type="hidden" name="id">
                        <div class="col-md-6 form-group">
                            <label>{{__('db.date')}}</label>
                            <input type="text" name="created_at" class="form-control date" placeholder="{{__('db.Choose date')}}"/>
                        </div>

                      <div class="col-md-6 form-group">
                          <label> {{__('db.From Account')}} *</label>
                          <select class="form-control selectpicker" name="from_account_id" data-live-search="true" data-live-search-style="begins" title="Select from account..." required>
                          @foreach($lims_account_list as $account)
                              <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                          @endforeach
                          </select>
                      </div>
                      <div class="col-md-6 form-group">
                          <label> {{__('db.To Account')}} *</label>
                          <select class="form-control selectpicker" name="to_account_id" data-live-search="true" data-live-search-style="begins" title="Select to account..." required>
                          @foreach($lims_account_list as $account)
                              <option value="{{$account->id}}">{{$account->name}} [{{$account->account_no}}]</option>
                          @endforeach
                          </select>
                      </div>

                      <div class="col-md-6 form-group">
                          <label>{{__('db.Amount')}} *</label>
                          <input type="number" name="amount" class="form-control" step="any" required>
                      </div>
                  </div>
                  <div class="form-group">
                      <button type="submit" class="btn btn-primary">{{__('db.submit')}}</button>
                  </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>



@endsection

@push('scripts')
<script type="text/javascript">

    // Mobile Card Toggle Function
    function toggleMoneyTransferCard(headerElement) {
        const card = headerElement.closest('.money-transfer-card-mobile');
        card.classList.toggle('expanded');
    }

    $(document).ready(function() {
        // --- DROPDOWN HANDLERS ---
        
        // Show Row Dropdown Toggle
        $('#money-transfer-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#money-transfer-show-row-dropdown').toggleClass('show');
            $('#money-transfer-export-dropdown').removeClass('show');
            $('.money-transfer-action-menu-dropdown').removeClass('show');
        });

        // Export Dropdown Toggle
        $('#money-transfer-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#money-transfer-export-dropdown').toggleClass('show');
            $('#money-transfer-show-row-dropdown').removeClass('show');
            $('.money-transfer-action-menu-dropdown').removeClass('show');
        });

        // Action Menu Dropdown Toggle
        $(document).on('click', '.money-transfer-action-menu-btn', function(e) {
            e.stopPropagation();
            const dropdown = $(this).next('.money-transfer-action-menu-dropdown');
            $('.money-transfer-action-menu-dropdown').not(dropdown).removeClass('show');
            dropdown.toggleClass('show');
            $('#money-transfer-show-row-dropdown').removeClass('show');
            $('#money-transfer-export-dropdown').removeClass('show');
        });

        // Close all dropdowns when clicking outside
        $(document).on('click', function() {
            $('#money-transfer-show-row-dropdown').removeClass('show');
            $('#money-transfer-export-dropdown').removeClass('show');
            $('.money-transfer-action-menu-dropdown').removeClass('show');
        });

        // Prevent closing when clicking inside specific dropdowns
        $('.money-transfer-show-row-dropdown, .money-transfer-export-dropdown, .money-transfer-action-menu-dropdown').on('click', function(e) {
            e.stopPropagation();
        });

        // --- FILTER & COLUMN VISIBILITY ---

        $('.money-transfer-show-row-option').on('click', function() {
            var option = $(this);
            var column = option.data('column');
            var table = $('#money-transfer-table').DataTable();
            
            option.toggleClass('unchecked');
            
            var columnMap = {
                'date': 1,
                'reference': 2,
                'from_account': 3,
                'to_account': 4,
                'amount': 5,
                'actions': 6
            };
            
            if (column === 'all') {
                var show = !option.hasClass('unchecked');
                if (show) {
                    $('.money-transfer-show-row-option').removeClass('unchecked');
                } else {
                    $('.money-transfer-show-row-option').addClass('unchecked');
                }
                table.columns(':gt(0)').visible(show);
            } else {
                var columnIndex = columnMap[column];
                if (columnIndex !== undefined) {
                    var show = !option.hasClass('unchecked');
                    table.column(columnIndex).visible(show);
                    
                    // Update "Show all" state based on other options
                    var allChecked = $('.money-transfer-show-row-option[data-column!="all"]:not(.unchecked)').length === Object.keys(columnMap).length;
                    if (allChecked) {
                        $('.money-transfer-show-row-option[data-column="all"]').removeClass('unchecked');
                    } else {
                        $('.money-transfer-show-row-option[data-column="all"]').addClass('unchecked');
                    }
                }
            }
        });

        // --- EXPORT HANDLERS ---

        $('.money-transfer-export-option').on('click', function() {
            var exportType = $(this).data('export');
            var table = $('#money-transfer-table').DataTable();
            
            var buttonIndex = -1;
            switch(exportType) {
                case 'pdf': buttonIndex = 0; break;
                case 'xlsx': buttonIndex = 1; break;
                case 'csv': buttonIndex = 2; break;
                case 'print': buttonIndex = 3; break;
            }
            
            if (buttonIndex >= 0) {
                table.button(buttonIndex).trigger();
            }
            
            $('#money-transfer-export-dropdown').removeClass('show');
        });

        // --- SEARCH HANDLER ---

        $('.money-transfer-nav-search-input').on('keyup', function() {
            $('#money-transfer-table').DataTable().search($(this).val()).draw();
        });
    });

    $("ul#account").siblings('a').attr('aria-expanded','true');
    $("ul#account").addClass("show");
    $("ul#account #money-transfer-menu").addClass("active");

    var money_transfer_id = [];
    var user_verified = <?php echo json_encode(env('USER_VERIFIED')) ?>;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '#edit-btn', function() {
        $("#edit-money-transfer-modal input[name='created_at']").val($(this).data('created_at'));
        $("#edit-money-transfer-modal select[name='from_account_id']").val($(this).data('from_id'));
        $("#edit-money-transfer-modal select[name='to_account_id']").val($(this).data('to_id'));
        $("#edit-money-transfer-modal input[name='id']").val($(this).data('id'));
        $("#edit-money-transfer-modal input[name='amount']").val($(this).data('amount'));
        $('.selectpicker').selectpicker('refresh');
    });

    function confirmDelete() {
        return confirm("Are you sure want to delete?");
    }

    var table = $('#money-transfer-table').DataTable( {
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
                'targets': [0, 6]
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
        'select': { style: 'multi',  selector: 'td:first-child'},
        'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'rtip', // Hide default search and buttons, we use our custom UI
        buttons: [
            {
                extend: 'pdf',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                extend: 'excel',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                extend: 'csv',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: ':visible:Not(.not-exported)',
                    rows: ':visible'
                },
                action: function(e, dt, button, config) {
                    datatable_sum(dt, true);
                    $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
                    datatable_sum(dt, false);
                },
                footer:true
            }
        ],
        drawCallback: function () {
            var api = this.api();
            datatable_sum(api, false);
            
            // Update custom pagination
            var info = api.page.info();
            $('.money-transfer-pagination-info').text('Page ' + (info.page + 1) + ' of ' + info.pages);
            $('.money-transfer-pagination-prev').prop('disabled', info.page === 0);
            $('.money-transfer-pagination-next').prop('disabled', info.page === info.pages - 1 || info.pages === 0);
            $('.money-transfer-pagination-rows-text').text(info.length + ' data per row');
        }
    } );

    // Custom Pagination Events
    $('.money-transfer-pagination-prev').on('click', function() {
        table.page('previous').draw('page');
    });

    $('.money-transfer-pagination-next').on('click', function() {
        table.page('next').draw('page');
    });

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( null, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

    /*if(all_permission.indexOf("money_transfers-delete") == -1)
        $('.buttons-delete').addClass('d-none');*/

</script>
@endpush
