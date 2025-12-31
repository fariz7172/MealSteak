@forelse($orders as $order)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col relative group {{ $order->status === 'cooking' ? 'ring-2 ring-yellow-400' : ($order->status === 'ready' ? 'ring-2 ring-green-400' : '') }}">
        <!-- Header -->
        <div class="p-4 {{ $order->status === 'cooking' ? 'bg-yellow-50' : ($order->status === 'ready' ? 'bg-green-50' : 'bg-gray-50') }} border-b border-gray-100 flex justify-between items-start">
            <div>
                <h3 class="font-bold text-lg text-gray-800">Order #{{ $order->id }}</h3>
                <p class="text-sm text-gray-500 font-medium">{{ $order->customer_name ?? 'Guest' }}</p>
            </div>
            <div class="text-right">
                <span class="block text-xs font-bold uppercase tracking-wider px-2 py-1 rounded {{ $order->status === 'cooking' ? 'bg-yellow-200 text-yellow-800' : ($order->status === 'ready' ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-600') }}">
                    {{ ucfirst($order->status) }}
                </span>
                <span class="text-xs text-gray-400 mt-1 block">{{ $order->created_at->diffForHumans(null, true, true) }}</span>
            </div>
        </div>

        <!-- Items -->
        <div class="p-4 flex-1 overflow-y-auto max-h-[300px]">
            <ul class="space-y-3">
                @foreach($order->items as $item)
                    <li class="flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <span class="flex items-center justify-center w-6 h-6 bg-brand-maroon/10 text-brand-maroon font-bold rounded text-sm">
                                {{ $item->quantity }}x
                            </span>
                            <span class="font-medium text-gray-700">{{ $item->product->name }}</span>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Actions -->
        <div class="p-4 bg-gray-50/50 border-t border-gray-100 mt-auto grid grid-cols-2 gap-2">
            @if($order->status === 'pending')
                <button onclick="updateOrderStatus({{ $order->id }}, 'cooking')" class="col-span-2 w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 rounded-xl shadow-md transition-all">
                    Start Cooking
                </button>
            @elseif($order->status === 'cooking')
                <button onclick="updateOrderStatus({{ $order->id }}, 'ready')" class="col-span-2 w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl shadow-md transition-all">
                    Mark Ready
                </button>
            @elseif($order->status === 'ready')
                <button onclick="updateOrderStatus({{ $order->id }}, 'completed')" class="col-span-2 w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 rounded-xl shadow-md transition-all">
                    Serve (Complete)
                </button>
            @endif
        </div>
    </div>
@empty
    <div class="col-span-full flex flex-col items-center justify-center h-64 text-gray-400 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
        <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <p class="font-medium text-lg">No active orders</p>
        <p class="text-sm">New orders will appear here automatically</p>
    </div>
@endforelse
