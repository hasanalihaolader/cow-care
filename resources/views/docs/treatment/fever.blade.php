@use('App\Support\Money')
@php
    $zones = [
        [20, 'bg-sky-400', '37', __('Too low')],
        [26, 'bg-brand-500', '38', __('Normal')],
        [14, 'bg-amber-400', '39.3', __('Slight fever')],
        [20, 'bg-orange-500', '40', __('High fever')],
        [20, 'bg-red-600', '41', __('Danger')],
    ];
    $causes = [
        ['🦶', __('FMD'), __('Blisters in the mouth and on the feet, drooling.'), 'docs.treatment-fmd'],
        ['🦟', __('Three-day fever'), __('A virus spread by mosquitoes. Stiff legs, shaking, the cow lies down. Fever 2 to 3 days.'), null],
        ['🕷️', __('Tick fever'), __('Ticks spread it. Red or dark urine, pale gums, the cow gets thin.'), null],
        ['🫁', __('Pneumonia'), __('Cough, fast breathing, nose discharge.'), null],
        ['🥛', __('Udder or womb infection'), __('Hot, hard, painful udder, or bad-smelling discharge after calving.'), null],
        ['🔴', __('Lumpy skin disease (LSD)'), __('Hard lumps in the skin all over the body.'), 'docs.cow-vaccination'],
    ];
    $cool = [
        ['🌳', __('Shade'), __('Move the cow into a cool, shaded, airy place.')],
        ['💧', __('Cool clean water'), __('Keep plenty of cool, clean water in front of her.')],
        ['🚿', __('Water on the head'), __('Pour cool water on the head. This cools the cow fast.')],
        ['🧽', __('Wet the body'), __('Sprinkle cool water on the body, then wipe it dry with a dry cloth. Not ice-cold water.')],
        ['🌬️', __('Fresh air'), __('Open the sides of the shed or use a fan. Do not crowd the cows.')],
        ['🛑', __('Rest'), __('No work, no walking, no transport until the fever is gone.')],
        ['🌿', __('Soft feed'), __('Offer fresh green grass. Do not force-feed.')],
        ['🪰', __('Keep flies away'), __('Keep mosquitoes and flies off the cow. They spread the fever.')],
        ['⏱️', __('Measure again'), __('Measure the temperature again after 2 hours and see if it is coming down.')],
    ];
    $callVet = [
        __('The fever is 40 °C (104 °F) or more.'),
        __('The fever stays for more than 3 days.'),
        __('The cow does not eat or drink, or cannot stand.'),
        __('Breathing is hard or fast (pneumonia).'),
        __('Red or dark urine, or the gums are pale.'),
        __('Bleeding from the nose, mouth or other places, or the cow died suddenly. Do not open the body.'),
    ];
@endphp

<style>
    @keyframes mercury { 0%,100% { height: 34%; } 50% { height: 78%; } }
    @keyframes spin-slow { to { transform: rotate(360deg); } }
    @keyframes drip { 0% { transform: translateY(-6px); opacity: 0; } 30% { opacity: .9; } 100% { transform: translateY(34px); opacity: 0; } }
    @keyframes pulse-ring { 0% { transform: scale(.9); opacity: .6; } 100% { transform: scale(1.5); opacity: 0; } }
    .anim-mercury { animation: mercury 3.6s ease-in-out infinite; }
    .anim-spin-slow { animation: spin-slow 2.4s linear infinite; }
    .anim-drip { animation: drip 1.8s ease-in infinite; }
    .anim-ring { animation: pulse-ring 1.8s ease-out infinite; }
    @media (prefers-reduced-motion: reduce) { .anim-mercury, .anim-spin-slow, .anim-drip, .anim-ring { animation: none; } }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>
                <a href="{{ route('docs.treatment') }}" class="text-gray-400 hover:text-gray-600">{{ __('Treatment (chikitsha)') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Fever (jor)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center gap-5 overflow-hidden bg-gradient-to-br from-orange-500 to-red-600 p-6 shadow-sm sm:rounded-lg">
                <div class="relative hidden h-32 w-12 shrink-0 sm:block" aria-hidden="true">
                    <div class="absolute inset-x-3 top-0 bottom-6 overflow-hidden rounded-t-full bg-white/90">
                        <div class="anim-mercury absolute inset-x-0 bottom-0 bg-red-600"></div>
                    </div>
                    <div class="absolute bottom-0 left-1/2 h-10 w-10 -translate-x-1/2 rounded-full bg-red-600 ring-4 ring-white/90"></div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ __('Fever (jor) in cattle: what to do') }}</h1>
