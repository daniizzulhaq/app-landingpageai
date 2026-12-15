{{-- "ID | EN | 中文" — links to the current page in each language. --}}
@php($current = app()->getLocale())

<nav aria-label="{{ __('Language') }}" {{ $attributes->class('flex items-center text-sm font-semibold') }}>
    @foreach (\App\Support\Locales::all() as $code => $locale)
        @if (! $loop->first)
            <span class="px-0.5 text-line" aria-hidden="true">|</span>
        @endif
        <a
            href="{{ \App\Support\Locales::switchUrl($code) }}"
            hreflang="{{ $locale['html'] }}"
            lang="{{ $locale['html'] }}"
            title="{{ $locale['name'] }}"
            @class([
                'rounded-lg px-2 py-1.5 transition-colors',
                'bg-accent-soft text-accent' => $code === $current,
                'text-muted hover:text-ink' => $code !== $current,
            ])
            @if ($code === $current) aria-current="true" @endif
        ><span class="sr-only">{{ $locale['name'] }} </span><span aria-hidden="true">{{ $locale['label'] }}</span></a>
    @endforeach
</nav>
