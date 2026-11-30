@use('App\Support\Money')
@php
    $plan = [
        [5, '🩸', __('Month 5: iron'), __('Give iron in the 5th month.'), 'bg-red-50 border-red-200'],
        [6, '🪱', __('Month 6: deworm first, then zinc or liver tonic'), __('Give the dewormer first. After that, give zinc or a liver tonic.'), 'bg-amber-50 border-amber-200'],
        [7, '🧂', __('Month 7: Nutri Gold (mineral)'), __('Give Nutri Gold, a mineral supplement, in the 7th month.'), 'bg-sky-50 border-sky-200'],
        [8, '⚡', __('Month 8: zinc again'), __('Give zinc again in the 8th month.'), 'bg-violet-50 border-violet-200'],
    ];
    $marks = [5 => '🩸', 6 => '🪱', 7 => '🧂', 8 => '⚡', 9 => '🐮'];
@endphp

<style>
    @keyframes sway { 0%,100% { transform: rotate(-4deg); } 50% { transform: rotate(4deg); } }
    @keyframes grow { 0%,100% { transform: scale(1); } 50% { transform: scale(1.1); } }
    .anim-sway { animation: sway 3s ease-in-out infinite; transform-origin: 50% 100%; }
    .anim-grow { animation: grow 2.4s ease-in-out infinite; }
    @media (prefers-reduced-motion: reduce) { .anim-sway, .anim-grow { animation: none; } }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Care of the dairy cow (gabi)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center gap-5 overflow-hidden bg-gradient-to-br from-pink-500 to-rose-600 p-6 shadow-sm sm:rounded-lg">
                <div class="hidden shrink-0 text-6xl sm:block" aria-hidden="true"><span class="anim-sway inline-block">🐄</span><span class="anim-grow inline-block text-3xl">🍼</span></div>
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ __('Care of the dairy cow (gabi) and the pregnant cow') }}</h1>
<x-doc-motion :emojis="['🐄','🥛','🌿']" />
                    <p class="mt-2 text-pink-50">{{ __('Look after the udder, keep her body in good shape, and give the right care in each month of pregnancy.') }}</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. 🥛 {{ __('After milking') }}</h2>
                    <p class="mt-3 rounded-lg bg-pink-50 p-3 text-center text-lg font-bold text-pink-900">⏱️ {{ __('After milking, keep the cow standing for 2 hours.') }}</p>
                    <p class="mt-3 text-sm text-gray-700">{{ __('Do not let her sit or lie down at once. If she lies down, the teat is still open and germs can get in. This can cause mastitis (udder infection).') }}</p>
                    <p class="mt-2 text-sm text-gray-700">💡 {{ __('Tip: put fresh feed in front of her right after milking, so she stands and eats.') }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(2) }}. ⚖️ {{ __('Do not let fat build up') }}</h2>
                    <p class="mt-3 rounded-lg bg-amber-50 p-3 text-center text-lg font-bold text-amber-900">{{ __('Do not let fat build up on the cow\'s body. A fat cow may not come on heat.') }}</p>
                    <p class="mt-3 text-sm text-gray-700">🚫 {{ __('Do not feed food that makes fat, such as rice starch water (bhater mar) or rice porridge (jau).') }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. 🤰 {{ __('Month by month plan') }}</h2>
                <p class="mt-1 text-xs text-gray-500">{{ __('These are the months of pregnancy.') }}</p>

                <div class="mt-4 grid grid-cols-9 gap-1 text-center text-xs">
                    @foreach (range(1, 9) as $m)
                        <div class="rounded-md border p-1 {{ isset($marks[$m]) ? 'border-brand-400 bg-brand-50' : 'border-gray-200 bg-gray-50' }}">
                            <p class="font-semibold text-gray-700">{{ Money::digits($m) }}</p>
                            <p class="text-lg leading-6">{{ $marks[$m] ?? '·' }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-1 grid grid-cols-9 gap-1">
                    <div class="col-start-7 col-span-2 h-2 rounded-full bg-sky-400" title="{{ __('Cow that gives a lot of milk: calcium') }}"></div>
                </div>
                <p class="mt-1 text-end text-[11px] text-sky-700">{{ __('Cow that gives a lot of milk: calcium') }} ({{ Money::digits(7) }}–{{ Money::digits(8) }})</p>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($plan as [$m, $icon, $title, $text, $tone])
                        <div class="rounded-lg border p-4 text-sm {{ $tone }}">
                            <p class="text-3xl">{{ $icon }}</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p>
                        </div>
                    @endforeach
                    <div class="rounded-lg border border-sky-300 bg-sky-50 p-4 text-sm sm:col-span-2">
                        <p class="text-3xl">🦴</p>
                        <p class="mt-1 font-semibold text-gray-900">{{ __('Cow that gives a lot of milk: calcium') }}</p>
                        <p class="text-gray-700">{{ __('For a cow that gives a lot of milk: from the 7th month to the 8th month of pregnancy, keep her apart and give calcium. Do not give it in the last month before the calf is born.') }}</p>
                        <p class="mt-1 font-semibold text-sky-900">{{ __('Dose: 100 g, in the first 10 days of each month.') }}</p>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-4 rounded-lg border-2 border-brand-300 bg-brand-50 p-4 text-sm sm:flex-row">
                    <img src="{{ asset('images/docs/care/x-zelit.jpg') }}" data-zoom alt="X-Zelit" class="h-44 w-auto cursor-zoom-in self-start rounded-md" loading="lazy">
                    <div>
                        <p class="text-3xl">🐮</p>
                        <p class="mt-1 font-semibold text-gray-900">{{ __('15 days before the calf is born: X-Zelit') }}</p>
                        <p class="text-gray-700">{{ __('Give X-Zelit for the 15 days before delivery.') }}</p>
                        <p class="mt-2 text-xs text-gray-600">{{ __('X-Zelit animal feed supplement, 1 kg tub. The tub says each kg contains 800 g of synthetic sodium aluminosilicate. Read the tub for the amount to give.') }}</p>
                    </div>
                </div>

                <p class="mt-4 rounded-md border-s-4 border-amber-500 bg-amber-50 px-3 py-2 text-sm text-amber-900">⚠️ {{ __('Before you give zinc or a liver tonic, deworm the cow.') }}</p>
                <p class="mt-3 text-xs text-gray-500">{{ __('Farm note. These steps are from the farm plan. Ask the vet if you are unsure.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(4) }}. 💉 {{ __('Vaccines in pregnancy') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    <li class="flex gap-3 rounded-lg bg-brand-50 p-3"><span>✅</span><span>{{ __('Pregnant cows can be vaccinated against FMD, black quarter and haemorrhagic septicaemia.') }}</span></li>
                    <li class="flex gap-3 rounded-lg bg-red-50 p-3"><span>🚫</span><span>{{ __('Do not give anthrax vaccine to a pregnant cow. It can cause abortion.') }}</span></li>
                    <li class="flex gap-3 rounded-lg bg-amber-50 p-3"><span>⚠️</span><span>{{ __('It is better not to give the LSD vaccine in pregnancy.') }}</span></li>
                    <li class="flex gap-3 rounded-lg bg-gray-50 p-3"><span>📅</span><span>{{ __('Do not give all vaccines together. Keep a gap of 1 month between two vaccines.') }}</span></li>
                </ul>
                <a href="{{ route('docs.cow-vaccination') }}" class="mt-3 inline-block text-sm font-semibold text-brand-700 underline print:hidden">{{ __('Read the full vaccination guide') }} ↗</a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 print:hidden">
                <a href="{{ route('docs.cow-dry-period') }}" class="bg-white p-5 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <p class="text-3xl">😴</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ __('Rules for stopping milk of a cow') }}</p>
                    <p class="text-sm text-gray-600">{{ __('How to stop the milk before calving, and how to check the udder.') }}</p>
                </a>
                <a href="{{ route('docs.cow-feed') }}" class="bg-white p-5 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <p class="text-3xl">🌾</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ __('Regular feed for cattle (khabar)') }}</p>
                    <p class="text-sm text-gray-600">{{ __('The four parts of daily feed, a rough guide for amounts, and feed rules.') }}</p>
                </a>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Related guides') }}</h2>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('docs.cow-deworming') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Worms (krimi) in cattle and how to treat them') }}</a>
                    <a href="{{ route('docs.cow-liver-zinc') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Liver tonic and zinc for cattle: when to give') }}</a>
                    <a href="{{ route('docs.cow-vaccination') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Vaccination (tika) for cattle') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
