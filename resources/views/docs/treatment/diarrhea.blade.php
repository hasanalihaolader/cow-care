@use('App\Support\Money')
@php
    $feed = [
        ['🌾', __('Give soft, dry food. Do not give wet or fresh green grass in large amounts.')],
        ['🧹', __('Keep the shed and the floor clean and dry.')],
        ['🚧', __('Keep the sick cow apart from the others, and wash your hands after you touch her.')],
    ];
    $dehydration = [
        __('The eyes look sunken.'),
        __('The skin stays up when you pinch and let go.'),
        __('The mouth is dry and the cow is weak.'),
    ];
    $callVet = [
        __('The loose motion has blood or black stool in it.'),
        __('It is a calf, or the cow cannot stand.'),
        __('There is a high fever.'),
        __('The cow has signs of dehydration.'),
        __('It is not better after the Sulfa-3 course.'),
    ];
@endphp

<style>
    @keyframes bubble { 0% { transform: translateY(0) scale(.6); opacity: 0; } 30% { opacity: .9; } 100% { transform: translateY(-46px) scale(1); opacity: 0; } }
    @keyframes pulse-ring { 0% { transform: scale(.9); opacity: .6; } 100% { transform: scale(1.5); opacity: 0; } }
    .anim-bubble { animation: bubble 2.2s ease-in infinite; }
    .anim-ring { animation: pulse-ring 1.8s ease-out infinite; }
    @media (prefers-reduced-motion: reduce) { .anim-bubble, .anim-ring { animation: none; } }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>
                <a href="{{ route('docs.treatment') }}" class="text-gray-400 hover:text-gray-600">{{ __('Treatment (chikitsha)') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Loose motion (patla paikhana)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center gap-5 overflow-hidden bg-gradient-to-br from-teal-500 to-emerald-700 p-6 shadow-sm sm:rounded-lg">
                <div class="relative hidden h-24 w-20 shrink-0 text-6xl sm:block" aria-hidden="true">
                    <span class="absolute bottom-0 left-0">🥤</span>
                    <span class="anim-bubble absolute bottom-10 left-3 h-3 w-3 rounded-full bg-white/80"></span>
                    <span class="anim-bubble absolute bottom-10 left-8 h-2 w-2 rounded-full bg-white/80" style="animation-delay:.8s"></span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ __('Loose motion (patla paikhana) in cattle: what to do') }}</h1>
<x-doc-motion :emojis="['💧','🐄','💊']" />
                    <p class="mt-2 text-teal-50">{{ __('Loose motion takes water out of the body. The first job is to give water and salts. Then give the medicine.') }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. 🥤 {{ __('Give vet saline water first') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    <li class="flex gap-3 rounded-lg bg-teal-50 p-3"><span class="text-2xl">💧</span><span>{{ __('Let the cow drink vet saline water (oral rehydration salt mixed in clean water).') }}</span></li>
                    <li class="flex gap-3 rounded-lg bg-teal-50 p-3"><span class="text-2xl">🔄</span><span>{{ __('Keep it in front of the cow all day. Make a fresh one every day.') }}</span></li>
                    <li class="flex gap-3 rounded-lg bg-amber-50 p-3"><span class="text-2xl">📦</span><span>{{ __('Mix it as it says on the pack. Do not guess the amount of salt.') }}</span></li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(2) }}. 💊 {{ __('Medicine, step by step') }}</h2>

                <div class="mt-4 rounded-lg border-2 border-brand-300 bg-brand-50 p-4 text-sm text-gray-800">
                    <div class="flex flex-col gap-4 sm:flex-row">
                        <img src="{{ asset('images/docs/diarrhea/amodis-vet.png') }}" data-zoom alt="Amodis-Vet" class="h-36 w-auto cursor-zoom-in self-start rounded-md bg-white" loading="lazy">
                        <div>
                            <h3 class="font-semibold text-gray-900">1️⃣ {{ __('Day 1 and 2: Amodis-Vet (primary medicine)') }}</h3>
                            <p class="mt-1">{{ __('Amodis-Vet bolus (metronidazole 2000 mg): 1 bolus for 40 to 50 kg body weight.') }}</p>
                            <p class="mt-1">{{ __('Give it in the morning and in the evening, for 2 days.') }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 rounded-lg border-2 border-amber-300 bg-amber-50 p-4 text-sm text-gray-800">
                    <div class="flex flex-col gap-4 sm:flex-row">
                        <img src="{{ asset('images/docs/diarrhea/sulfa3.jpg') }}" data-zoom alt="Sulfa-3" class="h-44 w-auto cursor-zoom-in self-start rounded-md bg-white" loading="lazy">
                        <div>
                            <h3 class="font-semibold text-gray-900">2️⃣ {{ __('Not better after 2 days: Sulfa-3') }}</h3>
                            <p class="mt-1">{{ __('Sulfa-3 Vet bolus: 1 bolus for 35 kg body weight.') }}</p>
                            <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                                @foreach ([[__('Day 1'), __('Morning')], [__('Day 1'), __('Night')], [__('Day 2'), __('Noon')]] as $i => [$day, $time])
                                    <div class="rounded-md bg-white p-2 border border-amber-200">
                                        <span class="mx-auto flex h-6 w-6 items-center justify-center rounded-full bg-amber-500 text-xs font-bold text-white">{{ Money::digits($i + 1) }}</span>
                                        <p class="mt-1 text-xs text-gray-500">{{ $day }}</p>
                                        <p class="font-semibold">{{ $time }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <p class="mt-3 rounded-md border-s-4 border-red-500 bg-red-50 px-3 py-2 text-red-900">⚠️ {{ __('Finish the course: all 3 doses must be given.') }}</p>
                        </div>
                    </div>
                </div>

                <p class="mt-4 rounded-md border-s-4 border-teal-500 bg-teal-50 px-3 py-2 text-sm font-semibold text-teal-900">🥤 {{ __('Keep giving vet saline water with every medicine, every day, until the loose motion stops.') }}</p>
                <p class="mt-3 text-xs text-gray-500">{{ __('Farm note. The medicine, the dose and the days are from the farm plan. Check the pack, and ask the vet if you are unsure.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. {{ __('Feeding while the cow has loose motion') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($feed as [$icon, $text])
                        <li class="flex gap-3 rounded-lg bg-brand-50 p-3"><span class="text-2xl">{{ $icon }}</span><span>{{ $text }}</span></li>
                    @endforeach
                </ul>
                <h3 class="mt-4 font-semibold text-gray-900">{{ __('Signs of dehydration (the body has lost too much water)') }}</h3>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    @foreach ($dehydration as $line)<li>{{ $line }}</li>@endforeach
                </ul>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">🚨 {{ __('Call the vet at once if') }}</h2>
                <ul class="mt-2 space-y-2 text-sm text-red-900">
                    @foreach ($callVet as $line)
                        <li class="flex items-start gap-2"><span class="relative mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-red-600"><span class="anim-ring absolute inset-0 rounded-full bg-red-500"></span></span>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Related guides') }}</h2>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('docs.cow-deworming') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Worms (krimi) in cattle and how to treat them') }}</a>
                    <a href="{{ route('docs.treatment-fever') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Fever (jor)') }}</a>
                    <a href="{{ route('docs.treatment') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Treatment (chikitsha)') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
