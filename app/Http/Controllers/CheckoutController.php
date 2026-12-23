<?php

namespace App\Http\Controllers;

use App\MidtransGateway;
use App\Models\Order;
use App\Models\Product;
use App\Services\VoucherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private MidtransGateway $midtransGateway,
        private VoucherService $voucherService,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cartItems = $request->user()->cartItems()->with('product')->get();
        $shippingAddresses = $request->user()->shippingAddresses()->orderByDesc('is_default')->get();
        $validated = $request->validate([
            'voucher_code' => ['nullable', 'string', 'max:50'],
        ]);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $cartSubtotalCents = $cartItems->sum(
            fn ($cartItem): int => $this->toCents((string) $cartItem->product->price) * $cartItem->quantity,
        );
        $voucherPreview = null;

        if (! empty($validated['voucher_code'])) {
            $voucher = $this->voucherService->findValidVoucher(
                $validated['voucher_code'],
                $request->user(),
                $cartSubtotalCents,
            );
            $discountCents = $this->voucherService->calculateDiscountCents($voucher, $cartSubtotalCents);
            $voucherPreview = [
                'code' => $voucher->code,
                'discount_cents' => $discountCents,
            ];
        }

        return view('store.checkout', compact('cartItems', 'shippingAddresses', 'cartSubtotalCents', 'voucherPreview'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address_id' => [
                'nullable',
                'integer',
                Rule::exists('shipping_addresses', 'id')->where('user_id', $request->user()->getKey()),
            ],
            'shipping_recipient_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'required_without:shipping_address_id', 'string', 'max:32'],
            'shipping_address' => ['nullable', 'required_without:shipping_address_id', 'string', 'max:2000'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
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

            $savedAddress = null;

            if (! empty($validated['shipping_address_id'])) {
                $savedAddress = $user->shippingAddresses()
                    ->lockForUpdate()
                    ->findOrFail($validated['shipping_address_id']);
            }

            $shippingAddress = $savedAddress
                ? implode(', ', array_filter([
                    $savedAddress->address_line,
                    $savedAddress->city,
                    $savedAddress->province,
                    $savedAddress->postal_code,
                ]))
                : $validated['shipping_address'];

            $preparedItems = [];
            $totalCents = 0;

            foreach ($cartItems as $cartItem) {
                $product = Product::query()
                    ->with('store')
                    ->whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    ! $product->is_active
                    || $product->moderation_status !== 'approved'
                    || ($product->store_id !== null && $product->store?->status !== 'verified')
                    || $cartItem->quantity > $product->stock
                ) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok untuk {$product->name} tidak mencukupi atau produk tidak tersedia.",
                    ]);
                }

                $unitPriceCents = (int) round((float) $product->price * 100);
                $lineTotalCents = $unitPriceCents * $cartItem->quantity;
                $totalCents += $lineTotalCents;

                $preparedItems[] = [
                    'product' => $product,
                    'store_id' => $product->store_id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $this->formatCents($unitPriceCents),
                    'line_total' => $this->formatCents($lineTotalCents),
                    'line_total_cents' => $lineTotalCents,
                ];
            }

            $voucher = null;
            $discountCents = 0;

            if (! empty($validated['voucher_code'])) {
                $voucher = $this->voucherService->findValidVoucher(
                    $validated['voucher_code'],
                    $user,
                    $totalCents,
                    true,
                );
                $discountCents = $this->voucherService->calculateDiscountCents($voucher, $totalCents);
            }

            $order = $user->orders()->create([
                'order_number' => 'RH-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'customer_name' => $user->name,
                'shipping_recipient_name' => $savedAddress?->recipient_name
                    ?? ($validated['shipping_recipient_name'] ?? $user->name),
                'customer_email' => $user->email,
                'phone' => $savedAddress?->phone ?? $validated['phone'],
                'shipping_address' => $shippingAddress,
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'total' => $this->formatCents($totalCents - $discountCents),
                'voucher_id' => $voucher?->id,
                'discount_total' => $this->formatCents($discountCents),
                'payment_status' => 'pending',
            ]);

            if ($voucher !== null) {
                $order->voucherRedemption()->create([
                    'voucher_id' => $voucher->id,
                    'user_id' => $user->id,
                    'discount_amount' => $this->formatCents($discountCents),
                    'status' => 'reserved',
                ]);
            }

            $itemsByStore = [];

            foreach ($preparedItems as $item) {
                $storeKey = $item['store_id'] === null ? 'platform' : (string) $item['store_id'];
                $itemsByStore[$storeKey]['store_id'] = $item['store_id'];
                $itemsByStore[$storeKey]['items'][] = $item;
            }

            foreach ($itemsByStore as $group) {
                $sellerOrderCents = array_sum(array_column($group['items'], 'line_total_cents'));
                $sellerOrder = $order->sellerOrders()->create([
                    'store_id' => $group['store_id'],
                    'order_number' => 'RH-S-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                    'subtotal' => $this->formatCents($sellerOrderCents),
                    'status' => 'pending',
                ]);

                foreach ($group['items'] as $item) {
                    $order->items()->create([
                        'seller_order_id' => $sellerOrder->id,
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'line_total' => $item['line_total'],
                    ]);

                    $item['product']->decrement('stock', $item['quantity']);
                }
            }

            $user->cartItems()->delete();

            $order->update([
                'payment_url' => $this->midtransGateway->createPaymentUrl($order),
            ]);

            return $order;
        });

        if (! is_string($order->payment_url)) {
            throw new \LogicException('The payment URL was not saved for the order.');
        }

        return redirect()->away($order->payment_url);
    }

    private function formatCents(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
}
