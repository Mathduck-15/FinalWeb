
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
                background: linear-gradient(to bottom right, #f0f9ff, #ffffff, #faf5ff);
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
                background: linear-gradient(to bottom right, #f0f9ff, #ffffff, #faf5ff);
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
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Background Pattern -->
        <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden">
            <!-- Background Decorative Elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-blue-400 to-purple-600 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-br from-purple-400 to-pink-600 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-gradient-to-br from-green-400 to-blue-600 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-pulse" style="animation-delay: 4s;"></div>
            </div>

            <!-- Theme Toggle -->
            <button
                type="button"
                class="absolute top-4 right-4 z-10 inline-flex items-center justify-center p-2 rounded-lg text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white/50 dark:hover:bg-gray-800/50 backdrop-blur-sm border border-white/20 dark:border-gray-700/50 transition-all duration-200"
                id="theme-toggle"
            >
                <span class="sr-only">Toggle theme</span>
                <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                </svg>
                <svg class="h-5 w-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </button>

            <!-- Main Content Container -->
            <div class="relative z-10 w-full max-w-md">
                <!-- Logo Section -->
                <div class="text-center mb-8">
                    <a href="/" class="inline-flex items-center space-x-2 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform duration-200">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-200">Helper.com</span>
                    </a>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Professional repair services you can trust</p>
                </div>



                <!-- Card Container -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm border border-white/20 dark:border-gray-700/50 shadow-2xl rounded-2xl overflow-hidden">
                    <div class="px-8 py-6">
                        {{ $slot ?? '' }}
                        @hasSection('content')
                            @yield('content')
                        @endif
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center mt-8">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        © {{ date('Y') }} Helper.com. All rights reserved.
                    </p>
                </div>
            </div>
        </div>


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
            
            // Theme toggle functionality
            function initTheme() {
                const html = document.documentElement;
                
                // Check for saved theme preference or default to light mode
                const savedTheme = localStorage.getItem('theme');
                if (savedTheme) {
                    html.classList.toggle('dark', savedTheme === 'dark');
                } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    html.classList.add('dark');
                }
            }

            // Toggle theme
            function toggleTheme() {
                const html = document.documentElement;
                const isDark = html.classList.toggle('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            }

            // Initialize on page load
            document.addEventListener('DOMContentLoaded', function() {
                initTheme();
                
                const themeToggle = document.getElementById('theme-toggle');
                themeToggle?.addEventListener('click', toggleTheme);
            });
        </script>
    </body>

    <!-- Loading screen -->
    <div class="loading-screen">
        <div class="loading-spinner"></div>
    </div>
</html>
