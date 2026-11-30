@use('App\Support\Money')
@php
    $recipes = [
        'dairy' => [
            ['🍚', __('Rice bran (rice polish)'), 15, 13.3, 'rice-bran.jpg'],
            ['🌽', __('Maize, crushed'), 18, 8.1, null],
            ['🌾', __('Wheat bran'), 35, 15.0, 'wheat-bran.jpg'],
            ['🫘', __('Soybean meal'), 10, 46.3, null],
            ['🟤', __('Mustard oil cake (khoil)'), 5, 31.2, null],
            ['🫛', __('Khesari, broken'), 10, 23.0, null],
            ['🦴', 'DCP Boost', 1.5, 0, 'dcp-boost.jpg'],
            ['🍯', __('Chitagur (molasses)'), 3, 0, 'jaggery.jpg'],
            ['🧂', __('Iodised salt'), 1, 0, 'salt.jpg'],
            ['💊', __('DB powder (DB-Vitamin)'), 1, 0, 'db-powder.jpg'],
            ['🥄', __('Baking soda (khabar soda)'), 0.5, 0, 'soda.jpg'],
        ],
        'fatten' => [
            'main' => [
                ['🌽', __('Maize, crushed'), 40],
                ['🍚', __('Rice bran (rice polish)'), 15],
                ['🌾', __('DORB (de-oiled rice bran)'), 20],
                ['🫘', __('Lentil husk (moshur bhushi)'), 10],
                ['🟤', __('Soybean cake (khoil)'), 15],
            ],
            'extra' => [
                ['L-lysine', 0.2, 'Renata'],
                ['DL-methionine', 0.1, 'Square'],
                [__('Emulsifier (Bio-Surf)'), 0.1, 'Square'],
                [__('Toxin binder'), 0.2, 'Opsonin'],
                [__('Rumen-E (probiotic / autolyzed yeast)'), 0.1, 'Renata'],
                [__('Phytase (800)'), 0.2, 'Everest'],
                [__('Premix'), 0.2, 'SKF'],
                [__('ADE3 vitamin'), 0.1, 'Navana'],
                [__('Fish meal'), 1, 'Square'],
                ['DCP Gold', 1, 'ACI'],
                ['Multi-zyme', 0.1, 'SKF'],
                [__('Rumen bypass fat'), 0.5, 'Everest'],
                [__('Sodium bicarbonate'), 0.5, 'Malan'],
                [__('Vitamin and mineral mix'), 0.3, 'Square'],
                [__('Dry molasses'), 0.25, 'SKF'],
            ],
        ],
    ];
    $totals = collect(['dairy' => $recipes['dairy']])->map(fn ($mix) => [
        'pct' => array_sum(array_column($mix, 2)),
        'protein' => array_sum(array_map(fn ($r) => $r[2] * $r[3] / 100, $mix)),
    ]);
    $extraKg = array_sum(array_column($recipes['fatten']['extra'], 1));
    $mainScale = (100 - $extraKg) / 100;
    $fmt = fn ($v) => rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
    $steps = [
        __('Use a clean, dry floor or a big plastic sheet.'),
        __('Crush the maize into coarse pieces. Do not make it a fine powder.'),
        __('Break the lumps of oil cake. Do not use cake that smells bad or has mould.'),
        __('First mix the small amounts (salt, minerals, DCP Boost, DB powder, baking soda) with a little wheat bran. This spreads them evenly.'),
        __('Mix the chitagur with a little water and sprinkle it over the heap as you turn it.'),
        __('Put all the ingredients in a heap. Turn the heap over with a shovel 3 or 4 times, until the colour is the same everywhere.'),
        __('Fill dry bags. Keep them off the floor, in a cool, dry place.'),
        __('Make a small batch each time and use it within about 2 weeks. Damp feed gets mould.'),
    ];
    $check = [
        __('It smells fresh. No bad smell, no mould, no insects.'),
        __('It is dry. It does not stick in lumps.'),
        __('Start with a small amount and raise it slowly over 7 to 10 days.'),
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>
                <a href="{{ route('docs.cow-feed') }}" class="text-gray-400 hover:text-gray-600">{{ __('Regular feed for cattle (khabar)') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Make concentrate feed (dana) on the farm') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6"
                x-data="{
                    batch: 100,
                    kind: 'dairy',
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    amt(v) {
                        const grams = Math.round(v * 1000 / 10) * 10;
                        const k = Math.floor(grams / 1000), r = grams % 1000;
                        const kgW = @js(__('kg')), gW = @js(__('g'));
                        if (k === 0) return this.num(r) + ' ' + gW;
                        return this.num(k) + ' ' + kgW + (r ? ' ' + this.num(r) + ' ' + gW : '');
                    },
                    get b() { const v = parseFloat(this.batch); return v > 0 ? v : 0; },
                }">
            <div class="overflow-hidden bg-gradient-to-br from-orange-500 to-amber-600 p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-white">🌽 {{ __('Make concentrate feed (dana) on the farm') }}</h1>
<x-doc-motion :emojis="['🌽','🌾','🥣']" />
                <p class="mt-2 text-orange-50">{{ __('Two simple recipes, one for a fattening bull or ox and one for a heifer or milking cow, with easy steps and any batch size.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. {{ __('The recipe') }}</h2>
                <div class="mt-3 flex items-end gap-3">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('How much do you want to make?') }} ({{ __('Batch (kg)') }})</label>
                        <input type="number" min="1" step="1" x-model="batch" class="w-36 rounded-md border-gray-300">
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-sm text-gray-600 mb-1">{{ __('Which animal is it for?') }}</p>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-2 rounded-lg border p-3 text-sm" :class="kind === 'fatten' ? 'border-orange-400 bg-orange-50' : 'border-gray-200'">
                            <input type="radio" value="fatten" x-model="kind" class="mt-1 text-orange-600 focus:ring-orange-500">
                            <span><b>{{ __('Bull or ox (fattening)') }}</b><br><span class="text-xs text-gray-600">{{ __('Fattening (motataja koron): maize, rice bran and vitamin items.') }}</span></span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-2 rounded-lg border p-3 text-sm" :class="kind === 'dairy' ? 'border-orange-400 bg-orange-50' : 'border-gray-200'">
                            <input type="radio" value="dairy" x-model="kind" class="mt-1 text-orange-600 focus:ring-orange-500">
                            <span><b>{{ __('Heifer (bokna) or milking cow (gabi)') }}</b><br><span class="text-xs text-gray-600">{{ __('More protein for growth and milk, about 17% protein.') }}</span></span>
                        </label>
                    </div>
                </div>

                <div x-show="kind === 'dairy'" class="mt-4 overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full min-w-[560px] text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2 text-start font-semibold">{{ __('Ingredient') }}</th>
                                <th class="px-3 py-2 text-end font-semibold">{{ __('Share in the mix') }}</th>
                                <th class="px-3 py-2 text-end font-semibold">{{ __('Feed amount') }}</th>
                                <th class="px-3 py-2 text-end font-semibold">{{ __('Protein in the ingredient') }}</th>
                                <th class="px-3 py-2 text-end font-semibold">{{ __('Adds to the protein of the mix') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($recipes['dairy'] as [$icon, $name, $pct, $cp, $img])
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="flex items-center gap-3">
                                            @if ($img)
                                                <img src="{{ asset('images/docs/mix/'.$img) }}" data-zoom alt="{{ $name }}" class="h-12 w-12 shrink-0 cursor-zoom-in rounded-md border border-gray-200 object-cover" loading="lazy">
                                            @else
                                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-gray-100 text-2xl">{{ $icon }}</span>
                                            @endif
                                            <span class="font-semibold text-gray-900">{{ $name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 text-end">{{ Money::digits(rtrim(rtrim(number_format($pct, 1, '.', ''), '0'), '.')) }}%</td>
                                    <td class="px-3 py-2 text-end font-bold text-orange-800" x-text="amt(b * {{ $pct / 100 }})"></td>
                                    <td class="px-3 py-2 text-end">{{ $cp ? Money::digits(number_format($cp, 1)).'%' : '–' }}</td>
                                    <td class="px-3 py-2 text-end">{{ $cp ? Money::digits(number_format($pct * $cp / 100, 1)) : '–' }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50 font-bold">
                                <td class="px-3 py-2">{{ __('Total') }}</td>
                                <td class="px-3 py-2 text-end">{{ Money::digits(rtrim(rtrim(number_format($totals['dairy']['pct'], 1, '.', ''), '0'), '.')) }}%</td>
                                <td class="px-3 py-2 text-end" x-text="amt(b)"></td>
                                <td class="px-3 py-2"></td>
                                <td class="px-3 py-2 text-end text-orange-800">≈ {{ Money::digits(number_format($totals['dairy']['protein'], 1)) }}%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div x-show="kind === 'fatten'" class="mt-4 overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full min-w-[480px] text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2 text-start font-semibold">{{ __('Ingredient') }}</th>
                                <th class="px-3 py-2 text-start font-semibold">{{ __('Company') }}</th>
                                <th class="px-3 py-2 text-end font-semibold">{{ __('For 100 kg of the mix') }}</th>
                                <th class="px-3 py-2 text-end font-semibold">{{ __('For your batch') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="bg-orange-50"><td class="px-3 py-1.5 font-bold text-orange-900" colspan="4">{{ __('Main ingredients') }}</td></tr>
                            @foreach ($recipes['fatten']['main'] as [$icon, $name, $kgBase])
                                @php $kg = $kgBase * $mainScale; @endphp
                                <tr>
                                    <td class="px-3 py-2 font-semibold text-gray-900">{{ $icon }} {{ $name }}</td>
                                    <td class="px-3 py-2"></td>
                                    <td class="px-3 py-2 text-end">{{ Money::digits($fmt($kg)) }} {{ __('kg') }}</td>
                                    <td class="px-3 py-2 text-end font-bold text-orange-800" x-text="amt(b * {{ $kg / 100 }})"></td>
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50 font-bold">
                                <td class="px-3 py-2">{{ __('Main ingredients total') }}</td>
                                <td class="px-3 py-2"></td>
                                <td class="px-3 py-2 text-end">{{ Money::digits($fmt(100 - $extraKg)) }} {{ __('kg') }}</td>
                                <td class="px-3 py-2 text-end" x-text="amt(b * {{ (100 - $extraKg) / 100 }})"></td>
                            </tr>
                            <tr class="bg-amber-50"><td class="px-3 py-1.5 font-bold text-amber-900" colspan="4">💊 {{ __('Vitamin and additive items') }}</td></tr>
                            @foreach ($recipes['fatten']['extra'] as [$name, $kg, $company])
                                <tr>
                                    <td class="px-3 py-2 font-semibold text-gray-900">{{ $name }}</td>
                                    <td class="px-3 py-2 text-gray-600">{{ $company }}</td>
                                    <td class="px-3 py-2 text-end">{{ Money::digits(rtrim(rtrim(number_format($kg, 2, '.', ''), '0'), '.')) }} {{ __('kg') }}</td>
                                    <td class="px-3 py-2 text-end font-bold text-orange-800" x-text="amt(b * {{ $kg / 100 }})"></td>
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50 font-bold">
                                <td class="px-3 py-2">{{ __('Additives total') }}</td>
                                <td class="px-3 py-2"></td>
                                <td class="px-3 py-2 text-end">{{ Money::digits(rtrim(rtrim(number_format($extraKg, 2, '.', ''), '0'), '.')) }} {{ __('kg') }}</td>
                                <td class="px-3 py-2 text-end" x-text="amt(b * {{ $extraKg / 100 }})"></td>
                            </tr>
                            <tr class="bg-orange-50 font-bold">
                                <td class="px-3 py-2">{{ __('Everything together') }}</td>
                                <td class="px-3 py-2"></td>
                                <td class="px-3 py-2 text-end">{{ Money::digits(100) }} {{ __('kg') }}</td>
                                <td class="px-3 py-2 text-end" x-text="amt(b)"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p x-show="kind === 'dairy'" class="mt-1 text-xs text-gray-500">{{ __('Photos: wheat bran by Rasbak (CC BY-SA 3.0), rice bran by Palagiri (CC BY-SA 3.0), liquid jaggery by Masum-al-Hasan Rocky (CC BY-SA 4.0), iodised salt packet by Ethantrott (CC BY-SA 4.0), baking soda by Thavox (public domain), Wikimedia Commons. DCP Boost and DB-Vitamin are pack photos. The other ingredients have no photo yet.') }}</p>
                <p x-show="kind === 'dairy'" class="mt-2 rounded-md bg-brand-50 px-3 py-2 text-sm text-brand-900">✅ {{ __('This mix has about 17% protein. The feed plan calculator in the feed guide counts concentrate as 20% protein, so for this mix it can count a little too much protein.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(2) }}. {{ __('How to make it') }}</h2>
                <ol class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($steps as $i => $text)
                        <li class="flex gap-3 rounded-lg bg-orange-50 p-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-500 text-xs font-bold text-white">{{ Money::digits($i + 1) }}</span><span>{{ $text }}</span></li>
                    @endforeach
                </ol>
                <h3 class="mt-4 font-semibold text-gray-900">{{ __('Check before you feed') }}</h3>
                <ul class="mt-2 space-y-1 text-sm text-gray-700">
                    @foreach ($check as $line)<li class="flex gap-2"><span class="text-brand-700">✔</span><span>{{ $line }}</span></li>@endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. {{ __('How much to feed each day') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('Use the feed plan calculator to see how much concentrate your cow needs each day.') }}</p>
                <a href="{{ route('docs.cow-feed') }}" class="mt-3 inline-block px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Regular feed for cattle (khabar)') }}</a>
                <p class="mt-4 text-xs text-gray-500">{{ __('Protein values are averages from Feedipedia, worked out for the feed as it is bought (not dried). The real value changes from bag to bag, so read the pack. The salt and the mineral mix amounts are typical. Follow the mineral mix pack, and use less if the pack says less. This is a general guide, not a farm plan. Ask the vet for your cows.') }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
