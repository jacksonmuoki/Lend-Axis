<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
          showPassword: false,
          theme: localStorage.getItem('lendaxis-theme') || 'light',
          init() {
              document.documentElement.classList.toggle('dark', this.theme === 'dark');
          },
          toggleTheme() {
              this.theme = this.theme === 'dark' ? 'light' : 'dark';
              document.documentElement.classList.toggle('dark', this.theme === 'dark');
              localStorage.setItem('lendaxis-theme', this.theme);
          }
      }"
      x-init="init()"
      :class="theme === 'dark' ? 'dark' : ''">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In | lendAxis</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        :root {
            --login-bg: #eef2f6;
            --login-card: #ffffff;
            --login-text: #14233a;
            --login-muted: #66758a;
            --login-border: #e2e8f0;
        }

        :root.dark {
            --login-bg: #0a111d;
            --login-card: #131c2c;
            --login-text: #e8eef7;
            --login-muted: #91a0b5;
            --login-border: #233148;
        }

        body {
            background: var(--login-bg);
            color: var(--login-text);
            min-height: 100vh;
        }

        .login-card {
            background: var(--login-card);
            border: 1px solid var(--login-border);
            box-shadow: 0 18px 55px rgba(18, 48, 90, .09);
        }

        .login-input {
            background: var(--login-card);
            color: var(--login-text);
            border: 1px solid var(--login-border);
            transition: border-color .2s, box-shadow .2s;
        }

        .login-input:focus {
            outline: none;
            border-color: #1f5fa8;
            box-shadow: 0 0 0 3px rgba(31, 95, 168, .12);
        }

        .login-input::placeholder {
            color: var(--login-muted);
            opacity: .8;
        }

        .login-muted {
            color: var(--login-muted);
        }

        .login-button {
            background: #12305a;
            transition: background .2s, transform .2s;
        }

        .login-button:hover {
            background: #1f5fa8;
        }

        .login-button:active {
            transform: scale(.99);
        }

        @media (max-width: 480px) {
            .login-card {
                box-shadow: none;
                border-radius: 20px;
            }
        }
    </style>
</head>

<body class="min-h-screen antialiased">

    <main class="relative flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">

        <!-- Theme switch -->
        <button
            type="button"
            @click="toggleTheme()"
            class="absolute right-5 top-5 flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
            aria-label="Toggle colour theme"
            title="Toggle theme">

            <svg x-show="theme === 'light'" xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
            </svg>

            <svg x-cloak x-show="theme === 'dark'" xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M20.5 15.5A8.5 8.5 0 0 1 8.5 3.5 8.5 8.5 0 1 0 20.5 15.5Z"/>
            </svg>
        </button>

        <div class="w-full max-w-md">
            <!-- Login card -->
            <section class="login-card rounded-3xl p-6 text-center sm:p-9">

                <div class="mb-7">
                    <h2 class="text-2xl font-bold tracking-tight">
                        Welcome back
                    </h2>
                    <p class="login-muted mt-2 text-sm">
                        Sign in to your lendAxis account
                    </p>
                </div>

                <!-- Login error -->
                @if ($errors->any())
                    @php
                        $loginError = $errors->first('email');
                        $isLocked = str_contains($loginError, 'Too many login attempts');
                    @endphp

                    <div role="alert"
                         class="mb-5 flex gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-left text-sm text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">

                        <svg class="mt-0.5 h-5 w-5 shrink-0"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 9v4m0 4h.01M10.3 3.86 2.8 17.5A2 2 0 0 0 4.55 20.5h14.9a2 2 0 0 0 1.75-3L13.7 3.86a2 2 0 0 0-3.4 0Z"/>
                        </svg>

                        <span>
                            {{ $isLocked ? $loginError : 'Details not correct. Please check your details and try again.' }}
                        </span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5 text-left">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold">
                            Email address
                        </label>

                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 login-muted">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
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
                                class="login-input w-full rounded-xl py-3.5 pl-12 pr-4 text-sm"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="password" class="block text-sm font-semibold">
                                Password
                            </label>
                        </div>

                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 login-muted">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path stroke-linecap="round"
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
                                class="login-input w-full rounded-xl py-3.5 pl-12 pr-12 text-sm"
                            >

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-4 login-muted hover:text-[#1f5fa8]"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'">

                                <svg x-show="!showPassword"
                                     xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                <svg x-cloak x-show="showPassword"
                                     xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6 0 9.5 7 9.5 7a14 14 0 0 1-3 3.8M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.1 0 2.1-.2 3-.5"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm login-muted">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="h-4 w-4 rounded border-slate-300 text-[#12305a] focus:ring-[#1f5fa8]"
                            >
                            Remember me
                        </label>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="login-button flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-950/10 focus:outline-none focus:ring-4 focus:ring-blue-500/20">

                        Sign in

                    </button>

                </form>
            </section>

            <!-- Footer -->
            <footer class="mt-7 text-center">
                <p class="login-muted text-xs">
                    &copy; {{ date('Y') }} lendAxis. All rights reserved.
                </p>
            </footer>

        </div>
    </main>

</body>
</html>