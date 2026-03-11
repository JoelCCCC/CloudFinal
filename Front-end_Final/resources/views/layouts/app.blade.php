<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dark Mode Initializer Script -->
    {{-- This script runs before the page is rendered to prevent a "flash" of the wrong theme --}}
    <script>
        if (localStorage.getItem('dark-mode') === 'true' || (!('dark-mode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="font-sans antialiased">
    <div class="flex bg-gray-100 dark:bg-slate-800">
        <!-- ===== Sidebar Start ===== -->
        {{-- The 'dark:' classes below will be applied when the <html> tag has the 'dark' class --}}
        <aside class="flex flex-col w-64 min-h-screen px-5 py-8 bg-white dark:bg-slate-900 border-r dark:border-slate-700">
            <div class="flex items-center justify-between px-2 mb-10">
                <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-slate-800 dark:text-white">Kort Jomnay</a>
                <button class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
            </div>

<!-- This is the corrected <nav> section with all icons restored -->
<nav class="flex-grow">
    <ul class="space-y-2">
        <!-- Dashboard Link -->
        <li>
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 rounded-lg text-slate-700 dark:text-gray-300 transition-colors duration-200 {{ request()->routeIs('dashboard') ? 'bg-purple-600 text-white dark:text-white' : 'hover:bg-gray-200 dark:hover:bg-slate-800' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path></svg>
                <span class="ml-4 font-medium">Dashboard</span>
            </a>
        </li>
        <!-- Accounts Link -->
        <li>
            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 rounded-lg text-slate-700 dark:text-gray-300 transition-colors duration-200 {{ request()->routeIs('profile.edit') ? 'bg-purple-600 text-white dark:text-white' : 'hover:bg-gray-200 dark:hover:bg-slate-800' }}">
               <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span class="ml-4 font-medium">Accounts</span>
            </a>
        </li>
        <!-- About Us Link -->
        <li>
            <a href="{{ route('about') }}" class="flex items-center px-4 py-2.5 rounded-lg text-slate-700 dark:text-gray-300 transition-colors duration-200 {{ request()->routeIs('about') ? 'bg-purple-600 text-white dark:text-white' : 'hover:bg-gray-200 dark:hover:bg-slate-800' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="ml-4 font-medium">About Us</span>
            </a>
        </li>
    </ul>

    <hr class="my-6 border-gray-200 dark:border-slate-700" />

    <ul class="space-y-2">
        <!-- Dark Mode Toggle -->
        <li>
            <div class="flex items-center justify-between px-4 py-2.5 rounded-lg text-slate-700 dark:text-gray-300">
                <div class="flex items-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    <span class="ml-4 font-medium">Dark Mode</span>
                </div>
                <label for="dark-mode-toggle" class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" value="" id="dark-mode-toggle" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                </label>
            </div>
        </li>
    </ul>
</nav>
        </aside>
        <!-- ===== Sidebar End ===== -->

        <!-- ===== Content Area Start ===== -->
        <div class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden">
            <!-- ===== Header Start ===== -->
            <header class="sticky top-0 z-40 flex w-full bg-white/50 dark:bg-slate-900/50 backdrop-blur-lg drop-shadow-sm">
                 <div class="flex flex-grow items-center justify-between px-4 py-4 shadow-sm sm:px-6 lg:px-8">
                    <div>
                        {{-- Can add page titles here later --}}
                    </div>
                    <div class="relative">
                        <button class="flex items-center justify-center w-10 h-10 bg-blue-500 rounded-full text-white text-lg font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </button>
                    </div>
                 </div>
            </header>
            <!-- ===== Header End ===== -->

            <!-- ===== Main Content Start ===== -->
            <main>
                {{ $slot }}
            </main>
            <!-- ===== Main Content End ===== -->

             <!-- ===== Footer Start ===== -->
            <footer class="w-full bg-white dark:bg-slate-900 px-6 py-4 mt-auto">
                <div class="container mx-auto flex flex-col md:flex-row justify-between items-center text-sm text-gray-600 dark:text-gray-400">
                    <!-- The corrected footer line -->
                    <p>Copyright © {{ date('Y') }} Kort Jomnay</p>
                    <div class="mt-2 md:mt-0">
                        <a href="#" class="hover:text-blue-600">All Rights Reserved</a> | 
                        <a href="#" class="hover:text-blue-600">Terms and Conditions</a> | 
                        <a href="#" class="hover:text-blue-600">Privacy Policy</a>
                    </div>
                </div>
            </footer>
            <!-- ===== Footer End ===== -->
        </div>
        <!-- ===== Content Area End ===== -->
    </div>

    <!-- Dark Mode Toggle Handler Script -->
    <script>
        const darkModeToggle = document.getElementById('dark-mode-toggle');

        // Set initial state of the toggle
        if (localStorage.getItem('dark-mode') === 'true') {
            darkModeToggle.checked = true;
        }

        darkModeToggle.addEventListener('change', () => {
            if (darkModeToggle.checked) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('dark-mode', 'true');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('dark-mode', 'false');
            }
        });
    </script>
</body>
</html>