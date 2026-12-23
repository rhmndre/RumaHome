<?php

namespace App\Http\Controllers;

use App\MidtransGateway;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MidtransPaymentController extends Controller
{
    public function __construct(private MidtransGateway $midtransGateway) {}

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->getKey(), 404);

        $order->load('items');

        return view('store.payment', compact('order'));
    }

    public function refreshStatus(Request $request, Order $order): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->getKey(), 404);

        if ($order->payment_status === 'pending' && $order->payment_url !== null) {
            $transaction = $this->midtransGateway->getTransactionStatus($order->order_number);

            if (! $this->midtransGateway->statusMatchesOrder($order, $transaction)) {
                return response()->json(['message' => 'The Midtrans transaction does not match this order.'], 422);
            }

            $paymentStatus = $this->paymentStatus($transaction);

            if ($paymentStatus === null) {
                return response()->json(['message' => 'Unsupported Midtrans transaction status.'], 422);
            }

            $this->applyPaymentStatus($order, $paymentStatus);
            $order->refresh();
        }

        return response()->json(['payment_status' => $order->payment_status]);
    }

    public function notification(Request $request): JsonResponse
    {
        $notification = $request->validate([
            'order_id' => ['required', 'string', 'max:50'],
            'status_code' => ['required', 'string', 'max:10'],
            'gross_amount' => ['required', 'string', 'max:32'],
            'signature_key' => ['required', 'string', 'max:128'],
        ]);

        if (! $this->midtransGateway->hasValidNotificationSignature($notification)) {
            return response()->json(['message' => 'Invalid notification signature.'], 403);
        }

        $order = Order::query()
            ->where('order_number', $notification['order_id'])
            ->firstOrFail();
        $transaction = $this->midtransGateway->getTransactionStatus($order->order_number);

        if (! $this->midtransGateway->statusMatchesOrder($order, $transaction)) {
            return response()->json(['message' => 'The Midtrans transaction does not match this order.'], 422);
        }

        $paymentStatus = $this->paymentStatus($transaction);

        if ($paymentStatus === null) {
            return response()->json(['message' => 'Unsupported Midtrans transaction status.'], 422);
        }

        $this->applyPaymentStatus($order, $paymentStatus);

        return response()->json(['received' => true]);
    }

    private function applyPaymentStatus(Order $order, string $paymentStatus): void
    {
        DB::transaction(function () use ($order, $paymentStatus): void {
            $lockedOrder = Order::query()
                ->with(['items', 'sellerOrders'])
                ->lockForUpdate()
                ->findOrFail($order->id);

            if (
                in_array($lockedOrder->payment_status, ['failed', 'expired', 'refunded'], true)
                || (
                    in_array($lockedOrder->payment_status, ['paid', 'partially_refunded'], true)
                    && ! in_array($paymentStatus, ['partially_refunded', 'refunded'], true)
                )
            ) {
                return;
            }

            $lockedOrder->payment_status = $paymentStatus;

            if ($paymentStatus === 'paid' && $lockedOrder->status === 'pending') {
                $lockedOrder->status = 'processing';
            }

            if ($paymentStatus === 'paid') {
                $lockedOrder->sellerOrders()
                    ->where('status', 'pending')
                    ->update(['status' => 'processing']);
                $lockedOrder->voucherRedemption()
                    ->where('status', 'reserved')
                    ->update(['status' => 'redeemed']);
            }

            if (in_array($paymentStatus, ['failed', 'expired'], true)) {
                if ($lockedOrder->status !== 'cancelled') {
                    foreach ($lockedOrder->items as $item) {
                        if ($item->product_id !== null) {
                            Product::query()
                                ->whereKey($item->product_id)
                                ->lockForUpdate()
                                ->increment('stock', $item->quantity);
                        }
                    }

                    $lockedOrder->status = 'cancelled';
                    $lockedOrder->sellerOrders()->whereNotIn('status', ['shipped', 'completed'])
                        ->update(['status' => 'cancelled']);
                }

                $lockedOrder->voucherRedemption()
                    ->where('status', 'reserved')
                    ->update(['status' => 'released']);
            }

            $lockedOrder->save();
        });
    }

    /**
     * @param  array<string, mixed>  $transaction
     */
    private function paymentStatus(array $transaction): ?string
    {
        $transactionStatus = $transaction['transaction_status'] ?? null;

        if (! is_string($transactionStatus)) {
            return null;
        }

        if ($transactionStatus === 'settlement') {
            return 'paid';
        }

        if ($transactionStatus === 'capture') {
            return ($transaction['fraud_status'] ?? null) === 'accept' ? 'paid' : 'pending';
        }

        return match ($transactionStatus) {
            'pending', 'authorize' => 'pending',
            'deny', 'cancel' => 'failed',
            'expire' => 'expired',
            'partial_refund' => 'partially_refunded',
            'refund' => 'refunded',
            default => null,
        };
    }
}
