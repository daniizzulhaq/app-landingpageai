<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * LOCAL DEMO DATA ONLY — never run this on the live store.
 *
 * - an admin login (DEMO_ADMIN_EMAIL / DEMO_ADMIN_PASSWORD in .env)
 * - obviously fake wallet addresses, so checkout can be tried locally
 * - sample orders in every status, so stats and admin screens have data
 * - sample reviews, marked "(demo)"
 *
 * Before going live: php artisan migrate:fresh --seed with APP_ENV=production
 * (DatabaseSeeder skips this class outside the local environment).
 */
class DemoSeeder extends Seeder
{
    public function run(OrderService $orders): void
    {
        $admin = User::query()->firstOrNew(['email' => env('DEMO_ADMIN_EMAIL', 'admin@pasukanhb.test')]);
        $admin->forceFill([
            'name' => 'Admin',
            'password' => env('DEMO_ADMIN_PASSWORD', 'password'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ])->save();

        // Fake addresses that pass the format check but are clearly not real wallets.
        PaymentMethod::query()->where('code', 'usdt')->update(['wallet_address' => 'TDemoAddressNotRea1WaLLetDoNotPayx']);
        PaymentMethod::query()->where('code', 'trx')->update(['wallet_address' => 'TDemoTrxAddressNotRea1DoNotPayxxx']);
        PaymentMethod::query()->where('code', 'btc')->update(['wallet_address' => 'bc1qdemo0notreal0wallet0donotpay0xx']);

        $this->orders($orders);

        foreach ([
            ['Rina (demo)', 5, 'id', 'Prompt code review-nya langsung kepakai di tim. Bayar pakai USDT juga cepat diverifikasi.', 'Claude Coding Pro'],
            ['Daniel (demo)', 5, 'en', 'The research kit saved me hours on a market report. Clear instructions, no fluff.', 'Gemini Research Kit'],
            ['李明 (demo)', 4, 'zh', '提示词质量很好，付款流程也很清楚。希望以后有更多中文示例。', 'ChatGPT Business Ops'],
            ['Agus (demo)', 5, 'id', 'SOP yang biasanya seharian jadi selesai sejam. Admin responsif di Telegram.', 'ChatGPT Business Ops'],
        ] as $i => [$name, $rating, $locale, $body, $product]) {
            Testimonial::query()->firstOrCreate(['name' => $name], [
                'rating' => $rating, 'locale' => $locale, 'body' => $body, 'product_name' => $product, 'is_active' => true, 'sort_order' => $i,
            ]);
        }
    }

    private function orders(OrderService $orders): void
    {
        if (Order::query()->exists()) {
            return;
        }

        $products = Product::query()->with('variants', 'translations')->get()->keyBy('slug');
        $methods = PaymentMethod::query()->get()->keyBy('code');
        $proof = $this->demoProofImage();

        // [name, product, method, status, minutes ago]
        $plan = [
            ['Joko Santoso', 'claude-coding-pro', 'usdt', OrderStatus::Completed, 400],
            ['Maria Lestari', 'chatgpt-business-ops', 'usdt', OrderStatus::Completed, 260],
            ['Kevin Wong', 'gemini-research-kit', 'trx', OrderStatus::Completed, 180],
            ['Siti Rahma', 'claude-coding-pro', 'btc', OrderStatus::Completed, 95],
            ['Budi Hartono', 'all-in-one-bundle', 'usdt', OrderStatus::Paid, 40],
            ['Wei Zhang', 'chatgpt-content-calendar', 'usdt', OrderStatus::Paid, 12],
            ['Dewi Anggraini', 'workflow-customer-support', 'usdt', OrderStatus::AwaitingVerification, 6],
            ['Tom Becker', 'claude-writing-studio', 'trx', OrderStatus::Rejected, 30],
            ['Andi Pratama', 'starter-bundle', 'usdt', OrderStatus::AwaitingPayment, 3],
        ];

        foreach ($plan as [$name, $slug, $code, $status, $ago]) {
            $product = $products[$slug];
            $createdAt = now()->subMinutes($ago);

            $order = $orders->create(
                buyer: ['customer_name' => $name, 'email' => Str::slug($name, '.').'@example.com', 'contact' => '@'.Str::slug($name, '_')],
                product: $product,
                variant: $product->variants->first(),
                quantity: 1,
                method: $methods[$code],
                locale: ['usdt' => 'id', 'trx' => 'en', 'btc' => 'zh'][$code],
            );

            $order->forceFill(['created_at' => $createdAt, 'expires_at' => $createdAt->copy()->addHour()])->save();

            if ($status === OrderStatus::AwaitingPayment) {
                continue;
            }

            $order->forceFill([
                'status' => OrderStatus::AwaitingVerification,
                'txid' => bin2hex(random_bytes(32)),
                'proof_path' => $proof,
                'proof_submitted_at' => $createdAt->copy()->addMinutes(4),
            ])->save();

            if ($status === OrderStatus::Rejected) {
                $orders->reject($order, 'Jumlah yang masuk 4.00 TRX kurang dari yang diminta. (demo)');

                continue;
            }
            if ($status === OrderStatus::AwaitingVerification) {
                continue;
            }

            $orders->approve($order);
            $order->forceFill(['paid_at' => $createdAt->copy()->addMinutes(9)])->save();

            if ($status === OrderStatus::Completed) {
                $orders->complete($order, "Link unduhan (demo): https://example.com/download/{$order->code}");
                $order->forceFill(['completed_at' => $createdAt->copy()->addMinutes(4 + random_int(8, 25))])->save();
            }
        }
    }

    /** A plain placeholder image so the admin proof viewer has something to show. */
    private function demoProofImage(): string
    {
        $path = 'proofs/demo-proof.png';

        if (! Storage::disk('public')->exists($path) && function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(720, 960);
            imagefill($img, 0, 0, imagecolorallocate($img, 245, 241, 232));
            $ink = imagecolorallocate($img, 34, 32, 28);
            imagefilledrectangle($img, 40, 40, 680, 140, imagecolorallocate($img, 79, 93, 71));
            imagestring($img, 5, 60, 80, 'DEMO TRANSFER SCREENSHOT - NOT A REAL PAYMENT', imagecolorallocate($img, 255, 255, 255));
            foreach ([220, 280, 340, 400] as $y) {
                imagefilledrectangle($img, 60, $y, 600, $y + 18, imagecolorallocate($img, 226, 219, 204));
            }
            imagestring($img, 5, 60, 480, 'Amount: 25.03 USDT   Network: TRC20', $ink);
            ob_start();
            imagepng($img);
            Storage::disk('public')->put($path, (string) ob_get_clean());
        }

        return $path;
    }
}
