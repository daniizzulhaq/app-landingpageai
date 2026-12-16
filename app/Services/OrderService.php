<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\Money;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public const PAYMENT_WINDOW_MINUTES = 60;

    /** Statuses that still "hold" a unique coin amount. */
    private const OPEN = [OrderStatus::AwaitingPayment, OrderStatus::AwaitingVerification, OrderStatus::Rejected];

    /**
     * @param  array{customer_name: string, email: string, contact: string, note?: ?string}  $buyer
     */
    public function create(array $buyer, Product $product, ?ProductVariant $variant, int $quantity, PaymentMethod $method, string $locale): Order
    {
        return DB::transaction(function () use ($buyer, $product, $variant, $quantity, $method, $locale) {
            $unitPrice = (string) ($variant?->price_usd ?? $product->price_usd);
            $total = bcmul($unitPrice, (string) $quantity, 2);

            $order = Order::query()->create([
                'code' => $this->newCode(),
                'status' => OrderStatus::AwaitingPayment,
                'locale' => $locale,
                'customer_name' => $buyer['customer_name'],
                'email' => Str::lower($buyer['email']),
                'contact' => $buyer['contact'],
                'note' => $buyer['note'] ?? null,
                'payment_method_id' => $method->id,
                'total_usd' => $total,
                'coin_units' => $this->uniqueCoinUnits($method, $total),
                'coin_decimals' => $method->decimals,
                'coin_symbol' => $method->symbol,
                'network' => $method->network,
                'wallet_address' => $method->wallet_address ?? '',
                'payment_type' => $method->type,
                'payment_method_name' => $method->name,
                'payment_account_name' => $method->account_name,
                'payment_qr_image' => $method->qr_image,
                'payment_instructions' => $method->instructions,
                'idr_per_usd' => $method->idr_per_usd,
                'usd_rate' => $method->usd_rate,
                'expires_at' => now()->addMinutes(self::PAYMENT_WINDOW_MINUTES),
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'product_name' => $product->translate('name', config('shop.content_fallback_locale')) ?? $product->slug,
                'variant_name' => $variant?->label(config('shop.content_fallback_locale')),
                'unit_price_usd' => $unitPrice,
                'quantity' => $quantity,
                'line_total_usd' => $total,
            ]);

            return $order;
        });
    }

    /**
     * Coin amount for $totalUsd plus a small unique offset (e.g. 25.03 USDT),
     * so a transfer can be matched to exactly one open order.
     */
    public function uniqueCoinUnits(PaymentMethod $method, string $totalUsd): int
    {
        $decimals = $method->decimals;
        // Round local payments up to a whole rupiah; crypto keeps its original precision.
        if ($method->isCrypto()) {
            $base = Money::toUnits(bcdiv($totalUsd, (string) $method->usd_rate, $decimals), $decimals);
        } else {
            $localAmount = bcmul($totalUsd, (string) $method->idr_per_usd, 4);
            $base = (int) $localAmount;
            if (bccomp($localAmount, (string) $base, 4) > 0) {
                $base++;
            }
        }
        $maxOffset = $decimals >= 6 ? 999 : 99; // BTC: up to 999 sat, others: up to 0.99

        $taken = Order::query()
            ->where('payment_method_id', $method->id)
            ->whereIn('status', self::OPEN)
            ->whereBetween('coin_units', [$base + 1, $base + $maxOffset])
            ->pluck('coin_units')
            ->map(fn ($units) => $units - $base)
            ->all();

        $free = array_values(array_diff(range(1, $maxOffset), $taken));

        if ($free === []) {
            throw new RuntimeException('No unique payment amount left for this price.');
        }

        return $base + $free[array_rand($free)];
    }

    public function submitProof(Order $order, UploadedFile $proof, ?string $txid, ?string $note): void
    {
        $oldProof = $order->proof_path;

        $order->update([
            'proof_path' => $proof->store('proofs', 'public'),
            'txid' => filled($txid) ? trim($txid) : null,
            'payment_note' => $note,
            'status' => OrderStatus::AwaitingVerification,
            'rejected_reason' => null,
            'proof_submitted_at' => now(),
        ]);

        if ($oldProof) {
            Storage::disk('public')->delete($oldProof);
        }
    }

    public function approve(Order $order): void
    {
        $this->guard($order, OrderStatus::AwaitingVerification);

        DB::transaction(function () use ($order) {
            $order->update(['status' => OrderStatus::Paid, 'paid_at' => now()]);

            foreach ($order->items()->with(['product', 'variant'])->get() as $item) {
                $item->product?->increment('sold_count', $item->quantity);

                $stockHolder = $item->variant ?? $item->product;
                if ($stockHolder && $stockHolder->stock !== null) {
                    $stockHolder->update(['stock' => max(0, $stockHolder->stock - $item->quantity)]);
                }
            }
        });
    }

    public function reject(Order $order, string $reason): void
    {
        $this->guard($order, OrderStatus::AwaitingVerification);

        $order->update(['status' => OrderStatus::Rejected, 'rejected_reason' => $reason]);
    }

    public function complete(Order $order, ?string $deliveryNote): void
    {
        $this->guard($order, OrderStatus::Paid);

        $order->update(['status' => OrderStatus::Completed, 'delivery_note' => $deliveryNote, 'completed_at' => now()]);
    }

    /** Mark unpaid orders past their deadline as expired. Returns how many. */
    public function expireDue(): int
    {
        return Order::query()
            ->where('status', OrderStatus::AwaitingPayment)
            ->where('expires_at', '<', now())
            ->update(['status' => OrderStatus::Expired, 'updated_at' => now()]);
    }

    public function expireIfDue(Order $order): void
    {
        if ($order->isPastDeadline()) {
            $order->update(['status' => OrderStatus::Expired]);
        }
    }

    private function guard(Order $order, OrderStatus $expected): void
    {
        if ($order->status !== $expected) {
            throw new RuntimeException("Order {$order->code} is {$order->status->value}, expected {$expected->value}.");
        }
    }

    private function newCode(): string
    {
        do {
            // No 0/O/1/I so codes are easy to read out loud.
            $code = config('shop.order_prefix').'-'.collect(range(1, 8))->map(fn () => '23456789ABCDEFGHJKLMNPQRSTUVWXYZ'[random_int(0, 31)])->implode('');
        } while (Order::query()->where('code', $code)->exists());

        return $code;
    }
}
