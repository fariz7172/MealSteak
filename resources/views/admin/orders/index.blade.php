@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-10">
    <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Orders</h1>
    
    <form action="{{ route('orders.index') }}" method="GET" class="flex items-center gap-2">
        <label for="outlet_id" class="text-sm font-medium text-gray-600">Filter by:</label>
        <select name="outlet_id" id="outlet_id" onchange="this.form.submit()" 
            class="bg-white border border-gray-200 text-gray-700 text-sm rounded-xl focus:ring-brand-maroon focus:border-brand-maroon block w-48 p-2.5 shadow-sm">
            <option value="">All Outlets</option>
            @foreach($outlets as $outlet)
                <option value="{{ $outlet->id }}" {{ request('outlet_id') == $outlet->id ? 'selected' : '' }}>
                    {{ $outlet->name }}
                </option>
            @endforeach
        </select>
    </form>
</div>

<div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <th class="py-5 px-6">Order ID</th>
                    <th class="py-5 px-6">Date</th>
                    <th class="py-5 px-6">Outlet</th>
                    <th class="py-5 px-6">Customer</th>
                    <th class="py-5 px-6">Total</th>
                    <th class="py-5 px-6">Status</th>
                    <th class="py-5 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y divide-gray-50">
                @forelse($orders as $order)
                <tr class="hover:bg-brand-pastel/30 transition duration-150 group">
                    <td class="py-5 px-6 font-bold text-gray-800">#{{ $order->id }}</td>
                    <td class="py-5 px-6 text-gray-600">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td class="py-5 px-6 font-medium">{{ $order->outlet->name ?? '-' }}</td>
                    <td class="py-5 px-6">{{ $order->customer_name ?? 'Guest' }}</td>
                    <td class="py-5 px-6 font-bold text-brand-maroon">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="py-5 px-6">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wide 
                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : 
                               ($order->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $order->status === 'completed' ? 'bg-green-500' : ($order->status === 'cancelled' ? 'bg-red-500' : 'bg-yellow-500') }}"></span>
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="py-5 px-6 text-right">
                        <a href="{{ route('orders.show', $order) }}" class="text-sm font-bold text-brand-maroon hover:text-red-900 bg-brand-pastel/50 hover:bg-brand-pastel px-4 py-2 rounded-xl transition-all">
                            View Details
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-12 text-center text-gray-400">No orders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-6 border-t border-gray-50 bg-gray-50/30">
        {{ $orders->links() }}
    </div>
</div>
@endsection
