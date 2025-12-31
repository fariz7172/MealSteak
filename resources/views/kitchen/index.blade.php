@extends('layouts.admin')

@section('content')
<div x-data="kitchenSystem()" x-init="initSystem()" @update-order-status.window="updateStatus($event.detail.id, $event.detail.status)">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight flex items-center gap-2">
            <span class="bg-brand-maroon text-white p-2 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
            </span>
            Kitchen Display
            <span x-show="selectedOutlet" class="text-base font-normal text-gray-500 ml-2" x-text="'@ ' + selectedOutlet.name"></span>
        </h1>
        
        <div class="flex flex-wrap items-center gap-4">
            <!-- Tabs -->
            <div class="bg-gray-100 p-1 rounded-xl flex">
                <button @click="currentTab = 'active'" :class="{'bg-white shadow text-brand-maroon font-bold': currentTab === 'active', 'text-gray-500 hover:text-gray-700': currentTab !== 'active'}" class="px-4 py-2 rounded-lg text-sm transition-all duration-200">
                    Active Orders
                </button>
                <button @click="currentTab = 'history'" :class="{'bg-white shadow text-brand-maroon font-bold': currentTab === 'history', 'text-gray-500 hover:text-gray-700': currentTab !== 'history'}" class="px-4 py-2 rounded-lg text-sm transition-all duration-200">
                    History (Served)
                </button>
            </div>

            <button @click="showOutletModal = true" class="text-brand-maroon font-bold hover:underline text-sm" x-show="!skipSelection">
                Switch Outlet
            </button>
        </div>
    </div>

    <!-- Status Legend (Only for Active Tab) -->
    <div x-show="currentTab === 'active'" class="flex gap-2 text-sm font-bold mb-6">
        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-lg flex items-center gap-1">
            <span class="w-2 h-2 rounded-full bg-gray-500"></span> Pending
        </span>
        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg flex items-center gap-1">
            <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span> Cooking
        </span>
        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-lg flex items-center gap-1">
            <span class="w-2 h-2 rounded-full bg-green-500"></span> Ready
        </span>
    </div>

    <!-- Active Orders Grid -->
    <div x-show="currentTab === 'active'" id="orders-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @include('kitchen.orders_list', ['orders' => $orders])
    </div>

    <!-- History Grid -->
    <div x-show="currentTab === 'history'" id="history-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" style="display: none;">
        @include('kitchen.orders_list', ['orders' => $completedOrders])
    </div>

    <!-- Outlet Selection Modal (Reused Logic) -->
    <div x-show="showOutletModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <div class="fixed inset-0 bg-brand-maroon/20 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <div class="inline-block bg-white rounded-3xl text-left overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full border border-gray-100 p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-2 text-center">Select Kitchen</h3>
                <div class="space-y-3 mt-6">
                    <template x-for="outlet in outlets" :key="outlet.id">
                        <button @click="selectOutlet(outlet)" class="w-full text-left px-6 py-4 border border-gray-100 bg-gray-50 rounded-2xl hover:bg-brand-pastel hover:border-brand-maroon/30 hover:shadow-lg transition-all duration-200 font-bold text-gray-800">
                            <span x-text="outlet.name"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function kitchenSystem() {
        return {
            outlets: @json($outlets),
            skipSelection: @json($skipOutletSelection ?? false),
            selectedOutlet: null,
            showOutletModal: true,
            currentTab: 'active',

            initSystem() {
                const savedOutlet = localStorage.getItem('kitchen_outlet');
                
                if (this.skipSelection && this.outlets.length > 0) {
                    this.selectOutlet(this.outlets[0]);
                } else if (savedOutlet) {
                    this.selectedOutlet = JSON.parse(savedOutlet);
                    this.showOutletModal = false;
                    this.checkQueryParam();
                }

                // Polling every 10 seconds
                setInterval(() => {
                    this.refreshOrders();
                }, 10000);
            },

            selectOutlet(outlet) {
                this.selectedOutlet = outlet;
                localStorage.setItem('kitchen_outlet', JSON.stringify(outlet));
                this.showOutletModal = false;
                
                const url = new URL(window.location.href);
                if (url.searchParams.get('outlet_id') != outlet.id) {
                    url.searchParams.set('outlet_id', outlet.id);
                    window.location.href = url.toString();
                }
            },

            checkQueryParam() {
                const url = new URL(window.location.href);
                if (!url.searchParams.has('outlet_id') && this.selectedOutlet) {
                     url.searchParams.set('outlet_id', this.selectedOutlet.id);
                     window.location.href = url.toString();
                }
            },

            refreshOrders() {
                if (!this.selectedOutlet) return;
                
                // Fetch both active and history on poll
                fetch(`{{ route('kitchen.index') }}?outlet_id=${this.selectedOutlet.id}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(data => {
                    document.getElementById('orders-container').innerHTML = data.html;
                    document.getElementById('history-container').innerHTML = data.history_html;
                })
                .catch(err => console.error('Polling error:', err));
            },

            updateStatus(orderId, status) {
                // Optimistic UI update (optional, but good for feedback)
                // actually better to wait for server response to avoid sync issues in KDS

                fetch(`/admin/kitchen/order/${orderId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ status: status })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.refreshOrders();
                    } else {
                        alert('Failed to update status');
                    }
                })
                .catch(err => {
                    console.error('Update error:', err);
                    alert('Error updating status');
                });
            }
        }
    }
    
    // Global helper that dispatches event to Alpine
    function updateOrderStatus(id, status) {
        window.dispatchEvent(new CustomEvent('update-order-status', { 
            detail: { id: id, status: status } 
        }));
    }
</script>
@endsection
