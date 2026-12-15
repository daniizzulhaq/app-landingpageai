<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supported locales
    |--------------------------------------------------------------------------
    |
    | The first entry is the store's default locale. "html" is the value of the
    | <html lang> / hreflang attribute, "carbon" the locale used for relative
    | dates such as "5 menit lalu".
    |
    */

    'locales' => [
        'id' => ['label' => 'ID', 'name' => 'Bahasa Indonesia', 'html' => 'id', 'carbon' => 'id'],
        'en' => ['label' => 'EN', 'name' => 'English', 'html' => 'en', 'carbon' => 'en'],
        'zh' => ['label' => '中文', 'name' => '简体中文', 'html' => 'zh-CN', 'carbon' => 'zh_CN'],
    ],

    // Locale used when a translation row (product, category, ...) is missing.
    'content_fallback_locale' => 'id',

    // How long the visitor's language choice is remembered (minutes).
    'locale_cookie_minutes' => 60 * 24 * 365,

    // Order codes look like PHB-7KQ2M9XA. Existing orders keep their old code.
    'order_prefix' => env('ORDER_CODE_PREFIX', 'PHB'),

];
