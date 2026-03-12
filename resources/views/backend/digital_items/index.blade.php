@extends('backend.layout.main')

@section('title', 'Digital Items')

@push('css')
<style>
/* Clean Background */
body {
    background: #fff !important;
}

.page {
    background: #fff !important;
}

#content {
    background: #fff !important;
}

/* Remove default card styling */
.card {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

.card-body {
    background: #fff !important;
}

/* Figma-style Header */
.figma-header-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 20px;
    background: #fff;
    border-bottom: 1px solid #e8e8e9;
}

.figma-header-left {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.figma-header-title {
    font-size: 28px;
    font-weight: 500;
    line-height: 1.2;
    color: #000;
    margin: 0;
    letter-spacing: -0.56px;
}

.figma-header-subtitle {
    font-size: 16px;
    font-weight: 500;
    line-height: normal;
    color: #707070;
    margin: 0;
    letter-spacing: -0.16px;
}

.figma-wallet-balance {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    padding: 16px;
    border: 1px solid #efefef;
    border-radius: 8px;
    background: #fff;
}

.figma-wallet-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.figma-wallet-label {
    font-size: 12px;
    font-weight: 500;
    line-height: 1.5;
    color: #707070;
    letter-spacing: -0.12px;
}

.figma-wallet-amount {
    font-size: 20px;
    font-weight: 500;
    line-height: 1.2;
    color: #030712;
    letter-spacing: -0.4px;
}

.figma-manage-btn {
    background: #fff;
    border: 1px solid #e8e8e9;
    border-radius: 9px;
    padding: 5px;
    font-size: 8px;
    font-weight: 500;
    color: #030712;
    letter-spacing: -0.08px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: inset 0px 1px 0.333px 0px rgba(255,255,255,0.3);
}

.figma-manage-btn:hover {
    background: #f8f9fa;
    border-color: #d1d5db;
}

/* Figma Filter Bar */
.figma-filter-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 20px;
    border-bottom: 1px solid #e8e8e9;
    margin-bottom: 20px;
}

/* Figma-style Tabs */
.figma-tab-container {
    background: #f3f4f6;
    border-radius: 8px;
    padding: 4px;
    display: inline-flex;
    gap: 4px;
    align-items: center;
}

.figma-tab-item {
    background: transparent;
    border: none;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 14px;
    font-weight: 400;
    color: #303030;
    text-decoration: none;
    transition: all 0.2s ease;
    opacity: 0.8;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.figma-tab-item:hover {
    text-decoration: none;
    opacity: 1;
}

.figma-tab-item.active {
    background: #fff;
    border: 1px solid #f3f4f6;
    color: #030712;
    opacity: 1;
    font-weight: 400;
}

/* Dark mode support */
.dark-mode .figma-header-container {
    background: #283046;
    border-bottom-color: #3b4253;
}

.dark-mode .figma-header-title {
    color: #fff;
}

.dark-mode .figma-header-subtitle {
    color: #9ca3af;
}

.dark-mode .figma-wallet-balance {
    background: #283046;
    border-color: #3b4253;
}

.dark-mode .figma-wallet-label {
    color: #9ca3af;
}

.dark-mode .figma-wallet-amount {
    color: #fff;
}

.dark-mode .figma-manage-btn {
    background: #283046;
    border-color: #3b4253;
    color: #fff;
}

.dark-mode .figma-manage-btn:hover {
    background: #1f2937;
}

.dark-mode .figma-tab-container {
    background: #1f2937;
}

.dark-mode .figma-tab-item {
    color: #d0d2d6;
}

.dark-mode .figma-tab-item.active {
    background: #283046;
    border-color: #3b4253;
    color: #fff;
}

/* Figma Search Form */
.figma-search-form {
    margin: 0;
}

.figma-search-group {
    display: flex;
    gap: 16px;
    align-items: center;
}

.figma-search-input {
    position: relative;
    width: 320px;
}

.figma-search-input input {
    width: 100%;
    height: 40px;
    padding: 8px 12px 8px 36px;
    border: 1px solid #e8e8e9;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 400;
    color: #030712;
    background: #fff;
    transition: all 0.2s ease;
}

.figma-search-input input::placeholder {
    color: #6a7282;
    font-size: 16px;
}

.figma-search-input input:focus {
    outline: none;
    border-color: #2d71f8;
    box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
}

.figma-search-input .search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 16px;
    height: 16px;
    opacity: 0.6;
}

.figma-country-select {
    position: relative;
    width: 240px;
}

.figma-country-select select {
    width: 100% !important;
    height: 40px !important;
    padding-left: 44px !important;
    padding-right: 40px !important;
    padding-top: 8px !important;
    padding-bottom: 8px !important;
    border: 1px solid #e8e8e9 !important;
    border-radius: 10px !important;
    font-size: 14px !important;
    font-weight: 400 !important;
    color: #030712 !important;
    background: #fff !important;
    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    text-indent: 0 !important;
    margin: 0 !important;
    background-image: none !important;
}

.figma-country-select select:focus {
    outline: none;
    border-color: #2d71f8;
    box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
}

.figma-country-select .globe-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 16px;
    height: 16px;
    opacity: 0.6;
    pointer-events: none;
}

.figma-country-select .chevron-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 24px;
    height: 24px;
    color: #030712;
    pointer-events: none;
}

/* Remove default select arrow completely */
.figma-country-select select::-ms-expand {
    display: none !important;
}

.figma-country-select select::-webkit-appearance {
    -webkit-appearance: none !important;
    appearance: none !important;
}

/* Override Bootstrap selectpicker if present */
.figma-country-select .bootstrap-select .dropdown-toggle {
    padding-left: 40px !important;
    padding-right: 40px !important;
}

.figma-country-select .bootstrap-select .filter-option {
    padding-left: 0 !important;
    margin-left: 0 !important;
}

/* Dark mode search/filter */
.dark-mode .figma-search-input input,
.dark-mode .figma-country-select select {
    background: #283046;
    border-color: #3b4253;
    color: #fff;
}

.dark-mode .figma-search-input input::placeholder {
    color: #9ca3af;
}

.dark-mode .figma-search-input .search-icon,
.dark-mode .figma-country-select .globe-icon {
    opacity: 0.5;
    filter: brightness(0) invert(1);
}

.dark-mode .figma-country-select .chevron-icon {
    color: #fff;
}

.dark-mode .figma-filter-bar {
    border-bottom-color: #3b4253;
}

/* Figma Gift Cards Grid */
.figma-gift-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(174px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.figma-gift-card-item {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.figma-gift-card-item:hover {
    transform: translateY(-2px);
}

.figma-gift-card-image-container {
    width: 100%;
    aspect-ratio: 174.67 / 174.67;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 16px;
}

.figma-gift-card-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.figma-gift-card-placeholder {
    width: 100%;
    height: 100%;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    font-size: 48px;
}

.figma-gift-card-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 100%;
    text-align: center;
}

.figma-gift-card-name {
    font-size: 18px;
    font-weight: 500;
    line-height: 21.60px;
    color: #030712;
    margin: 0;
    word-wrap: break-word;
    letter-spacing: -0.36px;
}

.figma-gift-card-region {
    font-size: 12px;
    font-weight: 500;
    color: #6a7282;
    margin: 0;
    word-wrap: break-word;
    letter-spacing: -0.12px;
}

/* Gift Card Modal Styles */
.figma-giftcard-info-section {
    display: flex;
    gap: 24px;
    align-items: flex-start;
    padding: 12px 24px 24px 24px;
    border-bottom: 1px solid #efefef;
    box-sizing: border-box;
    min-width: 0;
}

.figma-giftcard-image-wrapper {
    flex-shrink: 0;
    width: 174.67px;
    height: 174.67px;
    border-radius: 16px;
    overflow: hidden;
}

.figma-giftcard-modal-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.figma-giftcard-modal-placeholder {
    width: 100%;
    height: 100%;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    font-size: 64px;
    border-radius: 16px;
}

.figma-giftcard-form-fields {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 16px;
    min-width: 0;
    box-sizing: border-box;
}

.figma-giftcard-info-bullets {
    padding: 24px;
    border-bottom: 1px solid #efefef;
}

.figma-giftcard-info-bullets ul {
    list-style: disc;
    padding-left: 20px;
    margin: 0;
    font-size: 14px;
    color: #030712;
    line-height: 1.5;
}

.figma-giftcard-info-bullets li {
    margin-bottom: 8px;
}

.figma-giftcard-info-bullets li:last-child {
    margin-bottom: 0;
}

.figma-giftcard-region-highlight {
    font-weight: 700;
    color: #2d71f8;
}

.figma-giftcard-amount-section {
    padding: 20px;
    flex: 1;
    overflow-y: auto;
}

.figma-giftcard-section-title {
    font-size: 18px;
    font-weight: 500;
    line-height: 21.60px;
    color: #030712;
    margin: 0 0 20px 0;
    letter-spacing: -0.36px;
}

.figma-giftcard-denominations-grid {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.figma-giftcard-denominations-row {
    display: flex;
    gap: 12px;
}

.figma-giftcard-denomination-item {
    flex: 1;
    padding: 16px;
    background: #ffffff;
    border: 1px solid #efefef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    gap: 8px;
    align-items: flex-start;
    justify-content: center;
}

.figma-giftcard-denomination-item:hover {
    border-color: #2d71f8;
    background: #f8f9ff;
}

.figma-giftcard-denomination-item.selected {
    background: #dbe8fe;
    border: 1px solid #2d71f8;
    outline: 1px solid #2d71f8;
    outline-offset: -1px;
}

.figma-giftcard-denomination-label {
    font-size: 14px;
    font-weight: 500;
    line-height: 21px;
    color: #6a7282;
    margin: 0;
}

.figma-giftcard-denomination-item.selected .figma-giftcard-denomination-label {
    color: #5e9efc;
}

.figma-giftcard-denomination-price {
    font-size: 24px;
    font-weight: 600;
    line-height: 28.80px;
    color: #030712;
    margin: 0;
}

.figma-giftcard-denomination-item.selected .figma-giftcard-denomination-price {
    color: #2d71f8;
}

/* Range slider and input styles */
.figma-giftcard-range-section {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-top: 12px;
}

.figma-giftcard-range-input-wrapper {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.figma-giftcard-range-input {
    width: 100%;
    height: 48px;
    padding: 8px 12px;
    border: 1px solid #e8e8e9;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 400;
    color: #030712;
    background: #fff;
    transition: all 0.2s ease;
}

.figma-giftcard-range-input:focus {
    outline: none;
    border-color: #2d71f8;
    box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
}

.figma-giftcard-range-hint {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #6a7282;
}

.figma-giftcard-range-slider {
    width: 100%;
    height: 6px;
    border-radius: 3px;
    background: #e8e8e9;
    outline: none;
    -webkit-appearance: none;
    appearance: none;
}

.figma-giftcard-range-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #2d71f8;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.figma-giftcard-range-slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #2d71f8;
    cursor: pointer;
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

/* Figma Topups Grid */
.figma-topups-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(174px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.figma-topup-card {
    background: #fff;
    border: 1px solid #efefef;
    border-radius: 8px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    gap: 4px;
    outline: 1px solid #efefef;
    outline-offset: -1px;
}

.figma-topup-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.figma-topup-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    width: 100%;
    gap: 4px;
}

.figma-topup-operator {
    font-size: 18px;
    font-weight: 500;
    line-height: 21.60px;
    color: #030712;
    margin: 0;
    width: 100%;
    word-wrap: break-word;
}

.figma-topup-country {
    font-size: 12px;
    font-weight: 500;
    color: #6a7282;
    margin: 0;
    width: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    word-wrap: break-word;
}

.figma-topup-price {
    font-size: 18px;
    font-weight: 600;
    line-height: 21.60px;
    color: #030712;
    margin: 0;
    width: 100%;
    word-wrap: break-word;
}

.figma-topup-btn-wrapper {
    padding-top: 16px;
    width: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: flex-start;
    gap: 10px;
    margin-top: auto;
}

.figma-topup-btn {
    width: 100%;
    height: 26.67px;
    padding: 0 13.33px;
    background: #fff;
    border: 0.67px solid #e5e7eb;
    border-radius: 6.67px;
    font-size: 14px;
    font-weight: 500;
    color: #030712;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: inset 0px 1.5px 0.5px rgba(255, 255, 255, 0.30);
    text-align: center;
}

.figma-topup-btn:hover {
    background: #f8f9fa;
    border-color: #d1d5db;
    color: #030712;
}

.figma-topup-btn:active {
    background: #f1f3f5;
}

/* Dark mode topups */
.dark-mode .figma-topup-card {
    background: #283046;
    border-color: #3b4253;
}

.dark-mode .figma-topup-operator,
.dark-mode .figma-topup-price {
    color: #fff;
}

.dark-mode .figma-topup-country {
    color: #9ca3af;
}

.dark-mode .figma-topup-btn {
    background: #283046;
    border-color: #3b4253;
    color: #fff;
}

.dark-mode .figma-topup-btn:hover {
    background: #1f2937;
    border-color: #4b5563;
}

/* Responsive */
@media (max-width: 768px) {
    .figma-header-container {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .figma-wallet-balance {
        width: 100%;
    }
    
    .figma-filter-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
    
    .figma-search-group {
        flex-direction: column;
        width: 100%;
    }
    
    .figma-search-input,
    .figma-country-select {
        width: 100%;
    }
    
    .figma-topups-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
    }
}

/* Figma Topup Modal - Right Side Slide-in */
.figma-topup-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(10, 10, 10, 0.2);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: flex-end;
    padding: 12px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.figma-topup-modal-overlay.show {
    display: flex;
    opacity: 1;
}

.figma-topup-modal {
    background: #fff;
    width: 519px;
    max-width: 100%;
    height: 100%;
    max-height: 100vh;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    transition: transform 0.3s ease;
    overflow: hidden;
    box-shadow: -4px 0 24px rgba(0,0,0,0.15);
    box-sizing: border-box;
}

.figma-topup-modal-overlay.show .figma-topup-modal {
    transform: translateX(0);
}

.figma-topup-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px;
    border-bottom: 1px solid #e8e8e9;
}

.figma-topup-modal-title {
    font-size: 18px;
    font-weight: 500;
    line-height: 1.2;
    color: #030712;
    margin: 0;
    letter-spacing: -0.36px;
}

.figma-topup-modal-close {
    width: 20px;
    height: 20px;
    border: none;
    background: transparent;
    cursor: pointer;
    color: #030712;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    transition: opacity 0.2s ease;
}

.figma-topup-modal-close:hover {
    opacity: 0.7;
}

.figma-topup-modal-body {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 12px 24px 24px 24px;
    display: flex;
    flex-direction: column;
    gap: 24px;
    box-sizing: border-box;
    min-width: 0;
    position: relative;
}

/* Loading Overlay */
.figma-topup-loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.95);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10;
    border-radius: 0 0 12px 12px;
}

.figma-topup-loading-overlay.show {
    display: flex;
}

.figma-topup-loading-spinner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
}

.figma-topup-loading-text {
    font-size: 14px;
    color: #6a7282;
    margin: 0;
    font-weight: 500;
}

.spinner-border {
    width: 48px;
    height: 48px;
    border-width: 4px;
}

/* Fixed Amount Display */
.figma-topup-fixed-amount {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.figma-topup-fixed-amount-container {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
}

.figma-topup-fixed-icon {
    font-size: 20px;
    color: #6a7282;
    flex-shrink: 0;
}

.figma-topup-fixed-amount-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
}

.figma-topup-fixed-label {
    font-size: 12px;
    color: #6a7282;
    font-weight: 500;
    letter-spacing: -0.12px;
}

.figma-topup-fixed-value {
    font-size: 20px;
    color: #030712;
    font-weight: 600;
    letter-spacing: -0.4px;
}

.figma-topup-amount-input-wrapper {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.figma-topup-info-card {
    background: #f5f5f5;
    border: 1px solid #efefef;
    border-radius: 8px;
    padding: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 4px;
}

.figma-topup-info-left {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
}

.figma-topup-info-operator {
    font-size: 18px;
    font-weight: 500;
    line-height: 1.2;
    color: #030712;
    margin: 0;
    letter-spacing: -0.36px;
}

.figma-topup-info-country {
    font-size: 12px;
    font-weight: 500;
    line-height: 1.2;
    color: #6a7282;
    margin: 0;
    letter-spacing: -0.12px;
}

.figma-topup-info-price {
    font-size: 18px;
    font-weight: 600;
    line-height: 1.2;
    color: #030712;
    margin: 0;
    letter-spacing: -0.36px;
}

.figma-topup-input-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: 20px;
}

.figma-topup-label {
    font-size: 14px;
    font-weight: 500;
    line-height: 1.2;
    color: #030712;
    letter-spacing: -0.14px;
}

.figma-topup-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #fff;
    border: 1px solid #e8e8e9;
    border-radius: 10px;
    height: 48px;
    padding: 8px 12px;
    box-sizing: border-box;
    min-width: 0;
}

.figma-topup-input-icon {
    width: 16.667px;
    height: 16.667px;
    color: #6a7282;
    flex-shrink: 0;
}

.figma-topup-input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 16px;
    font-weight: 400;
    color: #030712;
    background: transparent;
    padding: 0;
    min-width: 0;
    width: 100%;
    box-sizing: border-box;
}

.figma-topup-input::placeholder {
    color: #6a7282;
    font-size: 16px;
}

.figma-topup-input:focus {
    outline: none;
}

.figma-topup-input-wrapper:focus-within {
    border-color: #2d71f8;
    box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
}

.figma-topup-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.5;
    color: #4a5565;
    letter-spacing: -0.14px;
}

.figma-topup-hint i {
    font-size: 10.667px;
    color: #4a5565;
}

