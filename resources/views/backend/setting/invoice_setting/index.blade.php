@extends('backend.layout.main')
@push('css')
    <style>
        #table-loader {
            background-color: #f9f9f9;
        }

    /* Container Fluid */
    .container-fluid {
        width: 100%;
        padding: 0;
        overflow-x: hidden;
        box-sizing: border-box;
    }

    /* Invoice Settings Header */
    .invoice-settings-header {
        align-self: stretch;
        padding: 20px;
        border-bottom: 1px solid var(--Border-Normal-100, #EFEFEF);
        justify-content: flex-start;
        align-items: center;
        gap: 20px;
        display: flex;
        width: 100%;
        box-sizing: border-box;
        margin: 0;
    }

    /* Invoice Settings Header Content */
    .invoice-settings-header-content {
        flex: 1 1 0;
        align-self: stretch;
        overflow: hidden;
        border-radius: 12px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        display: flex;
    }

    /* Invoice Settings Title */
    .invoice-settings-title {
        align-self: stretch;
        color: var(--Text-Black-900, #000);
        font-size: 28px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        line-height: 33.60px;
        word-wrap: break-word;
        margin: 0;
    }

    /* Invoice Settings Subtitle */
    .invoice-settings-subtitle {
        align-self: stretch;
        color: var(--Text-Normal-600, #707070);
        font-size: 16px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        word-wrap: break-word;
        margin: 0;
    }

    /* Invoice Settings Save Button */
    .invoice-settings-save-btn {
        height: 40px;
        padding-left: 20px;
        padding-right: 20px;
        background: #2D71F8;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05);
        overflow: hidden;
        border-radius: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.30);
        justify-content: center;
        align-items: center;
        gap: 8px;
        display: flex;
        text-decoration: none;
        border: none;
        border-top: 1px solid rgba(255, 255, 255, 0.30);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .invoice-settings-save-btn:hover {
        background: #1e5fd8;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.08);
        text-decoration: none;
    }

    .invoice-settings-save-btn:active {
        background: #1a5bc4;
        box-shadow: 0px 3px 1px rgba(16, 24, 40, 0.1);
    }

    .invoice-settings-save-btn:focus {
        outline: none;
        box-shadow: 0px 5px 2px rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    /* Invoice Settings Save Button Text */
    .invoice-settings-save-btn-text {
        text-align: center;
        color: white;
        font-size: 14px;
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        word-wrap: break-word;
    }

    /* Invoice Settings Main Container */
    .invoice-settings-main-container {
        width: calc(100% - 40px);
        max-width: 100%;
        padding: 24px;
        background: white;
        border-radius: 8px;
        outline: 1px solid var(--Border-Normal-100, #EFEFEF);
        outline-offset: -1px;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        gap: 24px;
        display: flex;
        margin: 20px;
        box-sizing: border-box;
        overflow-x: hidden;
    }

    /* Invoice Templates Section Header */
    .invoice-templates-section-header {
        align-self: stretch;
        justify-content: flex-start;
        align-items: center;
        gap: 16px;
        display: flex;
    }

    .invoice-templates-section-content {
        flex: 1 1 0;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        gap: 8px;
        display: flex;
    }

    .invoice-templates-section-title {
        align-self: stretch;
        color: var(--Text-Black-900, #000);
        font-size: 20px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        line-height: 24px;
        word-wrap: break-word;
        margin: 0;
    }

    .invoice-templates-section-subtitle {
        align-self: stretch;
        color: var(--Text-Normal-600, #707070);
        font-size: 14px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 400;
        line-height: 21px;
        word-wrap: break-word;
        margin: 0;
    }

    /* Invoice Templates List Container */
    .invoice-templates-list-container {
        align-self: stretch;
        min-height: 189px;
        border-top: 1px solid #E5E7EB;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: flex-start;
        align-items: flex-start;
        display: flex;
        gap: 24px;
        padding-top: 24px;
        width: 100%;
        box-sizing: border-box;
        overflow-x: hidden;
    }

    /* Invoice Template Card */
    .invoice-template-card {
        display: flex;
        padding: 16px;
        align-items: center;
        gap: 8px;
        justify-self: stretch;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--bg-white-0, #FFF);
        position: relative;
        flex: 0 0 calc((100% - (3 * 24px)) / 4);
        min-width: 0;
        box-sizing: border-box;
    }

    @media (max-width: 1200px) {
        .invoice-template-card {
            flex: 0 0 calc((100% - (2 * 24px)) / 3);
        }
    }

    @media (max-width: 900px) {
        .invoice-template-card {
            flex: 0 0 calc((100% - 24px) / 2);
        }
    }

    @media (max-width: 600px) {
        .invoice-template-card {
            flex: 0 0 100%;
        }
    }

    .invoice-template-card-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 4px;
        flex: 1 0 0;
    }

    .invoice-template-name {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        color: var(--Greyscale-900, #030712);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: 120%;
        letter-spacing: -0.32px;
        margin: 0 0 8px 0;
    }

    .invoice-template-card-footer {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .invoice-template-size {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        color: var(--text-normal-600, #707070);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        letter-spacing: -0.14px;
        margin: 0;
    }

    /* Default Badge */
    .invoice-template-default-badge {
        display: flex;
        padding: 0 8px;
        justify-content: center;
        align-items: center;
        gap: 10px;
        align-self: stretch;
        border-radius: 999px;
        border: 1px solid var(--Primary-500---Base, #2D71F8);
        background: var(--Primary-100, #DBE8FE);
    }

    .invoice-template-default-badge-text {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        color: var(--Primary-500---Base, #2D71F8);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 10px;
        font-style: normal;
        font-weight: 600;
        line-height: 150%;
        letter-spacing: -0.3px;
        margin: 0;
    }

    /* Invoice Template Action Menu */
    .invoice-template-action-menu {
        display: flex;
        width: 32px;
        height: 32px;
        justify-content: center;
        align-items: center;
        background: transparent;
        border: none;
        cursor: pointer;
        color: var(--Greyscale-900, #030712);
        padding: 0;
        border-radius: 4px;
        transition: background 0.2s ease;
        flex-shrink: 0;
    }

    .invoice-template-action-menu:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    .invoice-template-action-menu svg {
        width: 20px;
        height: 20px;
    }

    /* Create Template Card */
    .invoice-template-create-card {
        display: flex;
        padding: 16px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 8px;
        border: 1px dashed var(--Primary-500---Base, #2D71F8);
        background: var(--Primary-50, #EFF5FF);
        cursor: pointer;
        text-decoration: none;
        flex: 0 0 calc((100% - (3 * 24px)) / 4);
        min-width: 0;
        box-sizing: border-box;
    }

    @media (max-width: 1200px) {
        .invoice-template-create-card {
            flex: 0 0 calc((100% - (2 * 24px)) / 3);
        }
    }

    @media (max-width: 900px) {
        .invoice-template-create-card {
            flex: 0 0 calc((100% - 24px) / 2);
        }
    }

    @media (max-width: 600px) {
        .invoice-template-create-card {
            flex: 0 0 100%;
        }
    }

    .invoice-template-create-card:hover {
        background: #DBE8FE;
        text-decoration: none;
    }

    .invoice-template-create-icon {
        display: flex;
        width: 24px;
        height: 24px;
        justify-content: center;
        align-items: center;
        aspect-ratio: 1/1;
    }

    .invoice-template-create-icon img {
        width: 24px;
        height: 24px;
        object-fit: contain;
    }

    .invoice-template-create-text {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        color: var(--Primary-500---Base, #2D71F8);
        text-overflow: ellipsis;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 600;
        line-height: 150%;
        letter-spacing: -0.12px;
        margin: 0;
    }

    /* Invoice Template Action Menu Dropdown */
    .invoice-template-action-menu-dropdown {
        display: none;
        position: fixed;
        width: 202px;
        padding: 8px;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 8px 24px 0 rgba(149, 157, 165, 0.20);
        z-index: 99999;
    }

    .invoice-template-action-menu-dropdown.show {
        display: flex;
    }

    /* Invoice Template Action Menu Option */
    .invoice-template-action-menu-option {
        display: flex;
        height: 36px;
        padding: 8px 12px;
        align-items: center;
        gap: 8px;
        align-self: stretch;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .invoice-template-action-menu-option:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    /* Invoice Template Action Menu Text */
    .invoice-template-action-menu-text {
        flex: 1 0 0;
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
    }

    .invoice-template-action-delete-text {
        color: var(--Alert-Error-100, #D54033);
    }

    /* Invoice Template Edit Modal Backdrop */
    .modal-backdrop.invoice-template-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    /* Invoice Template Edit Modal Container */
    #invoice-template-edit-modal .modal-content {
        display: flex;
        width: 800px;
        max-width: 90vw;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        max-height: 90vh;
        overflow-y: auto;
    }

    /* Center Invoice Template Edit Modal Horizontally and Vertically */
    #invoice-template-edit-modal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #invoice-template-edit-modal .modal-dialog {
        max-width: 800px;
        margin: auto;
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    #invoice-template-edit-modal.show .modal-dialog {
        transform: none;
    }

    /* Invoice Template Edit Modal Header */
    #invoice-template-edit-modal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Invoice Template Edit Modal Title */
    #invoice-template-edit-modal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    /* Invoice Template Edit Modal Close Button */
    #invoice-template-edit-modal .modal-header .close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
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

    #invoice-template-edit-modal .modal-header .close span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    #invoice-template-edit-modal .modal-header .close svg {
        width: 20px;
        height: 20px;
    }

    #invoice-template-edit-modal .modal-header .close:hover {
        opacity: 0.7;
    }

    /* Invoice Template Edit Modal Body */
    #invoice-template-edit-modal .modal-body {
        padding: 24px;
        width: 100%;
        box-sizing: border-box;
    }

    /* Invoice Template Edit Modal Form Rows */
    #invoice-template-edit-modal .invoice-edit-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    #invoice-template-edit-modal .invoice-edit-form-row:last-child {
        margin-bottom: 0;
    }

    /* Invoice Template Edit Modal Form Group */
    #invoice-template-edit-modal .invoice-edit-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        min-width: 0;
    }

    /* Invoice Template Edit Modal Labels */
    #invoice-template-edit-modal .invoice-edit-label {
        display: flex;
        height: 21px;
        flex-direction: row;
        align-items: center;
        justify-content: flex-start;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin: 0;
        gap: 4px;
    }

    #invoice-template-edit-modal .invoice-edit-label span {
        display: inline;
    }

    /* Invoice Template Edit Modal Inputs */
    #invoice-template-edit-modal .invoice-edit-input,
    #invoice-template-edit-modal .invoice-edit-select {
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
        box-sizing: border-box;
    }

    #invoice-template-edit-modal .invoice-edit-input:focus,
    #invoice-template-edit-modal .invoice-edit-select:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    /* Invoice Template Edit Modal Color Input */
    #invoice-template-edit-modal .invoice-edit-color-input {
        width: 100%;
        height: 48px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        cursor: pointer;
    }

    /* Invoice Template Edit Modal File Input */
    #invoice-template-edit-modal .invoice-edit-file-input {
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
        width: 100%;
        box-sizing: border-box;
    }

    /* Invoice Template Edit Modal Checkbox Container */
    #invoice-template-edit-modal .invoice-edit-checkbox-container {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-top: 16px;
        padding-top: 24px;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #invoice-template-edit-modal .invoice-edit-checkbox-item {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 0 0 calc(33.333% - 11px);
        min-width: 200px;
    }

    #invoice-template-edit-modal .invoice-edit-checkbox-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    #invoice-template-edit-modal .invoice-edit-checkbox-item label {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        cursor: pointer;
        margin: 0;
    }

    /* Invoice Template Edit Modal Submit Container */
    #invoice-template-edit-modal .invoice-edit-submit-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    /* Invoice Template Edit Modal Submit Button */
    #invoice-template-edit-modal .invoice-edit-submit-btn {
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
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        transition: all 0.2s ease;
        cursor: pointer;
    }

    #invoice-template-edit-modal .invoice-edit-submit-btn:hover:not(:disabled) {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #invoice-template-edit-modal .invoice-edit-submit-btn:active:not(:disabled) {
        background: #1a5bc4;
        box-shadow: 0 0 0 1px #164fa0, 0 0 0 2px #0c4088, 0 3px 1px 0 rgba(16, 24, 40, 0.1);
    }

    #invoice-template-edit-modal .invoice-edit-submit-btn:focus {
        outline: none;
        box-shadow: 0 0 0 1px #1F75F6, 0 0 0 2px #105AC9, 0 5px 2px 0 rgba(16, 24, 40, 0.05), 0 0 0 3px rgba(45, 113, 248, 0.2);
    }

    #invoice-template-edit-modal .invoice-edit-submit-btn:disabled {
        background: var(--Greyscale-200, #D1D5DB);
        color: var(--Greyscale-400, #6A7282);
        cursor: not-allowed;
        box-shadow: none;
        border-top: none;
    }

    /* Invoice Template Edit Modal Error Message */
    #invoice-template-edit-modal .invoice-edit-error {
        color: var(--Alert-Error-100, #D54033);
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }

    #invoice-template-edit-modal .invoice-edit-error.show {
        display: block;
    }

    /* Invoice Template Edit Modal Success Message */
    #invoice-template-edit-modal .invoice-edit-success {
        color: green;
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }

    #invoice-template-edit-modal .invoice-edit-success.show {
        display: block;
    }

    /* Invoice Template Create Modal - Same styling as Edit Modal */
    .modal-backdrop.invoice-template-create-modal-backdrop {
        background: var(--Overlay, rgba(10, 10, 10, 0.40));
        backdrop-filter: blur(8px);
    }

    #invoice-template-create-modal .modal-content {
        display: flex;
        width: calc(100vw - 20px);
        height: calc(100vh - 20px);
        max-width: none;
        flex-direction: column;
        align-items: flex-start;
        flex-shrink: 0;
        border-radius: 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        overflow: hidden;
        margin: 10px;
    }

    @media (max-width: 768px) {
        #invoice-template-create-modal .modal-content {
            width: 90vw;
            max-width: 800px;
            height: auto;
            max-height: 90vh;
            margin: auto;
        }
    }

    #invoice-template-create-modal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    #invoice-template-create-modal .modal-dialog {
        max-width: none;
        width: 100%;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100%;
        padding: 0;
    }

    @media (max-width: 768px) {
        #invoice-template-create-modal .modal-dialog {
            max-width: 800px;
            margin: auto;
            min-height: calc(100% - 1rem);
        }
    }

    #invoice-template-create-modal.show .modal-dialog {
        transform: none;
    }

    #invoice-template-create-modal .modal-header {
        display: flex;
        padding: 24px;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
        border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #invoice-template-create-modal .modal-title {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 500;
        line-height: 120%;
        letter-spacing: -0.36px;
        margin: 0;
    }

    #invoice-template-create-modal .modal-header .close {
        width: 20px;
        height: 20px;
        aspect-ratio: 1/1;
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

    #invoice-template-create-modal .modal-header .close:hover {
        opacity: 0.7;
    }

    #invoice-template-create-modal .modal-body {
        padding: 0;
        width: 100%;
        box-sizing: border-box;
        display: flex;
        flex-direction: row;
        flex: 1;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        #invoice-template-create-modal .modal-body {
            flex-direction: column;
            padding: 24px;
            overflow-y: auto;
        }
    }

    /* Create Modal Form Container */
    #invoice-template-create-modal .invoice-create-form-container {
        flex: 0 0 50%;
        padding: 24px;
        overflow-y: auto;
        border-right: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    @media (max-width: 768px) {
        #invoice-template-create-modal .invoice-create-form-container {
            flex: none;
            border-right: none;
            border-bottom: 1px solid var(--Greyscale-100, #E5E7EB);
        }
    }

    /* Create Modal Preview Container */
    #invoice-template-create-modal .invoice-create-preview-container {
        flex: 0 0 50%;
        padding: 24px;
        overflow: hidden;
        background: #F9F9F9;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }

    @media (max-width: 768px) {
        #invoice-template-create-modal .invoice-create-preview-container {
            flex: none;
            height: 500px; /* Fixed height for mobile preview to ensure it's visible */
        }
    }

    /* Invoice Preview Styles */
    .invoice-preview {
        background: white;
        padding: 24px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        /* min-height: 100%; */
        width: 794px; /* Standard A4 Width */
        min-width: 794px;
        flex-shrink: 0;
        transform-origin: center center;
        transition: transform 0.2s ease;
    }

    .invoice-preview-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #E5E7EB;
    }

    .invoice-preview-logo-section {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .invoice-preview-logo {
        display: none;
        max-width: 120px;
        max-height: 80px;
        object-fit: contain;
        border-radius: 4px;
    }

    .invoice-preview-logo.show {
        display: block;
    }

    .invoice-preview-company-name {
        font-size: 18px;
        font-weight: 600;
        color: #030712;
        margin: 0;
    }

    .invoice-preview-number {
        font-size: 24px;
        font-weight: 700;
        color: #030712;
        margin: 0;
    }

    .invoice-preview-info-section {
        display: flex;
        gap: 32px;
        margin-bottom: 24px;
    }

    .invoice-preview-info-block {
        flex: 1;
    }

    .invoice-preview-info-title {
        font-size: 12px;
        font-weight: 600;
        color: #707070;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .invoice-preview-info-content {
        font-size: 14px;
        color: #030712;
        line-height: 1.6;
    }

    .invoice-preview-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 24px;
    }

    .invoice-preview-table thead {
        background: #F3F4F6;
    }

    .invoice-preview-table th {
        padding: 12px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #030712;
        border-bottom: 1px solid #E5E7EB;
    }

    .invoice-preview-table td {
        padding: 12px;
        font-size: 14px;
        color: #030712;
        border-bottom: 1px solid #E5E7EB;
    }

    .invoice-preview-summary {
        margin-bottom: 24px;
    }

    .invoice-preview-summary-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 14px;
    }

    .invoice-preview-summary-label {
        color: #707070;
    }

    .invoice-preview-summary-value {
        color: #030712;
        font-weight: 500;
    }

    .invoice-preview-summary-row.grand-total {
        border-top: 2px solid #E5E7EB;
        margin-top: 8px;
        padding-top: 12px;
        font-size: 16px;
        font-weight: 600;
    }

    .invoice-preview-notes {
        margin-bottom: 24px;
        padding-top: 16px;
        border-top: 1px solid #E5E7EB;
    }

    .invoice-preview-note-row {
        display: flex;
        gap: 16px;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .invoice-preview-note-label {
        font-weight: 600;
        color: #030712;
        min-width: 100px;
    }

    .invoice-preview-note-value {
        color: #707070;
    }

    .invoice-preview-footer {
        padding-top: 16px;
        border-top: 1px solid #E5E7EB;
        text-align: center;
        font-size: 14px;
        color: #707070;
    }

    .invoice-preview-footer-text {
        display: none;
        margin-bottom: 8px;
    }

    .invoice-preview-footer-text.show {
        display: block;
    }

    .invoice-preview-created-by {
        font-size: 12px;
        color: #9CA3AF;
        margin-top: 8px;
    }

    #invoice-template-create-modal .invoice-create-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    #invoice-template-create-modal .invoice-create-form-row:last-child {
        margin-bottom: 0;
    }

    #invoice-template-create-modal .invoice-create-form-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        flex: 1 0 0;
        min-width: 0;
    }

    #invoice-template-create-modal .invoice-create-form-group.full-width {
        flex: 1 0 0;
        width: 100%;
    }

    #invoice-template-create-modal .invoice-create-label {
        display: flex;
        height: 21px;
        flex-direction: row;
        align-items: center;
        justify-content: flex-start;
        align-self: stretch;
        color: var(--Greyscale-900, #030712);
        font-family: "Public Sans", -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.14px;
        margin: 0;
        gap: 4px;
    }

    #invoice-template-create-modal .invoice-create-label span {
        display: inline;
    }

    #invoice-template-create-modal .invoice-create-input,
    #invoice-template-create-modal .invoice-create-select {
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
        box-sizing: border-box;
    }

    #invoice-template-create-modal .invoice-create-select {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        line-height: 1.5;
        vertical-align: middle;
    }

    #invoice-template-create-modal .invoice-create-select option {
        padding: 8px 12px;
        line-height: 1.5;
    }

    #invoice-template-create-modal .invoice-create-input::placeholder {
        color: var(--Greyscale-400, #6A7282);
    }

    #invoice-template-create-modal .invoice-create-input:focus,
    #invoice-template-create-modal .invoice-create-select:focus {
        outline: none;
        border-color: var(--Greyscale-200, #D1D5DB);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    #invoice-template-create-modal .invoice-create-color-wrapper {
        display: flex;
        gap: 12px;
        align-items: center;
        width: 100%;
        position: relative;
    }

    #invoice-template-create-modal .invoice-create-color-preview {
        width: 48px;
        height: 48px;
        border-radius: 6px;
        background: #0036B3;
        flex-shrink: 0;
        cursor: pointer;
        position: relative;
    }

    #invoice-template-create-modal .invoice-create-color-input {
        flex: 1;
        height: 48px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        color: var(--Greyscale-900, #030712);
    }

    #invoice-template-create-modal .invoice-create-color-picker {
        position: absolute;
        top: 0;
        left: 0;
        width: 48px;
        height: 48px;
        opacity: 0;
        cursor: pointer;
        z-index: 1;
    }

    #invoice-template-create-modal .invoice-create-checkbox-wrapper {
        display: flex;
        gap: 8px;
        align-items: center;
        margin-top: 8px;
    }

    #invoice-template-create-modal .invoice-create-checkbox-wrapper input[type="checkbox"] {
        width: 24px;
        height: 24px;
        cursor: pointer;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
    }

    #invoice-template-create-modal .invoice-create-checkbox-wrapper label {
        color: var(--Greyscale-500, #4A5565);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.5;
        letter-spacing: -0.14px;
        cursor: pointer;
        margin: 0;
    }

    #invoice-template-create-modal .invoice-create-toggle-section {
        display: flex;
        flex-direction: column;
        gap: 24px;
        padding: 24px;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        width: 100%;
    }

    #invoice-template-create-modal .invoice-create-toggle-item {
        display: flex;
        gap: 8px;
        align-items: flex-start;
    }

    #invoice-template-create-modal .invoice-create-toggle {
        width: 44px;
        height: 24px;
        background: var(--Greyscale-100, #E5E7EB);
        border-radius: 12px;
        position: relative;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.2s ease;
    }

    #invoice-template-create-modal .invoice-create-toggle.active {
        background: var(--Primary-500---Base, #2D71F8);
        opacity: 0.9;
    }

    #invoice-template-create-modal .invoice-create-toggle-handle {
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        position: absolute;
        top: 2px;
        left: 2px;
        transition: transform 0.2s ease;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    #invoice-template-create-modal .invoice-create-toggle.active .invoice-create-toggle-handle {
        transform: translateX(20px);
    }

    #invoice-template-create-modal .invoice-create-toggle-label {
        color: var(--text-normal-600, #707070);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 1.5;
        letter-spacing: -0.16px;
        flex: 1;
    }

    #invoice-template-create-modal .invoice-create-customize-fields {
        display: none;
        padding: 24px;
        flex-direction: column;
        align-items: flex-start;
        gap: 24px;
        align-self: stretch;
    }

    #invoice-template-create-modal .invoice-create-customize-fields.show {
        display: flex;
    }

    #invoice-template-create-modal .invoice-create-customize-checkbox-container {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        gap: 16px;
        width: 100%;
    }

    #invoice-template-create-modal .invoice-create-customize-checkbox-row {
        display: flex;
        padding: 8px 0;
        align-items: center;
        gap: 8px;
        flex: 0 0 calc((100% - 32px) / 3);
        min-width: 200px;
        border-radius: 10px;
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
    }

    @media (max-width: 900px) {
        #invoice-template-create-modal .invoice-create-customize-checkbox-row {
            flex: 0 0 calc((100% - 16px) / 2);
        }
    }

    @media (max-width: 600px) {
        #invoice-template-create-modal .invoice-create-customize-checkbox-row {
            flex: 0 0 100%;
        }
    }

    #invoice-template-create-modal .invoice-create-customize-checkbox {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        background: var(--Greyscale-0, #FFF);
        box-shadow: 0 1px 1.5px 0 rgba(44, 54, 53, 0.03);
        cursor: pointer;
        flex-shrink: 0;
        margin: 0;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        position: relative;
    }

    #invoice-template-create-modal .invoice-create-customize-checkbox:checked {
        background: var(--Primary-500---Base, #2D71F8);
        border-color: var(--Primary-500---Base, #2D71F8);
    }

    #invoice-template-create-modal .invoice-create-customize-checkbox:checked::after {
        content: '';
        position: absolute;
        left: 50%;
        top: 50%;
        width: 6px;
        height: 10px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: translate(-50%, -60%) rotate(45deg);
    }

    #invoice-template-create-modal .invoice-create-customize-checkbox-label {
        color: var(--text-normal-600, #707070);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: 150%;
        letter-spacing: -0.14px;
        cursor: pointer;
        margin: 0;
        flex: 1 0 0;
    }

    /* Logo Upload Section */
    #invoice-template-create-modal .invoice-create-logo-upload-section {
        display: none;
        padding: 24px;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        width: 100%;
    }

    #invoice-template-create-modal .invoice-create-logo-upload-section.show {
        display: block;
    }

    #invoice-template-create-modal .invoice-create-logo-upload-container {
        display: flex;
        gap: 16px;
        align-items: center;
        padding: 16px 24px 16px 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 16px;
        background: var(--Greyscale-0, #FFF);
    }

    #invoice-template-create-modal .invoice-create-logo-avatar {
        width: 48px;
        height: 48px;
        background: var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }

    #invoice-template-create-modal .invoice-create-logo-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
    }

    #invoice-template-create-modal .invoice-create-logo-avatar svg {
        width: 32px;
        height: 32px;
    }

    #invoice-template-create-modal .invoice-create-logo-avatar svg {
        width: 32px;
        height: 32px;
    }

    #invoice-template-create-modal .invoice-create-logo-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    #invoice-template-create-modal .invoice-create-logo-title {
        color: var(--Greyscale-800, #161924);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 1.5;
        letter-spacing: -0.16px;
        margin: 0;
    }

    #invoice-template-create-modal .invoice-create-logo-description {
        color: var(--Greyscale-600, #5A5C66);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
        letter-spacing: -0.12px;
        margin: 0;
    }

    #invoice-template-create-modal .invoice-create-logo-upload-btn {
        height: 36px;
        padding: 0 16px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 9px;
        background: var(--Greyscale-0, #FFF);
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: normal;
        letter-spacing: -0.12px;
        cursor: pointer;
        box-shadow: inset 0px 1.5px 0.5px 0px rgba(255, 255, 255, 0.3);
        transition: all 0.2s ease;
    }

    #invoice-template-create-modal .invoice-create-logo-upload-btn:hover {
        background: var(--Greyscale-50, #F3F4F6);
    }

    #invoice-template-create-modal .invoice-create-logo-dimensions {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 10px;
        margin-top: 24px;
    }

    #invoice-template-create-modal .invoice-create-logo-dimension-separator {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    #invoice-template-create-modal .invoice-create-logo-dimension-separator svg {
        width: 24px;
        height: 24px;
    }

    #invoice-template-create-modal .invoice-create-checkbox-container {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
    }

    #invoice-template-create-modal .invoice-create-checkbox-item {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 0 0 calc(33.333% - 11px);
        min-width: 200px;
    }

    #invoice-template-create-modal .invoice-create-checkbox-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    #invoice-template-create-modal .invoice-create-checkbox-item label {
        color: var(--Greyscale-900, #030712);
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 400;
        cursor: pointer;
        margin: 0;
    }

    #invoice-template-create-modal .invoice-create-submit-container {
        display: flex;
        padding: 24px;
        align-items: flex-start;
        gap: 16px;
        align-self: stretch;
        border-top: 1px solid var(--Greyscale-100, #E5E7EB);
        position: sticky;
        bottom: 0;
        background: var(--Greyscale-0, #FFF);
        z-index: 10;
        margin-top: auto;
    }

    #invoice-template-create-modal .invoice-create-submit-btn {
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
        border-top: 1px solid var(--Stoke-Button, rgba(255, 255, 255, 0.30));
        transition: all 0.2s ease;
        cursor: pointer;
    }

    #invoice-template-create-modal .invoice-create-submit-btn:hover:not(:disabled) {
        background: #1e5fd8;
        box-shadow: 0 0 0 1px #1a5bc4, 0 0 0 2px #0d4ba0, 0 5px 2px 0 rgba(16, 24, 40, 0.08);
    }

    #invoice-template-create-modal .invoice-create-submit-btn:disabled {
        background: var(--Greyscale-200, #D1D5DB);
        color: var(--Greyscale-400, #6A7282);
        cursor: not-allowed;
        box-shadow: none;
        border-top: none;
    }

    #invoice-template-create-modal .invoice-create-error {
        color: var(--Alert-Error-100, #D54033);
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }

    #invoice-template-create-modal .invoice-create-error.show {
        display: block;
    }

    #invoice-template-create-modal .invoice-create-success {
        color: green;
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }

    #invoice-template-create-modal .invoice-create-success.show {
        display: block;
    }

    /* POS Settings Section */
    .pos-settings-section-header {
        align-self: stretch;
        justify-content: flex-start;
        align-items: center;
        gap: 16px;
        display: flex;
        margin-bottom: 24px;
    }

    .pos-settings-section-content {
        flex: 1 1 0;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        gap: 8px;
        display: flex;
    }

    .pos-settings-section-title {
        align-self: stretch;
        color: var(--Text-Black-900, #000);
        font-size: 20px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        line-height: 24px;
        word-wrap: break-word;
        margin: 0;
    }

    .pos-settings-section-subtitle {
        align-self: stretch;
        color: var(--Text-Normal-600, #707070);
        font-size: 14px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 400;
        line-height: 21px;
        word-wrap: break-word;
        margin: 0;
    }

    .pos-settings-card {
        width: 100%;
        padding: 24px;
        background: white;
        border-radius: 8px;
        outline: 1px solid var(--Border-Normal-100, #EFEFEF);
        outline-offset: -1px;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        gap: 24px;
        display: flex;
    }

    .pos-settings-form-row {
        display: flex;
        gap: 24px;
        align-items: flex-end;
        width: 100%;
        flex-wrap: wrap;
    }

    .pos-settings-form-group {
        flex: 1 0 0;
        min-width: 200px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .pos-settings-label {
        font-family: 'Public Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 21px;
        color: var(--Greyscale-900, #030712);
        letter-spacing: -0.14px;
    }
    
    .pos-settings-label span {
        display: inline;
        white-space: nowrap;
    }

    .pos-settings-select,
    .pos-settings-input {
        height: 48px;
        padding: 8px 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 10px;
        background: white;
        font-family: Geist, sans-serif;
        font-size: 16px;
        font-weight: 400;
        line-height: normal;
        color: var(--Greyscale-900, #030712);
        letter-spacing: -0.16px;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03);
        width: 100%;
        box-sizing: border-box;
    }

    .pos-settings-select:focus,
    .pos-settings-input:focus {
        outline: none;
        border-color: var(--Primary-500---Base, #2D71F8);
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03), 0 0 0 3px rgba(45, 113, 248, 0.1);
    }

    .pos-settings-toggle-row {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
    }

    .pos-settings-toggle-item {
        display: flex;
        gap: 8px;
        align-items: center;
        padding: 8px 0;
        border-radius: 10px;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03);
    }

    .pos-settings-toggle {
        width: 44px;
        height: 24px;
        border-radius: 12px;
        background: var(--Greyscale-100, #F3F4F6);
        padding: 2px;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        flex-shrink: 0;
    }

    .pos-settings-toggle.active {
        background: var(--Primary-500---Base, #2D71F8);
        opacity: 0.9;
    }

    .pos-settings-toggle-handle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: white;
        transition: transform 0.2s ease;
        transform: translateX(0);
    }

    .pos-settings-toggle.active .pos-settings-toggle-handle {
        transform: translateX(20px);
    }

    .pos-settings-toggle-label {
        font-family: Geist, sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 24px;
        color: var(--Text-Normal-600, #707070);
        letter-spacing: -0.16px;
        cursor: pointer;
        user-select: none;
    }

    /* Payment Options Section */
    .payment-options-section-header {
        align-self: stretch;
        justify-content: flex-start;
        align-items: center;
        gap: 16px;
        display: flex;
        margin-bottom: 24px;
    }

    .payment-options-section-content {
        flex: 1 1 0;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        gap: 8px;
        display: flex;
    }

    .payment-options-section-title {
        align-self: stretch;
        color: var(--Text-Black-900, #000);
        font-size: 20px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 500;
        line-height: 24px;
        word-wrap: break-word;
        margin: 0;
    }

    .payment-options-section-subtitle {
        align-self: stretch;
        color: var(--Text-Normal-600, #707070);
        font-size: 14px;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-weight: 400;
        line-height: 21px;
        word-wrap: break-word;
        margin: 0;
    }

    .payment-options-card {
        width: 100%;
        padding: 24px;
        background: white;
        border-radius: 8px;
        outline: 1px solid var(--Border-Normal-100, #EFEFEF);
        outline-offset: -1px;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        gap: 24px;
        display: flex;
    }

    .payment-options-grid {
        display: flex;
        /* grid-template-columns: repeat(4, 1fr);
        grid-template-rows: repeat(2, auto); */
        /* gap: 24px; */
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: space-around;
        width: 100%;
    }

    @media (max-width: 1200px) {
        .payment-options-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 900px) {
        .payment-options-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .payment-options-grid {
            grid-template-columns: 1fr;
        }
    }

    .payment-option-item {
        display: flex;
        gap: 8px;
        align-items: center;
        padding: 8px 0;
        border-radius: 10px;
        box-shadow: 0px 1px 1.5px 0px rgba(44, 54, 53, 0.03);
    }

    .payment-option-toggle {
        width: 44px;
        height: 24px;
        border-radius: 12px;
        background: var(--Greyscale-100, #F3F4F6);
        padding: 2px;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        flex-shrink: 0;
    }

    .payment-option-toggle.active {
        background: var(--Primary-500---Base, #2D71F8);
        opacity: 0.9;
    }

    .payment-option-toggle-handle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: white;
        transition: transform 0.2s ease;
        transform: translateX(0);
    }

    .payment-option-toggle.active .payment-option-toggle-handle {
        transform: translateX(20px);
    }

    .payment-option-label {
        font-family: Geist, sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 24px;
        color: var(--Text-Normal-600, #707070);
        letter-spacing: -0.16px;
        cursor: pointer;
        user-select: none;
    }

    .payment-option-add-new {
        cursor: pointer;
        border: none;
        background: transparent;
    }

    .payment-option-add-icon {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .payment-option-add-label {
        font-family: Geist, sans-serif;
        font-size: 16px;
        font-weight: 500;
        line-height: 24px;
        color: var(--Primary-500---Base, #2D71F8);
        letter-spacing: -0.16px;
        cursor: pointer;
        user-select: none;
    }

    .payment-option-custom-item {
        display: flex;
        gap: 8px;
        align-items: center;
        margin-bottom: 8px;
    }

    .payment-option-custom-input {
        flex: 1;
        height: 40px;
        padding: 8px 12px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 10px;
        font-family: Geist, sans-serif;
        font-size: 14px;
    }

    .payment-option-custom-remove {
        width: 32px;
        height: 32px;
        border: 1px solid var(--Greyscale-100, #E5E7EB);
        border-radius: 8px;
        background: white;
        color: #D54033;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .payment-option-custom-remove:hover {
        background: #FEE2E2;
    }

    /* Toast Notification Styles */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 100000;
        min-width: 300px;
    }

    .toast-notification {
        display: none;
        padding: 16px 20px;
        margin-bottom: 12px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        animation: slideInRight 0.3s ease-out;
        position: relative;
    }

    .toast-notification.show {
        display: block;
    }

    .toast-notification.success {
        background: #10B981;
        color: white;
    }

    .toast-notification.error {
        background: #EF4444;
        color: white;
    }

    .toast-notification.info {
        background: #3B82F6;
        color: white;
    }

    .toast-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .toast-icon {
        font-size: 20px;
        flex-shrink: 0;
    }

    .toast-message {
        flex: 1;
        font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.5;
    }

    .toast-close {
        background: transparent;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.8;
        transition: opacity 0.2s;
    }

    .toast-close:hover {
        opacity: 1;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Save button loading state */
    .invoice-settings-save-btn.loading {
        opacity: 0.7;
        cursor: not-allowed;
        pointer-events: none;
    }

    .invoice-settings-save-btn.loading .invoice-settings-save-btn-text::after {
        content: '...';
        animation: dots 1.5s steps(4, end) infinite;
    }

    @keyframes dots {
        0%, 20% { content: '.'; }
        40% { content: '..'; }
        60%, 100% { content: '...'; }
    }
    </style>
@endpush
@section('content')
    @include('includes.session_message')
    
    <div class="container-fluid">
        <!-- Invoice Settings Header -->
        <div class="invoice-settings-header">
            <div class="invoice-settings-header-content">
                <div class="invoice-settings-title">Invoice & POS Settings</div>
                <div class="invoice-settings-subtitle">Manage your invoice and POS settings</div>
        </div>
            <button type="button" class="invoice-settings-save-btn" id="save-all-changes-btn">
                <span class="invoice-settings-save-btn-text">Save Changes</span>
            </button>
        </div>



        <!-- Invoice Settings Main Container -->
        <div class="invoice-settings-main-container">
            <!-- Invoice Templates Section Header -->
            <div class="invoice-templates-section-header">
                <div class="invoice-templates-section-content">
                    <div class="invoice-templates-section-title">Invoice Templates</div>
                    <div class="invoice-templates-section-subtitle">List of invoice templates options</div>
                </div>
            </div>

            <!-- Invoice Templates List Container -->
            <div class="invoice-templates-list-container">
                <div id="table-loader" style="display: none; padding: 20px; text-align: center;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                </div>
                
                <!-- Create New Template Card -->
                <div class="invoice-template-create-card" id="invoice-template-create-card-btn" style="cursor: pointer;">
                    <div class="invoice-template-create-icon">
                        <img src="/landlord/images/logo/blue_plus_icon.svg" alt="Add">
                    </div>
                    <div class="invoice-template-create-text">Create a new template</div>
                </div>
                
                @forelse ($invoiceSettings as $invoice)
                @php
                    $show_column = is_string($invoice->show_column) ? json_decode($invoice->show_column, true) : ($invoice->show_column ?? []);
                @endphp
                <div class="invoice-template-card" 
                     data-invoice-id="{{ $invoice->id }}"
                     data-invoice-data="{{ json_encode([
                         'id' => $invoice->id,
                         'size' => $invoice->size,
                         'template_name' => $invoice->template_name,
                         'prefix' => $invoice->prefix,
                         'numbering_type' => $invoice->numbering_type,
                         'number_of_digit' => $invoice->number_of_digit,
                         'start_number' => $invoice->start_number,
                         'header_text' => $invoice->header_text,
                         'footer_text' => $invoice->footer_text,
                         'logo_height' => $invoice->logo_height,
                         'logo_width' => $invoice->logo_width,
                         'primary_color' => $invoice->primary_color ?? '#0036B3',
                         'invoice_date_format' => $invoice->invoice_date_format,
                         'company_logo' => $invoice->company_logo,
                         'is_default' => $invoice->is_default,
                         'show_column' => $show_column
                     ]) }}">
                    <div class="invoice-template-card-content">
                        <div class="invoice-template-name">{{ $invoice->template_name }}</div>
                        <div class="invoice-template-card-footer">
                            <div class="invoice-template-size">Size: {{ $invoice->size }}</div>
                            @if ($invoice->is_default)
                            <div class="invoice-template-default-badge">
                                <div class="invoice-template-default-badge-text">Default</div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <button type="button" class="invoice-template-action-menu invoice-template-action-menu-btn" data-invoice-id="{{ $invoice->id }}" data-invoice-name="{{ $invoice->template_name }}" data-invoice-size="{{ $invoice->size }}" data-is-default="{{ $invoice->is_default ? '1' : '0' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                            <circle cx="10" cy="10" r="1.5" fill="currentColor"/>
                            <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                        </svg>
                                </button>
                    <!-- Action Menu Dropdown -->
                    <div class="invoice-template-action-menu-dropdown">
                        <div class="invoice-template-action-menu-option invoice-template-action-edit" data-invoice-id="{{ $invoice->id }}">
                            <img src="/landlord/images/logo/edit_icon.svg" alt="Edit" width="16" height="16" style="flex-shrink: 0;">
                            <span class="invoice-template-action-menu-text">Edit</span>
                        </div>
                        @if (!$invoice->is_default)
                        <div class="invoice-template-action-menu-option invoice-template-action-set-default" data-invoice-id="{{ $invoice->id }}" data-url="{{ route('settings.invoice.update', $invoice->id) }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink: 0;">
                                <path d="M8.00062 11.8336L3.88596 13.997L4.67196 9.41496L1.33862 6.17029L5.93862 5.50363L7.99596 1.33496L10.0533 5.50363L14.6533 6.17029L11.32 9.41496L12.106 13.997L8.00062 11.8336Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="invoice-template-action-menu-text">Set as Default</span>
                        </div>
                            @endif
                        <div class="invoice-template-action-menu-option invoice-template-action-delete" data-invoice-id="{{ $invoice->id }}" data-url="{{ route('settings.invoice.destroy', $invoice->id) }}">
                            <img src="/landlord/images/logo/delete_icon.svg" alt="Delete" width="16" height="16" style="flex-shrink: 0;">
                            <span class="invoice-template-action-menu-text invoice-template-action-delete-text">Delete</span>
                        </div>
                    </div>
                </div>
                @empty
                @endforelse
            </div>
        </div>

        <!-- POS Settings Section -->
        <div class="invoice-settings-main-container" style="margin-top: 24px;">
            <div class="pos-settings-section-header">
                <div class="pos-settings-section-content">
                    <div class="pos-settings-section-title">POS Settings</div>
                    <div class="pos-settings-section-subtitle">Basic settings for your POS</div>
                </div>
            </div>

            <div class="pos-settings-card">
                <form id="pos-settings-form" method="POST" action="{{ route('setting.posStore') }}">
                    @csrf
                    <div class="pos-settings-form-row">
                        <div class="pos-settings-form-group">
                            <label class="pos-settings-label">Default Customer <span style="color: red;">*</span></label>
                            @if($lims_pos_setting_data)
                            <input type="hidden" name="customer_id_hidden" value="{{ $lims_pos_setting_data->customer_id }}">
                            @endif
                            <select required name="customer_id" id="pos-customer-id" class="pos-settings-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select customer...">
                                @foreach($lims_customer_list as $customer)
                                <option value="{{ $customer->id }}" @if($lims_pos_setting_data && $lims_pos_setting_data->customer_id == $customer->id) selected @endif>{{ $customer->name . ' (' . $customer->phone_number . ')' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pos-settings-form-group">
                            <label class="pos-settings-label">Default Cashier <span style="color: red;">*</span></label>
                            @if($lims_pos_setting_data)
                            <input type="hidden" name="biller_id_hidden" value="{{ $lims_pos_setting_data->biller_id }}">
                            @endif
                            <select required name="biller_id" id="pos-biller-id" class="pos-settings-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select Biller...">
                                @foreach($lims_biller_list as $biller)
                                <option value="{{ $biller->id }}" @if($lims_pos_setting_data && $lims_pos_setting_data->biller_id == $biller->id) selected @endif>{{ $biller->name . ' (' . $biller->company_name . ')' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pos-settings-form-group">
                            <label class="pos-settings-label">Default Location <span style="color: red;">*</span></label>
                            @if($lims_pos_setting_data)
                            <input type="hidden" name="warehouse_id_hidden" value="{{ $lims_pos_setting_data->warehouse_id }}">
                            @endif
                            <select required name="warehouse_id" id="pos-warehouse-id" class="pos-settings-select selectpicker" data-live-search="true" data-live-search-style="begins" title="Select warehouse...">
                                @foreach($lims_warehouse_list as $warehouse)
                                <option value="{{ $warehouse->id }}" @if($lims_pos_setting_data && $lims_pos_setting_data->warehouse_id == $warehouse->id) selected @endif>{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pos-settings-form-group">
                            <label class="pos-settings-label">Displayed Number of Product Row&nbsp;<span style="color: red;">*</span></label>
                            <input type="number" name="product_number" id="pos-product-number" class="pos-settings-input" value="@if($lims_pos_setting_data){{ $lims_pos_setting_data->product_number }}@endif" required placeholder="Enter number">
                        </div>
                    </div>

                    <div class="pos-settings-toggle-row">
                        <div class="pos-settings-toggle-item">
                            <div class="pos-settings-toggle @if($lims_pos_setting_data && $lims_pos_setting_data->keybord_active) active @endif" id="pos-keyboard-toggle">
                                <div class="pos-settings-toggle-handle"></div>
                            </div>
                            <label class="pos-settings-toggle-label">Use touchscreen keyboard as default</label>
                            <input type="hidden" name="keybord_active" id="pos-keyboard-active" value="@if($lims_pos_setting_data && $lims_pos_setting_data->keybord_active) 1 @else 0 @endif">
                        </div>
                        <div class="pos-settings-toggle-item">
                            <div class="pos-settings-toggle @if($lims_pos_setting_data && $lims_pos_setting_data->is_table) active @endif" id="pos-table-toggle">
                                <div class="pos-settings-toggle-handle"></div>
                            </div>
                            <label class="pos-settings-toggle-label">Table management</label>
                            <input type="hidden" name="is_table" id="pos-table-active" value="@if($lims_pos_setting_data && $lims_pos_setting_data->is_table) 1 @else 0 @endif">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Payment Options Section -->
        <div class="invoice-settings-main-container" style="margin-top: 24px;">
            <div class="payment-options-section-header">
                <div class="payment-options-section-content">
                    <div class="payment-options-section-title">Payment Options</div>
                    <div class="payment-options-section-subtitle">Select payment options that can be used with your POS</div>
                </div>
            </div>

            <div class="payment-options-card">
                <form id="payment-options-form" method="POST" action="{{ route('setting.posStore') }}" style="width: 100%;">
                    @csrf
                    <input type="hidden" name="customer_id" value="@if($lims_pos_setting_data){{ $lims_pos_setting_data->customer_id }}@endif">
                    <input type="hidden" name="biller_id" value="@if($lims_pos_setting_data){{ $lims_pos_setting_data->biller_id }}@endif">
                    <input type="hidden" name="warehouse_id" value="@if($lims_pos_setting_data){{ $lims_pos_setting_data->warehouse_id }}@endif">
                    <input type="hidden" name="product_number" value="@if($lims_pos_setting_data){{ $lims_pos_setting_data->product_number }}@endif">
                    <input type="hidden" name="keybord_active" value="@if($lims_pos_setting_data && $lims_pos_setting_data->keybord_active) 1 @else 0 @endif">
                    <input type="hidden" name="is_table" value="@if($lims_pos_setting_data && $lims_pos_setting_data->is_table) 1 @else 0 @endif">
                    
                    <div class="payment-options-grid">
                        <div class="payment-option-item">
                            <div class="payment-option-toggle @if(in_array('cash', $options)) active @endif" data-option="cash">
                                <div class="payment-option-toggle-handle"></div>
                            </div>
                            <label class="payment-option-label">Cash</label>
                            <input type="checkbox" name="options[]" value="cash" class="payment-option-input" style="display: none;" @if(in_array('cash', $options)) checked @endif>
                        </div>
                        <div class="payment-option-item">
                            <div class="payment-option-toggle @if(in_array('card', $options)) active @endif" data-option="card">
                                <div class="payment-option-toggle-handle"></div>
                            </div>
                            <label class="payment-option-label">Card</label>
                            <input type="checkbox" name="options[]" value="card" class="payment-option-input" style="display: none;" @if(in_array('card', $options)) checked @endif>
                        </div>
                        <div class="payment-option-item">
                            <div class="payment-option-toggle @if(in_array('credit_sale', $options)) active @endif" data-option="credit_sale">
                                <div class="payment-option-toggle-handle"></div>
                            </div>
                            <label class="payment-option-label">Credit Sale</label>
                            <input type="checkbox" name="options[]" value="credit_sale" class="payment-option-input" style="display: none;" @if(in_array('credit_sale', $options)) checked @endif>
                        </div>
                        <div class="payment-option-item">
                            <div class="payment-option-toggle @if(in_array('wallet', $options)) active @endif" data-option="wallet">
                                <div class="payment-option-toggle-handle"></div>
                            </div>
                            <label class="payment-option-label">Wallet</label>
                            <input type="checkbox" name="options[]" value="wallet" class="payment-option-input" style="display: none;" @if(in_array('wallet', $options)) checked @endif>
                        </div>
                        <!-- <div class="payment-option-item">
                            <div class="payment-option-toggle @if(in_array('cheque', $options)) active @endif" data-option="cheque">
                                <div class="payment-option-toggle-handle"></div>
                            </div>
                            <label class="payment-option-label">Cheque</label>
                            <input type="checkbox" name="options[]" value="cheque" class="payment-option-input" style="display: none;" @if(in_array('cheque', $options)) checked @endif>
                        </div>
                        <div class="payment-option-item">
                            <div class="payment-option-toggle @if(in_array('gift_card', $options)) active @endif" data-option="gift_card">
                                <div class="payment-option-toggle-handle"></div>
                            </div>
                            <label class="payment-option-label">Gift Card</label>
                            <input type="checkbox" name="options[]" value="gift_card" class="payment-option-input" style="display: none;" @if(in_array('gift_card', $options)) checked @endif>
                        </div>
                        <div class="payment-option-item">
                            <div class="payment-option-toggle @if(in_array('deposit', $options)) active @endif" data-option="deposit">
                                <div class="payment-option-toggle-handle"></div>
                            </div>
                            <label class="payment-option-label">Deposit</label>
                            <input type="checkbox" name="options[]" value="deposit" class="payment-option-input" style="display: none;" @if(in_array('deposit', $options)) checked @endif>
                        </div>
                        <div class="payment-option-item">
                            <div class="payment-option-toggle @if(in_array('pesapal', $options)) active @endif" data-option="pesapal">
                                <div class="payment-option-toggle-handle"></div>
                            </div>
                            <label class="payment-option-label">Pesapal</label>
                            <input type="checkbox" name="options[]" value="pesapal" class="payment-option-input" style="display: none;" @if(in_array('pesapal', $options)) checked @endif>
                        </div>
                        <div class="payment-option-item payment-option-add-new" id="payment-option-add-new">
                            <div class="payment-option-add-icon">
                                <img src="/landlord/images/logo/blue_plus_icon.svg" alt="Add" width="24" height="24">
                            </div>
                            <label class="payment-option-add-label">Add new payment option</label>
                        </div> -->
                    </div>

                    <div id="payment-options-custom" style="margin-top: 16px; display: none;">
                        @foreach($options as $option)
                        @if($option !== 'cash' && $option !== 'card' && $option !== 'credit_sale' && $option !== 'wallet' && $option !== 'cheque' && $option !== 'gift_card' && $option !== 'deposit' && $option !== 'paypal' && $option !== 'pesapal')
                        <div class="payment-option-custom-item">
                            <input type="text" value="{{ $option }}" class="payment-option-custom-input" name="options[]" placeholder="Payment option name">
                            <button type="button" class="payment-option-custom-remove">×</button>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Invoice Template Modal -->
    <div id="invoice-template-edit-modal" tabindex="-1" role="dialog" aria-labelledby="invoice-template-edit-modal-label" aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="invoice-template-edit-modal-label">Edit Invoice Template</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                </div>
                
                <!-- Body -->
                <div class="modal-body">
                    <form id="invoice-template-edit-form" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="invoice_id" id="edit-invoice-id">
                        <input type="hidden" name="is_default" id="edit-is-default">
                        
                        <!-- Row 1: Invoice Type, Template Name, Prefix -->
                        <div class="invoice-edit-form-row">
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Invoice Paper Type <span style="color: red;">*</span></label>
                                <select name="size" id="edit-size" class="invoice-edit-select" required>
                                    <option value="a4">A4</option>
                                    <option value="58mm">58mm (Thermal receipt)</option>
                                    <option value="80mm">80mm (Thermal receipt)</option>
                                </select>
                                <div class="invoice-edit-error" id="edit-size-error"></div>
                            </div>
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Template Name <span style="color: red;">*</span></label>
                                <input type="text" name="template_name" id="edit-template-name" class="invoice-edit-input" required placeholder="Enter template name">
                                <div class="invoice-edit-error" id="edit-template-name-error"></div>
                            </div>
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Prefix <span style="color: red;">*</span></label>
                                <input type="text" name="prefix" id="edit-prefix" class="invoice-edit-input" required minlength="2" maxlength="10" placeholder="Enter item prefix">
                                <div class="invoice-edit-error" id="edit-prefix-error"></div>
                                <small id="edit-prefix-message" style="display: block; margin-top: 4px; color: #707070;"></small>
                            </div>
                        </div>

                        <!-- Row 2: Numbering Type, Number Of Digit, Start Number -->
                        <div class="invoice-edit-form-row">
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Numbering Order <span style="color: red;">*</span></label>
                                <select name="numbering_type" id="edit-numbering-type" class="invoice-edit-select numberingType" required>
                                    <option value="sequential">Sequential</option>
                                    <option value="random">Random</option>
                                    <option value="datewise">Date Wise</option>
                                </select>
                                <div class="invoice-edit-error" id="edit-numbering-type-error"></div>
                            </div>
                            <div class="invoice-edit-form-group digit_number" style="display: none;">
                                <label class="invoice-edit-label">Number Of Digit <span style="color: red;">*</span></label>
                                <input type="number" name="number_of_digit" id="edit-number-of-digit" class="invoice-edit-input" min="6" max="12" placeholder="Enter number of digits">
                                <div class="invoice-edit-error" id="edit-number-of-digit-error"></div>
                            </div>
                            <div class="invoice-edit-form-group start_number" style="display: none;">
                                <label class="invoice-edit-label">Start Number</label>
                                <input type="text" name="start_number" id="edit-start-number" class="invoice-edit-input" placeholder="Enter start number">
                                <div class="invoice-edit-error" id="edit-start-number-error"></div>
                            </div>
                        </div>

                        <!-- Row 3: Header Text, Footer Text, Company Logo -->
                        <div class="invoice-edit-form-row">
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Header Text</label>
                                <input type="text" name="header_text" id="edit-header-text" class="invoice-edit-input validate-input" data-min="2" data-max="100" data-target="#edit-header-text-message" placeholder="Enter header text">
                                <small id="edit-header-text-message" style="display: block; margin-top: 4px; color: #707070;"></small>
                            </div>
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Footer Text</label>
                                <input type="text" name="footer_text" id="edit-footer-text" class="invoice-edit-input validate-input" data-min="2" data-max="100" data-target="#edit-footer-text-message" placeholder="Enter footer text">
                                <small id="edit-footer-text-message" style="display: block; margin-top: 4px; color: #707070;"></small>
                            </div>
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Company Logo</label>
                                <input type="file" name="company_logo" id="edit-company-logo" class="invoice-edit-file-input" accept="image/*">
                                <div id="edit-company-logo-preview" style="margin-top: 8px;"></div>
                            </div>
                        </div>

                        <!-- Row 4: Logo Height, Logo Width, Primary Color -->
                        <div class="invoice-edit-form-row">
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Logo Height</label>
                                <input type="number" name="logo_height" id="edit-logo-height" class="invoice-edit-input" placeholder="Enter logo height">
                            </div>
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Logo Width</label>
                                <input type="number" name="logo_width" id="edit-logo-width" class="invoice-edit-input" placeholder="Enter logo width">
                            </div>
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Brand Color</label>
                                <input type="color" name="primary_color" id="edit-primary-color" class="invoice-edit-color-input" value="#0036B3">
                            </div>
                        </div>

                        <!-- Row 5: Invoice Date Format -->
                        <div class="invoice-edit-form-row">
                            <div class="invoice-edit-form-group">
                                <label class="invoice-edit-label">Invoice Date Format</label>
                                <select name="invoice_date_format" id="edit-invoice-date-format" class="invoice-edit-select">
                                    <option value="d.m.y h:m A">d.m.y h:m A</option>
                                    <option value="m.d.y h:m A">m.d.y h:m A</option>
                                    <option value="y.m.d h:m A">y.m.d h:m A</option>
                                    <option value="d-m-y h:m A">d-m-y h:m A</option>
                                    <option value="y-m-d h:m A">y-m-d h:m A</option>
                                    <option value="d/m/y h:m A">d/m/y h:m A</option>
                                </select>
                            </div>
                            <div class="invoice-edit-form-group"></div>
                            <div class="invoice-edit-form-group"></div>
                        </div>

                        <!-- Checkboxes -->
                        <div class="invoice-edit-checkbox-container">
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" id="edit-select-all">
                                <label for="edit-select-all"><strong>Select All</strong></label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_barcode]" id="edit-show-barcode" value="1">
                                <label for="edit-show-barcode">Show Barcode</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_qr_code]" id="edit-show-qr-code" value="1">
                                <label for="edit-show-qr-code">Show QR Code</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_description]" id="edit-show-description" value="1">
                                <label for="edit-show-description">Show Description (Only 58mm,80mm)</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_in_words]" id="edit-show-in-words" value="1">
                                <label for="edit-show-in-words">Show In Words</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[active_primary_color]" id="edit-active-primary-color" value="1">
                                <label for="edit-active-primary-color">Active Primary Color</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_warehouse_info]" id="edit-show-warehouse-info" value="1">
                                <label for="edit-show-warehouse-info">Show Warehouse Info</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_bill_to_info]" id="edit-show-bill-to-info" value="1">
                                <label for="edit-show-bill-to-info">Show Bill TO Info</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_biller_info]" id="edit-show-biller-info" value="1">
                                <label for="edit-show-biller-info">Received By Info</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_footer_text]" id="edit-show-footer-text" value="1">
                                <label for="edit-show-footer-text">Show Footer Text</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_payment_note]" id="edit-show-payment-note" value="1">
                                <label for="edit-show-payment-note">Show Payment Note</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[show_ref_number]" id="edit-show-ref-number" value="1">
                                <label for="edit-show-ref-number">Show Reference No</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[active_date_format]" id="edit-active-date-format" value="1">
                                <label for="edit-active-date-format">Active Date Format</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[active_generat_settings]" id="edit-active-generat-settings" value="1">
                                <label for="edit-active-generat-settings">Invoice Generate Setting</label>
                            </div>
                            <div class="invoice-edit-checkbox-item">
                                <input type="checkbox" name="show_column[active_logo_height_width]" id="edit-active-logo-height-width" value="1">
                                <label for="edit-active-logo-height-width">Active Logo Height Width</label>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Footer -->
                <div class="invoice-edit-submit-container">
                    <button type="button" class="invoice-edit-submit-btn" id="invoice-template-edit-submit-btn" disabled>Update Invoice Template</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Invoice Template Modal -->
    <div id="invoice-template-create-modal" tabindex="-1" role="dialog" aria-labelledby="invoice-template-create-modal-label" aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="invoice-template-create-modal-label">Create New Invoice Template</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M15 5L5 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5 5L15 15" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                </div>
                
                <!-- Body -->
                <div class="modal-body">
                    <!-- Form Container (Left Side) -->
                    <div class="invoice-create-form-container">
                        <form id="invoice-template-create-form" enctype="multipart/form-data">
                            @csrf
                        
                        <!-- Template Name (Full Width) -->
                        <div class="invoice-create-form-row">
                            <div class="invoice-create-form-group full-width">
                                <label class="invoice-create-label">Template Name <span style="color: red;">*</span></label>
                                <input type="text" name="template_name" id="create-template-name" class="invoice-create-input" required placeholder="Enter template name">
                                <div class="invoice-create-error" id="create-template-name-error"></div>
                            </div>
                        </div>

                        <!-- Invoice Paper Type and Prefix -->
                        <div class="invoice-create-form-row">
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Invoice Paper Type <span style="color: red;">*</span></label>
                                <select name="size" id="create-size" class="invoice-create-select" required>
                                    <option value="a4">A4</option>
                                    <option value="58mm">58mm (Thermal receipt)</option>
                                    <option value="80mm">80mm (Thermal receipt)</option>
                                </select>
                                <div class="invoice-create-error" id="create-size-error"></div>
                            </div>
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Prefix <span style="color: red;">*</span></label>
                                <input type="text" name="prefix" id="create-prefix" class="invoice-create-input" required minlength="2" maxlength="10" placeholder="Enter item prefix">
                                <div class="invoice-create-error" id="create-prefix-error"></div>
                                <small id="create-prefix-message" style="display: block; margin-top: 4px; color: #707070;"></small>
                            </div>
                        </div>

                        <!-- Invoice Date Format and Numbering Order -->
                        <div class="invoice-create-form-row">
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Invoice Date Format</label>
                                <select name="invoice_date_format" id="create-invoice-date-format" class="invoice-create-select">
                                    <option value="d.m.y h:m A">d.m.y h:m A</option>
                                    <option value="m.d.y h:m A">m.d.y h:m A</option>
                                    <option value="y.m.d h:m A">y.m.d h:m A</option>
                                    <option value="d-m-y h:m A">d-m-y h:m A</option>
                                    <option value="y-m-d h:m A">y-m-d h:m A</option>
                                    <option value="d/m/y h:m A">d/m/y h:m A</option>
                                </select>
                            </div>
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Numbering Order <span style="color: red;">*</span></label>
                                <select name="numbering_type" id="create-numbering-type" class="invoice-create-select numberingType" required>
                                    <option value="sequential">Sequential</option>
                                    <option value="random">Random</option>
                                    <option value="datewise">Date Wise</option>
                                </select>
                                <div class="invoice-create-error" id="create-numbering-type-error"></div>
                            </div>
                        </div>

                        <!-- Conditional Fields for Numbering Type -->
                        <div class="invoice-create-form-row digit_number" style="display: none;">
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Number Of Digit <span style="color: red;">*</span></label>
                                <input type="number" name="number_of_digit" id="create-number-of-digit" class="invoice-create-input" min="6" max="12" value="6" placeholder="Enter number of digits">
                                <div class="invoice-create-error" id="create-number-of-digit-error"></div>
                            </div>
                            <div class="invoice-create-form-group"></div>
                        </div>

                        <div class="invoice-create-form-row start_number" style="display: none;">
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Start Number <span style="color: red;">*</span></label>
                                <input type="text" name="start_number" id="create-start-number" class="invoice-create-input" placeholder="Enter start number">
                                <div class="invoice-create-error" id="create-start-number-error"></div>
                            </div>
                            <div class="invoice-create-form-group"></div>
                        </div>

                        <!-- Header Text, Footer Text, Brand Color -->
                        <div class="invoice-create-form-row">
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Header Text</label>
                                <input type="text" name="header_text" id="create-header-text" class="invoice-create-input validate-input" data-min="2" data-max="100" data-target="#create-header-text-message" placeholder="Enter header text">
                                <small id="create-header-text-message" style="display: block; margin-top: 4px; color: #707070;"></small>
                            </div>
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Footer Text</label>
                                <input type="text" name="footer_text" id="create-footer-text" class="invoice-create-input validate-input" data-min="2" data-max="100" data-target="#create-footer-text-message" placeholder="Enter footer text">
                                <small id="create-footer-text-message" style="display: block; margin-top: 4px; color: #707070;"></small>
                                <div class="invoice-create-checkbox-wrapper">
                                    <input type="checkbox" name="show_column[show_footer_text]" id="create-show-footer-text" value="1">
                                    <label for="create-show-footer-text">Show footer text</label>
                                </div>
                            </div>
                            <div class="invoice-create-form-group">
                                <label class="invoice-create-label">Brand Color</label>
                                <div class="invoice-create-color-wrapper">
                                    <div class="invoice-create-color-preview" id="create-color-preview">
                                        <input type="color" name="primary_color" id="create-primary-color" value="#0036B3" class="invoice-create-color-picker">
                                    </div>
                                    <input type="text" name="primary_color_display" id="create-primary-color-display" class="invoice-create-color-input" value="#0036B3" readonly>
                                </div>
                                <div class="invoice-create-checkbox-wrapper">
                                    <input type="checkbox" name="show_column[active_primary_color]" id="create-active-primary-color" value="1">
                                    <label for="create-active-primary-color">Apply color to invoice</label>
                                </div>
                            </div>
                        </div>

                        <!-- Toggle Sections -->
                        <div class="invoice-create-toggle-section">
                            <div class="invoice-create-toggle-item">
                                <div class="invoice-create-toggle" id="create-show-logo-toggle">
                                    <div class="invoice-create-toggle-handle"></div>
                                </div>
                                <div class="invoice-create-toggle-label">Show logo on invoice</div>
                                <input type="hidden" name="show_logo" id="create-show-logo" value="0">
                            </div>
                        </div>

                        <!-- Logo Upload Section (Shown when toggle is active) -->
                        <div class="invoice-create-logo-upload-section" id="create-logo-upload-section">
                            <div class="invoice-create-logo-upload-container">
                                <div class="invoice-create-logo-avatar" id="create-logo-avatar">
                                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="4" y="6" width="24" height="20" rx="2" fill="#6A7282"/>
                                        <path d="M4 12L16 18L28 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div class="invoice-create-logo-info">
                                    <div class="invoice-create-logo-title">Upload Your Company Logo</div>
                                    <div class="invoice-create-logo-description">Formats allowed are .png, .jpg, .jpeg, .gif</div>
                                </div>
                                <button type="button" class="invoice-create-logo-upload-btn" id="create-logo-upload-btn">Upload</button>
                                <input type="file" name="company_logo" id="create-company-logo" accept="image/png,image/jpg,image/jpeg,image/gif" style="display: none;">
                            </div>
                            <div class="invoice-create-logo-dimensions">
                                <div class="invoice-create-form-group" style="flex: 1;">
                                    <label class="invoice-create-label">Logo Height</label>
                                    <input type="number" name="logo_height" id="create-logo-height" class="invoice-create-input" value="80" placeholder="Enter logo height">
                                </div>
                                <div class="invoice-create-logo-dimension-separator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M18 6L6 18M6 6L18 18" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div class="invoice-create-form-group" style="flex: 1;">
                                    <label class="invoice-create-label">Logo Width</label>
                                    <input type="number" name="logo_width" id="create-logo-width" class="invoice-create-input" value="120" placeholder="Enter logo width">
                                </div>
                            </div>
                        </div>

                        <div class="invoice-create-toggle-section">
                            <div class="invoice-create-toggle-item">
                                <div class="invoice-create-toggle" id="create-customize-fields-toggle">
                                    <div class="invoice-create-toggle-handle"></div>
                                </div>
                                <div class="invoice-create-toggle-label">Customize invoice fields</div>
                                <input type="hidden" name="customize_fields" id="create-customize-fields" value="0">
                            </div>
                        </div>

                        <!-- Default Checkbox -->
                        <div class="invoice-create-form-row">
                            <div class="invoice-create-form-group">
                                <div class="invoice-create-checkbox-wrapper">
                                    <input type="checkbox" name="is_default" id="create-is-default" value="1">
                                    <label for="create-is-default"><strong>Default</strong></label>
                                </div>
                            </div>
                        </div>

                        <!-- Customize Fields Section (Hidden by default) -->
                        <div class="invoice-create-customize-fields" id="create-customize-fields-section">
                            <div class="invoice-create-customize-checkbox-container">
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" id="create-select-all" class="invoice-create-customize-checkbox">
                                    <label for="create-select-all" class="invoice-create-customize-checkbox-label"><strong>Select All</strong></label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_barcode]" id="create-show-barcode" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-barcode" class="invoice-create-customize-checkbox-label">Show Barcode</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_qr_code]" id="create-show-qr-code" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-qr-code" class="invoice-create-customize-checkbox-label">Show QR Code</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_description]" id="create-show-description" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-description" class="invoice-create-customize-checkbox-label">Show Description (Only 58mm,80mm)</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_in_words]" id="create-show-in-words" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-in-words" class="invoice-create-customize-checkbox-label">Show In Words</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_warehouse_info]" id="create-show-warehouse-info" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-warehouse-info" class="invoice-create-customize-checkbox-label">Show Warehouse Info</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_bill_to_info]" id="create-show-bill-to-info" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-bill-to-info" class="invoice-create-customize-checkbox-label">Show Bill TO Info</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_biller_info]" id="create-show-biller-info" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-biller-info" class="invoice-create-customize-checkbox-label">Received By Info</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_payment_note]" id="create-show-payment-note" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-payment-note" class="invoice-create-customize-checkbox-label">Show Payment Note</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[show_ref_number]" id="create-show-ref-number" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-show-ref-number" class="invoice-create-customize-checkbox-label">Show Reference No</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[active_date_format]" id="create-active-date-format" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-active-date-format" class="invoice-create-customize-checkbox-label">Active Date Format</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[active_generat_settings]" id="create-active-generat-settings" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-active-generat-settings" class="invoice-create-customize-checkbox-label">Invoice Generate Setting</label>
                                </div>
                                <div class="invoice-create-customize-checkbox-row">
                                    <input type="checkbox" name="show_column[active_logo_height_width]" id="create-active-logo-height-width" value="1" class="invoice-create-customize-checkbox">
                                    <label for="create-active-logo-height-width" class="invoice-create-customize-checkbox-label">Active Logo Height Width</label>
                                </div>
                            </div>
                        </div>
                        </form>
                        
                        <!-- Footer Button -->
                        <div class="invoice-create-submit-container">
                            <button type="button" class="invoice-create-submit-btn" id="invoice-template-create-submit-btn" disabled>Add New Invoice Template</button>
                        </div>
                    </div>
                    
                    <!-- Preview Container (Right Side) -->
                    <div class="invoice-create-preview-container">
                        <div class="invoice-preview" id="invoice-preview">
                            <!-- Header Section with Logo and Company Info -->
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E5E7EB;">
                                <div style="flex: 1;">
                                    <div id="preview-warehouse-info">
                                        <h2 style="margin: 0 0 8px 0; font-size: 20px; font-weight: 600; color: #030712;">Tillmate POS</h2>
                                        <div style="font-size: 13px; color: #707070; line-height: 1.6;">
                                            <div>Address: 123 Main Street, City</div>
                                            <div>Phone: +1 234 567 8900</div>
                                        </div>
                                    </div>
                                </div>
                                <div style="text-align: center; flex-shrink: 0;">
                                    <img src="" alt="Logo" id="preview-logo" style="display: none; max-width: 120px; max-height: 80px; object-fit: contain;">
                                </div>
                                <div style="flex: 1; text-align: right;">
                                    <div style="font-size: 13px; color: #707070; line-height: 1.8;">
                                        <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; padding: 4px 0;">
                                            <span>Reference:</span>
                                            <span id="preview-invoice-number">INV2141120</span>
                                        </div>
                                        <div id="preview-date-row" style="display: none; justify-content: space-between; border-bottom: 1px solid #ddd; padding: 4px 0;">
                                            <span>Date:</span>
                                            <span id="preview-date"></span>
                                        </div>
                                        <div id="preview-biller-row" style="display: none; justify-content: space-between; border-bottom: 1px solid #ddd; padding: 4px 0;">
                                            <span>Served By:</span>
                                            <span>Alex (kimunhae1)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bill To Section -->
                            <div id="preview-bill-to" style="margin-bottom: 16px;">
                                <h3 style="margin: 0 0 8px 0; padding: 4px 10px; font-size: 14px; font-weight: 600; color: white; background-color: #014b94;">Bill To</h3>
                                <div style="margin-left: 10px; font-size: 13px; color: #030712; line-height: 1.6;">
                                    <div>Customer: John Doe</div>
                                    <div>Address: 456 Customer St, City</div>
                                    <div>Phone: +1 234 567 8901</div>
                                </div>
                            </div>

                            <!-- Products Table -->
                            <table class="invoice-preview-table" style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
                                <thead>
                                    <tr style="background-color: #014b94; color: white;">
                                        <th style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 12px;">#</th>
                                        <th style="border: 1px solid #222; padding: 6px 8px; text-align: left; font-size: 12px;">Description</th>
                                        <th style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 12px;">Qty</th>
                                        <th style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 12px;">Unit Price</th>
                                        <th style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 12px;">Total</th>
                                        <th style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 12px;">Tax</th>
                                        <th style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 12px;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">1</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; font-size: 13px;">Organic Fuji Apple</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">100</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">250.00</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">25,000.00</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">2,250.00</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">27,250.00</td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">2</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; font-size: 13px;">Whole Wheat Bread</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">50</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">150.00</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">7,500.00</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">675.00</td>
                                        <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; font-size: 13px;">8,175.00</td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Summary Section -->
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td rowspan="4" id="preview-payment-note" style="border: 1px solid #222; padding: 8px; vertical-align: top; width: 50%; background-color: rgb(205, 218, 235);">
                                        <strong>Note:</strong><br>
                                        Thank you for your business
                                    </td>
                                    <td colspan="2" style="border: 1px solid #222; padding: 6px 8px; background-color: rgb(205, 218, 235); font-size: 13px;">Total Before Tax</td>
                                    <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; background-color: rgb(205, 218, 235); font-size: 13px;">32,500.00</td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="border: 1px solid #222; padding: 6px 8px; background-color: rgb(205, 218, 235); font-size: 13px;">Tax</td>
                                    <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; background-color: rgb(205, 218, 235); font-size: 13px;">2,925.00</td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="border: 1px solid #222; padding: 6px 8px; background-color: rgb(205, 218, 235); font-size: 13px;">Discount</td>
                                    <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; background-color: rgb(205, 218, 235); font-size: 13px;">0.00</td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="border: 1px solid #222; padding: 6px 8px; background-color: rgb(205, 218, 235); font-size: 13px; font-weight: 600;">Grand Total</td>
                                    <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; background-color: rgb(205, 218, 235); font-size: 13px; font-weight: 600;">35,425.00</td>
                                </tr>
                                <tr>
                                    <td id="preview-in-words" rowspan="3" style="border: 1px solid #222; padding: 8px; vertical-align: top; background-color: rgb(205, 218, 235); font-size: 13px; display: none;">
                                        <strong>In Words:</strong><br>
                                        Thirty Five Thousand Four Hundred Twenty Five Dollars Only
                                    </td>
                                    <td colspan="2" style="border: 1px solid #222; padding: 6px 8px; background-color: rgb(205, 218, 235); font-size: 13px;">Paid</td>
                                    <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; background-color: rgb(205, 218, 235); font-size: 13px;">35,425.00</td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="border: 1px solid #222; padding: 6px 8px; background-color: rgb(205, 218, 235); font-size: 13px;">Due</td>
                                    <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; background-color: rgb(205, 218, 235); font-size: 13px;">0.00</td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="border: 1px solid #222; padding: 6px 8px; background-color: rgb(205, 218, 235); font-size: 13px;">Total Due</td>
                                    <td style="border: 1px solid #222; padding: 6px 8px; text-align: center; background-color: rgb(205, 218, 235); font-size: 13px;">0.00</td>
                                </tr>
                            </table>

                            <!-- Footer with Barcode/QR -->
                            <div style="text-align: center; margin-top: 16px;">
                                <div id="preview-barcode" style="display: none; margin: 16px 0;">
                                    <div style="height: 50px; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, #fff 2px, #fff 4px); width: 250px; margin: 0 auto;"></div>
                                    <div style="font-size: 11px; margin-top: 4px;">INV2141120</div>
                                </div>
                                <div id="preview-qrcode" style="display: none; margin: 16px 0;">
                                    <div style="width: 100px; height: 100px; background: #000; margin: 0 auto;"></div>
                                    <div style="font-size: 11px; margin-top: 4px;">Scan for details</div>
                                </div>
                                <div id="preview-footer-text" style="display: none; margin-top: 16px; font-size: 13px; font-weight: 600;">Thank you for shopping with us!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div class="toast-container" id="toast-container"></div>
