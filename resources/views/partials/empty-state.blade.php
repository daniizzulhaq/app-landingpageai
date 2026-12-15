{{-- @include('partials.empty-state', ['icon' => ..., 'title' => ..., 'text' => ..., 'action' => ['label' => ..., 'href' => ...]]) --}}
<div class="mt-8 flex flex-col items-center rounded-2xl border border-dashed border-line bg-surface/60 px-6 py-16 text-center">
    <span class="grid size-12 place-items-center rounded-full bg-paper text-muted">
        <x-icon :name="$icon ?? 'package-search'" class="size-6" />
    </span>
    <h3 class="mt-5 text-lg font-semibold">{{ $title }}</h3>
    @isset($text)
        <p class="mt-1.5 max-w-sm text-muted">{{ $text }}</p>
    @endisset
    @isset($action)
        <x-button :href="$action['href']" variant="secondary" class="mt-6">{{ $action['label'] }}</x-button>
    @endisset
</div>
