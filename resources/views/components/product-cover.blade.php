@props(['product', 'eager' => false])
@php
    $style = in_array($product->cover_style, \App\Models\Product::COVER_STYLES, true) ? $product->cover_style : 'workflow';
    $title = match ($style) { 'claude' => 'Claude', 'gemini' => 'Gemini', 'chatgpt' => 'ChatGPT', 'workflow' => __('Workflow'), default => __('Bundle') };
    $image = $product->imageUrl();
@endphp
<div {{ $attributes->class(['product-cover', 'cover-'.$style]) }}>
    @if ($image)
        <img src="{{ $image }}" alt="{{ $product->name }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" class="size-full object-cover">
    @else
        <div class="cover-topline" aria-hidden="true"><span>{{ config('app.name') }} / COLLECTION</span><span>✧</span></div>
        <div class="cover-art" aria-hidden="true"><div class="cover-ring"></div><x-brand-symbol :style="$style" /></div>
        <div class="cover-title" aria-hidden="true">{{ $title }}<span>{{ $style === 'workflow' ? 'MAKE IT FLOW.' : ($style === 'bundle' ? 'MORE, TOGETHER.' : 'MAKE IT POSSIBLE.') }}</span></div>
    @endif
</div>
