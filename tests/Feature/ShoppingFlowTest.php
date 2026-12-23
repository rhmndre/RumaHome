<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShoppingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_available_products(): void
    {
        $product = Product::factory()->create([
            'name' => 'Meja Ruang Tamu',
            'is_active' => true,
        ]);
        Product::factory()->create(['is_active' => false]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText($product->name);
    }

    public function test_catalog_product_cart_and_checkout_pages_render(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Lampu Meja',
            'stock' => 5,
            'is_active' => true,
        ]);
        $user->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSeeText($product->name);
        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSeeText($product->name);
        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText($product->name);
        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSeeText('Checkout');
    }

    public function test_customer_checkout_creates_order_and_decreases_stock(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.is_production' => true,
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'sandbox-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token',
            ], 201),
        ]);

        $user = User::factory()->create(['role' => 'customer']);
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

        $response->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token')
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'customer_email' => $user->email,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token',
            'total' => '2500.00',
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => '1250.00',
            'line_total' => '2500.00',
        ]);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseEmpty('cart_items');
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            && $request['transaction_details']['gross_amount'] === 2500
            && $request['transaction_details']['order_id'] !== ''
            && $request['item_details'] === [[
                'id' => (string) $product->id,
                'price' => 1250,
                'quantity' => 2,
                'name' => $product->name,
            ]]);
    }

    public function test_checkout_rejects_insufficient_stock_without_creating_an_order(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'stock' => 1,
            'is_active' => true,
        ]);
        $user->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)
            ->from(route('checkout.index'))
            ->post(route('checkout.store'), [
                'phone' => '08123456789',
                'shipping_address' => 'Jl. Merdeka No. 1',
            ]);

        $response->assertRedirectBackWithErrors('cart');
        $this->assertDatabaseEmpty('orders');
        $this->assertSame(1, $product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_customer_cannot_update_another_users_cart_item(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);
        $cartItem = $owner->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($otherUser)
            ->patch(route('cart.update', $cartItem), ['quantity' => 4])
            ->assertNotFound();

        $this->assertSame(1, $cartItem->fresh()->quantity);
    }
}
