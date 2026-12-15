<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    private const CACHE_KEY = 'settings.all';

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::allCached()[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget(self::CACHE_KEY);
    }

    public static function telegramUrl(): ?string
    {
        $user = ltrim((string) static::get('contact_telegram'), '@');

        return $user !== '' ? 'https://t.me/'.$user : null;
    }

    public static function whatsappUrl(): ?string
    {
        $number = preg_replace('/\D/', '', (string) static::get('contact_whatsapp'));

        return $number !== '' ? 'https://wa.me/'.$number : null;
    }

    /** @return array<string, string|null> */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
    }
}
