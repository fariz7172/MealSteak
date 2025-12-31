<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealSteak - Premium Steak Restaurant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --brand-pastel: #FFF7ED;
            --brand-maroon: #881337;
            --brand-yellow: #F59E0B;
            --brand-gold: #FBBF24;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .font-display {
            font-family: 'Playfair Display', serif;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, rgba(136, 19, 55, 0.75) 0%, rgba(136, 19, 55, 0.55) 50%, rgba(0, 0, 0, 0.4) 100%);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, var(--brand-yellow) 0%, var(--brand-gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.1);
        }
        
        .glass-dark {
            background: rgba(136, 19, 55, 0.9);
            backdrop-filter: blur(10px);
        }
        
        .hover-lift {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .animate-fade-in {
            animation: fadeIn 1s ease-out forwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Swiper Styles */
        .swiper-pagination-bullet {
            background: white !important;
            opacity: 0.5;
        }
        
        .swiper-pagination-bullet-active {
            background: var(--brand-yellow) !important;
            opacity: 1;
        }
        
        .swiper-button-next, .swiper-button-prev {
            color: white !important;
            background: rgba(136, 19, 55, 0.8);
            width: 50px !important;
            height: 50px !important;
            border-radius: 50%;
        }
        
        .swiper-button-next::after, .swiper-button-prev::after {
            font-size: 20px !important;
            font-weight: bold;
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--brand-maroon), var(--brand-yellow));
            margin: 16px auto 0;
            border-radius: 2px;
        }
        
        .menu-card-image {
            transition: transform 0.5s ease;
        }
        
        .menu-card:hover .menu-card-image {
            transform: scale(1.1);
        }
        
        /* Navbar transparent state */
        #navbar.navbar-transparent {
            background: transparent;
        }
        
        #navbar.navbar-transparent .nav-logo-text,
        #navbar.navbar-transparent .nav-link,
        #navbar.navbar-transparent .nav-login {
            color: white;
            text-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        
        #navbar.navbar-transparent .nav-logo {
            background: rgba(255, 255, 255, 0.95);
        }
        
        #navbar.navbar-transparent .nav-logo span {
            color: var(--brand-maroon);
        }
        
        #navbar.navbar-scrolled {
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        #navbar.navbar-scrolled .nav-logo-text,
        #navbar.navbar-scrolled .nav-link,
        #navbar.navbar-scrolled .nav-login {
            color: var(--brand-maroon);
        }
        
        #navbar.navbar-scrolled .nav-logo {
            background: var(--brand-maroon);
        }
        
        #navbar.navbar-scrolled .nav-logo span {
            color: var(--brand-yellow);
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--brand-pastel);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--brand-maroon);
            border-radius: 4px;
        }
        
        /* Responsive grid centering */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            justify-items: center;
            gap: 2rem;
        }
        
        .outlets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            justify-items: center;
            gap: 2rem;
        }
        
        .products-grid > div,
        .outlets-grid > div {
            width: 100%;
            max-width: 350px;
        }
        
        @media (min-width: 1024px) {
            .products-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            .outlets-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .products-grid > div,
            .outlets-grid > div {
                max-width: none;
            }
        }
        
        /* Mobile responsiveness */
        @media (max-width: 640px) {
            .hero-title {
                font-size: 2.5rem !important;
                line-height: 1.1;
            }
            
            .nav-order-btn {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
        }
    </style>
</head>
<body class="bg-brand-pastel">
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 navbar-transparent" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3">
                    <div class="nav-logo w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-300">
                        <span class="text-2xl font-bold font-display transition-all duration-300">M</span>
                    </div>
                    <span class="nav-logo-text text-2xl font-bold font-display transition-all duration-300">MealSteak</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#home" class="nav-link font-medium transition-all duration-300 hover:text-brand-yellow">Home</a>
                    <a href="#menu" class="nav-link font-medium transition-all duration-300 hover:text-brand-yellow">Menu</a>
                    <a href="#outlets" class="nav-link font-medium transition-all duration-300 hover:text-brand-yellow">Outlets</a>
                    <a href="#about" class="nav-link font-medium transition-all duration-300 hover:text-brand-yellow">About</a>
                </div>
                
                <!-- CTA Button -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="nav-login hidden sm:block font-semibold transition-all duration-300 hover:text-brand-yellow">Login</a>
                    <a href="{{ route('pos.index') }}" class="nav-order-btn bg-brand-maroon text-brand-yellow px-6 py-3 rounded-xl font-semibold hover:bg-red-900 transition shadow-lg shadow-brand-maroon/20">
                        Order Now
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden p-2 nav-link" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white shadow-xl border-t border-gray-100">
            <div class="px-4 py-4 space-y-3">
                <a href="#home" class="block text-brand-maroon hover:text-brand-yellow font-medium py-2">Home</a>
                <a href="#menu" class="block text-brand-maroon hover:text-brand-yellow font-medium py-2">Menu</a>
                <a href="#outlets" class="block text-brand-maroon hover:text-brand-yellow font-medium py-2">Outlets</a>
                <a href="#about" class="block text-brand-maroon hover:text-brand-yellow font-medium py-2">About</a>
                <a href="{{ route('login') }}" class="block text-brand-maroon hover:text-brand-yellow font-medium py-2">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1600891964092-4316c288032e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                 alt="Steak Background" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-1/4 right-10 w-32 h-32 bg-brand-yellow/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 left-10 w-40 h-40 bg-brand-gold/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
        
        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
            <div class="max-w-3xl">
                <span class="inline-block px-4 py-2 bg-brand-yellow/20 text-brand-yellow rounded-full text-sm font-semibold mb-6 animate-fade-in backdrop-blur-sm border border-brand-yellow/30">
                    🥩 Premium Quality Steak
                </span>
                
                <h1 class="hero-title text-5xl md:text-7xl font-bold text-white mb-6 font-display animate-fade-in" style="animation-delay: 0.2s;">
                    Experience the
                    <span class="text-gradient block mt-2">Perfect Steak</span>
                </h1>
                
                <p class="text-lg md:text-xl text-white/90 mb-10 max-w-xl animate-fade-in leading-relaxed" style="animation-delay: 0.4s;">
                    Nikmati kelezatan steak premium dengan cita rasa autentik yang tak terlupakan. 
                    Dipanggang sempurna untuk kepuasan Anda.
                </p>
                
                <div class="flex flex-wrap gap-4 animate-fade-in" style="animation-delay: 0.6s;">
                    <a href="{{ route('pos.index') }}" class="bg-brand-yellow text-brand-maroon px-8 py-4 rounded-xl font-bold text-lg hover:bg-brand-gold transition shadow-xl shadow-brand-yellow/30 flex items-center gap-2">
                        <span>Order Sekarang</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#menu" class="bg-white/20 backdrop-blur text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/30 transition border border-white/40">
                        Lihat Menu
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="flex flex-wrap gap-8 mt-16 animate-fade-in" style="animation-delay: 0.8s;">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-brand-yellow font-display">{{ count($outlets) }}+</div>
                        <div class="text-white/80 text-sm mt-1">Outlets</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-brand-yellow font-display">{{ count($featuredProducts) }}+</div>
                        <div class="text-white/80 text-sm mt-1">Menu Items</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-brand-yellow font-display">5.0</div>
                        <div class="text-white/80 text-sm mt-1">Rating</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <a href="#carousel" class="text-white/70 hover:text-brand-yellow transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </a>
        </div>
    </section>

    <!-- Carousel Section -->
    <section id="carousel" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 margin-top-20">
                <h2 class="text-3xl md:text-5xl font-bold text-brand-maroon font-display section-title">
                    Hidangan Spesial Kami
                </h2>
                <p class="text-gray-600 mt-6 max-w-2xl mx-auto text-lg">
                    Temukan koleksi hidangan steak premium kami yang dipanggang sempurna
                </p>
            </div>
            
            <!-- Swiper Carousel -->
            <div class="swiper heroSwiper rounded-3xl overflow-hidden shadow-2xl">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="relative h-[300px] md:h-[450px]">
                            <img src="https://images.unsplash.com/photo-1558030006-450675393462?ixlib=rb-4.0.3&auto=format&fit=crop&w=2031&q=80" 
                                 alt="Ribeye Steak" 
                                 class="w-full h-full object-cover object-center"
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 right-8">
                                <span class="inline-block px-3 py-1 bg-brand-yellow text-brand-maroon rounded-full text-sm font-bold mb-3">Best Seller</span>
                                <h3 class="text-2xl md:text-3xl font-bold text-white font-display mb-2">Ribeye Steak Premium</h3>
                                <p class="text-white/80">Dipanggang sempurna dengan herb butter</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="relative h-[300px] md:h-[450px]">
                            <img src="https://images.unsplash.com/photo-1588168333986-5078d3ae3976?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                                 alt="Tenderloin Steak" 
                                 class="w-full h-full object-cover object-center"
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 right-8">
                                <span class="inline-block px-3 py-1 bg-brand-yellow text-brand-maroon rounded-full text-sm font-bold mb-3">Chef's Choice</span>
                                <h3 class="text-2xl md:text-3xl font-bold text-white font-display mb-2">Tenderloin Special</h3>
                                <p class="text-white/80">Potongan lembut dengan saus mushroom</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="relative h-[300px] md:h-[450px]">
                            <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                                 alt="T-Bone Steak" 
                                 class="w-full h-full object-cover object-center"
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 right-8">
                                <span class="inline-block px-3 py-1 bg-brand-yellow text-brand-maroon rounded-full text-sm font-bold mb-3">Classic</span>
                                <h3 class="text-2xl md:text-3xl font-bold text-white font-display mb-2">T-Bone Classic</h3>
                                <p class="text-white/80">Kombinasi strip dan tenderloin</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="relative h-[300px] md:h-[450px]">
                            <img src="https://images.unsplash.com/photo-1432139555190-58524dae6a55?ixlib=rb-4.0.3&auto=format&fit=crop&w=2076&q=80" 
                                 alt="Wagyu Steak" 
                                 class="w-full h-full object-cover object-center"
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 right-8">
                                <span class="inline-block px-3 py-1 bg-brand-yellow text-brand-maroon rounded-full text-sm font-bold mb-3">Premium</span>
                                <h3 class="text-2xl md:text-3xl font-bold text-white font-display mb-2">Premium Wagyu</h3>
                                <p class="text-white/80">Marbling terbaik untuk kelezatan maksimal</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-20 bg-brand-pastel">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-5xl font-bold text-brand-maroon font-display section-title">
                    Menu Favorit
                </h2>
                <p class="text-gray-600 mt-6 max-w-2xl mx-auto text-lg">
                    Pilihan menu terbaik kami yang paling disukai pelanggan
                </p>
            </div>
            
            <!-- Category Tabs -->
            <div class="flex flex-wrap justify-center gap-3 mb-12">
                <button class="category-tab active px-6 py-3 rounded-xl font-semibold transition bg-brand-maroon text-brand-yellow shadow-lg" data-category="all">
                    Semua
                </button>
                @foreach($categories as $category)
                <button class="category-tab px-6 py-3 rounded-xl font-semibold transition bg-white text-gray-600 hover:bg-brand-maroon hover:text-brand-yellow shadow-md" data-category="{{ $category->id }}">
                    {{ $category->name }}
                </button>
                @endforeach
            </div>
            
            <!-- Products Grid - Centered -->
            <div class="products-grid">
                @forelse($featuredProducts as $product)
                <div class="menu-card glass-card rounded-3xl overflow-hidden hover-lift group" data-category="{{ $product->category_id }}">
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="menu-card-image w-full h-full object-cover object-center">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-pastel to-brand-yellow/20">
                            <svg class="w-16 h-16 text-brand-maroon/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        @endif
                        <div class="absolute top-4 right-4">
                            <span class="bg-brand-yellow text-brand-maroon px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                                Popular
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-gray-800 mb-2 group-hover:text-brand-maroon transition line-clamp-1">{{ $product->name }}</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $product->description ?? 'Hidangan lezat untuk Anda' }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xl font-bold text-brand-maroon">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('pos.index') }}" class="w-11 h-11 bg-brand-maroon text-brand-yellow rounded-xl flex items-center justify-center hover:bg-red-900 transition shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-lg">Belum ada produk tersedia</p>
                </div>
                @endforelse
            </div>
            
            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="{{ route('pos.index') }}" class="inline-flex items-center gap-2 bg-brand-maroon text-brand-yellow px-8 py-4 rounded-xl font-bold text-lg hover:bg-red-900 transition shadow-xl shadow-brand-maroon/20">
                    <span>Lihat Semua Menu</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Outlets Section -->
    <section id="outlets" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-5xl font-bold text-brand-maroon font-display section-title">
                    Cabang Kami
                </h2>
                <p class="text-gray-600 mt-6 max-w-2xl mx-auto text-lg">
                    Kunjungi outlet MealSteak terdekat dan nikmati pengalaman kuliner terbaik
                </p>
            </div>
            
            <!-- Outlets Grid - Centered -->
            <div class="outlets-grid">
                @forelse($outlets as $outlet)
                <div class="glass-card rounded-3xl p-8 hover-lift group">
                    <div class="w-16 h-16 bg-brand-pastel rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand-maroon transition">
                        <svg class="w-8 h-8 text-brand-maroon group-hover:text-brand-yellow transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-brand-maroon font-display mb-4">{{ $outlet->name }}</h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex items-start gap-3 text-gray-600">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0 text-brand-maroon/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            <span>{{ $outlet->address ?? 'Alamat belum tersedia' }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 flex-shrink-0 text-brand-maroon/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>{{ $outlet->phone ?? 'Telepon belum tersedia' }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 flex-shrink-0 text-brand-maroon/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>10:00 - 22:00 WIB</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('pos.index') }}" class="inline-flex items-center gap-2 text-brand-maroon font-semibold hover:text-brand-yellow transition group-hover:translate-x-2">
                        <span>Order dari cabang ini</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada outlet tersedia</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- About / Why Choose Us Section -->
    <section id="about" class="py-20 bg-brand-maroon relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-brand-yellow/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-brand-gold/10 rounded-full blur-3xl"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold text-white font-display">
                    Mengapa Memilih <span class="text-gradient">MealSteak</span>?
                </h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6 rounded-2xl hover:bg-white/5 transition">
                    <div class="w-20 h-20 bg-brand-yellow/20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Premium Quality</h3>
                    <p class="text-white/70 text-base">Daging sapi pilihan berkualitas tinggi dari peternakan terbaik</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl hover:bg-white/5 transition">
                    <div class="w-20 h-20 bg-brand-yellow/20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Expert Grilling</h3>
                    <p class="text-white/70 text-base">Chef berpengalaman dengan teknik memanggang sempurna</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl hover:bg-white/5 transition">
                    <div class="w-20 h-20 bg-brand-yellow/20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Fast Service</h3>
                    <p class="text-white/70 text-base">Pelayanan cepat tanpa mengorbankan kualitas</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl hover:bg-white/5 transition">
                    <div class="w-20 h-20 bg-brand-yellow/20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Customer Love</h3>
                    <p class="text-white/70 text-base">Kepuasan pelanggan adalah prioritas utama kami</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-brand-pastel">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-5xl font-bold text-brand-maroon font-display mb-6">
                Siap Menikmati Steak Terbaik?
            </h2>
            <p class="text-lg md:text-xl text-gray-600 mb-10">
                Pesan sekarang dan rasakan kelezatan steak premium kami
            </p>
            <a href="{{ route('pos.index') }}" class="inline-flex items-center gap-3 bg-brand-maroon text-brand-yellow px-10 py-5 rounded-2xl font-bold text-xl hover:bg-red-900 transition shadow-2xl shadow-brand-maroon/30">
                <span>Order Sekarang</span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-brand-maroon text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Brand -->
                <div class="sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-brand-yellow rounded-xl flex items-center justify-center">
                            <span class="text-brand-maroon text-2xl font-bold font-display">M</span>
                        </div>
                        <span class="text-2xl font-bold font-display">MealSteak</span>
                    </div>
                    <p class="text-white/70 mb-6">
                        Premium steak restaurant dengan cita rasa autentik dan kualitas terbaik.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-brand-yellow hover:text-brand-maroon transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-brand-yellow hover:text-brand-maroon transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-brand-yellow hover:text-brand-maroon transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-6">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-white/70 hover:text-brand-yellow transition">Home</a></li>
                        <li><a href="#menu" class="text-white/70 hover:text-brand-yellow transition">Menu</a></li>
                        <li><a href="#outlets" class="text-white/70 hover:text-brand-yellow transition">Outlets</a></li>
                        <li><a href="#about" class="text-white/70 hover:text-brand-yellow transition">About</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-bold mb-6">Contact</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-white/70">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>info@mealsteak.com</span>
                        </li>
                        <li class="flex items-center gap-3 text-white/70">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>+62 812-3456-7890</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Hours -->
                <div>
                    <h3 class="text-lg font-bold mb-6">Jam Operasional</h3>
                    <ul class="space-y-3 text-white/70">
                        <li class="flex justify-between gap-4">
                            <span>Senin - Jumat</span>
                            <span class="font-semibold">10:00 - 22:00</span>
                        </li>
                        <li class="flex justify-between gap-4">
                            <span>Sabtu - Minggu</span>
                            <span class="font-semibold">09:00 - 23:00</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-white/20 mt-12 pt-8 text-center text-white/50">
                <p>&copy; {{ date('Y') }} MealSteak. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper with slide effect for better visibility
        const heroSwiper = new Swiper('.heroSwiper', {
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            effect: 'slide',
            speed: 800,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });

        // Navbar scroll effect with transparency
        const navbar = document.getElementById('navbar');
        function updateNavbar() {
            if (window.scrollY > 50) {
                navbar.classList.remove('navbar-transparent');
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.add('navbar-transparent');
                navbar.classList.remove('navbar-scrolled');
            }
        }
        
        // Initial call
        updateNavbar();
        window.addEventListener('scroll', updateNavbar);

        // Mobile menu toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Category filter
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Update active tab
                document.querySelectorAll('.category-tab').forEach(t => {
                    t.classList.remove('bg-brand-maroon', 'text-brand-yellow', 'shadow-lg');
                    t.classList.add('bg-white', 'text-gray-600', 'shadow-md');
                });
                this.classList.remove('bg-white', 'text-gray-600', 'shadow-md');
                this.classList.add('bg-brand-maroon', 'text-brand-yellow', 'shadow-lg');
                
                // Filter cards
                const category = this.dataset.category;
                document.querySelectorAll('.menu-card').forEach(card => {
                    if (category === 'all' || card.dataset.category === category) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    document.getElementById('mobileMenu').classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
