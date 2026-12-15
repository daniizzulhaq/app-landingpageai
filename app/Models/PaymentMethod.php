<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PaymentMethod extends Model
{
    protected $fillable = [
        'code', 'name', 'symbol', 'network', 'wallet_address', 'qr_image',
        'usd_rate', 'decimals', 'explorer_url', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['usd_rate' => 'decimal:8', 'is_active' => 'boolean'];
    }

    /** Active and ready to receive money (has a wallet address). */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('is_active', true)->whereNotNull('wallet_address')->where('wallet_address', '!=', '')->orderBy('sort_order');
    }

    public function qrImageUrl(): ?string
    {
        return $this->qr_image ? Storage::disk('public')->url($this->qr_image) : null;
    }
}
