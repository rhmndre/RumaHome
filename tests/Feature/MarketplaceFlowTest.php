<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class MarketplaceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_one_parent_order_and_one_child_order_per_store(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.is_production' => true,
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'marketplace-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/marketplace-token',
            ], 201),
        ]);

        $customer = User::factory()->create();
        $firstStore = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']), 'Toko Pertama');
        $secondStore = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']), 'Toko Kedua');
        $firstProduct = $firstStore->products()->create(Product::factory()->make([
            'name' => 'Kursi Kayu',
            'price' => '1000.00',
            'stock' => 5,
        ])->getAttributes());
        $secondProduct = $secondStore->products()->create(Product::factory()->make([
            'name' => 'Lampu Meja',
            'price' => '500.00',
            'stock' => 5,
        ])->getAttributes());
        $customer->cartItems()->createMany([
            ['product_id' => $firstProduct->id, 'quantity' => 2],
            ['product_id' => $secondProduct->id, 'quantity' => 1],
        ]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
        ]);

        $response->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/marketplace-token');
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'total' => '2500.00',
            'payment_status' => 'pending',
        ]);
        $this->assertDatabaseCount('seller_orders', 2);
        $this->assertDatabaseHas('seller_orders', [
            'store_id' => $firstStore->id,
            'subtotal' => '2000.00',
        ]);
        $this->assertDatabaseHas('seller_orders', [
            'store_id' => $secondStore->id,
            'subtotal' => '500.00',
        ]);
        $this->assertDatabaseCount('order_items', 2);
        $this->assertSame(3, $firstProduct->fresh()->stock);
        $this->assertSame(4, $secondProduct->fresh()->stock);
        Http::assertSent(fn (Request $request): bool => $request['transaction_details']['gross_amount'] === 2500
            && $request['item_details'] === [
                [
                    'id' => (string) $firstProduct->id,
                    'price' => 1000,
                    'quantity' => 2,
                    'name' => 'Kursi Kayu',
                ],
                [
                    'id' => (string) $secondProduct->id,
                    'price' => 500,
                    'quantity' => 1,
                    'name' => 'Lampu Meja',
                ],
            ]);
    }

    public function test_admin_verification_promotes_seller_and_suspended_store_can_be_reactivated(): void
    {
        $seller = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($seller)->post(route('seller.apply.store'), [
            'name' => 'Rumah Rapi',
            'description' => 'Perlengkapan rumah',
            'address' => 'Jl. Melati No. 3',
        ])->assertRedirect(route('seller.apply'));

        $store = $seller->store()->firstOrFail();
        $this->assertSame('pending', $store->status);
        $this->assertSame('customer', $seller->fresh()->role);
        $this->actingAs($seller)->get(route('seller.dashboard'))->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('admin.stores.update', $store), ['status' => 'verified'])
            ->assertRedirect(route('admin.stores.index'));

        $this->assertSame('seller', $seller->fresh()->role);
        $this->assertSame('verified', $store->fresh()->status);
        $this->actingAs($seller->fresh())->get(route('seller.dashboard'))->assertOk();

        $this->actingAs($admin)
            ->patch(route('admin.stores.update', $store), ['status' => 'suspended'])
            ->assertRedirect(route('admin.stores.index'));
        $this->actingAs($seller)->get(route('seller.dashboard'))->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('admin.stores.update', $store), ['status' => 'verified'])
            ->assertRedirect(route('admin.stores.index'));

        $this->assertSame('seller', $seller->fresh()->role);
        $this->assertSame('verified', $store->fresh()->status);
    }

    public function test_seller_cannot_update_another_stores_product(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $this->createVerifiedStore($seller, 'Toko Saya');
        $otherStore = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']), 'Toko Lain');
        $product = $otherStore->products()->create(Product::factory()->make([
            'name' => 'Rak Buku',
        ])->getAttributes());

        $this->actingAs($seller)
            ->put(route('seller.products.update', $product), [
                'category_id' => $product->category_id,
                'name' => 'Produk Diubah',
                'price' => '1500.00',
                'stock' => 10,
                'is_active' => '1',
            ])
            ->assertNotFound();

        $this->assertSame('Rak Buku', $product->fresh()->name);
    }

    public function test_seller_cannot_update_another_stores_order(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $this->createVerifiedStore($seller, 'Toko Saya');
        $otherStore = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']), 'Toko Lain');
        $order = Order::factory()->create(['payment_status' => 'paid']);
        $sellerOrder = $otherStore->sellerOrders()->create([
            'order_id' => $order->id,
            'order_number' => 'RH-S-OTHER-0001',
            'subtotal' => $order->total,
            'status' => 'processing',
        ]);

        $this->actingAs($seller)
            ->patch(route('seller.orders.update', $sellerOrder), [
                'status' => 'shipped',
                'carrier' => 'Kurir',
                'tracking_number' => 'RESI-123',
            ])
            ->assertNotFound();

        $this->assertSame('processing', $sellerOrder->fresh()->status);
    }

    public function test_seller_cannot_process_an_unpaid_order_or_regress_a_shipped_order(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $store = $this->createVerifiedStore($seller, 'Toko Saya');
        $unpaidOrder = Order::factory()->create(['payment_status' => 'pending']);
        $pendingSellerOrder = $this->createSellerOrder($store, $unpaidOrder, 'pending', 'RH-S-UNPAID-0001');

        $this->actingAs($seller)
            ->patch(route('seller.orders.update', $pendingSellerOrder), ['status' => 'processing'])
            ->assertSessionHasErrors('status');
        $this->assertSame('pending', $pendingSellerOrder->fresh()->status);

        $paidOrder = Order::factory()->create(['payment_status' => 'paid']);
        $shippedSellerOrder = $this->createSellerOrder($store, $paidOrder, 'shipped', 'RH-S-SHIPPED-0001');

        $this->actingAs($seller)
            ->patch(route('seller.orders.update', $shippedSellerOrder), ['status' => 'processing'])
            ->assertSessionHasErrors('status');

        $this->assertSame('shipped', $shippedSellerOrder->fresh()->status);
    }

    public function test_checkout_rejects_products_from_unverified_stores(): void
    {
        $customer = User::factory()->create();
        $pendingStore = $customer->store()->create([
            'name' => 'Toko Menunggu',
            'slug' => 'toko-menunggu',
            'address' => 'Jl. Mawar No. 5',
            'status' => 'pending',
        ]);
        $product = $pendingStore->products()->create(Product::factory()->make([
            'stock' => 5,
        ])->getAttributes());
        $customer->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)
            ->from(route('checkout.index'))
            ->post(route('checkout.store'), [
                'phone' => '08123456789',
                'shipping_address' => 'Jl. Merdeka No. 1',
            ])
            ->assertRedirectBackWithErrors('cart');

        $this->assertDatabaseEmpty('orders');
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_deleting_a_seller_does_not_turn_their_products_into_platform_listings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seller = User::factory()->create(['role' => 'seller']);
        $store = $this->createVerifiedStore($seller, 'Toko Dihapus');
        $product = $store->products()->create(Product::factory()->make()->getAttributes());

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $seller))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('stores', ['id' => $store->id]);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_expired_parent_payment_cancels_child_orders_and_restores_each_products_stock_once(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.signature_key' => 'SB-Mid-signature-test-key',
        ]);
        Http::preventStrayRequests();

        $customer = User::factory()->create();
        $store = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']), 'Toko Pengiriman');
        $product = $store->products()->create(Product::factory()->make([
            'stock' => 3,
        ])->getAttributes());
        $product->decrement('stock', 2);

        $order = $customer->orders()->create([
            'order_number' => 'RH-EXPIRY-0001',
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'status' => 'pending',
            'total' => '2000.00',
            'payment_status' => 'pending',
        ]);
        $sellerOrder = $this->createSellerOrder($store, $order, 'pending', 'RH-S-EXPIRY-0001');
        $order->items()->create([
            'seller_order_id' => $sellerOrder->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'unit_price' => '1000.00',
            'line_total' => '2000.00',
        ]);
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$order->order_number.'/status' => Http::response([
                'order_id' => $order->order_number,
                'gross_amount' => '2000.00',
                'currency' => 'IDR',
                'transaction_status' => 'expire',
            ]),
        ]);
        $notification = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '2000.00',
        ];
        $notification['signature_key'] = hash(
            'sha512',
            $notification['order_id'].$notification['status_code'].$notification['gross_amount'].'SB-Mid-signature-test-key',
        );

        $this->postJson(route('midtrans.notifications'), $notification)->assertOk();
        $this->postJson(route('midtrans.notifications'), $notification)->assertOk();

        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame('cancelled', $sellerOrder->fresh()->status);
        $this->assertSame('expired', $order->fresh()->payment_status);
    }

    private function createVerifiedStore(User $owner, string $name): Store
    {
        return $owner->store()->create([
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'address' => 'Jl. Kenanga No. 1',
            'status' => 'verified',
        ]);
    }

    private function createSellerOrder(Store $store, Order $order, string $status, string $orderNumber): SellerOrder
    {
        return $store->sellerOrders()->create([
            'order_id' => $order->id,
            'order_number' => $orderNumber,
            'subtotal' => $order->total,
            'status' => $status,
        ]);
    }
}
