{{-- @include('admin.partials.header', ['title' => ..., 'subtitle' => ..., 'action' => ['label' => ..., 'href' => ..., 'icon' => ...]]) --}}
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-display text-3xl font-semibold tracking-tight">{{ $title }}</h1>
        @isset($subtitle)
            <p class="mt-1 text-muted">{{ $subtitle }}</p>
        @endisset
    </div>
    @isset($action)
        <x-button :href="$action['href']" :icon="$action['icon'] ?? 'plus'">{{ $action['label'] }}</x-button>
    @endisset
</div>
