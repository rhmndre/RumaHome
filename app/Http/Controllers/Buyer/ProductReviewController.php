<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductReviewController extends Controller
{
    public function store(Request $request, Order $order, OrderItem $orderItem): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->getKey(), 404);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $order, $orderItem, $validated): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedOrderItem = $lockedOrder->items()
                ->with('sellerOrder')
                ->lockForUpdate()
                ->findOrFail($orderItem->id);

            if (
                $lockedOrder->payment_status !== 'paid'
                || $lockedOrderItem->product_id === null
                || $lockedOrderItem->sellerOrder?->status !== 'completed'
            ) {
                throw ValidationException::withMessages([
                    'review' => 'Ulasan hanya dapat diberikan untuk produk dari pesanan yang sudah selesai.',
                ]);
            }

            if (ProductReview::query()->where('order_item_id', $lockedOrderItem->id)->exists()) {
                throw ValidationException::withMessages([
                    'review' => 'Produk dari item pesanan ini sudah diberi ulasan.',
                ]);
            }

            ProductReview::query()->create([
                ...$validated,
                'order_item_id' => $lockedOrderItem->id,
                'product_id' => $lockedOrderItem->product_id,
                'user_id' => $request->user()->id,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('orders.show', $order)->with('success', 'Ulasan dikirim dan menunggu moderasi admin.');
    }
}
