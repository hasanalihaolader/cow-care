@use('App\Support\Money')
@php
    $signs = [
        ['🤧', __('Runny nose'), __('Clear, watery discharge from the nose.')],
        ['😮‍💨', __('Cough and sneezing'), __('A dry or wet cough, sneezing.')],
        ['💧', __('Watery eyes'), __('The eyes are watery and a little red.')],
        ['🌡️', __('Slight fever'), __('Not eating well, a little dull.')],
    ];
    $causes = [
        __('Cold wind or rain on the cow, especially at night.'),
        __('Wet floor or wet bedding.'),
        __('A sudden change in the weather.'),
        __('Crowded, damp shed with no fresh air.'),
    ];
    $care = [
        ['🏠', __('Keep the cow in a dry, warm place, out of the wind and rain.')],
        ['🧺', __('Change wet bedding. Keep the floor dry. Use a dry cloth or sack on the cow at night if it is cold.')],
        ['🥛', __('Give clean, slightly warm water. Do not give very cold water.')],
        ['🌬️', __('Keep some air moving, but no cold draught on the cow.')],
        ['🚧', __('Keep the sick cow apart from the calves and the other cows.')],
    ];
    $callVet = [
        __('The cough or fever stays for more than 3 days.'),
        __('The breathing is fast or hard, or the cow stretches her neck to breathe.'),
        __('The nose discharge turns thick, yellow or green.'),
        __('The cow stops eating, or it is a calf.'),
    ];
@endphp

<style>
    @keyframes sneeze { 0%,70%,100% { transform: translateX(0) scale(1); opacity: 0; } 75% { opacity: 1; } 90% { transform: translateX(14px) scale(1.4); opacity: 0; } }
    @keyframes shiver { 0%,100% { transform: translateX(0); } 25% { transform: translateX(-2px); } 75% { transform: translateX(2px); } }
    @keyframes pulse-ring { 0% { transform: scale(.9); opacity: .6; } 100% { transform: scale(1.5); opacity: 0; } }
    .anim-sneeze { animation: sneeze 2.6s ease-out infinite; }
    .anim-shiver { animation: shiver .35s linear infinite; }
    .anim-ring { animation: pulse-ring 1.8s ease-out infinite; }
    @media (prefers-reduced-motion: reduce) { .anim-sneeze, .anim-shiver, .anim-ring { animation: none; } }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>
                <a href="{{ route('docs.treatment') }}" class="text-gray-400 hover:text-gray-600">{{ __('Treatment (chikitsha)') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Cold (shordi)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center gap-5 overflow-hidden bg-gradient-to-br from-sky-500 to-indigo-600 p-6 shadow-sm sm:rounded-lg">
                <div class="relative hidden shrink-0 text-6xl sm:block" aria-hidden="true">
                    <span class="anim-shiver inline-block">🐄</span>
                    <span class="anim-sneeze absolute -right-2 top-4 text-2xl">💨</span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ __('Cold (shordi) in cattle: signs and treatment') }}</h1>
