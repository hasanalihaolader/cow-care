@use('App\Support\Money')
@php
    $signs = [
        ['🎈', __('The left side of the belly, behind the ribs, is swollen and tight like a drum.')],
        ['😣', __('The cow is restless, kicks at the belly, or keeps getting up and lying down.')],
        ['🚫', __('The cow stops eating and stops chewing the cud.')],
        ['😮‍💨', __('Breathing is fast and hard, with the mouth open and the tongue out, and a lot of drooling.')],
    ];
    $now = [
        __('Call the vet now. Bloat can kill within hours.'),
        __('Keep the cow standing and gently walking. Do not let her lie down for long.'),
        __('Stand the cow with the front legs a little higher than the back, if you can.'),
        __('Rub the left side of the belly firmly with your hand, in circles.'),
        __('Stop all feed. Do not give grass, concentrate or water until the belly goes down.'),
    ];
    $causes = [
        ['🌿', __('Wet, fresh green grass or clover, especially in the early morning or after rain.')],
        ['🍚', __('A sudden change of feed, or too much concentrate or rice.')],
        ['🥔', __('A piece of food stuck in the throat, such as a potato, mango or radish.')],
        ['🤒', __('A cow that is sick and has stopped chewing the cud.')],
    ];
    $prevent = [
        __('Give some dry straw before you let the cow eat fresh green grass.'),
        __('Do not feed wet grass. Wait until the dew or the rain water has dried.'),
        __('Change the feed slowly, over 7 to 10 days.'),
        __('Do not give a large amount of concentrate at one time. Divide it into small meals.'),
        __('Cut potato, radish and similar food into small pieces.'),
        __('Watch the cows for 1 to 2 hours after they eat green grass.'),
    ];
    $callVet = [
        __('The belly is swollen and tight.'),
        __('The cow breathes with the mouth open, or cannot stand.'),
        __('The swelling comes back again and again.'),
        __('The cow has not eaten or chewed the cud for a day.'),
    ];
@endphp

<style>
    @keyframes puff { 0%,100% { transform: scale(1); } 50% { transform: scale(1.18); } }
    @keyframes rise { 0% { transform: translateY(0); opacity: 0; } 30% { opacity: .9; } 100% { transform: translateY(-40px); opacity: 0; } }
    @keyframes pulse-ring { 0% { transform: scale(.9); opacity: .6; } 100% { transform: scale(1.5); opacity: 0; } }
    .anim-puff { animation: puff 2s ease-in-out infinite; }
    .anim-rise { animation: rise 2.4s ease-in infinite; }
    .anim-ring { animation: pulse-ring 1.8s ease-out infinite; }
    @media (prefers-reduced-motion: reduce) { .anim-puff, .anim-rise, .anim-ring { animation: none; } }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>
                <a href="{{ route('docs.treatment') }}" class="text-gray-400 hover:text-gray-600">{{ __('Treatment (chikitsha)') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Gas and bloat (pet fapha)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center gap-5 overflow-hidden bg-gradient-to-br from-lime-500 to-green-700 p-6 shadow-sm sm:rounded-lg">
                <div class="relative hidden h-24 w-20 shrink-0 sm:block" aria-hidden="true">
                    <span class="anim-puff absolute bottom-0 left-0 text-6xl">🐄</span>
                    <span class="anim-rise absolute bottom-10 left-2 text-xl">💨</span>
                    <span class="anim-rise absolute bottom-10 left-10 text-xl" style="animation-delay:1s">💨</span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ __('Gas and bloat (pet fapha) in cattle: act fast') }}</h1>
