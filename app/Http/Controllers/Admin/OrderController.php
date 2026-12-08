<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()->latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load('items', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', Order::STATUSES)],
        ]);

        DB::transaction(function () use ($order, $validated): void {
            $lockedOrder = Order::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($lockedOrder->status === 'cancelled' && $validated['status'] !== 'cancelled') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan yang dibatalkan tidak dapat diaktifkan kembali.',
                ]);
            }

            if (
                $validated['status'] === 'cancelled'
                && ! in_array($lockedOrder->status, ['pending', 'processing', 'cancelled'], true)
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan yang sudah dikirim atau selesai tidak dapat dibatalkan.',
                ]);
            }

            if ($validated['status'] === 'cancelled' && $lockedOrder->status !== 'cancelled') {
                foreach ($lockedOrder->items as $item) {
                    if ($item->product_id !== null) {
                        Product::query()
                            ->whereKey($item->product_id)
                            ->lockForUpdate()
                            ->increment('stock', $item->quantity);
                    }
                }
            }

            $lockedOrder->update(['status' => $validated['status']]);
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan diperbarui.');
    }
}
