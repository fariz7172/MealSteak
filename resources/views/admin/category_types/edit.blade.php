@extends('layouts.admin')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
    <div>
        <a href="{{ route('category-types.index') }}" class="group inline-flex items-center text-sm font-medium text-gray-500 hover:text-brand-maroon mb-2 transition">
            <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Types
        </a>
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Edit Category Type</h1>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 p-8 max-w-2xl mx-auto">
    <form action="{{ route('category-types.update', $categoryType) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2" for="name">
                Type Name <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ old('name', $categoryType->name) }}" required
                class="w-full bg-gray-50 border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-brand-maroon/20 focus:border-brand-maroon transition p-4 font-medium">
            @error('name')
                <p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="flex items-center justify-end mt-8 border-t border-gray-50 pt-6">
            <button type="submit" class="bg-brand-maroon hover:bg-red-900 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1">
                Update Type
            </button>
        </div>
    </form>
</div>
@endsection
