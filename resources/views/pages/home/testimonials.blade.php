<section class="mt-24 border-y border-line bg-paper/60 py-20" aria-labelledby="testi-title"
    x-data="{
        scroll(dir) { const rail = this.$refs.rail; rail.scrollBy({ left: dir * rail.clientWidth * 0.85, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }); },
    }">
    <div class="mx-auto max-w-[1200px] px-5 sm:px-8">
        <div class="flex items-end justify-between gap-6">
            <div>
                <p class="text-xs font-semibold tracking-[0.18em] text-muted uppercase">{{ __('Reviews') }}</p>
                <h2 id="testi-title" class="mt-2 font-display text-3xl font-semibold tracking-tight sm:text-4xl">{{ __('What buyers say') }}</h2>
            </div>
            <div class="hidden gap-2 sm:flex">
                <button type="button" @click="scroll(-1)" class="grid size-11 place-items-center rounded-full border border-line bg-surface hover:border-ink/30">
                    <span class="sr-only">{{ __('Previous reviews') }}</span><x-icon name="chevron-left" class="size-5" />
                </button>
                <button type="button" @click="scroll(1)" class="grid size-11 place-items-center rounded-full border border-line bg-surface hover:border-ink/30">
                    <span class="sr-only">{{ __('Next reviews') }}</span><x-icon name="chevron-right" class="size-5" />
                </button>
            </div>
        </div>

        <ul x-ref="rail" class="no-scrollbar -mx-5 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto px-5 pb-2 sm:mx-0 sm:px-0" tabindex="0" aria-label="{{ __('Reviews') }}">
            @foreach ($testimonials as $t)
                @php($lang = \App\Support\Locales::all()[$t->locale] ?? null)
                <li class="w-[85%] shrink-0 snap-start sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)]">
                    <figure class="flex h-full flex-col rounded-2xl border border-line bg-surface p-7">
                        <div class="flex items-center justify-between">
                            <div class="flex gap-0.5 text-clay" role="img" aria-label="{{ __('Rated :n out of 5', ['n' => $t->rating]) }}">
                                @for ($s = 1; $s <= 5; $s++)
                                    <x-icon name="star" @class(['size-4', 'fill-current' => $s <= $t->rating, 'opacity-30' => $s > $t->rating]) />
                                @endfor
                            </div>
                            @if ($lang)
                                <x-badge>{{ $lang['label'] }}</x-badge>
                            @endif
                        </div>
                        <blockquote class="mt-5 flex-1 leading-relaxed text-ink" @if ($lang) lang="{{ $lang['html'] }}" @endif>
                            “{{ $t->body }}”
                        </blockquote>
                        <figcaption class="mt-6 border-t border-line pt-4 text-sm">
                            <span class="font-semibold">{{ $t->name }}</span>
                            @if ($t->product_name)
                                <span class="text-muted"> · {{ $t->product_name }}</span>
                            @endif
                        </figcaption>
                    </figure>
                </li>
            @endforeach
        </ul>
    </div>
</section>
