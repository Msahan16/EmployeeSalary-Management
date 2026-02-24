<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SalaryPro Admin' }}</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#1e40af", // Blue 800
                        "accent": "#3b82f6",  // Blue 500
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"],
                    },
                },
            },
        }
    </script>
    
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        
        * {
            @apply transition-colors duration-200;
        }
        
        body {
            @apply bg-slate-50 dark:bg-slate-950 font-display;
        }
        
        .sidebar-transition {
            transition: all 0.3s ease;
        }
        
        #sidebar::-webkit-scrollbar {
            display: none;
        }
        #sidebar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        main::-webkit-scrollbar {
            display: none;
        }
        main {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .content-overlay {
            @apply bg-white/95 backdrop-blur-md dark:bg-slate-900/95;
        }
    </style>
    
    @livewireStyles
</head>
<body class="antialiased" x-data="{ mobileSidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div id="sidebar" 
             class="sidebar-transition fixed lg:relative inset-y-0 left-0 z-40 w-64 h-screen lg:h-auto bg-gradient-to-b from-blue-700 to-blue-900 dark:from-slate-900 dark:to-slate-950 shadow-2xl overflow-y-auto no-print print-hide"
             :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            
            <!-- Logo Section -->
            <div class="px-6 py-8 border-b border-blue-600/50">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white rounded-lg">
                        <span class="material-symbols-outlined text-blue-700 font-bold">payments</span>
                    </div>
                    <div>
                        <h1 class="text-white font-black text-xl tracking-tight leading-none">SalaryPro</h1>
                        <p class="text-blue-200 text-[10px] uppercase font-bold tracking-widest mt-1">Management</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="px-4 py-8 space-y-1">
                <a href="/" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white hover:bg-white/10 transition-all {{ request()->is('/') ? 'bg-white/20 shadow-inner' : '' }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="font-semibold">Dashboard</span>
                </a>
                
                <a href="/employees" class="flex items-center gap-3 px-4 py-3 rounded-xl text-blue-100 hover:bg-white/10 hover:text-white transition-all {{ request()->is('employees') ? 'bg-white/20 text-white shadow-inner' : '' }}">
                    <span class="material-symbols-outlined">badge</span>
                    <span class="font-semibold">Employees</span>
                </a>
                
                <a href="/daily-records" class="flex items-center gap-3 px-4 py-3 rounded-xl text-blue-100 hover:bg-white/10 hover:text-white transition-all {{ request()->is('daily-records') ? 'bg-white/20 text-white shadow-inner' : '' }}">
                    <span class="material-symbols-outlined">today</span>
                    <span class="font-semibold">Attendance</span>
                </a>
                
                <a href="/salary-calculator" class="flex items-center gap-3 px-4 py-3 rounded-xl text-blue-100 hover:bg-white/10 hover:text-white transition-all {{ request()->is('salary-calculator') ? 'bg-white/20 text-white shadow-inner' : '' }}">
                    <span class="material-symbols-outlined">calculate</span>
                    <span class="font-semibold">Calculator</span>
                </a>
            </nav>

            <!-- Bottom Section -->
            <div class="absolute bottom-0 w-full p-4 space-y-2">
                <button onclick="toggleDarkMode()" class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-blue-100 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined" id="theme-icon">dark_mode</span>
                        <span class="font-semibold">Dark Mode</span>
                    </div>
                </button>
            </div>
        </div>

        <!-- Overlay for Mobile -->
        <div x-show="mobileSidebarOpen" 
             @click="mobileSidebarOpen = false"
             class="fixed inset-0 bg-black/50 z-30 lg:hidden no-print print-hide"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"></div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden bg-slate-50 dark:bg-slate-950">
            <!-- Header bar -->
            <header class="bg-white dark:bg-slate-900 border-b dark:border-slate-800 h-16 flex items-center justify-between px-4 lg:px-8 no-print print-hide">
                <div class="flex items-center gap-4">
                    <button @click="mobileSidebarOpen = true" class="lg:hidden p-2 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <h2 class="font-bold text-slate-800 dark:text-white text-lg hidden sm:block">
                        {{ $title ?? 'Employee Salary System' }}
                    </h2>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="flex flex-col items-end">
                        <span class="text-sm font-bold text-slate-800 dark:text-white">Administrator</span>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Active System</span>
                    </div>
                    <div class="h-10 w-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center text-blue-600 dark:text-blue-300">
                        <span class="material-symbols-outlined">person</span>
                    </div>
                </div>
            </header>

            <!-- Main Content Container -->
            <main class="flex-1 overflow-auto p-4 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateThemeUI(isDark);
        }

        function updateThemeUI(isDark) {
            const icon = document.getElementById('theme-icon');
            if (icon) {
                icon.textContent = isDark ? 'light_mode' : 'dark_mode';
            }
        }

        // Initialize dark mode
        const initialDark = localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
        if (initialDark) {
            document.documentElement.classList.add('dark');
        }
        document.addEventListener('DOMContentLoaded', () => {
            updateThemeUI(initialDark);
        });

        // Livewire hook for success messages
        document.addEventListener('livewire:init', () => {
            Livewire.on('swal:success', (event) => {
                Swal.fire({
                    title: event.title || 'Success!',
                    text: event.text || 'Operation completed.',
                    icon: 'success',
                    confirmButtonColor: '#1e40af',
                });
            });
        });
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @livewireScripts
</body>
</html>
