<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cartItems = $request->user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        return view('store.checkout', compact('cartItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:32'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($request, $validated): Order {
            $user = $request->user();
            $cartItems = $user->cartItems()->lockForUpdate()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang Anda masih kosong.',
                ]);
            }

            $preparedItems = [];
            $totalCents = 0;

            foreach ($cartItems as $cartItem) {
                $product = Product::query()
                    ->whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $product->is_active || $cartItem->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok untuk {$product->name} tidak mencukupi atau produk tidak tersedia.",
                    ]);
                }

                $unitPriceCents = (int) round((float) $product->price * 100);
                $lineTotalCents = $unitPriceCents * $cartItem->quantity;
                $totalCents += $lineTotalCents;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $this->formatCents($unitPriceCents),
                    'line_total' => $this->formatCents($lineTotalCents),
                ];
            }

            $order = $user->orders()->create([
                'order_number' => 'RH-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'phone' => $validated['phone'],
                'shipping_address' => $validated['shipping_address'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'total' => $this->formatCents($totalCents),
            ]);

            foreach ($preparedItems as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            $user->cartItems()->delete();

            return $order;
        });

        return redirect()
            ->route('home')
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat dan menunggu konfirmasi.");
    }

    private function formatCents(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}
