<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="app-html">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Books 101') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        <script>
            // Synchronized Theme Logic
            const applyTheme = () => {
                if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                    return true;
                } else {
                    document.documentElement.classList.remove('dark');
                    return false;
                }
            };
            applyTheme();

            window.toggleTheme = function() {
                const isDark = document.documentElement.classList.contains('dark');
                if (isDark) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
                window.dispatchEvent(new CustomEvent('theme-toggled'));
            }
        </script>

        <style>
            [x-cloak] { display: none !important; }
            body { font-family: 'Outfit', sans-serif; transition: background-color 0.3s ease, color 0.3s ease; }

            /* Always blackish in dark mode, no Alpine needed */
            html.dark body { background-color: #050505 !important; color: #ffffff; }
            html:not(.dark) body { background-color: #f8f9fa; }

            /* Ambient glow always visible in dark mode via CSS */
            html.dark .dark-glow-top {
                display: block;
                position: fixed; top: 0; right: 0; width: 600px; height: 650px;
                background: radial-gradient(circle, rgba(245,48,3,0.12) 0%, transparent 70%);
                transform: translate(30%, -30%);
                pointer-events: none; z-index: -1;
            }
            html.dark .dark-glow-bottom {
                display: block;
                position: fixed; bottom: 0; left: 0; width: 500px; height: 550px;
                background: radial-gradient(circle, rgba(99,102,241,0.10) 0%, transparent 70%);
                transform: translate(-20%, 30%);
                pointer-events: none; z-index: -1;
            }
            .dark-glow-top, .dark-glow-bottom { display: none; }

            .nav-glass {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
                transition: all 0.3s ease;
            }
            .dark .nav-glass {
                background: rgba(5, 5, 5, 0.90);
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }
        </style>
    </head>
    <body class="bg-[#f8f9fa] dark:bg-[#050505] text-gray-900 dark:text-white antialiased min-h-screen" 
          x-data="{ 
            darkMode: document.documentElement.classList.contains('dark'),
            mobileMenuOpen: false 
          }"
          @theme-toggled.window="darkMode = document.documentElement.classList.contains('dark')">
        
        <div class="min-h-screen relative">
            <!-- Ambient Glow — CSS-only, no Alpine flash -->
            <div class="dark-glow-top"></div>
            <div class="dark-glow-bottom"></div>

            @include('layouts.navigation')

            @isset($header)
                <header class="pt-32 relative z-10">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="relative z-10">
                {{ $slot }}
            </main>

            <x-app-notifications />
        </div>
    </body>
</html>
