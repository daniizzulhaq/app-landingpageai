@php
    $telegram = $shopSettings['contact_telegram'] ?? null;
    $whatsapp = $shopSettings['contact_whatsapp'] ?? null;
    $email = $shopSettings['contact_email'] ?? null;
@endphp
<footer class="store-footer">
    <div class="store-wrap">
        <div class="footer-top"><a href="{{ route('home') }}" aria-label="{{ config('app.name') }}"><x-logo /></a><p class="footer-tagline">{{ __('Good tools. Great things ahead.') }}</p></div>
        <div class="footer-grid">
            <div class="footer-about"><p>{{ __('Thoughtfully crafted prompts for a more creative, productive everyday.') }}</p><div class="footer-payments">@foreach (['usdt', 'trx', 'btc'] as $coin)<span><x-coin :symbol="$coin" />{{ strtoupper($coin) }}</span>@endforeach</div></div>
            <div><h2>{{ __('Explore') }}</h2><ul><li><a href="{{ route('products.index') }}">{{ __('All products') }}</a></li><li><a href="{{ route('home') }}#collection">{{ __('Categories') }}</a></li><li><a href="{{ route('home') }}#how-to-order">{{ __('How to order') }}</a></li></ul></div>
            <div><h2>{{ __('Here to help') }}</h2><ul><li><a href="{{ route('orders.check') }}">{{ __('Track order') }}</a></li><li><a href="{{ route('home') }}#faq">{{ __('FAQ') }}</a></li>@if ($telegram)<li><a href="https://t.me/{{ ltrim($telegram, '@') }}" target="_blank" rel="noopener">Telegram</a></li>@endif @if ($whatsapp)<li><a href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}" target="_blank" rel="noopener">WhatsApp</a></li>@endif</ul></div>
            <div><h2>{{ __('A real person, a message away.') }}</h2><p class="mt-4">{{ __('Every day, :open–:close (:tz)', ['open' => $shopSettings['hours_open'] ?? '09:00', 'close' => $shopSettings['hours_close'] ?? '22:00', 'tz' => $shopSettings['hours_timezone'] ?? 'GMT+7']) }}</p>@if ($email)<a class="mt-2 inline-block break-all" href="mailto:{{ $email }}">{{ $email }}</a>@endif<p class="mt-2">{{ __('Payments sent outside these hours are verified the next morning.') }}</p></div>
        </div>
        <div class="footer-bottom"><p>© {{ now()->year }} {{ config('app.name') }}. {{ __('All rights reserved.') }}</p><span><x-icon name="lock-keyhole" class="size-3" />{{ __('All prices are in USD.') }} · {{ __('Made with a human touch.') }}</span></div>
    </div>
</footer>
