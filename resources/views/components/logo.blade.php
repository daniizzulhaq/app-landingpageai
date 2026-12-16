{{-- Store mark + name. The name comes from APP_NAME. --}}
@props(['compact' => false])

<span {{ $attributes->class('inline-flex items-center gap-2.5') }}>
    <span class="store-mark" aria-hidden="true">
        <img src="{{ asset('images/pasukanhb-logo-transparent.png') }}" alt="" width="1254" height="1254">
    </span>
    @unless ($compact)
        <span class="store-name">{{ config('app.name') }}<span class="brand-period">.</span></span>
    @endunless
</span>
