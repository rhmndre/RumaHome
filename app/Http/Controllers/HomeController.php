<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with(['category', 'store'])
            ->availableInMarketplace()
            ->latest()
            ->take(8)
            ->get();
        $featuredProducts = Product::query()
            ->with(['category', 'store'])
            ->availableInMarketplace()
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();
        $campaigns = Campaign::query()
            ->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->whereHas('submissions', function ($query): void {
                $query->where('status', 'approved')
                    ->whereHas('product', fn ($productQuery) => $productQuery->availableInMarketplace());
            })
            ->with(['submissions' => function ($query): void {
                $query->where('status', 'approved')
                    ->whereHas('product', fn ($productQuery) => $productQuery->availableInMarketplace())
                    ->with('product.category', 'product.store');
            }])
            ->orderBy('ends_at')
            ->take(3)
            ->get();

        return view('store.home', compact('products', 'featuredProducts', 'campaigns'));
    }
}
