<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\Voucher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FolkShopTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_storefront_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('FolkShop')->assertSee('Promo Terbatas');

        $this->get('/products')->assertOk()->assertSee('Filter Pencarian');

        $this->get('/products?q=Kopi&category=kopi-kuliner&min_price=50000&max_price=200000&sort=price_asc')
            ->assertOk()
            ->assertSee('Kopi Arabika Gayo');

        $product = Product::where('slug', 'headphone-wireless-anc-studio-folk-s2')->firstOrFail();
        $this->get(route('catalog.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name);

        $store = Store::where('slug', 'nusantara-craft-living')->firstOrFail();
        $this->get(route('stores.show', $store->slug))
            ->assertOk()
            ->assertSee($store->name);
    }

    public function test_user_can_register_as_seller_and_store_is_created(): void
    {
        $response = $this->post('/register', [
            'name' => 'Willy Marcelius Baru',
            'email' => 'willy.baru@folkshop.id',
            'phone' => '081299998888',
            'role' => 'seller',
            'store_name' => 'Studio Keramik Willy',
            'store_city' => 'Malang',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('seller.dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'willy.baru@folkshop.id', 'role' => 'seller']);
        $this->assertDatabaseHas('stores', ['name' => 'Studio Keramik Willy', 'city' => 'Malang']);
    }

    public function test_rbac_protects_admin_and_seller_routes(): void
    {
        $customer = User::where('email', 'rennard@folkshop.id')->firstOrFail();
        $seller = User::where('email', 'willy@folkshop.id')->firstOrFail();
        $admin = User::where('email', 'admin@folkshop.id')->firstOrFail();

        // Guest redirected to login
        $this->get('/cart')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/seller/dashboard')->assertRedirect('/login');

        // Customer denied seller & admin
        $this->actingAs($customer)->get('/seller/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();

        // Seller allowed seller dashboard, denied admin
        $this->actingAs($seller)->get('/seller/dashboard')->assertOk()->assertSee('Dashboard Toko');
        $this->actingAs($seller)->get('/admin/dashboard')->assertForbidden();

        // Admin allowed admin dashboard, denied seller
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('Dashboard Administrator');
        $this->actingAs($admin)->get('/seller/dashboard')->assertForbidden();
    }

    public function test_full_multistore_cart_checkout_payment_shipping_completion_and_review_flow(): void
    {
        $customer = User::where('email', 'rennard@folkshop.id')->firstOrFail();
        $seller1 = User::where('email', 'willy@folkshop.id')->firstOrFail();

        $prodStore1 = Product::where('slug', 'kopi-arabika-gayo-honey-process-250g')->firstOrFail();
        $prodStore2 = Product::where('slug', 'charger-gan-65w-3-port-fast-charging')->firstOrFail();

        $initialStock1 = $prodStore1->stock;
        $initialStock2 = $prodStore2->stock;
        $initialSold1 = $prodStore1->sold_count;

        // Clear seeded cart first
        $customer->cartItems()->delete();

        // Add items from 2 stores
        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $prodStore1->id,
            'quantity' => 2,
            'action' => 'cart',
        ])->assertRedirect();

        $this->actingAs($customer)->post(route('cart.store'), [
            'product_id' => $prodStore2->id,
            'quantity' => 1,
            'action' => 'cart',
        ])->assertRedirect();

        $this->actingAs($customer)->get('/cart')->assertOk()->assertSee($prodStore1->name)->assertSee($prodStore2->name);

        // Validate voucher endpoint
        $this->actingAs($customer)->postJson(route('checkout.validate-voucher'), [
            'code' => 'FOLK10',
            'subtotal' => 395000,
        ])->assertOk()->assertJson(['valid' => true]);

        // Process multi-store checkout
        $address = $customer->shippingAddresses()->firstOrFail();
        $this->actingAs($customer)->post(route('checkout.process'), [
            'address_mode' => 'saved',
            'shipping_address_id' => $address->id,
            'shipping_methods' => [
                $prodStore1->store_id => 'reguler',
                $prodStore2->store_id => 'hemat',
            ],
            'notes' => [
                $prodStore1->store_id => 'Packing rapi ya',
            ],
            'payment_method' => 'qris',
            'voucher_code' => 'FOLK10',
        ])->assertRedirect(route('orders.index'));

        // Verify atomic stock decrement & 2 split orders
        $this->assertEquals($initialStock1 - 2, $prodStore1->fresh()->stock);
        $this->assertEquals($initialStock2 - 1, $prodStore2->fresh()->stock);
        $this->assertEquals(0, $customer->cartItems()->count());

        $order1 = Order::where('user_id', $customer->id)
            ->where('store_id', $prodStore1->store_id)
            ->latest('id')
            ->firstOrFail();

        $this->assertEquals(Order::STATUS_PENDING_PAYMENT, $order1->status);
        $this->assertGreaterThan(0, (float) $order1->discount_amount);

        // Customer simulates instant payment
        $this->actingAs($customer)->post(route('orders.simulate-pay', $order1->order_code))
            ->assertRedirect(route('orders.show', $order1->order_code));

        $this->assertEquals(Order::STATUS_PROCESSING, $order1->fresh()->status);
        $this->assertEquals(Payment::STATUS_PAID, $order1->payment->fresh()->status);

        // Seller ships order with tracking number
        $this->actingAs($seller1)->patch(route('seller.orders.status', $order1), [
            'action' => 'ship',
            'tracking_number' => 'JNT-TEST-998877',
        ])->assertRedirect(route('seller.orders.show', $order1));

        $this->assertEquals(Order::STATUS_SHIPPED, $order1->fresh()->status);
        $this->assertEquals('JNT-TEST-998877', $order1->fresh()->tracking_number);

        // Customer confirms received
        $this->actingAs($customer)->post(route('orders.confirm-received', $order1->order_code))
            ->assertRedirect(route('orders.show', $order1->order_code));

        $this->assertEquals(Order::STATUS_COMPLETED, $order1->fresh()->status);
        $this->assertEquals($initialSold1 + 2, $prodStore1->fresh()->sold_count);

        // Customer submits review
        $this->actingAs($customer)->post(route('orders.review', $order1->order_code), [
            'product_id' => $prodStore1->id,
            'rating' => 5,
            'comment' => 'Kopi segar, pengiriman cepat, mantap sekali!',
        ])->assertRedirect(route('orders.show', $order1->order_code));

        $this->assertDatabaseHas('reviews', [
            'order_id' => $order1->id,
            'product_id' => $prodStore1->id,
            'rating' => 5,
        ]);

        // Invoice renders
        $this->actingAs($customer)->get(route('orders.invoice', $order1->order_code))
            ->assertOk()
            ->assertSee($order1->order_code);
    }

    public function test_cancelling_order_restores_product_stock(): void
    {
        $customer = User::where('email', 'rennard@folkshop.id')->firstOrFail();
        $order = Order::where('user_id', $customer->id)
            ->where('status', Order::STATUS_PENDING_PAYMENT)
            ->with('items')
            ->firstOrFail();

        $item = $order->items->first();
        $product = Product::findOrFail($item->product_id);
        $stockBefore = $product->stock;

        $this->actingAs($customer)->post(route('orders.cancel', $order->order_code), [
            'cancel_reason' => 'Berubah pikiran',
        ])->assertRedirect(route('orders.show', $order->order_code));

        $this->assertEquals(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertEquals($stockBefore + $item->quantity, $product->fresh()->stock);
    }

    public function test_seller_can_crud_products_and_view_reports(): void
    {
        $seller = User::where('email', 'willy@folkshop.id')->firstOrFail();
        $category = Category::firstOrFail();

        // Create product
        $this->actingAs($seller)->post(route('seller.products.store'), [
            'category_id' => $category->id,
            'sku' => 'TEST-SKU-900',
            'name' => 'Vas Keramik Minimalis Terracotta',
            'short_description' => 'Vas handmade elegan untuk ruang tamu.',
            'description' => 'Vas keramik dibuat dengan tangan menggunakan tanah liat pilihan.',
            'price' => 145000,
            'original_price' => 190000,
            'stock' => 15,
            'weight_grams' => 600,
            'is_active' => 1,
            'is_flash_sale' => 1,
        ])->assertRedirect(route('seller.products.index'));

        $product = Product::where('sku', 'TEST-SKU-900')->firstOrFail();

        // Update product
        $this->actingAs($seller)->put(route('seller.products.update', $product), [
            'category_id' => $category->id,
            'sku' => 'TEST-SKU-900',
            'name' => 'Vas Keramik Terracotta Premium',
            'short_description' => 'Updated',
            'description' => 'Deskripsi produk yang telah diperbarui dengan sangat lengkap.',
            'price' => 155000,
            'stock' => 20,
            'weight_grams' => 650,
            'is_active' => 1,
        ])->assertRedirect(route('seller.products.index'));

        $this->assertEquals(20, $product->fresh()->stock);

        // Delete product (soft delete)
        $this->actingAs($seller)->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'));
        $this->assertSoftDeleted('products', ['id' => $product->id]);

        // Reports & CSV export
        $this->actingAs($seller)->get(route('seller.reports.index'))->assertOk()->assertSee('Laporan Penjualan Toko');
        $this->actingAs($seller)->get(route('seller.reports.export'))->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_manage_categories_vouchers_payments_users_and_reports(): void
    {
        $admin = User::where('email', 'admin@folkshop.id')->firstOrFail();

        // Category CRUD
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Perlengkapan Hewan',
            'icon' => 'bi-heart',
            'description' => 'Makanan & aksesori hewan peliharaan.',
            'sort_order' => 9,
            'is_active' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $newCat = Category::where('name', 'Perlengkapan Hewan')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $newCat))
            ->assertRedirect(route('admin.categories.index'));

        // Category in use cannot be deleted
        $usedCat = Category::whereHas('products')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $usedCat))
            ->assertSessionHas('error');

        // Voucher CRUD
        $this->actingAs($admin)->post(route('admin.vouchers.store'), [
            'code' => 'SUPER30',
            'name' => 'Diskon Super 30rb',
            'type' => 'fixed',
            'value' => 30000,
            'min_purchase' => 200000,
            'quota' => 50,
            'is_active' => 1,
        ])->assertRedirect(route('admin.vouchers.index'));
        $this->assertDatabaseHas('vouchers', ['code' => 'SUPER30']);

        // Payment approval
        $waitingPayment = Payment::where('status', Payment::STATUS_WAITING)->firstOrFail();
        $this->actingAs($admin)->post(route('admin.payments.approve', $waitingPayment))
            ->assertRedirect();
        $this->assertEquals(Payment::STATUS_PAID, $waitingPayment->fresh()->status);
        $this->assertEquals(Order::STATUS_PROCESSING, $waitingPayment->order->fresh()->status);

        // Admin Reports & CSV export
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk()->assertSee('Laporan Penjualan Platform');
        $this->actingAs($admin)->get(route('admin.reports.export'))->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_customer_can_manage_addresses_wishlist_and_profile(): void
    {
        $customer = User::where('email', 'rennard@folkshop.id')->firstOrFail();
        $product = Product::firstOrFail();

        // Wishlist toggle on & off
        $this->actingAs($customer)->post(route('wishlist.toggle', $product))->assertRedirect();
        $this->actingAs($customer)->get(route('wishlist.index'))->assertOk();

        // Address full CRUD (Create, Update, Set Default, Delete)
        $this->actingAs($customer)->post(route('account.addresses.store'), [
            'label' => 'Studio Baru',
            'recipient_name' => 'Rennard Filbert Tanjaya',
            'phone' => '081355550001',
            'address_line' => 'Jl. Raya Darmo No. 100',
            'city' => 'Surabaya',
            'province' => 'Jawa Timur',
            'postal_code' => '60264',
        ])->assertRedirect(route('account.addresses.index'));

        $address = $customer->shippingAddresses()->where('label', 'Studio Baru')->firstOrFail();

        $this->actingAs($customer)->put(route('account.addresses.update', $address), [
            'label' => 'Studio Utama',
            'recipient_name' => 'Rennard Filbert Tanjaya',
            'phone' => '081355550001',
            'address_line' => 'Jl. Raya Darmo No. 105',
            'city' => 'Surabaya',
            'province' => 'Jawa Timur',
            'postal_code' => '60264',
            'is_default' => 1,
        ])->assertRedirect(route('account.addresses.index'));

        $this->assertEquals('Studio Utama', $address->fresh()->label);
        $this->assertTrue($address->fresh()->is_default);

        $this->actingAs($customer)->delete(route('account.addresses.destroy', $address))
            ->assertRedirect(route('account.addresses.index'));
        $this->assertDatabaseMissing('shipping_addresses', ['id' => $address->id]);

        // Profile update
        $this->actingAs($customer)->put(route('account.profile.update'), [
            'name' => 'Rennard Filbert Tanjaya',
            'phone' => '081355559999',
        ])->assertRedirect();
        $this->assertEquals('081355559999', $customer->fresh()->phone);
    }

    public function test_admin_can_toggle_store_status_and_reject_payment(): void
    {
        $admin = User::where('email', 'admin@folkshop.id')->firstOrFail();
        $store = Store::firstOrFail();
        $wasVerified = $store->is_verified;

        $this->actingAs($admin)->patch(route('admin.stores.verify', $store))->assertRedirect();
        $this->assertEquals(! $wasVerified, $store->fresh()->is_verified);

        $this->actingAs($admin)->patch(route('admin.stores.status', $store))->assertRedirect();
        $this->assertEquals('suspended', $store->fresh()->status);

        $payment = Payment::where('status', Payment::STATUS_WAITING)->firstOrFail();
        $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'notes' => 'Nominal transfer tidak sesuai.',
        ])->assertRedirect();
        $this->assertEquals(Payment::STATUS_REJECTED, $payment->fresh()->status);
    }
}
