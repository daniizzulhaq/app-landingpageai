{{-- <x-badge variant="neutral|accent|success|warning|danger|dark" dot>Lunas</x-badge> --}}
@props(['variant' => 'neutral', 'dot' => false])

@php
    [$tone, $dotTone] = match ($variant) {
        'accent' => ['bg-accent-soft text-accent', 'bg-accent'],
        'success' => ['bg-success-soft text-success-ink', 'bg-success'],
        'warning' => ['bg-warning-soft text-warning-ink', 'bg-warning'],
        'danger' => ['bg-danger-soft text-danger-ink', 'bg-danger'],
        'dark' => ['bg-ink text-white', 'bg-white'],
        'clay' => ['bg-clay text-white', 'bg-white'],
        default => ['bg-surface text-muted ring-1 ring-line ring-inset', 'bg-muted'],
    };
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs leading-none font-semibold whitespace-nowrap', $tone]) }}>
    @if ($dot)
        <span class="size-1.5 rounded-full {{ $dotTone }}" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
