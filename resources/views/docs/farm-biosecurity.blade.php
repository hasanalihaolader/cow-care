@use('App\Support\Money')
@php
    $steps = [
        ['🧹', __('Keep the farm clean always'), __('Clear the dung, urine and rubbish every day.'), null, [__('Once a week, clean the farm with a disinfectant (jibanunashok).'), __('Do not throw dung in or near the farm, because it breeds flies and mosquitoes.')]],
        ['🌤️', __('Keep the floor dry and comfortable'), __('Make sure the floor is dry and comfortable.'), __('A wet floor raises the risk of mastitis, foot rot (khura rog) and other infections.')],
        ['💧', __('Give clean drinking water'), __('Give pure, clean water.'), __('Dirty water can cause diarrhoea and other diseases.')],
        ['🥣', __('Clean the manger every day'), __('Wash the feed manger every day.'), __('If there is algae (shaola) in the manger, the cow gets stomach trouble and eats less.')],
        ['🚧', __('Keep new cattle in quarantine'), __('Keep a newly bought cow apart for at least 14 days.'), __('Watch it for any disease. Join it to the main farm only after that.')],
        ['🚪', __('Control visitors'), __('Limit the entry of people who have no work on the farm.'), __('Make everyone who comes in use a footbath or a disinfectant.')],
    ];
    $cols = ['border-brand-200 bg-brand-50', 'border-amber-200 bg-amber-50', 'border-sky-200 bg-sky-50', 'border-rose-200 bg-rose-50', 'border-violet-200 bg-violet-50', 'border-emerald-200 bg-emerald-50'];
    $daily = [__('Clear dung, urine and rubbish'), __('Check that the floor is dry'), __('Give clean water'), __('Wash the manger'), __('Check the footbath and who comes in')];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Farm cleanliness and biosecurity') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('Farm cleanliness and biosecurity') }}</h1>
                <x-doc-motion :emojis="['🧹','🛡️','🐄']" />
                <p class="mt-3 text-gray-700">{{ __('Biosecurity means keeping disease out of the farm and stopping it from spreading. A clean farm, clean water and careful control of new cattle and visitors keep the herd healthy.') }}</p>
            </div>

            @foreach ($steps as $i => $step)
                @php [$icon, $title, $text, $why] = $step; $points = $step[4] ?? []; @endphp
                <div class="rounded-xl border-2 p-5 shadow-sm {{ $cols[$i % count($cols)] }}">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-600 font-bold text-white">{{ Money::digits($i + 1) }}</span>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-bold text-gray-900">{{ $title }}</h2>
                            <p class="mt-1 text-sm text-gray-800">{{ $text }}</p>
                            @if ($why)<p class="mt-1 text-sm text-gray-700">{{ $why }}</p>@endif
                            @if (! empty($points))
                                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm font-medium text-gray-900">
                                    @foreach ($points as $point)<li>{{ $point }}</li>@endforeach
                                </ul>
                            @endif
                            @if (! empty($points))
                                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm font-medium text-gray-900">
                                    @foreach ($points as $point)<li>{{ $point }}</li>@endforeach
                                </ul>
                            @endif
                        </div>
                        <span class="text-3xl" aria-hidden="true">{{ $icon }}</span>
                    </div>

                    @if ($i === 4)
                        <svg viewBox="0 0 560 110" class="mt-4 w-full" role="img" aria-label="{{ __('Keep new cattle in quarantine') }}">
                            <rect x="30" y="40" width="330" height="30" rx="6" fill="#fde68a" stroke="#b45309"/>
                            <rect x="360" y="40" width="170" height="30" rx="6" fill="#bbf7d0" stroke="#15803d"/>
                            <text x="195" y="60" text-anchor="middle" font-size="12" font-weight="700" fill="#78350f">{{ __('Kept apart') }}: {{ Money::digits(14) }} {{ __('days') }}</text>
                            <text x="445" y="60" text-anchor="middle" font-size="12" font-weight="700" fill="#14532d">{{ __('Join the main farm') }}</text>
                            <text x="30" y="30" font-size="11" fill="#374151">🐄 {{ __('Day') }} {{ Money::digits(0) }}</text>
                            <text x="360" y="30" text-anchor="middle" font-size="11" fill="#374151">{{ __('Day') }} {{ Money::digits(14) }}</text>
                            <text x="195" y="95" text-anchor="middle" font-size="11" fill="#6b7280">👀 {{ __('Watch for fever, no appetite, loose dung, cough') }}</text>
                        </svg>
                    @endif
                </div>
            @endforeach

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">✅ {{ __('Every day on the farm') }}</h2>
                <ul class="mt-3 grid gap-2 sm:grid-cols-2 text-sm">
                    @foreach ($daily as $item)
                        <li class="flex items-center gap-2 rounded-lg border border-gray-200 p-3 text-gray-700"><span aria-hidden="true">☑️</span>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Related guides') }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('docs.dairy-farm') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Build a dairy farm to the right size') }}</a>
                    <a href="{{ route('docs.farm-flies') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Flies and mosquitoes on the farm') }}</a>
                    <a href="{{ route('docs.treatment-mastitis') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Mastitis (olan fola)') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
