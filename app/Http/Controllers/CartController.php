<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with('product')
            ->latest()
            ->get();

        return view('store.cart', compact('cartItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $product = Product::query()
                ->availableInMarketplace()
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (! $product->is_active) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk ini sedang tidak tersedia.',
                ]);
            }

            $cartItem = $request->user()
                ->cartItems()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $quantity = ($cartItem?->quantity ?? 0) + $validated['quantity'];

            if ($quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah yang diminta melebihi stok yang tersedia.',
                ]);
            }

            if ($cartItem) {
                $cartItem->update(['quantity' => $quantity]);
            } else {
                $request->user()->cartItems()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);
            }
        });

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        DB::transaction(function () use ($request, $cartItem, $validated): void {
            $ownedCartItem = $request->user()
                ->cartItems()
                ->whereKey($cartItem->id)
                ->lockForUpdate()
                ->firstOrFail();

            $product = Product::query()
                ->availableInMarketplace()
                ->whereKey($ownedCartItem->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $product->is_active || $validated['quantity'] > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah yang diminta melebihi stok atau produk tidak tersedia.',
                ]);
            }

            $ownedCartItem->update(['quantity' => $validated['quantity']]);
        });

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $request->user()
            ->cartItems()
            ->whereKey($cartItem->id)
            ->firstOrFail()
            ->delete();

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
