<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SellerOrder;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()->with('sellerOrders.store')->latest()->paginate(10);

        return view('store.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load(['sellerOrders.store', 'sellerOrders.items.review']);
        $canRequestCancellation = $order->payment_status === 'paid'
            && $order->cancellation_status === 'none'
            && ! in_array($order->status, ['cancelled', 'shipped', 'completed'], true)
            && ! $order->sellerOrders->contains(
                fn (SellerOrder $sellerOrder): bool => in_array($sellerOrder->status, ['shipped', 'completed', 'cancelled'], true),
            );

        return view('store.orders.show', compact('order', 'canRequestCancellation'));
    }

    public function completeSellerOrder(Request $request, Order $order, SellerOrder $sellerOrder, AuditLogger $auditLogger): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->getKey(), 404);
        abort_unless($sellerOrder->order_id === $order->id, 404);

        DB::transaction(function () use ($request, $order, $sellerOrder, $auditLogger): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedSellerOrder = $lockedOrder->sellerOrders()->lockForUpdate()->findOrFail($sellerOrder->id);

            if ($lockedOrder->payment_status !== 'paid' || $lockedSellerOrder->status !== 'shipped') {
                throw ValidationException::withMessages([
                    'order' => 'Konfirmasi penerimaan hanya tersedia untuk pesanan yang sudah dikirim dan dibayar.',
                ]);
            }

            $lockedSellerOrder->update(['status' => 'completed']);
            $auditLogger->record($request, 'seller_order.completed_by_buyer', $lockedSellerOrder, [
                'order_id' => $lockedOrder->id,
            ]);

            if (! $lockedOrder->sellerOrders()->whereNotIn('status', ['completed', 'cancelled'])->exists()) {
                $lockedOrder->update(['status' => 'completed']);
            }
        });

        return redirect()->route('orders.show', $order)->with('success', 'Penerimaan pesanan berhasil dikonfirmasi.');
    }
}
