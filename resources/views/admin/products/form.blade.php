@extends('layouts.admin')

@php
    $editing = $product->exists;
    $codes = \App\Support\Locales::codes();
    $variantRows = old('variants', $product->variants->map(fn ($v) => [
        'id' => $v->id, 'name' => $v->name, 'price_usd' => (string) $v->price_usd, 'stock' => $v->stock,
    ])->all());
@endphp

@section('title', $editing ? __('Edit product') : __('Add product'))

@section('content')
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-ink"><x-icon name="arrow-left" class="size-4" /> {{ __('Products') }}</a>
    <div class="mt-4">
        @include('admin.partials.header', ['title' => $editing ? ($product->name ?? $product->slug) : __('Add product')])
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-danger/30 bg-danger-soft p-4 text-sm text-danger-ink" role="alert">
            <p class="font-semibold">{{ __('Please fix the highlighted fields.') }}</p>
            <ul class="mt-1 list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data"
        class="grid items-start gap-6 lg:grid-cols-[1.6fr_1fr]" x-data="{ busy: false }" @submit="busy = true">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-6">
            @include('admin.partials.lang-tabs', ['fieldsView' => 'admin.products.translation-fields'])

            {{-- Variants --}}
            <fieldset class="rounded-2xl border border-line bg-surface p-5 sm:p-6" x-data="{ rows: @js(array_values($variantRows)) }">
                <legend class="sr-only">{{ __('Packages') }}</legend>
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold" aria-hidden="true">{{ __('Packages') }}</h2>
                    <button type="button" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:text-accent-hover"
                        @click="rows.push({ id: null, name: { {{ collect($codes)->map(fn ($c) => "$c: ''")->implode(', ') }} }, price_usd: '', stock: null })">
                        <x-icon name="plus" class="size-4" /> {{ __('Add package') }}
                    </button>
                </div>
                <p class="mt-1 text-sm text-muted">{{ __('Optional. Without packages the product uses the base price and stock.') }}</p>

                <template x-for="(row, i) in rows" :key="i">
                    <div class="mt-4 rounded-xl border border-line p-4">
                        <input type="hidden" :name="`variants[${i}][id]`" :value="row.id ?? ''">
                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach (\App\Support\Locales::all() as $code => $loc)
                                <label class="text-sm">
                                    <span class="font-semibold">{{ __('Name') }} ({{ $loc['label'] }})</span>
                                    <input type="text" :name="`variants[${i}][name][{{ $code }}]`" x-model="row.name.{{ $code }}" maxlength="80" lang="{{ $loc['html'] }}"
                                        class="mt-1 h-11 w-full rounded-lg border border-line bg-surface px-3 focus:border-accent focus:outline-none">
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-3 flex flex-wrap items-end gap-3">
                            <label class="text-sm">
                                <span class="font-semibold">{{ __('Price (USD)') }}</span>
                                <input type="number" step="0.01" min="0.01" :name="`variants[${i}][price_usd]`" x-model="row.price_usd" class="mt-1 h-11 w-32 rounded-lg border border-line bg-surface px-3 focus:border-accent focus:outline-none">
                            </label>
                            <label class="text-sm">
                                <span class="font-semibold">{{ __('Stock') }}</span>
                                <input type="number" min="0" :name="`variants[${i}][stock]`" x-model="row.stock" placeholder="∞" class="mt-1 h-11 w-28 rounded-lg border border-line bg-surface px-3 focus:border-accent focus:outline-none">
                            </label>
                            <button type="button" @click="rows.splice(i, 1)" class="ml-auto inline-flex h-11 items-center gap-1.5 rounded-lg px-3 text-sm font-semibold text-danger-ink hover:bg-danger-soft">
                                <x-icon name="trash-2" class="size-4" /> {{ __('Remove') }}
                            </button>
                        </div>
                    </div>
                </template>
            </fieldset>
        </div>

        <div class="space-y-6 lg:sticky lg:top-24">
            <div class="space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6">
                <x-input name="category_id" as="select" :label="__('Category')">
                    <option value="">{{ __('No category') }}</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) old('category_id', $product->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </x-input>
                <div class="grid grid-cols-2 gap-4">
                    <x-input name="price_usd" type="number" step="0.01" min="0.01" :label="__('Price (USD)')" :value="$product->price_usd" required />
                    <x-input name="stock" type="number" min="0" :label="__('Stock')" :value="$product->stock" placeholder="∞" :hint="__('Empty = unlimited')" />
                </div>
                <x-input name="slug" :label="__('URL slug')" :value="$product->slug" :hint="__('Empty = made from the Indonesian name.')" />
                <div class="grid grid-cols-2 gap-4">
                    <x-input name="badge" as="select" :label="__('Badge')">
                        <option value="">—</option>
                        <option value="bestseller" @selected(old('badge', $product->badge) === 'bestseller')>{{ __('Best seller') }}</option>
                        <option value="new" @selected(old('badge', $product->badge) === 'new')>{{ __('New') }}</option>
                    </x-input>
                    <x-input name="sort_order" type="number" min="0" :label="__('Order')" :value="$product->sort_order ?? 0" />
                </div>
                @include('admin.partials.toggle', ['name' => 'is_active', 'label' => __('Visible in store'), 'checked' => $product->is_active])
                @include('admin.partials.toggle', ['name' => 'is_featured', 'label' => __('Featured'), 'checked' => $product->is_featured])
            </div>

            <div class="space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6" x-data="{ style: @js(old('cover_style', $product->cover_style)) }">
                <h2 class="font-semibold">{{ __('Image') }}</h2>
                <x-product-cover :product="$product" class="aspect-[4/3] rounded-xl border border-line" />
                <x-input name="image" type="file" accept="image/jpeg,image/png,image/webp" :label="__('Upload image')" :hint="__('JPG, PNG or WEBP, max 5 MB. Without an image a cover is drawn.')" class="[&_input]:h-auto [&_input]:py-2.5" />
                @if ($product->image)
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remove_image" value="1" class="size-4 accent-[#C22A30]"> {{ __('Remove current image') }}</label>
                @endif
                <x-input name="cover_style" as="select" :label="__('Cover style')">
                    @foreach (\App\Models\Product::COVER_STYLES as $style)
                        <option value="{{ $style }}" @selected(old('cover_style', $product->cover_style) === $style)>{{ ucfirst($style) }}</option>
                    @endforeach
                </x-input>
            </div>

            <x-button type="submit" icon="check" class="w-full" ::disabled="busy">{{ __('Save product') }}</x-button>
        </div>
    </form>

    {{-- Outside the main form: forms cannot be nested. --}}
    @if ($editing)
        <div class="mt-10 border-t border-line pt-6">
            @include('admin.partials.delete-button', ['action' => route('admin.products.destroy', $product), 'name' => $product->name ?? $product->slug, 'id' => 'product'])
        </div>
    @endif
@endsection