.figma-topup-modal-footer {
    border-top: 1px solid #e8e8e9;
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.figma-topup-wallet-balance {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.figma-topup-wallet-label {
    font-size: 12px;
    font-weight: 500;
    line-height: 1.5;
    color: #707070;
    letter-spacing: -0.12px;
}

.figma-topup-wallet-amount {
    font-size: 16px;
    font-weight: 500;
    line-height: 1.2;
    color: #030712;
    letter-spacing: -0.32px;
}

.figma-topup-submit-btn {
    width: 100%;
    height: 48px;
    padding-left: 24px;
    padding-right: 24px;
    background: #d1d5dc;
    border: none;
    border-radius: 12px;
    border-top: 1px rgba(255, 255, 255, 0.30) solid;
    font-size: 16px;
    font-weight: 500;
    color: #fff;
    cursor: not-allowed;
    transition: all 0.2s ease;
    box-shadow: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.figma-topup-submit-btn.enabled {
    background: #2D71F8;
    box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);
    cursor: pointer;
}

.figma-topup-submit-btn.enabled:hover {
    background: #2563eb;
}

.figma-topup-submit-btn:disabled {
    opacity: 1;
    cursor: not-allowed;
}

/* Dark mode modal */
.dark-mode .figma-topup-modal {
    background: #283046;
}

.dark-mode .figma-topup-modal-header {
    border-bottom-color: #3b4253;
}

.dark-mode .figma-topup-modal-title,
.dark-mode .figma-topup-modal-close {
    color: #fff;
}

.dark-mode .figma-topup-info-card {
    background: #1f2937;
    border-color: #3b4253;
}

.dark-mode .figma-topup-info-operator,
.dark-mode .figma-topup-info-price {
    color: #fff;
}

.dark-mode .figma-topup-info-country {
    color: #9ca3af;
}

.dark-mode .figma-topup-delivered-amount {
    color: #9ca3af;
}

.dark-mode .figma-topup-delivered-amount span {
    color: #9ca3af;
}

.dark-mode .figma-topup-label {
    color: #fff;
}

.dark-mode .figma-topup-input-wrapper {
    background: #283046;
    border-color: #3b4253;
}

.dark-mode .figma-topup-input {
    color: #fff;
}

.dark-mode .figma-topup-input::placeholder {
    color: #9ca3af;
}

.dark-mode .figma-topup-loading-overlay {
    background: rgba(40, 48, 70, 0.95);
}

.dark-mode .figma-topup-loading-text {
    color: #9ca3af;
}

.dark-mode .figma-topup-fixed-amount-container {
    background: #1f2937;
    border-color: #3b4253;
}

.dark-mode .figma-topup-fixed-label {
    color: #9ca3af;
}

.dark-mode .figma-topup-fixed-value {
    color: #fff;
}

.dark-mode .figma-topup-fixed-icon {
    color: #9ca3af;
}

.dark-mode .figma-topup-input-icon {
    color: #9ca3af;
}

.dark-mode .figma-topup-hint {
    color: #9ca3af;
}

.dark-mode .figma-topup-modal-footer {
    border-top-color: #3b4253;
}

.dark-mode .figma-topup-wallet-label {
    color: #9ca3af;
}

.dark-mode .figma-topup-wallet-amount {
    color: #fff;
}

@media (max-width: 768px) {
    .figma-topup-modal {
        width: 100%;
        border-radius: 16px 16px 0 0;
        max-width: 100vw;
        overflow-x: hidden;
    }
    
    .figma-topup-modal-overlay {
        padding: 0;
    }
    
    .figma-topup-modal-header {
        padding: 16px;
        flex-wrap: wrap;
        min-width: 0;
    }
    
    .figma-topup-modal-title {
        font-size: 16px;
        flex: 1;
        min-width: 0;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .figma-topup-modal-body {
        padding: 12px 16px 16px 16px;
        overflow-y: auto;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
        min-width: 0;
        max-width: 100%;
        position: relative;
    }

    .figma-topup-loading-overlay {
        border-radius: 0;
    }

    .figma-topup-loading-text {
        font-size: 12px;
    }

    .spinner-border {
        width: 40px;
        height: 40px;
        border-width: 3px;
    }

    .figma-topup-fixed-amount-container {
        padding: 12px;
    }

    .figma-topup-fixed-icon {
        font-size: 18px;
    }

    .figma-topup-fixed-value {
        font-size: 18px;
    }
    
    .figma-topup-modal-footer {
        padding: 16px;
        min-width: 0;
    }
    
    /* Gift Card Info Section - Mobile */
    .figma-giftcard-info-section {
        flex-direction: column;
        gap: 16px;
        padding: 12px 16px 16px 16px;
        min-width: 0;
        max-width: 100%;
    }
    
    .figma-giftcard-image-wrapper {
        width: 100%;
        max-width: 200px;
        height: auto;
        aspect-ratio: 1/1;
        margin: 0 auto;
    }
    
    .figma-giftcard-form-fields {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }
    
    .figma-topup-input-wrapper {
        min-width: 0;
        max-width: 100%;
        width: 100%;
    }
    
    .figma-topup-input {
        min-width: 0;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    
    .figma-topup-input::placeholder {
        font-size: 14px;
    }
    
    /* Gift Card Info Bullets - Mobile */
    .figma-giftcard-info-bullets {
        padding: 16px;
        min-width: 0;
        max-width: 100%;
    }
    
    .figma-giftcard-info-bullets ul {
        font-size: 13px;
        padding-left: 18px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .figma-giftcard-info-bullets li {
        word-wrap: break-word;
        overflow-wrap: break-word;
        margin-bottom: 6px;
    }
    
    .figma-giftcard-region-highlight {
        word-wrap: break-word;
        overflow-wrap: break-word;
        display: inline-block;
    }
    
    /* Gift Card Amount Section - Mobile */
    .figma-giftcard-amount-section {
        padding: 16px;
        min-width: 0;
        max-width: 100%;
    }
    
    .figma-giftcard-section-title {
        font-size: 16px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .figma-giftcard-denominations-row {
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .figma-giftcard-denomination-item {
        min-width: 0;
        flex: 1 1 calc(50% - 4px);
        padding: 12px;
        box-sizing: border-box;
    }
    
    .figma-giftcard-denomination-label {
        font-size: 12px;
        word-wrap: break-word;
        overflow-wrap: break-word;
        line-height: 1.4;
    }
    
    .figma-giftcard-denomination-price {
        font-size: 20px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    /* Range Input - Mobile */
    .figma-giftcard-range-section {
        min-width: 0;
        max-width: 100%;
    }
    
    .figma-giftcard-range-input {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        font-size: 16px;
    }
    
    .figma-giftcard-range-hint {
        font-size: 11px;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .figma-giftcard-range-slider {
        width: 100%;
        max-width: 100%;
    }
    
    /* Topup Info Card - Mobile */
    .figma-topup-info-card {
        flex-wrap: wrap;
        padding: 12px;
        min-width: 0;
        max-width: 100%;
    }
    
    .figma-topup-info-left {
        min-width: 0;
        flex: 1 1 100%;
        margin-bottom: 8px;
    }
    
    .figma-topup-info-operator {
        font-size: 16px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .figma-topup-info-country {
        font-size: 11px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .figma-topup-info-price {
        font-size: 16px;
        word-wrap: break-word;
        overflow-wrap: break-word;
        flex: 0 0 auto;
    }
    
    /* Topup Input Group - Mobile */
    .figma-topup-input-group {
        min-width: 0;
        max-width: 100%;
    }
    
    .figma-topup-label {
        font-size: 13px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    .figma-topup-hint {
        font-size: 12px;
        word-wrap: break-word;
        overflow-wrap: break-word;
        flex-wrap: wrap;
    }
    
    /* Wallet Balance - Mobile */
    .figma-topup-wallet-balance {
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .figma-topup-wallet-label {
        font-size: 11px;
    }
    
    .figma-topup-wallet-amount {
        font-size: 14px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    
    /* Submit Button - Mobile */
    .figma-topup-submit-btn {
        font-size: 15px;
        padding: 0 16px;
    }
    
    /* Alert - Mobile */
    .alert {
        font-size: 13px;
        word-wrap: break-word;
        overflow-wrap: break-word;
        padding: 12px;
    }
}

/* Customer Modal Modern UI - Matching Category Modal */
#addRecipientCustomer .modal-dialog {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: calc(100% - 1rem);
    margin: 0.5rem auto;
}

#addRecipientCustomer .modal-content {
    display: flex;
    width: fit-content;
    flex-direction: column;
    align-items: flex-start;
    flex-shrink: 0;
    border-radius: 12px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
}

#addRecipientCustomer {
    z-index: 12000 !important;
}

#addRecipientCustomer .modal-dialog {
    z-index: 12001 !important;
}

#addRecipientCustomer .modal-backdrop {
    z-index: 11999 !important;
}

#addRecipientCustomer.show {
    z-index: 12000 !important;
}

#addRecipientCustomer.show .modal-backdrop {
    z-index: 11999 !important;
}

#addRecipientCustomer .modal-header {
    display: flex;
    padding: 24px;
    justify-content: space-between;
    align-items: center;
    align-self: stretch;
    border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
}

#addRecipientCustomer .modal-title {
    color: var(--Greyscale-900, #030712);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 18px;
    font-style: normal;
    font-weight: 500;
    line-height: 120%;
    letter-spacing: -0.36px;
    margin: 0;
}

#addRecipientCustomer .close {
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
}

#addRecipientCustomer .close:hover {
    opacity: 0.7;
}

#addRecipientCustomer .close svg {
    width: 20px;
    height: 20px;
}

#addRecipientCustomer .modal-body {
    padding: 24px;
    width: 100%;
}

#addRecipientCustomer .edit-modal-form-row {
    display: flex;
    gap: 24px;
    align-items: flex-start;
    margin-bottom: 24px;
    width: 100%;
}

#addRecipientCustomer .edit-modal-form-row:last-of-type {
    margin-bottom: 0;
}

#addRecipientCustomer .edit-modal-form-row .form-group {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
    flex: 1 0 0;
    margin-bottom: 0;
}

#addRecipientCustomer .category-modal-label {
    display: flex;
    height: 21px;
    flex-direction: column;
    justify-content: center;
    align-self: stretch;
    color: var(--Greyscale-900, #030712);
    font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 14px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.14px;
}

#addRecipientCustomer .category-modal-input {
    display: flex;
    height: 48px;
    padding: 8px 12px;
    align-items: center;
    gap: 12px;
    align-self: stretch;
    border-radius: 10px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    color: var(--Greyscale-900, #030712);
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 16px;
    font-style: normal;
    font-weight: 400;
    line-height: normal;
    letter-spacing: -0.16px;
    width: 100%;
}

#addRecipientCustomer .category-modal-input:focus {
    outline: none;
    border-color: var(--Greyscale-200, #D1D5DB);
    box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
}

#addRecipientCustomer .category-modal-select {
    display: flex;
    height: 48px;
    padding: 8px 12px;
    align-items: center;
    gap: 12px;
    align-self: stretch;
    border-radius: 10px;
    border: 1px solid var(--Greyscale-100, #E5E7EB);
    background: var(--Greyscale-0, #FFF);
    box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
}

#addRecipientCustomer .category-submit-btn-container {
    display: flex;
    padding: 24px 0 0 0;
    align-items: flex-start;
    gap: 16px;
    align-self: stretch;
}

#addRecipientCustomer .category-submit-btn {
    display: flex;
    height: 48px;
    padding: 0 24px;
    justify-content: center;
    align-items: center;
    gap: 8px;
    flex: 1 0 0;
    border-radius: 12px;
    border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
    background: var(--Primary-500---Base, #2D71F8);
    box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05);
    color: var(--Greyscale-0, #FFF);
    text-align: center;
    font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 16px;
    font-style: normal;
    font-weight: 500;
    line-height: normal;
    letter-spacing: -0.16px;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

#addRecipientCustomer .category-submit-btn:hover {
    background: #1e5fd8;
    box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
}

#addRecipientCustomer .category-submit-btn:active {
    background: #1a5bc4;
    box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
}

#addRecipientCustomer .category-submit-btn:focus {
    outline: none;
    box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
}

/* Autocomplete styling - Clean white design matching modal */
.ui-autocomplete {
    background: #FFFFFF !important;
    background-color: #FFFFFF !important;
    border: 1px solid #E5E7EB !important;
    border-radius: 12px !important;
    box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20) !important;
    max-height: 300px;
    overflow-y: auto;
    overflow-x: hidden;
    z-index: 99999 !important;
    padding: 8px !important;
    margin-top: 4px;
    width: auto !important;
    min-width: 200px;
    max-width: 400px;
}

/* Override any dark theme styles */
.ui-autocomplete * {
    color: #030712 !important;
}

.ui-autocomplete .ui-menu-item-wrapper * {
    color: #030712 !important;
}

/* POS Form Input Wrapper Styles */
.pos-form-input-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    position: relative;
}

.pos-form-input {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #fff;
    border: 1px solid #e8e8e9;
    border-radius: 10px;
    height: 48px;
    padding: 8px 12px;
    box-sizing: border-box;
    min-width: 0;
    transition: all 0.2s ease;
}

.pos-form-input:focus-within {
    border-color: #2d71f8;
    box-shadow: 0 0 0 3px rgba(45, 113, 248, 0.1);
}

.pos-form-input svg {
    flex-shrink: 0;
    width: 20px;
    height: 20px;
}

.pos-form-input input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 16px;
    font-weight: 400;
    color: #030712;
    background: transparent;
    padding: 0;
    min-width: 0;
    width: 100%;
    box-sizing: border-box;
}

.pos-form-input input::placeholder {
    color: #6a7282;
    font-size: 16px;
}

.pos-form-add-btn {
    width: 48px;
    height: 48px;
    padding: 0;
    background: #fff;
    border: 1px solid #e8e8e9;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: inset 0px 1px 0.333px 0px rgba(255,255,255,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.pos-form-add-btn:hover {
    background: #f8f9fa;
    border-color: #d1d5db;
}

.pos-form-add-btn svg {
    width: 20px;
    height: 20px;
}

/* Hide browser autocomplete dropdown - Safari specific */
input#giftcard-recipient-name::-webkit-contacts-auto-fill-button,
input#giftcard-recipient-name::-webkit-credentials-auto-fill-button {
    visibility: hidden !important;
    display: none !important;
    pointer-events: none !important;
    height: 0 !important;
    width: 0 !important;
    margin: 0 !important;
    opacity: 0 !important;
}

/* Prevent Safari autocomplete dropdown from appearing */
input#giftcard-recipient-name::-webkit-autofill-preview {
    display: none !important;
    visibility: hidden !important;
}

/* Hide Safari's autocomplete suggestions */
input#giftcard-recipient-name::-webkit-list-button {
    display: none !important;
}

/* Prevent browser autocomplete styling */
input#giftcard-recipient-name:-webkit-autofill,
input#giftcard-recipient-name:-webkit-autofill:hover,
input#giftcard-recipient-name:-webkit-autofill:focus,
input#giftcard-recipient-name:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px white inset !important;
    box-shadow: 0 0 0 30px white inset !important;
    -webkit-text-fill-color: #030712 !important;
    background-color: #FFFFFF !important;
}

/* Additional Safari autocomplete prevention */
input#giftcard-recipient-name[autocomplete="off"],
input#giftcard-recipient-name[autocomplete="new-password"] {
    -webkit-appearance: none !important;
}

/* Recipient Search Results Styling - Similar to Product Search */
.recipient-search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #FFFFFF;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    margin-top: 4px;
    max-height: 400px;
    overflow-y: auto;
    z-index: 10001 !important;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    display: none;
}

.recipient-search-results.show {
    display: block;
}

.recipient-search-item {
    padding: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    border-bottom: 1px solid #F3F4F6;
}

.recipient-search-item:last-child {
    border-bottom: none;
}

.recipient-search-item:hover {
    background: #F9FAFB;
}

.recipient-search-item.no-customers {
    cursor: default;
    padding: 16px;
    text-align: center;
    color: #6B7280;
    font-size: 14px;
    pointer-events: none;
}

.recipient-search-item.no-customers:hover {
    background: #FFFFFF;
}

.recipient-item-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
    flex: 1;
}

.recipient-item-name {
    font-size: 14px;
    font-weight: 500;
    color: #030712;
    line-height: 1.4;
}

.recipient-item-phone {
    font-size: 12px;
    color: #6A7282;
    line-height: 1.3;
}

.recipient-item-email {
    font-size: 12px;
    color: #6A7282;
    line-height: 1.3;
}

/* Mobile View Styles - Navbar */
@media (max-width: 768px) {
    /* Main Navbar - Mobile Fixes - Single Row */
    header.container-fluid {
        height: 56px;
        min-height: 56px;
        padding: 8px 12px;
        flex-wrap: nowrap;
        overflow: hidden;
    }
    
    nav.navbar {
        width: 100%;
        flex-wrap: nowrap;
        gap: 6px;
        align-items: center;
        overflow: hidden;
    }
    
    nav.navbar > .d-flex {
        flex: 0 0 auto;
        min-width: 0;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    
    nav.navbar > .d-flex .menu-btn {
        flex-shrink: 0;
        width: 28px;
        height: 28px;
        padding: 0;
    }
    
    nav.navbar > .d-flex .menu-btn i {
        font-size: 14px;
    }
    
    /* Mobile Logo - appears beside hamburger */
    nav.navbar > .d-flex .navbar-logo-mobile {
        display: block !important;
        flex-shrink: 0;
        height: 32px;
        width: auto;
        max-width: 100px;
        margin-left: 0;
        text-decoration: none;
    }
    
    nav.navbar > .d-flex .navbar-logo-mobile img {
        height: 100%;
        width: auto;
        max-height: 32px;
        object-fit: contain;
        display: block;
    }
    
    nav.navbar > .d-flex .navbar-logo-mobile span {
        display: block;
        line-height: 32px;
    }
    
    nav.navbar > .d-flex .ml-3 {
        display: none !important;
    }
    
    nav.navbar .nav-menu {
        flex: 0 0 auto;
        width: auto;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 0;
        flex-wrap: nowrap;
        margin-left: auto;
        overflow: visible;
    }
    
    nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) {
        width: 28px;
        height: 28px;
        flex-shrink: 0;
        padding: 0;
    }
    
    nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) i {
        font-size: 13px;
    }
    
    nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) svg {
        width: 14px;
        height: 14px;
    }
    
    nav.navbar .nav-menu .btn-pos {
        height: 28px;
        padding: 0 8px;
        font-size: 11px;
        flex-shrink: 0;
    }
    
    nav.navbar .nav-menu .btn-pos span {
        display: none;
    }
    
    nav.navbar .nav-menu .btn-pos svg {
        width: 14px;
        height: 14px;
    }
    
    nav.navbar .nav-menu .dropdown > a {
        height: 28px;
        padding: 0 8px;
        font-size: 11px;
        flex-shrink: 0;
        white-space: nowrap;
    }
    
    nav.navbar .nav-menu .dropdown > a svg {
        width: 12px;
        height: 12px;
        margin-left: 2px;
    }
    
    nav.navbar .nav-menu .nav-item.dropdown > a {
        padding: 0 6px;
        font-size: 11px;
        height: 28px;
        flex-shrink: 0;
        white-space: nowrap;
    }
    
    nav.navbar .nav-menu .nav-item.dropdown > a i {
        font-size: 12px;
        margin-right: 4px;
    }
    
    nav.navbar .nav-menu .nav-item.dropdown > a span {
        display: none;
    }
    
    nav.navbar .nav-menu .nav-item.dropdown > a .fa-angle-down {
        font-size: 10px;
        margin-left: 2px;
    }
    
    /* Hide "Add New" dropdown on mobile - it's a div.dropdown, not nav-item */
    nav.navbar .nav-menu > .dropdown {
        display: none !important;
    }
    
    /* Hide user profile dropdown on mobile - it's the last nav-item.dropdown */
    nav.navbar .nav-menu .nav-item.dropdown:last-child {
        display: none !important;
    }
    
    nav.navbar .dropdown-menu {
        position: absolute;
        right: 0;
        left: auto;
        margin-top: 8px;
        min-width: 180px;
        z-index: 1000;
    }
    
    /* Breadcrumb Section - Mobile */
    .breadcrumb-section {
        padding: 8px 16px !important;
        font-size: 11px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        position: relative !important;
        z-index: 1 !important;
        width: 100% !important;
    }
    
    /* Ensure navbar doesn't overlap with breadcrumb */
    .page {
        padding-top: 0;
    }
    
    section {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    
    header.container-fluid {
        position: relative;
        z-index: 100;
    }
    
    /* Prevent any overflow issues */
    nav.navbar * {
        box-sizing: border-box;
    }
    
    /* Ensure all navbar content fits in one row */
    @media (max-width: 480px) {
        nav.navbar > .d-flex .ml-3 {
            max-width: 60px;
            font-size: 11px;
        }
        
        nav.navbar .nav-menu {
            gap: 3px;
        }
        
        nav.navbar .nav-menu .nav-item > a:not(.btn-pos):not(.dropdown-item) {
            width: 26px;
            height: 26px;
        }
        
        nav.navbar .nav-menu .dropdown > a,
        nav.navbar .nav-menu .btn-pos,
        nav.navbar .nav-menu .nav-item.dropdown > a {
            height: 26px;
            padding: 0 6px;
            font-size: 10px;
        }
    }
}
</style>
@endpush

