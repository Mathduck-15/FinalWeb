

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    


    <!-- Critical CSS to prevent white flash and ensure proper theming -->
    <style>
        /* Prevent white flash and ensure proper theming */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Figtree', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--admin-bg, #f3f4f6);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transition: background-color 0.3s ease;
        }
        
        /* Light mode (default) */
        :root {
            --admin-bg: #f3f4f6;
            --admin-sidebar-bg: rgba(255, 255, 255, 0.95);
            --admin-sidebar-border: rgba(229, 231, 235, 0.5);
        }
        
        /* Dark mode */
        .dark {
            --admin-bg: #111827;
            --admin-sidebar-bg: rgba(31, 41, 55, 0.95);
            --admin-sidebar-border: rgba(75, 85, 99, 0.5);
        }
        
        /* Ensure all transitions work smoothly */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    {{-- Custom Navbar --}}
    @include('layouts.admin_nav')




    {{-- Main Content Container --}}
    <div class="flex min-h-screen">
        {{-- Sidebar spacer for desktop --}}
        <div class="hidden md:block w-72 flex-shrink-0 pt-20"></div>
        
        {{-- Page Content --}}
        <main class="flex-1 pt-20 min-h-screen">
            @yield('content')
        </main>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <!-- Chart.js for analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @yield('scripts')
</body>
</html>
