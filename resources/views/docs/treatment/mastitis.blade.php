@use('App\Support\Money')
@php
    $signs = [
        ['🔥', __('Hot udder'), __('One or more quarters feel hot, swollen and hard.')],
        ['😣', __('Pain'), __('The cow kicks or moves away when you touch the udder.')],
        ['🥛', __('Changed milk'), __('The milk is watery, has clots or flakes, or has blood or pus.')],
        ['🌡️', __('Fever and dull'), __('She eats less, gives less milk and stands dull.')],
    ];
    $steps = [
        ['💦', __('First, spray water on the udder at high speed for 4 to 5 minutes. Do not make it shorter.')],
        ['🥛', __('Milk the udder out fully. Do not leave any milk in the teat. The cow will kick, but you must do it.')],
        ['🧊', __('Hold an ice pack on the udder for 10 to 15 minutes.')],
        ['🧻', __('Wipe the udder with a clean, nice cloth.')],
        ['🫒', __('Mix a little mustard oil with camphor (kopur) and rub it all over the udder.')],
    ];
    $prevent = [
        __('Do not milk when the cow is dirty. Clean the cow first, then milk.'),
        __('Give feed after milking, so the cow does not lie down at once. Keep her standing for at least 1 hour after milking.'),
        __('If milk falls on the floor after milking, wash it away and clean the floor.'),
        __('Spray a safe germ killer (disinfectant) every morning and evening.'),
        __('Put glycerine on the teats every night. Then the udder will not crack.'),
        __('Milk the udder out fully every day, twice a day. Never leave milk in the udder.'),
        __('Milk at the same times each day.'),
        __('Wash the udder and clean it before each milking.'),
    ];
    $callVet = [
        __('There is blood or pus in the milk.'),
        __('The cow has a high fever, or does not eat at all.'),
        __('The udder is very hard, or has turned dark or blue.'),
        __('She cannot stand, or she is getting weaker.'),
        __('There is no improvement after 2 days of care.'),
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>
                <a href="{{ route('docs.treatment') }}" class="text-gray-400 hover:text-gray-600">{{ __('Treatment (chikitsha)') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Mastitis (olan fola)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="overflow-hidden bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('Mastitis (olan fola) in dairy cows: treatment') }}</h1>
                <x-doc-motion :emojis="['🐄','🥛','🩺']" />
                <p class="mt-2 text-gray-700">{{ __('Mastitis is an infection of the udder. If it is found early and treated, most cows get better. If it is late, the udder can be spoiled for good.') }}</p>
                <p class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-semibold text-red-800">🌙 {{ __('If you find it at night, do not go to sleep. Treat the cow at once, even if it is late.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. {{ __('Signs of mastitis') }}</h2>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4 text-center text-sm">
                    @foreach ($signs as [$icon, $title, $text])
                        <div class="rounded-lg border border-rose-200 bg-rose-50 p-3">
                            <p class="text-4xl">{{ $icon }}</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(2) }}. {{ __('What to do at once') }}</h2>
                <ol class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($steps as $i => [$icon, $text])
                        <li class="flex gap-3 rounded-lg bg-rose-50 p-3"><span class="text-2xl">{{ $icon }}</span><span>{{ $text }}</span></li>
                    @endforeach
                </ol>
                <p class="mt-3 rounded-lg bg-rose-100 p-3 text-center text-sm font-semibold text-rose-900">🔁 {{ __('Do all of this 2 to 3 times a day.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. {{ __('How to prevent mastitis') }}</h2>
                <img src="{{ asset('images/docs/mastitis/udder-care.jpg') }}" data-zoom alt="{{ __('Putting glycerine on the teats') }}" class="mt-3 max-h-72 w-full cursor-zoom-in rounded-md object-cover" loading="lazy">
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($prevent as $line)
                        <li class="flex gap-3 rounded-lg bg-gray-50 p-3"><span class="text-brand-700">✔</span><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">🚨 {{ __('Call the vet if') }}</h2>
                <ul class="mt-2 space-y-2 text-sm text-red-900">
                    @foreach ($callVet as $line)
                        <li class="flex items-start gap-2"><span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-red-600"></span>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Related guides') }}</h2>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('docs.cow-dry-period') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Rules for stopping milk of a cow') }}</a>
                    <a href="https://www.youtube.com/watch?v=6M4q0tXG7Gs" target="_blank" rel="noopener" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">▶ {{ __('Watch the video') }} ↗</a>
                    <a href="{{ route('docs.treatment') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Treatment (chikitsha)') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
