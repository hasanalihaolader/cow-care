@use('App\Support\Money')
@php
    $methods = [
        1 => [
            'title' => __('Smoke and Finish spray'),
            'icon' => '🥥',
            'tone' => 'border-amber-300 bg-amber-50',
            'badge' => 'bg-amber-500',
            'steps' => [
                __('Burn coconut husk (narikeler chobra) with incense (dhup) in the shed, so the smoke fills it.'),
                __('Spray Finish on the cow\'s body.'),
            ],
            'note' => __('Farm note: even if the cow licks the Finish off, it does not cause a big problem.'),
        ],
        2 => [
            'title' => __('Ectonil-Vet powder spray'),
            'icon' => '💨',
            'tone' => 'border-red-300 bg-red-50',
            'badge' => 'bg-red-600',
            'steps' => [
                __('Mix Ectonil-Vet powder in water.'),
                __('Spray it on the cow\'s body.'),
            ],
            'note' => null,
        ],
        3 => [
            'title' => __('Turpentine oil and camphor spray'),
            'icon' => '🧴',
            'tone' => 'border-brand-300 bg-brand-50',
            'badge' => 'bg-brand-600',
            'steps' => [
                __('Mix 2 ml turpentine oil (tarpin tel) in 1 litre of water.'),
                __('Add 2 g of camphor (kapur) or naphthalene (nepthalin) and mix well.'),
                __('Spray it on the cow, but never on the udder.'),
            ],
            'note' => __('Never put it on the udder. The strong smell goes into the milk.'),
        ],
    ];
    $habits = [
        ['🐄', __('Keep cow dung away'), __('Do not keep cow dung near the farm or around the shed. Dung is where flies breed.')],
        ['🏠', __('Keep the shed dry'), __('Try to keep the cows and the shed floor dry. Flies and mosquitoes love wet, dirty places.')],
        ['🧹', __('Clean every day'), __('Clear the dung, old feed and puddles every day.')],
    ];
@endphp

<style>
    @keyframes fly-a { 0%,100% { transform: translate(0,0) rotate(0); } 25% { transform: translate(46px,-22px) rotate(14deg); } 50% { transform: translate(92px,8px) rotate(-12deg); } 75% { transform: translate(34px,26px) rotate(10deg); } }
    @keyframes fly-b { 0%,100% { transform: translate(0,0) rotate(0); } 30% { transform: translate(-50px,18px) rotate(-14deg); } 60% { transform: translate(-90px,-16px) rotate(12deg); } 80% { transform: translate(-30px,-26px) rotate(-8deg); } }
    @keyframes smoke { 0% { transform: translateY(0) scale(.5); opacity: 0; } 20% { opacity: .65; } 100% { transform: translateY(-90px) scale(1.7); opacity: 0; } }
    @keyframes drop { 0% { transform: translate(0,0); opacity: 0; } 15% { opacity: .9; } 100% { transform: translate(36px,26px); opacity: 0; } }
    .anim-fly-a { animation: fly-a 5s ease-in-out infinite; }
    .anim-fly-b { animation: fly-b 6.5s ease-in-out infinite; }
    .anim-smoke { animation: smoke 3.2s ease-out infinite; }
    .anim-drop { animation: drop 1.6s ease-out infinite; }
    @media (prefers-reduced-motion: reduce) { .anim-fly-a, .anim-fly-b, .anim-smoke, .anim-drop { animation: none; } }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Flies and mosquitoes on the farm') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="relative overflow-hidden bg-gradient-to-br from-brand-600 to-brand-800 p-6 shadow-sm sm:rounded-lg">
                <span class="anim-fly-a pointer-events-none absolute text-3xl" style="right:9rem;top:3.5rem" aria-hidden="true">🪰</span>
                <span class="anim-fly-b pointer-events-none absolute right-10 top-10 text-2xl" aria-hidden="true">🦟</span>
                <span class="anim-fly-a pointer-events-none absolute bottom-6 right-24 text-2xl" aria-hidden="true" style="animation-delay:-2s">🪰</span>
                <h1 class="relative text-2xl font-bold text-white">{{ __('How to drive flies and mosquitoes out of the farm') }}</h1>
