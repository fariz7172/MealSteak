@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-10">
    <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Outlets</h1>
    <a href="{{ route('outlets.create') }}" class="group flex items-center gap-2 bg-brand-maroon hover:bg-red-900 text-white font-semibold py-3 px-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1">
        <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        New Outlet
    </a>
</div>

<div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <th class="py-5 px-6">Name</th>
                    <th class="py-5 px-6">Address</th>
                    <th class="py-5 px-6">Phone</th>
                    <th class="py-5 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y divide-gray-50">
                @forelse($outlets as $outlet)
                <tr class="hover:bg-brand-pastel/30 transition duration-150 group">
                    <td class="py-5 px-6 font-bold text-gray-800">{{ $outlet->name }}</td>
                    <td class="py-5 px-6 text-gray-600">{{ $outlet->address ?? '-' }}</td>
                    <td class="py-5 px-6 text-gray-600 font-mono text-sm">{{ $outlet->phone ?? '-' }}</td>
                    <td class="py-5 px-6 text-right">
                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('outlets.edit', $outlet) }}" class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>
                            <form action="{{ route('outlets.destroy', $outlet) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-12 text-center text-gray-400">No outlets found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-6 border-t border-gray-50 bg-gray-50/30">
        {{ $outlets->links() }}
    </div>
</div>
@endsection
