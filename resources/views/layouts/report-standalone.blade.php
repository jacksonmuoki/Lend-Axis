
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('lendaxis-theme') === 'dark' }"
      :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>about:blank</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            color-scheme: light;
            --standalone-text: #243653;
            --standalone-muted: #64748b;
            --standalone-line: #d6dfed;
            --standalone-surface: #ffffff;
            --standalone-soft: #f3f6fc;
            --standalone-primary: #1e3a8a;
        }

        :root.dark {
            color-scheme: dark;
            --standalone-text: #e2e8f0;
            --standalone-muted: #94a3b8;
            --standalone-line: #334155;
            --standalone-surface: #172337;
            --standalone-soft: #0b1220;
            --standalone-primary: #3b82f6;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            padding: 8px;
            background: var(--standalone-soft);
            color: var(--standalone-text);
            font-family: Inter, sans-serif;
            font-size: 13px;
        }

        .standalone-report {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
        }

        .dark body {
            background: #0b1220;
        }

        button,
        a {
            font: inherit;
        }

        @media print {
            @page {
                size: landscape;
                margin: 8mm;
            }

            html,
            body {
                background: #fff !important;
                color: #111827 !important;
            }

            body {
                padding: 0;
                font-size: 10px;
            }

            .standalone-report {
                width: 100%;
                max-width: none;
                margin: 0;
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 5px;
            }
        }
    </style>
</head>

<body>
    <main class="standalone-report">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
