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
            /* Prevent white flash and ensure proper theming */
            body {
                margin: 0;
                padding: 0;
                font-family: 'Figtree', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
                min-height: 100vh;



                /* Use CSS custom properties for theme-aware gradients */
                background: linear-gradient(to bottom right, 
                    var(--bg-start),
                    var(--bg-mid),
                    var(--bg-end)
                );
                transition: background 0.3s ease;
            }
            
            /* Light mode (default) */
            :root {
                --bg-start: #f9fafb;
                --bg-mid: #ffffff;
                --bg-end: #f3f4f6;
            }
            
            /* Dark mode */
            .dark {
                --bg-start: #111827;
                --bg-mid: #1f2937;
                --bg-end: #111827;
            }
            
            /* Ensure transitions work smoothly */
            .transition-colors {
                transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            }
            

            /* Prevent white bleeding during theme switch */
            * {
                transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            }
            
            /* Prevent white flash during loading */
            html {
                background: var(--bg-start);
                transition: background 0.3s ease;
            }
            
            /* Ensure smooth theme transitions for all elements */
            body, .bg-white, .bg-gray-50, .bg-gray-100 {
                background-color: inherit;
            }
            
            /* Loading state prevention */
            .loading, .loading * {
                background-color: inherit !important;
            }
        </style>


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        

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
            








            <!-- Page Content -->
            <main class="relative">
                @yield('content')
            </main>
        </div>
        @yield('scripts')
    </body>
</html>
