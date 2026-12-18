<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ showPassword: false, isLoading: false }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In | lendAxis</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* =====================================================
           LENDAXIS — SPLIT CARD AUTHENTICATION
        ===================================================== */

        :root {
            --login-primary: #1e3a8a;
            --login-primary-dark: #172f70;
            --login-primary-light: #4166b5;
            --login-link: #2457d6;
            --login-bg: #f2f5f9;
            --login-card: #ffffff;
            --login-text: #172033;
            --login-muted: #64748b;
            --login-border: #cdd8ee;
            --login-input-bg: #eaf0fd;
            --login-divider: #e6ebf3;
            --ease-out: cubic-bezier(.22, .8, .24, 1);
        }

        html {
            min-height: 100%;
            background: var(--login-bg);
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: var(--login-bg);
            color: var(--login-text);
            font-family: Poppins, Inter, ui-sans-serif, system-ui, -apple-system,
                         BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* =====================================================
           MAIN LAYOUT
        ===================================================== */

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 860px;
        }

        /* =====================================================
           SPLIT CARD
        ===================================================== */

        .login-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 440px;
            overflow: hidden;
            background: var(--login-card);
            border: 1px solid #e8edf4;
            border-radius: 10px;
            box-shadow:
                0 2px 4px rgba(15, 23, 42, .04),
                0 18px 40px rgba(15, 23, 42, .09);
            animation: rise-in .55s var(--ease-out) both;
        }

        /* ---------- Left: brand panel ---------- */

        .login-brand-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 26px;
            padding: 40px 32px;
            border-right: 1px solid var(--login-divider);
            text-align: center;
        }

        .login-logo {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .login-logo-name {
            color: var(--login-text);
            font-size: 30px;
            font-weight: 600;
            letter-spacing: -1px;
            line-height: 1;
        }

        .login-logo-name strong {
            color: var(--login-primary);
            font-weight: 700;
        }

        .login-illustration {
            width: 100%;
            max-width: 300px;
            height: auto;
        }

        .float-a {
            animation: float-soft 5s ease-in-out infinite;
        }

        .float-b {
            animation: float-soft 6s 1.2s ease-in-out infinite;
        }

        /* ---------- Right: form panel ---------- */

        .login-form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 44px 44px;
        }

        .login-heading-wrap {
            position: relative;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--login-divider);
        }

        .login-heading-wrap::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 34px;
            height: 2px;
            border-radius: 2px;
            background: var(--login-primary);
        }

        .login-heading {
            margin: 0;
            color: var(--login-text);
            font-size: 19px;
            font-weight: 600;
            letter-spacing: -.3px;
            line-height: 1.3;
        }

        /* =====================================================
           FORM
        ===================================================== */

        .login-form {
            margin-top: 22px;
        }

        .login-field-group {
            margin-bottom: 18px;
        }

        .login-label {
            display: block;
            margin-bottom: 8px;
            color: var(--login-text);
            font-size: 12.5px;
            font-weight: 500;
        }

        .login-input-wrapper {
            position: relative;
        }

        .login-input {
            width: 100%;
            min-height: 44px;
            padding: 10px 14px;
            border: 1px solid var(--login-border);
            border-radius: 6px;
            background: var(--login-input-bg);
            color: var(--login-text);
            font-family: inherit;
            font-size: 14px;
            font-weight: 400;
            outline: none;
            box-shadow: none !important;
            transition: border-color .2s ease, background-color .2s ease,
                        box-shadow .2s ease;
        }

        .login-input::placeholder {
            color: var(--login-muted);
            opacity: .75;
        }

        .login-input:hover {
            border-color: #b9c8e6;
        }

        .login-input:focus {
            border: 1px solid var(--login-primary) !important;
            background: #ffffff;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, .1) !important;
        }

        .login-input-password {
            padding-right: 48px;
        }

        /* Password visibility */

        .password-toggle {
            position: absolute;
            top: 0;
            right: 6px;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            border: none;
            background: transparent;
            color: #7b8aa3;
            cursor: pointer;
            transition: color .2s ease;
        }

        .password-toggle svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .password-toggle:hover {
            color: var(--login-primary);
        }

        .password-toggle:focus-visible {
            outline: 2px solid var(--login-primary);
            outline-offset: -4px;
            border-radius: 6px;
        }

        /* Remember me */

        .login-remember {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-left: 6px;
            color: var(--login-muted);
            font-size: 12.5px;
            font-weight: 400;
            cursor: pointer;
            user-select: none;
        }

        .login-checkbox {
            width: 15px;
            height: 15px;
            border-radius: 4px;
            accent-color: var(--login-primary);
            cursor: pointer;
        }

        /* =====================================================
           SIGN IN BUTTON
        ===================================================== */

        .login-button {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 20px;
            padding: 10px 18px;
            border: 1px solid var(--login-primary);
            border-radius: 6px;
            background: var(--login-primary);
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition:
                background-color .2s ease,
                border-color .2s ease,
                box-shadow .25s ease,
                transform .2s var(--ease-out),
                opacity .2s ease;
        }

        .login-button:hover:not(:disabled) {
            background: var(--login-primary-dark);
            border-color: var(--login-primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(30, 58, 138, .25);
        }

        .login-button:focus-visible {
            outline: 2px solid var(--login-primary);
            outline-offset: 3px;
        }

        .login-button:active:not(:disabled) {
            transform: translateY(0);
            box-shadow: none;
        }

        .login-button:disabled {
            cursor: wait;
            opacity: .85;
        }

        .button-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, .35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: login-spin .7s linear infinite;
        }

        .login-forgot {
            display: block;
            margin-top: 14px;
            color: var(--login-link);
            font-size: 12.5px;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
        }

        .login-forgot:hover {
            text-decoration: underline;
        }

        .login-forgot:focus-visible {
            outline: 2px solid var(--login-primary);
            outline-offset: 3px;
            border-radius: 4px;
        }

        /* =====================================================
           ERROR MESSAGE
        ===================================================== */

        .login-error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 18px;
            padding: 11px 14px;
            border: 1px solid #fecaca;
            border-radius: 12px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 12.5px;
            line-height: 1.5;
            animation: error-shake .4s ease-out both;
        }

        .login-error svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* =====================================================
           FOOTER
        ===================================================== */

        .login-footer {
            margin-top: 22px;
            color: var(--login-muted);
            font-size: 12px;
            text-align: center;
        }

        /* =====================================================
           LOGIN LOADING OVERLAY
        ===================================================== */

        .login-loading-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(15, 23, 42, .5);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            animation: fade-in .25s ease-out;
        }

        .loading-panel {
            width: 100%;
            max-width: 340px;
            padding: 36px 30px 30px;
            text-align: center;
            background: #ffffff;
            border: 1px solid rgba(220, 227, 237, .9);
            border-radius: 16px;
            box-shadow: 0 30px 80px rgba(15, 23, 42, .25);
            animation: panel-in .35s var(--ease-out) both;
        }

        .loading-visual {
            position: relative;
            width: 92px;
            height: 92px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
        }

        .loading-ring {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            animation: login-spin 1.4s linear infinite;
        }

        .loading-ring-track {
            fill: none;
            stroke: #e8edf5;
            stroke-width: 2.5;
        }

        .loading-ring-arc {
            fill: none;
            stroke: var(--login-primary);
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-dasharray: 70 190;
        }

        .loading-logo {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: linear-gradient(145deg, #1e3a8a, #172f70);
            box-shadow: 0 8px 20px rgba(30, 58, 138, .22);
            animation: logo-breathe 2.4s ease-in-out infinite;
        }

        .loading-logo-icon {
            width: 28px;
            height: 28px;
            color: #ffffff;
        }

        .loading-heading {
            margin: 0;
            color: #172033;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -.3px;
        }

        .loading-description {
            margin: 8px 0 24px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .loading-progress-track {
            width: 100%;
            height: 4px;
            overflow: hidden;
            border-radius: 10px;
            background: #e8edf5;
        }

        .loading-progress-bar {
            width: 38%;
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #172f70, #4166b5);
            animation: loading-progress 1.5s cubic-bezier(.45, 0, .25, 1) infinite;
        }

        .loading-secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 18px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: .4px;
        }

        .loading-secure svg {
            width: 13px;
            height: 13px;
            color: #64748b;
        }

        /* =====================================================
           ANIMATIONS
        ===================================================== */

        @keyframes login-spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fade-in {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        @keyframes rise-in {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes panel-in {
            from {
                opacity: 0;
                transform: translateY(14px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes float-soft {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-5px); }
        }

        @keyframes error-shake {
            0%   { opacity: 0; transform: translateX(0); }
            20%  { opacity: 1; transform: translateX(-5px); }
            40%  { transform: translateX(5px); }
            60%  { transform: translateX(-3px); }
            80%  { transform: translateX(2px); }
            100% { opacity: 1; transform: translateX(0); }
        }

        @keyframes logo-breathe {
            0%, 100% { transform: scale(1); }
            50%      { transform: scale(1.05); }
        }

        @keyframes loading-progress {
            0%   { transform: translateX(-110%); }
            100% { transform: translateX(290%); }
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 760px) {
            .login-page {
                padding: 24px 15px;
            }

            .login-wrapper {
                max-width: 440px;
            }

            .login-card {
                grid-template-columns: 1fr;
                min-height: 0;
            }

            .login-brand-panel {
                padding: 28px 24px 24px;
                border-right: none;
                border-bottom: 1px solid var(--login-divider);
            }

            .login-illustration {
                display: none;
            }

            .login-form-panel {
                padding: 28px 24px 32px;
            }

            .loading-panel {
                max-width: 310px;
                padding: 30px 24px 26px;
            }
        }

        /* =====================================================
           REDUCED MOTION
        ===================================================== */

        @media (prefers-reduced-motion: reduce) {
            .login-card,
            .loading-panel,
            .login-error,
            .loading-logo,
            .float-a,
            .float-b {
                animation: none;
            }

            .login-button {
                transition: none;
            }

            .login-button:hover:not(:disabled) {
                transform: none;
            }

            .button-spinner,
            .loading-ring,
            .loading-progress-bar {
                animation-duration: 2.8s;
            }
        }
    </style>
</head>

<body class="antialiased">

    {{-- =====================================================
         LOGIN LOADING SCREEN
    ====================================================== --}}

    <div
        x-cloak
        x-show="isLoading"
        class="login-loading-overlay"
        role="status"
        aria-live="polite"
        aria-label="Signing you in"
        @keydown.escape.prevent
        @click.self.prevent>

        <div class="loading-panel">

            <div class="loading-visual">

                <svg
                    class="loading-ring"
                    viewBox="0 0 92 92"
                    aria-hidden="true">
                    <circle class="loading-ring-track" cx="46" cy="46" r="42"/>
                    <circle class="loading-ring-arc" cx="46" cy="46" r="42"/>
                </svg>

                <div class="loading-logo">
                    <svg
                        class="loading-logo-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true">

                        <path d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                    </svg>
                </div>

            </div>

            <h2 class="loading-heading">
                Signing you in
            </h2>

            <p class="loading-description">
                Please wait while we verify your credentials
                and prepare your account.
            </p>

            <div class="loading-progress-track">
                <div class="loading-progress-bar"></div>
            </div>

            <div class="loading-secure">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true">

                    <rect x="4" y="10" width="16" height="11" rx="2"/>

                    <path
                        stroke-linecap="round"
                        d="M8 10V7a4 4 0 1 1 8 0v3"/>
                </svg>

                SECURE AUTHENTICATION
            </div>

        </div>

    </div>

    {{-- =====================================================
         LOGIN PAGE
    ====================================================== --}}

    <main class="login-page">

        <div class="login-wrapper">

            <section class="login-card">

                {{-- ================= LEFT: BRAND PANEL ================= --}}

                <div class="login-brand-panel">

                    <div class="login-logo">

                        <span class="login-logo-name">lend<strong>Axis</strong></span>

                    </div>

                    {{-- Illustration --}}

                    <svg
                        class="login-illustration"
                        viewBox="0 0 320 240"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">

                        {{-- Soft background shape --}}
                        <path
                            d="M52 124c0-54 46-92 110-92s106 36 106 92-48 88-108 88S52 178 52 124Z"
                            fill="#eaf0fd"/>

                        {{-- Ground shadow --}}
                        <ellipse cx="160" cy="218" rx="112" ry="8" fill="#e1e8f4"/>

                        {{-- Main dashboard card --}}
                        <rect x="78" y="62" width="164" height="118" rx="12"
                              fill="#ffffff" stroke="#d5def0" stroke-width="1.5"/>

                        <circle cx="93" cy="77" r="3" fill="#cbd5e8"/>
                        <circle cx="104" cy="77" r="3" fill="#cbd5e8"/>
                        <circle cx="115" cy="77" r="3" fill="#cbd5e8"/>

                        <rect x="94" y="92" width="62" height="7" rx="3.5" fill="#1e3a8a"/>
                        <rect x="94" y="105" width="40" height="5" rx="2.5" fill="#d5def0"/>

                        {{-- Bars --}}
                        <rect x="96"  y="146" width="13" height="22" rx="3" fill="#a9bdea"/>
                        <rect x="115" y="134" width="13" height="34" rx="3" fill="#7d9ae0"/>
                        <rect x="134" y="140" width="13" height="28" rx="3" fill="#4166b5"/>
                        <rect x="153" y="122" width="13" height="46" rx="3" fill="#4166b5"/>
                        <rect x="172" y="128" width="13" height="40" rx="3" fill="#1e3a8a"/>

                        {{-- Donut --}}
                        <circle cx="215" cy="130" r="18" fill="none" stroke="#e3e9f5" stroke-width="7"/>
                        <circle cx="215" cy="130" r="18" fill="none" stroke="#1e3a8a" stroke-width="7"
                                stroke-dasharray="72 113" stroke-linecap="round"
                                transform="rotate(-90 215 130)"/>

                        {{-- Secondary card --}}
                        <g class="float-b">
                            <rect x="212" y="164" width="72" height="38" rx="9"
                                  fill="#ffffff" stroke="#d5def0" stroke-width="1.5"/>
                            <rect x="222" y="175" width="34" height="5" rx="2.5" fill="#d5def0"/>
                            <rect x="222" y="187" width="48" height="6" rx="3" fill="#4166b5"/>
                        </g>

                        {{-- Verified badge --}}
                        <g class="float-a">
                            <circle cx="252" cy="68" r="22" fill="#1e3a8a"/>
                            <path d="M241 68l8 8 14-15"
                                  fill="none" stroke="#ffffff" stroke-width="3.5"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </g>

                        {{-- Coin --}}
                        <g class="float-b">
                            <circle cx="80" cy="176" r="17" fill="#fbbf24" stroke="#f59e0b" stroke-width="2"/>
                            <circle cx="80" cy="176" r="10" fill="none" stroke="#f59e0b" stroke-width="2"/>
                        </g>

                        {{-- Sparkles --}}
                        <circle cx="64"  cy="92"  r="3" fill="#a9bdea"/>
                        <circle cx="282" cy="128" r="3" fill="#a9bdea"/>
                        <circle cx="132" cy="44"  r="2.5" fill="#a9bdea"/>
                    </svg>

                </div>

                {{-- ================= RIGHT: FORM PANEL ================= --}}

                <div class="login-form-panel">

                    <div class="login-heading-wrap">
                        <h1 class="login-heading">Sign In</h1>
                    </div>

                    {{-- Login error --}}

                    @if ($errors->any())

                        @php
                            $loginError = $errors->first('email');
                            $isLocked = str_contains(
                                $loginError,
                                'Too many login attempts'
                            );
                        @endphp

                        <div role="alert" class="login-error">

                            <svg
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                                aria-hidden="true">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 9v4m0 4h.01M10.3 3.86 2.8 17.5A2 2 0 0 0 4.55 20.5h14.9a2 2 0 0 0 1.75-3L13.7 3.86a2 2 0 0 0-3.4 0Z"/>
                            </svg>

                            <span>
                                {{ $isLocked
                                    ? $loginError
                                    : 'Details not correct. Please check your details and try again.' }}
                            </span>

                        </div>

                    @endif

                    {{-- Login form --}}

                    <form
                        method="POST"
                        action="{{ route('login') }}"
                        class="login-form"
                        @submit="if ($el.checkValidity()) { isLoading = true; }">

                        @csrf

                        {{-- Email --}}

                        <div class="login-field-group">

                            <label for="email" class="login-label">
                                Email Address
                            </label>

                            <div class="login-input-wrapper">
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="you@company.com"
                                    class="login-input">
                            </div>

                        </div>

                        {{-- Password --}}

                        <div class="login-field-group">

                            <label for="password" class="login-label">
                                Password
                            </label>

                            <div class="login-input-wrapper">

                                <input
                                    id="password"
                                    name="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                    class="login-input login-input-password">

                                {{-- Password visibility toggle --}}

                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="password-toggle"
                                    :aria-label="showPassword ? 'Hide password' : 'Show password'">

                                    {{-- Show password --}}

                                    <svg
                                        x-show="!showPassword"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        aria-hidden="true">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>

                                        <circle cx="12" cy="12" r="3"/>

                                    </svg>

                                    {{-- Hide password --}}

                                    <svg
                                        x-cloak
                                        x-show="showPassword"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        aria-hidden="true">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6 0 9.5 7 9.5 7a14 14 0 0 1-3 3.8M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.1 0 2.1-.2 3-.5"/>

                                    </svg>

                                </button>

                            </div>

                        </div>

                        {{-- Remember me --}}

                        <label class="login-remember">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="login-checkbox">

                            Remember me

                        </label>

                        {{-- Submit button --}}

                        <button
                            type="submit"
                            class="login-button"
                            :disabled="isLoading"
                            :aria-busy="isLoading">

                            <span x-show="!isLoading">
                                Sign In
                            </span>

                            <span
                                x-cloak
                                x-show="isLoading"
                                class="button-spinner">
                            </span>

                            <span
                                x-cloak
                                x-show="isLoading">
                                Please wait...
                            </span>

                        </button>

                        {{-- Forgot password (only shown if the route exists) --}}

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="login-forgot">
                                Forgot Password?
                            </a>
                        @endif

                    </form>

                </div>

            </section>

            {{-- Footer --}}

            <footer class="login-footer">
                &copy; {{ date('Y') }} lendAxis. All rights reserved.
            </footer>

        </div>

    </main>

</body>
</html>