
@extends('layouts.app')

@section('title', 'Book Loan')

@section('content')
@php
    $lbModalMessages = [];
    $lbModalType = 'success';
    $lbModalTitle = 'Notification';
    $lbModalSubtitle = 'Your request has been processed.';

    foreach (['success', 'error', 'warning', 'info'] as $messageType) {
        if (session($messageType)) {
            $lbModalMessages[] = [
                'type' => $messageType,
                'message' => (string) session($messageType),
            ];

            if ($messageType === 'error') {
                $lbModalType = 'error';
                $lbModalTitle = 'Action could not be completed';
                $lbModalSubtitle = 'Please review the message below.';
            } elseif ($messageType === 'warning' && $lbModalType !== 'error') {
                $lbModalType = 'warning';
                $lbModalTitle = 'Attention required';
                $lbModalSubtitle = 'Please review the message below.';
            } elseif ($messageType === 'info' && $lbModalType === 'success') {
                $lbModalType = 'info';
                $lbModalTitle = 'Information';
                $lbModalSubtitle = 'Please review the message below.';
            }
        }
    }

    if ($errors->any()) {
        $lbModalType = 'error';
        $lbModalTitle = 'Please correct the following';
        $lbModalSubtitle = 'The form could not be submitted because some information needs attention.';

        foreach ($errors->all() as $error) {
            $lbModalMessages[] = [
                'type' => 'error',
                'message' => (string) $error,
            ];
        }
    }

    if (session('created_application_number')) {
        $lbModalMessages[] = [
            'type' => 'success',
            'message' => 'Application number: ' . session('created_application_number'),
        ];
    }

    $lbModalOpen = count($lbModalMessages) > 0;
@endphp

