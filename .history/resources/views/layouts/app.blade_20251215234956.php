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
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <!-- Critical CSS to prevent white flash -->
        <style>
            /* Prevent white flash */
            body {
                margin: 0;
                padding: 0;
                font-family: 'Figtree', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                background: linear-gradient(to bottom right, #f9fafb, #ffffff, #f3f4f6);
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
                visibility: hidden;
                min-height: 100vh;
            }
            
            /* Loading state */
            .loading-screen {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to bottom right, #f9fafb, #ffffff, #f3f4f6);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                transition: opacity 0.3s ease;
            }
            
            .loading-spinner {
                width: 40px;
                height: 40px;
                border: 4px solid #e5e7eb;
                border-top: 4px solid #3b82f6;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
            
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            /* Show body when loaded */
            body.loaded {
                visibility: visible;
            }
            
            body.loaded + .loading-screen {
                opacity: 0;
                pointer-events: none;
            }
            
            /* Ensure transitions work smoothly */
            .transition-colors {
                transition: background-color 0.3s ease, color 0.3s ease;
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-sm shadow-light border-b border-gray-200/50 dark:border-gray-700/50">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <div class="text-gray-900 dark:text-white">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset
            
            <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
            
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
            
            <!-- Page Content -->
            <main class="relative">
                @yield('content')
            </main>
        </div>
    </body>

    <!-- Loading screen -->
    <div class="loading-screen">
        <div class="loading-spinner"></div>
    </div>
</html>