<x-doc-motion :emojis="['🪰','🦟','🌿']" />
                <p class="relative mt-3 max-w-2xl text-brand-50">{{ __('Flies and mosquitoes bite the cows, carry disease, lay eggs in sores, and make the milk drop. Here are 3 ways our farm keeps them away, and what to do so they do not come back.') }}</p>
                <div class="relative mt-4 flex flex-wrap gap-2 text-sm font-semibold text-white">
                    @foreach ($methods as $i => $m)
                        <span class="rounded-full bg-white/20 px-3 py-1">{{ Money::digits($i) }}. {{ $m['icon'] }} {{ $m['title'] }}</span>
                    @endforeach
                </div>
            </div>

            @foreach ($methods as $i => $m)
                <div class="rounded-xl border-2 p-6 shadow-sm {{ $m['tone'] }}">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full text-lg font-bold text-white {{ $m['badge'] }}">{{ Money::digits($i) }}</span>
                        <h2 class="text-lg font-bold text-gray-900">{{ __('Method') }} {{ Money::digits($i) }}: {{ $m['title'] }}</h2>
                        <span class="ms-auto text-4xl" aria-hidden="true">{{ $m['icon'] }}</span>
                    </div>

                    @if ($i === 1)
                        <div class="relative mx-auto mt-4 h-28 w-40 overflow-hidden" aria-hidden="true">
                            @foreach ([0, 1, 2] as $k)
                                <span class="anim-smoke absolute bottom-8 left-1/2 h-8 w-8 rounded-full bg-gray-400/70 blur-sm" style="animation-delay: {{ $k * 1.05 }}s; margin-left: {{ ($k - 1) * 12 }}px"></span>
                            @endforeach
                            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 text-5xl">🔥</span>
                        </div>
                    @elseif ($i === 3)
                        <div class="relative mx-auto mt-4 h-20 w-48" aria-hidden="true">
                            <span class="absolute left-2 top-4 text-5xl">🧴</span>
                            @foreach ([0, 1, 2, 3] as $k)
                                <span class="anim-drop absolute h-2 w-2 rounded-full bg-sky-400" style="left: {{ 62 + $k * 7 }}px; top: {{ 20 + $k * 5 }}px; animation-delay: {{ $k * 0.4 }}s"></span>
                            @endforeach
                            <span class="absolute right-2 top-2 text-5xl">🐄</span>
                        </div>
                    @endif

                    @if ($i === 2)
                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <figure class="rounded-lg bg-white p-2">
                                <img src="{{ asset('images/docs/ectonil-vet.jpg') }}" data-zoom alt="Ectonil-Vet" class="mx-auto max-h-64 w-auto cursor-zoom-in rounded" loading="lazy">
                            </figure>
                            <div class="text-sm text-gray-800">
                                <p class="font-bold">Ectonil-Vet {{ __('powder') }}</p>
                                <p class="text-xs text-gray-500">{{ __('Square Pharmaceuticals, Agrovet Division · 5 packets of 10 g') }}</p>
                                <p class="mt-2">{{ __('Each gram has metrifonate (trichlorfon) 1 g. The pack says it is for lice, mites, flies, ticks, skin bots (hump sore) and stomach bots.') }}</p>
                                <p class="mt-2 font-semibold">{{ __('From the pack: wash or spray the whole animal and repeat after 5 days. Mix 1.5 g in 1 litre of water (0.15%). Also spray the floors, walls, windows and doors where flies gather.') }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ __('We read this from a photo of the packet. Check the dose on your own pack.') }}</p>
                            </div>
                        </div>
                    @endif

                    <ol class="mt-4 space-y-2 text-sm text-gray-800">
                        @foreach ($m['steps'] as $n => $step)
                            <li class="flex gap-3 rounded-lg bg-white/80 p-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gray-800 text-xs font-bold text-white">{{ Money::digits($n + 1) }}</span><span>{{ $step }}</span></li>
                        @endforeach
                    </ol>

                    @if ($m['note'])
                        <p class="mt-3 rounded-md border-s-4 {{ $i === 3 ? 'border-red-500 bg-red-50 text-red-900' : 'border-amber-500 bg-white/80 text-amber-900' }} px-3 py-2 text-sm">{{ $i === 3 ? '🚫' : '📝' }} {{ $m['note'] }}</p>
                    @endif

                    @if ($i === 2)
                        <p class="mt-3 rounded-md border-s-4 border-red-500 bg-red-50 px-3 py-2 text-sm text-red-900">⚠️ {{ __('Metrifonate is a poison (an organophosphate). Wear gloves and a mask, spray in the open air, keep it off the feed, water and udder, and wash your hands after.') }}</p>
                    @endif
                    @if ($i === 3)
                        <p class="mt-3 rounded-md border-s-4 border-amber-500 bg-white/80 px-3 py-2 text-sm text-amber-900">⚠️ {{ __('Camphor and naphthalene balls are poisonous if eaten. Keep them where the cows and children cannot reach.') }}</p>
                    @endif
                </div>
            @endforeach

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">🛡️ {{ __('Stop them coming back') }}</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-3 text-sm">
                    @foreach ($habits as [$icon, $title, $text])
                        <li class="rounded-lg border border-gray-200 p-4"><span class="text-3xl">{{ $icon }}</span>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">📋 {{ __('The 3 methods at a glance') }}</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-100">
                        <thead class="text-gray-500">
                            <tr>
                                <th class="py-2 text-start font-medium">{{ __('Method') }}</th>
                                <th class="py-2 text-start font-medium">{{ __('What you use') }}</th>
                                <th class="py-2 text-start font-medium">{{ __('Where') }}</th>
                            </tr>
                        </thead>
                        <tr><td class="py-2 pe-3 font-semibold">{{ Money::digits(1) }}</td><td class="py-2 pe-3 text-gray-700">{{ __('Coconut husk and incense smoke, Finish spray') }}</td><td class="py-2 text-gray-700">{{ __('The shed, and the cow\'s body') }}</td></tr>
                        <tr><td class="py-2 pe-3 font-semibold">{{ Money::digits(2) }}</td><td class="py-2 pe-3 text-gray-700">Ectonil-Vet {{ __('powder in water') }}</td><td class="py-2 text-gray-700">{{ __('The cow\'s body, not the udder') }}</td></tr>
                        <tr><td class="py-2 pe-3 font-semibold">{{ Money::digits(3) }}</td><td class="py-2 pe-3 text-gray-700">{{ __('Turpentine oil, water and camphor or naphthalene') }}</td><td class="py-2 text-gray-700">{{ __('The cow\'s body, never the udder') }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Related guides') }}</h2>
                <a href="{{ route('docs.treatment-fmd') }}" class="mt-3 inline-block px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('FMD (kurarog)') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>
