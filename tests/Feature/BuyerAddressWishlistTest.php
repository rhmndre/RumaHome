<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BuyerAddressWishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_shipping_address_becomes_default_and_new_default_replaces_it(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('addresses.store'), $this->addressData([
            'label' => 'Rumah',
        ]))->assertRedirect(route('addresses.index'));
        $firstAddress = $user->shippingAddresses()->firstOrFail();
        $this->assertTrue($firstAddress->is_default);

        $this->actingAs($user)->post(route('addresses.store'), $this->addressData([
            'label' => 'Kantor',
            'is_default' => '1',
        ]))->assertRedirect(route('addresses.index'));

        $this->assertFalse($firstAddress->fresh()->is_default);
        $this->assertTrue($user->shippingAddresses()->where('label', 'Kantor')->firstOrFail()->is_default);
        $this->assertSame(1, $user->shippingAddresses()->where('is_default', true)->count());
    }

    public function test_deleting_the_default_address_assigns_the_next_address_as_default(): void
    {
        $user = User::factory()->create();
        $defaultAddress = $user->shippingAddresses()->create($this->addressData([
            'label' => 'Rumah',
            'is_default' => true,
        ]));
        $otherAddress = $user->shippingAddresses()->create($this->addressData([
            'label' => 'Kantor',
        ]));

        $this->actingAs($user)
            ->delete(route('addresses.destroy', $defaultAddress))
            ->assertRedirect(route('addresses.index'));

        $this->assertDatabaseMissing('shipping_addresses', ['id' => $defaultAddress->id]);
        $this->assertTrue($otherAddress->fresh()->is_default);
    }

    public function test_buyer_cannot_update_another_users_shipping_address(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $address = $owner->shippingAddresses()->create($this->addressData([
            'label' => 'Milik pemilik',
        ]));

        $this->actingAs($otherUser)
            ->put(route('addresses.update', $address), $this->addressData([
                'label' => 'Diubah pihak lain',
            ]))
            ->assertNotFound();

        $this->assertSame('Milik pemilik', $address->fresh()->label);
    }

    public function test_checkout_uses_saved_address_and_snapshots_recipient_details(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'saved-address-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/saved-address-token',
            ], 201),
        ]);

        $user = User::factory()->create();
        $address = $user->shippingAddresses()->create($this->addressData([
            'recipient_name' => 'Penerima Barang',
            'phone' => '081111222333',
            'address_line' => 'Jl. Anggrek No. 8',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40123',
            'is_default' => true,
        ]));
        $product = Product::factory()->create(['price' => '7500.00', 'stock' => 3]);
        $user->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_address_id' => $address->id,
        ])->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/saved-address-token');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'shipping_recipient_name' => 'Penerima Barang',
            'phone' => '081111222333',
            'shipping_address' => 'Jl. Anggrek No. 8, Bandung, Jawa Barat, 40123',
        ]);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions');
    }

    public function test_buyer_can_save_and_remove_available_products_from_wishlist(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Lampu Baca',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->from(route('products.show', $product))
            ->post(route('wishlist.store', $product))
            ->assertRedirect(route('products.show', $product));
        $this->actingAs($user)
            ->post(route('wishlist.store', $product))
            ->assertRedirect();

        $this->assertDatabaseCount('wishlist_items', 1);
        $this->actingAs($user)
            ->get(route('wishlist.index'))
            ->assertOk()
            ->assertSeeText('Lampu Baca');
        $this->actingAs($user)
            ->delete(route('wishlist.destroy', $product))
            ->assertRedirect();

        $this->assertDatabaseEmpty('wishlist_items');
    }

    public function test_guest_is_redirected_to_login_from_buyer_only_pages(): void
    {
        $this->get(route('addresses.index'))->assertRedirect(route('login'));
        $this->get(route('wishlist.index'))->assertRedirect(route('login'));
    }

    public function test_unverified_store_products_cannot_be_added_to_wishlist(): void
    {
        $user = User::factory()->create();
        $seller = User::factory()->create();
        $store = $seller->store()->create([
            'name' => 'Toko Menunggu',
            'slug' => 'toko-menunggu-wishlist',
            'address' => 'Jl. Melati No. 1',
            'status' => 'pending',
        ]);
        $product = $store->products()->create(Product::factory()->make()->getAttributes());

        $this->actingAs($user)
            ->post(route('wishlist.store', $product))
            ->assertNotFound();

        $this->assertDatabaseEmpty('wishlist_items');
    }

    /**
     * @return array<string, mixed>
     */
    private function addressData(array $overrides = []): array
    {
        return [
            'label' => 'Alamat rumah',
            'recipient_name' => 'Nama Penerima',
            'phone' => '08123456789',
            'address_line' => 'Jl. Mawar No. 1',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '10110',
            ...$overrides,
        ];
    }
}
