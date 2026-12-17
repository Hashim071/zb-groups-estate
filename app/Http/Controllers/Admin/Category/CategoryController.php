<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\BulkDeletable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    use BulkDeletable;

    protected function getModelClass()
    {
        return Category::class;
    }
    // 1. All Categories List Show Karne Ke Liye
    public function index()
    {
        $categories = Category::withCount('properties')->latest()->get();
        return view('admin.category.all_categories', compact('categories'));
    }

    // 2. New Category Create Form Show Karne Ke Liye
    // public function create()
    // {
    //     return view('admin.categories.add_categories');
    // }

    // 3. Category Store Karne Ke Liye
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category added successfully!');
    }

    // 4. Edit Form Show Karne Ke Liye
    // public function edit(Category $category)
    // {
    //     return view('admin.categories.edit_categories', compact('category'));
    // }

    // 5. Category Update Karne Ke Liye
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    // 6. Category Delete Karne Ke Liye
    public function destroy(Category $category)
    {
        // Check if category has associated properties
        if ($category->properties()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Cannot delete category! Properties are attached to it.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
    }
}
