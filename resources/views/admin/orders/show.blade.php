@extends('layouts.admin')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
    <div>
        <a href="{{ route('orders.index') }}" class="group inline-flex items-center text-sm font-medium text-gray-500 hover:text-brand-maroon mb-2 transition">
            <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Orders
        </a>
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight flex items-center gap-3">
            Order #{{ $order->id }}
            <span class="px-3 py-1 rounded-full text-sm font-bold uppercase tracking-wide {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : ($order->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                {{ $order->status }}
            </span>
        </h1>
        <p class="text-gray-500 mt-1">{{ $order->created_at->format('l, d F Y • H:i') }}</p>
    </div>
    
    <div class="bg-white p-2 pr-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
        <form action="{{ route('orders.update', $order) }}" method="POST" class="flex items-center gap-3">
            @csrf
            @method('PUT')
            <div class="flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-xl">
                <label for="status" class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status</label>
                <select name="status" id="status" class="bg-transparent border-none text-sm font-bold text-gray-700 focus:ring-0 cursor-pointer">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="bg-brand-maroon hover:bg-red-900 text-white text-sm font-bold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                Update Status
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Order Items -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 bg-gray-50/30">
                <h2 class="text-lg font-bold text-gray-800">Order Items</h2>
            </div>
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-4 px-6 font-semibold">Product</th>
                        <th class="py-4 px-6 text-right font-semibold">Price</th>
                        <th class="py-4 px-6 text-center font-semibold">Qty</th>
                        <th class="py-4 px-6 text-right font-semibold">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($order->items as $item)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <div class="font-bold text-gray-800">{{ $item->product->name }}</div>
                            <div class="text-xs text-gray-500">{{ ucfirst($item->product->category->name ?? '') }}</div>
                        </td>
                        <td class="py-4 px-6 text-right text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 text-center font-bold text-gray-800">{{ $item->quantity }}</td>
                        <td class="py-4 px-6 text-right font-bold text-gray-800">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50/30">
                    <tr>
                        <td colspan="3" class="py-4 px-6 text-right text-gray-500">Subtotal</td>
                        <td class="py-4 px-6 text-right font-bold text-gray-800">Rp {{ number_format($order->total_amount - $order->tax, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="py-2 px-6 text-right text-gray-500">Tax (10%)</td>
                        <td class="py-2 px-6 text-right font-bold text-gray-800">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="bg-brand-pastel/30">
                        <td colspan="3" class="py-6 px-6 text-right text-lg font-bold text-brand-maroon">Grand Total</td>
                        <td class="py-6 px-6 text-right text-2xl font-bold text-brand-maroon">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Order Details -->
    <div class="space-y-6">
        <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 pb-4 border-b border-gray-50">Customer Details</h2>
            
            <div class="space-y-6">
                <div>
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Customer Name</span>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-pastel flex items-center justify-center text-brand-maroon font-bold">
                            {{ substr($order->customer_name ?? 'G', 0, 1) }}
                        </div>
                        <span class="font-bold text-gray-800 text-lg">{{ $order->customer_name ?? 'Guest' }}</span>
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Outlet Location</span>
                    <div class="flex items-center gap-2 text-gray-700">
                        <svg class="w-5 h-5 text-brand-maroon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="font-medium">{{ $order->outlet->name ?? '-' }}</span>
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Payment Method</span>
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-50 border border-gray-100 font-bold text-gray-700">
                        @if(($order->payment_method ?? '') == 'qris')
                            <span>📱 QRIS</span>
                        @else
                            <span>💵 Cash</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
