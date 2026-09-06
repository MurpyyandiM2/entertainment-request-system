<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entertainment Request System</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['Arial', 'Helvetica', 'sans-serif'],
                        sans: ['Arial', 'Helvetica', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Flatpickr (Professional Time Picker) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/airbnb.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-gradient-to-b from-gray-100 to-gray-200 font-sans text-gray-800 min-h-screen flex flex-col">

    <!-- Watermark Logo -->
    <div class="pointer-events-none fixed inset-0 flex items-center justify-center z-0">
        <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="" onerror="this.style.display='none'" class="w-[100vmin] opacity-[0.50] select-none">
    </div>

    @include('includes.header')

    <main class="relative z-10 flex-1 w-full max-w-6xl mx-auto px-6 py-8">
        @yield('content')
    </main>

    @include('includes.footer')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @stack('scripts')
</body>
</html>