<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private const TXID = 'a3f1c2d4e5b6a7980123456789abcdef0123456789abcdef0123456789abcdef';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        PaymentMethod::query()->where('code', 'usdt')->update(['wallet_address' => 'TDemoAddressNotRea1WaLLetDoNotPayx']);
        PaymentMethod::query()->where('code', 'btc')->update(['wallet_address' => 'bc1qdemo0notreal0wallet0donotpay0xx']);
    }

    private function checkout(array $overrides = []): \Illuminate\Testing\TestResponse
    {
        $product = Product::query()->where('slug', 'claude-coding-pro')->with('variants')->firstOrFail();

        return $this->post('/id/checkout', array_merge([
            'product' => $product->slug,
            'variant' => $product->variants->last()->id, // Pro, $39
            'quantity' => 1,
            'customer_name' => 'Joko Santoso',
            'email' => 'Joko@Example.com',
            'contact' => '@joko',
            'payment_method' => 'usdt',
        ], $overrides));
    }

    public function test_checkout_creates_an_order_with_a_unique_coin_amount(): void
    {
        $this->checkout()->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame(OrderStatus::AwaitingPayment, $order->status);
        $this->assertSame('39.00', (string) $order->total_usd);
        $this->assertSame('joko@example.com', $order->email);
        // 39 USDT + 0.01..0.99 offset
        $this->assertGreaterThan(3900, $order->coin_units);
        $this->assertLessThan(4000, $order->coin_units);
        $this->assertTrue($order->expires_at->between(now()->addMinutes(59), now()->addMinutes(61)));

        $this->get("/id/bayar/{$order->code}")->assertOk()
            ->assertSee($order->coinAmount())
            ->assertSee('TDemoAddressNotRea1WaLLetDoNotPayx')
            ->assertSee('Kirim hanya lewat jaringan TRC20.');
    }

    public function test_two_open_orders_never_share_an_amount(): void
    {
        $this->checkout();
        $this->checkout(['email' => 'other@example.com']);

        $amounts = Order::query()->pluck('coin_units');
        $this->assertCount(2, $amounts->unique());
    }

    public function test_btc_amount_uses_the_rate_and_eight_decimals(): void
    {
        $this->checkout(['payment_method' => 'btc']);
        $order = Order::query()->firstOrFail();

        // $39 / 95,000 = 0.00041052 BTC, plus 1..999 sat
        $this->assertSame(8, $order->coin_decimals);
        $this->assertGreaterThan(41052, $order->coin_units);
        $this->assertLessThanOrEqual(41052 + 999, $order->coin_units);
    }

    public function test_checkout_validation_errors_are_shown(): void
    {
        $this->from('/id/checkout?produk=claude-coding-pro')
            ->checkout(['email' => 'not-an-email', 'customer_name' => ''])
            ->assertSessionHasErrors(['email', 'customer_name']);

        $this->assertSame(0, Order::query()->count());

        // The redirected page renders the errors (regression: it used to 500).
        $this->followingRedirects()
            ->from('/id/checkout?produk=starter-bundle')
            ->post('/id/checkout', ['product' => 'starter-bundle', 'quantity' => 99, 'email' => 'x'])
            ->assertOk()
            ->assertSee('Periksa kembali formulirnya.');
    }

    public function test_methods_without_a_wallet_address_are_not_offered(): void
    {
        $this->checkout(['payment_method' => 'trx'])->assertSessionHasErrors('payment_method');
    }

    public function test_out_of_stock_quantity_is_refused(): void
    {
        Product::query()->where('slug', 'starter-bundle')->update(['stock' => 1]);

        $this->checkout(['product' => 'starter-bundle', 'variant' => null, 'quantity' => 2])
            ->assertSessionHasErrors('quantity');
    }

    public function test_buyer_uploads_proof_and_order_waits_for_verification(): void
    {
        $this->checkout();
        $order = Order::query()->firstOrFail();

        $this->post("/id/bayar/{$order->code}", [
            'proof' => UploadedFile::fake()->image('transfer.png', 600, 900),
            'txid' => '0x'.strtoupper(self::TXID),
            'payment_note' => 'Sudah kirim',
        ])->assertRedirect("/id/order/{$order->code}");

        $order->refresh();
        $this->assertSame(OrderStatus::AwaitingVerification, $order->status);
        $this->assertSame(strtoupper(self::TXID), $order->txid);
        Storage::disk('public')->assertExists($order->proof_path);
        $this->assertStringStartsWith('proofs/', $order->proof_path);
    }

    public function test_proof_validation(): void
    {
        $this->checkout();
        $order = Order::query()->firstOrFail();

        $this->post("/id/bayar/{$order->code}", [
            'proof' => UploadedFile::fake()->create('proof.pdf', 100, 'application/pdf'),
            'txid' => 'abc',
        ])->assertSessionHasErrors(['proof', 'txid']);

        $this->post("/id/bayar/{$order->code}", [
            'proof' => UploadedFile::fake()->image('big.jpg')->size(6000),
            'txid' => self::TXID,
        ])->assertSessionHasErrors('proof');
    }

    public function test_expired_orders_refuse_proofs(): void
    {
        $this->checkout();
        $order = Order::query()->firstOrFail();
        $order->update(['expires_at' => now()->subMinute()]);

        $this->post("/id/bayar/{$order->code}", ['proof' => UploadedFile::fake()->image('t.png'), 'txid' => self::TXID])
            ->assertRedirect("/id/bayar/{$order->code}");

        $this->assertSame(OrderStatus::Expired, $order->refresh()->status);
    }

    public function test_strangers_need_the_email_to_open_an_order(): void
    {
        $this->checkout();
        $order = Order::query()->firstOrFail();

        $this->flushSession();
        $this->get("/id/order/{$order->code}")->assertRedirect("/id/cek-order?kode={$order->code}");
        $this->post("/id/bayar/{$order->code}", ['proof' => UploadedFile::fake()->image('t.png'), 'txid' => self::TXID])->assertForbidden();

        $this->post('/id/cek-order', ['code' => strtolower($order->code), 'email' => 'wrong@example.com'])->assertSessionHasErrors('code');
        $this->post('/id/cek-order', ['code' => strtolower($order->code), 'email' => 'JOKO@example.com'])->assertRedirect("/id/order/{$order->code}");
        $this->get("/id/order/{$order->code}")->assertOk()->assertSee($order->code);
    }

    public function test_admin_approves_rejects_and_completes(): void
    {
        $this->checkout();
        $order = Order::query()->firstOrFail();
        $this->post("/id/bayar/{$order->code}", ['proof' => UploadedFile::fake()->image('t.png'), 'txid' => self::TXID]);

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        // Reject → buyer sees the reason and can upload again
        $this->actingAs($admin)->post("/admin/orders/{$order->code}/reject", ['reason' => 'Jumlah kurang 1 USDT.'])->assertRedirect();
        $this->assertSame(OrderStatus::Rejected, $order->refresh()->status);
        $this->get("/id/order/{$order->code}")->assertSee('Jumlah kurang 1 USDT.')->assertSee('Upload ulang bukti');
        $this->post("/id/bayar/{$order->code}", ['proof' => UploadedFile::fake()->image('t2.png'), 'txid' => self::TXID]);
        $this->assertSame(OrderStatus::AwaitingVerification, $order->refresh()->status);

        // Approve → paid, sold count grows
        $this->post("/admin/orders/{$order->code}/approve")->assertRedirect();
        $order->refresh();
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame(1, Product::query()->where('slug', 'claude-coding-pro')->value('sold_count'));

        // Approving twice does nothing
        $this->post("/admin/orders/{$order->code}/approve")->assertSessionHas('toast_type', 'error');
        $this->assertSame(1, Product::query()->where('slug', 'claude-coding-pro')->value('sold_count'));

        // Complete with delivery content
        $this->post("/admin/orders/{$order->code}/complete", ['delivery_note' => 'https://example.com/dl/abc'])->assertRedirect();
        $this->assertSame(OrderStatus::Completed, $order->refresh()->status);
        $this->get("/en/order/{$order->code}")->assertSee('https://example.com/dl/abc');

        // Home page now shows real stats and the masked recent order
        $this->get('/id')->assertSee('J***o')->assertSee('Total order');
    }

    public function test_admin_area_requires_an_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_login(): void
    {
        $admin = User::factory()->create(['email' => 'boss@example.com', 'password' => 'correct-horse-battery']);
        $admin->forceFill(['is_admin' => true])->save();

        $this->post('/admin/login', ['email' => 'boss@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'boss@example.com', 'password' => 'correct-horse-battery'])->assertRedirect('/admin');
    }

    public function test_every_admin_page_renders(): void
    {
        $this->checkout();
        $order = Order::query()->firstOrFail();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        $product = Product::query()->firstOrFail();
        foreach ([
            '/admin', '/admin/orders', '/admin/orders?status=awaiting_payment&q=ND', "/admin/orders/{$order->code}",
            '/admin/products', '/admin/products/create', "/admin/products/{$product->id}/edit",
            '/admin/categories', '/admin/categories/create', '/admin/categories/1/edit',
            '/admin/payment-methods', '/admin/payment-methods/1/edit',
            '/admin/testimonials', '/admin/testimonials/create',
            '/admin/faqs', '/admin/faqs/create', '/admin/faqs/1/edit',
            '/admin/settings',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_saves_a_product_with_translations_and_variants(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->post('/admin/products', [
            'price_usd' => '12.50',
            'cover_style' => 'gemini',
            'is_active' => '1',
            'translations' => [
                'id' => ['name' => 'Paket Uji', 'short_description' => 'Singkat', 'faq' => [['q' => 'Tanya?', 'a' => 'Jawab.']]],
                'en' => ['name' => 'Test Pack'],
                'zh' => ['name' => ''],
            ],
            'variants' => [
                ['name' => ['id' => 'Kecil', 'en' => 'Small'], 'price_usd' => '12.50'],
                ['name' => ['id' => 'Besar'], 'price_usd' => '20'],
            ],
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertRedirect();

        $product = Product::query()->where('slug', 'paket-uji')->with('translations', 'variants')->firstOrFail();
        $this->assertSame(['en', 'id'], $product->translations->pluck('locale')->sort()->values()->all());
        $this->assertCount(2, $product->variants);
        $this->assertSame('Small', $product->variants->first()->label('en'));
        Storage::disk('public')->assertExists($product->image);

        $this->get('/zh/produk/paket-uji')->assertOk()->assertSee('Paket Uji'); // falls back to Indonesian
    }

    public function test_payment_method_address_is_validated(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $usdt = PaymentMethod::query()->where('code', 'usdt')->firstOrFail();

        $this->actingAs($admin)->put("/admin/payment-methods/{$usdt->id}", [
            'name' => 'USDT', 'network' => 'TRC20', 'usd_rate' => '1', 'is_active' => '1',
            'wallet_address' => 'bc1qnotatronaddressxxxxxxxxxxxxxxxx',
        ])->assertSessionHasErrors('wallet_address');
    }
}
