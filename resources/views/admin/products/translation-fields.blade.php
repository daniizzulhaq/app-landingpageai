@php
    $t = $product->translations->firstWhere('locale', $locale);
    $faq = old("translations.{$locale}.faq", $t?->faq ?? []);
@endphp
<x-input :name="'translations['.$locale.'][name]'" :label="__('Name')" :value="$t?->name" maxlength="160" />
<x-input :name="'translations['.$locale.'][short_description]'" :label="__('Short description')" :value="$t?->short_description" maxlength="300" :hint="__('One sentence for product cards.')" />
<x-input :name="'translations['.$locale.'][description]'" as="textarea" rows="6" :label="__('Description')" :value="$t?->description" />
<x-input :name="'translations['.$locale.'][terms]'" as="textarea" rows="4" :label="__('Terms')" :value="$t?->terms" />

<fieldset x-data="{ rows: @js(array_values($faq)) }">
    <legend class="text-sm font-semibold">{{ __('Product FAQ') }}</legend>
    <template x-for="(row, i) in rows" :key="i">
        <div class="mt-3 grid gap-2 rounded-xl border border-line p-3 sm:grid-cols-[1fr_1.4fr_auto]">
            <input type="text" :name="`translations[{{ $locale }}][faq][${i}][q]`" x-model="row.q" placeholder="{{ __('Question') }}" aria-label="{{ __('Question') }}" class="h-11 rounded-lg border border-line bg-surface px-3 text-sm focus:border-accent focus:outline-none">
            <textarea :name="`translations[{{ $locale }}][faq][${i}][a]`" x-model="row.a" rows="2" placeholder="{{ __('Answer') }}" aria-label="{{ __('Answer') }}" class="rounded-lg border border-line bg-surface px-3 py-2 text-sm focus:border-accent focus:outline-none"></textarea>
            <button type="button" @click="rows.splice(i, 1)" class="grid size-11 place-items-center rounded-lg text-muted hover:bg-danger-soft hover:text-danger-ink">
                <span class="sr-only">{{ __('Remove question') }}</span><x-icon name="trash-2" class="size-4" />
            </button>
        </div>
    </template>
    <button type="button" @click="rows.push({ q: '', a: '' })" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:text-accent-hover">
        <x-icon name="plus" class="size-4" /> {{ __('Add question') }}
    </button>
    @if ($errors->has("translations.{$locale}.faq.*"))
        <p class="mt-2 text-[13px] font-medium text-danger-ink">{{ __('Every question needs an answer.') }}</p>
    @endif
</fieldset>
