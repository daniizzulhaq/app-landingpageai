{{-- Store mark + name. The name comes from APP_NAME. --}}
@props(['compact' => false])

<span {{ $attributes->class('inline-flex items-center gap-2.5') }}>
    <span class="store-mark" aria-hidden="true"><x-brand-symbol style="claude" /></span>
    @unless ($compact)
        <span class="store-name">{{ config('app.name') }}<span class="brand-period">.</span></span>
    @endunless
</span>
