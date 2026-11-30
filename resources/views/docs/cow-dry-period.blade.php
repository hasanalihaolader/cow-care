@use('App\Support\Money')
@php
    $days = [
        [1, '12', true, true, true, __('Say your cow drinks 18 litres of water a day. Cut 30% and give 12 litres.')],
        [2, '6', true, true, true, __('Cut another 30% of the 18 litres. Give 6 litres.')],
        [3, '1-2', true, true, true, __('No water to drink. Give only a little for thirst.')],
        [4, '6', true, true, false, __('No green grass.')],
        [5, '6', true, true, true, __('Green grass is back.')],
        [6, '12', true, true, true, __('Water is back to about two thirds.')],
    ];
    $taper = [
        __('Keep milking in the morning and in the evening. Do not stop milking on the first day.'),
        __('From the first day, watch the milk. It will go down slowly.'),
        __('When the milk comes down to 1 to 2 kg, milk only once a day.'),
        __('When the milk comes down to 1 kg, milk every second day.'),
        __('Stop milking when the milk looks thin and watery like water.'),
    ];
    $udderChecks = [
        ['✋', __('Is the udder hard?')],
        ['🐄', __('Is the cow limping or walking with difficulty?')],
        ['🔥', __('Is the udder hot, red or swollen?')],
        ['😣', __('Does she feel pain when you touch the udder?')],
    ];
    $care = [
        ['🧹', __('Keep the floor and the bedding clean and dry. The udder is open to germs at this time.')],
        ['👀', __('Look at the udder every day. Hot, hard, red or painful? Call the vet.')],
        ['⚖️', __('Do not let the cow get fat. Give only as much feed as she needs.')],
        ['🦴', __('Give the calcium, the supplements and the X-Zelit as in the care plan.')],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>
                <a href="{{ route('docs.cow-care') }}" class="text-gray-400 hover:text-gray-600">{{ __('Care of the dairy cow (gabi)') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Rules for stopping milk of a cow') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <p class="rounded-lg bg-red-50 p-3 text-sm font-semibold text-red-800">🚫 {{ __('Be careful. Never stop milking suddenly.') }}</p>
            <div class="overflow-hidden bg-gradient-to-br from-indigo-500 to-violet-700 p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-white">😴 {{ __('Rules for stopping milk of a cow') }}</h1>
<x-doc-motion :emojis="['🐄','😴','🥛','💧']" />
                <p class="mt-2 text-indigo-50">{{ __('The dry period is the rest time before calving, when the cow is not milked. It gives the udder time to heal and the cow time to build strength for the calf and the next milk.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. {{ __('When to start') }}</h2>
                <p class="mt-3 rounded-lg bg-violet-50 p-4 text-center text-xl font-bold text-violet-900">📅 {{ __('About 60 days before the expected calving date.') }}</p>
                <div class="mt-4 flex items-center text-center text-xs">
                    <div class="flex-1 rounded-s-full bg-emerald-400 py-2 font-semibold text-white">🥛 {{ __('Milking') }}</div>
                    <div class="flex-[0.9] bg-violet-500 py-2 font-semibold text-white">😴 {{ Money::digits(60) }} {{ __('days') }}</div>
                    <div class="rounded-e-full bg-pink-500 px-3 py-2 font-semibold text-white">🐮</div>
                </div>
                <p class="mt-3 text-sm text-gray-700">{{ __('Count back about 60 days from the date the calf is due. This is a general guide. Many sources say 45 to 65 days is right. Ask the vet for your cow.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(2) }}. {{ __('How to stop the milk') }}</h2>
                <p class="mt-3 rounded-lg bg-amber-50 p-4 text-sm text-amber-900">⚠️ {{ __('About 2 months before calving, the milk must be stopped. But while the milk keeps coming, you must keep milking the cow. If you do not, the udder gets mastitis and the udder tissue (olan) can be spoiled for good.') }}</p>
                <p class="mt-3 text-sm text-gray-700">{{ __('So the way is to make the milk stop coming. Start on the day you want to stop. The water example below is for a cow that drinks 18 litres a day.') }}</p>
                <div class="mt-3 overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full min-w-[560px] text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2 text-start font-semibold">{{ __('Day') }}</th>
                                <th class="px-3 py-2 text-center font-semibold">💧 {{ __('Water (litres)') }}</th>
                                <th class="px-3 py-2 text-center font-semibold">🌽 {{ __('Concentrate') }}</th>
                                <th class="px-3 py-2 text-center font-semibold">🌾 {{ __('Straw') }}</th>
                                <th class="px-3 py-2 text-center font-semibold">🌿 {{ __('Green grass') }}</th>
                                <th class="px-3 py-2 text-start font-semibold">{{ __('Note') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($days as [$n, $water, $conc, $straw, $grass, $note])
                                <tr>
                                    <td class="px-3 py-2 font-semibold text-gray-900">{{ Money::digits($n) }}</td>
                                    <td class="px-3 py-2 text-center font-bold text-sky-800">{{ Money::digits($water) }}</td>
                                    <td class="px-3 py-2 text-center">{{ $conc ? '✔' : '✖' }}</td>
                                    <td class="px-3 py-2 text-center">{{ $straw ? '✔' : '✖' }}</td>
                                    <td class="px-3 py-2 text-center">{{ $grass ? '✔' : '✖' }}</td>
                                    <td class="px-3 py-2 text-xs text-gray-600">{{ $note }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-2 text-xs text-gray-500">{{ __('Concentrate means the regular concentrate (dana) she gets every day.') }}</p>

                <h3 class="mt-5 font-semibold text-gray-900">🥛 {{ __('How to milk while the milk goes down') }}</h3>
                <ol class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($taper as $i => $line)
                        <li class="flex gap-3 rounded-lg bg-violet-50 p-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-600 text-xs font-bold text-white">{{ Money::digits($i + 1) }}</span><span>{{ $line }}</span></li>
                    @endforeach
                </ol>
                <h3 class="mt-5 font-semibold text-gray-900">👀 {{ __('After you stop milking: check the udder') }}</h3>
                <p class="mt-2 text-sm text-gray-700">{{ __('Check the udder every day for the first few days after you stop milking. Look and feel for these signs:') }}</p>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($udderChecks as [$icon, $text])
                        <li class="flex gap-3 rounded-lg bg-amber-50 p-3"><span class="text-2xl">{{ $icon }}</span><span>{{ $text }}</span></li>
                    @endforeach
                </ul>
                <p class="mt-2 text-xs text-gray-500">{{ __('Ask the vet about dry cow udder medicine. Do not put any medicine in the udder by yourself.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. {{ __('Care in the dry period') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($care as [$icon, $text])
                        <li class="flex gap-3 rounded-lg bg-brand-50 p-3"><span class="text-2xl">{{ $icon }}</span><span>{{ $text }}</span></li>
                    @endforeach
                </ul>
                <p class="mt-3 text-xs text-gray-500">{{ __('This is a general guide, not a farm plan. Your vet knows your cow best.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('docs.cow-care') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Care of the dairy cow (gabi)') }}</a>
                    <a href="{{ route('docs.cow-feed') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Regular feed for cattle (khabar)') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
