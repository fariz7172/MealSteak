@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('users.index') }}" class="text-brand-maroon hover:underline">&larr; Back to Users</a>
    <h1 class="text-3xl font-bold text-brand-maroon mt-2">Create New User</h1>
</div>

<div class="bg-white rounded shadow p-6 max-w-2xl" x-data="{ role: 'staff' }">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                Name <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                Email <span class="text-red-500">*</span>
            </label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                Password <span class="text-red-500">*</span>
            </label>
            <input type="password" name="password" id="password" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="password_confirmation">
                Confirm Password <span class="text-red-500">*</span>
            </label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="role">
                Role <span class="text-red-500">*</span>
            </label>
            <select name="role" id="role" x-model="role" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon @error('role') border-red-500 @enderror">
                <option value="staff">Staff (Cashier)</option>
                <option value="kitchen">Kitchen Staff (Chef)</option>
                <option value="admin">Administrator</option>
            </select>
            @error('role')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4" x-show="role === 'staff' || role === 'kitchen'" x-transition>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="outlet_id">
                Assigned Outlet <span class="text-red-500">*</span>
            </label>
            <select name="outlet_id" id="outlet_id"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon @error('outlet_id') border-red-500 @enderror">
                <option value="">Select Outlet</option>
                @foreach($outlets as $outlet)
                    <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                @endforeach
            </select>
            <p class="text-sm text-gray-500 mt-1">Cashiers/Chefs will be locked to this outlet on POS/KDS.</p>
            @error('outlet_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="bg-brand-maroon hover:bg-red-900 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150">
                Create User
            </button>
        </div>
    </form>
</div>
@endsection
