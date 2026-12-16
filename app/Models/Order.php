<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'code', 'status', 'locale', 'customer_name', 'email', 'contact', 'note',
        'payment_method_id', 'total_usd', 'coin_units', 'coin_decimals', 'coin_symbol', 'network',
        'wallet_address', 'usd_rate', 'txid', 'proof_path', 'payment_note', 'rejected_reason',
        'delivery_note', 'expires_at', 'proof_submitted_at', 'paid_at', 'completed_at',
        'payment_type', 'payment_method_name', 'payment_account_name', 'payment_qr_image', 'payment_instructions', 'idr_per_usd',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'total_usd' => 'decimal:2',
            'usd_rate' => 'decimal:8',
            'idr_per_usd' => 'decimal:2',
            'coin_units' => 'integer',
            'coin_decimals' => 'integer',
            'expires_at' => 'datetime',
            'proof_submitted_at' => 'datetime',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /** e.g. "25.03" — the exact amount the buyer must send. */
    public function coinAmount(): string
    {
        return Money::fromUnits($this->coin_units, $this->coin_decimals);
    }

    public function proofUrl(): ?string
    {
        return $this->proof_path ? Storage::disk('public')->url($this->proof_path) : null;
    }

    public function explorerUrl(): ?string
    {
        return $this->isCrypto() && $this->txid && $this->paymentMethod->explorer_url
            ? str_replace('{txid}', $this->txid, $this->paymentMethod->explorer_url) : null;
    }

    public function isCrypto(): bool
    {
        return ($this->payment_type ?? 'crypto') === 'crypto';
    }

    /** "J***n" — for the public recent orders list. */
    public function maskedName(): string
    {
        $name = Str::of($this->customer_name)->trim()->before(' ')->value();
        $length = mb_strlen($name);

        if ($length <= 2) {
            return mb_substr($name, 0, 1).'***';
        }

        return mb_substr($name, 0, 1).'***'.mb_substr($name, -1);
    }

    public function isPastDeadline(): bool
    {
        return $this->status === OrderStatus::AwaitingPayment && $this->expires_at->isPast();
    }
}
