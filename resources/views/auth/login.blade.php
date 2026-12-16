<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ showPassword: false }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In | lendAxis</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* =====================================================
           LENDAXIS — PROFESSIONAL NAVY AUTHENTICATION DESIGN
        ===================================================== */

        :root {
            --login-primary: #1e3a8a;
            --login-primary-dark: #172f70;
            --login-bg: #f4f6fa;
            --login-card: #ffffff;
            --login-text: #172033;
            --login-muted: #64748b;
            --login-border: #dce3ed;
            --login-input-bg: #ffffff;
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
            font-family: Inter, ui-sans-serif, system-ui, -apple-system,
                         BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Main layout */

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        /* Login card */

        .login-card {
            position: relative;
            overflow: hidden;
            background: var(--login-card);
            border: 1px solid var(--login-border);
            border-radius: 9px;
            padding: 36px 34px;
            text-align: center;

            /* Subtle professional shadow */
            box-shadow:
                0 2px 5px rgba(15, 23, 42, .025),
                0 10px 25px rgba(15, 23, 42, .055),
                0 24px 45px rgba(15, 23, 42, .025);
        }

        /* Navy-blue top accent */

        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(
                90deg,
                #172f70 0%,
                #1e3a8a 45%,
                #4166b5 100%
            );
        }

        .login-heading {
            margin: 0;
            color: var(--login-text);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
            line-height: 1.3;
        }

        .login-description {
            margin-top: 7px;
            color: var(--login-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        /* Form */

        .login-form {
            margin-top: 28px;
            text-align: left;
        }

        .login-field-group {
            margin-bottom: 19px;
        }

        .login-label {
            display: block;
            margin-bottom: 8px;
            color: var(--login-text);
            font-size: 12px;
            font-weight: 750;
        }

        .login-input-wrapper {
            position: relative;
        }

        .login-input-icon {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            align-items: center;
            padding-left: 13px;
            color: var(--login-muted);
            pointer-events: none;
        }

        .login-input {
            width: 100%;
            min-height: 43px;
            padding: 11px 13px 11px 42px;
            border: 1px solid var(--login-border);
            border-radius: 7px;
            background: var(--login-input-bg);
            color: var(--login-text);
            font-size: 12px;
            font-weight: 500;
            outline: none;
            box-shadow: none !important;
            transition: border-color .15s ease;
        }

        .login-input::placeholder {
            color: var(--login-muted);
            opacity: .75;
        }

        .login-input:focus {
            border: 1.5px solid var(--login-primary) !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .login-input-password {
            padding-right: 43px;
        }

        /* Password visibility button */

        .password-toggle {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            border: none;
            background: transparent;
            color: var(--login-muted);
            cursor: pointer;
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
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--login-muted);
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
        }

        .login-checkbox {
            width: 15px;
            height: 15px;
            border-radius: 4px;
            accent-color: var(--login-primary);
            cursor: pointer;
        }

        /* Submit button */

        .login-button {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 23px;
            padding: 11px 18px;
            border: 1px solid var(--login-primary);
            border-radius: 7px;
            background: var(--login-primary);
            color: #ffffff;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .015em;
            cursor: pointer;
            transition:
                background-color .15s ease,
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .login-button:hover {
            background: var(--login-primary-dark);
            border-color: var(--login-primary-dark);
            box-shadow: 0 4px 10px rgba(30, 58, 138, .16);
        }

        .login-button:focus-visible {
            outline: 2px solid var(--login-primary);
            outline-offset: 3px;
        }

        .login-button:active {
            transform: translateY(1px);
        }

        /* Error message */

        .login-error {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 20px;
            padding: 12px 13px;
            border: 1px solid #fecaca;
            border-radius: 7px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 12px;
            line-height: 1.5;
            text-align: left;
        }

        /* Footer */

        .login-footer {
            margin-top: 23px;
            color: var(--login-muted);
            font-size: 11px;
            text-align: center;
        }

        /* Responsive */

        @media (max-width: 480px) {
            .login-page {
                padding: 30px 15px;
            }

            .login-card {
                padding: 30px 20px;
                box-shadow:
                    0 3px 8px rgba(15, 23, 42, .035),
                    0 10px 22px rgba(15, 23, 42, .05);
            }

            .login-heading {
                font-size: 23px;
            }
        }
    </style>
</head>

<body class="antialiased">

    <main class="login-page">

        <div class="login-wrapper">

            {{-- Login card --}}
            <section class="login-card">

                <div>
                    <h2 class="login-heading">
                        Welcome back
                    </h2>

                    <p class="login-description">
                        Sign in to your lendAxis account
                    </p>
                </div>

                {{-- Login error --}}
                @if ($errors->any())
                    @php
                        $loginError = $errors->first('email');
                        $isLocked = str_contains($loginError, 'Too many login attempts');
                    @endphp

                    <div role="alert" class="login-error mt-6">

                        <svg
                            class="mt-0.5 h-5 w-5 shrink-0"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v4m0 4h.01M10.3 3.86 2.8 17.5A2 2 0 0 0 4.55 20.5h14.9a2 2 0 0 0 1.75-3L13.7 3.86a2 2 0 0 0-3.4 0Z"/>
                        </svg>

                        <span>
                            {{ $isLocked ? $loginError : 'Details not correct. Please check your details and try again.' }}
                        </span>
                    </div>
                @endif

                {{-- Login form --}}
                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    {{-- Email --}}
                    <div class="login-field-group">

                        <label for="email" class="login-label">
                            Email address
                        </label>

                        <div class="login-input-wrapper">

                            <span class="login-input-icon">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4.5 w-4.5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 7l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/>
                                </svg>
                            </span>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="you@company.com"
                                class="login-input"
                            >

                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="login-field-group">

                        <label for="password" class="login-label">
                            Password
                        </label>

                        <div class="login-input-wrapper">

                            <span class="login-input-icon">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4.5 w-4.5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path
                                        stroke-linecap="round"
                                        d="M8 10V7a4 4 0 1 1 8 0v3"/>
                                </svg>
                            </span>

                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="login-input login-input-password"
                            >

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="password-toggle"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'">

                                <svg
                                    x-show="!showPassword"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                <svg
                                    x-cloak
                                    x-show="showPassword"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7">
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
                    <div class="flex items-center justify-between pt-1">

                        <label class="login-remember">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="login-checkbox"
                            >
                            Remember me
                        </label>

                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="login-button">

                        <span>Sign in</span>

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>

                    </button>

                </form>

            </section>

            {{-- Footer --}}
            <footer class="login-footer">
                &copy; {{ date('Y') }} lendAxis. All rights reserved.
            </footer>

        </div>

    </main>

</body>
</html>