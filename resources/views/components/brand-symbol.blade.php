@props(['style' => 'claude'])
<svg {{ $attributes->class('brand-symbol') }} viewBox="0 0 100 100" fill="none" aria-hidden="true">
    @if ($style === 'claude')
        <g fill="currentColor">
            @for ($i = 0; $i < 12; $i++)
                <path d="M45 8 53 5 55 41 51 52 45 45Z" transform="rotate({{ $i * 30 }} 50 50)" />
            @endfor
            <circle cx="50" cy="50" r="11" />
        </g>
    @elseif ($style === 'gemini')
        <path d="M50 3C54 31 69 46 97 50 69 54 54 69 50 97 46 69 31 54 3 50 31 46 46 31 50 3Z" fill="currentColor" />
    @elseif ($style === 'chatgpt')
        <g stroke="currentColor" stroke-width="5.5" stroke-linejoin="round">
            @for ($i = 0; $i < 6; $i++)
                <path d="M50 23C34 8 13 25 20 42L37 70 54 60 37 30C35 24 43 18 50 23Z" transform="rotate({{ $i * 60 }} 50 50)" />
            @endfor
        </g>
    @elseif ($style === 'bundle')
        @foreach ([0, 18, 36] as $y)
            <path d="M50 {{ 10 + $y }} 88 {{ 28 + $y }} 50 {{ 46 + $y }} 12 {{ 28 + $y }}Z" fill="currentColor" fill-opacity="{{ 1 - $loop->index * .22 }}" stroke="var(--cover-bg, #eee)" stroke-width="3" />
        @endforeach
    @else
        <g stroke="currentColor" stroke-width="4">
            <path d="M22 22H78V78H22ZM22 22 78 78M78 22 22 78" />
            <circle cx="22" cy="22" r="10" fill="var(--cover-bg, #e9e8dd)" /><circle cx="78" cy="22" r="10" fill="var(--cover-bg, #e9e8dd)" /><circle cx="22" cy="78" r="10" fill="var(--cover-bg, #e9e8dd)" /><circle cx="78" cy="78" r="10" fill="var(--cover-bg, #e9e8dd)" />
        </g>
    @endif
</svg>
