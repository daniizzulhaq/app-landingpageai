{{--
    Global toast stack. Put once in a layout.
    From JS:    $store.toast.show('Alamat disalin')  or  window.toast('Gagal', 'error')
    From PHP:   return back()->with('toast', __('...'))->with('toast_type', 'error');
--}}
<div
    x-data
    @if (session('toast'))
        x-init="$store.toast.show(@js(session('toast')), @js(session('toast_type', 'success')))"
    @endif
    class="pointer-events-none fixed inset-x-0 bottom-4 z-[70] flex flex-col items-center gap-2 px-4 sm:inset-x-auto sm:right-6 sm:bottom-6 sm:items-end"
    role="status"
    aria-live="polite"
>
    <template x-for="item in $store.toast.items" :key="item.id">
        <div class="pointer-events-auto flex w-full max-w-sm items-center gap-3 rounded-xl bg-ink py-3 pr-2 pl-4 text-sm font-medium text-white shadow-pop">
            <span x-show="item.type === 'success'" class="text-[#4ADE80]"><x-icon name="circle-check" class="size-5" /></span>
            <span x-show="item.type === 'error'" class="text-[#FF8A8D]"><x-icon name="circle-x" class="size-5" /></span>
            <span x-show="item.type === 'info'" class="text-[#9DB3FF]"><x-icon name="info" class="size-5" /></span>
            <p class="flex-1" x-text="item.message"></p>
            <button type="button" class="grid size-8 place-items-center rounded-lg text-white/70 hover:bg-white/10 hover:text-white" @click="$store.toast.dismiss(item.id)">
                <span class="sr-only">{{ __('Close') }}</span>
                <x-icon name="x" class="size-4" />
            </button>
        </div>
    </template>
</div>
