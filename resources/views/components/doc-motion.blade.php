@props(['emojis' => []])

@once
    <style>
        @keyframes doc-motion-bob { 0%, 100% { transform: translateY(0) rotate(-6deg); } 50% { transform: translateY(-10px) rotate(6deg); } }
        .doc-motion-item { display: inline-block; animation: doc-motion-bob 1.8s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .doc-motion-item { animation: none; } }
    </style>
@endonce

<div class="mt-3 flex items-end gap-4 text-4xl print:hidden" aria-hidden="true">
    @foreach ($emojis as $i => $emoji)
        <span class="doc-motion-item" style="animation-delay: {{ $i * 0.25 }}s">{{ $emoji }}</span>
    @endforeach
</div>
