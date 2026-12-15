{{--
    Accessible dialog. Open it with: $dispatch('open-modal', 'reject-order')
    <x-modal name="reject-order" :title="__('Reject payment')"> … </x-modal>
--}}
@props(['name', 'title', 'maxWidth' => 'max-w-lg', 'show' => false])

<div
    x-data="{ open: @js($show) }"
    x-on:open-modal.window="if ($event.detail === @js($name)) open = true"
    x-on:close-modal.window="if ($event.detail === @js($name)) open = false"
    x-on:keydown.escape.window="open = false"
>
    <div x-cloak x-show="open" class="fixed inset-0 z-[65] flex items-end justify-center p-4 sm:items-center" role="dialog" aria-modal="true" aria-labelledby="modal-{{ $name }}-title">
        <div class="absolute inset-0 bg-ink/50" x-on:click="open = false" aria-hidden="true"></div>
        <div x-show="open" x-trap.noscroll.inert="open" {{ $attributes->class(['relative w-full rounded-2xl bg-surface shadow-pop', $maxWidth]) }}>
            <div class="flex items-start justify-between gap-4 border-b border-line px-6 py-4">
                <h2 id="modal-{{ $name }}-title" class="text-lg font-semibold tracking-tight">{{ $title }}</h2>
                <button type="button" class="-mr-2 grid size-9 place-items-center rounded-lg text-muted hover:bg-ink/5 hover:text-ink" x-on:click="open = false">
                    <span class="sr-only">{{ __('Close') }}</span>
                    <x-icon name="x" class="size-5" />
                </button>
            </div>
            <div class="px-6 py-5">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