<x-doc-motion :emojis="['🐄','💨','🩺']" />
                    <p class="mt-2 text-lime-50">{{ __('Gas builds up in the first stomach (rumen) and the belly swells. Bad bloat can stop the breathing and kill the cow in a few hours.') }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. {{ __('Signs') }}</h2>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4 text-center text-sm">
                    @foreach ($signs as [$icon, $text])
                        <div class="rounded-lg border border-lime-200 bg-lime-50 p-3">
                            <p class="text-4xl">{{ $icon }}</p>
                            <p class="mt-1 text-gray-700">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-gray-500">{{ __('Also: the cow has no appetite, indigestion, the dung is soft and thin, with a bad smell.') }}</p>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-300">
                <h2 class="font-semibold text-lg text-red-900">🚨 {{ Money::digits(2) }}. {{ __('Emergency: do this now') }}</h2>
                <ol class="mt-3 space-y-2 text-sm text-red-900">
                    @foreach ($now as $i => $line)
                        <li class="flex items-start gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">{{ Money::digits($i + 1) }}</span><span>{{ $line }}</span></li>
                    @endforeach
                </ol>
                <p class="mt-3 rounded-md border-s-4 border-red-600 bg-white px-3 py-2 text-sm text-red-900">🚫 {{ __('Do not pour liquid down the throat of a cow that is breathing hard. It can go into the lungs.') }}</p>
                <p class="mt-3 text-sm text-red-900">🩺 {{ __('The vet can pass a stomach tube to let the gas out, give an anti-foaming medicine, or, in a very bad case, make a hole in the rumen. Do not try this yourself.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. 💊 {{ __('Medicine for gas, by how bad it is') }}</h2>
                <p class="mt-2 rounded-md border-s-4 border-red-500 bg-red-50 px-3 py-2 text-sm text-red-900">⚠️ {{ __('This is for gas that is not an emergency. If the belly is tight like a drum or the cow breathes with the mouth open, follow section 2 and call the vet.') }}</p>

                <div class="mt-4 rounded-lg border-2 border-lime-300 bg-lime-50 p-4 text-sm text-gray-800">
                    <h3 class="font-semibold text-gray-900">1️⃣ {{ __('At the start: baking soda') }}</h3>
                    <p class="mt-1">{{ __('Mix 50 g of baking soda (khabar soda) into the cow\'s regular feed.') }}</p>
                </div>

                <div class="mt-4 rounded-lg border-2 border-amber-300 bg-amber-50 p-4 text-sm text-gray-800">
                    <h3 class="font-semibold text-gray-900">2️⃣ {{ __('If the baking soda does not work, and the gas is medium') }}</h3>
                    <ul class="mt-2 space-y-2">
                        <li class="rounded-md bg-white p-3"><b>Biogut Vet</b>: {{ __('for a cow of 200 kg: 1 packet in the morning and 1 packet in the evening. Above 200 kg: 2 packets each time.') }}</li>
                        <li class="rounded-md bg-white p-3"><b>Rumenton (Vet)</b>: {{ __('for a cow of 200 kg: 2 in the morning and 2 in the evening. For 300 kg: 3 each time.') }}</li>
                    </ul>
                </div>

                <div class="mt-4 rounded-lg border-2 border-red-300 bg-red-50 p-4 text-sm text-gray-800">
                    <h3 class="font-semibold text-gray-900">3️⃣ {{ __('Very much gas, with loose motion and bad-smelling stool (give for 2 days in all)') }}</h3>
                    <ul class="mt-2 space-y-2">
                        <li class="rounded-md bg-white p-3">{{ __('Give Biogut Vet and Rumenton in the same doses as step 2.') }}</li>
                        <li class="flex flex-col gap-3 rounded-md bg-white p-3 sm:flex-row">
                            <img src="{{ asset('images/docs/bloat/bovi-vet.jpg') }}" data-zoom alt="Bovi Vet" class="h-32 w-32 shrink-0 cursor-zoom-in rounded-md object-contain" loading="lazy">
                            <span><b>Bovi Vet</b> ({{ __('powder for oral suspension, 125 g packet') }}): {{ __('mix 1 packet in half a litre of lukewarm water, in the morning, and 1 packet in the evening.') }}</span>
                        </li>
                    </ul>
                </div>
                <p class="mt-3 text-xs text-gray-500">{{ __('Farm note. The medicine and the doses are from the farm plan. Read the pack, and ask the vet if you are unsure.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(4) }}. {{ __('Why it happens') }}</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ($causes as [$icon, $text])
                        <li class="flex gap-3 rounded-lg border border-gray-200 p-3"><span class="text-3xl">{{ $icon }}</span><span class="text-gray-700">{{ $text }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(5) }}. ✅ {{ __('How to prevent it') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($prevent as $line)
                        <li class="flex gap-3 rounded-lg bg-brand-50 p-3"><span class="text-brand-700">✔</span><span>{{ $line }}</span></li>
                    @endforeach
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
                    <a href="{{ route('docs.treatment-diarrhea') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Loose motion (patla paikhana)') }}</a>
                    <a href="{{ route('docs.treatment') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Treatment (chikitsha)') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
