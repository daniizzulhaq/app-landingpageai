<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PaymentMethod extends Model
{
    public const TYPES = ['crypto', 'bank', 'ewallet', 'qris'];

    protected $attributes = ['type' => 'crypto'];

    protected $fillable = [
        'code', 'name', 'symbol', 'network', 'wallet_address', 'qr_image',
        'usd_rate', 'decimals', 'explorer_url', 'is_active', 'sort_order',
        'type', 'account_name', 'idr_per_usd', 'instructions',
    ];

    protected function casts(): array
    {
        return ['usd_rate' => 'decimal:8', 'idr_per_usd' => 'decimal:2', 'is_active' => 'boolean', 'decimals' => 'integer'];
    }

    public function isCrypto(): bool
    {
        return ($this->type ?? 'crypto') === 'crypto';
    }

    public function typeLabel(): string
    {
        return match ($this->type ?? 'crypto') {
            'bank' => __('Bank transfer'),
            'ewallet' => __('E-wallet'),
            'qris' => 'QRIS',
            default => __('Crypto'),
        };
    }

    /** Active methods with complete receiving details. */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('is_active', true)->where(function (Builder $query) {
            $query->where(function (Builder $crypto) {
                $crypto->where('type', 'crypto')->whereNotNull('wallet_address')->where('wallet_address', '!=', '');
            })->orWhere(function (Builder $local) {
                $local->whereIn('type', ['bank', 'ewallet', 'qris'])
                    ->where('idr_per_usd', '>', 0)->whereNotNull('account_name')->where('account_name', '!=', '')
                    ->where(function (Builder $recipient) {
                        $recipient->where(function (Builder $qr) {
                            $qr->where('type', 'qris')->whereNotNull('qr_image')->where('qr_image', '!=', '');
                        })->orWhere(function (Builder $account) {
                            $account->whereIn('type', ['bank', 'ewallet'])->whereNotNull('wallet_address')->where('wallet_address', '!=', '');
                        });
                    });
            });
        })->orderBy('sort_order')->orderBy('id');
    }

    public function qrImageUrl(): ?string
    {
        return $this->qr_image ? Storage::disk('public')->url($this->qr_image) : null;
    }
}
