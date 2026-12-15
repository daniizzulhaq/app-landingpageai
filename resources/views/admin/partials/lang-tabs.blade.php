{{--
    Language tabs for translatable fields. $fieldsView is rendered once per
    locale with $locale set; it receives the including view's variables too.
    @include('admin.partials.lang-tabs', ['fieldsView' => 'admin.products.translation-fields'])
--}}
@php($default = \App\Support\Locales::default())
<div x-data="{ lang: @js($default) }" class="rounded-2xl border border-line bg-surface">
    <div role="tablist" aria-label="{{ __('Language') }}" class="flex gap-1 border-b border-line px-4 pt-3">
        @foreach (\App\Support\Locales::all() as $code => $locale)
            @php($hasError = $errors->has("translations.{$code}.*"))
            <button type="button" role="tab" id="lt-{{ $code }}" aria-controls="lp-{{ $code }}" :aria-selected="(lang === '{{ $code }}').toString()" @click="lang = '{{ $code }}'"
                class="relative -mb-px inline-flex items-center gap-2 rounded-t-lg border-b-2 px-4 py-2.5 text-sm font-semibold"
                :class="lang === '{{ $code }}' ? 'border-ink text-ink' : 'border-transparent text-muted hover:text-ink'">
                {{ $locale['label'] }}
                @if ($code === $default)
                    <span class="text-[11px] font-medium text-muted">{{ __('required') }}</span>
                @endif
                @if ($hasError)
                    <span class="size-2 rounded-full bg-danger" title="{{ __('Has errors') }}"></span>
                @endif
            </button>
        @endforeach
    </div>
    @foreach (\App\Support\Locales::all() as $code => $locale)
        <div role="tabpanel" id="lp-{{ $code }}" aria-labelledby="lt-{{ $code }}" x-show="lang === '{{ $code }}'" @if ($code !== $default) x-cloak @endif class="space-y-5 p-5 sm:p-6" lang="{{ $locale['html'] }}">
            @include($fieldsView, ['locale' => $code])
        </div>
    @endforeach
</div>
