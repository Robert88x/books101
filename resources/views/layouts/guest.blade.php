<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="app-html">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Books101 | Premium Library') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,600,700" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        <script>
            // Bulletproof Theme Logic
            (function() {
                const theme = localStorage.getItem('theme') || 'light';
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            })();

            function toggleTheme() {
                const html = document.documentElement;
                if (html.classList.contains('dark')) {
                    html.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: 'light' }));
                } else {
                    html.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: 'dark' }));
                }
            }
        </script>
        <style>
            [x-cloak] { display: none !important; }
            body { font-family: 'Outfit', sans-serif; transition: background-color 0.4s ease; }
            .glass-card {
                background: white;
                border: 1px solid rgba(0, 0, 0, 0.05);
            }
            .dark .glass-card {
                background: rgba(10, 10, 10, 0.8);
                border: 1px solid rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(20px);
            }
        </style>
    </head>
    <body class="bg-[#f3f4f6] dark:bg-[#050505] text-gray-900 dark:text-white antialiased min-h-screen"
          x-data="{ 
                        isDark: document.documentElement.classList.contains('dark'),
                        avatarSmiling: false,
                        avatarSitting: false
          }"
          @theme-changed.window="isDark = $event.detail === 'dark'">
        
        <!-- Ambient Glow (Dark Mode Only) -->
        <div x-show="isDark" class="fixed top-0 left-0 w-full h-full pointer-events-none -z-10 overflow-hidden" x-cloak>
            <div class="absolute top-0 right-0 w-[600px] h-[650px] bg-[#f53003]/10 blur-[120px] rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[550px] bg-blue-500/5 blur-[100px] rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative px-6">
            <!-- Theme Toggle Button -->
            <div class="absolute top-8 right-8">
                <button @click="toggleTheme()" class="p-3 rounded-2xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-500 dark:!text-white hover:text-black dark:hover:!text-white transition-all shadow-xl">
                    <svg x-show="!isDark" class="w-5 h-5 dark:!text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    <svg x-show="isDark" class="w-5 h-5 dark:!text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9h-1m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                </button>
            </div>

            <div class="flex flex-col items-center w-full">
                <a href="/" class="mb-10 group">
                    <div class="w-16 h-16 bg-[#f53003] rounded-2xl flex items-center justify-center shadow-2xl shadow-[#f53003]/20 group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.432.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                </a>

                <div class="w-full sm:max-w-md px-8 py-10 glass-card rounded-[40px] shadow-2xl">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <x-app-notifications />
    </body>
</html>
