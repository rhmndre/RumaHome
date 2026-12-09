<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $query = Product::query()
            ->with('category')
            ->where('is_active', true);

        if (isset($validated['q'])) {
            $query->where('name', 'like', '%'.$validated['q'].'%');
        }

        if (isset($validated['category'])) {
            $query->where('category_id', $validated['category']);
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('store.catalog', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        return view('store.product', compact('product'));
    }
}
