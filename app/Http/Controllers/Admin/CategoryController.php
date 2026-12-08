<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // read : menampilkan semua kategori
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    // create : menampilkan form untuk membuat kategori baru
    public function create()
    {
        return view('admin.categories.create');
    }

    //create : menyimpan kategori baru ke database
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unieue:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($validatedData);

        return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category created successfully.');
    }

    //read : menampilkan detail kategori tertentu
    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    //update : menampilkan form untuk mengedit kategori tertentu
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    //update : menyimpan perubahan kategori ke database
    public function update(Request $request, Category $category)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validatedData);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    //delete : menghapus kategori tertentu dari database
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()-> with(
                'error', 
                'Cannot delete category with associated products.'
            );
                
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
