@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('products.index') }}" class="text-brand-maroon hover:underline">&larr; Back to Products</a>
    <h1 class="text-3xl font-bold text-brand-maroon mt-2">Edit Product</h1>
</div>

<div class="bg-white rounded shadow p-6 max-w-2xl">
    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                Product Name <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="category_id">
                Category <span class="text-red-500">*</span>
            </label>
            <select name="category_id" id="category_id" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Available at Outlets <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 gap-2 mt-2">
                @foreach($outlets as $outlet)
                    <div class="flex items-center">
                        <input type="checkbox" name="outlets[]" id="outlet_{{ $outlet->id }}" value="{{ $outlet->id }}"
                            {{ in_array($outlet->id, old('outlets', $product->outlets->pluck('id')->toArray())) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-brand-maroon shadow-sm focus:border-brand-maroon focus:ring focus:ring-brand-maroon focus:ring-opacity-50">
                        <label for="outlet_{{ $outlet->id }}" class="ml-2 text-sm text-gray-700 font-medium">
                            {{ $outlet->name }}
                        </label>
                    </div>
                @endforeach
            </div>
            @error('outlets')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="price">
                Price <span class="text-red-500">*</span>
            </label>
            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" step="0.01" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="status">
                Status
            </label>
            <select name="status" id="status" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
                <option value="available" {{ old('status', $product->status) == 'available' ? 'selected' : '' }}>Available</option>
                <option value="unavailable" {{ old('status', $product->status) == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="image">
                Image
            </label>
            @if($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Current Image" class="h-20 w-20 object-cover rounded">
                </div>
            @endif
            <input type="file" name="image" id="image" accept="image/*"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">
            <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image.</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                Description
            </label>
            <textarea name="description" id="description" rows="3"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline border-brand-maroon">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="bg-brand-maroon hover:bg-red-900 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150">
                Update Product
            </button>
        </div>
    </form>
</div>
@endsection
