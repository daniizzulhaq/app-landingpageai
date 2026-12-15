{{-- Accordion. $items: iterable of ['q' => ..., 'a' => ...] --}}
<div class="divide-y divide-line rounded-2xl border border-line bg-surface" x-data="{ open: 0 }">
    @foreach ($items as $i => $item)
        <div>
            <h3>
                <button
                    type="button"
                    id="faq-btn-{{ $loop->index }}-{{ $uid = substr(md5($item['q']), 0, 6) }}"
                    aria-controls="faq-panel-{{ $loop->index }}-{{ $uid }}"
                    :aria-expanded="(open === {{ $loop->index }}).toString()"
                    @click="open = open === {{ $loop->index }} ? null : {{ $loop->index }}"
                    class="flex w-full items-center justify-between gap-6 px-6 py-5 text-left font-semibold text-ink"
                >
                    {{ $item['q'] }}
                    <x-icon name="plus" class="size-5 shrink-0 text-muted transition-transform" ::class="open === {{ $loop->index }} && 'rotate-45'" />
                </button>
            </h3>
            <div
                id="faq-panel-{{ $loop->index }}-{{ $uid }}"
                role="region"
                aria-labelledby="faq-btn-{{ $loop->index }}-{{ $uid }}"
                x-show="open === {{ $loop->index }}"
                x-collapse
                @if (! $loop->first) x-cloak @endif
            >
                <p class="px-6 pb-6 leading-relaxed whitespace-pre-line text-muted">{{ $item['a'] }}</p>
            </div>
        </div>
    @endforeach
</div>
