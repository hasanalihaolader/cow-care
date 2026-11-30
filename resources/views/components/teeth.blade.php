@props(['permanent' => 0, 'worn' => false, 'numbers' => false])

<svg {{ $attributes->merge(['class' => 'w-full']) }} viewBox="0 0 240 {{ $numbers ? 122 : 104 }}" role="img" aria-label="{{ __('Cow teeth') }}">
    <path d="M24 8 Q120 -6 216 8 L210 24 Q120 36 30 24 Z" fill="#f2c6c6" stroke="#c98f8f" stroke-width="1.5"/>
    @foreach (range(0, 7) as $i)
        @php
            $d = $i - 3.5;
            $pair = $i < 4 ? 3 - $i : $i - 4;
            $perm = $pair < $permanent / 2;
            [$w, $h] = $perm ? [24, $worn ? 24 : 40] : [15, 24];
        @endphp
        <g transform="translate({{ 120 + $d * 28 }} {{ round(76 + 0.8 * $d * $d + 3, 1) }}) rotate({{ round($d * 4.5, 1) }})">
            <path d="{{ \App\Support\ToothShape::path($w, $h) }}"
                fill="{{ $perm ? ($worn ? '#f3e6bd' : '#fffdf5') : '#eef2f8' }}"
                stroke="{{ $perm ? '#111' : '#94a3b8' }}"
                stroke-width="{{ $perm ? 2.6 : 1.2 }}" stroke-linejoin="round"/>
            @if ($perm && $worn)
                <ellipse cx="0" cy="-18" rx="6" ry="2.6" fill="#6b4e16"/>
            @endif
        </g>
    @endforeach
    <path d="M0 90.7 Q120 61.3 240 90.7 V104 H0 Z" fill="#f4a9a9" stroke="#d47c7c" stroke-width="1.5"/>
    @if ($numbers)
        @foreach ([[14, 1], [42, 2], [70, 3], [98, 4]] as [$off, $n])
            @foreach ([120 - $off, 120 + $off] as $cx)
                <circle cx="{{ $cx }}" cy="114" r="7" fill="#27591c"/>
                <text x="{{ $cx }}" y="117.5" text-anchor="middle" font-size="10" font-weight="700" fill="#fff">{{ \App\Support\Money::digits($n) }}</text>
            @endforeach
        @endforeach
    @endif
</svg>
