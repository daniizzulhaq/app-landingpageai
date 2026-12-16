{{-- Payment-method mark. <x-coin symbol="usdt|trx|btc" class="size-8" /> --}}
@props(['symbol'])

@php
    $title = ['usdt' => 'USDT (TRC20)', 'trx' => 'TRX (Tron)', 'btc' => 'Bitcoin'][$symbol] ?? strtoupper($symbol);
@endphp

<svg viewBox="0 0 32 32" {{ $attributes->merge(['class' => 'size-8', 'role' => 'img', 'aria-label' => $title]) }}>
    @switch($symbol)
        @case('usdt')
            <circle cx="16" cy="16" r="16" fill="#26A17B" />
            <path fill="#fff" d="M17.8 17.4v0c-.1 0-.8.1-2 .1-1 0-1.7 0-2-.1v0c-3.6-.2-6.3-.8-6.3-1.6s2.7-1.4 6.3-1.6v2.5c.3 0 1 .1 2 .1 1.2 0 1.8-.1 2-.1v-2.5c3.6.2 6.2.8 6.2 1.6s-2.6 1.4-6.2 1.6m0-3.4v-2.2h5V8.4H9.2v3.4h5V14c-4.1.2-7.2 1-7.2 2s3.1 1.8 7.2 2v7.1h3.6V18c4.1-.2 7.1-1 7.1-2s-3-1.8-7.1-2" />
            @break
        @case('trx')
            <circle cx="16" cy="16" r="16" fill="#EB0029" />
            <path fill="none" stroke="#fff" stroke-width="1.6" stroke-linejoin="round" d="M8.2 8.6 24.4 11.6 15.3 24.2Z M8.2 8.6 15.3 24.2 17 13.4Z M17 13.4 24.4 11.6" />
            @break
        @case('btc')
            <circle cx="16" cy="16" r="16" fill="#F7931A" />
            <g transform="translate(5.2 5.2) scale(.9)" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11.767 19.089c4.924.868 6.14-6.025 1.216-6.894m-1.216 6.894L5.86 18.047m5.908 1.042-.347 1.97m1.563-8.864c4.924.869 6.14-6.025 1.215-6.893m-1.215 6.893-3.94-.694m5.155-6.2L8.29 4.26m5.908 1.042.348-1.97M7.48 20.364l3.126-17.727" />
            </g>
            @break
        @default
            <circle cx="16" cy="16" r="16" fill="#315D78" />
            @if ($symbol === 'bank')
                <path d="M7 13 16 7l9 6M8 25h16M10 15v7m6-7v7m6-7v7" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            @elseif ($symbol === 'qris')
                <g fill="none" stroke="#fff" stroke-width="2"><path d="M8 8h6v6H8zm10 0h6v6h-6zM8 18h6v6H8zM18 18h3v3h3v3h-6z" /></g>
            @else
                <rect x="7" y="10" width="18" height="14" rx="3" fill="none" stroke="#fff" stroke-width="2" />
                <path d="M8 11V9a2 2 0 0 1 2-2h11m0 9h4v5h-4z" fill="none" stroke="#fff" stroke-width="2" />
            @endif
    @endswitch
</svg>
