<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MealSteak') }} - Admin</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="font-sans antialiased bg-brand-pastel text-gray-800 selection:bg-brand-maroon selection:text-white">
    <div class="min-h-screen flex flex-col md:flex-row gap-6 p-4 md:p-6 transition-all duration-300">
        
        <!-- Modern Floating Sidebar -->
        <aside class="w-full md:w-72 bg-brand-maroon text-white rounded-3xl shadow-2xl flex-shrink-0 flex flex-col justify-between overflow-hidden relative">
            <!-- Decorative Circle -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-brand-yellow opacity-10 rounded-full blur-2xl"></div>
            <div class="absolute bottom-10 -left-10 w-40 h-40 bg-brand-gold opacity-10 rounded-full blur-3xl"></div>

            <div class="p-8 relative z-10">
                <div class="flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 bg-brand-yellow rounded-xl flex items-center justify-center shadow-lg text-brand-maroon font-bold text-xl">
                        M
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-wide">MealSteak</h1>
                        <p class="text-xs text-white/60 tracking-widest uppercase">Premium POS</p>
                    </div>
                </div>

                <nav class="space-y-3">
                    <p class="px-4 text-xs font-semibold text-white/40 uppercase tracking-wider mb-2">Menu</p>
                    
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'bg-white/10 text-brand-yellow shadow-inner' : 'hover:bg-white/5 text-white/80 hover:text-white hover:translate-x-1' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    @if(auth()->user()->role !== 'kitchen')
                    <a href="{{ route('pos.index') }}" class="group flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('pos.index') ? 'bg-brand-yellow text-brand-maroon shadow-lg font-bold' : 'hover:bg-white/5 text-white/80 hover:text-brand-yellow hover:translate-x-1' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <span class="font-medium">Open POS</span>
                    </a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                    <p class="px-4 text-xs font-semibold text-white/40 uppercase tracking-wider mt-6 mb-2">Management</p>

                    <a href="{{ route('outlets.index') }}" class="group flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('outlets.*') ? 'bg-white/10 text-brand-yellow shadow-inner' : 'hover:bg-white/5 text-white/80 hover:text-white hover:translate-x-1' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <span class="font-medium">Outlets</span>
                    </a>

                    <a href="{{ route('users.index') }}" class="group flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('users.*') ? 'bg-white/10 text-brand-yellow shadow-inner' : 'hover:bg-white/5 text-white/80 hover:text-white hover:translate-x-1' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="font-medium">Users & Access</span>
                    </a>

                    <!-- Category Management Accordion -->
                    <div x-data="{ open: {{ request()->routeIs('categories.*') || request()->routeIs('category-types.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="w-full group flex items-center justify-between px-4 py-3 rounded-2xl transition-all duration-300 hover:bg-white/5 text-white/80 hover:text-white">
                            <div class="flex items-center gap-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <span class="font-medium">Master Category</span>
                            </div>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="open" x-collapse class="pl-4 mt-1 space-y-1">
                            <a href="{{ route('categories.index') }}" class="group flex items-center gap-4 px-4 py-2 rounded-xl transition-all duration-300 {{ request()->routeIs('categories.*') ? 'bg-white/10 text-brand-yellow shadow-inner' : 'hover:bg-white/5 text-white/60 hover:text-white hover:translate-x-1' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('categories.*') ? 'bg-brand-yellow' : 'bg-white/30' }}"></span>
                                <span class="font-medium text-sm">List Categories</span>
                            </a>
                            <a href="{{ route('category-types.index') }}" class="group flex items-center gap-4 px-4 py-2 rounded-xl transition-all duration-300 {{ request()->routeIs('category-types.*') ? 'bg-white/10 text-brand-yellow shadow-inner' : 'hover:bg-white/5 text-white/60 hover:text-white hover:translate-x-1' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('category-types.*') ? 'bg-brand-yellow' : 'bg-white/30' }}"></span>
                                <span class="font-medium text-sm">Category Types</span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('products.index') }}" class="group flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('products.*') ? 'bg-white/10 text-brand-yellow shadow-inner' : 'hover:bg-white/5 text-white/80 hover:text-white hover:translate-x-1' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <span class="font-medium">Products</span>
                    </a>
                    @endif

                    @if(auth()->user()->role !== 'kitchen')
                    <a href="{{ route('orders.index') }}" class="group flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('orders.*') ? 'bg-white/10 text-brand-yellow shadow-inner' : 'hover:bg-white/5 text-white/80 hover:text-white hover:translate-x-1' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span class="font-medium">Orders</span>
                    </a>
                    @endif

                    <a href="{{ route('kitchen.index') }}" class="group flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-300 {{ request()->routeIs('kitchen.*') ? 'bg-white/10 text-brand-yellow shadow-inner' : 'hover:bg-white/5 text-white/80 hover:text-white hover:translate-x-1' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        <span class="font-medium">Kitchen Display</span>
                    </a>
                </nav>
            </div>

            <div class="p-8 relative z-10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 text-white/60 hover:text-white transition-colors text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col h-full overflow-hidden">
            <!-- Topbar (Mobile) -->
            <header class="bg-brand-maroon text-white md:hidden p-4 rounded-xl mb-4 flex justify-between items-center shadow-lg">
                <span class="font-bold text-brand-yellow">MealSteak</span>
                <button class="text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto pr-0 md:pr-2">
                @if(session('success'))
                    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-xl shadow-sm flex items-center justify-between" role="alert">
                        <span class="block sm:inline font-medium">{{ session('success') }}</span>
                        <button onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
