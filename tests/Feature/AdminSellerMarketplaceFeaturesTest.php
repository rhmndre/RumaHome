<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminSellerMarketplaceFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_seller_product_is_pending_moderation_and_hidden_from_catalog(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $store = $this->createVerifiedStore($seller);
        $category = Category::factory()->create();

        $this->actingAs($seller)
            ->post(route('seller.products.store'), [
                'category_id' => $category->id,
                'name' => 'Produk Menunggu Persetujuan',
                'description' => 'Deskripsi produk',
                'price' => '25000.00',
                'stock' => 5,
                'is_active' => '1',
            ])
            ->assertRedirect(route('seller.products.index'));

        $product = $store->products()->firstOrFail();
        $this->assertSame('pending', $product->moderation_status);
        $this->get(route('products.index'))->assertOk()->assertDontSeeText('Produk Menunggu Persetujuan');
        $this->get(route('products.show', $product))->assertNotFound();
    }

    public function test_admin_approves_seller_product_before_publication_and_can_feature_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create([
            'name' => 'Meja Belajar Pilihan',
            'moderation_status' => 'pending',
        ]);

        $this->get(route('products.show', $product))->assertNotFound();

        $this->actingAs($admin)
            ->patch(route('admin.products.moderation.update', $product), [
                'moderation_status' => 'approved',
            ])
            ->assertRedirect(route('admin.products.index'));
        $this->patch(route('admin.products.featured.update', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame('approved', $product->fresh()->moderation_status);
        $this->assertTrue($product->fresh()->is_featured);
        $this->get(route('products.show', $product))->assertOk();
        $this->get(route('home'))->assertOk()->assertSeeText('Meja Belajar Pilihan');
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'product.moderated',
            'subject_id' => $product->id,
        ]);
    }

    public function test_seller_campaign_submission_requires_admin_approval_before_public_display(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $store = $this->createVerifiedStore($seller);
        $product = $store->products()->create(Product::factory()->make([
            'name' => 'Lampu Promosi',
        ])->getAttributes());
        $campaign = Campaign::query()->create([
            'name' => 'Rumah Nyaman',
            'description' => 'Pilihan produk rumah',
            'status' => 'active',
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addDay(),
        ]);

        $this->actingAs($seller)
            ->post(route('seller.campaigns.store'), [
                'campaign_id' => $campaign->id,
                'product_id' => $product->id,
            ])
            ->assertRedirect(route('seller.campaigns.index'));
        $submission = $campaign->submissions()->firstOrFail();
        $this->get(route('campaigns.index'))->assertOk()->assertDontSeeText('Lampu Promosi');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->patch(route('admin.campaigns.submissions.update', [$campaign, $submission]), [
                'status' => 'approved',
            ])
            ->assertRedirect(route('admin.campaigns.index'));

        $this->get(route('campaigns.index'))->assertOk()->assertSeeText('Lampu Promosi');
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'campaign_product.reviewed',
            'subject_id' => $submission->id,
        ]);
    }

    public function test_guest_can_filter_catalog_by_price_and_sort_order(): void
    {
        Product::factory()->create(['name' => 'Kursi Harga Rendah', 'price' => '100.00']);
        Product::factory()->create(['name' => 'Kursi Harga Tinggi', 'price' => '200.00']);

        $this->get(route('products.index', [
            'min_price' => 150,
            'max_price' => 250,
            'sort' => 'price_desc',
        ]))
            ->assertOk()
            ->assertSeeText('Kursi Harga Tinggi')
            ->assertDontSeeText('Kursi Harga Rendah');
    }

    public function test_admin_sales_report_shows_paid_order_totals_and_store_gross_subtotals(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $buyer = User::factory()->create();
        $store = $this->createVerifiedStore(User::factory()->create(['role' => 'seller']));
        $order = $buyer->orders()->create([
            'order_number' => 'RH-REPORT-1001',
            'customer_name' => $buyer->name,
            'customer_email' => $buyer->email,
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'status' => 'processing',
            'total' => '900.00',
            'discount_total' => '100.00',
            'payment_status' => 'paid',
        ]);
        $store->sellerOrders()->create([
            'order_id' => $order->id,
            'order_number' => 'RH-S-REPORT-1001',
            'subtotal' => '1000.00',
            'status' => 'processing',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSeeText('RH-REPORT-1001')
            ->assertSeeText('Rp 900')
            ->assertSeeText('Rp 1.000');
    }

    public function test_admin_can_render_campaign_voucher_report_and_audit_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.campaigns.index'))->assertOk();
        $this->get(route('admin.vouchers.index'))->assertOk();
        $this->get(route('admin.reports.index'))->assertOk();
        $this->get(route('admin.audit-logs.index'))->assertOk();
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
}
