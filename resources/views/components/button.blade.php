{{--
    <x-button href="..." variant="primary|secondary|ghost|dark|success|danger" size="sm|md|lg" icon="arrow-right" icon-right="...">
    Renders <a> when href is given, otherwise <button>.
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'iconRight' => null,
])

@php
    $classes = [
        'inline-flex items-center justify-center gap-2 rounded-xl font-semibold whitespace-nowrap select-none transition-colors',
        'disabled:pointer-events-none disabled:opacity-50 aria-disabled:pointer-events-none aria-disabled:opacity-50',
        match ($variant) {
            'secondary' => 'border border-line bg-surface text-ink hover:border-ink/20 hover:bg-canvas',
            'ghost' => 'text-ink hover:bg-ink/5',
            'dark' => 'bg-ink text-white hover:bg-ink/85',
            'success' => 'bg-success-ink text-white hover:bg-success-ink/90',
            'danger' => 'bg-danger-ink text-white hover:bg-danger-ink/90',
            default => 'bg-accent text-white shadow-[0_1px_0_rgb(255_255_255/0.15)_inset,0_8px_18px_-10px_rgb(79_93_71/0.8)] hover:bg-accent-hover',
        },
        match ($size) {
            'sm' => 'h-9 px-3.5 text-sm',
            'lg' => 'h-13 px-6 text-base',
            default => 'h-11 px-5 text-[15px]',
        },
    ];
    $iconClass = $size === 'sm' ? 'size-4' : 'size-[18px]';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconClass" />@endif
        {{ $slot }}
        @if ($iconRight)<x-icon :name="$iconRight" :class="$iconClass" />@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconClass" />@endif
        {{ $slot }}
        @if ($iconRight)<x-icon :name="$iconRight" :class="$iconClass" />@endif
    </button>
@endif
