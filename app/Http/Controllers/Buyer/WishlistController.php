<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()
            ->wishlistProducts()
            ->availableInMarketplace()
            ->with(['category', 'store'])
            ->orderBy('wishlist_items.created_at', 'desc')
            ->paginate(12);

        return view('store.wishlist.index', compact('products'));
    }

    public function store(Request $request, int $product): RedirectResponse
    {
        $availableProduct = Product::query()
            ->availableInMarketplace()
            ->whereKey($product)
            ->firstOrFail();

        $request->user()->wishlistProducts()->syncWithoutDetaching($availableProduct->id);

        return back()->with('success', 'Produk ditambahkan ke wishlist.');
    }

    public function destroy(Request $request, int $product): RedirectResponse
    {
        $request->user()->wishlistProducts()->detach($product);

        return back()->with('success', 'Produk dihapus dari wishlist.');
    }
}
