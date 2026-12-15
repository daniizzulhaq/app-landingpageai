<section class="store-hero">
    <div class="store-wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow"><span class="tiny-spark">✳</span> {{ __('A little prompt. A big possibility.') }}</p>
            <h1>{{ __('Your next big idea,') }} <em>{{ __('starts here.') }}</em></h1>
            <p class="hero-description">{{ __('Thoughtfully crafted prompts and workflows. Make more of Claude, Gemini and ChatGPT, one great idea at a time.') }}</p>
            <div class="hero-actions">
                <x-button :href="route('products.index')" size="lg" variant="dark">{{ __('Explore the collection') }} <x-icon name="plus" class="size-4" /></x-button>
                <a href="#how-to-order" class="hero-secondary"><span class="play-circle"><x-icon name="play" class="size-3 fill-current" /></span>{{ __('How it works') }}</a>
            </div>
            <div class="hero-note"><x-icon name="badge-check" class="size-4" /> {{ __('Tested prompts. Human support. Yours to keep.') }}</div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
            <div class="art-cross cross-one">+</div><div class="art-cross cross-two">+</div>
            <span class="art-caption">A TOOLKIT FOR YOUR NEXT CHAPTER</span>
            <div class="art-main-card">
                <div class="art-card-top"><span>THE CREATIVE COLLECTION</span><span>↗</span></div>
                <div class="art-flower"><x-brand-symbol style="claude" /></div>
                <p>Less busywork.<br><em>More possibility.</em></p>
                <div class="art-card-bottom"><span>HUMAN IDEAS. AI SUPERPOWERS.</span><span>✳</span></div>
            </div>
            <div class="art-float art-gemini"><x-brand-symbol style="gemini" /><span>Gemini<span>RESEARCH & DISCOVERY</span></span></div>
            <div class="art-float art-chatgpt"><x-brand-symbol style="chatgpt" /><span>ChatGPT<span>EVERYDAY, ELEVATED.</span></span></div>
            <div class="art-label"><span>✧</span> {{ __('Made for your best work.') }}</div>
            <span class="art-edition">PROMPTS / WORKFLOWS / POSSIBILITIES</span>
        </div>
    </div>
    <div class="hero-trust store-wrap">
        <span class="trust-intro">{{ __('Good ideas deserve good tools.') }}</span>
        <span class="tool-wordmark"><x-brand-symbol style="claude" />Claude</span>
        <span class="tool-wordmark gemini-wordmark"><x-brand-symbol style="gemini" />Gemini</span>
        <span class="tool-wordmark"><x-brand-symbol style="chatgpt" />ChatGPT</span>
        <span class="trust-payment"><x-icon name="wallet" class="size-4" /> USDT · TRX · BTC</span>
    </div>
</section>
