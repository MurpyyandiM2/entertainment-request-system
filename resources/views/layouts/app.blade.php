<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entertainment Request System - Hotel Gran Mahakam</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    }
                }
            }
        }
    </script>

    <!-- Flatpickr (Professional Time Picker) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/airbnb.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        @keyframes appFadeInUp {
            0% {
                opacity: 0;
                transform: translateY(6px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes modalEntrance {
            0% {
                opacity: 0;
                transform: scale(0.96) translateY(-8px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes dropdownEntrance {
            0% {
                opacity: 0;
                transform: scale(0.95);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Page Entrance */
        main {
            animation: appFadeInUp 240ms cubic-bezier(0.16, 1, 0.3, 1) both;
            will-change: opacity, transform;
        }

        /* Custom Scrollbars */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Text Selection */
        ::selection {
            background-color: #0f172a;
            color: #ffffff;
        }

        /* Tabular figures for numbers */
        .font-mono, [data-currency], td[class*="text-right"] {
            font-feature-settings: "tnum" 1, "zero" 1;
        }

        /* Button tactile feel */
        button:not(:disabled):active, a:active {
            transform: scale(0.98);
        }

        /* Modal Dialog Animation */
        #addModal > div, #editModal > div, #rejectModal > div, #rejectionModal > div {
            animation: modalEntrance 200ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* Dropdown Animation */
        .dropdown-animate {
            transform-origin: top right;
            animation: dropdownEntrance 150ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* Respect Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            *,
            ::before,
            ::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-b from-gray-50 via-slate-100 to-gray-200 font-sans text-gray-800 min-h-screen flex flex-col antialiased selection:bg-gray-900 selection:text-white overflow-x-hidden">

    @include('includes.header')

    <main class="relative z-10 flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6 md:py-8">
        @yield('content')
    </main>

    @include('includes.footer')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @stack('scripts')
</body>
</html>