@section('content')
<section style="padding:0;">
    <!-- Breadcrumbs - Full Width -->
    <div class="breadcrumb-section" style="background: #f3f4f6; padding: 6px 20px; border-bottom: 1px solid #e5e7eb; font-size: 12px; display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; margin-top: 0;">
        <a href="{{ url('/dashboard') }}" style="color: #6a7282; text-decoration: none; font-weight: 500;">MENU</a>
        <span style="color: #6a7282;">›</span>
        <span class="active" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 4px; padding: 6px 8px; color: #000000; font-weight: 500;">DIGITAL PRODUCTS</span>
    </div>
@php
    // Helper function to get local image path based on gift card name
    function getGiftCardImagePath($productName) {
        if (!$productName) {
            return null;
        }
        
        $name = strtolower(trim($productName));
        $imageMap = [
            // Longer/more specific matches first
            'amazon prime' => 'prime_image.png',
            'app store' => 'apple_image.png',
            'disney+' => 'disney_image.png',
            'disney plus' => 'disney_image.png',
            'google play' => 'google_play_image.png',
            'play station' => 'playstation_image.png',
            'uber eats' => 'uber_image.png',
            'playerunknown' => 'pubg_image.png',
            // Then shorter matches
            'amazon' => 'amazon_image.png',
            'apple' => 'apple_image.png',
            'itunes' => 'apple_image.png',
            'binance' => 'binance_image.png',
            'disney' => 'disney_image.png',
            'fortnite' => 'fortnite_image.png',
            'google' => 'google_play_image.png',
            'hotels' => 'hotels_image.png',
            'hulu' => 'hulu_image.png',
            'mastercard' => 'mastercard_image.png',
            'minecraft' => 'minecraft_image.png',
            'netflix' => 'netflix_image.png',
            'nintendo' => 'ninetendo_image.png',
            'ninetendo' => 'ninetendo_image.png',
            'playstation' => 'playstation_image.png',
            'psn' => 'playstation_image.png',
            'prime' => 'prime_image.png',
            'pubg' => 'pubg_image.png',
            'roblox' => 'roblox_image.png',
            'sephora' => 'sephora_image.png',
            'spotify' => 'spotify_image.png',
            'uber' => 'uber_image.png',
            'visa' => 'visa_image.png',
            'walmart' => 'wallmart_image.png',
            'wallmart' => 'wallmart_image.png',
            'xbox' => 'xbox_image.png',
            'microsoft' => 'xbox_image.png',
        ];
        
        // Sort by key length (longest first) to match more specific terms first
        uksort($imageMap, function($a, $b) {
            return strlen($b) - strlen($a);
        });
        
        // Try to find a match - check if key appears in the product name
        foreach ($imageMap as $key => $image) {
            // Use word boundary or check if key is at word boundary
            // This ensures "xbox" matches "xbox us" but "uber" doesn't match "uber eats" when we want "uber eats"
            if (preg_match('/\b' . preg_quote($key, '/') . '\b/i', $name) || 
                strpos($name, $key) !== false) {
                return '/landlord/images/digital items images/' . $image;
            }
        }
        
        return null;
    }
    
    // Helper function to check if imageUrl is invalid (ends with /index/ without additional IDs)
    function isValidImageUrl($imageUrl) {
        if (!$imageUrl) {
            return false;
        }
        
        // Check if URL ends with /index/ or /index (without additional path segments or query params that indicate a valid image)
        $url = trim($imageUrl);
        
        // Remove query parameters and fragments for checking
        $parsedUrl = parse_url($url);
        $path = $parsedUrl['path'] ?? '';
        
        // Check if path ends with /index/ or /index
        if (preg_match('#/index/?$#', $path)) {
            // If it ends with /index/ or /index, it's likely invalid
            return false;
        }
        
        // Also check if the full URL (without query) ends with /index/
        if (preg_match('#/index/?$#', rtrim($url, '/?&'))) {
            return false;
        }
        
        return true;
    }
@endphp
<div class="container-fluid" style="background: #fff; min-height: 100vh;">
    <div class="row">
        <div class="col-12">
            <div class="card" style="border: none; box-shadow: none; background: transparent;">
                <div class="card-header figma-header-container">
                    <div class="figma-header-left">
                        <h3 class="figma-header-title">Digital Products</h3>
                        <p class="figma-header-subtitle">Sell gift cards and top-ups from our inventory</p>
                    </div>
                    <div class="figma-wallet-balance">
                        <div class="figma-wallet-info">
                            <small class="figma-wallet-label">Wallet Balance</small>
                            <strong id="wallet-balance-amount" class="figma-wallet-amount">
                                <i class="fa fa-spinner fa-spin"></i> Loading...
                            </strong>
                        </div>
                        <a href="{{ route('wallet.index') }}" class="figma-manage-btn">Manage</a>
                    </div>
                </div>
                <div class="card-body" style="background: #fff; padding: 20px;">
                    @if($error)
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-circle"></i> {{ $error }}
                    </div>
                    @endif

                    <!-- Tab Switcher and Search -->
                    <div class="figma-filter-bar">
                        <div class="figma-tab-container">
                            {{-- Temporarily hide Gift Cards tab (keep code for future use) --}}
                            <a class="figma-tab-item d-none {{ $activeTab === 'gift-cards' ? 'active' : '' }}" 
                               href="{{ route('digital-items.index', ['tab' => 'gift-cards']) }}">
                                Gift Cards
                            </a>
                            @php
                                // Force Mobile Top-ups as the only active tab for now
                                $activeTab = 'topups';
                            @endphp
                            <a class="figma-tab-item {{ $activeTab === 'topups' ? 'active' : '' }}" 
                               href="{{ route('digital-items.index', ['tab' => 'topups']) }}">
                                Mobile Top-ups
                            </a>
                        </div>
                        
                        <form method="GET" action="{{ route('digital-items.index') }}" class="figma-search-form">
                            <input type="hidden" name="tab" value="{{ $activeTab }}">
                            <div class="figma-search-group">
                                <div class="figma-search-input">
                                    <img src="/landlord/images/search_icon.svg" alt="Search" class="search-icon">
                                    <input type="text" 
                                           name="search" 
                                           placeholder="Search name or ID" 
                                           value="{{ $search }}">
                                </div>
                                <div class="figma-country-select">
                                    <img src="/landlord/images/globe_icon.svg" alt="Globe" class="globe-icon">
                                    <select name="countryCode" id="country-filter-select" onchange="this.form.submit()" style="padding-left: 44px !important; padding-right: 40px !important;">
                                        <option value="">All Countries</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Gift Cards Tab (AJAX loaded) -->
                    <div class="gift-cards-section" id="gift-cards-section" style="{{ $activeTab !== 'gift-cards' ? 'display:none' : '' }}">
                        <div id="gift-cards-loading" class="text-center py-5">
                            <i class="fa fa-spinner fa-spin fa-3x text-muted"></i>
                            <p class="text-muted mt-2">Loading gift cards...</p>
                        </div>
                        <div class="figma-gift-cards-grid" id="gift-cards-grid" style="display:none"></div>
                        <div id="gift-cards-empty" class="text-center py-5" style="display:none">
                            <i class="fa fa-gift fa-4x text-muted mb-3"></i>
                            <p class="text-muted">No gift cards found.</p>
                        </div>
                    </div>
                    <!-- Topups Tab (AJAX loaded) -->
                    <div class="topups-section" id="topups-section" style="{{ $activeTab !== 'topups' ? 'display:none' : '' }}">
                        <div id="topups-loading" class="text-center py-5">
                            <i class="fa fa-spinner fa-spin fa-3x text-muted"></i>
                            <p class="text-muted mt-2">Loading top-ups...</p>
                        </div>
                        <div class="figma-topups-grid" id="topups-grid" style="display:none"></div>
                        <div id="topups-empty" class="text-center py-5" style="display:none">
                            <i class="fa fa-mobile fa-4x text-muted mb-3"></i>
                            <p class="text-muted">No topup products available.</p>
                        </div>
                    </div>
                    @if(false)
                    <div class="gift-cards-section-legacy" style="display:none">
                        @if(count($giftCards) > 0)
                        @php
                            // Define excluded items for page 1 only
                            $excludedItems = [
                                'Google Play Italy',
                                'Steam US',
                                'Bass Pro Shops',
                                'Bata',
                                'Bed Bath & Beyond',
                                'Burger King',
                                'Prepaid Virtual MasterCard Europe'
                            ];
                            
                            // Count excluded items on page 1
                            $excludedCountOnPage = 0;
                            if ($page == 1) {
                                foreach ($giftCards as $group) {
                                    $productName = $group['productName'] ?? '';
                                    if (in_array($productName, $excludedItems)) {
                                        $excludedCountOnPage++;
                                    }
                                }
                            }
                            
                            // Calculate displayed items count on current page
                            $displayedCount = count($giftCards) - $excludedCountOnPage;
                            
                            // Keep original total (excluded items will appear on later pages)
                            $adjustedTotalCards = $totalCards;
                            
                            // Calculate pagination range
                            if ($page == 1) {
                                // Page 1: Show 1 to displayedCount (fewer items due to exclusions)
                                $startItem = 1;
                                $endItem = $displayedCount;
                            } else {
                                // Other pages: Account for the 6 excluded items from page 1
                                // Page 1 showed 14 items (20 - 6), so page 2 starts at 15
                                $itemsPerPage = 20;
                                $excludedOnPage1 = 6; // Number of items excluded on page 1
                                $startItem = ($page - 1) * $itemsPerPage - $excludedOnPage1 + 1;
                                $endItem = min($page * $itemsPerPage - $excludedOnPage1, $adjustedTotalCards);
                            }
                        @endphp
                        <!-- Gift Cards Grid -->
                        <div class="figma-gift-cards-grid" id="gift-cards-grid">
                            @foreach($giftCards as $group)
                            @php
                                $productName = $group['productName'] ?? '';
                                
                                // Skip certain items on page 1
                                if ($page == 1 && in_array($productName, $excludedItems)) {
                                    continue;
                                }
                                
                                $localImagePath = getGiftCardImagePath($productName);
                                $imageUrl = $group['imageUrl'] ?? null;
                                // Only use imageUrl if it's valid (not ending with /index/)
                                $validImageUrl = ($imageUrl && isValidImageUrl($imageUrl)) ? $imageUrl : null;
                                $imageSrc = $localImagePath ?: $validImageUrl;
                            @endphp
                            <div class="figma-gift-card-item" data-group='@json($group)'>
                                <div class="figma-gift-card-image-container">
                                    @if($imageSrc)
                                    <img src="{{ $imageSrc }}" 
                                         class="figma-gift-card-image" 
                                         alt="{{ $productName }}"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="figma-gift-card-placeholder" style="display: none;">
                                        <i class="fa fa-gift"></i>
                                    </div>
                                    @else
                                    <div class="figma-gift-card-placeholder">
                                        <i class="fa fa-gift"></i>
                                    </div>
                                    @endif
                                </div>
                                <div class="figma-gift-card-content">
                                    <p class="figma-gift-card-name">{{ $group['productName'] ?? 'N/A' }}</p>
                                    <p class="figma-gift-card-region">
                                        @if(!empty($group['countryCode']))
                                            {{ $group['countryCode'] }}
                                        @else
                                            All Regions
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div>
                                <p class="text-muted mb-0">
                                    Showing {{ $startItem }} - {{ $endItem }} of {{ $adjustedTotalCards }} gift cards
                                </p>
                            </div>
                            @if($hasNextPage || $page > 1)
                            <div>
                                @if($page > 1)
                                <a href="{{ route('digital-items.index', array_merge(request()->query(), ['page' => $page - 1])) }}" 
                                   class="btn btn-secondary">
                                    <i class="fa fa-chevron-left"></i> Previous
                                </a>
                                @endif
                                @if($hasNextPage)
                                <a href="{{ route('digital-items.index', array_merge(request()->query(), ['page' => $page + 1])) }}" 
                                   class="btn btn-secondary ml-2">
                                    Next <i class="fa fa-chevron-right"></i>
                                </a>
                                @endif
                            </div>
                            @endif
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="fa fa-gift fa-4x text-muted mb-3"></i>
                            <p class="text-muted">No gift cards found.</p>
                        </div>
                        @endif
                    </div>
                    @endif {{-- end @if(false) legacy section --}}
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<!-- Send Gift Card Modal -->
<div class="modal fade" id="sendGiftCardModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-paper-plane"></i> Send Gift Card
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <img id="modal-card-image" src="" class="img-fluid rounded mb-3" alt="Gift Card">
                    </div>
                    <div class="col-md-8">
                        <h5 id="modal-card-name"></h5>
                        <p class="text-muted" id="modal-card-category"></p>
                        
                        <div class="alert alert-info" id="modal-card-range-info" style="display:none;">
                            <small>
                                <strong>Amount Range:</strong> 
                                <span id="modal-range-text"></span>
                            </small>
                        </div>
                        
                        <form id="send-gift-card-form">
                            <div class="form-group">
                                <label>Recipient Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="recipient_name" id="recipient-name" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Recipient Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="recipient_email" id="recipient-email" required>
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    Amount <span class="text-danger">*</span>
                                    <span class="text-muted small" id="modal-amount-range"></span>
                                </label>
                                <input type="number" 
                                       class="form-control" 
                                       name="amount" 
                                       id="modal-card-amount-input" 
                                       step="0.01"
                                       required>
                                <small class="form-text text-muted" id="modal-decimal-warning" style="display:none;">
                                    Only whole numbers allowed.
                                </small>
                            </div>
                            
                            <div class="alert alert-danger" id="modal-amount-error" style="display:none;"></div>
                            
                            <input type="hidden" name="sku_id" id="modal-card-sku-id">
                            <input type="hidden" name="product_name" id="modal-card-product-name">
                            <input type="hidden" name="min_value" id="modal-min-value">
                            <input type="hidden" name="max_value" id="modal-max-value">
                            <input type="hidden" name="allow_decimal" id="modal-allow-decimal">
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btn-confirm-send">
                    <i class="fa fa-paper-plane"></i> Send Gift Card
                </button>
            </div>
        </div>
    </div>
</div>

<!-- QR Payment Modal -->
<div id="qr-payment-modal" tabindex="-1" role="dialog" aria-labelledby="qrPaymentLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" class="modal fade text-left">
    <div role="document" class="modal-dialog" style="max-width: 519px;">
        <div class="modal-content" style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0; border-radius: 16px; background: #FFF;">
            <!-- Header -->
            <div class="modal-header align-items-center" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-bottom: 1px solid #E5E7EB;">
                <h5 id="qrPaymentLabel" class="modal-title" style="color: #030712; font-family: Inter, sans-serif; font-size: 18px; font-weight: 500; margin: 0;">
                    Complete Payment - QR
                </h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close" style="width: 20px; height: 20px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body" style="display: flex; padding: 24px; flex-direction: column; justify-content: center; align-items: center; gap: 16px; align-self: stretch; border-bottom: 1px solid #E5E7EB;">
                
                <!-- QR display section -->
                <div id="qr-display-section" style="width: 100%; display: flex; flex-direction: column; align-items: center; gap: 16px;">
                    <!-- Waiting for Payment -->
                    <span style="align-self: stretch; color: #364153; text-align: center; font-family: Inter, sans-serif; font-size: 28px; font-weight: 600;">
                        Waiting for Payment
                    </span>

                    <!-- QR Code Image -->
                    <div style="display: flex; justify-content: center; align-items: center; min-height: 200px;">
                        <img id="qr-payment-img" src="" alt="QR Payment" style="max-width: 100%; height: auto; display: block;"/>
                    </div>

                    <!-- Supported by Powertranz -->
                    <div style="display: flex; justify-content: center; align-items: center; gap: 4px;">
                        <span style="color: #364153; text-align: center; font-family: Inter, sans-serif; font-size: 14px; font-weight: 500;">
                            Supported by Stripe
                        </span>
                    </div>

                    <!-- Timer -->
                    <div id="qr-timer" style="align-self: stretch; color: #2D71F8; text-align: center; font-family: Inter, sans-serif; font-size: 36px; font-weight: 600;">
                        02:00
                    </div>

                    <!-- Scan instruction -->
                    <p style="width: 362px; max-width: 100%; color: #364153; text-align: center; font-family: Inter, sans-serif; font-size: 16px; margin: 0;">
                        Scan or share this QR Code to complete payment
                    </p>

                    <!-- Status -->
                    <div id="qr-status" style="display: none; text-align: center; font-size: 16px; margin-top: 10px;"></div>
                    <p id="qr-order-id" style="font-size: 12px; color: #6A7282; margin-top: 5px;"></p>
                    <button type="button" id="qr-retry-btn" class="btn btn-warning" style="display:none;"><i class="fa fa-refresh mr-1"></i> Retry</button>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer" style="display: flex; padding: 24px; justify-content: space-between; align-items: center; align-self: stretch; border-radius: 8px; border: 1px solid #EFEFEF; background: #F5F5F5; margin: 0; border-top: none;">
                <span style="color: #707070; font-family: Inter, sans-serif; font-size: 16px; font-weight: 500;">
                    TOTAL TO PAY
                </span>
                <span id="qr-payment-amount" style="color: #000; font-family: Inter, sans-serif; font-size: 20px; font-weight: 500;">
                    $0.00
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Payment Method Modal -->
<div class="modal fade" id="payment-method-modal" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px;">
        <div class="modal-content" style="border-radius: 24px; padding: 32px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
            <h3 class="modal-title" style="font-weight: 700; margin-bottom: 24px; color: #111827; text-align: center;">Select Payment Method</h3>
            
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <!-- Offline / Cash -->
                <button type="button" id="btn-pay-offline" class="btn btn-outline-secondary payment-method-btn-hover" style="height: auto; padding: 20px; text-align: left; display: flex; align-items: center; border-radius: 16px; border: 2px solid #E5E7EB;">
                    <div style="background: #F3F4F6; padding: 12px; border-radius: 12px; margin-right: 16px;">
                        <i class="fa fa-money" style="font-size: 24px; color: #374151;"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; font-size: 18px; color: #111827;">Offline / Cash</div>
                        <div style="color: #6B7280; font-size: 14px;">Process directly without online payment</div>
                    </div>
                </button>

                <!-- In-wallet / Stripe -->
                <button type="button" id="btn-pay-stripe" class="btn btn-outline-primary payment-method-btn-hover" style="height: auto; padding: 20px; text-align: left; display: flex; align-items: center; border-radius: 16px; border: 2px solid #2D71F8;">
                    <div style="background: #EFF6FF; padding: 12px; border-radius: 12px; margin-right: 16px;">
                        <i class="fa fa-qrcode" style="font-size: 24px; color: #2D71F8;"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; font-size: 18px; color: #111827;">In-wallet (Stripe)</div>
                        <div style="color: #6B7280; font-size: 14px;">Scan QR code to pay & fund wallet</div>
                    </div>
                </button>
            </div>
            <style>
                .payment-method-btn-hover:hover {
                    background-color: #F9FAFB !important; /* Very light gray */
                    color: initial !important;
                }
                #btn-pay-stripe:hover {
                    background-color: #F0F9FF !important; /* Very light blue */
                    border-color: #2D71F8 !important;
                }
                 #btn-pay-offline:hover {
                    background-color: #F9FAFB !important; /* Very light gray */
                    border-color: #E5E7EB !important;
                }
            </style>
            
            <button type="button" class="btn btn-link" data-dismiss="modal" style="display: block; width: 100%; margin-top: 24px; color: #6B7280; font-weight: 500;">Cancel</button>
        </div>
    </div>