@endsection

@push('scripts')
    <script>
        // Toast Notification Function - Defined globally for use throughout
        function showToast(message, type = 'success') {
            var toast = $('<div class="toast-notification ' + type + '">' +
                '<div class="toast-content">' +
                '<span class="toast-icon">' + (type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ') + '</span>' +
                '<span class="toast-message">' + message + '</span>' +
                '<button type="button" class="toast-close" onclick="$(this).closest(\'.toast-notification\').remove()">×</button>' +
                '</div>' +
                '</div>');
            
            $('#toast-container').append(toast);
            setTimeout(function() {
                toast.addClass('show');
            }, 10);
            
            // Auto remove after 5 seconds
            setTimeout(function() {
                toast.removeClass('show');
                setTimeout(function() {
                    toast.remove();
                }, 300);
            }, 5000);
        }

        $(document).ready(function() {
            // Action Menu Dropdown Toggle
            $(document).on('click', '.invoice-template-action-menu-btn', function(e) {
                e.stopPropagation();
                var $btn = $(this);
                var $menu = $btn.siblings('.invoice-template-action-menu-dropdown');
                var $card = $btn.closest('.invoice-template-card');
                
                // Close all other menus
                $('.invoice-template-action-menu-dropdown').not($menu).removeClass('show');
                
                // Calculate position for fixed positioning
                var btnOffset = $btn.offset();
                var btnWidth = $btn.outerWidth();
                var btnHeight = $btn.outerHeight();
                var menuWidth = 202; // Fixed width from CSS
                var scrollTop = $(window).scrollTop();
                var scrollLeft = $(window).scrollLeft();
                
                // Align dropdown's right edge with button's right edge
                // Calculate left position: button right edge - menu width
                var leftPosition = btnOffset.left + btnWidth - menuWidth;
                
                // Ensure menu doesn't go off-screen on the left
                var minLeft = scrollLeft + 10;
                if (leftPosition < minLeft) {
                    leftPosition = minLeft;
                }
                
                // Position dropdown fixed relative to viewport, aligned with button
                $menu.css({
                    'position': 'fixed',
                    'top': (btnOffset.top - scrollTop + btnHeight + 4) + 'px',
                    'left': (leftPosition - scrollLeft) + 'px',
                    'right': 'auto',
                    'bottom': 'auto'
                });
                
                // Toggle current menu
                $menu.toggleClass('show');
            });
            
            // Close action menu when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.invoice-template-card').length) {
                    $('.invoice-template-action-menu-dropdown').removeClass('show');
                }
            });
            
            // Close dropdown on scroll to prevent positioning issues
            $(window).on('scroll', function() {
                $('.invoice-template-action-menu-dropdown').removeClass('show');
            });

            // Set Default Action
            $(document).on('click', '.invoice-template-action-set-default', function(e) {
                e.stopPropagation();
                var button = $(this);
                var id = button.data('invoice-id');
                var url = button.data('url');
                
                // Close menu
                $(this).closest('.invoice-template-action-menu-dropdown').removeClass('show');
                
                if (confirm('Are you sure you want to set this as default?')) {
                    $('#table-loader').show();

                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'PUT',
                            id: id,
                            column: 'is_default'
                        },
                        success: function() {
                            showToast('Invoice template set as default successfully!', 'success');
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        },
                        error: function(xhr) {
                            var errorMessage = 'Failed to update status. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            showToast(errorMessage, 'error');
                            $('#table-loader').hide();
                        }
                    });
                }
            });

            // Edit Action - Open Modal
            $(document).on('click', '.invoice-template-action-edit', function(e) {
                e.stopPropagation();
                var invoiceId = $(this).data('invoice-id');
                
                // Close menu
                $(this).closest('.invoice-template-action-menu-dropdown').removeClass('show');
                
                // Get invoice data from card data attribute
                var $card = $(this).closest('.invoice-template-card');
                var invoiceDataAttr = $card.attr('data-invoice-data');
                
                if (invoiceDataAttr) {
                    try {
                        // Parse JSON string
                        var invoiceData = typeof invoiceDataAttr === 'string' ? JSON.parse(invoiceDataAttr) : invoiceDataAttr;
                        // Populate modal
                        populateEditModal(invoiceData);
                        // Show modal
                        $('#invoice-template-edit-modal').modal('show');
                    } catch (e) {
                        console.error('Error parsing invoice data:', e);
                        alert('Error loading invoice template data.');
                    }
                } else {
                    alert('Error loading invoice template data.');
                }
            });

            // Populate Edit Modal
            function populateEditModal(data) {
                // Set invoice ID
                $('#edit-invoice-id').val(data.id);
                
                // Set form values
                $('#edit-size').val(data.size || 'a4');
                $('#edit-template-name').val(data.template_name || '');
                $('#edit-prefix').val(data.prefix || '');
                $('#edit-numbering-type').val(data.numbering_type || 'sequential');
                $('#edit-number-of-digit').val(data.number_of_digit || '');
                $('#edit-start-number').val(data.start_number || '');
                $('#edit-header-text').val(data.header_text || '');
                $('#edit-footer-text').val(data.footer_text || '');
                $('#edit-logo-height').val(data.logo_height || '');
                $('#edit-logo-width').val(data.logo_width || '');
                $('#edit-primary-color').val(data.primary_color || '#0036B3');
                $('#edit-invoice-date-format').val(data.invoice_date_format || 'd.m.y h:m A');
                $('#edit-is-default').val(data.is_default || '0');

                // Handle numbering type visibility
                handleNumberingType(data.numbering_type || 'sequential');

                // Populate checkboxes
                if (data.show_column) {
                    $('#edit-show-barcode').prop('checked', data.show_column.show_barcode == 1);
                    $('#edit-show-qr-code').prop('checked', data.show_column.show_qr_code == 1);
                    $('#edit-show-description').prop('checked', data.show_column.show_description == 1);
                    $('#edit-show-in-words').prop('checked', data.show_column.show_in_words == 1);
                    $('#edit-active-primary-color').prop('checked', data.show_column.active_primary_color == 1);
                    $('#edit-show-warehouse-info').prop('checked', data.show_column.show_warehouse_info == 1);
                    $('#edit-show-bill-to-info').prop('checked', data.show_column.show_bill_to_info == 1);
                    $('#edit-show-biller-info').prop('checked', data.show_column.show_biller_info == 1);
                    $('#edit-show-footer-text').prop('checked', data.show_column.show_footer_text == 1);
                    $('#edit-show-payment-note').prop('checked', data.show_column.show_payment_note == 1);
                    $('#edit-show-ref-number').prop('checked', data.show_column.show_ref_number == 1);
                    $('#edit-active-date-format').prop('checked', data.show_column.active_date_format == 1);
                    $('#edit-active-generat-settings').prop('checked', data.show_column.active_generat_settings == 1);
                    $('#edit-active-logo-height-width').prop('checked', data.show_column.active_logo_height_width == 1);
                } else {
                    // Uncheck all if no show_column data
                    $('#invoice-template-edit-form input[name^="show_column"]').prop('checked', false);
                }

                // Show company logo preview if exists
                if (data.company_logo) {
                    $('#edit-company-logo-preview').html('<img src="' + data.company_logo + '" height="50" class="mt-2">');
                } else {
                    $('#edit-company-logo-preview').html('');
                }

                // Trigger prefix validation
                $('#edit-prefix').trigger('input');

                // Validate form
                validateEditForm();
            }

            // Handle Numbering Type Change
            function handleNumberingType(type) {
                if (type == 'sequential') {
                    $('.digit_number').hide();
                    $('.start_number').show();
                    $('#edit-number-of-digit').removeAttr('required');
                    $('#edit-start-number').attr('required', 'required');
                } else if (type == 'random') {
                    $('.digit_number').show();
                    $('.start_number').hide();
                    $('#edit-number-of-digit').attr('required', 'required');
                    $('#edit-start-number').removeAttr('required');
                } else {
                    $('.digit_number').hide();
                    $('.start_number').hide();
                    $('#edit-number-of-digit').removeAttr('required');
                    $('#edit-start-number').removeAttr('required');
                }
            }

            // Numbering Type Change Handler
            $(document).on('change', '#edit-numbering-type', function() {
                handleNumberingType($(this).val());
                validateEditForm();
            });

            // Form Validation
            function validateEditForm() {
                var isValid = true;
                
                // Required fields
                if (!$('#edit-size').val()) isValid = false;
                if (!$('#edit-template-name').val().trim()) isValid = false;
                if (!$('#edit-prefix').val().trim() || $('#edit-prefix').val().length < 2 || $('#edit-prefix').val().length > 10) isValid = false;
                if (!$('#edit-numbering-type').val()) isValid = false;
                
                // Conditional required fields
                if ($('#edit-numbering-type').val() == 'random' && (!$('#edit-number-of-digit').val() || $('#edit-number-of-digit').val() < 6 || $('#edit-number-of-digit').val() > 12)) {
                    isValid = false;
                }
                if ($('#edit-numbering-type').val() == 'sequential' && !$('#edit-start-number').val().trim()) {
                    isValid = false;
                }

                // Enable/disable submit button
                $('#invoice-template-edit-submit-btn').prop('disabled', !isValid);
                
                return isValid;
            }

            // Real-time validation
            $(document).on('input change', '#invoice-template-edit-form input[required], #invoice-template-edit-form select[required]', function() {
                validateEditForm();
            });

            // Prefix validation
            $(document).on('input', '#edit-prefix', function() {
                var length = $(this).val().length;
                var $message = $('#edit-prefix-message');
                
                if (length == 0) {
                    $message.text('').css('color', '');
                } else if (length < 2) {
                    $message.text('Minimum 2 characters required.').css('color', 'red');
                } else if (length > 10) {
                    $message.text('Maximum 10 characters allowed.').css('color', 'red');
                } else {
                    $message.text('Good input ✅').css('color', 'green');
                }
                validateEditForm();
            });

            // Number of digit validation
            $(document).on('input', '#edit-number-of-digit', function() {
                var value = parseInt($(this).val(), 10);
                if (value < 6 || value > 12) {
                    $(this).css('border-color', 'red');
                } else {
                    $(this).css('border-color', 'green');
                }
                validateEditForm();
            });

            // Validate input fields
            $(document).on('input', '.validate-input', function() {
                let $this = $(this);
                let min = parseInt($this.data('min'));
                let max = parseInt($this.data('max'));
                let target = $this.data('target');
                let value = $this.val();
                let message = '';
                let color = 'red';

                if (value.length > max) {
                    $this.val(value.substring(0, max));
                    message = `Maximum ${max} characters allowed.`;
                } else if (value.length > 0 && value.length < min) {
                    message = `Must be at least ${min} characters.`;
                } else if (value.length >= min) {
                    message = 'Looks good!';
                    color = 'green';
                }

                $(target).text(message).css('color', color);
            });

            // Select All Checkbox
            $(document).on('change', '#edit-select-all', function() {
                var isChecked = $(this).is(':checked');
                $('#invoice-template-edit-form input[name^="show_column"]').prop('checked', isChecked);
            });

            // Form Submit
            $(document).on('click', '#invoice-template-edit-submit-btn', function(e) {
                e.preventDefault();
                
                if (!validateEditForm()) {
                    alert('Please fill in all required fields correctly.');
                    return;
                }

                var formData = new FormData($('#invoice-template-edit-form')[0]);
                var invoiceId = $('#edit-invoice-id').val();
                var submitBtn = $(this);
                
                submitBtn.prop('disabled', true).text('Updating...');

                $.ajax({
                    url: '{{ route("settings.invoice.update", ":id") }}'.replace(':id', invoiceId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'html', // Controller returns redirect
                    success: function(response, textStatus, xhr) {
                        $('#invoice-template-edit-modal').modal('hide');
                        showToast('Invoice template updated successfully!', 'success');
                        // Reload after a short delay to show toast
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        var errorMessage = 'Error updating invoice template. Please try again.';
                        
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            var errors = xhr.responseJSON.errors;
                            var firstError = '';
                            $.each(errors, function(field, messages) {
                                var fieldId = 'edit-' + field.replace(/_/g, '-');
                                var errorDiv = $('#' + fieldId + '-error');
                                if (errorDiv.length) {
                                    errorDiv.text(messages[0]).addClass('show');
                                }
                                if (!firstError) {
                                    firstError = messages[0];
                                }
                            });
                            if (firstError) {
                                errorMessage = firstError;
                            }
                        } else if (xhr.responseText) {
                            // Try to extract error from HTML response
                            var $response = $(xhr.responseText);
                            var alertText = $response.find('.alert-danger, .not_permitted, .customMessage').text();
                            if (alertText) {
                                errorMessage = alertText.trim();
                            }
                        }
                        
                        showToast(errorMessage, 'error');
                        submitBtn.prop('disabled', false).text('Update Invoice Template');
                        validateEditForm(); // Re-validate to update button state
                    }
                });
            });

            // Modal Backdrop Blur
            $('#invoice-template-edit-modal').on('shown.bs.modal', function() {
                $('.modal-backdrop').addClass('invoice-template-modal-backdrop');
                // Trigger numbering type change to ensure fields are shown/hidden correctly
                $('#edit-numbering-type').trigger('change');
            });

            $('#invoice-template-edit-modal').on('hidden.bs.modal', function() {
                $('.modal-backdrop').removeClass('invoice-template-modal-backdrop');
                // Reset form
                $('#invoice-template-edit-form')[0].reset();
                $('#edit-company-logo-preview').html('');
                $('.invoice-edit-error').removeClass('show').text('');
                $('#invoice-template-edit-submit-btn').prop('disabled', true);
            });

            // Create Modal - Open on card click
            $(document).on('click', '#invoice-template-create-card-btn', function(e) {
                e.preventDefault();
                $('#invoice-template-create-modal').modal('show');
            });

            // Create Modal - Handle Numbering Type Change
            function handleCreateNumberingType(type) {
                if (type == 'sequential') {
                    $('.digit_number').hide();
                    $('.start_number').show();
                    $('#create-number-of-digit').removeAttr('required');
                    $('#create-start-number').attr('required', 'required');
                } else if (type == 'random') {
                    $('.digit_number').show();
                    $('.start_number').hide();
                    $('#create-number-of-digit').attr('required', 'required');
                    $('#create-start-number').removeAttr('required');
                } else {
                    $('.digit_number').hide();
                    $('.start_number').hide();
                    $('#create-number-of-digit').removeAttr('required');
                    $('#create-start-number').removeAttr('required');
                }
            }

            $(document).on('change', '#create-numbering-type', function() {
                handleCreateNumberingType($(this).val());
                validateCreateForm();
            });

            // Create Modal - Toggle Functionality
            $(document).on('click', '#create-show-logo-toggle', function() {
                $(this).toggleClass('active');
                var isActive = $(this).hasClass('active');
                $('#create-show-logo').val(isActive ? '1' : '0');
                $('#create-logo-upload-section').toggleClass('show', isActive);
            });

            // Create Modal - Logo Upload Button
            $(document).on('click', '#create-logo-upload-btn', function() {
                $('#create-company-logo').click();
            });

            // Create Modal - Logo File Change
            $(document).on('change', '#create-company-logo', function() {
                var file = this.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        var img = $('<img>').attr('src', e.target.result);
                        $('#create-logo-avatar').html(img);
                        updateInvoicePreview();
                    };
                    reader.readAsDataURL(file);
                }
            });

            $(document).on('click', '#create-customize-fields-toggle', function() {
                $(this).toggleClass('active');
                $('#create-customize-fields').val($(this).hasClass('active') ? '1' : '0');
                $('#create-customize-fields-section').toggleClass('show');
            });

            // Create Modal - Color Picker
            $(document).on('change input', '#create-primary-color', function() {
                var color = $(this).val();
                $('#create-color-preview').css('background', color);
                $('#create-primary-color-display').val(color.toUpperCase());
                updateInvoicePreview();
            });

            // Update Invoice Preview Function
            function updateInvoicePreview() {
                // Update Invoice Number with Prefix
                var prefix = $('#create-prefix').val().trim() || 'INV';
                var numberingType = $('#create-numbering-type').val();
                var invoiceNumber = '';
                
                if (numberingType === 'sequential') {
                    var startNumber = $('#create-start-number').val().trim() || '2141120';
                    invoiceNumber = prefix + startNumber;
                } else if (numberingType === 'random') {
                    var digits = $('#create-number-of-digit').val() || 6;
                    var randomNum = Math.floor(Math.random() * Math.pow(10, digits));
                    invoiceNumber = prefix + String(randomNum).padStart(digits, '0');
                } else {
                    // datewise
                    var now = new Date();
                    var dateStr = String(now.getDate()).padStart(2, '0') + 
                                  String(now.getMonth() + 1).padStart(2, '0') + 
                                  String(now.getFullYear()).slice(-2);
                    invoiceNumber = prefix + dateStr + '2141120';
                }
                
                $('#preview-invoice-number').text(invoiceNumber);

                // Update Header Text - Replace company name text
                var headerText = $('#create-header-text').val();
                if (headerText) {
                    $('#preview-warehouse-info h2').text(headerText);
                } else {
                    $('#preview-warehouse-info h2').text('Tillmate POS');
                }

                // Update Paper Type (Size) - Proper responsive handling
                var paperSize = $('#create-size').val() || 'a4';
                var $preview = $('#invoice-preview');
                var $table = $('.invoice-preview-table');
                
                if (paperSize === 'a4') {
                    $preview.css({
                        'width': '794px',
                        'min-width': '794px',
                        'font-size': '13px',
                        'padding': '20px'
                    });
                    $table.css({
                        'font-size': '13px',
                        'table-layout': 'auto'
                    });
                    $table.find('th, td').css({
                        'padding': '6px 8px',
                        'font-size': '12px'
                    });
                } else if (paperSize === '58mm') {
                    $preview.css({
                        'width': '220px',
                        'min-width': '220px',
                        'font-size': '8px',
                        'padding': '8px'
                    });
                    $table.css({
                        'font-size': '8px',
                        'table-layout': 'fixed'
                    });
                    $table.find('th, td').css({
                        'padding': '2px 3px',
                        'font-size': '7px',
                        'word-wrap': 'break-word'
                    });
                } else if (paperSize === '80mm') {
                    $preview.css({
                        'width': '302px',
                        'min-width': '302px',
                        'font-size': '9px',
                        'padding': '10px'
                    });
                    $table.css({
                        'font-size': '9px',
                        'table-layout': 'fixed'
                    });
                    $table.find('th, td').css({
                        'padding': '3px 4px',
                        'font-size': '8px',
                        'word-wrap': 'break-word'
                    });
                }

                // Update Footer Text
                var footerText = $('#create-footer-text').val() || 'Thank you for shopping with us!';
                var showFooterText = $('#create-show-footer-text').is(':checked');
                $('#preview-footer-text').text(footerText);
                if (showFooterText && footerText) {
                    $('#preview-footer-text').show();
                } else {
                    $('#preview-footer-text').hide();
                }

                // Update Brand Color
                var brandColor = $('#create-primary-color').val() || '#014b94';
                var applyColor = $('#create-active-primary-color').is(':checked');
                if (applyColor) {
                    $('#preview-bill-to h3').css('background-color', brandColor);
                    $('.invoice-preview-table thead tr').css('background-color', brandColor);
                } else {
                    $('#preview-bill-to h3').css('background-color', '#014b94');
                    $('.invoice-preview-table thead tr').css('background-color', '#014b94');
                }

                // Update Logo
                var logoFile = $('#create-company-logo')[0].files[0];
                var showLogo = $('#create-show-logo-toggle').hasClass('active');
                if (showLogo && logoFile) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#preview-logo').attr('src', e.target.result).css('display', 'block');
                        var logoHeight = $('#create-logo-height').val() || 80;
                        var logoWidth = $('#create-logo-width').val() || 120;
                        
                        // Scale logo for smaller paper sizes
                        if (paperSize === '58mm') {
                            logoHeight = Math.min(logoHeight, 40);
                            logoWidth = Math.min(logoWidth, 60);
                        } else if (paperSize === '80mm') {
                            logoHeight = Math.min(logoHeight, 60);
                            logoWidth = Math.min(logoWidth, 90);
                        }
                        
                        $('#preview-logo').css({
                            'max-width': logoWidth + 'px',
                            'max-height': logoHeight + 'px'
                        });
                    };
                    reader.readAsDataURL(logoFile);
                } else {
                    $('#preview-logo').css('display', 'none');
                }

                // Update Date Format
                var dateFormat = $('#create-invoice-date-format').val() || 'd.m.y h:m A';
                var activeDateFormat = $('#create-active-date-format').is(':checked');
                var now = new Date();
                var formattedDate = formatDate(now, dateFormat);
                
                if (activeDateFormat) {
                    $('#preview-date').text(formattedDate);
                    $('#preview-date-row').css('display', 'flex');
                } else {
                    $('#preview-date-row').css('display', 'none');
                }

                // Handle Customize Fields visibility - IMPORTANT: Only apply if toggle is active
                var customizeActive = $('#create-customize-fields-toggle').hasClass('active');
                
                if (customizeActive) {
                    // Show/Hide Barcode
                    var showBarcode = $('#create-show-barcode').is(':checked');
                    if (showBarcode) {
                        $('#preview-barcode').show();
                        $('#preview-barcode div:last-child').text(invoiceNumber);
                    } else {
                        $('#preview-barcode').hide();
                    }

                    // Show/Hide QR Code
                    var showQRCode = $('#create-show-qr-code').is(':checked');
                    if (showQRCode) {
                        $('#preview-qrcode').show();
                    } else {
                        $('#preview-qrcode').hide();
                    }

                    // Show/Hide In Words
                    var showInWords = $('#create-show-in-words').is(':checked');
                    if (showInWords) {
                        $('#preview-in-words').css('display', 'table-cell');
                    } else {
                        $('#preview-in-words').css('display', 'none');
                    }

                    // Show/Hide Warehouse Info
                    var showWarehouseInfo = $('#create-show-warehouse-info').is(':checked');
                    if (!showWarehouseInfo) {
                        $('#preview-warehouse-info').hide();
                    } else {
                        $('#preview-warehouse-info').show();
                    }

                    // Show/Hide Bill To Info
                    var showBillToInfo = $('#create-show-bill-to-info').is(':checked');
                    if (!showBillToInfo) {
                        $('#preview-bill-to').hide();
                    } else {
                        $('#preview-bill-to').show();
                    }

                    // Show/Hide Biller Info (Served By)
                    var showBillerInfo = $('#create-show-biller-info').is(':checked');
                    if (showBillerInfo) {
                        $('#preview-biller-row').css('display', 'flex');
                    } else {
                        $('#preview-biller-row').css('display', 'none');
                    }

                    // Show/Hide Payment Note
                    var showPaymentNote = $('#create-show-payment-note').is(':checked');
                    if (!showPaymentNote) {
                        $('#preview-payment-note').hide();
                    } else {
                        $('#preview-payment-note').show();
                    }
                } else {
                    // When customize is NOT active, show all elements by default
                    $('#preview-barcode').hide();
                    $('#preview-qrcode').hide();
                    $('#preview-in-words').css('display', 'none');
                    $('#preview-warehouse-info').show();
                    $('#preview-bill-to').show();
                    $('#preview-biller-row').css('display', 'none');
                    $('#preview-payment-note').show();
                }
                
                // Adjust scale to fit - with debounce to prevent layout thrashing
                setTimeout(function() {
                    adjustInvoiceScale();
                }, 100);
            }

            function adjustInvoiceScale() {
                var $container = $('.invoice-create-preview-container');
                var $preview = $('#invoice-preview');
                
                if ($container.length && $preview.length && $preview.is(':visible')) {
                    // Reset transform to get accurate measurements
                    $preview.css('transform', 'scale(1)');

                    var containerWidth = $container.width();
                    var containerHeight = $container.height();
                    var previewWidth = $preview.outerWidth();
                    var previewHeight = $preview.outerHeight();
                    
                    // Add some padding
                    var padding = 48; // 24px * 2
                    
                    var availableWidth = containerWidth - padding;
                    var availableHeight = containerHeight - padding;
                    
                    // Check logic to avoid division by zero
                    if (previewWidth > 0 && previewHeight > 0 && availableWidth > 0 && availableHeight > 0) {
                        var scaleX = availableWidth / previewWidth;
                        var scaleY = availableHeight / previewHeight;
                        
                        var scale = Math.min(scaleX, scaleY);
                        
                        // Only scale down, don't scale up if it fits
                        if (scale > 1) scale = 1;

                        $preview.css('transform', 'scale(' + scale + ')');
                    }
                }
            }

            $(window).on('resize', function() {
                if ($('#invoice-template-create-modal').hasClass('show')) {
                    adjustInvoiceScale();
                }
            });

            // Helper function to format date
            function formatDate(date, format) {
                var day = String(date.getDate()).padStart(2, '0');
                var month = String(date.getMonth() + 1).padStart(2, '0');
                var year = String(date.getFullYear()).slice(-2);
                var hours = String(date.getHours() % 12 || 12).padStart(2, '0');
                var minutes = String(date.getMinutes()).padStart(2, '0');
                var ampm = date.getHours() >= 12 ? 'PM' : 'AM';

                return format
                    .replace('d', day)
                    .replace('m', month)
                    .replace('y', year)
                    .replace('h', hours)
                    .replace('m', minutes)
                    .replace('A', ampm);
            }

            // Real-time preview updates - All input fields
            $(document).on('input change', '#create-prefix, #create-start-number, #create-number-of-digit, #create-header-text, #create-footer-text, #create-primary-color, #create-show-footer-text, #create-active-primary-color, #create-logo-height, #create-logo-width, #create-invoice-date-format, #create-numbering-type, #create-size, #create-template-name', function() {
                updateInvoicePreview();
            });

            // Update preview when logo toggle changes
            $(document).on('click', '#create-show-logo-toggle', function() {
                setTimeout(function() {
                    updateInvoicePreview();
                }, 100);
            });

            // Update preview when customize fields toggle changes
            $(document).on('click', '#create-customize-fields-toggle', function() {
                setTimeout(function() {
                    updateInvoicePreview();
                }, 100);
            });

            // Update preview when any customize field checkbox changes
            $(document).on('change', '.invoice-create-customize-checkbox', function() {
                updateInvoicePreview();
            });

            // Update preview when logo file is selected
            $(document).on('change', '#create-company-logo', function() {
                updateInvoicePreview();
            });

            // Create Modal - Form Validation
            function validateCreateForm() {
                var isValid = true;
                
                // Required fields
                if (!$('#create-size').val()) isValid = false;
                if (!$('#create-template-name').val().trim()) isValid = false;
                if (!$('#create-prefix').val().trim() || $('#create-prefix').val().length < 2 || $('#create-prefix').val().length > 10) isValid = false;
                if (!$('#create-numbering-type').val()) isValid = false;
                
                // Conditional required fields
                if ($('#create-numbering-type').val() == 'random' && (!$('#create-number-of-digit').val() || $('#create-number-of-digit').val() < 6 || $('#create-number-of-digit').val() > 12)) {
                    isValid = false;
                }
                if ($('#create-numbering-type').val() == 'sequential' && !$('#create-start-number').val().trim()) {
                    isValid = false;
                }

                // Enable/disable submit button
                $('#invoice-template-create-submit-btn').prop('disabled', !isValid);
                
                return isValid;
            }

            // Real-time validation for create form
            $(document).on('input change', '#invoice-template-create-form input[required], #invoice-template-create-form select[required]', function() {
                validateCreateForm();
            });

            // Create Modal - Prefix validation
            $(document).on('input', '#create-prefix', function() {
                var length = $(this).val().length;
                var $message = $('#create-prefix-message');
                
                if (length == 0) {
                    $message.text('').css('color', '');
                } else if (length < 2) {
                    $message.text('Minimum 2 characters required.').css('color', 'red');
                } else if (length > 10) {
                    $message.text('Maximum 10 characters allowed.').css('color', 'red');
                } else {
                    $message.text('Good input ✅').css('color', 'green');
                }
                validateCreateForm();
            });

            // Create Modal - Number of digit validation
            $(document).on('input', '#create-number-of-digit', function() {
                var value = parseInt($(this).val(), 10);
                if (value < 6 || value > 12) {
                    $(this).css('border-color', 'red');
                } else {
                    $(this).css('border-color', 'green');
                }
                validateCreateForm();
            });

            // Create Modal - Validate input fields
            $(document).on('input', '#invoice-template-create-form .validate-input', function() {
                let $this = $(this);
                let min = parseInt($this.data('min'));
                let max = parseInt($this.data('max'));
                let target = $this.data('target');
                let value = $this.val();
                let message = '';
                let color = 'red';

                if (value.length > max) {
                    $this.val(value.substring(0, max));
                    message = `Maximum ${max} characters allowed.`;
                } else if (value.length > 0 && value.length < min) {
                    message = `Must be at least ${min} characters.`;
                } else if (value.length >= min) {
                    message = 'Looks good!';
                    color = 'green';
                }

                $(target).text(message).css('color', color);
            });

            // Create Modal - Select All Checkbox
            $(document).on('change', '#create-select-all', function() {
                var isChecked = $(this).is(':checked');
                $('#invoice-template-create-form input[name^="show_column"]').prop('checked', isChecked);
            });

            // Create Modal - Form Submit
            $(document).on('click', '#invoice-template-create-submit-btn', function(e) {
                e.preventDefault();
                
                if (!validateCreateForm()) {
                    alert('Please fill in all required fields correctly.');
                    return;
                }

                var formData = new FormData($('#invoice-template-create-form')[0]);
                var submitBtn = $(this);
                
                submitBtn.prop('disabled', true).text('Creating...');

                $.ajax({
                    url: '{{ route("settings.invoice.store") }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'html', // Controller returns redirect
                    success: function(response, textStatus, xhr) {
                        $('#invoice-template-create-modal').modal('hide');
                        showToast('Invoice template created successfully!', 'success');
                        // Reload after a short delay to show toast
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        var errorMessage = 'Error creating invoice template. Please try again.';
                        
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            var errors = xhr.responseJSON.errors;
                            var firstError = '';
                            $.each(errors, function(field, messages) {
                                var fieldId = 'create-' + field.replace(/_/g, '-');
                                var errorDiv = $('#' + fieldId + '-error');
                                if (errorDiv.length) {
                                    errorDiv.text(messages[0]).addClass('show');
                                }
                                if (!firstError) {
                                    firstError = messages[0];
                                }
                            });
                            if (firstError) {
                                errorMessage = firstError;
                            }
                        } else if (xhr.responseText) {
                            // Try to extract error from HTML response
                            var $response = $(xhr.responseText);
                            var alertText = $response.find('.alert-danger, .not_permitted, .customMessage').text();
                            if (alertText) {
                                errorMessage = alertText.trim();
                            }
                        }
                        
                        showToast(errorMessage, 'error');
                        submitBtn.prop('disabled', false).text('Add New Invoice Template');
                        validateCreateForm(); // Re-validate to update button state
                    }
                });
            });

            // Create Modal - Backdrop Blur
            $('#invoice-template-create-modal').on('shown.bs.modal', function() {
                $('.modal-backdrop').addClass('invoice-template-create-modal-backdrop');
                // Initialize numbering type (trigger change to show/hide fields)
                handleCreateNumberingType($('#create-numbering-type').val());
                $('#create-numbering-type').trigger('change');
                // Initialize color preview
                var color = $('#create-primary-color').val();
                $('#create-color-preview').css('background', color);
                $('#create-primary-color-display').val(color.toUpperCase());
                // Initialize invoice preview
                updateInvoicePreview();
            });

            $('#invoice-template-create-modal').on('hidden.bs.modal', function() {
                $('.modal-backdrop').removeClass('invoice-template-create-modal-backdrop');
                // Reset form
                $('#invoice-template-create-form')[0].reset();
                $('.invoice-create-error').removeClass('show').text('');
                $('#invoice-template-create-submit-btn').prop('disabled', true);
                // Reset toggles (both OFF by default)
                $('#create-show-logo-toggle').removeClass('active');
                $('#create-customize-fields-toggle').removeClass('active');
                $('#create-customize-fields-section').removeClass('show');
                $('#create-logo-upload-section').removeClass('show');
                $('#create-show-logo').val('0');
                $('#create-customize-fields').val('0');
                // Reset logo upload
                $('#create-company-logo').val('');
                $('#create-logo-avatar').html('<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="6" width="24" height="20" rx="2" fill="#6A7282"/><path d="M4 12L16 18L28 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>');
                // Reset color
                $('#create-primary-color').val('#0036B3');
                $('#create-color-preview').css('background', '#0036B3');
                $('#create-primary-color-display').val('#0036B3');
                // Reset numbering type visibility
                $('.digit_number, .start_number').hide();
            });

            // Delete Action
            $(document).on('click', '.invoice-template-action-delete', function(e) {
                e.stopPropagation();
                var button = $(this);
                var id = button.data('invoice-id');
                var url = button.data('url');
                var card = button.closest('.invoice-template-card');

                // Close menu
                $(this).closest('.invoice-template-action-menu-dropdown').removeClass('show');

                if (confirm('Are you sure you want to delete this invoice setting?')) {
                    $('#table-loader').show();

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success == true) {
                                showToast('Invoice template deleted successfully!', 'success');
                                card.fadeOut(400, function() {
                                    $(this).remove();
                                });
                            } else if (response.success == false) {
                                showToast('Default invoice cannot be deleted', 'error');
                            } else if (response.not_permitted) {
                                showToast(response.not_permitted, 'error');
                            } else {
                                showToast('Invoice template deleted successfully!', 'success');
                                card.fadeOut(400, function() {
                                    $(this).remove();
                                });
                            }
                        },
                        error: function(xhr) {
                            var errorMessage = 'Error deleting invoice template. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            } else if (xhr.responseJSON && xhr.responseJSON.not_permitted) {
                                errorMessage = xhr.responseJSON.not_permitted;
                            }
                            showToast(errorMessage, 'error');
                        },
                        complete: function() {
                            $('#table-loader').hide();
                        }
                    });
                }
            });
        });

        // POS Settings Toggle Functionality
        $(document).ready(function() {
            // Initialize selectpicker for POS settings
            if (typeof $().selectpicker !== 'undefined') {
                $('.pos-settings-select').selectpicker();
                
                // Set selected values
                if ($('input[name="customer_id_hidden"]').length) {
                    $('select[name="customer_id"]').val($('input[name="customer_id_hidden"]').val());
                }
                if ($('input[name="biller_id_hidden"]').length) {
                    $('select[name="biller_id"]').val($('input[name="biller_id_hidden"]').val());
                }
                if ($('input[name="warehouse_id_hidden"]').length) {
                    $('select[name="warehouse_id"]').val($('input[name="warehouse_id_hidden"]').val());
                }
                $('.selectpicker').selectpicker('refresh');
            }

            // Unified Save Function - Only called when Save Changes button is clicked
            function saveAllSettings() {
                var formData = new FormData();
                var $saveBtn = $('#save-all-changes-btn');
                
                // Validate required fields before saving
                var customerId = '';
                var billerId = '';
                var warehouseId = '';
                var productNumber = $('#pos-product-number').val();
                
                try {
                    customerId = $('#pos-customer-id').selectpicker('val') || $('#pos-customer-id').val() || '';
                } catch(e) {
                    customerId = $('#pos-customer-id').val() || '';
                }
                
                try {
                    billerId = $('#pos-biller-id').selectpicker('val') || $('#pos-biller-id').val() || '';
                } catch(e) {
                    billerId = $('#pos-biller-id').val() || '';
                }
                
                try {
                    warehouseId = $('#pos-warehouse-id').selectpicker('val') || $('#pos-warehouse-id').val() || '';
                } catch(e) {
                    warehouseId = $('#pos-warehouse-id').val() || '';
                }
                
                // Validate required fields
                if (!customerId) {
                    showToast('Please select a default customer', 'error');
                    return;
                }
                if (!billerId) {
                    showToast('Please select a default cashier', 'error');
                    return;
                }
                if (!warehouseId) {
                    showToast('Please select a default location', 'error');
                    return;
                }
                if (!productNumber || productNumber <= 0) {
                    showToast('Please enter a valid product number', 'error');
                    return;
                }
                
                // Disable button and show loading state
                $saveBtn.addClass('loading').prop('disabled', true);
                
                // Add CSRF Token
                formData.append('_token', $('input[name="_token"]').first().val());
                
                // --- Collect POS Settings ---
                // Values already retrieved during validation
                formData.append('customer_id', customerId);
                formData.append('biller_id', billerId);
                formData.append('warehouse_id', warehouseId);
                formData.append('product_number', productNumber);
                
                // Handle toggles - Controller checks isset(), so only send key if value should be true
                // If value is '1', send the key (controller will set to true)
                // If value is '0', don't send the key (controller will set to false)
                var keyboardActive = $('#pos-keyboard-active').val();
                var isTable = $('#pos-table-active').val();
                
                if (keyboardActive === '1' || keyboardActive === 1) {
                    formData.append('keybord_active', '1');
                }
                if (isTable === '1' || isTable === 1) {
                    formData.append('is_table', '1');
                }
                
                // --- Collect Payment Options ---
                // Standard options (toggles)
                $('.payment-option-input:checked').each(function() {
                    formData.append('options[]', $(this).val());
                });
                
                // Custom options (text inputs)
                $('.payment-option-custom-input').each(function() {
                    var value = $(this).val().trim();
                    if (value) {
                        formData.append('options[]', value);
                    }
                });

                // Debug: Log what we're sending
                console.log('Saving POS Settings:', {
                    customer_id: customerId,
                    biller_id: billerId,
                    warehouse_id: warehouseId,
                    product_number: productNumber,
                    keybord_active: keyboardActive,
                    is_table: isTable,
                    options: $('.payment-option-input:checked').map(function() { return $(this).val(); }).get()
                });

                $.ajax({
                    url: "{{ route('setting.posStore') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'html', // Controller returns redirect, so we get HTML
                    success: function(response, textStatus, xhr) {
                        // Controller returns redirect with success message
                        // Check if response contains success indicators
                        if (xhr.status === 200 || xhr.status === 302) {
                            showToast('Settings saved successfully!', 'success');
                            // Update hidden fields to reflect saved state
                            if ($('input[name="customer_id_hidden"]').length) {
                                $('input[name="customer_id_hidden"]').val(customerId);
                            }
                            if ($('input[name="biller_id_hidden"]').length) {
                                $('input[name="biller_id_hidden"]').val(billerId);
                            }
                            if ($('input[name="warehouse_id_hidden"]').length) {
                                $('input[name="warehouse_id_hidden"]').val(warehouseId);
                            }
                        } else {
                            showToast('Settings saved, but there may have been an issue.', 'info');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Save error:', xhr, status, error);
                        var errorMessage = 'Error saving settings. Please try again.';
                        
                        // Handle different error scenarios
                        if (xhr.status === 422) {
                            errorMessage = 'Validation error. Please check all required fields are filled.';
                        } else if (xhr.status === 403 || xhr.status === 401) {
                            errorMessage = 'You do not have permission to perform this action.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error. Please try again later.';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            // Try to extract error message from HTML response
                            var $response = $(xhr.responseText);
                            var alertText = $response.find('.alert-danger, .not_permitted').text();
                            if (alertText) {
                                errorMessage = alertText.trim();
                            }
                        }
                        
                        showToast(errorMessage, 'error');
                    },
                    complete: function() {
                        // Re-enable button
                        $saveBtn.removeClass('loading').prop('disabled', false);
                    }
                });
            }

            // Save All Changes Button Click Handler
            $('#save-all-changes-btn').on('click', function(e) {
                e.preventDefault();
                saveAllSettings();
            });

            // POS Settings - Inputs & Selects (NO AUTO-SAVE - just track changes locally)
            $('#pos-settings-form .selectpicker').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
                // Changes are tracked locally, no auto-save
            });
            
            $('#pos-settings-form input[type="number"]').on('change blur', function() {
                // Changes are tracked locally, no auto-save
            });

            // POS Settings - Toggles (NO AUTO-SAVE - just track changes locally)
            $('#pos-keyboard-toggle').on('click', function() {
                $(this).toggleClass('active');
                var isActive = $(this).hasClass('active');
                $('#pos-keyboard-active').val(isActive ? '1' : '0');
                // Changes are tracked locally, no auto-save
            });

            $('#pos-table-toggle').on('click', function() {
                $(this).toggleClass('active');
                var isActive = $(this).hasClass('active');
                $('#pos-table-active').val(isActive ? '1' : '0');
                // Changes are tracked locally, no auto-save
            });

            // POS Settings - Form Submit (prevent default - save only on Save Changes button)
            $('#pos-settings-form').on('submit', function(e) {
                e.preventDefault();
            });

            // Payment Options - Toggles (NO AUTO-SAVE - just track changes locally)
            $('.payment-option-toggle').on('click', function() {
                var $toggle = $(this);
                var $item = $toggle.closest('.payment-option-item');
                var $input = $item.find('.payment-option-input');
                
                $toggle.toggleClass('active');
                var isActive = $toggle.hasClass('active');
                
                $input.prop('checked', isActive);
                // Changes are tracked locally, no auto-save
            });

            // Payment Options - Add New Custom Option
            $('#payment-option-add-new').on('click', function() {
                var customContainer = $('#payment-options-custom');
                if (customContainer.is(':hidden')) {
                    customContainer.show();
                }
                
                var newInput = $('<div class="payment-option-custom-item">' +
                    '<input type="text" class="payment-option-custom-input" name="options[]" placeholder="Payment option name">' +
                    '<button type="button" class="payment-option-custom-remove">×</button>' +
                    '</div>');
                
                customContainer.append(newInput);
                // Focus the new input
                newInput.find('input').focus();
            });

            // Payment Options - Remove Custom Option (NO AUTO-SAVE)
            $(document).on('click', '.payment-option-custom-remove', function() {
                $(this).closest('.payment-option-custom-item').remove();
                // Changes are tracked locally, no auto-save
            });

            // Payment Options - Form Submit (prevent default - save only on Save Changes button)
            $('#payment-options-form').on('submit', function(e) {
                e.preventDefault();
            });
        });
    </script>
@endpush
