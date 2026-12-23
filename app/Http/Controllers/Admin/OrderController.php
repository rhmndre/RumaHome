<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Services\AuditLogger;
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
        $order->load(['items', 'user', 'sellerOrders.store', 'sellerOrders.items']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', Order::STATUSES)],
        ]);

        DB::transaction(function () use ($request, $order, $validated, $auditLogger): void {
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
                && $lockedOrder->payment_status === 'pending'
                && $lockedOrder->payment_url !== null
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan tidak dapat dibatalkan selama pembayaran masih menunggu.',
                ]);
            }

            if (
                $validated['status'] === 'cancelled'
                && $lockedOrder->payment_status === 'paid'
                && $lockedOrder->cancellation_status !== 'approved'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan yang sudah dibayar harus melalui proses pengajuan dan refund pembatalan.',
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

            if (
                $validated['status'] === 'cancelled'
                && $lockedOrder->sellerOrders()->whereIn('status', ['shipped', 'completed'])->exists()
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan tidak dapat dibatalkan karena salah satu toko sudah mengirim atau menyelesaikan pesanan.',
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

                $lockedOrder->sellerOrders()->update(['status' => 'cancelled']);
                $lockedOrder->voucherRedemption()
                    ->where('status', 'reserved')
                    ->update(['status' => 'released']);
            }

            $lockedOrder->update(['status' => $validated['status']]);

            if ($lockedOrder->wasChanged('status')) {
                $auditLogger->record($request, 'order.status_updated', $lockedOrder, [
                    'status' => $lockedOrder->status,
                ]);
            }
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan diperbarui.');
    }

    public function reviewCancellation(Request $request, Order $order, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'review_note' => ['required', 'string', 'max:1000'],
            'refund_reference' => ['required_if:decision,approved', 'nullable', 'string', 'max:150'],
        ]);

        DB::transaction(function () use ($request, $order, $validated, $auditLogger): void {
            $lockedOrder = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);
            $sellerOrders = $lockedOrder->sellerOrders()->lockForUpdate()->get();

            if ($lockedOrder->cancellation_status !== 'pending') {
                throw ValidationException::withMessages([
                    'decision' => 'Tidak ada permintaan pembatalan yang menunggu peninjauan.',
                ]);
            }

            if (
                $validated['decision'] === 'approved'
                && (
                    $lockedOrder->payment_status !== 'paid'
                    || $sellerOrders->contains(fn (SellerOrder $sellerOrder): bool => in_array($sellerOrder->status, ['shipped', 'completed'], true))
                )
            ) {
                throw ValidationException::withMessages([
                    'decision' => 'Pembatalan tidak dapat disetujui setelah salah satu toko mengirim atau menyelesaikan pesanan.',
                ]);
            }

            $lockedOrder->update([
                'cancellation_status' => $validated['decision'],
                'cancellation_review_note' => $validated['review_note'],
                'cancellation_reviewed_by' => $request->user()->id,
                'cancellation_reviewed_at' => now(),
            ]);
            $auditLogger->record($request, 'order.cancellation_reviewed', $lockedOrder, [
                'decision' => $validated['decision'],
                'refund_reference' => $validated['refund_reference'] ?? null,
            ]);

            if ($validated['decision'] === 'approved') {
                foreach ($lockedOrder->items as $item) {
                    if ($item->product_id !== null) {
                        Product::query()
                            ->whereKey($item->product_id)
                            ->lockForUpdate()
                            ->increment('stock', $item->quantity);
                    }
                }

                $lockedOrder->sellerOrders()->update(['status' => 'cancelled']);
                $lockedOrder->voucherRedemption()->whereIn('status', ['reserved', 'redeemed'])
                    ->update(['status' => 'released']);
                $lockedOrder->update([
                    'status' => 'cancelled',
                    'payment_status' => 'refunded',
                    'refund_reference' => $validated['refund_reference'],
                    'refunded_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Permintaan pembatalan diperbarui.');
    }
}
