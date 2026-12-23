<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Models\Store;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class BuyerMarketplaceFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_voucher_checkout_reduces_parent_payment_without_reducing_store_subtotal(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'voucher-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/voucher-token',
            ], 201),
        ]);

        $buyer = User::factory()->create();
        $store = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']));
        $product = $store->products()->create(Product::factory()->make([
            'price' => '1000.00',
            'stock' => 3,
        ])->getAttributes());
        $buyer->cartItems()->create(['product_id' => $product->id, 'quantity' => 1]);
        $voucher = $this->createVoucher($buyer);

        $this->actingAs($buyer)->post(route('checkout.store'), [
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'voucher_code' => $voucher->code,
        ])->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/voucher-token');

        $order = Order::query()->firstOrFail();
        $this->assertSame('900.00', $order->total);
        $this->assertSame('100.00', $order->discount_total);
        $this->assertSame('1000.00', $order->sellerOrders()->firstOrFail()->subtotal);
        $this->assertDatabaseHas('voucher_redemptions', [
            'order_id' => $order->id,
            'voucher_id' => $voucher->id,
            'status' => 'reserved',
        ]);
        Http::assertSent(fn (Request $request): bool => $request['transaction_details']['gross_amount'] === 900
            && $request['item_details'] === [
                [
                    'id' => (string) $product->id,
                    'price' => 1000,
                    'quantity' => 1,
                    'name' => $product->name,
                ],
                [
                    'id' => 'voucher-discount',
                    'price' => -100,
                    'quantity' => 1,
                    'name' => 'Diskon voucher',
                ],
            ]);
    }

    public function test_buyer_cancellation_is_reviewed_by_admin_and_refund_reference_is_recorded(): void
    {
        $buyer = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $store = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']));
        $product = $store->products()->create(Product::factory()->make(['stock' => 0])->getAttributes());
        $order = $this->createPaidOrder($buyer, 'processing');
        $sellerOrder = $this->createSellerOrder($store, $order, 'processing');
        $order->items()->create([
            'seller_order_id' => $sellerOrder->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'unit_price' => '500.00',
            'line_total' => '1000.00',
        ]);

        $this->actingAs($buyer)
            ->post(route('orders.cancellation.store', $order), ['reason' => 'Berubah pikiran'])
            ->assertRedirect(route('orders.show', $order));
        $this->assertSame('pending', $order->fresh()->cancellation_status);

        $this->actingAs($admin)
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.cancellation.update', $order), [
                'decision' => 'approved',
                'review_note' => 'Refund perlu diproses',
            ])
            ->assertRedirectBackWithErrors('refund_reference');

        $this->patch(route('admin.orders.cancellation.update', $order), [
            'decision' => 'approved',
            'review_note' => 'Refund telah diproses',
            'refund_reference' => 'RF-TEST-1001',
        ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
            'payment_status' => 'refunded',
            'refund_reference' => 'RF-TEST-1001',
        ]);
        $this->assertSame('cancelled', $sellerOrder->fresh()->status);
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'order.cancellation_reviewed',
            'subject_id' => $order->id,
        ]);
    }

    public function test_buyer_cannot_cancel_another_users_order_or_cancel_after_shipping(): void
    {
        $buyer = User::factory()->create();
        $otherBuyer = User::factory()->create();
        $seller = User::factory()->create(['role' => 'seller']);
        $store = $this->createVerifiedStore($seller);
        $order = $this->createPaidOrder($buyer, 'processing');
        $sellerOrder = $this->createSellerOrder($store, $order, 'processing');

        $this->actingAs($otherBuyer)
            ->post(route('orders.cancellation.store', $order), ['reason' => 'Tidak berwenang'])
            ->assertNotFound();

        $sellerOrder->update(['status' => 'shipped']);
        $this->actingAs($buyer)
            ->from(route('orders.show', $order))
            ->post(route('orders.cancellation.store', $order), ['reason' => 'Terlambat'])
            ->assertRedirectBackWithErrors('cancellation');

        $this->assertSame('none', $order->fresh()->cancellation_status);
    }

    public function test_buyer_can_review_a_product_only_after_confirming_its_shipped_order(): void
    {
        $buyer = User::factory()->create();
        $store = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']));
        $product = $store->products()->create(Product::factory()->make()->getAttributes());
        $order = $this->createPaidOrder($buyer, 'shipped');
        $sellerOrder = $this->createSellerOrder($store, $order, 'shipped');
        $item = $order->items()->create([
            'seller_order_id' => $sellerOrder->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => '1000.00',
            'line_total' => '1000.00',
        ]);

        $this->actingAs($buyer)
            ->post(route('orders.items.reviews.store', [$order, $item]), [
                'rating' => 5,
                'comment' => 'Produk sesuai deskripsi.',
            ])
            ->assertRedirectBackWithErrors('review');

        $this->post(route('orders.seller-orders.complete', [$order, $sellerOrder]))
            ->assertRedirect(route('orders.show', $order));
        $this->post(route('orders.items.reviews.store', [$order, $item]), [
            'rating' => 5,
            'comment' => 'Produk sesuai deskripsi.',
        ])->assertRedirect(route('orders.show', $order));

        $this->assertDatabaseHas('product_reviews', [
            'order_item_id' => $item->id,
            'user_id' => $buyer->id,
            'status' => 'pending',
            'rating' => 5,
        ]);
    }

    private function createVerifiedStore(User $owner): Store
    {
        return $owner->store()->create([
            'name' => 'Toko Seller',
            'slug' => 'toko-seller-'.Str::lower(Str::random(5)),
            'address' => 'Jl. Melati No. 1',
            'status' => 'verified',
        ]);
    }

    private function createPaidOrder(User $buyer, string $status): Order
    {
        return $buyer->orders()->create([
            'order_number' => 'RH-'.Str::upper(Str::random(12)),
            'customer_name' => $buyer->name,
            'customer_email' => $buyer->email,
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'status' => $status,
            'total' => '1000.00',
            'payment_status' => 'paid',
        ]);
    }

    private function createSellerOrder(Store $store, Order $order, string $status): SellerOrder
    {
        return $store->sellerOrders()->create([
            'order_id' => $order->id,
            'order_number' => 'RH-S-'.Str::upper(Str::random(12)),
            'subtotal' => '1000.00',
            'status' => $status,
        ]);
    }

    private function createVoucher(User $creator): Voucher
    {
        return Voucher::query()->create([
            'code' => 'HEMAT100',
            'discount_type' => 'fixed',
            'discount_value' => '100.00',
            'minimum_subtotal' => '500.00',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'maximum_per_user' => 1,
            'is_active' => true,
            'created_by' => $creator->id,
        ]);
    }
}
