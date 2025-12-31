@extends('layouts.pos')

@section('content')
<div x-data="posSystem()" x-init="initSystem()" @open-outlet-modal.window="showOutletModal = true" class="flex-1 flex gap-6 overflow-hidden">
    
    <!-- Left Side: Catalog -->
    <div class="flex-1 flex flex-col h-full bg-white/60 backdrop-blur-sm rounded-3xl border border-white/50 shadow-xl overflow-hidden">
        
        <!-- Category Filter -->
        <div class="p-6 pb-2">
            <div class="flex gap-3 overflow-x-auto pb-4 scrollbar-hide">
                <button 
                    @click="filterCategory('all')"
                    :class="{'bg-brand-maroon text-white shadow-lg shadow-brand-maroon/30': selectedCategory === 'all', 'bg-white text-gray-500 hover:bg-gray-50 hover:text-gray-800 border border-gray-100': selectedCategory !== 'all'}"
                    class="px-6 py-3 rounded-2xl font-semibold whitespace-nowrap transition-all duration-300"
                >
                    All Items
                </button>
                <template x-for="category in categories" :key="category.id">
                    <button 
                        @click="filterCategory(category.id)"
                        :class="{'bg-brand-maroon text-white shadow-lg shadow-brand-maroon/30': selectedCategory === category.id, 'bg-white text-gray-500 hover:bg-gray-50 hover:text-gray-800 border border-gray-100': selectedCategory !== category.id}"
                        class="px-6 py-3 rounded-2xl font-semibold whitespace-nowrap transition-all duration-300"
                    >
                        <span x-text="category.name"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="flex-1 overflow-y-auto p-6 pt-2">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div 
                        @click="addToCart(product)"
                        class="bg-white rounded-3xl p-4 cursor-pointer hover:shadow-[0_20px_40px_-5px_rgba(0,0,0,0.1)] transition-all duration-300 group border border-gray-50/50 hover:-translate-y-1 relative"
                    >
                        <div class="aspect-square rounded-2xl overflow-hidden bg-brand-pastel mb-4 relative">
                            <template x-if="product.image">
                                <img :src="'/storage/' + product.image" :alt="product.name" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </template>
                            <template x-if="!product.image">
                                <div class="w-full h-full flex items-center justify-center text-brand-maroon/20">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            </template>
                            
                            <!-- Add Button Overlay -->
                            <div class="absolute bottom-2 right-2 w-10 h-10 bg-white rounded-full flex items-center justify-center text-brand-maroon opacity-0 group-hover:opacity-100 transition-all duration-300 shadow-lg font-bold text-xl translate-y-2 group-hover:translate-y-0">
                                +
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="font-bold text-gray-800 text-base leading-tight mb-1" x-text="product.name"></h3>
                            <p class="text-brand-maroon font-bold text-sm" x-text="formatPrice(product.price)"></p>
                        </div>
                    </div>
                </template>
            </div>
            
            <div x-show="filteredProducts.length === 0" class="flex flex-col items-center justify-center h-64 text-gray-400">
                <p class="font-medium">No products found in this category.</p>
            </div>
        </div>
    </div>

    <!-- Right Side: Cart -->
    <div class="w-96 flex flex-col bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-brand-maroon to-brand-yellow"></div>
        
        <!-- Customer Info -->
        <div class="p-6 border-b border-gray-50 bg-white">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 tracking-tight">Current Order</h2>
            <div class="relative">
                <input type="text" x-model="customerName" placeholder="Customer Name" class="w-full pl-10 pr-4 py-3 bg-gray-50 border-none rounded-xl text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-maroon/20 focus:bg-white transition-all text-sm font-medium">
                <svg class="w-5 h-5 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4">
            <template x-for="(item, index) in cart" :key="item.id">
                <div class="flex items-start gap-4 animate-fadeIn group">
                    <div class="w-12 h-12 bg-brand-pastel rounded-xl flex-shrink-0 overflow-hidden">
                        <template x-if="item.image">
                            <img :src="'/storage/' + item.image" class="w-full h-full object-cover">
                        </template>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="font-bold text-gray-800 text-sm leading-tight max-w-[120px]" x-text="item.name"></h4>
                            <span class="font-bold text-brand-maroon text-sm" x-text="formatPrice(item.price * item.quantity)"></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex items-center bg-gray-50 rounded-lg p-0.5 border border-gray-100">
                                <button @click="updateQuantity(index, -1)" class="w-6 h-6 rounded-md hover:bg-white hover:shadow-sm text-gray-500 flex items-center justify-center font-bold text-xs transition">-</button>
                                <span class="font-bold text-gray-800 w-6 text-center text-xs" x-text="item.quantity"></span>
                                <button @click="updateQuantity(index, 1)" class="w-6 h-6 rounded-md hover:bg-white hover:shadow-sm text-gray-800 flex items-center justify-center font-bold text-xs transition">+</button>
                            </div>
                            <button @click="removeFromCart(index)" class="text-xs text-red-400 hover:text-red-600 font-medium opacity-0 group-hover:opacity-100 transition">Remove</button>
                        </div>
                    </div>
                </div>
            </template>
            
            <div x-show="cart.length === 0" class="flex flex-col items-center justify-center h-full text-gray-300 space-y-4">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <p class="font-medium text-sm">Start adding items to cart</p>
            </div>
        </div>

        <!-- Checkout Area -->
        <div class="p-6 bg-gray-50/50 backdrop-blur-sm">
            <div class="space-y-3 mb-6">
                <div class="flex justify-between text-gray-500 text-sm">
                    <span>Subtotal</span>
                    <span class="font-medium text-gray-700" x-text="formatPrice(subtotal)"></span>
                </div>
                <div class="flex justify-between text-gray-500 text-sm">
                    <span>Tax (10%)</span>
                    <span class="font-medium text-gray-700" x-text="formatPrice(tax)"></span>
                </div>
                <div class="flex justify-between text-xl font-bold text-gray-800 pt-4 border-t border-gray-200">
                    <span>Total</span>
                    <span class="text-brand-maroon" x-text="formatPrice(total)"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <button 
                    @click="paymentMethod = 'cash'"
                    :class="{'bg-gray-800 text-white shadow-lg': paymentMethod === 'cash', 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50': paymentMethod !== 'cash'}"
                    class="py-3 rounded-xl font-bold text-sm transition-all duration-200"
                >
                    💵 Cash
                </button>
                <button 
                    @click="paymentMethod = 'qris'"
                    :class="{'bg-gray-800 text-white shadow-lg': paymentMethod === 'qris', 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50': paymentMethod !== 'qris'}"
                    class="py-3 rounded-xl font-bold text-sm transition-all duration-200"
                >
                    📱 QRIS
                </button>
            </div>

            <button 
                @click="submitOrder()"
                :disabled="cart.length === 0 || isLoading"
                class="w-full bg-brand-maroon hover:bg-red-900 disabled:bg-gray-300 disabled:cursor-not-allowed text-brand-yellow text-lg font-bold py-4 rounded-2xl shadow-xl shadow-brand-maroon/20 hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex justify-center items-center gap-2 group"
            >
                <span x-show="!isLoading">Checkout Now</span>
                <span x-show="!isLoading" class="group-hover:translate-x-1 transition-transform">→</span>
                <span x-show="isLoading" class="animate-spin h-5 w-5 border-2 border-brand-yellow rounded-full border-t-transparent"></span>
            </button>
        </div>
    </div>

    <!-- Elegant Outlet Selection Modal (Same logic, updated style) -->
    <div x-show="showOutletModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <div class="fixed inset-0 bg-brand-maroon/20 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <div class="inline-block bg-white rounded-3xl text-left overflow-hidden shadow-[0_35px_60px_-15px_rgba(0,0,0,0.3)] transform transition-all sm:max-w-lg sm:w-full border border-white/50">
                <div class="p-8 text-center">
                    <div class="w-16 h-16 bg-brand-pastel rounded-2xl flex items-center justify-center text-brand-maroon mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Select Outlet</h3>
                    <p class="text-gray-500 mb-8">Choose your current location to start selling.</p>
                    
                    <div class="space-y-3">
                        <template x-for="outlet in outlets" :key="outlet.id">
                            <button 
                                @click="selectOutlet(outlet)"
                                class="w-full text-left px-6 py-4 border border-gray-100 bg-gray-50 rounded-2xl hover:bg-brand-pastel hover:border-brand-maroon/30 hover:shadow-lg transition-all duration-200 group flex justify-between items-center"
                            >
                                <div>
                                    <span class="block font-bold text-gray-800 group-hover:text-brand-maroon text-lg" x-text="outlet.name"></span>
                                    <span class="text-sm text-gray-500" x-text="outlet.address"></span>
                                </div>
                                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-300 group-hover:text-brand-maroon group-hover:bg-white/80 transition shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Existing script logic...
    function posSystem() {
        return {
            categories: @json($categories),
            outlets: @json($outlets),
            products: [], 
            filteredProducts: [],
            cart: [],
            selectedCategory: 'all',
            selectedOutlet: null,
            showOutletModal: true,
            customerName: '',
            paymentMethod: 'cash',
            isLoading: false,

            initSystem() {
                this.products = this.categories.flatMap(cat => cat.products);
                this.filterCategory('all');
                
                const savedOutlet = localStorage.getItem('pos_outlet');
                const skipSelection = @json($skipOutletSelection ?? false);
                const assignedOutlets = @json($outlets);

                if (skipSelection && assignedOutlets.length > 0) {
                    // Force assigned outlet
                    this.selectedOutlet = assignedOutlets[0];
                    localStorage.setItem('pos_outlet', JSON.stringify(this.selectedOutlet));
                    this.showOutletModal = false;
                } else if (savedOutlet) {
                    this.selectedOutlet = JSON.parse(savedOutlet);
                    this.showOutletModal = false;
                }
            },

            selectOutlet(outlet) {
                this.selectedOutlet = outlet;
                localStorage.setItem('pos_outlet', JSON.stringify(outlet));
                this.showOutletModal = false;
                
                // Reload page with new outlet_id
                const url = new URL(window.location.href);
                url.searchParams.set('outlet_id', outlet.id);
                window.location.href = url.toString();
            },

            filterCategory(id) {
                this.selectedCategory = id;
                if (id === 'all') {
                    this.filteredProducts = this.products;
                } else {
                    const cat = this.categories.find(c => c.id === id);
                    this.filteredProducts = cat ? cat.products : [];
                }
            },

            addToCart(product) {
                const existingItem = this.cart.find(item => item.id === product.id);
                if (existingItem) {
                    existingItem.quantity++;
                } else {
                    this.cart.push({
                        ...product,
                        quantity: 1
                    });
                }
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
            },

            updateQuantity(index, change) {
                if (this.cart[index].quantity + change > 0) {
                    this.cart[index].quantity += change;
                } else {
                    this.removeFromCart(index);
                }
            },

            get subtotal() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            },

            get tax() {
                return this.subtotal * 0.1;
            },

            get total() {
                return this.subtotal + this.tax;
            },

            formatPrice(value) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
            },

            submitOrder() {
                if(!this.selectedOutlet) {
                    alert('Please select an outlet first!');
                    this.showOutletModal = true;
                    return;
                }

                this.isLoading = true;

                fetch('{{ route('pos.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        outlet_id: this.selectedOutlet.id,
                        cart: this.cart,
                        customer_name: this.customerName,
                        total_amount: this.total,
                        tax: this.tax,
                        payment_method: this.paymentMethod
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert('Order #' + data.order_id + ' completed!');
                        this.cart = [];
                        this.customerName = '';
                        this.paymentMethod = 'cash';
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Something went wrong.');
                })
                .finally(() => {
                    this.isLoading = false;
                });
            }
        }
    }
</script>
@endsection
