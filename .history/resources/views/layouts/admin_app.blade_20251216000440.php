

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
    

    <!-- Critical CSS to prevent white flash -->
    <style>
        /* Prevent white flash */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Figtree', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f3f4f6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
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
    
    <!-- JavaScript to handle loading state and prevent white flash -->
    <script>
        // Prevent white flash by showing loading screen initially
        document.addEventListener('DOMContentLoaded', function() {
            // Add loaded class to body when page is fully loaded
            window.addEventListener('load', function() {
                document.body.classList.add('loaded');
            });
            
            // Fallback: Add loaded class after 2 seconds anyway
            setTimeout(function() {
                document.body.classList.add('loaded');
            }, 2000);
        });
    </script>
</body>

<!-- Loading screen -->
<div class="loading-screen">
    <div class="loading-spinner"></div>
</div>

</html>
