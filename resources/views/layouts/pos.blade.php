<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MealSteak') }} - POS</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Outfit', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="font-sans antialiased bg-brand-pastel text-gray-800 overflow-hidden selection:bg-brand-maroon selection:text-white">
    <div class="h-screen flex flex-col">
        <!-- Modern Header -->
        <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 px-8 py-4 flex justify-between items-center z-10 sticky top-0">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 group cursor-pointer hover:opacity-80 transition">
                    <div class="w-10 h-10 bg-brand-maroon rounded-xl flex items-center justify-center text-brand-yellow font-bold text-lg shadow-lg group-hover:shadow-brand-maroon/20 transition-all">
                        M
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800 tracking-tight">MealSteak</h1>
                        <p class="text-[0.65rem] text-brand-maroon uppercase tracking-[0.2em] font-bold">Point of Sale</p>
                    </div>
                </a>
                
                <div class="h-8 w-px bg-gray-200"></div>

                <div 
                    class="px-4 py-2 bg-brand-pastel rounded-full border border-orange-100 flex items-center gap-2 text-sm text-brand-maroon font-medium cursor-pointer hover:bg-orange-100 transition" 
                    id="current-outlet-display"
                    x-data
                    @click="$dispatch('open-outlet-modal')"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span x-text="JSON.parse(localStorage.getItem('pos_outlet'))?.name || 'Select Outlet'">Select Outlet</span>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <div class="text-right hidden md:block">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-0.5">Time</p>
                    <p class="text-lg font-bold text-gray-800 tabular-nums leading-none" x-data x-init="setInterval(() => $el.innerText = new Date().toLocaleTimeString('en-US', {hour12: false}), 1000)">{{ now()->format('H:i:s') }}</p>
                </div>
                
                <div class="text-right hidden md:block">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-0.5">Date</p>
                    <p class="text-sm font-semibold text-gray-700 leading-none">{{ now()->format('d M Y') }}</p>
                </div>

                <button onclick="window.location.reload()" class="p-3 bg-gray-100 hover:bg-gray-200 rounded-full text-gray-500 hover:text-brand-maroon transition-all duration-200" title="Refresh System">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </button>
            </div>
        </header>

        <!-- Main Content (Full Height) -->
        <main class="flex-1 flex overflow-hidden p-6 gap-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
