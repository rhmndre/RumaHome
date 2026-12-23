<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderCancellationController extends Controller
{
    public function store(Request $request, Order $order, AuditLogger $auditLogger): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->getKey(), 404);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $order, $validated, $auditLogger): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (
                $lockedOrder->payment_status !== 'paid'
                || in_array($lockedOrder->status, ['cancelled', 'shipped', 'completed'], true)
            ) {
                throw ValidationException::withMessages([
                    'cancellation' => 'Pembatalan hanya dapat diajukan untuk pesanan yang sudah dibayar dan belum dikirim.',
                ]);
            }

            if ($lockedOrder->cancellation_status !== 'none') {
                throw ValidationException::withMessages([
                    'cancellation' => 'Permintaan pembatalan untuk pesanan ini sudah pernah diproses.',
                ]);
            }

            if ($lockedOrder->sellerOrders()->whereIn('status', ['shipped', 'completed', 'cancelled'])->exists()) {
                throw ValidationException::withMessages([
                    'cancellation' => 'Pesanan tidak dapat dibatalkan karena salah satu toko sudah mengirim atau menyelesaikan pesanan.',
                ]);
            }

            $lockedOrder->update([
                'cancellation_status' => 'pending',
                'cancellation_reason' => $validated['reason'],
                'cancellation_requested_at' => now(),
            ]);
            $auditLogger->record($request, 'order.cancellation_requested', $lockedOrder, [
                'reason' => $validated['reason'],
            ]);
        });

        return redirect()->route('orders.show', $order)->with('success', 'Permintaan pembatalan dikirim untuk ditinjau admin.');
    }
}
