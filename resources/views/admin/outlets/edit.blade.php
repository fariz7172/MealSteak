@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('outlets.index') }}" class="text-brand-maroon hover:underline">&larr; Back to Outlets</a>
    <h1 class="text-3xl font-bold text-brand-maroon mt-2">Edit Outlet</h1>
</div>

<div class="bg-white rounded shadow p-6 max-w-2xl">
    <form action="{{ route('outlets.update', $outlet) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                Outlet Name <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ old('name', $outlet->name) }}" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
            @error('name')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="address">
                Address
            </label>
            <textarea name="address" id="address" rows="3"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">{{ old('address', $outlet->address) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">
                Phone Number
            </label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $outlet->phone) }}"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="bg-brand-maroon hover:bg-red-900 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150">
                Update Outlet
            </button>
        </div>
    </form>
</div>
@endsection
