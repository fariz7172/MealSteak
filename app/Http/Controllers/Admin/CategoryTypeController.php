<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoryType;
use Illuminate\Http\Request;

class CategoryTypeController extends Controller
{
    public function index()
    {
        $types = CategoryType::latest()->paginate(10);
        return view('admin.category_types.index', compact('types'));
    }

    public function create()
    {
        return view('admin.category_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:category_types,name',
        ]);

        CategoryType::create($validated);

        return redirect()->route('category-types.index')->with('success', 'Type created successfully.');
    }

    public function edit(CategoryType $categoryType)
    {
        return view('admin.category_types.edit', compact('categoryType'));
    }

    public function update(Request $request, CategoryType $categoryType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:category_types,name,' . $categoryType->id,
        ]);

        $categoryType->update($validated);

        return redirect()->route('category-types.index')->with('success', 'Type updated successfully.');
    }

    public function destroy(CategoryType $categoryType)
    {
        $categoryType->delete();
        return redirect()->route('category-types.index')->with('success', 'Type deleted successfully.');
    }
}
