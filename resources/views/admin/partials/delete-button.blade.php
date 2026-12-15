{{-- Delete with a confirmation dialog. @include('admin.partials.delete-button', ['action' => url, 'name' => 'what is deleted', 'id' => unique]) --}}
<x-button variant="ghost" size="sm" class="text-danger-ink hover:bg-danger-soft" icon="trash-2" x-data @click="$dispatch('open-modal', 'delete-{{ $id }}')">
    {{ __('Delete') }}<span class="sr-only">: {{ $name }}</span>
</x-button>
<x-modal :name="'delete-'.$id" :title="__('Delete :name?', ['name' => $name])">
    <p class="text-muted">{{ __('This cannot be undone.') }}</p>
    <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-3">
        @csrf
        @method('DELETE')
        <x-button variant="secondary" x-on:click="$dispatch('close-modal', 'delete-{{ $id }}')">{{ __('Cancel') }}</x-button>
        <x-button type="submit" variant="danger" icon="trash-2">{{ __('Delete') }}</x-button>
    </form>
</x-modal>
