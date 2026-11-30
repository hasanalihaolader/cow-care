@use('App\Support\Money')
@php
    $n = 0;
    $functions = [
        ['🍽️', __('Digestion'), __('Makes bile, which helps digest fat and absorb vitamins A, D, E and K.')],
        ['🧪', __('Cleaning the blood'), __('Breaks down toxins, extra ammonia from the rumen, and old medicines.')],
        ['🥫', __('Storage'), __('Stores vitamins A, D and B12, copper, iron and energy.')],
        ['🥛', __('Milk and energy'), __('Turns fat and sugar into energy. A tired liver means less milk and a weak cow.')],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Liver tonic and zinc') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('Liver tonic and zinc for cattle: when to give') }}</h1>
<x-doc-motion :emojis="['💊','🐄','🌿']" />
                <p class="mt-3 text-gray-700">{{ __('A liver tonic and zinc are support, not a cure. They help a healthy but stressed cow recover, and they keep a growing herd strong. They do not treat an infection, fever or a liver fluke.') }}</p>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">{{ __('Do not use a tonic to hide a sick animal') }}</h2>
                <p class="mt-2 text-sm text-red-900">{{ __('If the cow has fever, yellow eyes or gums, dark or red urine, stops eating for more than a day, or is getting weaker, call the vet first. A tonic will not fix it, and it only wastes time.') }}</p>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">{{ __('Warning: deworm first') }}</h2>
                <p class="mt-2 text-sm text-red-900">{{ __('Do not give the liver tonic or zinc to a cow that has not been dewormed. Deworm first, then start these.') }}
                    <a href="{{ route('docs.cow-deworming') }}" class="font-semibold underline">{{ __('Worms (krimi) in cattle and how to treat them') }}</a></p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Our farm plan') }}</h2>
                <div class="mt-3 grid gap-4 sm:grid-cols-2 text-sm">
                    <div class="rounded-lg border-s-4 border-amber-500 bg-amber-50 p-4">
                        <p class="text-2xl">🌅</p>
                        <p class="font-bold text-amber-900">{{ __('Morning: liver tonic') }}</p>
                        <p class="text-amber-900">{{ __('Medicine: Hepatolin') }}</p>
                    </div>
                    <div class="rounded-lg border-s-4 border-indigo-500 bg-indigo-50 p-4">
                        <p class="text-2xl">🌇</p>
                        <p class="font-bold text-indigo-900">{{ __('Evening: zinc') }}</p>
                        <p class="text-indigo-900">{{ __('Medicine: Xinc Care') }}</p>
                    </div>
                </div>

                <table class="mt-4 min-w-full text-sm divide-y divide-gray-100">
                    <thead class="text-gray-500">
                        <tr>
                            <th class="py-2 text-start font-medium">{{ __('Animal') }}</th>
                            <th class="py-2 text-start font-medium">{{ __('Bottle for the course') }}</th>
                            <th class="py-2 text-start font-medium">{{ __('Each day') }}</th>
                            <th class="py-2 text-start font-medium">{{ __('Days') }}</th>
                        </tr>
                    </thead>
                    @foreach ([[__('Small cow'), 0.5, 50], [__('Big cow'), 1, 100]] as [$who, $litre, $ml])
                        <tr>
                            <td class="py-2 pe-3 font-semibold text-gray-900">{{ $who }}</td>
                            <td class="py-2 pe-3 text-gray-700">{{ Money::digits($litre) }} {{ __('litre') }}</td>
                            <td class="py-2 pe-3 text-gray-700">{{ Money::digits($ml) }} {{ __('ml') }}</td>
                            <td class="py-2 text-gray-700">{{ Money::digits(10) }}</td>
                        </tr>
                    @endforeach
                </table>

                <h3 class="mt-5 font-semibold text-gray-900">{{ __('How to give') }}</h3>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('Best: give it straight into the mouth.') }}</li>
                    <li>{{ __('If the cow will not take it by mouth, mix it well with the concentrate feed (danadar khabar).') }}</li>
                </ul>
                <p class="mt-3 text-xs text-gray-500">{{ __('This is the farm plan. The dose is the same for the liver tonic and the zinc. Check it against the label on the bottle.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('What the liver does') }}</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ($functions as [$icon, $title, $text])
                        <li class="rounded-lg border border-gray-200 p-4"><span class="text-2xl">{{ $icon }}</span>
                            <p class="mt-2 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('When the liver may be under stress') }}</h2>
                <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('Poor appetite, weight loss, a dull coat.') }}</li>
                    <li>{{ __('Milk drops with no clear reason.') }}</li>
                    <li>{{ __('Yellow eyes or gums (jaundice).') }}</li>
                    <li>{{ __('Loose dung, or hard dung, that keeps coming back.') }}</li>
                    <li>{{ __('A fat cow in the last weeks before calving who suddenly stops eating (fatty liver).') }}</li>
                </ul>
                <p class="mt-3 text-sm text-gray-600">{{ __('These signs also appear in many other diseases. Only a vet can tell which one it is.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('When a liver tonic helps, and when it does not') }}</h2>
                <div class="mt-3 grid gap-4 md:grid-cols-2 text-sm">
                    <div class="rounded-lg border-s-4 border-brand-600 bg-brand-50 p-4">
                        <p class="font-bold text-brand-900">{{ __('Reasonable to use') }}</p>
                        <ul class="mt-2 list-disc ps-5 space-y-1 text-brand-900">
                            <li>{{ __('A few days after deworming, when the appetite is low.') }}</li>
                            <li>{{ __('After a long illness or a course of strong medicines.') }}</li>
                            <li>{{ __('In the weeks around calving, when the vet advises it.') }}</li>
                            <li>{{ __('When the feed is rich in grain and the cow is slow to eat.') }}</li>
                        </ul>
                    </div>
                    <div class="rounded-lg border-s-4 border-red-500 bg-red-50 p-4">
                        <p class="font-bold text-red-900">{{ __('A tonic is not the answer') }}</p>
                        <ul class="mt-2 list-disc ps-5 space-y-1 text-red-900">
                            <li>{{ __('Liver fluke: it needs a fluke medicine, not a tonic.') }}</li>
                            <li>{{ __('Mouldy feed: throw the feed away. A tonic cannot undo the poison.') }}</li>
                            <li>{{ __('Fever, red urine, a swollen belly or severe weakness.') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg"
                x-data="{
                    kg: 100,
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    get f() { const w = parseFloat(this.kg); return w > 0 ? w / 100 : 0; },
                    q(base) { const v = Math.round(base * this.f * 2) / 2; return this.num(v); },
                }">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Liver tonic you can make at home') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('This is our farm recipe. It is a home mix, not a tested medicine. The amounts below are for 100 kg of body weight, given once a day for 5 days. It is a very good liver tonic in our experience.') }}</p>

                <div class="mt-4 print:hidden">
                    <label class="block text-sm text-gray-600 mb-1">{{ __('Cow weight (kg)') }}</label>
                    <input type="number" min="0" step="10" x-model="kg" class="w-full max-w-xs rounded-md border-gray-300">
                    <p class="mt-1 text-xs text-gray-500">{{ __('The amounts below change with the weight. For 100 kg they are as written in the recipe.') }}</p>
                </div>

                <h3 class="mt-5 font-semibold text-gray-900">{{ __('What you need') }}</h3>
                <ul class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 text-center">
                    @foreach ([
                        ['🌾', 'bg-amber-100', __('Joyan (ajwain) masala'), __('very fine powder'), 'q(2)', __('teaspoon')],
                        ['🧂', 'bg-gray-200', __('Bit lobon (black salt) or sunduk lobon'), __('powder'), 'q(1)', __('teaspoon')],
                        ['🧄', 'bg-stone-100', __('Garlic (roshun)'), __('paste, medium size'), 'q(1)', ''],
                        ['🧅', 'bg-purple-100', __('Onion (peyaj)'), __('paste, medium size'), 'q(2)', ''],
                        ['🫚', 'bg-yellow-100', __('Ginger (ada)'), __('paste'), 'q(2)', __('teaspoon')],
                        ['🍋', 'bg-lime-100', __('Lemon (lebu)'), __('juice'), 'q(2)', __('teaspoon')],
                    ] as [$icon, $bg, $name, $form, $expr, $unit])
                        <li class="rounded-xl border border-gray-200 p-3">
                            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full text-4xl {{ $bg }}">{{ $icon }}</span>
                            <p class="mt-2 text-sm font-semibold text-gray-900">{{ $name }}</p>
                            <p class="text-xs text-gray-500">{{ $form }}</p>
                            <p class="mt-1 text-lg font-bold text-brand-800"><span x-text="{{ $expr }}"></span> {{ $unit }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 text-xs text-gray-500">{{ __('Joyan masala:') }}
                    <a href="https://www.daraz.com.bd/products/joyan-masala-500gm-i258039773.html" target="_blank" rel="noopener" class="text-brand-700 hover:underline print:hidden">🔗 {{ __('Product page') }} ↗</a></p>

                <h3 class="mt-6 font-semibold text-gray-900">{{ __('How to make it') }}</h3>
                <ol class="mt-3 grid gap-3 sm:grid-cols-2">
                    <li class="rounded-xl border border-gray-200 p-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ Money::digits(1) }}</span>
                            <span class="text-3xl">🔥🍲</span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900">{{ __('Boil the water') }}</p>
                        <svg viewBox="0 0 220 90" class="mt-2 w-full max-w-[220px]" role="img" aria-label="{{ __('Water reduced to about 200 ml') }}">
                            <rect x="10" y="10" width="60" height="70" rx="6" fill="#fff" stroke="#6b7280" stroke-width="2"/>
                            <rect x="12" y="14" width="56" height="64" rx="4" fill="#bae6fd"/>
                            <text x="40" y="52" text-anchor="middle" font-size="13" font-weight="700" fill="#075985"><tspan x-text="q(500)"></tspan> {{ __('ml') }}</text>
                            <path d="M85 45 H135" stroke="#16a34a" stroke-width="3" marker-end="url(#ah)"/>
                            <defs><marker id="ah" viewBox="0 0 6 6" refX="3" refY="3" markerWidth="4" markerHeight="4" orient="auto"><path d="M0 0 L6 3 L0 6 Z" fill="#16a34a"/></marker></defs>
                            <rect x="150" y="10" width="60" height="70" rx="6" fill="#fff" stroke="#6b7280" stroke-width="2"/>
                            <rect x="152" y="46" width="56" height="32" rx="4" fill="#bae6fd"/>
                            <text x="180" y="66" text-anchor="middle" font-size="13" font-weight="700" fill="#075985"><tspan x-text="q(200)"></tspan> {{ __('ml') }}</text>
                        </svg>
                        <p class="mt-1 text-sm text-gray-700">{{ __('Boil the water until about 200 ml is left. Let it cool a little, until it is lukewarm.') }}</p>
                    </li>
                    <li class="rounded-xl border border-gray-200 p-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ Money::digits(2) }}</span>
                            <span class="text-3xl">🧄🧅🫚🍋</span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900">{{ __('Add the pastes and lemon') }}</p>
                        <p class="mt-1 text-sm text-gray-700">{{ __('Mix the garlic, onion, ginger and lemon into it, and let it cool completely.') }}</p>
                    </li>
                    <li class="rounded-xl border border-gray-200 p-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ Money::digits(3) }}</span>
                            <span class="text-3xl">🧂🌾🥣</span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900">{{ __('Add the two powders') }}</p>
                        <p class="mt-1 text-sm text-gray-700">{{ __('Then add the black salt powder and the joyan powder and mix well.') }}</p>
                    </li>
                    <li class="rounded-xl border border-gray-200 p-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ Money::digits(4) }}</span>
                            <span class="text-3xl">🐄🍼</span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900">{{ __('Give it to the cow') }}</p>
                        <p class="mt-1 text-sm text-gray-700">{{ __('Give it to the cow. Do this once a day for 5 days.') }}</p>
                    </li>
                </ol>

                <h3 class="mt-6 font-semibold text-gray-900">{{ __('5 days, once a day') }}</h3>
                <div class="mt-3 grid grid-cols-5 gap-2 text-center">
                    @foreach (range(1, 5) as $day)
                        <div class="rounded-lg bg-brand-50 py-3">
                            <p class="text-2xl">🥄</p>
                            <p class="text-xs font-semibold text-brand-900">{{ __('Day') }} {{ Money::digits($day) }}</p>
                        </div>
                    @endforeach
                </div>

                <ul class="mt-4 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('Give it slowly by mouth with the head held level. Never pour it into a cow that is coughing or cannot swallow.') }}</li>
                    <li>{{ __('Do not add more onion than written. A lot of onion can make cattle anaemic.') }}</li>
                    <li>{{ __('Use it only on a healthy cow that has been dewormed.') }}</li>
                    <li>{{ __('We have not checked if this mix is safe for pregnant cows. Ask the vet first.') }}</li>
                    <li>{{ __('Stop and call the vet if the cow gets diarrhoea, drools, or eats less.') }}</li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden"
                x-data="{
                    straw: '',
                    grain: '',
                    green: '',
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    get dm() { const t = (parseFloat(this.straw) || 0) * 0.9 + (parseFloat(this.grain) || 0) * 0.9 + (parseFloat(this.green) || 0) * 0.2; return t > 0 ? t : null; },
                    get need() { return this.dm === null ? null : this.dm * 40; },
                    get limit() { return this.dm === null ? null : this.dm * 500; },
                }">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('How much zinc per day') }}</h2>

                <div class="mt-3 rounded-lg bg-gray-50 p-4 text-sm text-gray-700">
                    <p class="font-semibold text-gray-900">{{ __('What is "dry feed"?') }}</p>
                    <p class="mt-1">{{ __('It is the feed with the water taken out. Straw and concentrate are almost all dry feed. Fresh green grass is about 80 percent water, so 1 kg of green grass gives only 200 g of dry feed.') }}</p>
                    <p class="mt-2">{{ __('Example: 5 kg straw + 3 kg concentrate + 15 kg green grass = 4.5 + 2.7 + 3 = about 10 kg dry feed.') }}</p>
                </div>

                <p class="mt-3 text-sm text-gray-700">{{ __('Enter what one cow eats in one day:') }}</p>
                <div class="mt-2 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('Straw (kg)') }}</label>
                        <input type="number" min="0" step="0.5" x-model="straw" class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 5">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('Concentrate (kg)') }}</label>
                        <input type="number" min="0" step="0.5" x-model="grain" class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 3">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('Green grass (kg)') }}</label>
                        <input type="number" min="0" step="0.5" x-model="green" class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 15">
                    </div>
                </div>

                <div class="mt-4 rounded-lg bg-brand-50 p-4 text-center">
                    <template x-if="dm === null"><p class="text-sm text-brand-800">{{ __('Enter the feed to see the numbers.') }}</p></template>
                    <template x-if="dm !== null">
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div><p class="text-sm text-brand-800">{{ __('Dry feed per day') }}</p><p class="text-xl font-bold text-brand-900"><span x-text="num(dm.toFixed(1))"></span> {{ __('kg') }}</p></div>
                            <div><p class="text-sm text-brand-800">{{ __('Zinc needed per day') }}</p><p class="text-xl font-bold text-brand-900"><span x-text="num(Math.round(need))"></span> {{ __('mg') }}</p></div>
                            <div><p class="text-sm text-red-800">{{ __('Never above') }}</p><p class="text-xl font-bold text-red-900"><span x-text="num(Math.round(limit))"></span> {{ __('mg') }}</p></div>
                        </div>
                    </template>
                </div>
                <p class="mt-2 text-xs text-gray-500">{{ __('Rule: dry feed in kg × 40 = zinc needed (mg). Dry feed in kg × 500 = the most you should ever give. The feed already has some zinc. This is a guide, not a prescription.') }}</p>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">{{ Money::digits(++$n) }}. {{ __('Too much zinc is harmful') }}</h2>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-red-900">
                    <li>{{ __('Extra zinc blocks copper. The cow can become copper deficient and anaemic.') }}</li>
                    <li>{{ __('Very high amounts reduce appetite and cause diarrhoea.') }}</li>
                    <li>{{ __('Do not add zinc on top of a mineral mix that already has it, unless the vet says so.') }}</li>
                    <li>{{ __('Count the zinc from the feed, the mineral mix and any tonic together.') }}</li>
                </ul>
            </div>

            <div class="bg-amber-50 p-6 shadow-sm sm:rounded-lg border border-amber-200">
                <h2 class="font-semibold text-lg text-amber-900">{{ __('Keep in mind') }}</h2>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-amber-900">
                    <li>{{ __('Use only the dose on the label. If a tonic has no clear dose, do not use it.') }}</li>
                    <li>{{ __('Good feed, clean water and a clean shed do more for the liver than any tonic.') }}</li>
                    <li>{{ __('Pregnant and milking cows can take a normal mineral mix. Do not add extra zinc without the vet.') }}</li>
                    <li>{{ __('Write the product and the dates in the cow\'s health record.') }}</li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Related guides') }}</h2>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('docs.cow-deworming') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Worms (krimi) in cattle and how to treat them') }}</a>
                    <a href="{{ route('docs.cow-weight') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('How to find a cow\'s weight with a tape') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
