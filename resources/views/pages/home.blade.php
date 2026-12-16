@extends('layouts.app')

@section('content')
    @include('pages.home.hero')

    <section class="collection-section store-wrap" id="collection" aria-labelledby="products-title" x-data="{ category: 'all' }">
        <div class="section-heading">
            <div><p class="eyebrow">{{ __('THE GOOD STUFF, ALL IN ONE PLACE') }}</p><h2 id="products-title">{{ __('Find your unfair advantage.') }}</h2></div>
            <a class="text-link" href="{{ route('products.index') }}">{{ __('See all products') }}<x-icon name="plus" class="size-4" /></a>
        </div>
        <div class="collection-toolbar">
            <nav class="collection-tabs no-scrollbar" aria-label="{{ __('Categories') }}">
                <button type="button" @click="category = 'all'" :aria-pressed="(category === 'all').toString()" :class="category === 'all' && 'is-active'" class="collection-tab">{{ __('All products') }}<span>{{ $products->count() }}</span></button>
                @foreach ($categories as $category)
                    <button type="button" @click="category = @js($category->slug)" :aria-pressed="(category === @js($category->slug)).toString()" :class="category === @js($category->slug) && 'is-active'" class="collection-tab">{{ $category->name }}</button>
                @endforeach
            </nav>
            <span class="collection-caption"><x-icon name="sliders-horizontal" class="size-4" />{{ __('Curated for you') }}</span>
        </div>
        @if ($products->isEmpty())
            @include('partials.empty-state', ['icon' => 'package-search', 'title' => __('No products yet'), 'text' => __('New prompt packs are on the way. Check back soon.')])
        @else
            <div class="collection-grid">
                @foreach ($products as $product)
                    <div class="collection-item" x-show="category === 'all' || category === @js($product->category?->slug)"><x-product-card :product="$product" /></div>
                @endforeach
            </div>
            @foreach ($categories as $category)
                @if (! $products->contains('category_id', $category->id))
                    <div x-cloak x-show="category === @js($category->slug)" class="collection-empty">
                        <x-icon :name="$category->icon ?: 'package'" class="size-8" />
                        <h3>{{ $category->name }}</h3><p>{{ $category->description }}</p>
                        <x-button :href="route('products.index', ['kategori' => $category->slug])" variant="dark">{{ __('See all products') }}</x-button>
                    </div>
                @endif
            @endforeach
        @endif
        <div class="collection-footnote"><x-icon name="shield-check" class="size-4" />{{ __('A prompt does not work as described? We fix it or refund you.') }}</div>
    </section>

    <section class="story-section" aria-labelledby="why-title">
        <div class="store-wrap story-grid">
            <div class="story-art" aria-hidden="true">
                <span class="story-art-label">BUILT WITH INTENTION.</span>
                <div class="story-sun"><x-brand-symbol style="claude" /></div>
                <div class="story-orbits"><span></span><span></span><span></span></div>
                <p>Good input.<br><em>Great things.</em></p>
                <span class="story-art-foot">A HUMAN TOUCH, AT EVERY STEP. <span>✳</span></span>
            </div>
            <div class="story-copy">
                <p class="eyebrow">{{ __('A THOUGHTFUL WAY TO WORK WITH AI') }}</p>
                <h2 id="why-title">{{ __('Better prompts.') }}<br><em>{{ __('Better possibilities.') }}</em></h2>
                <p class="story-description">{{ __('Less trial and error. More of the work you love. Every pack is built around real tasks, tested with care, and ready to make your day a little easier.') }}</p>
                <div class="story-benefits">
                    @foreach ([
                        ['flask-conical', __('Tested on real tasks'), __('Every prompt is run on the model it is written for before it goes on sale.')],
                        ['refresh-cw', __('Free updates'), __('When models change, we update the pack and you get the new version free.')],
                        ['messages-square', __('Real support'), __('Stuck on a prompt? Message us on Telegram or WhatsApp and a person replies.')],
                    ] as [$icon, $title, $text])
                        <div class="story-benefit"><x-icon :name="$icon" class="size-5" /><div><h3>{{ $title }}</h3><p>{{ $text }}</p></div></div>
                    @endforeach
                </div>
                <a href="{{ route('products.index') }}" class="text-link">{{ __('Find your next favourite') }}<x-icon name="plus" class="size-4" /></a>
            </div>
        </div>
    </section>

    @if ($bestSellers->isNotEmpty())
        <section class="store-wrap best-section" aria-labelledby="best-title">
            <div class="section-heading"><div><p class="eyebrow">{{ __('THE SHORTLIST') }}</p><h2 id="best-title">{{ __('A good place to start.') }}</h2></div><span class="section-side-note">{{ __('What other buyers pick first') }}</span></div>
            <div class="best-grid">@foreach ($bestSellers as $product)<x-product-card :product="$product" featured />@endforeach</div>
        </section>
    @endif

    <section class="service-strip store-wrap" aria-label="{{ __('Why us') }}">
        @foreach ([
            ['package-check', __('Made to be useful'), __('Tested on real tasks')],
            ['languages', __('Three languages'), __('Indonesian, English & Chinese')],
            ['shield-check', __('Fix-or-refund guarantee'), __('A little peace of mind, included.')],
            ['wallet', __('Pay your way'), __('Choose from the payment methods available at checkout.')],
        ] as [$icon, $title, $text])
            <div><x-icon :name="$icon" class="size-6" /><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
        @endforeach
    </section>

    @if ($stats['orders'] > 0)
        <section class="store-wrap real-stats" aria-label="{{ __('Store statistics') }}">
            <div><p class="eyebrow">{{ __('REAL PEOPLE. REAL POSSIBILITIES.') }}</p><h2>{{ __('Small tools. Real impact.') }}</h2></div>
            <dl><div><dd>{{ number_format($stats['orders']) }}</dd><dt>{{ __('Orders completed') }}</dt></div><div><dd>{{ number_format($stats['customers']) }}</dd><dt>{{ __('Customers') }}</dt></div></dl>
        </section>
    @endif
    @if ($recentOrders->isNotEmpty())
        <section class="store-wrap recent-orders" aria-labelledby="recent-title">
            <div class="section-heading"><div><p class="eyebrow">{{ __('Recent orders') }}</p><h2 id="recent-title">{{ __('On their way to better work.') }}</h2></div><x-icon name="package-check" class="size-6 text-accent" /></div>
            <ul>@foreach ($recentOrders as $order)
                @php($item = $order->items->first())
                <li><x-icon name="check" class="size-4 text-success-ink" /><span class="font-semibold">{{ $order->maskedName() }}</span><span class="min-w-0 flex-1 truncate text-muted">{{ $item?->product?->name ?? $item?->product_name }}</span><time datetime="{{ $order->paid_at?->toIso8601String() }}">{{ $order->paid_at?->diffForHumans() }}</time></li>
            @endforeach</ul>
        </section>
    @endif
    @if ($testimonials->isNotEmpty())@include('pages.home.testimonials')@endif

    <section id="how-to-order" class="how-section store-wrap" aria-labelledby="how-title">
        <div class="section-heading"><div><p class="eyebrow">{{ __('FROM CURIOUS TO CREATING') }}</p><h2 id="how-title">{{ __('Three little steps. You are in.') }}</h2></div><a href="{{ route('orders.check') }}" class="text-link">{{ __('Track order') }}<x-icon name="plus" class="size-4" /></a></div>
        <ol class="steps-grid">
            @foreach ([
                ['mouse-pointer-click', __('Find your fit.'), __('Pick a prompt pack and package, then fill in your email and contact.')],
                ['wallet', __('Make it yours.'), __('Choose a payment method, send the exact amount, then upload your transfer proof.')],
                ['sparkles', __('Make something great.'), __('We check the transfer and send your pack by email and on the order page.')],
            ] as $i => [$icon, $title, $text])
                <li><div class="step-top"><span>0{{ $i + 1 }}</span><x-icon :name="$icon" class="size-6" /></div><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ol>
    </section>

    @if ($faqs->isNotEmpty())
        <section id="faq" class="faq-section store-wrap" aria-labelledby="faq-title">
            <div><p class="eyebrow">{{ __('A FEW THINGS TO KNOW') }}</p><h2 id="faq-title">{{ __('Good questions.') }}<br><em>{{ __('Straight answers.') }}</em></h2><p class="faq-intro">{{ __('A little clarity before your next big idea.') }}</p>@if ($url = \App\Models\Setting::telegramUrl())<a href="{{ $url }}" target="_blank" rel="noopener" class="text-link">{{ __('Talk to a real person') }}<x-icon name="message-circle" class="size-4" /></a>@endif</div>
            @include('partials.faq-list', ['items' => $faqs->map(fn ($f) => ['q' => $f->question, 'a' => $f->answer])])
        </section>
    @endif

    <section class="store-wrap closing-section">
        <div class="closing-card"><div><p class="eyebrow">{{ __('YOUR NEXT CHAPTER STARTS WITH A PROMPT') }}</p><h2>{{ __('Big ideas look good on you.') }}</h2><p>{{ __('Find the tools to bring them to life.') }}</p><div class="closing-actions"><x-button :href="route('products.index')" variant="dark" size="lg">{{ __('Explore the collection') }}<x-icon name="plus" class="size-4" /></x-button>@if ($url = \App\Models\Setting::whatsappUrl())<a href="{{ $url }}" target="_blank" rel="noopener" class="text-link">{{ __('Chat on WhatsApp') }}<x-icon name="message-circle" class="size-4" /></a>@endif</div></div><x-brand-symbol style="claude" class="closing-flower" /></div>
    </section>
@endsection
