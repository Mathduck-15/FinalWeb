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
                    rgb(var(--bg-start-r, 249) rgb(var(--bg-start-g, 250) rgb(var(--bg-start-b, 251),
                    rgb(var(--bg-mid-r, 255) rgb(var(--bg-mid-g, 255) rgb(var(--bg-mid-b, 255),
                    rgb(var(--bg-end-r, 243) rgb(var(--bg-end-g, 244) rgb(var(--bg-end-b, 246)
                );
                transition: background 0.3s ease;
            }
            
            /* Light mode (default) */
            :root {
                --bg-start-r: 249; --bg-start-g: 250; --bg-start-b: 251;
                --bg-mid-r: 255; --bg-mid-g: 255; --bg-mid-b: 255;
                --bg-end-r: 243; --bg-end-g: 244; --bg-end-b: 246;
            }
            
            /* Dark mode */
            .dark {
                --bg-start-r: 17; --bg-start-g: 24; --bg-start-b: 39;
                --bg-mid-r: 31; --bg-mid-g: 41; --bg-mid-b: 55;
                --bg-end-r: 17; --bg-end-g: 24; --bg-end-b: 39;
            }
            
            /* Ensure transitions work smoothly */
            .transition-colors {
                transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            }
            
            /* Prevent white bleeding during theme switch */
            * {
                transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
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
            
            <!-- Page Content -->
            <main class="relative">
                @yield('content')
            </main>
        </div>
    </body>
</html>
