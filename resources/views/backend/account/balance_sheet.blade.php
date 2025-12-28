@extends('backend.layout.main') @section('content')

<style>
/* ==================== BALANCE SHEET PAGE STYLES ==================== */

/* Page Header */
.balance-sheet-page-header {
    display: flex;
    padding: 20px;
    align-items: center;
    gap: 20px;
    align-self: stretch;
    margin-bottom: 0;
}

.balance-sheet-page-title {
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

/* Balance Sheet Navigation Container */
.balance-sheet-nav-container {
    display: flex;
    padding: 0 20px 16px 20px;
    justify-content: space-between;
    align-items: center;
    align-self: stretch;
}

/* Balance Sheet Navigation Left Side (Search) */
.balance-sheet-nav-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Balance Sheet Navigation Right Side (Show Row + Export) */
.balance-sheet-nav-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Balance Sheet Navigation Dropdown Container */
.balance-sheet-nav-dropdown {
    position: relative;
}

/* Balance Sheet Navigation Dropdown Button */
.balance-sheet-nav-dropdown-btn {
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

.balance-sheet-nav-dropdown-btn:hover {
    background: var(--Greyscale-50, #F3F4F6);
    border-color: var(--Greyscale-200, #D1D5DB);
}

/* Dropdown Icons and Arrows */
.balance-sheet-nav-dropdown-icon, .balance-sheet-nav-dropdown-arrow {
    display: flex;
    width: 20px;
    height: 20px;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}

/* Show Row Button - Different text color */
.balance-sheet-nav-dropdown-btn-show {
    color: var(--text-black-900, #000);
}

/* Balance Sheet Navigation Search Container */
.balance-sheet-nav-search {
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
.balance-sheet-nav-search-icon {
    display: flex;
    width: 16px;
    height: 16px;
    justify-content: center;
    align-items: center;
}

/* Search Input */
.balance-sheet-nav-search-input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    color: var(--Greyscale-900, #030712);
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-weight: 500;
    padding: 0;
}

.balance-sheet-nav-search-input::placeholder {
    color: var(--Greyscale-300, #99A1AF);
}

/* Dropdown Menus */
.balance-sheet-show-row-dropdown, .balance-sheet-export-dropdown {
    display: none;
    position: absolute;
    padding: 8px;
    flex-direction: column;
    border-radius: 12px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
    top: calc(100% + 8px);
    right: 0;
    z-index: 1000;
}

.balance-sheet-show-row-dropdown { width: 163px; }
.balance-sheet-export-dropdown { width: 220px; }

.balance-sheet-show-row-dropdown.show, .balance-sheet-export-dropdown.show {
    display: flex;
}

/* Dropdown Options */
.balance-sheet-show-row-option, .balance-sheet-export-option {
    display: flex;
    height: 36px;
    padding: 12px;
    align-items: center;
    gap: 8px;
    align-self: stretch;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.balance-sheet-show-row-option:hover, .balance-sheet-export-option:hover {
    background: var(--Greyscale-50, #F3F4F6);
}

/* Show Row Checkmark */
.balance-sheet-show-row-checkmark {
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

.balance-sheet-show-row-checkmark svg {
    width: 10.667px;
    height: 10.667px;
}

.balance-sheet-show-row-option.unchecked .balance-sheet-show-row-checkmark {
    background: var(--Greyscale-200, #D1D5DB);
}

.balance-sheet-show-row-option.unchecked .balance-sheet-show-row-checkmark svg {
    display: none;
}

/* Dropdown Text Styling */
.balance-sheet-show-row-text, .balance-sheet-export-text {
    flex: 1 0 0;
    color: var(--Greyscale-900, #030712);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 12px;
    font-weight: 500;
}

/* Table Responsive Container - No border */
.table-responsive {
    border: none !important;
    box-shadow: none !important;
    padding: 0 20px;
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
}

.modern-table thead {
    background: #f8f9fa;
}

.modern-table thead th {
    font-weight: 600;
    font-size: 13px;
    color: #030712;
    padding: 12px 16px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    vertical-align: middle;
}

.modern-table tbody td {
    padding: 14px 16px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    font-size: 14px;
    color: #374151;
    vertical-align: middle;
}

.modern-table tbody tr:hover {
    background: #f9fafb;
}

.modern-table tbody td:nth-child(4),
.modern-table tbody td:nth-child(5),
.modern-table tbody td:nth-child(6),
.modern-table thead th:nth-child(4),
.modern-table thead th:nth-child(5),
.modern-table thead th:nth-child(6) {
    text-align: right;
}

/* Credit/Debit Colors */
.balance-sheet-credit { color: #059669; font-weight: 600; }
.balance-sheet-debit { color: #dc2626; font-weight: 600; }
.balance-sheet-balance { font-weight: 600; }
.balance-sheet-balance.positive { color: #059669; }
.balance-sheet-balance.negative { color: #dc2626; }

/* Hide default DataTables elements */
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dt-buttons {
    display: none !important;
}

/* Mobile Cards */
.balance-sheet-cards-mobile {
    display: none;
    width: 100%;
    padding: 0 16px;
    margin-top: 16px;
}

.balance-sheet-card-mobile {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    overflow: hidden;
    transition: all 0.3s ease;
}

.balance-sheet-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    cursor: pointer;
    background-color: #f9fafb;
}

.balance-sheet-card-body {
    display: none;
    padding: 12px 16px;
    background-color: #fff;
}

.balance-sheet-card-mobile.expanded .balance-sheet-card-body {
    display: block;
}

.balance-sheet-card-mobile.expanded .balance-sheet-card-toggle-icon {
    transform: rotate(180deg);
}

.balance-sheet-card-detail-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px dashed #e5e7eb;
}

.balance-sheet-card-detail-row:last-child {
    border-bottom: none;
}

/* Mobile Total Summary */
.balance-sheet-total-mobile {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 12px;
    padding: 16px;
    margin: 16px;
    display: none;
}

.balance-sheet-total-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
}

.balance-sheet-total-label, .balance-sheet-total-value {
    font-weight: 600;
    color: #0369a1;
    font-size: 14px;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .balance-sheet-cards-mobile, .balance-sheet-total-mobile {
        display: block;
    }
    .table-responsive {
        display: none !important;
    }
    
    .balance-sheet-page-header {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 16px;
    }
    
    .balance-sheet-page-title {
        font-size: 24px;
    }
    
    .balance-sheet-nav-container {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 0 16px 16px 16px;
    }
    
    .balance-sheet-nav-search {
        width: 100%;
    }
    
    .balance-sheet-nav-right {
        flex-direction: column;
        width: 100%;
        gap: 8px;
    }
    
    .balance-sheet-nav-dropdown, .balance-sheet-nav-dropdown-btn {
        width: 100%;
    }
    
    .balance-sheet-show-row-dropdown, .balance-sheet-export-dropdown {
        width: 100%;
        right: 0;
        left: 0;
    }
}
</style>

<section style="padding:0;">
    <div class="container-fluid" style="padding: 0;">
        <!-- Balance Sheet Page Header -->
        <div class="balance-sheet-page-header">
            <h1 class="balance-sheet-page-title">{{__('db.Balance Sheet')}}</h1>
        </div>
        
        <!-- Balance Sheet Navigation Container - Search/Filter Row -->
        <div class="balance-sheet-nav-container">
            <!-- Left Group: Search -->
            <div class="balance-sheet-nav-left">
                <!-- Search Input -->
                <div class="balance-sheet-nav-search">
                    <span class="balance-sheet-nav-search-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="7.37593" cy="7.37593" r="4.70796" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.3415 13.339L10.707 10.7046" stroke="black" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text" class="balance-sheet-nav-search-input" placeholder="Search by name or account no">
                </div>
            </div>
            
            <!-- Right Group: Show Row and Export -->
            <div class="balance-sheet-nav-right">
                <!-- Show Row Dropdown -->
                <div class="balance-sheet-nav-dropdown balance-sheet-show-row-container">
                    <button class="balance-sheet-nav-dropdown-btn balance-sheet-nav-dropdown-btn-show" type="button" id="balance-sheet-show-row-btn">
                        <span class="balance-sheet-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7683 8.23312C12.7441 9.20896 12.7441 10.7931 11.7683 11.7706C10.7924 12.7465 9.20828 12.7465 8.23078 11.7706C7.25494 10.7948 7.25494 9.21062 8.23078 8.23312C9.20828 7.25563 10.7916 7.25563 11.7683 8.23312" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 9.99935C2.5 9.45018 2.62667 8.90685 2.87167 8.40602V8.40602C4.13417 5.82518 6.92417 4.16602 10 4.16602C13.0758 4.16602 15.8658 5.82518 17.1283 8.40602V8.40602C17.3733 8.90685 17.5 9.45018 17.5 9.99935C17.5 10.5485 17.3733 11.0918 17.1283 11.5927V11.5927C15.8658 14.1735 13.0758 15.8327 10 15.8327C6.92417 15.8327 4.13417 14.1735 2.87167 11.5927V11.5927C2.62667 11.0918 2.5 10.5485 2.5 9.99935Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="balance-sheet-nav-dropdown-text">Show Row</span>
                        <span class="balance-sheet-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Show Row Dropdown Menu -->
                    <div class="balance-sheet-show-row-dropdown" id="balance-sheet-show-row-dropdown">
                        <div class="balance-sheet-show-row-option" data-column="all">
                            <span class="balance-sheet-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-show-row-text">Show all</span>
                        </div>
                        <div class="balance-sheet-show-row-option" data-column="name">
                            <span class="balance-sheet-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-show-row-text">Name</span>
                        </div>
                        <div class="balance-sheet-show-row-option" data-column="account_no">
                            <span class="balance-sheet-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-show-row-text">Account No</span>
                        </div>
                        <div class="balance-sheet-show-row-option" data-column="credit">
                            <span class="balance-sheet-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-show-row-text">Credit</span>
                        </div>
                        <div class="balance-sheet-show-row-option" data-column="debit">
                            <span class="balance-sheet-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-show-row-text">Debit</span>
                        </div>
                        <div class="balance-sheet-show-row-option" data-column="balance">
                            <span class="balance-sheet-show-row-checkmark">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-show-row-text">Balance</span>
                        </div>
                    </div>
                </div>
                
                <!-- Export Dropdown -->
                <div class="balance-sheet-nav-dropdown balance-sheet-export-container">
                    <button class="balance-sheet-nav-dropdown-btn" type="button" id="balance-sheet-export-btn">
                        <span class="balance-sheet-nav-dropdown-icon">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.5 6.66602L10 4.16602L7.5 6.66602" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10 4.16602V12.4993" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15.8333 12.5V14.1667C15.8333 15.0871 15.0871 15.8333 14.1667 15.8333H5.83333C4.91286 15.8333 4.16667 15.0871 4.16667 14.1667V12.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="balance-sheet-nav-dropdown-text">Export/Print List</span>
                        <span class="balance-sheet-nav-dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                    
                    <!-- Export Dropdown Menu -->
                    <div class="balance-sheet-export-dropdown" id="balance-sheet-export-dropdown">
                        <div class="balance-sheet-export-option" data-export="pdf">
                            <span class="balance-sheet-export-icon">
                                <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.33325 9.16667V10C1.33325 10.9205 2.07944 11.6667 2.99992 11.6667H8.99992C9.9204 11.6667 10.6666 10.9205 10.6666 10V9.16667M3.33325 5.83333L5.99992 8.5M5.99992 8.5L8.66659 5.83333M5.99992 8.5V1.83333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-export-text">Download to PDF</span>
                        </div>
                        <div class="balance-sheet-export-option" data-export="xlsx">
                            <span class="balance-sheet-export-icon">
                                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.33333 2.5V5.16667C9.33333 5.53486 9.63181 5.83333 10 5.83333H12.6667M9.33333 2.5L12.6667 5.83333M9.33333 2.5H6C4.89543 2.5 4 3.39543 4 4.5V12.5C4 13.6046 4.89543 14.5 6 14.5H10.6667C11.7712 14.5 12.6667 13.6046 12.6667 12.5V5.83333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-export-text">Download to XLSX</span>
                        </div>
                        <div class="balance-sheet-export-option" data-export="csv">
                            <span class="balance-sheet-export-icon">
                                <svg width="13" height="11" viewBox="0 0 13 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.33325 4.33398V9.16732C1.33325 10.0878 2.07944 10.834 2.99992 10.834H9.66659C10.5871 10.834 11.3333 10.0878 11.3333 9.16732V4.33398M1.33325 4.33398H11.3333M1.33325 4.33398L2.99992 1.00065M11.3333 4.33398L9.66659 1.00065M5.49992 7.50065H7.16659" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-export-text">Download to CSV</span>
                        </div>
                        <div class="balance-sheet-export-option" data-export="print">
                            <span class="balance-sheet-export-icon">
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.95825 5.29232H9.29159M3.95825 7.95898H7.95825M2.62492 1.95898H10.6249C11.1772 1.95898 11.6249 2.4067 11.6249 2.95898V10.2923C11.6249 10.8446 11.1772 11.2923 10.6249 11.2923H2.62492C2.07263 11.2923 1.62492 10.8446 1.62492 10.2923V2.95898C1.62492 2.4067 2.07263 1.95898 2.62492 1.95898Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M7.95825 12.6257C7.96492 12.0357 8.06492 11.4823 8.24359 10.9763C8.70092 9.68098 9.68025 8.70232 10.9756 8.24432C11.4816 8.06565 12.0349 7.96565 12.6249 7.95898" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="balance-sheet-export-text">Print Balance Sheet List</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mobile Cards View -->
        <div class="balance-sheet-cards-mobile">
            @php
                $totalCredit = 0;
                $totalDebit = 0;
                $totalBalance = 0;
            @endphp
            @foreach($lims_account_list as $key=>$account)
            @php
                $creditAmount = $credit[$key];
                $debitAmount = $debit[$key] * -1;
                $balanceAmount = $credit[$key] - $debit[$key];
                $totalCredit += $creditAmount;
                $totalDebit += $debitAmount;
                $totalBalance += $balanceAmount;
            @endphp
            <div class="balance-sheet-card-mobile" data-account-id="{{$account->id}}">
                <div class="balance-sheet-card-header" onclick="toggleBalanceSheetCard(this)">
                    <div class="balance-sheet-card-title">
                        <span class="balance-sheet-card-name">{{$account->name}}</span>
                        <span class="balance-sheet-card-account-no">{{$account->account_no}}</span>
                    </div>
                    <div class="balance-sheet-card-toggle-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9L10 13L14 9" stroke="#4B5563" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <div class="balance-sheet-card-body">
                    <div class="balance-sheet-card-detail-row">
                        <span class="balance-sheet-card-detail-label">Credit:</span>
                        <span class="balance-sheet-card-detail-value balance-sheet-credit">{{number_format((float)$creditAmount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <div class="balance-sheet-card-detail-row">
                        <span class="balance-sheet-card-detail-label">Debit:</span>
                        <span class="balance-sheet-card-detail-value balance-sheet-debit">{{number_format((float)$debitAmount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                    <div class="balance-sheet-card-detail-row">
                        <span class="balance-sheet-card-detail-label">Balance:</span>
                        <span class="balance-sheet-card-detail-value balance-sheet-balance {{ $balanceAmount >= 0 ? 'positive' : 'negative' }}">{{number_format((float)$balanceAmount, $general_setting->decimal, '.', '')}}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Mobile Total Summary -->
        <div class="balance-sheet-total-mobile">
            <div class="balance-sheet-total-row">
                <span class="balance-sheet-total-label">Total Credit:</span>
                <span class="balance-sheet-total-value balance-sheet-credit">{{number_format((float)array_sum($credit), $general_setting->decimal, '.', '')}}</span>
            </div>
            <div class="balance-sheet-total-row">
                <span class="balance-sheet-total-label">Total Debit:</span>
                <span class="balance-sheet-total-value balance-sheet-debit">{{number_format((float)(array_sum($debit) * -1), $general_setting->decimal, '.', '')}}</span>
            </div>
            <div class="balance-sheet-total-row">
                <span class="balance-sheet-total-label">Total Balance:</span>
                <span class="balance-sheet-total-value balance-sheet-balance {{ (array_sum($credit) - array_sum($debit)) >= 0 ? 'positive' : 'negative' }}">{{number_format((float)(array_sum($credit) - array_sum($debit)), $general_setting->decimal, '.', '')}}</span>
            </div>
        </div>

        <div class="table-responsive">
            <table id="account-table" class="table account-list modern-table" style="width: 100%">
                <thead>
                    <tr>
                        <th class="not-exported"></th>
                        <th>{{__('db.name')}}</th>
                        <th>{{__('db.Account No')}}</th>
                        <th>{{__('db.Credit')}}</th>
                        <th>{{__('db.Debit')}}</th>
                        <th>{{__('db.Balance')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lims_account_list as $key=>$account)
                    <tr>
                        <td>{{$key}}</td>
                        <td>{{$account->name}}</td>
                        <td>{{$account->account_no}}</td>
                        <td class="balance-sheet-credit">{{number_format((float)$credit[$key], $general_setting->decimal, '.', '')}}</td>
                        <td class="balance-sheet-debit">{{number_format((float)($debit[$key] * -1), $general_setting->decimal, '.', '')}}</td>
                        <td class="balance-sheet-balance {{ ($credit[$key] - $debit[$key]) >= 0 ? 'positive' : 'negative' }}">{{number_format((float)($credit[$key] - $debit[$key]), $general_setting->decimal, '.', '')}}</td>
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
                </tfoot>
            </table>
        </div>
    </div>
</section>


@endsection
@push('scripts')
<script type="text/javascript">
    // Mobile Card Toggle Function
    function toggleBalanceSheetCard(headerElement) {
        const card = headerElement.closest('.balance-sheet-card-mobile');
        card.classList.toggle('expanded');
    }

    $(document).ready(function() {
        // --- DROPDOWN HANDLERS ---
        
        // Show Row Dropdown Toggle
        $('#balance-sheet-show-row-btn').on('click', function(e) {
            e.stopPropagation();
            $('#balance-sheet-show-row-dropdown').toggleClass('show');
            $('#balance-sheet-export-dropdown').removeClass('show');
        });

        // Export Dropdown Toggle
        $('#balance-sheet-export-btn').on('click', function(e) {
            e.stopPropagation();
            $('#balance-sheet-export-dropdown').toggleClass('show');
            $('#balance-sheet-show-row-dropdown').removeClass('show');
        });

        // Close dropdowns when clicking outside
        $(document).on('click', function() {
            $('#balance-sheet-show-row-dropdown').removeClass('show');
            $('#balance-sheet-export-dropdown').removeClass('show');
        });

        // Prevent dropdown from closing when clicking inside
        $('.balance-sheet-show-row-dropdown, .balance-sheet-export-dropdown').on('click', function(e) {
            e.stopPropagation();
        });

        // --- FILTER & COLUMN VISIBILITY ---

        $('.balance-sheet-show-row-option').on('click', function() {
            var option = $(this);
            var column = option.data('column');
            var table = $('#account-table').DataTable();
            
            option.toggleClass('unchecked');
            
            var columnMap = {
                'name': 1,
                'account_no': 2,
                'credit': 3,
                'debit': 4,
                'balance': 5
            };
            
            if (column === 'all') {
                var show = !option.hasClass('unchecked');
                if (show) {
                    $('.balance-sheet-show-row-option').removeClass('unchecked');
                } else {
                    $('.balance-sheet-show-row-option').addClass('unchecked');
                }
                table.columns(':gt(0)').visible(show);
            } else {
                var columnIndex = columnMap[column];
                if (columnIndex !== undefined) {
                    var show = !option.hasClass('unchecked');
                    table.column(columnIndex).visible(show);
                    
                    // Update "Show all" state based on other options
                    var allChecked = $('.balance-sheet-show-row-option[data-column!="all"]:not(.unchecked)').length === Object.keys(columnMap).length;
                    if (allChecked) {
                        $('.balance-sheet-show-row-option[data-column="all"]').removeClass('unchecked');
                    } else {
                        $('.balance-sheet-show-row-option[data-column="all"]').addClass('unchecked');
                    }
                }
            }
        });

        // --- EXPORT HANDLERS ---

        $('.balance-sheet-export-option').on('click', function() {
            var exportType = $(this).data('export');
            var table = $('#account-table').DataTable();
            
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
            
            $('#balance-sheet-export-dropdown').removeClass('show');
        });

        // --- SEARCH HANDLER ---

        $('.balance-sheet-nav-search-input').on('keyup', function() {
            $('#account-table').DataTable().search($(this).val()).draw();
        });
    });

    $("ul#account").siblings('a').attr('aria-expanded','true');
    $("ul#account").addClass("show");
    $("ul#account #balance-sheet-menu").addClass("active");

    var table = $('#account-table').DataTable( {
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
                'targets': 0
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
        dom: 'rtip', // Hide default DataTables search and buttons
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
        }
    } );

    function datatable_sum(dt_selector, is_calling_first) {
        if (dt_selector.rows( '.selected' ).any() && is_calling_first) {
            var rows = dt_selector.rows( '.selected' ).indexes();
            $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( rows, 3, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( rows, 4, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( rows, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
        else {
            $( dt_selector.column( 3 ).footer() ).html(dt_selector.cells( null, 3, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 4 ).footer() ).html(dt_selector.cells( null, 4, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
            $( dt_selector.column( 5 ).footer() ).html(dt_selector.cells( null, 5, { page: 'current' } ).data().sum().toFixed({{$general_setting->decimal}}));
        }
    }

</script>
@endpush
