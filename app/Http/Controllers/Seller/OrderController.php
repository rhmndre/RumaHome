<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $sellerOrders = $request->user()->store()->firstOrFail()
            ->sellerOrders()
            ->with(['order.user', 'items'])
            ->latest()
            ->paginate(15);

        return view('seller.orders.index', compact('sellerOrders'));
    }

    public function update(Request $request, int $sellerOrder, AuditLogger $auditLogger): RedirectResponse
    {
        $store = $request->user()->store()->firstOrFail();
        $validated = $request->validate([
            'status' => ['required', 'in:processing,shipped'],
            'carrier' => ['required_if:status,shipped', 'nullable', 'string', 'max:100'],
            'tracking_number' => ['required_if:status,shipped', 'nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($request, $store, $sellerOrder, $validated, $auditLogger): void {
            $order = $store->sellerOrders()
                ->with('order')
                ->lockForUpdate()
                ->findOrFail($sellerOrder);

            if ($order->order->payment_status !== 'paid') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan hanya dapat diproses setelah pembayaran terverifikasi.',
                ]);
            }

            if ($order->status === 'cancelled' || $order->status === 'completed') {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan ini sudah final dan tidak dapat diubah.',
                ]);
            }

            if ($validated['status'] === 'shipped' && $order->status !== 'processing') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan harus diproses sebelum dikirim.',
                ]);
            }

            if ($order->status === 'shipped' && $validated['status'] !== 'shipped') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan yang sudah dikirim tidak dapat dikembalikan ke status sebelumnya.',
                ]);
            }

            $order->update([
                'status' => $validated['status'],
                'carrier' => $validated['status'] === 'shipped' ? $validated['carrier'] : null,
                'tracking_number' => $validated['status'] === 'shipped' ? $validated['tracking_number'] : null,
                'shipped_at' => $validated['status'] === 'shipped' ? now() : null,
            ]);
            $auditLogger->record($request, 'seller_order.status_updated', $order, [
                'status' => $order->status,
                'carrier' => $order->carrier,
                'tracking_number' => $order->tracking_number,
            ]);
        });

        return redirect()->route('seller.orders.index')->with('success', 'Status pemenuhan pesanan diperbarui.');
    }
}