<x-doc-motion :emojis="['🌡️','🐄','💊']" />
                    <p class="mt-2 text-orange-50">{{ __('Fever is not a disease. It is a sign that something is wrong. Check the temperature, cool the cow, and find the cause.') }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden"
                x-data="{
                    unit: 'C',
                    t: '',
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    get c() { const v = parseFloat(this.t); if (!(v > 0)) return null; return this.unit === 'F' ? (v - 32) * 5 / 9 : v; },
                    get zone() {
                        const c = this.c;
                        if (c === null) return null;
                        if (c < 38) return 0;
                        if (c <= 39.3) return 1;
                        if (c < 40) return 2;
                        if (c < 41) return 3;
                        return 4;
                    },
                    get marker() { const c = this.c; return c === null ? null : Math.min(100, Math.max(0, (c - 37) / 5 * 100)); },
                    texts: @js([
                        __('Lower than normal. If the cow is weak or sick, call the vet.'),
                        __('Normal. No fever.'),
                        __('A slight fever. Cool the cow, give water, and measure again in 2 hours.'),
                        __('High fever. Cool the cow and call the vet today.'),
                        __('Dangerous. Call the vet now.'),
                    ]),
                    tones: ['bg-sky-50 text-sky-900', 'bg-brand-50 text-brand-900', 'bg-amber-50 text-amber-900', 'bg-orange-50 text-orange-900', 'bg-red-50 text-red-900'],
                }">
                <h2 class="font-semibold text-lg text-gray-900">🌡️ {{ __('Check the temperature') }}</h2>
                <div class="mt-3 flex flex-wrap items-end gap-3">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('Temperature you measured') }}</label>
                        <input type="number" min="0" step="0.1" x-model="t" class="w-36 rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 39.8">
                    </div>
                    <div class="flex gap-2 text-sm">
                        <label class="inline-flex items-center gap-1"><input type="radio" value="C" x-model="unit" class="text-brand-600 focus:ring-brand-500"> °C</label>
                        <label class="inline-flex items-center gap-1"><input type="radio" value="F" x-model="unit" class="text-brand-600 focus:ring-brand-500"> °F</label>
                    </div>
                </div>

                <div class="relative mt-6 pt-6">
                    <div class="flex h-5 overflow-hidden rounded-full">
                        @foreach ($zones as [$w, $color])
                            <div class="{{ $color }}" style="width: {{ $w }}%"></div>
                        @endforeach
                    </div>
                    <template x-if="marker !== null">
                        <div class="absolute top-0 -translate-x-1/2 text-center" :style="`left: ${marker}%`">
                            <span class="block text-lg leading-none">▼</span>
                        </div>
                    </template>
                    <div class="mt-1 flex text-[11px] text-gray-500">
                        @foreach ($zones as [$w, $color, $from, $label])
                            <div style="width: {{ $w }}%"><span class="block font-semibold text-gray-700">{{ $label }}</span>{{ Money::digits($from) }}°</div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 rounded-lg p-4 text-center" :class="zone === null ? 'bg-gray-50 text-gray-600' : tones[zone]">
                    <template x-if="zone === null"><p class="text-sm">{{ __('Type the temperature to see what it means.') }}</p></template>
                    <template x-if="zone !== null">
                        <div>
                            <p class="text-3xl font-bold"><span x-text="num(c.toFixed(1))"></span> °C</p>
                            <p class="mt-1 text-sm font-semibold" x-text="texts[zone]"></p>
                        </div>
                    </template>
                </div>
                <p class="mt-2 text-xs text-gray-500">{{ __('A cow\'s normal temperature is about 38 to 39.3 °C (100.4 to 102.7 °F). This is a guide. A hot day or a hard walk can raise it a little.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. {{ __('How to measure') }}</h2>
                <ol class="mt-3 grid gap-3 sm:grid-cols-4 text-center text-sm">
                    @foreach ([
                        ['🐄', __('Hold the cow calmly. Stand to the side, not behind.'), null],
                        ['🧼', __('Clean the thermometer. Shake it down if it is a glass one. Put a little oil or petroleum jelly on the tip.'), null],
                        ['🌡️', __('Lift the tail and put it gently into the rectum, about 5 cm. Keep hold of the thermometer.'), 'reading-2.jpg'],
                        ['⏱️', __('Wait for the beep, or 1 to 2 minutes for a glass one. Then read it.'), 'reading-1.jpg'],
                    ] as $i => [$icon, $text, $photo])
                        <li class="flex flex-col rounded-lg border border-gray-200 p-3">
                            <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ Money::digits($i + 1) }}</span>
                            @if ($photo)
                                <img src="{{ asset('images/docs/fever/'.$photo) }}" data-zoom alt="" class="mt-2 h-24 w-full cursor-zoom-in rounded-md object-cover" loading="lazy">
                            @else
                                <p class="mt-2 text-4xl">{{ $icon }}</p>
                            @endif
                            <p class="mt-1 text-gray-700">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
                <p class="mt-3 rounded-md bg-gray-50 px-3 py-2 text-sm text-gray-700">{{ __('Reading the number: 38 to 39.3 °C (100.4 to 102.7 °F) is normal. The photos show a high fever of 41.9 °C and 41.2 °C.') }}</p>
                <p class="mt-2 text-xs text-gray-500">{{ __('Photos') }}: Lucien Mahin (Lucyin), Wikimedia Commons, CC BY-SA 3.0.</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(2) }}. {{ __('Cool the cow, today') }}</h2>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 text-center text-sm">
                    @foreach ($cool as $i => [$icon, $title, $text])
                        <div class="relative rounded-lg border border-sky-200 bg-sky-50 p-3">
                            @if ($i >= 1 && $i <= 3)
                                <span class="anim-drip absolute right-5 top-2 h-2 w-2 rounded-full bg-sky-400" aria-hidden="true"></span>
                            @endif
                            @if ($i === 4)
                                <span class="anim-spin-slow absolute right-3 top-2 text-lg" aria-hidden="true">🌀</span>
                            @endif
                            <p class="text-4xl">{{ $icon }}</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. 🦟 {{ __('Three-day fever (tin diner jor)') }}</h2>
                <div class="mt-3 grid gap-3 sm:grid-cols-3 text-sm">
                    @foreach ([
                        ['bg-red-50 border-red-200', '🔎', __('Signs'), [__('Body temperature 104 to 106 °F (40 to 41 °C).'), __('Shivering.'), __('Drooling from the mouth, hard breathing, cough, cold.'), __('Lameness can also happen.')]],
                        ['bg-amber-50 border-amber-200', '🛡️', __('Good to know'), [__('It is a viral disease.'), __('Deaths are very few: at most 2%.'), __('Keep mosquitoes and flies away.'), __('It is most common at the start of the rainy season.')]],
                        ['bg-sky-50 border-sky-200', '⚠️', __('Problems it can cause'), [__('Weakness.'), __('Milk production goes down.'), __('A pregnant cow can abort.')]],
                    ] as [$box, $icon, $title, $lines])
                        <div class="rounded-lg border p-4 {{ $box }}">
                            <p class="text-3xl">{{ $icon }}</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <ul class="mt-2 list-disc space-y-1 ps-5 text-gray-700">
                                @foreach ($lines as $line)<li>{{ $line }}</li>@endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-gray-500">{{ __('Farm note. See section 5 for the treatment.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(4) }}. {{ __('Find the cause') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('The medicine depends on the cause, so look at the whole cow. These are the common ones.') }}</p>
                <ul class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ($causes as [$icon, $title, $text, $route])
                        <li class="flex gap-3 rounded-lg border border-gray-200 p-3">
                            <span class="text-3xl">{{ $icon }}</span>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $title }}</p>
                                <p class="text-gray-700">{{ $text }}</p>
                                @if ($route)
                                    <a href="{{ route($route) }}" class="text-xs font-semibold text-brand-700 underline print:hidden">{{ __('Read more') }} ↗</a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 rounded-md border-s-4 border-red-500 bg-red-50 px-3 py-2 text-sm text-red-900">⚠️ {{ __('Anthrax also gives a high fever and can kill suddenly. If a cow dies suddenly with bleeding, do not open the body. Call the livestock office.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(5) }}. {{ __('Medicine for fever') }}</h2>
                <ol class="mt-3 space-y-3 text-sm text-gray-700">
                    <li class="flex gap-3 rounded-lg bg-brand-50 p-3"><span class="text-2xl">1️⃣</span><span><b>{{ __('From the first day: Fast-Vet 2000 mg bolus (paracetamol).') }}</b> {{ __('Dose on the pack (ACME): 1 bolus for every 130 to 140 kg body weight, 3 times a day, for 3 days.') }} {{ __('Same medicine, other brands (2000 mg bolus): Ace-Vet, Acitamol Vet, Para-C.') }} <a href="https://medex.com.bd/brands/31345/fast-vet-2000-mg-tablet-bolus" target="_blank" rel="noopener" class="font-semibold text-brand-700 underline">{{ __('Product details') }} ↗</a>
                        <span class="mt-1 block">{{ __('If the cow cannot eat tablets because of mouth sores, you can give an injection.') }}</span>
                        <figure class="mt-3 w-48">
                            <img src="{{ asset('images/docs/ace-vet.png') }}" data-zoom alt="Ace-Vet" class="rounded-md border border-gray-200 bg-white cursor-zoom-in">
                            <figcaption class="mt-1 text-xs text-gray-500">Ace-Vet (Square): {{ __('Paracetamol 2000 mg bolus') }}</figcaption>
                        </figure></span></li>
                    <li class="flex gap-3 rounded-lg bg-amber-50 p-3"><span class="text-2xl">2️⃣</span><span><b>{{ __('If Fast-Vet does not bring the fever down: Renaspirin Vet powder.') }}</b> {{ __('Give it in the morning and evening, mixed with water. For a cow of 50 to 150 kg: 3 to 8 g. Give for 2 to 3 days.') }} {{ __('It is better not to drink the cow\'s milk during this time.') }}
                        <span class="mt-1 block text-xs text-amber-900">{{ __('It contains carbasalate calcium (aspirin type). Do not give it together with Fast-Vet. Use it instead of Fast-Vet.') }}</span>
                        <figure class="mt-3 w-48">
                            <img src="{{ asset('images/docs/renaspirin.jpg') }}" data-zoom alt="RenaSpirin Vet" class="rounded-md border border-gray-200 bg-white cursor-zoom-in" loading="lazy">
                            <figcaption class="mt-1 text-xs text-gray-500">RenaSpirin Vet (Renata) 10 g</figcaption>
                        </figure></span></li>
                    <li class="flex gap-3 rounded-lg bg-red-50 p-3"><span class="text-2xl">3️⃣</span><span>
                        <b>{{ __('Fever with pneumonia (hard or fast breathing, cough, nose discharge):') }}</b>
                        <span class="mt-2 block rounded-md bg-white p-3">
                            <b>Niravet 50 ml {{ __('injection') }}</b> ({{ __('for cold and allergy') }}): {{ __('5 to 10 ml, in the muscle.') }}
                            <a href="https://agromukam.com/niravet-50-ml-injection" target="_blank" rel="noopener" class="font-semibold text-brand-700 underline">{{ __('Product details') }} ↗</a>
                        
                            <img src="{{ asset('images/docs/cold/niravet.jpg') }}" data-zoom alt="Niravet" class="mt-2 h-32 w-32 cursor-zoom-in rounded-md border border-gray-200 object-contain" loading="lazy">
                            <span class="block text-xs text-gray-500">Niravet 50 ml (Opsonin): pheniramine maleate</span>
                        </span>
                        <span class="mt-2 block rounded-md bg-white p-3">
                            <b>Pronapen 40 lac Vet {{ __('injection') }}</b> ({{ __('antibiotic, penicillin') }}): {{ __('10 ml for every 100 kg body weight, in the muscle.') }}
                            <a href="https://agromukam.com/pronapen-40-lac-vet-injection" target="_blank" rel="noopener" class="font-semibold text-brand-700 underline">{{ __('Product details') }} ↗</a>
                        
                            <img src="{{ asset('images/docs/cold/pronapen.jpg') }}" data-zoom alt="Pronapen" class="mt-2 h-32 w-32 cursor-zoom-in rounded-md border border-gray-200 object-contain" loading="lazy">
                            <span class="block text-xs text-gray-500">Pronapen 40 lac (Renata): procaine penicillin</span>
                        </span>
                        <span class="mt-2 block text-xs">{{ __('Farm note. The antibiotic is only for pneumonia or another germ infection. Talk to the vet before you give it. If the fever does not go down in 3 days, call the vet at once.') }}</span>
                    </span></li>
                </ol>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    <li class="flex gap-3 rounded-lg bg-gray-50 p-3"><span class="text-2xl">🦠</span><span>{{ __('An antibiotic is only for a germ infection, such as pneumonia or an udder infection. It does not help a virus fever. Do not give an antibiotic on your own. Talk to the vet first. For pneumonia, see step 3.') }}</span></li>
                </ul>
                <p class="mt-3 rounded-md border-s-4 border-red-500 bg-red-50 px-3 py-2 text-sm text-red-900">🚫 {{ __('The dose depends on the cow\'s weight. Do not guess the dose. Read the pack, and ask the vet if you are unsure.') }}</p>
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
                <p class="mt-2 text-sm text-gray-700">{{ __('Always check the temperature before a dewormer or a vaccine. Never give either to a cow with fever.') }}</p>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('docs.treatment-fmd') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('FMD (kurarog)') }}</a>
                    <a href="{{ route('docs.treatment-cold') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Cold and cough (shordi)') }}</a>
                    <a href="{{ route('docs.cow-deworming') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Worms (krimi) in cattle and how to treat them') }}</a>
                    <a href="{{ route('docs.cow-vaccination') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Vaccination (tika) for cattle') }}</a>
                    <a href="{{ route('docs.farm-flies') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Flies and mosquitoes on the farm') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