</div>

<!-- Send Gift Card Modal - Right Side Slide-in -->
<div class="figma-topup-modal-overlay" id="sendGiftCardSlideModal">
    <div class="figma-topup-modal">
        <div class="figma-topup-modal-header">
            <h3 class="figma-topup-modal-title" id="giftcard-modal-title">Send Gift Card</h3>
            <button type="button" class="figma-topup-modal-close" id="closeGiftCardSlideModal">
                <i class="fa fa-times"></i>
            </button>
        </div>
        
        <div class="figma-topup-modal-body">
            <form id="send-gift-card-slide-form">
                <!-- Product Info Section -->
                <div class="figma-giftcard-info-section">
                    <div class="figma-giftcard-image-wrapper">
                        <img id="giftcard-modal-image" src="" alt="Gift Card" class="figma-giftcard-modal-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="figma-giftcard-modal-placeholder" id="giftcard-modal-placeholder" style="display: none;">
                            <i class="fa fa-gift"></i>
                        </div>
                    </div>
                    <div class="figma-giftcard-form-fields">
                        <div class="figma-topup-input-group">
                            <label class="figma-topup-label">Recipient Name</label>
                            <div class="pos-form-input-wrapper">
                                <div class="pos-form-input">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20.008px; height: 20.008px; flex-shrink: 0;">
                                        <circle cx="10.0043" cy="10.0041" r="7.50312" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M13.3389 13.3388C13.2419 13.0949 13.0915 12.8758 12.8987 12.6977V12.6977C12.5738 12.3958 12.1468 12.2278 11.7032 12.2275H8.30595C7.86215 12.2278 7.43484 12.3958 7.10962 12.6977V12.6977C6.91724 12.8762 6.76689 13.0952 6.66943 13.3388" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="10.0042" cy="8.54521" r="1.87578" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <input type="text"
                                           id="giftcard-recipient-name"
                                           placeholder="Enter recipient name"
                                           value=""
                                           autocomplete="off"
                                           data-1p-ignore="true"
                                           data-lpignore="true"
                                           data-form-type="other"
                                           name="recipient-search"
                                           spellcheck="false"
                                           required>
                                    <div id="recipient-search-results" class="recipient-search-results"></div>
                                </div>
                                <button type="button" class="pos-form-add-btn" data-toggle="modal" data-target="#addRecipientCustomer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20px; height: 20px; flex-shrink: 0;">
                                        <path d="M4.16675 10H15.8334" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10 4.1665V15.8332" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="figma-topup-input-group">
                            <label class="figma-topup-label">Recipient Email</label>
                            <div class="figma-topup-input-wrapper">
                                <i class="fa fa-envelope figma-topup-input-icon"></i>
                                <input type="email" 
                                       class="figma-topup-input" 
                                       id="giftcard-recipient-email" 
                                       placeholder="Enter recipient email" 
                                       required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Info Bullets -->
                <div class="figma-giftcard-info-bullets">
                    <ul>
                        <li>
                            <span>This gift card can be used in </span>
                            <span class="figma-giftcard-region-highlight" id="giftcard-region-text">All Regions</span>
                        </li>
                        <li>Detailed instructions and code will be sent via email</li>
                    </ul>
                </div>
                
                <!-- Select Amount Section -->
                <div class="figma-giftcard-amount-section">
                    <h4 class="figma-giftcard-section-title">Select amount</h4>
                    <div class="figma-giftcard-denominations-grid" id="giftcard-denominations-grid">
                        <!-- Denominations will be populated by JavaScript -->
                    </div>
                    <!-- Range input section (shown for range-based cards) -->
                    <div class="figma-giftcard-range-section" id="giftcard-range-section" style="display: none;">
                        <div class="figma-giftcard-range-input-wrapper">
                            <input type="number" 
                                   class="figma-giftcard-range-input" 
                                   id="giftcard-range-amount"
                                   placeholder="Enter amount"
                                   min="0"
                                   max="0"
                                   step="0.01">
                            <div class="figma-giftcard-range-hint">
                                <span id="giftcard-range-min">Min: $0.00</span>
                                <span id="giftcard-range-max">Max: $0.00</span>
                            </div>
                        </div>
                        <input type="range" 
                               class="figma-giftcard-range-slider" 
                               id="giftcard-range-slider"
                               min="0"
                               max="0"
                               step="0.01"
                               value="0">
                    </div>
                </div>
                
                <div class="alert alert-danger" id="giftcard-slide-error" style="display:none;"></div>
                <input type="hidden" id="giftcard-selected-sku-id">
                <input type="hidden" id="giftcard-product-name">
            </form>
        </div>

        <div class="figma-topup-modal-footer">
            <div class="figma-topup-wallet-balance">
                <span class="figma-topup-wallet-label">Wallet Balance</span>
                <span class="figma-topup-wallet-amount" id="giftcard-wallet-balance">USD 480.00</span>
            </div>
            <button type="button" class="figma-topup-submit-btn" id="btn-confirm-giftcard-slide" disabled>
                Send Gift Card
            </button>
        </div>
    </div>
</div>

<!-- Send Topup Modal - Right Side Slide-in -->
<div class="figma-topup-modal-overlay" id="sendTopupModal">
    <div class="figma-topup-modal">
        <div class="figma-topup-modal-header">
            <h3 class="figma-topup-modal-title">d</h3>
            <button type="button" class="figma-topup-modal-close" id="closeTopupModal">
                <i class="fa fa-times"></i>
            </button>
        </div>
        
        <div class="figma-topup-modal-body">
            <!-- Loading Indicator -->
            <div class="figma-topup-loading-overlay" id="topup-loading-overlay">
                <div class="figma-topup-loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="figma-topup-loading-text">Loading topup details...</p>
                </div>
            </div>

            <form id="send-topup-form">
                <!-- Operator Info Card -->
                <div class="figma-topup-info-card">
                    <div class="figma-topup-info-left">
                        <h6 class="figma-topup-info-operator" id="topup-product-name">Viva</h6>
                        <p class="figma-topup-info-country" id="topup-operator-info">Bolivia</p>
                    </div>
                    <p class="figma-topup-info-price" id="topup-price-range"></p>
                </div>

                <!-- Mobile Number Input -->
                <div class="figma-topup-input-group">
                    <label class="figma-topup-label">Mobile Number</label>
                    <div class="figma-topup-input-wrapper">
                        <i class="fa fa-phone figma-topup-input-icon"></i>
                        <input type="text" 
                               class="figma-topup-input" 
                               id="topup-mobile" 
                               placeholder="Enter mobile number" 
                               required>
                    </div>
                    <div class="figma-topup-hint">
                        <i class="fa fa-info-circle"></i>
                        <span id="topup-mobile-format">Format: 591 + 8 digits. Example: 591XXXXXXXX</span>
                    </div>
                </div>

                <!-- Recipient Email Input -->
                <div class="figma-topup-input-group">
                    <label class="figma-topup-label">Recipient Email</label>
                    <div class="figma-topup-input-wrapper">
                        <i class="fa fa-envelope figma-topup-input-icon"></i>
                        <input type="email" 
                               class="figma-topup-input" 
                               id="topup-email" 
                               placeholder="Enter recipient email" 
                               required>
                    </div>
                </div>

                <!-- Amount Input / Fixed Amount Display -->
                <div class="figma-topup-input-group">
                    <label class="figma-topup-label">Amount</label>
                    
                    <!-- Amount Input (shown when min !== max) -->
                    <div class="figma-topup-amount-input-wrapper" id="topup-amount-input-wrapper">
                        <div class="figma-topup-input-wrapper">
                            <div style="display: flex; width: 20px; height: 20px; justify-content: center; align-items: center; width: 20px; height: 20px; flex-shrink: 0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M4.01172 14.49C5.38339 16.3117 7.55589 17.5 9.99839 17.5C14.1234 17.5 17.4984 14.125 17.4984 10C17.4984 5.875 14.1234 2.5 9.99839 2.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.01333 14.49C3.06833 13.235 2.5 11.6825 2.5 10C2.5 5.875 5.875 2.5 10 2.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.79167 5.8335V6.87516" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.79167 14.1667V13.125" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.8629 8.33333C11.8087 7.52 11.1379 6.875 10.3112 6.875H9.16953C8.3612 6.875 7.70703 7.53 7.70703 8.3375C7.70703 9.00833 8.1637 9.59333 8.8137 9.75667L10.7662 10.2467C11.417 10.41 11.8729 10.995 11.8729 11.6658C11.8729 12.4742 11.2179 13.1283 10.4104 13.1283H9.2687C8.44036 13.1283 7.76953 12.4817 7.7162 11.6667" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <input type="number"
                                   class="figma-topup-input"
                                   id="topup-amount"
                                   step="0.01"
                                   placeholder="Input how much do you want to send"
                                   required>
                        </div>
                        <div class="figma-topup-hint">
                            <i class="fa fa-info-circle"></i>
                            <span id="topup-amount-range">Min: 2.00, Max: 40.00</span>
                        </div>
                    </div>

                    <!-- Fixed Amount Display (shown when min === max) -->
                    <div class="figma-topup-fixed-amount" id="topup-fixed-amount" style="display: none;">
                        <div class="figma-topup-fixed-amount-container">
                            <i class="fa fa-lock figma-topup-fixed-icon"></i>
                            <div class="figma-topup-fixed-amount-content">
                                <span class="figma-topup-fixed-label">Fixed Amount</span>
                                <span class="figma-topup-fixed-value" id="topup-fixed-amount-value">$0.00</span>
                            </div>
                        </div>
                        <div class="figma-topup-hint">
                            <i class="fa fa-info-circle"></i>
                            <span>This amount cannot be changed</span>
                        </div>
                    </div>
                </div>

                <!-- Delivered Amount Display -->
                <div class="figma-topup-delivered-amount" id="topup-delivered-amount" style="display: none; margin-top: 12px; padding: 12px; background: #f9fafb; border-radius: 8px;">
                    <p style="font-size: 14px; color: #6a7282; margin: 0; font-weight: 400;">
                        Delivered Amount: <span id="topup-delivered-text" style="font-weight: 600; color: #111827;"></span>
                    </p>
                </div>

                <!-- Sales Tax Display -->
                <div class="figma-topup-sales-tax" id="topup-sales-tax" style="display: none; margin-top: 8px; padding: 12px; background: #f9fafb; border-radius: 8px;">
                    <p style="font-size: 14px; color: #6a7282; margin: 0; font-weight: 400;">
                        Sales Tax: <span id="topup-sales-tax-text" style="font-weight: 600; color: #111827;"></span>
                    </p>
                </div>

                <div class="alert alert-danger" id="topup-error" style="display:none;"></div>
                <div class="alert alert-success" id="topup-success" style="display:none;"></div>

                <input type="hidden" id="topup-product-id">
                <input type="hidden" id="topup-sku-id">
                <input type="hidden" id="topup-country-code">
                <input type="hidden" id="topup-min-value">
                <input type="hidden" id="topup-max-value">
            </form>
        </div>

        <div class="figma-topup-modal-footer">
            <div class="figma-topup-wallet-balance">
                <span class="figma-topup-wallet-label">Wallet Balance</span>
                <span class="figma-topup-wallet-amount" id="topup-wallet-balance">USD 480.00</span>
            </div>
            <button type="button" class="figma-topup-submit-btn" id="btn-confirm-topup" disabled>
                Send Top Up
            </button>
        </div>
    </div>
</div>

<!-- Hidden customer select for autocomplete (same as POS pattern) -->
<div style="display: none;">
    <select id="customer_id" name="customer_id">
        @if(isset($lims_customer_list) && $lims_customer_list)
            @foreach($lims_customer_list as $customer)
                <option value="{{$customer->id}}">{{$customer->name}} @if($customer->phone_number)({{$customer->phone_number}})@endif</option>
            @endforeach
        @endif
    </select>
</div>

<!-- Add Recipient Customer Modal -->
<div id="addRecipientCustomer" tabindex="-1" role="dialog" aria-labelledby="recipientModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => 'customer.store', 'method' => 'post', 'files' => true, 'id' => 'recipient-customer-form']) !!}
            <div class="modal-header">
                <h5 id="recipientModalLabel" class="modal-title">Add Customer</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <span aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="edit-modal-form-row">
                    <div class="col-md-12 form-group">
                        <label class="category-modal-label">Customer Group *</label>
                        <select required class="form-control selectpicker category-modal-select" name="customer_group_id">
                        @if(isset($lims_customer_group_all) && $lims_customer_group_all->count() > 0)
                            @foreach($lims_customer_group_all as $customer_group)
                                <option value="{{$customer_group->id}}">{{$customer_group->name}}</option>
                            @endforeach
                        @else
                            <option value="1">Default</option>
                        @endif
                        </select>
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-12 form-group">
                        <label class="category-modal-label">Name *</label>
                        <input type="text" name="customer_name" required class="form-control category-modal-input" placeholder="Enter customer name">
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                        <label class="category-modal-label">Email</label>
                        <input type="text" name="email" placeholder="example@example.com" class="form-control category-modal-input">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="category-modal-label">Phone Number *</label>
                        <input type="text" name="phone_number" required class="form-control category-modal-input" placeholder="Enter phone number">
                    </div>
                </div>
                <div class="edit-modal-form-row">
                    <div class="col-md-6 form-group">
                        <label class="category-modal-label">Address</label>
                        <input type="text" name="address" class="form-control category-modal-input" placeholder="Enter address">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="category-modal-label">City</label>
                        <input type="text" name="city" class="form-control category-modal-input" placeholder="Enter city">
                    </div>
                </div>
                <input type="hidden" name="pos" value="1">
                <div class="category-submit-btn-container">
                    <button type="button" class="category-submit-btn recipient-customer-submit-btn">Add Customer</button>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