<x-doc-motion :emojis="['🤧','🐄','🌡️']" />
                    <p class="mt-2 text-sky-50">{{ __('A cold is common when the weather changes. Most cows get better with care, but a cold can turn into pneumonia, so watch closely.') }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. {{ __('Signs of a cold') }}</h2>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4 text-center text-sm">
                    @foreach ($signs as [$icon, $title, $text])
                        <div class="rounded-lg border border-sky-200 bg-sky-50 p-3">
                            <p class="text-4xl">{{ $icon }}</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
                <h3 class="mt-4 font-semibold text-gray-900">{{ __('Why it happens') }}</h3>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    @foreach ($causes as $line)<li>{{ $line }}</li>@endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(2) }}. {{ __('Care at home') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($care as [$icon, $text])
                        <li class="flex gap-3 rounded-lg bg-brand-50 p-3"><span class="text-2xl">{{ $icon }}</span><span>{{ $text }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. {{ __('Medicine and dose') }}</h2>
                <p class="mt-2 rounded-md border-s-4 border-amber-500 bg-amber-50 px-3 py-2 text-sm text-amber-900">⚠️ {{ __('These doses are from the company\'s label. The dose depends on the weight, so check the pack and ask the vet if you are unsure.') }}</p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-lg border border-gray-200 p-4 text-sm text-gray-700">
                        <h3 class="font-semibold text-gray-900">🤧 {{ __('For a runny nose and cough (antihistamine)') }}</h3>
                        <img src="{{ asset('images/docs/cold/Antihista-Vet_100.jpg') }}" data-zoom alt="Antihista-Vet" class="mt-2 h-40 w-full cursor-zoom-in rounded-md object-contain bg-white" loading="lazy">
                        <p class="mt-2 font-semibold">{{ __('Antihista-Vet injection (pheniramine maleate), by the vet or a trained person.') }}</p>
                        <p class="mt-1">{{ __('Label dose for cattle: 5 to 10 ml a day, in the muscle or vein. It can be repeated 2 to 3 times a day, depending on how bad the illness is. The label lists runny nose (rhinitis) and breathing tube spasm (bronchospasm) among its uses.') }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4 text-sm text-gray-700 sm:col-span-2">
                        <h3 class="font-semibold text-gray-900">🤧 {{ __('Farm note: for cold and allergy') }}</h3>
                        <img src="{{ asset('images/docs/cold/niravet.jpg') }}" data-zoom alt="Niravet" class="mt-2 h-32 w-32 cursor-zoom-in rounded-md border border-gray-200 object-contain" loading="lazy">
                        <p class="mt-2"><b>Niravet 50 ml {{ __('injection') }}</b>: {{ __('5 to 10 ml, in the muscle.') }} <a href="https://agromukam.com/niravet-50-ml-injection" target="_blank" rel="noopener" class="font-semibold text-brand-700 underline">{{ __('Product details') }} ↗</a></p>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4 text-sm text-gray-700">
                        <h3 class="font-semibold text-gray-900">🌡️ {{ __('For the fever') }}</h3>
                        <img src="{{ asset('images/docs/cold/Bcox_1.jpg') }}" data-zoom alt="Bcox-Vet" class="mt-2 h-40 w-full cursor-zoom-in rounded-md object-contain bg-white" loading="lazy">
                        <p class="mt-2 font-semibold">{{ __('Fast-Vet 2000 mg bolus, or Bcox-Vet powder. Use one of them, not both.') }}</p>
                        <ul class="mt-1 list-disc ps-5 space-y-1">
                            <li>{{ __('Fast-Vet: 1 bolus for every 130 to 140 kg body weight, 3 times a day, for 3 days.') }}</li>
                            <li>{{ __('Bcox-Vet (carbasalate calcium, the same medicine as RenaSpirin): 3 to 8 g for 50 to 150 kg body weight, for 2 to 3 days in a row.') }}</li>
                        </ul>
                        <a href="{{ route('docs.treatment-fever') }}" class="mt-2 inline-block text-xs font-semibold text-brand-700 underline print:hidden">{{ __('More about the fever medicines') }} ↗</a>
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-500">{{ __('Label: Square Pharmaceuticals.') }}</p>
                <p class="mt-3 rounded-md border-s-4 border-red-500 bg-red-50 px-3 py-2 text-sm text-red-900">🚫 {{ __('Do not give an antibiotic on your own. A cold is usually a virus, and an antibiotic does not help it. Talk to the vet first.') }}</p>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">🚨 {{ __('Call the vet if') }}</h2>
                <ul class="mt-2 space-y-2 text-sm text-red-900">
                    @foreach ($callVet as $line)
                        <li class="flex items-start gap-2"><span class="relative mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-red-600"><span class="anim-ring absolute inset-0 rounded-full bg-red-500"></span></span>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Related guides') }}</h2>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('docs.treatment-fever') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Fever (jor)') }}</a>
                    <a href="{{ route('docs.treatment') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Treatment (chikitsha)') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