<style>
    .loan-booking-page {
        --lb-primary: #1e3a8a;
        --lb-primary-hover: #172f70;
        --lb-text: #243653;
        --lb-muted: #526987;
        --lb-border: #d6dfed;
        --lb-header: #e4eaf6;
        --lb-surface: #f3f6fc;
        --lb-card: #ffffff;
        --lb-input-bg: #ffffff;
        --lb-input-text: #243653;
        --lb-focus: #1e3a8a;
        --lb-menu-shadow: 0 8px 18px rgba(30, 58, 138, .08);
        color: var(--lb-text);
        width: 100%;
    }

    .loan-booking-page,
    .loan-booking-page * {
        box-sizing: border-box;
    }

    .loan-booking-page .lb-card {
        background: var(--lb-card);
        border: 1px solid var(--lb-border);
        border-radius: 8px;
    }

    .loan-booking-page .lb-input {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 9px 12px;
        border: 1px solid var(--lb-border);
        border-radius: 7px;
        background: var(--lb-input-bg);
        color: var(--lb-input-text);
        font-size: 13px;
        outline: none;
        box-shadow: none;
        transition: border-color .15s ease;
    }

    .loan-booking-page textarea.lb-input {
        min-height: 96px;
        resize: vertical;
    }

    .loan-booking-page .lb-input:focus {
        border: 2px solid var(--lb-focus);
        padding: 8px 11px;
        outline: none;
        box-shadow: none;
    }

    .loan-booking-page select.lb-input {
        cursor: pointer;
    }

    .loan-booking-page select.lb-input option {
        background: var(--lb-input-bg);
        color: var(--lb-input-text);
    }

    .loan-booking-page .lb-select-wrap {
        position: relative;
        width: 100%;
    }

    .loan-booking-page .lb-native-select {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    .loan-booking-page .lb-custom-trigger {
        display: flex;
        width: 100%;
        min-height: 42px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 12px;
        border: 1px solid var(--lb-border);
        border-bottom: 2px solid var(--lb-border);
        border-radius: 7px;
        background: var(--lb-input-bg);
        color: var(--lb-input-text);
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        outline: none;
        transition: border-color .15s ease;
    }

    .loan-booking-page .lb-custom-trigger:hover {
        border-color: #9aadd0;
    }

    .loan-booking-page .lb-select-wrap.is-open .lb-custom-trigger,
    .loan-booking-page .lb-custom-trigger:focus-visible {
        border-color: var(--lb-border);
        border-bottom: 2px solid var(--lb-primary);
    }

    .loan-booking-page .lb-select-value {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .loan-booking-page .lb-select-chevron {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        color: var(--lb-muted);
        transition: transform .15s ease;
    }

    .loan-booking-page .lb-select-wrap.is-open .lb-select-chevron {
        transform: rotate(180deg);
    }

    .loan-booking-page .lb-select-menu {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        z-index: 100;
        display: none;
        max-height: 240px;
        overflow-y: auto;
        border: 1px solid var(--lb-border);
        border-radius: 7px;
        background: var(--lb-card);
        padding: 4px;
        box-shadow: var(--lb-menu-shadow);
    }

    .loan-booking-page .lb-select-wrap.is-open .lb-select-menu {
        display: block;
    }

    .loan-booking-page .lb-select-option {
        display: flex;
        width: 100%;
        min-height: 36px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        padding: 8px 10px;
        color: var(--lb-text);
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
    }

    .loan-booking-page .lb-select-option:hover,
    .loan-booking-page .lb-select-option.is-active {
        background: var(--lb-surface);
        color: var(--lb-primary);
    }

    .loan-booking-page .lb-select-option.is-selected {
        background: var(--lb-header);
        color: var(--lb-primary);
        font-weight: 800;
    }

    .loan-booking-page .lb-select-check {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        opacity: 0;
        color: var(--lb-primary);
    }

    .loan-booking-page .lb-select-option.is-selected .lb-select-check {
        opacity: 1;
    }

    .loan-booking-page .lb-select-wrap.is-disabled .lb-custom-trigger {
        cursor: not-allowed;
        opacity: .6;
    }

    .loan-booking-page .lb-label {
        display: block;
        margin-bottom: 6px;
        color: var(--lb-text);
        font-size: 12px;
        font-weight: 750;
    }

    .loan-booking-page .lb-section-title {
        color: var(--lb-primary);
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .loan-booking-page .lb-muted {
        color: var(--lb-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .loan-booking-page .lb-primary {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--lb-primary);
        border-radius: 7px;
        background: var(--lb-primary);
        padding: 0 17px;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        transition: background .15s ease, border-color .15s ease;
        cursor: pointer;
    }

    .loan-booking-page .lb-primary:hover {
        border-color: var(--lb-primary-hover);
        background: var(--lb-primary-hover);
    }

    .loan-booking-page .lb-primary:disabled {
        cursor: not-allowed;
        opacity: .6;
    }

    .loan-booking-page .lb-secondary {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--lb-border);
        border-radius: 7px;
        background: var(--lb-card);
        padding: 0 17px;
        color: var(--lb-text);
        font-size: 12px;
        font-weight: 800;
        transition: background .15s ease, border-color .15s ease;
        cursor: pointer;
    }

    .loan-booking-page .lb-secondary:hover {
        background: var(--lb-surface);
    }

    .loan-booking-page .lb-primary:focus-visible,
    .loan-booking-page .lb-secondary:focus-visible {
        outline: 2px solid var(--lb-focus);
        outline-offset: 2px;
    }

    .loan-booking-page .lb-info-tile {
        min-width: 0;
        border: 1px solid var(--lb-border);
        border-radius: 8px;
        background: var(--lb-surface);
        padding: 12px;
    }

    .loan-booking-page .lb-info-label {
        color: var(--lb-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .loan-booking-page .lb-info-value {
        margin-top: 5px;
        overflow-wrap: anywhere;
        color: var(--lb-text);
        font-size: 13px;
        font-weight: 750;
    }

    .loan-booking-page .lb-step-icon {
        display: flex;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--lb-border);
        border-radius: 8px;
        background: var(--lb-header);
        color: var(--lb-primary);
    }

    .loan-booking-page .lb-guarantor {
        display: flex;
        cursor: pointer;
        align-items: flex-start;
        gap: 12px;
        border: 1px solid var(--lb-border);
        border-radius: 8px;
        background: var(--lb-card);
        padding: 13px;
        transition: background .15s ease, border-color .15s ease;
    }

    .loan-booking-page .lb-guarantor:hover {
        border-color: #9aadd0;
        background: var(--lb-surface);
    }

    .loan-booking-page .lb-guarantor input {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        margin-top: 3px;
        accent-color: var(--lb-primary);
    }

    .loan-booking-page .lb-guarantor input:focus-visible {
        outline: 2px solid var(--lb-focus);
        outline-offset: 2px;
    }

    .loan-booking-page .lb-alert {
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 12px;
        line-height: 1.55;
    }

    .loan-booking-page .lb-alert-success {
        border: 1px solid #bbd9c6;
        background: #eff8f2;
        color: #245c38;
    }

    .loan-booking-page .lb-alert-error {
        border: 1px solid #e8c4c4;
        background: #fcf1f1;
        color: #8c3030;
    }

    .loan-booking-page .lb-alert-warning {
        border: 1px solid #e8d9ad;
        background: #fbf7e9;
        color: #795c1d;
    }

    .loan-booking-page .lb-approved-badge {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        gap: 7px;
        border: 1px solid #bbd9c6;
        border-radius: 7px;
        background: #eff8f2;
        padding: 7px 11px;
        color: #245c38;
        font-size: 11px;
        font-weight: 800;
    }

    .loan-booking-page .lb-limit-tile {
        border-color: #c6d3ed;
        background: #edf2fc;
    }

    .loan-booking-page .lb-limit-tile .lb-info-value {
        color: var(--lb-primary);
        font-size: 15px;
        font-weight: 850;
    }

    .loan-booking-page .lb-fee-tile {
        border: 1px solid #c6d3ed;
        border-radius: 8px;
        background: #edf2fc;
        padding: 13px;
    }

    .loan-booking-page .lb-fee-label {
        color: var(--lb-primary);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .055em;
        text-transform: uppercase;
    }

    .loan-booking-page .lb-fee-value {
        margin-top: 7px;
        color: var(--lb-primary);
        font-size: 23px;
        font-weight: 850;
    }

    .loan-booking-page .lb-section-divider {
        border-color: var(--lb-border);
    }

    .dark .loan-booking-page {
        --lb-primary: #93b4ff;
        --lb-primary-hover: #b2c9ff;
        --lb-text: #e2eaf6;
        --lb-muted: #a8b8d0;
        --lb-border: #34445e;
        --lb-header: #172b50;
        --lb-surface: #1b2940;
        --lb-card: #17243a;
        --lb-input-bg: #111c31;
        --lb-input-text: #e2eaf6;
        --lb-focus: #93b4ff;
        --lb-menu-shadow: 0 8px 18px rgba(0, 0, 0, .2);
        color: var(--lb-text);
    }

    .dark .loan-booking-page .lb-card {
        border-color: var(--lb-border);
        background: var(--lb-card);
    }

    .dark .loan-booking-page .lb-section-title,
    .dark .loan-booking-page .lb-label {
        color: var(--lb-primary);
    }

    .dark .loan-booking-page .lb-label {
        color: var(--lb-text);
    }

    .dark .loan-booking-page .lb-input {
        border-color: var(--lb-border);
        background: var(--lb-input-bg);
        color: var(--lb-input-text);
    }

    .dark .loan-booking-page .lb-input:focus {
        border-color: var(--lb-focus);
    }

    .dark .loan-booking-page select.lb-input option {
        background: var(--lb-input-bg);
        color: var(--lb-input-text);
    }

    .dark .loan-booking-page .lb-custom-trigger {
        border-color: var(--lb-border);
        background: var(--lb-input-bg);
        color: var(--lb-input-text);
    }

    .dark .loan-booking-page .lb-select-wrap.is-open .lb-custom-trigger,
    .dark .loan-booking-page .lb-custom-trigger:focus-visible {
        border-bottom-color: var(--lb-primary);
    }

    .dark .loan-booking-page .lb-select-menu {
        border-color: var(--lb-border);
        background: var(--lb-card);
    }

    .dark .loan-booking-page .lb-select-option {
        color: var(--lb-text);
    }

    .dark .loan-booking-page .lb-select-option:hover,
    .dark .loan-booking-page .lb-select-option.is-active {
        background: #24344f;
        color: #b2c9ff;
    }

    .dark .loan-booking-page .lb-select-option.is-selected {
        background: #1b3157;
        color: #b2c9ff;
    }

    .dark .loan-booking-page .lb-info-tile {
        border-color: var(--lb-border);
        background: var(--lb-surface);
    }

    .dark .loan-booking-page .lb-info-value {
        color: var(--lb-text);
    }

    .dark .loan-booking-page .lb-step-icon {
        border-color: #34445e;
        background: #1b3157;
        color: #b2c9ff;
    }

    .dark .loan-booking-page .lb-guarantor {
        border-color: var(--lb-border);
        background: #142138;
    }

    .dark .loan-booking-page .lb-guarantor:hover {
        border-color: #647eae;
        background: #1b2d4b;
    }

    .dark .loan-booking-page .lb-secondary {
        border-color: var(--lb-border);
        background: var(--lb-card);
        color: var(--lb-text);
    }

    .dark .loan-booking-page .lb-secondary:hover {
        background: #24344f;
    }

    .dark .loan-booking-page .lb-limit-tile {
        border-color: #344b78;
        background: #1b3157;
    }

    .dark .loan-booking-page .lb-limit-tile .lb-info-value {
        color: #b2c9ff;
    }

    .dark .loan-booking-page .lb-fee-tile {
        border-color: #344b78;
        background: #1b3157;
    }

    .dark .loan-booking-page .lb-fee-label,
    .dark .loan-booking-page .lb-fee-value {
        color: #b2c9ff;
    }

    .dark .loan-booking-page .lb-approved-badge {
        border-color: #285b43;
        background: #123323;
        color: #a7e0bd;
    }

    .dark .loan-booking-page .lb-alert-success {
        border-color: #285b43;
        background: #123323;
        color: #a7e0bd;
    }

    .dark .loan-booking-page .lb-alert-error {
        border-color: #713b43;
        background: #3b1d27;
        color: #f3b9c0;
    }

    .dark .loan-booking-page .lb-alert-warning {
        border-color: #70572e;
        background: #392d19;
        color: #f0d69b;
    }

    @media (max-width: 640px) {
        .loan-booking-page .lb-card.p-5 {
            padding: 15px;
        }

        .loan-booking-page .lb-primary,
        .loan-booking-page .lb-secondary {
            width: 100%;
        }

        .loan-booking-page .lb-select-menu {
            max-height: 200px;
        }
    }

    /* Lend-Axis notification modal */
    .lb-notification-root {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        isolation: isolate;
    }

    .lb-notification-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(9, 18, 35, .62);
        backdrop-filter: blur(4px);
        opacity: 1;
        transition: opacity .22s ease;
    }

    .lb-notification-dialog {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 470px;
        max-height: min(86vh, 650px);
        overflow-y: auto;
        border: 1px solid #d6dfed;
        border-radius: 12px;
        background: #ffffff;
        color: #243653;
        padding: 25px;
        opacity: 1;
        transform: translateY(0) scale(1);
        transition: opacity .22s ease, transform .22s ease;
        outline: none;
    }

    .lb-notification-dialog.lb-notification-success {
        border-top: 3px solid #15803d;
    }

    .lb-notification-dialog.lb-notification-error {
        border-top: 3px solid #b42318;
    }

    .lb-notification-dialog.lb-notification-warning {
        border-top: 3px solid #b7791f;
    }

    .lb-notification-dialog.lb-notification-info {
        border-top: 3px solid #1e3a8a;
    }

    .lb-notification-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .lb-notification-icon {
        position: relative;
        display: flex;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid #c6d8f5;
        border-radius: 10px;
        background: #edf4ff;
        color: #1e40af;
    }

    .lb-notification-success .lb-notification-icon {
        border-color: #bbdfc5;
        background: #edf8f0;
        color: #166534;
    }

    .lb-notification-error .lb-notification-icon {
        border-color: #f2c5c5;
        background: #fff0f0;
        color: #b42318;
    }

    .lb-notification-warning .lb-notification-icon {
        border-color: #f0d69c;
        background: #fff8e9;
        color: #925b0b;
    }

    .lb-notification-icon svg,
    .lb-notification-icon i {
        width: 22px;
        height: 22px;
    }

    .lb-notification-title {
        color: #1e2f4a;
        font-size: 17px;
        font-weight: 850;
        line-height: 1.4;
        letter-spacing: -.025em;
    }

    .lb-notification-subtitle {
        margin-top: 5px;
        color: #647791;
        font-size: 12px;
        line-height: 1.6;
    }

    .lb-notification-close {
        display: flex;
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        margin-left: auto;
        border: 1px solid #d6dfed;
        border-radius: 7px;
        background: #ffffff;
        color: #647791;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .lb-notification-close:hover {
        background: #f3f6fc;
        color: #1e2f4a;
    }

    .lb-notification-messages {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin-top: 21px;
    }

    .lb-notification-message {
        border: 1px solid #d6dfed;
        border-radius: 8px;
        background: #f5f7fc;
        padding: 13px 14px;
        color: #243653;
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .lb-notification-success .lb-notification-message {
        border-color: #c8e3d0;
        background: #f1f9f3;
        color: #245c38;
    }

    .lb-notification-error .lb-notification-message {
        border-color: #f2c5c5;
        background: #fff5f5;
        color: #8c3030;
    }

    .lb-notification-warning .lb-notification-message {
        border-color: #e8d9ad;
        background: #fbf7e9;
        color: #795c1d;
    }

    .lb-notification-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
        padding-top: 17px;
        border-top: 1px solid #e2e8f0;
    }

    .lb-notification-dismiss {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #1e3a8a;
        border-radius: 7px;
        background: #1e3a8a;
        padding: 0 19px;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: background .15s ease, transform .15s ease;
    }

    .lb-notification-dismiss:hover {
        border-color: #172f70;
        background: #172f70;
    }

    .lb-notification-dismiss:active {
        transform: translateY(1px);
    }

    .lb-notification-dismiss:focus-visible,
    .lb-notification-close:focus-visible {
        outline: 2px solid #1e3a8a;
        outline-offset: 3px;
    }

    /* Success confirmation animation */
    .lb-notification-success .lb-notification-icon {
        animation: lbSuccessIconIn .42s cubic-bezier(.2, .8, .2, 1) both;
    }

    .lb-notification-success .lb-notification-icon::after {
        content: "";
        position: absolute;
        inset: -5px;
        border: 1px solid rgba(21, 128, 61, .25);
        border-radius: 13px;
        animation: lbSuccessRing .8s ease-out .15s both;
    }

    .lb-notification-success .lb-notification-icon i,
    .lb-notification-success .lb-notification-icon svg {
        animation: lbSuccessCheck .35s ease-out .15s both;
    }

    .lb-notification-success .lb-notification-message {
        animation: lbSuccessMessage .35s ease-out both;
    }

    .lb-notification-success .lb-notification-message:nth-child(2) {
        animation-delay: .08s;
    }

    .lb-notification-success .lb-notification-message:nth-child(3) {
        animation-delay: .14s;
    }

    @keyframes lbSuccessIconIn {
        0% { opacity: 0; transform: scale(.65) rotate(-10deg); }
        70% { opacity: 1; transform: scale(1.08) rotate(2deg); }
        100% { opacity: 1; transform: scale(1) rotate(0); }
    }

    @keyframes lbSuccessCheck {
        0% { opacity: 0; transform: scale(.65); }
        100% { opacity: 1; transform: scale(1); }
    }

    @keyframes lbSuccessRing {
        0% { opacity: .7; transform: scale(.85); }
        100% { opacity: 0; transform: scale(1.18); }
    }

    @keyframes lbSuccessMessage {
        0% { opacity: 0; transform: translateY(6px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .lb-notification-root.is-closing .lb-notification-backdrop {
        opacity: 0;
    }

    .lb-notification-root.is-closing .lb-notification-dialog {
        opacity: 0;
        transform: translateY(10px) scale(.98);
    }

    .dark .lb-notification-dialog {
        border-color: #34445e;
        background: #17243a;
        color: #e2eaf6;
    }

    .dark .lb-notification-title {
        color: #e2eaf6;
    }

    .dark .lb-notification-subtitle {
        color: #a8b8d0;
    }

    .dark .lb-notification-icon {
        border-color: #344b78;
        background: #1b3157;
        color: #b2c9ff;
    }

    .dark .lb-notification-success .lb-notification-icon {
        border-color: #285b43;
        background: #123323;
        color: #a7e0bd;
    }

    .dark .lb-notification-error .lb-notification-icon {
        border-color: #713b43;
        background: #3b1d27;
        color: #f3b9c0;
    }

    .dark .lb-notification-warning .lb-notification-icon {
        border-color: #70572e;
        background: #392d19;
        color: #f0d69b;
    }

    .dark .lb-notification-success .lb-notification-icon::after {
        border-color: rgba(167, 224, 189, .3);
    }

    .dark .lb-notification-close {
        border-color: #34445e;
        background: #111c31;
        color: #a8b8d0;
    }

    .dark .lb-notification-close:hover {
        background: #24344f;
        color: #e2eaf6;
    }

    .dark .lb-notification-message {
        border-color: #34445e;
        background: #1b2940;
        color: #e2eaf6;
    }

    .dark .lb-notification-success .lb-notification-message {
        border-color: #285b43;
        background: #123323;
        color: #a7e0bd;
    }

    .dark .lb-notification-error .lb-notification-message {
        border-color: #713b43;
        background: #3b1d27;
        color: #f3b9c0;
    }

    .dark .lb-notification-warning .lb-notification-message {
        border-color: #70572e;
        background: #392d19;
        color: #f0d69b;
    }

    .dark .lb-notification-footer {
        border-color: #34445e;
    }

    .dark .lb-notification-dismiss {
        border-color: #31538e;
        background: #244477;
    }

    .dark .lb-notification-dismiss:hover {
        background: #31538e;
    }

    @media (max-width: 480px) {
        .lb-notification-root {
            padding: 12px;
        }

        .lb-notification-dialog {
            padding: 18px;
            border-radius: 10px;
        }

        .lb-notification-title {
            font-size: 15px;
        }

        .lb-notification-dismiss {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lb-notification-dialog,
        .lb-notification-backdrop,
        .lb-notification-success .lb-notification-icon,
        .lb-notification-success .lb-notification-icon::after,
        .lb-notification-success .lb-notification-icon i,
        .lb-notification-success .lb-notification-icon svg,
        .lb-notification-success .lb-notification-message {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="loan-booking-page mx-auto max-w-7xl space-y-5">

    {{-- STEP 1: CUSTOMER LOOKUP --}}
    <section class="lb-card p-5 sm:p-6">
        <div class="mb-5 flex items-start gap-3">
            <div class="lb-step-icon">
                <i data-lucide="search" class="h-5 w-5"></i>
            </div>

            <div class="min-w-0">
                <h2 class="lb-section-title">1. Find Customer</h2>
                <p class="lb-muted mt-1">
                    Enter the customer's National ID, passport number or phone number.
                </p>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-[1fr_auto]">
            <div>
                <label for="customer_search" class="lb-label">
                    Customer ID Number / Phone Number
                </label>

                <input
                    id="customer_search"
                    type="text"
                    class="lb-input"
                    placeholder="e.g. 12345678 or 07XXXXXXXX"
                    autocomplete="off"
                >
            </div>

            <div class="flex items-end">
                <button type="button" id="lookup_button" class="lb-primary w-full md:w-auto">
                    <i data-lucide="search" class="h-4 w-4"></i>
                    Find Customer
                </button>
            </div>
        </div>

        <div id="lookup_message" class="lb-alert mt-4 hidden"></div>
    </section>

    {{-- STEP 2: CUSTOMER DETAILS AND LOAN BOOKING --}}
    <div id="booking_section" class="hidden space-y-5">

        {{-- CUSTOMER DETAILS --}}
        <section class="lb-card overflow-hidden">
            <div class="flex flex-col gap-3 border-b lb-section-divider p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="lb-section-title">2. Verify Customer Details</h2>
                    <p class="lb-muted mt-1">
                        Confirm that the displayed customer is the correct applicant.
                    </p>
                </div>

                <span class="lb-approved-badge">
                    <i data-lucide="badge-check" class="h-4 w-4"></i>
                    Approved Customer
                </span>
            </div>

            <div class="grid gap-3 p-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach([
                    ['Customer Name', 'customer_name', '—'],
                    ['Customer Number', 'customer_number', '—'],
                    ['National ID', 'customer_national_id', '—'],
                    ['Phone Number', 'customer_phone', '—'],
                    ['Email', 'customer_email', '—'],
                    ['Gender / Date of Birth', 'customer_gender_dob', '—'],
                    ['County / Sub-county', 'customer_location', '—'],
                    ['Employment', 'customer_employment', '—'],
                    ['Employer / Business', 'customer_employer', '—'],
                    ['Monthly Income', 'customer_income', 'KES 0.00'],
                    ['Monthly Expenses', 'customer_expenses', 'KES 0.00'],
                    ['Approved Loan Limit', 'customer_loan_limit', 'KES 0.00'],
                    ['Branch', 'customer_branch', '—'],
                    ['Assigned Loan Officer', 'customer_officer', '—'],
                ] as [$label, $id, $default])
                    <div class="lb-info-tile {{ $id === 'customer_loan_limit' ? 'lb-limit-tile' : '' }}">
                        <p class="lb-info-label">{{ $label }}</p>
                        <p id="{{ $id }}" class="lb-info-value">{{ $default }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- LOAN BOOKING FORM --}}
        <form method="POST" action="{{ route('loan-applications.store') }}" id="loan_booking_form" class="space-y-5">
            @csrf

            <input type="hidden" name="customer_id" id="customer_id">

            <section class="lb-card p-5 sm:p-6">
                <div class="mb-5">
                    <h2 class="lb-section-title">3. Loan Details</h2>
                    <p class="lb-muted mt-1">
                        Select the loan product and enter the requested loan details.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="loan_product_id" class="lb-label">
                            Loan Product <span class="text-red-500">*</span>
                        </label>

                        <div class="lb-select-wrap" data-custom-select>
                            <select name="loan_product_id" id="loan_product_id" class="lb-input lb-native-select" required>
                                <option value="">Select loan product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} ({{ $product->code }})
                                    </option>
                                @endforeach
                            </select>

                            <button type="button" class="lb-custom-trigger" aria-haspopup="listbox" aria-expanded="false">
                                <span class="lb-select-value">Select loan product</span>
                                <svg class="lb-select-chevron" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            <div class="lb-select-menu" role="listbox" aria-label="Loan Product"></div>
                        </div>
                    </div>

                    <div>
                        <label for="requested_amount" class="lb-label">
                            Requested Amount (KES) <span class="text-red-500">*</span>
                        </label>

                        <input type="number" name="requested_amount" id="requested_amount" class="lb-input" min="0.01" step="0.01" placeholder="Enter amount" required>

                        <p id="amount_limits" class="lb-muted mt-2">
                            Select a product to see its amount limits.
                        </p>
                    </div>

                    <div>
                        <label for="repayment_term" class="lb-label">
                            Repayment Term <span class="text-red-500">*</span>
                        </label>

                        <input type="number" name="repayment_term" id="repayment_term" class="lb-input" min="1" step="1" placeholder="Enter number of periods" required>

                        <p id="term_limits" class="lb-muted mt-2">
                            Select a product to see its repayment term limits.
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label for="loan_officer_notes" class="lb-label">
                            Loan Officer Notes
                        </label>

                        <textarea name="loan_officer_notes" id="loan_officer_notes" rows="3" class="lb-input" placeholder="Enter purpose of the loan and any relevant observations..."></textarea>
                    </div>
                </div>
            </section>

            {{-- PROCESSING FEE PREVIEW --}}
            <section class="lb-card p-5 sm:p-6">
                <h2 class="lb-section-title">4. Processing Fee</h2>
                <p class="lb-muted mt-1">
                    The fee is calculated automatically using the selected product's rules.
                </p>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div class="lb-info-tile">
                        <p class="lb-info-label">Fee Calculation</p>
                        <p id="fee_description" class="mt-2 text-sm font-extrabold">Select a product</p>
                    </div>

                    <div class="lb-fee-tile">
                        <p class="lb-fee-label">Estimated Processing Fee</p>
                        <p id="fee_amount" class="lb-fee-value">KES 0.00</p>
                    </div>
                </div>

                <div class="lb-alert lb-alert-warning mt-4">
                    The application will first be saved as a draft. The processing fee must be recorded and confirmed as paid before the application can be submitted for approval.
                </div>
            </section>

            {{-- GUARANTORS --}}
            <section class="lb-card p-5 sm:p-6">
                <div class="mb-4">
                    <h2 class="lb-section-title">5. Select Guarantors</h2>
                    <p class="lb-muted mt-1">
                        Select from this customer's active, approved guarantors.
                    </p>
                </div>

                <div id="guarantor_list" class="space-y-3">
                    <p class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-400">
                        Search for a customer to load their active guarantors.
                    </p>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" id="change_customer" class="lb-secondary">
                    <i data-lucide="user-round-search" class="h-4 w-4"></i>
                    Change Customer
                </button>

                <button type="submit" class="lb-primary">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Save Loan Draft
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Lend-Axis notification modal --}}
@if($lbModalOpen)
    <div id="lb_notification_root" class="lb-notification-root" role="presentation">
        <div class="lb-notification-backdrop" data-lb-modal-close></div>

        <section
            id="lb_notification_dialog"
            class="lb-notification-dialog lb-notification-{{ $lbModalType }}"
            role="dialog"
            aria-modal="true"
            aria-labelledby="lb_notification_title"
            aria-describedby="lb_notification_subtitle"
            tabindex="-1"
        >
            <div class="lb-notification-header">
                <div class="lb-notification-icon">
                    @if($lbModalType === 'error')
                        <i data-lucide="x-circle"></i>
                    @elseif($lbModalType === 'warning')
                        <i data-lucide="alert-triangle"></i>
                    @elseif($lbModalType === 'info')
                        <i data-lucide="info"></i>
                    @else
                        <i data-lucide="check-circle-2"></i>
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <h2 id="lb_notification_title" class="lb-notification-title">
                        {{ $lbModalTitle }}
                    </h2>

                    <p id="lb_notification_subtitle" class="lb-notification-subtitle">
                        {{ $lbModalSubtitle }}
                    </p>
                </div>

                <button type="button" class="lb-notification-close" data-lb-modal-close aria-label="Close notification">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <div class="lb-notification-messages">
                @foreach($lbModalMessages as $modalMessage)
                    <div class="lb-notification-message">
                        {{ $modalMessage['message'] }}
                    </div>
                @endforeach
            </div>

            <div class="lb-notification-footer">
                <button type="button" class="lb-notification-dismiss" data-lb-modal-close>
                    <i data-lucide="check" class="h-4 w-4"></i>
                    Got it
                </button>
            </div>
        </section>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const products = @json($products->values());

    const searchInput = document.getElementById('customer_search');
    const lookupButton = document.getElementById('lookup_button');
    const lookupMessage = document.getElementById('lookup_message');
    const bookingSection = document.getElementById('booking_section');
    const bookingForm = document.getElementById('loan_booking_form');
    const changeCustomerButton = document.getElementById('change_customer');

    const productSelect = document.getElementById('loan_product_id');
    const amountInput = document.getElementById('requested_amount');
    const termInput = document.getElementById('repayment_term');

    let currentCustomer = null;

    /*
     * Modal close behavior, Escape support, focus restoration,
     * and a short transition before removing the popup.
     */
    const notificationRoot = document.getElementById('lb_notification_root');
    const notificationDialog = document.getElementById('lb_notification_dialog');
    let notificationPreviousFocus = null;

    function closeNotification() {
        if (!notificationRoot || notificationRoot.classList.contains('is-closing')) {
            return;
        }

        notificationRoot.classList.add('is-closing');

        window.setTimeout(function () {
            notificationRoot.remove();

            if (
                notificationPreviousFocus &&
                typeof notificationPreviousFocus.focus === 'function'
            ) {
                notificationPreviousFocus.focus();
            }
        }, 220);
    }

    if (notificationRoot && notificationDialog) {
        notificationPreviousFocus = document.activeElement;

        notificationRoot.querySelectorAll('[data-lb-modal-close]').forEach(function (element) {
            element.addEventListener('click', function (event) {
                event.preventDefault();
                closeNotification();
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && notificationRoot.isConnected) {
                closeNotification();
            }
        });

        notificationDialog.focus();

        if (window.createIcons) {
            window.createIcons();
        }
    }

    /*
     * Custom select:
     * Keeps the native select as the submitted form control.
     * Provides custom styling, keyboard navigation and selection feedback.
     */
    function initCustomSelect(wrapper) {
        const select = wrapper.querySelector('select');
        const trigger = wrapper.querySelector('.lb-custom-trigger');
        const valueDisplay = wrapper.querySelector('.lb-select-value');
        const menu = wrapper.querySelector('.lb-select-menu');

        let activeIndex = -1;

        function options() {
            return Array.from(select.options);
        }

        function selectedOption() {
            return select.options[select.selectedIndex];
        }

        function updateTrigger() {
            const selected = selectedOption();
            valueDisplay.textContent = selected ? selected.textContent.trim() : '';
            trigger.disabled = select.disabled;
            wrapper.classList.toggle('is-disabled', select.disabled);
        }

        function renderOptions() {
            menu.innerHTML = '';

            options().forEach(function (option, index) {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'lb-select-option';
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', String(option.selected));
                item.disabled = option.disabled;

                if (option.selected) {
                    item.classList.add('is-selected');
                }

                if (index === activeIndex) {
                    item.classList.add('is-active');
                }

                const label = document.createElement('span');
                label.textContent = option.textContent.trim();

                const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                check.setAttribute('viewBox', '0 0 24 24');
                check.setAttribute('fill', 'none');
                check.setAttribute('aria-hidden', 'true');
                check.classList.add('lb-select-check');

                const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('d', 'm5 12 4 4L19 6');
                path.setAttribute('stroke', 'currentColor');
                path.setAttribute('stroke-width', '2.5');
                path.setAttribute('stroke-linecap', 'round');
                path.setAttribute('stroke-linejoin', 'round');
                check.appendChild(path);

                item.appendChild(label);
                item.appendChild(check);

                item.addEventListener('click', function () {
                    if (option.disabled) return;

                    select.value = option.value;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    closeMenu();
                    trigger.focus();
                });

                menu.appendChild(item);
            });
        }

        function openMenu() {
            if (select.disabled) return;

            document.querySelectorAll('[data-custom-select].is-open').forEach(function (other) {
                if (other !== wrapper) {
                    other.classList.remove('is-open');
                    other.querySelector('.lb-custom-trigger').setAttribute('aria-expanded', 'false');
                }
            });

            activeIndex = select.selectedIndex;
            renderOptions();
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');

            const active = menu.querySelector('.lb-select-option.is-selected');
            if (active) {
                active.scrollIntoView({ block: 'nearest' });
            }
        }

        function closeMenu() {
            wrapper.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            activeIndex = -1;
            renderOptions();
        }

        function moveActive(direction) {
            const available = options()
                .map((option, index) => ({ option, index }))
                .filter(item => !item.option.disabled);

            if (!available.length) return;

            let current = available.findIndex(item => item.index === activeIndex);

            if (current === -1) {
                current = available.findIndex(item => item.index === select.selectedIndex);
            }

            current = (current + direction + available.length) % available.length;
            activeIndex = available[current].index;

            renderOptions();

            const active = menu.querySelector('.lb-select-option.is-active');
            if (active) active.scrollIntoView({ block: 'nearest' });
        }

        trigger.addEventListener('click', function () {
            wrapper.classList.contains('is-open') ? closeMenu() : openMenu();
        });

        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown') {
                event.preventDefault();

                if (!wrapper.classList.contains('is-open')) {
                    openMenu();
                } else {
                    moveActive(1);
                }
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                if (!wrapper.classList.contains('is-open')) {
                    openMenu();
                } else {
                    moveActive(-1);
                }
            }

            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();

                if (!wrapper.classList.contains('is-open')) {
                    openMenu();
                } else {
                    const option = select.options[activeIndex];

                    if (option && !option.disabled) {
                        select.value = option.value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        closeMenu();
                    }
                }
            }

            if (event.key === 'Escape') {
                closeMenu();
            }
        });

        select.addEventListener('change', function () {
            updateTrigger();
            renderOptions();
        });

        document.addEventListener('click', function (event) {
            if (!wrapper.contains(event.target)) {
                closeMenu();
            }
        });

        updateTrigger();
        renderOptions();
    }

    document.querySelectorAll('[data-custom-select]').forEach(initCustomSelect);

    function money(value) {
        return new Intl.NumberFormat('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(Number(value || 0));
    }

    function showMessage(message, type = 'error') {
        lookupMessage.classList.remove(
            'hidden',
            'lb-alert-success',
            'lb-alert-error',
            'lb-alert-warning'
        );

        lookupMessage.classList.add(
            type === 'success'
                ? 'lb-alert-success'
                : type === 'warning'
                    ? 'lb-alert-warning'
                    : 'lb-alert-error'
        );

        lookupMessage.textContent = message;
    }

    function setText(id, value) {
        document.getElementById(id).textContent = value || '—';
    }

    function renderCustomer(customer) {
        currentCustomer = customer;

        document.getElementById('customer_id').value = customer.id;

        setText('customer_name', customer.name);
        setText('customer_number', customer.customer_number);
        setText('customer_national_id', customer.national_id || customer.passport_number);
        setText('customer_phone', customer.phone);
        setText('customer_email', customer.email);

        setText(
            'customer_gender_dob',
            [customer.gender, customer.date_of_birth].filter(Boolean).join(' / ')
        );

        setText(
            'customer_location',
            [customer.county, customer.sub_county].filter(Boolean).join(' / ')
        );

        setText(
            'customer_employment',
            [customer.employment_status, customer.occupation].filter(Boolean).join(' / ')
        );

        setText('customer_employer', customer.employer_name || customer.business_name);
        setText('customer_income', 'KES ' + money(customer.monthly_income));
        setText('customer_expenses', 'KES ' + money(customer.monthly_expenses));
        setText('customer_loan_limit', 'KES ' + money(customer.loan_limit));
        setText('customer_branch', customer.branch);
        setText('customer_officer', customer.loan_officer || 'Not assigned');

        bookingSection.classList.remove('hidden');
    }

    function renderGuarantors(guarantors) {
        const container = document.getElementById('guarantor_list');
        container.innerHTML = '';

        if (!guarantors || guarantors.length === 0) {
            container.innerHTML = `
                <div class="lb-alert lb-alert-warning">
                    This customer has no active guarantors.
                    A product requiring guarantors cannot be booked until active guarantors are available.
                </div>
            `;
            return;
        }

        guarantors.forEach(function (guarantor) {
            const label = document.createElement('label');
            label.className = 'lb-guarantor';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'guarantor_ids[]';
            checkbox.value = guarantor.id;

            const content = document.createElement('div');
            content.className = 'min-w-0 flex-1';

            const name = document.createElement('div');
            name.className = 'text-sm font-extrabold text-slate-800 dark:text-slate-100';
            name.textContent = guarantor.full_name;

            const details = document.createElement('div');
            details.className = 'mt-1 text-xs text-slate-500 dark:text-slate-400';
            details.textContent = [
                guarantor.relationship,
                guarantor.phone,
                guarantor.national_id
            ].filter(Boolean).join(' • ');

            content.appendChild(name);
            content.appendChild(details);
            label.appendChild(checkbox);
            label.appendChild(content);
            container.appendChild(label);
        });
    }

    async function lookupCustomer() {
        const search = searchInput.value.trim();

        if (search.length < 3) {
            showMessage('Enter a valid ID number or phone number.');
            return;
        }

        lookupButton.disabled = true;
        lookupButton.textContent = 'Searching...';
        lookupMessage.classList.add('hidden');
        bookingSection.classList.add('hidden');

        try {
            const url = new URL(
                @json(route('loan-applications.customer-lookup')),
                window.location.origin
            );

            url.searchParams.set('search', search);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Customer lookup failed.');
            }

            renderCustomer(result.customer);
            renderGuarantors(result.guarantors);

            showMessage(
                'Customer found and verified. You can now complete the loan details.',
                'success'
            );

            bookingSection.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        } catch (error) {
            currentCustomer = null;
            showMessage(error.message);
        } finally {
            lookupButton.disabled = false;
            lookupButton.innerHTML = '<i data-lucide="search" class="h-4 w-4"></i> Find Customer';

            if (window.createIcons) {
                window.createIcons();
            }
        }
    }

    function updateProductDetails() {
        const product = products.find(
            item => String(item.id) === String(productSelect.value)
        );

        if (!product) {
            document.getElementById('amount_limits').textContent =
                'Select a product to see its amount limits.';

            document.getElementById('term_limits').textContent =
                'Select a product to see its repayment term limits.';

            document.getElementById('fee_description').textContent = 'Select a product';
            document.getElementById('fee_amount').textContent = 'KES 0.00';

            amountInput.removeAttribute('max');
            amountInput.removeAttribute('min');
            termInput.removeAttribute('max');
            termInput.min = '1';

            return;
        }

        amountInput.min = product.minimum_amount;
        amountInput.max = product.maximum_amount;
        termInput.min = product.minimum_term;
        termInput.max = product.maximum_term;

        document.getElementById('amount_limits').textContent =
            'Minimum: KES ' + money(product.minimum_amount) +
            ' | Maximum: KES ' + money(product.maximum_amount);

        document.getElementById('term_limits').textContent =
            'Minimum: ' + product.minimum_term +
            ' | Maximum: ' + product.maximum_term +
            ' ' + product.repayment_frequency + ' periods';

        updateFeePreview();
    }

    function updateFeePreview() {
        const product = products.find(
            item => String(item.id) === String(productSelect.value)
        );

        const amount = Number(amountInput.value || 0);

        if (!product || amount <= 0) {
            document.getElementById('fee_amount').textContent = 'KES 0.00';
            return;
        }

        let fee = product.processing_fee_type === 'percentage'
            ? amount * Number(product.processing_fee_value) / 100
            : Number(product.processing_fee_value);

        if (product.minimum_processing_fee !== null) {
            fee = Math.max(fee, Number(product.minimum_processing_fee));
        }

        if (product.maximum_processing_fee !== null) {
            fee = Math.min(fee, Number(product.maximum_processing_fee));
        }

        document.getElementById('fee_description').textContent =
            product.processing_fee_type === 'percentage'
                ? product.processing_fee_value + '% of requested amount'
                : 'Fixed processing fee';

        document.getElementById('fee_amount').textContent =
            'KES ' + money(fee);
    }

    lookupButton.addEventListener('click', lookupCustomer);

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            lookupCustomer();
        }
    });

    productSelect.addEventListener('change', updateProductDetails);
    amountInput.addEventListener('input', updateFeePreview);

    changeCustomerButton.addEventListener('click', function () {
        bookingSection.classList.add('hidden');
        document.getElementById('customer_id').value = '';
        searchInput.value = '';
        currentCustomer = null;
        searchInput.focus();

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    bookingForm.addEventListener('submit', function (event) {
        if (!currentCustomer || !document.getElementById('customer_id').value) {
            event.preventDefault();
            showMessage('Search and verify a customer before saving the loan draft.');
        }
    });
});
</script>
@endpush