<style>
.gift-card-item {
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #e5e7eb;
}
.gift-card-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.gift-card-item .card-title {
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    line-height: 1.3;
}
.gift-card-item .card-img-top {
    border-bottom: 1px solid #e5e7eb;
}
.topup-product-item {
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #e5e7eb;
}
.topup-product-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.topup-product-item .card-title {
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    line-height: 1.3;
}
.nav-tabs .nav-link {
    color: #666;
}
.nav-tabs .nav-link.active {
    color: #667eea;
    border-bottom-color: #667eea;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== Recipient Customer Name Autocomplete ==========
    // Aggressively prevent Safari autocomplete
    var preventRecipientAutocomplete = function() {
        var $input = $('#giftcard-recipient-name');
        // Set multiple autocomplete attributes
        $input.attr('autocomplete', 'off');
        $input.attr('autocomplete', 'new-password');
        $input.attr('autocomplete', 'chrome-off');
        $input.attr('data-1p-ignore', 'true');
        $input.attr('data-lpignore', 'true');
        $input.attr('data-form-type', 'other');
        $input.attr('readonly', false);

        // Remove readonly after a brief moment to prevent autocomplete
        setTimeout(function() {
            $input.attr('readonly', false);
        }, 100);
    }

    // Apply autocomplete prevention
    preventRecipientAutocomplete();

    // Recipient customer search with AJAX (similar to product search)
    var recipientSearchTimeout;
    
    $('#giftcard-recipient-name').on('input', function() {
        var searchTerm = $(this).val().trim();
        var $results = $('#recipient-search-results');
        
        // Clear previous timeout
        clearTimeout(recipientSearchTimeout);
        
        if (searchTerm.length < 2) {
            $results.removeClass('show').empty();
            return;
        }
        
        // Debounce search
        recipientSearchTimeout = setTimeout(function() {
            // Use local search from customer select (same as POS pattern)
            performLocalCustomerSearch(searchTerm);
        }, 300); // 300ms debounce
        
        function displayCustomerResults(customers, searchTerm) {
            var $results = $('#recipient-search-results');
            $results.empty();

            if (!customers || customers.length === 0) {
                $results.html('<div class="recipient-search-item no-customers">No customers found matching "' + searchTerm + '"</div>');
                $results.addClass('show');
            } else {
                customers.forEach(function(customer) {
                    var $item = $('<div class="recipient-search-item"></div>');
                    var itemHtml = '<div class="recipient-item-info">';
                    itemHtml += '<div class="recipient-item-name">' + (customer.name || customer.customer_name || 'N/A') + '</div>';
                    if (customer.phone_number) {
                        itemHtml += '<div class="recipient-item-phone">' + customer.phone_number + '</div>';
                    }
                    if (customer.email) {
                        itemHtml += '<div class="recipient-item-email">' + customer.email + '</div>';
                    }
                    itemHtml += '</div>';
                    $item.html(itemHtml);

                    $item.on('click', function() {
                        var customerName = customer.name || customer.customer_name || '';
                        $('#giftcard-recipient-name').val(customerName);
                        $results.removeClass('show').empty();
                        // Store customer data for later use if needed
                        $('#giftcard-recipient-name').data('selected-customer', customer);
                    });

                    $results.append($item);
                });
                $results.addClass('show');
            }
        }
        
        function performLocalCustomerSearch(searchTerm) {
            var $results = $('#recipient-search-results');
            $results.empty();
            
            var matches = [];
            var $customerSelect = $('#customer_id');
            
            if ($customerSelect.length && $customerSelect.find('option').length > 0) {
                var searchLower = searchTerm.toLowerCase();
                $customerSelect.find('option').each(function() {
                    var customerText = $(this).text();
                    var customerId = $(this).val();
                    var customerName = customerText.split('(')[0].trim(); // Extract name before phone
                    var phoneNumber = '';
                    
                    // Extract phone number if present
                    var phoneMatch = customerText.match(/\(([^)]+)\)/);
                    if (phoneMatch) {
                        phoneNumber = phoneMatch[1];
                    }
                    
                    // Search in name or phone
                    if (customerId && customerId !== '' && 
                        (customerName.toLowerCase().indexOf(searchLower) !== -1 || 
                         phoneNumber.toLowerCase().indexOf(searchLower) !== -1)) {
                        matches.push({
                            id: customerId,
                            name: customerName,
                            customer_name: customerName,
                            phone_number: phoneNumber
                        });
                    }
                });
            }
            
            displayCustomerResults(matches, searchTerm);
        }
    });

    // Close search results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.pos-form-input-wrapper').length) {
            $('#recipient-search-results').removeClass('show');
        }
    });

    // Handle Enter key to select first result
    $('#giftcard-recipient-name').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            var $firstItem = $('#recipient-search-results .recipient-search-item').not('.no-customers').first();
            if ($firstItem.length) {
                $firstItem.click();
            }
        }

        // Handle Escape key to close dropdown
        if (e.key === 'Escape') {
            $('#recipient-search-results').removeClass('show').empty();
        }
    });

    // Handle recipient customer creation form submission
    $(document).off('click', '.recipient-customer-submit-btn').on("click", '.recipient-customer-submit-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $btn = $(this);

        // Prevent double submission
        if ($btn.data('submitting')) {
            return false;
        }
        $btn.data('submitting', true);
        $btn.prop('disabled', true);

        // Get form values
        var customerGroupId = $('#recipient-customer-form select[name="customer_group_id"]').val();
        var customerName = $('#recipient-customer-form input[name="customer_name"]').val().trim();
        var phoneNumber = $('#recipient-customer-form input[name="phone_number"]').val().trim();
        var email = $('#recipient-customer-form input[name="email"]').val().trim();

        // Client-side validation
        if (!customerGroupId) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Please select a customer group');
            } else {
                alert('Please select a customer group');
            }
            $('#recipient-customer-form select[name="customer_group_id"]').focus();
            $btn.data('submitting', false);
            $btn.prop('disabled', false);
            return false;
        }

        if (!customerName) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Please enter customer name');
            } else {
                alert('Please enter customer name');
            }
            $('#recipient-customer-form input[name="customer_name"]').focus();
            $btn.data('submitting', false);
            $btn.prop('disabled', false);
            return false;
        }

        if (!phoneNumber) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Please enter phone number');
            } else {
                alert('Please enter phone number');
            }
            $('#recipient-customer-form input[name="phone_number"]').focus();
            $btn.data('submitting', false);
            $btn.prop('disabled', false);
            return false;
        }

        // Basic phone number validation (digits only)
        if (!/^[0-9+\-\s()]+$/.test(phoneNumber)) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Please enter a valid phone number (digits only)');
            } else {
                alert('Please enter a valid phone number (digits only)');
            }
            $('#recipient-customer-form input[name="phone_number"]').focus();
            $btn.data('submitting', false);
            $btn.prop('disabled', false);
            return false;
        }

        // Basic email validation if provided
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Please enter a valid email address');
            } else {
                alert('Please enter a valid email address');
            }
            $('#recipient-customer-form input[name="email"]').focus();
            $btn.data('submitting', false);
            $btn.prop('disabled', false);
            return false;
        }

        // Build form data
        var formData = {
            customer_group_id: customerGroupId,
            customer_name: customerName,
            phone_number: phoneNumber,
            email: $('#recipient-customer-form input[name="email"]').val().trim(),
            address: $('#recipient-customer-form input[name="address"]').val().trim(),
            city: $('#recipient-customer-form input[name="city"]').val().trim(),
            pos: 1,
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        // Send AJAX request to create customer
        $.ajax({
            url: '{{ route("customer.store") }}',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                // Handle case where response might be a string (shouldn't happen with pos: 1, but just in case)
                if (typeof response === 'string') {
                    try {
                        response = JSON.parse(response);
                    } catch (e) {
                        console.error('Failed to parse response:', response);
                        if (typeof toastr !== 'undefined') {
                            toastr.error('Unexpected response format. Customer may have been created.');
                        } else {
                            alert('Unexpected response format. Customer may have been created.');
                        }
                        // Close modal anyway since customer might be created
                        $("#addRecipientCustomer").modal('hide');
                        return;
                    }
                }

                // Debug: log response to see what we're getting
                console.log('Customer creation response:', response);

                // When pos: 1, controller returns customer data directly (not wrapped in success)
                // Response format: { id: X, name: "...", phone_number: "..." }
                // Check for either response.success OR response.id/customer_id
                var isSuccess = response.success || response.id || response.customer_id;
                
                if (isSuccess) {
                    // Success - add to dropdown and set in input
                    var newCustomerName = customerName;
                    var newCustomerId = response.customer_id || response.id;

                    // Add to hidden customer select for future searches
                    if (newCustomerId) {
                        var optionText = newCustomerName;
                        if (phoneNumber) {
                            optionText += ' (' + phoneNumber + ')';
                        }
                        $('#customer_id').append('<option value="' + newCustomerId + '">' + optionText + '</option>');
                    }

                    // Don't pre-populate recipient name - let user type or search for it
                    // Store customer data for reference if needed
                    var customerData = {
                        id: newCustomerId || 'new',
                        name: customerName,
                        phone_number: phoneNumber,
                        email: $('#recipient-customer-form input[name="email"]').val().trim()
                    };
                    // Store in data attribute but don't set the input value
                    $('#giftcard-recipient-name').data('selected-customer', customerData);

                    // Close any open search results
                    $('#recipient-search-results').removeClass('show').empty();

                    // Reset customer form
                    $("#recipient-customer-form")[0].reset();
                    $('.selectpicker').selectpicker('refresh');

                    // Close modal
                    $("#addRecipientCustomer").modal('hide');

                    // Show success message
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Customer created successfully');
                    } else {
                        alert('Customer created successfully');
                    }
                } else {
                    // Show error message
                    var errorMsg = response.message || response.error || 'Failed to create customer. Please try again.';
                    if (typeof toastr !== 'undefined') {
                        toastr.error(errorMsg);
                    } else {
                        alert(errorMsg);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Customer creation error:', xhr.responseText);
                var errorMsg = 'Failed to create customer. Please try again.';

                // Try to parse validation errors from response
                if (xhr.status === 422 && xhr.responseJSON) {
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        var errorMessages = [];
                        for (var field in errors) {
                            errorMessages.push(errors[field].join(', '));
                        }
                        errorMsg = errorMessages.join('. ');
                    } else if (xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                }

                if (typeof toastr !== 'undefined') {
                    toastr.error(errorMsg);
                } else {
                    alert(errorMsg);
                }
            },
            complete: function() {
                // Re-enable button
                $btn.data('submitting', false);
                $btn.prop('disabled', false);
            }
        });
    });
    // Helper function to get local image path based on gift card name
    function getGiftCardImagePathJS(productName) {
        if (!productName) {
            return null;
        }
        
        const name = productName.toLowerCase().trim();
        const imageMap = {
            // Longer/more specific matches first
            'amazon prime': 'prime_image.png',
            'app store': 'apple_image.png',
            'disney+': 'disney_image.png',
            'disney plus': 'disney_image.png',
            'google play': 'google_play_image.png',
            'play station': 'playstation_image.png',
            'uber eats': 'uber_image.png',
            'playerunknown': 'pubg_image.png',
            // Then shorter matches
            'amazon': 'amazon_image.png',
            'apple': 'apple_image.png',
            'itunes': 'apple_image.png',
            'binance': 'binance_image.png',
            'disney': 'disney_image.png',
            'fortnite': 'fortnite_image.png',
            'google': 'google_play_image.png',
            'hotels': 'hotels_image.png',
            'hulu': 'hulu_image.png',
            'mastercard': 'mastercard_image.png',
            'minecraft': 'minecraft_image.png',
            'netflix': 'netflix_image.png',
            'nintendo': 'ninetendo_image.png',
            'ninetendo': 'ninetendo_image.png',
            'playstation': 'playstation_image.png',
            'psn': 'playstation_image.png',
            'prime': 'prime_image.png',
            'pubg': 'pubg_image.png',
            'roblox': 'roblox_image.png',
            'sephora': 'sephora_image.png',
            'spotify': 'spotify_image.png',
            'uber': 'uber_image.png',
            'visa': 'visa_image.png',
            'walmart': 'wallmart_image.png',
            'wallmart': 'wallmart_image.png',
            'xbox': 'xbox_image.png',
            'microsoft': 'xbox_image.png',
        };
        
        // Sort keys by length (longest first) to match more specific terms first
        const sortedKeys = Object.keys(imageMap).sort((a, b) => b.length - a.length);
        
        // Try to find a match - check if key appears in the product name
        for (const key of sortedKeys) {
            // Use word boundary regex or simple substring match
            // This ensures "xbox" matches "xbox us" and longer keys are checked first
            const regex = new RegExp('\\b' + key.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '\\b', 'i');
            if (regex.test(name) || name.indexOf(key) !== -1) {
                return '/landlord/images/digital items images/' + imageMap[key];
            }
        }
        
        return null;
    }
    
    // Helper function to check if imageUrl is invalid (ends with /index/ without additional IDs)
    function isValidImageUrlJS(imageUrl) {
        if (!imageUrl) {
            return false;
        }
        
        const url = imageUrl.trim();
        
        try {
            const urlObj = new URL(url);
            const path = urlObj.pathname;
            
            // Check if path ends with /index/ or /index
            if (/\/index\/?$/.test(path)) {
                return false;
            }
            
            // Also check if the full URL (without query) ends with /index/
            if (/\/index\/?$/.test(url.split('?')[0].split('#')[0].replace(/\/$/, ''))) {
                return false;
            }
        } catch (e) {
            // If URL parsing fails, check with regex
            if (/\/index\/?$/.test(url.split('?')[0].split('#')[0].replace(/\/$/, ''))) {
                return false;
            }
        }
        
        return true;
    }
    
    let currentCardData = null;
    let currentTopupProduct = null;
    let currentTopupSku = null;

    // Helper function to format balance with commas (consistent with dashboard/wallet)
    function formatBalance(amount, currency) {
        const balance = parseFloat(amount);
        const formattedBalance = balance.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        return currency + ' ' + formattedBalance;
    }

    // Load wallet balance
    function loadWalletBalance() {
        fetch('{{ route("digital-items.wallet-balance") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const balanceText = formatBalance(data.balance, data.currency);
                    document.getElementById('wallet-balance-amount').innerHTML = balanceText;
                    // Also update modal wallet balance
                    const modalBalanceEl = document.getElementById('topup-wallet-balance');
                    if (modalBalanceEl) {
                        modalBalanceEl.textContent = balanceText;
                    }
                    // Also update gift card modal balance
                    const giftcardBalanceEl = document.getElementById('giftcard-wallet-balance');
                    if (giftcardBalanceEl) {
                        giftcardBalanceEl.textContent = balanceText;
                    }
                } else {
                    document.getElementById('wallet-balance-amount').innerHTML =
                        '<span class="text-danger">Error loading balance</span>';
                }
            })
            .catch(error => {
                console.error('Failed to load wallet balance:', error);
                document.getElementById('wallet-balance-amount').innerHTML =
                    '<span class="text-danger">N/A</span>';
            });
    }
    
    // Load balance on page load
    loadWalletBalance();

    // ========== AJAX Data Loading ==========
    var activeTab = '{{ $activeTab }}';

    function renderGiftCards(giftCards) {
        var grid = document.getElementById('gift-cards-grid');
        var loading = document.getElementById('gift-cards-loading');
        var empty = document.getElementById('gift-cards-empty');
        if (!grid) return;
        if (!giftCards || giftCards.length === 0) {
            loading.style.display = 'none';
            empty.style.display = 'block';
            return;
        }
        var html = '';
        giftCards.forEach(function(group) {
            var productName = group.productName || '';
            var localImg = getGiftCardImagePathJS(productName);
            var remoteImg = (group.imageUrl && isValidImageUrlJS(group.imageUrl)) ? group.imageUrl : null;
            var imgSrc = localImg || remoteImg;
            var groupJson = JSON.stringify(group).replace(/'/g, '&#39;');
            var imgHtml = imgSrc
                ? '<img src="' + imgSrc + '" class="figma-gift-card-image" alt="' + productName.replace(/"/g,'&quot;') + '" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'flex\'">' +
                  '<div class="figma-gift-card-placeholder" style="display:none"><i class="fa fa-gift"></i></div>'
                : '<div class="figma-gift-card-placeholder"><i class="fa fa-gift"></i></div>';
            var region = group.countryCode ? group.countryCode : 'All Regions';
            html += '<div class="figma-gift-card-item" data-group=\'' + groupJson + '\'>' +
                '<div class="figma-gift-card-image-container">' + imgHtml + '</div>' +
                '<div class="figma-gift-card-content">' +
                '<p class="figma-gift-card-name">' + productName + '</p>' +
                '<p class="figma-gift-card-region">' + region + '</p>' +
                '</div></div>';
        });
        grid.innerHTML = html;
        loading.style.display = 'none';
        grid.style.display = '';
        setupGiftCardClickHandlers();
    }

    function renderTopups(topupProducts) {
        var grid = document.getElementById('topups-grid');
        var loading = document.getElementById('topups-loading');
        var empty = document.getElementById('topups-empty');
        if (!grid) return;
        if (!topupProducts || topupProducts.length === 0) {
            loading.style.display = 'none';
            empty.style.display = 'block';
            return;
        }
        var html = '';
        topupProducts.forEach(function(product) {
            // Prefer normalized minAmount/maxAmount from backend enrichment,
            // but gracefully fall back to raw PPN min/max face values if needed.
            var min = product.minAmount;
            var max = product.maxAmount;

            if ((min === null || min === undefined || max === null || max === undefined) && product.min) {
                var rawMin = product.min.faceValueInWalletCurrency != null
                    ? product.min.faceValueInWalletCurrency
                    : product.min.faceValue;
                var rawMax = product.max && (product.max.faceValueInWalletCurrency != null
                        ? product.max.faceValueInWalletCurrency
                        : product.max.faceValue);

                if (min === null || min === undefined) {
                    min = rawMin;
                }
                if (max === null || max === undefined) {
                    max = rawMax != null ? rawMax : rawMin;
                }
            }

            var price = '';
            if (min !== null && min !== undefined && max !== null && max !== undefined) {
                price = (max > 0 && min !== max)
                    ? '$' + parseFloat(min).toFixed(2) + ' - $' + parseFloat(max).toFixed(2)
                    : '$' + parseFloat(min).toFixed(2);
            } else if (min !== null && min !== undefined) {
                price = '$' + parseFloat(min).toFixed(2);
            } else if (max !== null && max !== undefined) {
                price = '$' + parseFloat(max).toFixed(2);
            } else {
                // If we still don't have any pricing info, avoid showing a hardcoded amount
                price = 'Price varies';
            }
            var productName = product.productName || product.operatorName || 'Topup Product';
            var country = product.countryName || product.countryCode || 'N/A';
            var productJson = JSON.stringify(product).replace(/'/g, '&#39;');
            html += '<div class="figma-topup-card">' +
                '<div class="figma-topup-content">' +
                '<h6 class="figma-topup-operator">' + productName + '</h6>' +
                '<p class="figma-topup-country">' + country + '</p>' +
                '<p class="figma-topup-price">' + price + '</p>' +
                '<div class="figma-topup-btn-wrapper">' +
                '<button class="figma-topup-btn btn-send-topup" data-product=\'' + productJson + '\' data-price="' + price + '">Send Top Up</button>' +
                '</div></div></div>';
        });
        grid.innerHTML = html;
        loading.style.display = 'none';
        grid.style.display = '';
    }

    function loadGiftCardsAjax() {
        var url = '{{ route("digital-items.gift-cards") }}';
        var params = new URLSearchParams(window.location.search);
        var search = params.get('search') || '';
        var countryCode = params.get('countryCode') || '';
        if (search) url += '?search=' + encodeURIComponent(search);
        if (countryCode) url += (search ? '&' : '?') + 'countryCode=' + encodeURIComponent(countryCode);
        fetch(url)
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) renderGiftCards(data.giftCards);
                else {
                    document.getElementById('gift-cards-loading').style.display = 'none';
                    document.getElementById('gift-cards-empty').style.display = 'block';
                }
            })
            .catch(function() {
                document.getElementById('gift-cards-loading').style.display = 'none';
                document.getElementById('gift-cards-empty').style.display = 'block';
            });
    }

    function loadTopupsAjax() {
        var url = '{{ route("digital-items.topups") }}';
        var params = new URLSearchParams(window.location.search);
        var search = params.get('search') || '';
        var countryCode = params.get('countryCode') || '';

        // Always request a small first page of results for the web UI.
        // We allow enrichment so that accurate min/max pricing is available,
        // but still keep the limit low (20) to avoid huge delays.
        var query = new URLSearchParams();
        if (search) query.set('search', search);
        if (countryCode) query.set('countryCode', countryCode);
        query.set('page', '1');
        query.set('limit', '20');
        // Let the backend use its default enrichment behavior (no explicit flag needed)

        url += '?' + query.toString();

        fetch(url)
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) renderTopups(data.topupProducts);
                else {
                    document.getElementById('topups-loading').style.display = 'none';
                    document.getElementById('topups-empty').style.display = 'block';
                }
            })
            .catch(function() {
                document.getElementById('topups-loading').style.display = 'none';
                document.getElementById('topups-empty').style.display = 'block';
            });
    }

    // Load countries into dropdown
    var selectedCountry = '{{ $countryCode }}';
    fetch('{{ route("digital-items.countries") }}')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success && data.countries) {
                var select = document.getElementById('country-filter-select');
                if (!select) return;
                data.countries.forEach(function(c) {
                    var opt = document.createElement('option');
                    opt.value = c.code;
                    opt.textContent = c.name;
                    if (c.code === selectedCountry || (!selectedCountry && c.code === 'JM')) {
                        opt.selected = true;
                    }
                    select.appendChild(opt);
                });
            }
        });

    // Auto-load data for the active tab
    if (activeTab === 'gift-cards') {
        loadGiftCardsAjax();
    } else if (activeTab === 'topups') {
        loadTopupsAjax();
    }
    
    // Also update gift card modal balance
    function updateGiftCardModalBalance() {
        fetch('{{ route("digital-items.wallet-balance") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const balanceText = formatBalance(data.balance, data.currency);
                    const balanceEl = document.getElementById('giftcard-wallet-balance');
                    if (balanceEl) {
                        balanceEl.textContent = balanceText;
                    }
                }
            })
            .catch(error => {
                console.error('Failed to load wallet balance:', error);
            });
    }
    
    // Gift card click handlers will be set up after openGiftCardSlideModal is defined
    
    // Handle gift card send button clicks (old flow - keeping for backward compatibility)
    document.querySelectorAll('.btn-send-gift-card').forEach(function(btn) {
        btn.addEventListener('click', function() {
            currentCardData = JSON.parse(this.getAttribute('data-card'));
            
            // Extract face value data
            const minFace = currentCardData.min?.faceValue || 0;
            const maxFace = currentCardData.max?.faceValue || minFace;
            const currency = currentCardData.min?.faceValueCurrency || 'USD';
            const allowDecimal = currentCardData.allowDecimal !== false; // Default to true
            const isFixed = (minFace === maxFace);
            
            // Populate modal basic info
            document.getElementById('modal-card-name').textContent = currentCardData.productName || 'N/A';
            document.getElementById('modal-card-category').textContent = currentCardData.subCategory || '';
            document.getElementById('modal-card-sku-id').value = currentCardData.skuId || '';
            document.getElementById('modal-card-product-name').value = currentCardData.productName || '';
            
            // Store validation data
            document.getElementById('modal-min-value').value = minFace;
            document.getElementById('modal-max-value').value = maxFace;
            document.getElementById('modal-allow-decimal').value = allowDecimal ? '1' : '0';
            
            // Set image using local image path, fallback to API imageUrl (if valid)
            const imgEl = document.getElementById('modal-card-image');
            const productName = currentCardData.productName || '';
            const localImagePath = getGiftCardImagePathJS(productName);
            const imageUrl = currentCardData.imageUrl || null;
            // Only use imageUrl if it's valid (not ending with /index/)
            const validImageUrl = (imageUrl && isValidImageUrlJS(imageUrl)) ? imageUrl : null;
            const imageSrc = localImagePath || validImageUrl;
            if (imageSrc) {
                imgEl.src = imageSrc;
                imgEl.style.display = 'block';
            } else {
                imgEl.style.display = 'none';
            }
            
            // Setup amount input
            const amountInput = document.getElementById('modal-card-amount-input');
            const amountRange = document.getElementById('modal-amount-range');
            const rangeInfo = document.getElementById('modal-card-range-info');
            const rangeText = document.getElementById('modal-range-text');
            const decimalWarning = document.getElementById('modal-decimal-warning');
            
            // Set amount range text
            if (isFixed) {
                amountRange.textContent = '(' + currency + ' ' + minFace.toFixed(2) + ')';
                amountInput.value = minFace;
                amountInput.readOnly = true;
                amountInput.classList.add('bg-light');
                rangeInfo.style.display = 'none';
            } else {
                amountRange.textContent = '(' + currency + ' ' + minFace.toFixed(2) + ' - ' + maxFace.toFixed(2) + ')';
                amountInput.value = '';
                amountInput.readOnly = false;
                amountInput.classList.remove('bg-light');
                rangeText.textContent = currency + ' ' + minFace.toFixed(2) + ' - ' + maxFace.toFixed(2);
                rangeInfo.style.display = 'block';
            }
            
            // Set step for decimal handling
            amountInput.step = allowDecimal ? '0.01' : '1';
            decimalWarning.style.display = allowDecimal ? 'none' : 'block';
            
            // Set min/max attributes
            amountInput.min = minFace;
            amountInput.max = maxFace;
            
            // Clear form
            document.getElementById('recipient-name').value = '';
            document.getElementById('recipient-email').value = '';
            document.getElementById('modal-amount-error').style.display = 'none';
            
            // Show modal
            $('#sendGiftCardModal').modal('show');
        });
    });
    
    // Validate amount on input
    document.getElementById('modal-card-amount-input').addEventListener('input', function() {
        validateAmount();
    });
    
    function validateAmount() {
        const amountInput = document.getElementById('modal-card-amount-input');
        const errorDiv = document.getElementById('modal-amount-error');
        const minValue = parseFloat(document.getElementById('modal-min-value').value);
        const maxValue = parseFloat(document.getElementById('modal-max-value').value);
        const allowDecimal = document.getElementById('modal-allow-decimal').value === '1';
        const amount = parseFloat(amountInput.value);
        
        errorDiv.style.display = 'none';
        
        if (!amountInput.value || isNaN(amount)) {
            return false;
        }
        
        // Check decimal
        if (!allowDecimal && !Number.isInteger(amount)) {
            errorDiv.textContent = 'Decimal values are not allowed for this gift card.';
            errorDiv.style.display = 'block';
            return false;
        }
        
        // Check minimum
        if (amount < minValue) {
            errorDiv.textContent = 'Minimum amount is $' + minValue.toFixed(2);
            errorDiv.style.display = 'block';
            return false;
        }
        
        // Check maximum
        if (amount > maxValue) {
            errorDiv.textContent = 'Maximum amount is $' + maxValue.toFixed(2);
            errorDiv.style.display = 'block';
            return false;
        }
        
        return true;
    }
    
    // Handle confirm send button
    document.getElementById('btn-confirm-send').addEventListener('click', function() {
        const form = document.getElementById('send-gift-card-form');
        const recipientName = document.getElementById('recipient-name').value.trim();
        const recipientEmail = document.getElementById('recipient-email').value.trim();
        const errorDiv = document.getElementById('modal-amount-error');
        
        // Reset error
        errorDiv.style.display = 'none';
        
        // Validate recipient name
        if (!recipientName) {
            errorDiv.textContent = 'Recipient name is required.';
            errorDiv.style.display = 'block';
            document.getElementById('recipient-name').focus();
            return;
        }
        
        // Validate recipient email
        if (!recipientEmail || !recipientEmail.includes('@')) {
            errorDiv.textContent = 'Valid recipient email is required.';
            errorDiv.style.display = 'block';
            document.getElementById('recipient-email').focus();
            return;
        }
        
        // Validate amount
        if (!validateAmount()) {
            return;
        }
        
        // All validations passed
        if (form.checkValidity()) {
            const formData = {
                skuId: parseInt(document.getElementById('modal-card-sku-id').value),
                skuName: document.getElementById('modal-card-product-name').value,
                amount: parseFloat(document.getElementById('modal-card-amount-input').value),
                recipientName: recipientName,
                recipientEmail: recipientEmail,
                minValue: parseFloat(document.getElementById('modal-min-value').value),
                maxValue: parseFloat(document.getElementById('modal-max-value').value),
                allowDecimal: document.getElementById('modal-allow-decimal').value === '1',
                currency: currentCardData?.min?.faceValueCurrency || 'USD',
            };
            
            // Close gift card modal
            $('#sendGiftCardModal').modal('hide');
            
            // Ask for Payment Method
            showPaymentMethodModal('giftcard', formData, formData.amount);
            // initiateQrPayment('giftcard', formData, formData.amount);
        } else {
            form.reportValidity();
        }
    });
    
    // Reset button state when modal closes
    $('#sendGiftCardModal').on('hidden.bs.modal', function() {
        const confirmBtn = document.getElementById('btn-confirm-send');
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Gift Card';
    });

    // =========================
    // Gift Card Slide Modal (New Flow)
    // =========================
    
    let currentGiftCardGroup = null;
    let selectedGiftCardSku = null;
    
    function openGiftCardSlideModal(groupData) {
        if (!groupData) {
            console.error('No group data provided');
            return;
        }
        
        currentGiftCardGroup = groupData;
        selectedGiftCardSku = null;
        
        // Set modal title
        const titleEl = document.getElementById('giftcard-modal-title');
        if (titleEl) {
            titleEl.textContent = 'Send ' + (groupData.productName || 'Gift Card') + ' Gift Card';
        }
        
        // Set image using local image path, fallback to API imageUrl (if valid)
        const imgEl = document.getElementById('giftcard-modal-image');
        const placeholderEl = document.getElementById('giftcard-modal-placeholder');
        if (imgEl && placeholderEl) {
            const productName = groupData.productName || '';
            const localImagePath = getGiftCardImagePathJS(productName);
            const imageUrl = groupData.imageUrl || null;
            // Only use imageUrl if it's valid (not ending with /index/)
            const validImageUrl = (imageUrl && isValidImageUrlJS(imageUrl)) ? imageUrl : null;
            const imageSrc = localImagePath || validImageUrl;
            
            if (imageSrc) {
                imgEl.src = imageSrc;
                imgEl.style.display = 'block';
                placeholderEl.style.display = 'none';
                
                // Handle image load error
                imgEl.onerror = function() {
                    this.style.display = 'none';
                    placeholderEl.style.display = 'flex';
                };
                
                // Handle successful image load
                imgEl.onload = function() {
                    this.style.display = 'block';
                    placeholderEl.style.display = 'none';
                };
            } else {
                imgEl.style.display = 'none';
                placeholderEl.style.display = 'flex';
            }
        }
        
        // Set region text
        const regionText = groupData.countryCode || 'All Regions';
        const regionEl = document.getElementById('giftcard-region-text');
        if (regionEl) {
            regionEl.textContent = regionText;
        }
        
        // Clear form
        const nameInput = document.getElementById('giftcard-recipient-name');
        const emailInput = document.getElementById('giftcard-recipient-email');
        const errorDiv = document.getElementById('giftcard-slide-error');
        const skuInput = document.getElementById('giftcard-selected-sku-id');
        const productInput = document.getElementById('giftcard-product-name');
        
        if (nameInput) nameInput.value = '';
        if (emailInput) emailInput.value = '';
        if (errorDiv) {
            errorDiv.style.display = 'none';
            errorDiv.className = 'alert alert-danger';
        }
        if (skuInput) skuInput.value = '';
        if (productInput) productInput.value = groupData.productName || '';
        
        // Render denominations
        if (groupData.variants && groupData.variants.length > 0) {
            renderGiftCardDenominations(groupData.variants);
        } else {
            console.error('No variants found in group data:', groupData);
        }
        
        // Update wallet balance
        updateGiftCardModalBalance();
        
        // Show modal - same pattern as topup modal
        const modal = document.getElementById('sendGiftCardSlideModal');
        if (!modal) {
            console.error('Modal element not found: sendGiftCardSlideModal');
            return;
        }
        
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
        
        // Add event listeners for form validation
        if (nameInput) {
            nameInput.addEventListener('input', updateGiftCardButtonState);
            nameInput.addEventListener('blur', updateGiftCardButtonState);
        }
        if (emailInput) {
            emailInput.addEventListener('input', updateGiftCardButtonState);
            emailInput.addEventListener('blur', updateGiftCardButtonState);
        }
    }
    
    function renderGiftCardDenominations(variants) {
        const gridEl = document.getElementById('giftcard-denominations-grid');
        const rangeSection = document.getElementById('giftcard-range-section');
        gridEl.innerHTML = '';
        
        // Check if we have a single variant with a range (min !== max)
        if (variants.length === 1) {
            const variant = variants[0];
            const minFace = variant.min?.faceValue || 0;
            const maxFace = variant.max?.faceValue || minFace;
            const minCharge = variant.min?.faceValueInWalletCurrency || minFace;
            const maxCharge = variant.max?.faceValueInWalletCurrency || maxFace;
            const allowDecimal = variant.allowDecimal !== false;
            
            // If it's a range, show slider/input instead of cards
            if (minFace !== maxFace && maxFace > minFace) {
                gridEl.style.display = 'none';
                rangeSection.style.display = 'block';
                
                // Set up range slider and input
                const slider = document.getElementById('giftcard-range-slider');
                const input = document.getElementById('giftcard-range-amount');
                const minHint = document.getElementById('giftcard-range-min');
                const maxHint = document.getElementById('giftcard-range-max');
                
                slider.min = minCharge;
                slider.max = maxCharge;
                slider.step = allowDecimal ? 0.01 : 1;
                slider.value = minCharge;
                
                input.min = minCharge;
                input.max = maxCharge;
                input.step = allowDecimal ? 0.01 : 1;
                input.value = minCharge;
                
                minHint.textContent = 'Min: $' + minCharge.toFixed(2);
                maxHint.textContent = 'Max: $' + maxCharge.toFixed(2);
                
                // Store variant data
                selectedGiftCardSku = variant;
                document.getElementById('giftcard-selected-sku-id').value = variant.skuId;
                
                // Sync slider and input
                slider.addEventListener('input', function() {
                    const value = parseFloat(this.value) || minCharge;
                    input.value = value.toFixed(allowDecimal ? 2 : 0);
                    if (selectedGiftCardSku) {
                        selectedGiftCardSku.customAmount = value;
                    }
                    updateGiftCardButtonState();
                });
                
                input.addEventListener('input', function() {
                    let value = parseFloat(this.value) || 0;
                    if (value < minCharge) value = minCharge;
                    if (value > maxCharge) value = maxCharge;
                    this.value = value.toFixed(allowDecimal ? 2 : 0);
                    slider.value = value;
                    if (selectedGiftCardSku) {
                        selectedGiftCardSku.customAmount = value;
                    }
                    updateGiftCardButtonState();
                });
                
                input.addEventListener('blur', function() {
                    let value = parseFloat(this.value) || minCharge;
                    if (value < minCharge) value = minCharge;
                    if (value > maxCharge) value = maxCharge;
                    this.value = value.toFixed(allowDecimal ? 2 : 0);
                    slider.value = value;
                    if (selectedGiftCardSku) {
                        selectedGiftCardSku.customAmount = value;
                    }
                    updateGiftCardButtonState();
                });
                
                // Initialize button state
                updateGiftCardButtonState();
                return;
            }
        }
        
        // Show cards for fixed amounts or multiple variants
        gridEl.style.display = 'flex';
        rangeSection.style.display = 'none';
        
        // Sort variants by face value
        const sortedVariants = [...variants].sort((a, b) => {
            const aVal = a.min?.faceValue || 0;
            const bVal = b.min?.faceValue || 0;
            return aVal - bVal;
        });
        
        // Group into rows of 3
        const rows = [];
        for (let i = 0; i < sortedVariants.length; i += 3) {
            rows.push(sortedVariants.slice(i, i + 3));
        }
        
        rows.forEach(row => {
            const rowEl = document.createElement('div');
            rowEl.className = 'figma-giftcard-denominations-row';
            
            row.forEach(variant => {
                const minFace = variant.min?.faceValue || 0;
                const maxFace = variant.max?.faceValue || minFace;
                const currency = variant.min?.faceValueCurrency || 'USD';
                // Use faceValueInWalletCurrency if available (what user pays), otherwise faceValue
                const chargeAmount = variant.min?.faceValueInWalletCurrency || minFace;
                
                // Format label - show the gift card value
                let label = variant.productName || '';
                if (minFace === maxFace) {
                    label = variant.productName + ' ' + currency + ' ' + minFace.toFixed(2);
                } else {
                    label = variant.productName + ' ' + currency + ' ' + minFace.toFixed(2) + ' - ' + maxFace.toFixed(2);
                }
                
                // Format price (what user pays from wallet)
                const priceText = '$' + chargeAmount.toFixed(2);
                
                // Format Delivered Amount
                let deliveredHtml = '';
                const minDelivered = variant.min?.deliveredAmount;
                const maxDelivered = variant.max?.deliveredAmount;
                const deliveredCurr = variant.min?.deliveryCurrencyCode || variant.max?.deliveryCurrencyCode || '';
                
                if (minDelivered !== undefined && minDelivered !== null) {
                    let deliveredText = '';
                    if (minFace === maxFace || minDelivered === maxDelivered) {
                         deliveredText = minDelivered.toFixed(2) + ' ' + deliveredCurr;
                    } else if (maxDelivered) {
                         deliveredText = minDelivered.toFixed(2) + ' - ' + maxDelivered.toFixed(2) + ' ' + deliveredCurr;
                    } else {
                         deliveredText = minDelivered.toFixed(2) + ' ' + deliveredCurr;
                    }
                    
                    deliveredHtml = `<p class="figma-giftcard-denomination-delivered" style="font-size: 11px; color: #6b7280; margin: 4px 0 0 0;">Delivered Amount: ${deliveredText}</p>`;
                }
                
                // Format Sales Tax
                let salesTaxHtml = '';
                const salesTax = variant.salesTax || 0;
                
                // Always show sales tax
                salesTaxHtml = `<p class="figma-giftcard-denomination-tax" style="font-size: 11px; color: #6b7280; margin: 4px 0 0 0;">Sales Tax: $${salesTax.toFixed(2)}</p>`;
                
                const itemEl = document.createElement('div');
                itemEl.className = 'figma-giftcard-denomination-item';
                itemEl.setAttribute('data-sku-id', variant.skuId);
                itemEl.setAttribute('data-variant', JSON.stringify(variant));
                
                itemEl.innerHTML = `
                    <p class="figma-giftcard-denomination-label">${label}</p>
                    <p class="figma-giftcard-denomination-price">${priceText}</p>
                    ${deliveredHtml}
                    ${salesTaxHtml}
                `;
                
                itemEl.addEventListener('click', function() {
                    // Remove selected class from all items
                    document.querySelectorAll('.figma-giftcard-denomination-item').forEach(el => {
                        el.classList.remove('selected');
                    });
                    
                    // Add selected class to clicked item
                    this.classList.add('selected');
                    
                    // Store selected SKU
                    selectedGiftCardSku = JSON.parse(this.getAttribute('data-variant'));
                    document.getElementById('giftcard-selected-sku-id').value = selectedGiftCardSku.skuId;
                    
                    // Update button state
                    updateGiftCardButtonState();
                });
                
                rowEl.appendChild(itemEl);
            });
            
            gridEl.appendChild(rowEl);
        });
        
        // Initialize button state
        updateGiftCardButtonState();
    }
    
    // Function to update button state based on form validation
    function updateGiftCardButtonState() {
        const nameInput = document.getElementById('giftcard-recipient-name');
        const emailInput = document.getElementById('giftcard-recipient-email');
        const btn = document.getElementById('btn-confirm-giftcard-slide');
        
        const hasName = nameInput && nameInput.value.trim().length > 0;
        const hasEmail = emailInput && emailInput.value.trim().length > 0 && emailInput.value.includes('@');
        const hasSelection = selectedGiftCardSku !== null;
        
        // For range input, also check if value is valid
        const rangeSection = document.getElementById('giftcard-range-section');
        const rangeInput = document.getElementById('giftcard-range-amount');
        if (rangeSection && rangeSection.style.display !== 'none' && rangeInput) {
            const rangeValue = parseFloat(rangeInput.value);
            const min = parseFloat(rangeInput.min);
            const max = parseFloat(rangeInput.max);
            const hasValidRange = !isNaN(rangeValue) && rangeValue >= min && rangeValue <= max;
            if (!hasValidRange) {
                hasSelection = false;
            }
        }
        
        if (hasName && hasEmail && hasSelection) {
            btn.disabled = false;
            btn.classList.add('enabled');
        } else {
            btn.disabled = true;
            btn.classList.remove('enabled');
        }
    }
    
    // Close gift card slide modal handlers
    document.getElementById('closeGiftCardSlideModal').addEventListener('click', function() {
        closeGiftCardSlideModal();
    });
    
    document.getElementById('sendGiftCardSlideModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeGiftCardSlideModal();
        }
    });
    
    function closeGiftCardSlideModal() {
        const modal = document.getElementById('sendGiftCardSlideModal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
        currentGiftCardGroup = null;
        selectedGiftCardSku = null;
        
        // Reset button state
        const btn = document.getElementById('btn-confirm-giftcard-slide');
        if (btn) {
            btn.disabled = true;
            btn.classList.remove('enabled');
        }
    }
    
    // Set up gift card item click handlers (after functions are defined)
    function setupGiftCardClickHandlers() {
        // Direct handlers - attach to each gift card item
        function attachHandlers() {
            document.querySelectorAll('.figma-gift-card-item').forEach(function(item) {
                if (!item.hasAttribute('data-handler-attached')) {
                    item.setAttribute('data-handler-attached', 'true');
                    item.style.cursor = 'pointer';
                    
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        console.log('Gift card clicked!');
                        try {
                            const groupDataStr = this.getAttribute('data-group');
                            console.log('Data string:', groupDataStr ? 'Found' : 'Not found');
                            if (groupDataStr) {
                                const groupData = JSON.parse(groupDataStr);
                                console.log('Opening modal with:', groupData.productName);
                                openGiftCardSlideModal(groupData);
                            } else {
                                console.error('No data-group attribute found');
                            }
                        } catch (error) {
                            console.error('Error in gift card click handler:', error);
                        }
                        return false;
                    });
                }
            });
        }
        
        // Try immediately
        attachHandlers();
        
        // Also try after a delay in case elements aren't ready yet
        setTimeout(attachHandlers, 100);
        setTimeout(attachHandlers, 500);
        setTimeout(attachHandlers, 1000);
        
        // Event delegation as backup
        document.addEventListener('click', function(e) {
            const giftCardItem = e.target.closest('.figma-gift-card-item');
            if (giftCardItem && !giftCardItem.hasAttribute('data-handler-attached')) {
                console.log('Delegation handler triggered');
                e.preventDefault();
                e.stopPropagation();
                try {
                    const groupDataStr = giftCardItem.getAttribute('data-group');
                    if (groupDataStr) {
                        const groupData = JSON.parse(groupDataStr);
                        openGiftCardSlideModal(groupData);
                    }
                } catch (error) {
                    console.error('Error handling gift card click:', error);
                }
            }
        });
    }
    
    // Set up handlers
    setupGiftCardClickHandlers();
    
    // Handle confirm gift card slide button
    document.getElementById('btn-confirm-giftcard-slide').addEventListener('click', function() {
        const recipientName = document.getElementById('giftcard-recipient-name').value.trim();
        const recipientEmail = document.getElementById('giftcard-recipient-email').value.trim();
        const errorDiv = document.getElementById('giftcard-slide-error');
        const confirmBtn = document.getElementById('btn-confirm-giftcard-slide');
        
        // Reset error
        errorDiv.style.display = 'none';
        
        // Validate recipient name
        if (!recipientName) {
            errorDiv.textContent = 'Recipient name is required.';
            errorDiv.style.display = 'block';
            document.getElementById('giftcard-recipient-name').focus();
            return;
        }
        
        // Validate recipient email
        if (!recipientEmail || !recipientEmail.includes('@')) {
            errorDiv.textContent = 'Valid recipient email is required.';
            errorDiv.style.display = 'block';
            document.getElementById('giftcard-recipient-email').focus();
            return;
        }
        
        // Check if using range input
        const rangeSection = document.getElementById('giftcard-range-section');
        const rangeInput = document.getElementById('giftcard-range-amount');
        let chargeAmount = 0;
        let minFace = 0;
        let maxFace = 0;
        let currency = 'USD';
        let allowDecimal = true;
        let skuId = 0;
        
        if (rangeSection && rangeSection.style.display !== 'none' && rangeInput && selectedGiftCardSku) {
            // Range-based card
            chargeAmount = parseFloat(rangeInput.value) || 0;
            minFace = selectedGiftCardSku.min?.faceValue || 0;
            maxFace = selectedGiftCardSku.max?.faceValue || minFace;
            currency = selectedGiftCardSku.min?.faceValueCurrency || 'USD';
            allowDecimal = selectedGiftCardSku.allowDecimal !== false;
            skuId = selectedGiftCardSku.skuId;
            
            // Validate range
            const minCharge = selectedGiftCardSku.min?.faceValueInWalletCurrency || minFace;
            const maxCharge = selectedGiftCardSku.max?.faceValueInWalletCurrency || maxFace;
            
            if (chargeAmount < minCharge || chargeAmount > maxCharge) {
                errorDiv.textContent = 'Amount must be between $' + minCharge.toFixed(2) + ' and $' + maxCharge.toFixed(2);
                errorDiv.style.display = 'block';
                return;
            }
        } else {
            // Fixed denomination card
            if (!selectedGiftCardSku) {
                errorDiv.textContent = 'Please select a gift card amount.';
                errorDiv.style.display = 'block';
                return;
            }
            
            minFace = selectedGiftCardSku.min?.faceValue || 0;
            maxFace = selectedGiftCardSku.max?.faceValue || minFace;
            // Use faceValueInWalletCurrency if available (what user pays), otherwise faceValue
            chargeAmount = selectedGiftCardSku.min?.faceValueInWalletCurrency || minFace;
            currency = selectedGiftCardSku.min?.faceValueCurrency || 'USD';
            allowDecimal = selectedGiftCardSku.allowDecimal !== false;
            skuId = selectedGiftCardSku.skuId;
        }
        
        const formData = {
            skuId: skuId,
            skuName: selectedGiftCardSku?.skuName || currentGiftCardGroup.productName,
            amount: chargeAmount,
            recipientName: recipientName,
            recipientEmail: recipientEmail,
            minValue: minFace,
            maxValue: maxFace,
            allowDecimal: allowDecimal,
            currency: currency,
        };
        
        // Close gift card slide modal
        closeGiftCardSlideModal();
            
        // Ask for Payment Method (similar to topup)
        showPaymentMethodModal('giftcard', formData, formData.amount);
    });
    

    // =========================
    // Mobile Topups Integration
    // =========================

    // Handle topup send button clicks (use event delegation so it works for dynamically loaded items)
    document.addEventListener('click', function(event) {
        var target = event.target.closest('.btn-send-topup');
        if (!target) {
            return;
        }

        currentTopupProduct = JSON.parse(target.getAttribute('data-product'));

        // Set initial price range in modal from the card the user clicked
        var initialPrice = target.getAttribute('data-price');
        var priceRangeElInitial = document.getElementById('topup-price-range');
        if (priceRangeElInitial) {
            priceRangeElInitial.textContent = initialPrice || '';
        }

            // Reset state
            currentTopupSku = null;
            document.getElementById('topup-mobile').value = '';
            document.getElementById('topup-email').value = '';
            document.getElementById('topup-amount').value = '';
            document.getElementById('topup-error').style.display = 'none';
            document.getElementById('topup-success').style.display = 'none';
            
            // Hide delivered amount
            const deliveredAmountEl = document.getElementById('topup-delivered-amount');
            if (deliveredAmountEl) {
                deliveredAmountEl.style.display = 'none';
            }
            
            // Reset button state
            const btn = document.getElementById('btn-confirm-topup');
            if (btn) {
                btn.disabled = true;
                btn.classList.remove('enabled');
            }

            // Reset amount display state
            const amountInputWrapper = document.getElementById('topup-amount-input-wrapper');
            const fixedAmountDisplay = document.getElementById('topup-fixed-amount');
            if (amountInputWrapper) amountInputWrapper.style.display = 'flex';
            if (fixedAmountDisplay) fixedAmountDisplay.style.display = 'none';

            // Populate product info
            const operatorName = currentTopupProduct.operatorName || currentTopupProduct.productName || 'Topup Product';
            const countryName = currentTopupProduct.countryName || currentTopupProduct.countryCode || '';
            
            document.getElementById('topup-product-name').textContent = operatorName;
            document.getElementById('topup-operator-info').textContent = countryName;

            document.getElementById('topup-product-id').value = currentTopupProduct.productId || '';
            document.getElementById('topup-country-code').value = currentTopupProduct.countryCode || '';

            // Show modal - slide in from right
            const modal = document.getElementById('sendTopupModal');
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';

            // Show loading indicator
            const loadingOverlay = document.getElementById('topup-loading-overlay');
            if (loadingOverlay) {
                loadingOverlay.classList.add('show');
            }

            // Load SKU for this product from backend (mirrors Node /api/topups/skus)
            const skuUrl = '{{ route("digital-items.topups-skus") }}' + '?productId=' + encodeURIComponent(currentTopupProduct.productId);
            document.getElementById('topup-mobile-format').textContent = '';
            document.getElementById('topup-amount-range').textContent = '';

            fetch(skuUrl)
                .then(response => response.json())
                .then(data => {
                    // Hide loading indicator
                    if (loadingOverlay) {
                        loadingOverlay.classList.remove('show');
                    }

                    if (!data.success || !data.skus || !data.skus.length) {
                        throw new Error(data.message || 'Could not load topup details');
                    }

                    currentTopupSku = data.skus[0];

                    // Use faceValueInWalletCurrency for wallet charge amount
                    const minFace = currentTopupSku.min?.faceValueInWalletCurrency || 0;
                    const maxFace = currentTopupSku.max?.faceValueInWalletCurrency || 0;

                    document.getElementById('topup-min-value').value = minFace || '';
                    document.getElementById('topup-max-value').value = maxFace || '';

                    // Update price range display
                    const priceRangeEl = document.getElementById('topup-price-range');
                    if (minFace && maxFace && maxFace > 0 && minFace !== maxFace) {
                        priceRangeEl.textContent = '$' + minFace.toFixed(2) + ' - $' + maxFace.toFixed(2);
                    } else if (minFace && (!maxFace || maxFace === minFace)) {
                        priceRangeEl.textContent = '$' + minFace.toFixed(2);
                    }

                    // Update Delivered Amount display
                    const deliveredAmountEl = document.getElementById('topup-delivered-amount');
                    const deliveredTextEl = document.getElementById('topup-delivered-text');
                    const minDelivered = currentTopupSku.min?.deliveredAmount;
                    const maxDelivered = currentTopupSku.max?.deliveredAmount;
                    const deliveredCurrency = currentTopupSku.min?.deliveryCurrencyCode || currentTopupSku.max?.deliveryCurrencyCode || currentTopupSku.min?.faceValueCurrency || '';
                    
                    if (minDelivered !== undefined && minDelivered !== null && deliveredCurrency) {
                        let deliveredText = '';
                        if (minDelivered === maxDelivered || !maxDelivered) {
                            deliveredText = minDelivered.toFixed(2) + ' ' + deliveredCurrency;
                        } else if (maxDelivered) {
                            deliveredText = minDelivered.toFixed(2) + ' - ' + maxDelivered.toFixed(2) + ' ' + deliveredCurrency;
                        } else {
                            deliveredText = minDelivered.toFixed(2) + ' ' + deliveredCurrency;
                        }
                        
                        if (deliveredTextEl) {
                            deliveredTextEl.textContent = deliveredText;
                        }
                        if (deliveredAmountEl) {
                            deliveredAmountEl.style.display = 'block';
                        }
                    } else {
                        if (deliveredAmountEl) {
                            deliveredAmountEl.style.display = 'none';
                        }
                    }

                    // Update Sales Tax display
                    const salesTaxEl = document.getElementById('topup-sales-tax');
                    const salesTaxTextEl = document.getElementById('topup-sales-tax-text');
                    const salesTax = currentTopupSku.salesTax || 0;
                    
                    // Always show sales tax, even if it's 0
                    if (salesTaxTextEl) {
                        salesTaxTextEl.textContent = '$' + salesTax.toFixed(2);
                    }
                    if (salesTaxEl) {
                        salesTaxEl.style.display = 'block';
                    }



                    // Handle amount input vs fixed amount display
                    const isFixedAmount = minFace > 0 && maxFace > 0 && minFace === maxFace;
                    
                    if (isFixedAmount) {
                        // Show fixed amount display, hide input
                        if (amountInputWrapper) amountInputWrapper.style.display = 'none';
                        if (fixedAmountDisplay) {
                            fixedAmountDisplay.style.display = 'flex';
                            document.getElementById('topup-fixed-amount-value').textContent = '$' + minFace.toFixed(2);
                        }
                        // Set the amount value for form submission
                        document.getElementById('topup-amount').value = minFace.toFixed(2);
                    } else {
                        // Show input, hide fixed amount display
                        if (amountInputWrapper) amountInputWrapper.style.display = 'flex';
                        if (fixedAmountDisplay) fixedAmountDisplay.style.display = 'none';
                        
                        // Update amount range hint
                        const amountRangeEl = document.getElementById('topup-amount-range');
                        if (minFace && maxFace && maxFace > 0 && minFace !== maxFace) {
                            amountRangeEl.textContent = 'Min: ' + minFace.toFixed(2) + ', Max: ' + maxFace.toFixed(2);
                        } else if (minFace) {
                            amountRangeEl.textContent = 'Min: ' + minFace.toFixed(2);
                        } else {
                            amountRangeEl.textContent = 'Enter amount';
                        }
                    }

                    // Phone format helper
                    const formatEl = document.getElementById('topup-mobile-format');
                    const localLen = currentTopupSku.localPhoneNumberLength;
                    const prefixes = currentTopupSku.internationalCountryCode || [];
                    if (localLen && prefixes && prefixes.length) {
                        const example = prefixes[0] + 'X'.repeat(localLen);
                        const prefixText = prefixes.join(', ');
                        formatEl.textContent = 'Format: ' + prefixText + ' + ' + localLen + ' digits. Example: ' + example;
                    } else {
                        formatEl.textContent = 'Enter in international format without + prefix (digits only).';
                    }
                    
                    // Initialize button state after SKU is loaded
                    updateTopupButtonState();
                })
                .catch(error => {
                    console.error('Topup SKU load error:', error);
                    
                    // Hide loading indicator
                    if (loadingOverlay) {
                        loadingOverlay.classList.remove('show');
                    }
                    
                    const errDiv = document.getElementById('topup-error');
                    errDiv.textContent = 'We cannot display this at the moment, please try again later.';
                    errDiv.style.display = 'block';
                });
            
            // Add event listeners for form validation
            const mobileInput = document.getElementById('topup-mobile');
            const emailInput = document.getElementById('topup-email');
            const amountInput = document.getElementById('topup-amount');
            
            if (mobileInput) {
                mobileInput.addEventListener('input', updateTopupButtonState);
                mobileInput.addEventListener('blur', updateTopupButtonState);
            }
            if (emailInput) {
                emailInput.addEventListener('input', updateTopupButtonState);
                emailInput.addEventListener('blur', updateTopupButtonState);
            }
            if (amountInput) {
                amountInput.addEventListener('input', updateTopupButtonState);
                amountInput.addEventListener('blur', updateTopupButtonState);
            }
            
            // Initialize button state
            updateTopupButtonState();
    });

    // Close modal handlers
    document.getElementById('closeTopupModal').addEventListener('click', function() {
        closeTopupModal();
    });

    document.getElementById('sendTopupModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeTopupModal();
        }
    });

    function closeTopupModal() {
        const modal = document.getElementById('sendTopupModal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
        
        // Reset button state
        const btn = document.getElementById('btn-confirm-topup');
        if (btn) {
            btn.disabled = true;
            btn.classList.remove('enabled');
        }
    }
    
    // Function to update button state based on form validation
    function updateTopupButtonState() {
        const mobileInput = document.getElementById('topup-mobile');
        const emailInput = document.getElementById('topup-email');
        const amountInput = document.getElementById('topup-amount');
        const btn = document.getElementById('btn-confirm-topup');
        
        if (!mobileInput || !emailInput || !amountInput || !btn) {
            return;
        }
        
        const mobile = mobileInput.value.trim();
        const email = emailInput.value.trim();
        const amountStr = amountInput.value.trim();
        
        const hasMobile = mobile.length > 0;
        const hasEmail = email.length > 0 && email.includes('@');
        const hasAmount = amountStr.length > 0 && !isNaN(parseFloat(amountStr)) && parseFloat(amountStr) > 0;
        
        // Check if SKU is loaded
        const hasSku = currentTopupSku !== null;
        
        // Validate amount range if min/max values exist
        let amountValid = hasAmount;
        if (hasAmount && hasSku) {
            const amount = parseFloat(amountStr);
            const minValue = parseFloat(document.getElementById('topup-min-value').value || '0');
            const maxValue = parseFloat(document.getElementById('topup-max-value').value || '0');
            
            if (minValue && amount < minValue) {
                amountValid = false;
            }
            if (maxValue && maxValue > 0 && amount > maxValue) {
                amountValid = false;
            }
        }
        
        if (hasMobile && hasEmail && amountValid && hasSku) {
            btn.disabled = false;
            btn.classList.add('enabled');
        } else {
            btn.disabled = true;
            btn.classList.remove('enabled');
        }
    }

    function validateTopupForm() {
        const mobile = document.getElementById('topup-mobile').value.trim();
        const email = document.getElementById('topup-email').value.trim();
        const amountStr = document.getElementById('topup-amount').value.trim();
        const errorDiv = document.getElementById('topup-error');

        errorDiv.style.display = 'none';
        errorDiv.className = 'alert alert-danger';

        if (!mobile) {
            errorDiv.textContent = 'Mobile number is required.';
            errorDiv.style.display = 'block';
            return false;
        }

        if (!/^[0-9]+$/.test(mobile)) {
            errorDiv.textContent = 'Mobile number should contain only digits (no + or spaces).';
            errorDiv.style.display = 'block';
            return false;
        }

        if (!email || !email.includes('@')) {
            errorDiv.textContent = 'A valid email address is required.';
            errorDiv.style.display = 'block';
            return false;
        }

        const amount = parseFloat(amountStr);
        if (!amountStr || isNaN(amount) || amount <= 0) {
            errorDiv.textContent = 'Valid amount is required.';
            errorDiv.style.display = 'block';
            return false;
        }

        const minValue = parseFloat(document.getElementById('topup-min-value').value || '0');
        const maxValue = parseFloat(document.getElementById('topup-max-value').value || '0');

        if (minValue && amount < minValue) {
            errorDiv.textContent = 'Amount must be at least ' + minValue.toFixed(2) + '.';
            errorDiv.style.display = 'block';
            return false;
        }
        if (maxValue && maxValue > 0 && amount > maxValue) {
            errorDiv.textContent = 'Amount must not exceed ' + maxValue.toFixed(2) + '.';
            errorDiv.style.display = 'block';
            return false;
        }

        // Phone format validation if SKU metadata available
        if (currentTopupSku && currentTopupSku.localPhoneNumberLength && currentTopupSku.internationalCountryCode && currentTopupSku.internationalCountryCode.length > 0) {
            const allowedPrefixes = currentTopupSku.internationalCountryCode;
            const localLength = currentTopupSku.localPhoneNumberLength;

            const matchesAnyPrefix = allowedPrefixes.some(function(prefix) {
                if (!mobile.startsWith(prefix)) return false;
                const localPartLength = mobile.length - prefix.length;
                return localPartLength === localLength;
            });

            if (!matchesAnyPrefix) {
                const prefixesText = allowedPrefixes.join(', ');
                errorDiv.textContent =
                    'Mobile number format is invalid for this operator. It must start with one of: ' +
                    prefixesText + ' and have exactly ' + localLength + ' digits after the prefix.';
                errorDiv.style.display = 'block';
                return false;
            }
        }

        return true;
    }

    // Handle confirm topup button
    document.getElementById('btn-confirm-topup').addEventListener('click', function() {
        const errorDiv = document.getElementById('topup-error');
        const successDiv = document.getElementById('topup-success');

        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';

        if (!currentTopupProduct || !currentTopupSku) {
            errorDiv.textContent = 'Topup details are not loaded yet. Please try again.';
            errorDiv.style.display = 'block';
            return;
        }

        if (!validateTopupForm()) {
            return;
        }

        const payload = {
            skuId: parseInt(document.getElementById('topup-sku-id').value || currentTopupSku.skuId),
            productId: currentTopupProduct.productId,
            productName: currentTopupProduct.productName,
            mobile: document.getElementById('topup-mobile').value.trim(),
            email: document.getElementById('topup-email').value.trim(),
            amount: parseFloat(document.getElementById('topup-amount').value.trim()),
            countryCode: currentTopupProduct.countryCode || null,
            minValue: parseFloat(document.getElementById('topup-min-value').value || '0') || null,
            maxValue: parseFloat(document.getElementById('topup-max-value').value || '0') || null,
            currency: 'USD',
        };

        // Set SKU id hidden for completeness
        document.getElementById('topup-sku-id').value = payload.skuId;

        // Close topup modal
        closeTopupModal();

        // Ask for Payment Method
        showPaymentMethodModal('topup', payload, payload.amount);
        // initiateQrPayment('topup', payload, payload.amount);
    });
    // QR Payment Variables
    let qrCountdownTimer = null;
    let qrPollInterval = null;
    let qrPollStopTimer = null;
    let qrTimeLeft = 120; // 2 minutes
    let lastQrOrderId = null;
    let currentTransactionType = null;
    let currentTransactionData = null;
    let pendingPaymentData = null;

    // Check if we're in POS context (opened from POS or on POS page)
    function isInPosContext() {
        // Check if opened from POS window (most reliable check)
        if (window.opener && window.opener.location && window.opener.location.href.includes('pos')) {
            return true;
        }
        // Check if we're on POS page itself
        if (window.location.href.includes('/pos')) {
            return true;
        }
        // Don't rely on localStorage alone as it can persist across sessions
        // Only use it if we also have window.opener (opened from POS)
        if (window.opener && localStorage.getItem('pos_context') === 'true') {
            return true;
        }
        return false;
    }

    // Add digital item to POS cart
    function addDigitalItemToPosCart(type, payload, amount) {
        // Store in localStorage for POS to pick up
        var digitalItems = JSON.parse(localStorage.getItem('pos_digital_items') || '[]');
        
        var cartItem = {
            type: type, // 'giftcard' or 'topup'
            payload: payload,
            amount: amount,
            timestamp: Date.now()
        };
        
        digitalItems.push(cartItem);
        localStorage.setItem('pos_digital_items', JSON.stringify(digitalItems));
        
        // Try to communicate with POS window if opened from POS
        if (window.opener && typeof window.opener.addDigitalItemToCart === 'function') {
            window.opener.addDigitalItemToCart(cartItem);
        }
        
        // Show success message
        if (typeof toastr !== 'undefined') {
            toastr.success('Item added to POS cart. Complete payment in POS to send.');
        } else {
            alert('Item added to POS cart. Complete payment in POS to send.');
        }
        
        // Close modals
        $('#payment-method-modal').modal('hide');
        
        // Optionally redirect to POS or close window
        if (window.opener) {
            // Focus on POS window
            window.opener.focus();
            // Optionally close this window
            // window.close();
        } else {
            // Only redirect to POS if we're actually in POS context
            // Otherwise, stay on digital items page (user can complete payment here)
            if (isInPosContext()) {
                window.location.href = '{{ route("sale.pos") }}';
            }
            // If not in POS context, don't redirect - let user complete payment on this page
        }
    }

    // --- Payment Method Selection Helper ---
    function showPaymentMethodModal(type, payload, amount) {
        pendingPaymentData = { type, payload, amount };
        
        // If in POS context, add to cart instead of showing payment modal
        if (isInPosContext()) {
            addDigitalItemToPosCart(type, payload, amount);
            return;
        }
        
        $('#payment-method-modal').modal('show');
    }

    // Handle Payment Method Selection
    $('#btn-pay-offline').on('click', function() {
        if (!pendingPaymentData) return;
        $('#payment-method-modal').modal('hide');
        
        // If in POS context, add to cart
        if (isInPosContext()) {
            addDigitalItemToPosCart(pendingPaymentData.type, pendingPaymentData.payload, pendingPaymentData.amount);
            return;
        }
        
        processOfflinePayment(pendingPaymentData.type, pendingPaymentData.payload);
    });

    $('#btn-pay-stripe').on('click', function() {
        if (!pendingPaymentData) return;
        $('#payment-method-modal').modal('hide');
        
        // If in POS context, add to cart
        if (isInPosContext()) {
            addDigitalItemToPosCart(pendingPaymentData.type, pendingPaymentData.payload, pendingPaymentData.amount);
            return;
        }
        
        initiateQrPayment(pendingPaymentData.type, pendingPaymentData.payload, pendingPaymentData.amount);
    });

    function processOfflinePayment(type, payload) {
        // Direct processing skipping QR flow
        showGlobalProcessing('Processing your digital item...');

        // Slight delay to allow UI to render overlay
        setTimeout(function() {
            if (type === 'giftcard') {
                processGiftCardPurchase(payload);
            } else if (type === 'topup') {
                processTopupPurchase(payload);
            }
        }, 500);
    }

    // Helper: Format seconds to MM:SS
    function formatTime(sec) {
        var m = Math.floor(sec / 60);
        var s = sec % 60;
        return (m < 10 ? '0' + m : '' + m) + ':' + (s < 10 ? '0' + s : '' + s);
    }

    // Start QR Countdown
    function startQrCountdown(onExpire) {
        if (qrCountdownTimer) {
            clearInterval(qrCountdownTimer);
        }
        
        qrTimeLeft = 120;
        $('#qr-timer').text(formatTime(qrTimeLeft));
        
        qrCountdownTimer = setInterval(function() {
            qrTimeLeft -= 1;
            if (qrTimeLeft <= 0) {
                clearInterval(qrCountdownTimer);
                qrCountdownTimer = null;
                $('#qr-timer').text('00:00');
                if (typeof onExpire === 'function') onExpire();
                return;
            }
            $('#qr-timer').text(formatTime(qrTimeLeft));
        }, 1000);
    }
    
    // Clear QR Timers
    function clearQrTimers() {
        if (qrCountdownTimer) {
            clearInterval(qrCountdownTimer);
            qrCountdownTimer = null;
        }
        clearPollingTimers();
    }
    
    // Clear Polling Timers
    function clearPollingTimers() {
        if (qrPollInterval) {
            clearInterval(qrPollInterval);
            qrPollInterval = null;
        }
        if (qrPollStopTimer) {
            clearTimeout(qrPollStopTimer);
            qrPollStopTimer = null;
        }
    }
    
    // Initiate QR Payment
    function initiateQrPayment(type, data, amount) {
        currentTransactionType = type;
        currentTransactionData = data;
        
        var orderId = 'POS-' + Date.now();
        // Store order_id in transaction data for later use
        currentTransactionData.stripe_order_id = orderId;
        var subdomain = '{{ $subdomain ?? "" }}';
        
        // Show QR modal
        $('#qr-payment-modal').modal('show');
        $('#qr-payment-amount').text('$' + amount.toFixed(2));
        $('#qr-payment-img').attr('src', '');
        $('#qr-order-id').text('Order: ' + orderId);
        $('#qr-status').html('<span class="text-info"><i class="fa fa-spinner fa-spin mr-1"></i> Awaiting Payment...</span>').show();
        $('#qr-retry-btn').hide();
        $('#qr-timer').text('02:00');
        
        // Create Transaction
        $.ajax({
            url: '/create-stripe-transaction',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: { 
                order_id: orderId, 
                amount: amount, 
                currency: data.currency || 'USD',
                transaction_type: type, // 'giftcard' or 'topup'
                transaction_data: data // Pass the full transaction data
            },
            success: function(response) {
                if (response.success) {
                    var paymentUrl = "{{ route('payment.qr_stripe', '') }}/" + orderId;
                    var qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" + encodeURIComponent(paymentUrl);
                    
                    $('#qr-payment-img').attr('src', qrUrl);
                    startQrCountdown(function() { regenerateQr(amount); });
                    startPolling(orderId);
                } else {
                    $('#qr-status').html('<span class="text-danger">Error: ' + (response.error || 'Failed to create transaction') + '</span>');
                    $('#qr-retry-btn').show();
                }
            },
            error: function(xhr) {
                $('#qr-status').html('<span class="text-danger">Network Error</span>');
                $('#qr-retry-btn').show();
            }
        });
        
        // Bind retry button to regeneration
        $('#qr-retry-btn').off('click').on('click', function() {
            regenerateQr(amount);
        });
    }
    
    // Regenerate QR
    function regenerateQr(amount) {
        var orderId = 'POS-' + Date.now();
        var currency = currentTransactionData?.currency || 'USD';
        
        // Update order_id in transaction data
        if (currentTransactionData) {
            currentTransactionData.stripe_order_id = orderId;
        }
        
        clearQrTimers();
        $('#qr-payment-img').attr('src', '');
        $('#qr-order-id').text('Order: ' + orderId);
        $('#qr-status').html('<span class="text-info"><i class="fa fa-spinner fa-spin mr-1"></i> Awaiting Payment...</span>').show();
        $('#qr-retry-btn').hide();
        $('#qr-timer').text('02:00');
        
        $.ajax({
            url: '/create-stripe-transaction',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: { 
                order_id: orderId, 
                amount: amount, 
                currency: currency,
                transaction_type: currentTransactionType, // 'giftcard' or 'topup'
                transaction_data: currentTransactionData // Pass the full transaction data
            },
            success: function(response) {
                if (response.success) {
                    var paymentUrl = "{{ route('payment.qr_stripe', '') }}/" + orderId;
                    var qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" + encodeURIComponent(paymentUrl);
                    
                    $('#qr-payment-img').attr('src', qrUrl);
                    startQrCountdown(function() { regenerateQr(amount); });
                    startPolling(orderId);
                } else {
                    $('#qr-status').html('<span class="text-danger">Error: ' + (response.error || 'Refresh Failed') + '</span>');
                    $('#qr-retry-btn').show();
                }
            },
            error: function() {
                $('#qr-status').html('<span class="text-danger">Network Error</span>');
                $('#qr-retry-btn').show();
            }
        });
    }
    
    // Poll for status
    function startPolling(orderId) {
        clearPollingTimers();
        lastQrOrderId = orderId;
        
        qrPollInterval = setInterval(function() {
            $.ajax({
                url: '/stripe-transaction-status/' + orderId,
                type: 'GET',
                success: function(statusResponse) {
                    if (statusResponse.success) {
                        var status = statusResponse.transaction.status;
                        var $status = $('#qr-status');
                        
                        if (status === 'completed') {
                            $status.html('<span class="text-success"><i class="fa fa-check-circle mr-1"></i> Payment Completed</span>');
                            $('#qr-retry-btn').hide();
                            clearPollingTimers();
                            
                            // Close QR Modal and Show Global Loading
                            $('#qr-payment-modal').modal('hide');
                            showGlobalProcessing('Processing your digital item...');
                            
                            // Proceed with purchase logic
                            processPurchase();
                            
                        } else if (status === 'failed' || status === 'declined' || status === 'error') {
                            $status.html('<span class="text-danger"><i class="fa fa-times-circle mr-1"></i> Payment Failed</span>');
                            $('#qr-retry-btn').show();
                        } else {
                            // Pending
                        }
                    }
                }
            });
        }, 2000);
        
        // Stop polling after 3 minutes (matches user request "waits for payment for 3 minutes")
        qrPollStopTimer = setTimeout(function() {
            if (qrPollInterval) { clearInterval(qrPollInterval); qrPollInterval = null; }
            $('#qr-status').html('<span class="text-danger">Timeout: Payment not received</span>');
            $('#qr-retry-btn').show();
        }, 180000); // 3 minutes
    }

    // Process Purchase Logic
    function processPurchase() {
        if (!currentTransactionType || !currentTransactionData) return;
        
        if (currentTransactionType === 'giftcard') {
            processGiftCardPurchase(currentTransactionData);
        } else if (currentTransactionType === 'topup') {
            processTopupPurchase(currentTransactionData);
        }
    }
    
    function processGiftCardPurchase(formData) {
        updateGlobalProcessingText('Sending Gift Card to ' + formData.recipientEmail);

        fetch('{{ route("digital-items.purchase-gift-card") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            hideGlobalProcessing();
            if (data.success) {
                loadWalletBalance();
                showSuccessModal('Gift Card Sent', 'Gift card sent successfully to ' + formData.recipientEmail);
                if (typeof toastr !== 'undefined') toastr.success('Gift card sent successfully');
            } else {
                showErrorModal('Failed', data.error || 'Failed to purchase gift card.');
            }
        })
        .catch(error => {
            hideGlobalProcessing();
            console.error('Purchase error:', error);
            showErrorModal('Error', 'Network or Server Error occurred.');
        });
    }

    function processTopupPurchase(payload) {
        updateGlobalProcessingText('Sending Topup...');
        
        fetch('{{ route("digital-items.topups-send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify(payload),
        })
        .then(response => response.json())
        .then(data => {
            hideGlobalProcessing();
            if (data.success) {
                loadWalletBalance();
                showSuccessModal('Topup Sent', data.message || 'Topup sent successfully!');
                if (typeof toastr !== 'undefined') toastr.success(data.message || 'Topup sent successfully!');
            } else {
                showErrorModal('Failed', data.error || 'Failed to send topup.');
            }
        })
        .catch(function(error) {
            hideGlobalProcessing();
            console.error('Topup send error:', error);
            showErrorModal('Error', 'Network or Server Error occurred.');
        });
    }

    // --- Modern Full Screen Loading Helpers ---
    function showGlobalProcessing(text) {
        if ($('#global-processing-overlay').length === 0) {
            $('body').append(
                '<div id="global-processing-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; ' +
                'background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(5px); z-index: 9999; display: flex; ' +
                'flex-direction: column; justify-content: center; align-items: center; transition: opacity 0.3s ease;">' +
                '<div class="spinner-border text-primary" role="status" style="width: 4rem; height: 4rem; margin-bottom: 24px;">' +
                '<span class="sr-only">Loading...</span></div>' +
                '<h3 id="global-processing-text" style="color: var(--Greyscale-900, #030712); font-weight: 600;">Processing...</h3>' +
                '</div>'
            );
        }
        $('#global-processing-text').text(text);
        $('#global-processing-overlay').fadeIn(300);
    }
    
    function updateGlobalProcessingText(text) {
        $('#global-processing-text').text(text);
    }

    function hideGlobalProcessing() {
        $('#global-processing-overlay').fadeOut(300);
    }

    // --- Modern Success Modal Helper ---
    function showSuccessModal(title, message) {
        if ($('#modern-success-modal').length === 0) {
            $('body').append(
                '<div class="modal fade" id="modern-success-modal" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">' +
                '<div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 400px;">' +
                '<div class="modal-content" style="border-radius: 24px; padding: 32px; text-align: center; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">' +
                '<div style="font-size: 64px; color: #22C55E; margin-bottom: 16px;"><i class="fa fa-check-circle"></i></div>' +
                '<h3 class="modal-title" style="font-weight: 700; margin-bottom: 12px; color: #111827;">Success</h3>' +
                '<p class="modal-message" style="color: #6B7280; font-size: 16px; margin-bottom: 24px;">Action completed successfully.</p>' +
                '<button type="button" class="btn product-add-btn btn-block" data-dismiss="modal" style="justify-content: center;">Close</button>' +
                '</div></div></div>'
            );
        }
        $('#modern-success-modal .modal-title').text(title);
        $('#modern-success-modal .modal-message').text(message);
        $('#modern-success-modal').modal('show');
    }

    function showErrorModal(title, message) {
        // Reuse similar structure or create dedicated error modal
        // For simplicity, using a basic alert wrapper or similar logic could work, but let's make it nice.
        if ($('#modern-error-modal').length === 0) {
            $('body').append(
                '<div class="modal fade" id="modern-error-modal" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">' +
                '<div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 400px;">' +
                '<div class="modal-content" style="border-radius: 24px; padding: 32px; text-align: center; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">' +
                '<div style="font-size: 64px; color: #EF4444; margin-bottom: 16px;"><i class="fa fa-times-circle"></i></div>' +
                '<h3 class="modal-title" style="font-weight: 700; margin-bottom: 12px; color: #111827;">Error</h3>' +
                '<p class="modal-message" style="color: #6B7280; font-size: 16px; margin-bottom: 24px;">Something went wrong.</p>' +
                '<button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Close</button>' +
                '</div></div></div>'
            );
        }
        $('#modern-error-modal .modal-title').text(title);
        $('#modern-error-modal .modal-message').text(message);
        $('#modern-error-modal').modal('show');
    }

    // Modal close event cleanup
    $('#qr-payment-modal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
        clearQrTimers();
        $('#qr-payment-img').attr('src', '');
        $('#qr-order-id').text('');
        $('#qr-status').html('');
        $('#qr-timer').text('02:00');
    });

});
</script>
@endsection


