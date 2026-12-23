<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'store' => ['nullable', 'integer', 'exists:stores,id'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price', 'max:9999999999999.99'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,name_asc'],
        ]);

        $query = Product::query()
            ->with(['category', 'store'])
            ->availableInMarketplace();

        if (isset($validated['q'])) {
            $query->where('name', 'like', '%'.$validated['q'].'%');
        }

        if (isset($validated['category'])) {
            $query->where('category_id', $validated['category']);
        }

        if (isset($validated['store'])) {
            $query->where('store_id', $validated['store']);
        }

        if (isset($validated['min_price'])) {
            $query->where('price', '>=', $validated['min_price']);
        }

        if (isset($validated['max_price'])) {
            $query->where('price', '<=', $validated['max_price']);
        }

        match ($validated['sort'] ?? 'latest') {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()->orderBy('name')->get();
        $stores = Store::query()->where('status', 'verified')->orderBy('name')->get();

        return view('store.catalog', compact('products', 'categories', 'stores'));
    }

    public function show(Product $product): View
    {
        abort_unless(
            $product->is_active
                && $product->moderation_status === 'approved'
                && ($product->store_id === null || $product->store?->status === 'verified'),
            404,
        );

        $product->load(['category', 'store']);
        $reviews = $product->reviews()
            ->where('status', 'approved')
            ->with('user')
            ->latest()
            ->paginate(5);
        $averageRating = $product->reviews()->where('status', 'approved')->avg('rating');

        return view('store.product', compact('product', 'reviews', 'averageRating'));
    }
}
