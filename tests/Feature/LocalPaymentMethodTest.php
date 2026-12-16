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
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class LocalPaymentMethodTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function details(string $type = 'bank'): array
    {
        return [
            'type' => $type, 'code' => $type.'-test', 'name' => strtoupper($type).' Test',
            'account_name' => 'Pasukan HB', 'wallet_address' => $type === 'qris' ? null : '081234567890',
            'idr_per_usd' => '16000.00', 'is_active' => '1',
            'instructions' => 'Transfer sesuai nominal lalu unggah bukti.',
        ];
    }

    private function checkout(string $code): TestResponse
    {
        $product = Product::query()->where('slug', 'claude-coding-pro')->with('variants')->firstOrFail();

        return $this->post('/id/checkout', [
            'product' => $product->slug, 'variant' => $product->variants->last()->id,
            'quantity' => 1, 'customer_name' => 'Buyer', 'email' => 'buyer@example.com',
            'contact' => '@buyer', 'payment_method' => $code,
        ]);
    }

    public function test_admin_can_add_each_local_method_and_edit_it(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/payment-methods/create')->assertOk();
        foreach (['bank', 'ewallet', 'qris'] as $type) {
            $data = $this->details($type);
            if ($type === 'qris') {
                $data['qr_image'] = UploadedFile::fake()->image('qris.png');
            }
            $this->post('/admin/payment-methods', $data)->assertSessionHasNoErrors()->assertRedirect('/admin/payment-methods');
            $method = PaymentMethod::query()->where('code', $data['code'])->firstOrFail();
            $this->assertSame($type, $method->type);
            $this->assertSame('IDR', $method->symbol);
            $this->assertSame(0, $method->decimals);
            $this->assertTrue(PaymentMethod::query()->available()->whereKey($method->id)->exists());
            $this->get("/admin/payment-methods/{$method->id}/edit")->assertOk();
            unset($data['qr_image']);
            $data['name'] = 'Updated '.$type;
            $this->put("/admin/payment-methods/{$method->id}", $data)->assertSessionHasNoErrors();
            $this->assertSame($data['name'], $method->refresh()->name);
        }
        $this->get('/admin/payment-methods')->assertOk()->assertSee('Updated bank')->assertSee('Updated qris');
    }

    public function test_only_admins_can_create_payment_methods(): void
    {
        $this->post('/admin/payment-methods', $this->details())->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->post('/admin/payment-methods', $this->details())->assertForbidden();
    }

    public function test_admin_can_add_multiple_accounts_without_entering_internal_codes(): void
    {
        $data = $this->details();
        unset($data['code']);
        $this->actingAs($this->admin());
        $this->post('/admin/payment-methods', $data)->assertSessionHasNoErrors();
        $this->post('/admin/payment-methods', $data)->assertSessionHasNoErrors();
        $codes = PaymentMethod::query()->where('type', 'bank')->pluck('code');
        $this->assertCount(2, $codes->unique());
    }

    public function test_admin_can_add_a_crypto_method_with_its_own_currency_and_network(): void
    {
        $this->actingAs($this->admin())->post('/admin/payment-methods', [
            'type' => 'crypto', 'name' => 'Ethereum', 'code' => 'eth', 'symbol' => 'ETH',
            'network' => 'Ethereum', 'decimals' => '8', 'usd_rate' => '3000',
            'wallet_address' => '0x'.str_repeat('a', 40), 'is_active' => '1',
            'explorer_url' => 'https://etherscan.io/tx/{txid}',
        ])->assertSessionHasNoErrors();
        $method = PaymentMethod::query()->where('code', 'eth')->firstOrFail();
        $this->assertTrue($method->isCrypto());
        $this->assertSame(8, $method->decimals);
        $this->checkout('eth')->assertRedirect();
        $order = Order::query()->firstOrFail();
        $this->assertSame('ETH', $order->coin_symbol);
        $this->post("/id/bayar/{$order->code}", ['proof' => UploadedFile::fake()->image('receipt.png')])
            ->assertSessionHasErrors('txid');
    }

    public function test_rupiah_amounts_round_up_and_remain_unique_for_open_orders(): void
    {
        $data = array_merge($this->details(), ['idr_per_usd' => '16000.01']);
        $this->actingAs($this->admin())->post('/admin/payment-methods', $data)->assertSessionHasNoErrors();
        $this->checkout('bank-test')->assertRedirect();
        $this->checkout('bank-test')->assertRedirect();
        $amounts = Order::query()->pluck('coin_units');
        $this->assertCount(2, $amounts->unique());
        foreach ($amounts as $amount) {
            // $39 x 16000.01 = Rp624000.39, rounded up + Rp1..99 identifying code.
            $this->assertGreaterThan(624001, $amount);
            $this->assertLessThanOrEqual(624100, $amount);
        }
    }

    public function test_active_local_methods_require_receiving_details_and_positive_rate(): void
    {
        $this->actingAs($this->admin())->post('/admin/payment-methods', array_merge($this->details(), [
            'wallet_address' => '', 'account_name' => '', 'idr_per_usd' => '0',
        ]))->assertSessionHasErrors(['wallet_address', 'account_name', 'idr_per_usd']);
        $this->post('/admin/payment-methods', $this->details('qris'))->assertSessionHasErrors('qr_image');
        $this->post('/admin/payment-methods', array_merge($this->details(), ['type' => 'unknown']))->assertSessionHasErrors('type');
        $this->post('/admin/payment-methods', array_merge($this->details(), ['code' => 'usdt']))->assertSessionHasErrors('code');
    }

    public function test_active_qris_cannot_remove_its_qr_without_a_replacement(): void
    {
        $data = $this->details('qris');
        $this->actingAs($this->admin())->post('/admin/payment-methods', $data + ['qr_image' => UploadedFile::fake()->image('qr.png')]);
        $method = PaymentMethod::query()->where('code', 'qris-test')->firstOrFail();
        $this->put("/admin/payment-methods/{$method->id}", $data + ['remove_qr' => '1'])->assertSessionHasErrors('qr_image');
        Storage::disk('public')->assertExists($method->refresh()->qr_image);
    }

    public function test_bank_and_ewallet_checkout_use_rupiah_and_accept_proof_without_crypto_hash(): void
    {
        $this->actingAs($this->admin());
        foreach (['bank', 'ewallet'] as $type) {
            $this->post('/admin/payment-methods', $this->details($type))->assertSessionHasNoErrors();
            $this->checkout($type.'-test')->assertRedirect();
            $order = Order::query()->latest('id')->firstOrFail();
            $this->assertSame($type, $order->payment_type);
            $this->assertSame('IDR', $order->coin_symbol);
            $this->assertSame(0, $order->coin_decimals);
            $this->assertGreaterThan(624000, $order->coin_units);
            $this->assertLessThanOrEqual(624099, $order->coin_units);
            $this->get("/id/bayar/{$order->code}")->assertOk()->assertSee('081234567890')->assertSee('Pasukan HB')
                ->assertDontSee('name="txid" required', false)->assertDontSee('Salah jaringan, dana tidak bisa kembali.');
            $this->post("/id/bayar/{$order->code}", ['proof' => UploadedFile::fake()->image('receipt.png')])
                ->assertSessionHasNoErrors()->assertRedirect("/id/order/{$order->code}");
            $this->assertSame(OrderStatus::AwaitingVerification, $order->refresh()->status);
            $this->assertNull($order->txid);
            $this->assertNull($order->explorerUrl());
            $this->get("/id/order/{$order->code}")->assertOk();
            $this->get("/admin/orders/{$order->code}")->assertOk()->assertSee('Pasukan HB');
            $this->post("/admin/orders/{$order->code}/approve")->assertRedirect();
            $this->assertSame(OrderStatus::Paid, $order->refresh()->status);
        }
    }

    public function test_qris_uses_official_uploaded_qr_and_preserves_it_for_existing_orders(): void
    {
        $data = $this->details('qris');
        $this->actingAs($this->admin())->post('/admin/payment-methods', $data + ['qr_image' => UploadedFile::fake()->image('old.png')]);
        $method = PaymentMethod::query()->where('code', 'qris-test')->firstOrFail();
        $this->checkout('qris-test')->assertRedirect();
        $order = Order::query()->firstOrFail();
        $oldQr = $order->payment_qr_image;
        $this->assertSame($method->qr_image, $oldQr);
        $this->assertSame('', $order->wallet_address);

        $data['account_name'] = 'New recipient';
        $data['name'] = 'New QRIS provider';
        $data['idr_per_usd'] = '18000';
        $this->put("/admin/payment-methods/{$method->id}", $data + ['qr_image' => UploadedFile::fake()->image('new.png')])->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($oldQr);
        $this->assertNotSame($oldQr, $method->refresh()->qr_image);
        $this->assertSame('Pasukan HB', $order->refresh()->payment_account_name);
        $this->assertSame('QRIS Test', $order->payment_method_name);
        $this->assertSame('16000.00', $order->idr_per_usd);
        $this->get("/id/bayar/{$order->code}")->assertOk()->assertSee(Storage::disk('public')->url($oldQr), false)->assertDontSee('New recipient');
        $this->post("/id/bayar/{$order->code}", ['proof' => UploadedFile::fake()->image('receipt.png'), 'txid' => 'BANK/REF-123'])
            ->assertSessionHasNoErrors();
        $this->assertSame('BANK/REF-123', $order->refresh()->txid);
    }

    public function test_inactive_or_incomplete_local_methods_are_not_available_at_checkout(): void
    {
        $data = $this->details();
        $data['is_active'] = '0';
        $this->actingAs($this->admin())->post('/admin/payment-methods', $data)->assertSessionHasNoErrors();
        $this->checkout('bank-test')->assertSessionHasErrors('payment_method');
        PaymentMethod::query()->where('code', 'bank-test')->update(['is_active' => true, 'account_name' => null]);
        $this->checkout('bank-test')->assertSessionHasErrors('payment_method');
    }

    public function test_edit_cannot_change_type_or_code_of_an_existing_method(): void
    {
        $data = $this->details();
        $this->actingAs($this->admin())->post('/admin/payment-methods', $data);
        $method = PaymentMethod::query()->where('code', 'bank-test')->firstOrFail();
        $data['type'] = 'crypto';
        $data['code'] = 'changed';
        $this->put("/admin/payment-methods/{$method->id}", $data)->assertSessionHasNoErrors();
        $this->assertSame('bank', $method->refresh()->type);
        $this->assertSame('bank-test', $method->code);
    }
}
