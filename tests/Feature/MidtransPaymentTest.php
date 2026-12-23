<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    private const SERVER_KEY = 'SB-Mid-server-test-key';

    private const SIGNATURE_KEY = 'SB-Mid-signature-test-key';

    public function test_checkout_uses_sandbox_and_rolls_back_when_midtrans_rejects_the_request(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
            'services.midtrans.is_production' => true,
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'message' => 'Invalid server key',
            ], 401),
        ]);

        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => '1250.00',
            'stock' => 5,
            'is_active' => true,
        ]);
        $user->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
        ]);

        $response->assertInternalServerError();
        $this->assertDatabaseEmpty('orders');
        $this->assertDatabaseCount('cart_items', 1);
        $this->assertSame(5, $product->fresh()->stock);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions');
    }

    public function test_checkout_rejects_a_non_sandbox_server_key(): void
    {
        config([
            'services.midtrans.server_key' => 'Mid-server-production-test-key',
        ]);
        Http::preventStrayRequests();

        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => '1000.00',
            'stock' => 3,
        ]);
        $user->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('checkout.store'), [
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
        ])->assertInternalServerError();

        $this->assertDatabaseEmpty('orders');
        $this->assertDatabaseCount('cart_items', 1);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_notification_marks_order_paid_only_after_midtrans_confirms_settlement(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
            'services.midtrans.signature_key' => self::SIGNATURE_KEY,
        ]);
        Http::preventStrayRequests();

        $order = $this->createPendingOrder();
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$order->order_number.'/status' => Http::response([
                'order_id' => $order->order_number,
                'gross_amount' => '1000.00',
                'currency' => 'IDR',
                'transaction_status' => 'settlement',
            ]),
        ]);

        $response = $this->postJson(route('midtrans.notifications'), $this->notificationFor($order));

        $response->assertOk()->assertExactJson(['received' => true]);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);
    }

    public function test_browser_return_query_does_not_mark_an_order_paid_without_midtrans_verification(): void
    {
        $order = $this->createPendingOrder();

        $this->actingAs($order->user)
            ->get(route('orders.payment', $order).'?transaction_status=settlement')
            ->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
        ]);
    }

    public function test_payment_refresh_marks_a_verified_payment_paid_and_displays_its_invoice(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
        ]);
        Http::preventStrayRequests();

        $order = $this->createPendingOrderWithProduct();
        $item = $order->items()->firstOrFail();
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$order->order_number.'/status' => Http::response([
                'order_id' => $order->order_number,
                'gross_amount' => '1000.00',
                'currency' => 'IDR',
                'transaction_status' => 'settlement',
            ]),
        ]);

        $this->actingAs($order->user)
            ->post(route('orders.payment.refresh', $order))
            ->assertOk()
            ->assertExactJson(['payment_status' => 'paid']);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);

        $this->get(route('orders.payment', $order))
            ->assertOk()
            ->assertSeeText('Invoice Pembayaran')
            ->assertSeeText('Status: Sukses')
            ->assertDontSeeText('Status: Pending')
            ->assertSeeText($item->product_name)
            ->assertSeeText('2 × Rp 500')
            ->assertSeeText('Rp 1.000');

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSeeText('Pembayaran: Sukses');
        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSeeText('Pembayaran Sukses');
    }

    public function test_payment_refresh_uses_midtrans_status_instead_of_redirect_query(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
        ]);
        Http::preventStrayRequests();

        $order = $this->createPendingOrder();
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$order->order_number.'/status' => Http::response([
                'order_id' => $order->order_number,
                'gross_amount' => '1000.00',
                'currency' => 'IDR',
                'transaction_status' => 'pending',
            ]),
        ]);

        $this->actingAs($order->user)
            ->post(route('orders.payment.refresh', $order).'?transaction_status=settlement')
            ->assertOk()
            ->assertExactJson(['payment_status' => 'pending']);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
    }

    public function test_successful_payment_redeems_a_reserved_voucher(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
            'services.midtrans.signature_key' => self::SIGNATURE_KEY,
        ]);
        Http::preventStrayRequests();

        $order = $this->createPendingOrder();
        $order->update([
            'total' => '900.00',
            'discount_total' => '100.00',
        ]);
        $voucher = Voucher::query()->create([
            'code' => 'MIDTRANS100',
            'discount_type' => 'fixed',
            'discount_value' => '100.00',
            'minimum_subtotal' => '0.00',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'maximum_per_user' => 1,
            'is_active' => true,
        ]);
        $order->update(['voucher_id' => $voucher->id]);
        $order->voucherRedemption()->create([
            'voucher_id' => $voucher->id,
            'user_id' => $order->user_id,
            'discount_amount' => '100.00',
            'status' => 'reserved',
        ]);
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$order->order_number.'/status' => Http::response([
                'order_id' => $order->order_number,
                'gross_amount' => '900.00',
                'currency' => 'IDR',
                'transaction_status' => 'settlement',
            ]),
        ]);

        $this->postJson(route('midtrans.notifications'), $this->notificationFor($order))
            ->assertOk();

        $this->assertDatabaseHas('voucher_redemptions', [
            'order_id' => $order->id,
            'status' => 'redeemed',
        ]);
    }

    public function test_notification_rejects_invalid_signature_without_contacting_midtrans(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
            'services.midtrans.signature_key' => self::SIGNATURE_KEY,
        ]);
        Http::preventStrayRequests();

        $order = $this->createPendingOrder();
        $notification = $this->notificationFor($order);
        $notification['signature_key'] = str_repeat('0', 128);

        $this->postJson(route('midtrans.notifications'), $notification)
            ->assertForbidden();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
    }

    public function test_notification_is_rejected_when_signature_secret_is_not_configured(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
            'services.midtrans.signature_key' => null,
        ]);
        Http::preventStrayRequests();

        $order = $this->createPendingOrder();

        $this->postJson(route('midtrans.notifications'), $this->notificationFor($order))
            ->assertForbidden();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
        ]);
    }

    public function test_notification_does_not_update_an_order_when_midtrans_amount_does_not_match(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
            'services.midtrans.signature_key' => self::SIGNATURE_KEY,
        ]);
        Http::preventStrayRequests();

        $order = $this->createPendingOrder();
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$order->order_number.'/status' => Http::response([
                'order_id' => $order->order_number,
                'gross_amount' => '999.00',
                'currency' => 'IDR',
                'transaction_status' => 'settlement',
            ]),
        ]);

        $this->postJson(route('midtrans.notifications'), $this->notificationFor($order))
            ->assertUnprocessable();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
    }

    public function test_expired_notification_cancels_order_and_restores_stock_once(): void
    {
        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
            'services.midtrans.signature_key' => self::SIGNATURE_KEY,
        ]);
        Http::preventStrayRequests();

        $order = $this->createPendingOrderWithProduct();
        $product = Product::query()->findOrFail($order->items()->firstOrFail()->product_id);
        $voucher = Voucher::query()->create([
            'code' => 'EXPIRED100',
            'discount_type' => 'fixed',
            'discount_value' => '100.00',
            'minimum_subtotal' => '0.00',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'maximum_per_user' => 1,
            'is_active' => true,
        ]);
        $order->update(['voucher_id' => $voucher->id]);
        $order->voucherRedemption()->create([
            'voucher_id' => $voucher->id,
            'user_id' => $order->user_id,
            'discount_amount' => '100.00',
            'status' => 'reserved',
        ]);
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$order->order_number.'/status' => Http::response([
                'order_id' => $order->order_number,
                'gross_amount' => '1000.00',
                'currency' => 'IDR',
                'transaction_status' => 'expire',
            ]),
        ]);
        $notification = $this->notificationFor($order);

        $this->postJson(route('midtrans.notifications'), $notification)->assertOk();
        $this->postJson(route('midtrans.notifications'), $notification)->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'expired',
            'status' => 'cancelled',
        ]);
        $this->assertSame(5, $product->fresh()->stock);
        $this->assertDatabaseHas('voucher_redemptions', [
            'order_id' => $order->id,
            'status' => 'released',
        ]);
    }

    public function test_customer_cannot_view_another_users_payment_status(): void
    {
        $order = $this->createPendingOrder();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->get(route('orders.payment', $order))
            ->assertNotFound();

        $this->post(route('orders.payment.refresh', $order))
            ->assertNotFound();
    }

    public function test_admin_cannot_cancel_an_order_with_an_active_payment_link(): void
    {
        $order = $this->createPendingOrder();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.orders.update', $order), ['status' => 'cancelled'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);
    }

    private function createPendingOrder(): Order
    {
        return Order::factory()->create([
            'total' => '1000.00',
            'payment_status' => 'pending',
            'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/demo-token',
        ]);
    }

    private function createPendingOrderWithProduct(): Order
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);
        $order = $user->orders()->create([
            'order_number' => 'RH-EXPIRY-0001',
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/demo-token',
            'total' => '1000.00',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'unit_price' => '500.00',
            'line_total' => '1000.00',
        ]);

        return $order;
    }

    /**
     * @return array<string, string>
     */
    private function notificationFor(Order $order): array
    {
        $notification = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => (string) $order->total,
        ];
        $notification['signature_key'] = hash(
            'sha512',
            $notification['order_id'].$notification['status_code'].$notification['gross_amount'].self::SIGNATURE_KEY,
        );

        return $notification;
    }
}
