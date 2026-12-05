@use('App\Support\Money')
@php
    $n = 0;
    $worms = [
        ['key' => 'round', 'name' => __('Roundworms (gut worms)'), 'where' => __('Stomach and intestines'), 'sign' => __('Thin body, loose dung, pot belly in calves.'), 'color' => '#b45309'],
        ['key' => 'fluke', 'name' => __('Liver fluke'), 'where' => __('Liver and bile ducts. Comes from wet pasture and snails.'), 'sign' => __('Weak, pale, swelling under the jaw (bottle jaw), less milk.'), 'color' => '#047857'],
        ['key' => 'tape', 'name' => __('Tapeworms'), 'where' => __('Small intestine'), 'sign' => __('White flat pieces in the dung, calves not growing well.'), 'color' => '#6d28d9'],
        ['key' => 'lung', 'name' => __('Lungworms'), 'where' => __('Windpipe and lungs'), 'sign' => __('Cough, fast breathing, mostly in young cattle.'), 'color' => '#be123c'],
        ['key' => 'eye', 'name' => __('Eye worms (Thelazia)'), 'where' => __('Surface of the eye and under the eyelids. Carried by flies.'), 'sign' => __('Watery, red or cloudy eye, squinting, flies around the eye. Pink eye looks the same, so ask a vet.'), 'color' => '#0369a1'],
    ];
    $signs = [
        ['🦴', __('Getting thin even though it eats well')],
        ['🪮', __('Rough, dull coat')],
        ['💩', __('Loose or smelly dung, sometimes with mucus')],
        ['🫤', __('Pale gums and eyes (anaemia)')],
        ['🥛', __('Milk is falling for no reason')],
        ['🐮', __('Pot belly and slow growth in calves')],
        ['🫁', __('Cough and fast breathing')],
        ['👁️', __('Watery, red or cloudy eye (an eye worm, but also pink eye or dust)')],
        ['😮', __('Swelling under the jaw (bottle jaw)')],
    ];
    $groups = [
        [__('Calf (up to 9 months)'), __('Follow the calf plan above: one dose at 5 to 7 days, at 3 months and at 6 months.')],
        [__('Young stock (9 months and older)'), __('Follow the adult cow plan above, with tablet and injections.')],
        [__('Milking cow'), __('Follow the adult cow plan above: one dose every 4 months. Hold the milk for the days written on the label. The injection (round C) is not advised for milk-producing cows, ask the vet.')],
        [__('Dry and pregnant cow'), __('The same adult cow plan, with medicines chosen for pregnancy safety. Better not to give it in the first 3 and last 3 months of pregnancy (farm advice).')],
        [__('Bull and bullock'), __('Same adult cow plan: one dose every 4 months.')],
        [__('New animal'), __('Keep apart for 2 weeks and give a dose before joining the herd.')],
    ];
    $medicines = [
        ['name' => 'Albendazole', 'against' => __('Roundworms, tapeworms and adult liver fluke'), 'note' => __('Avoid in early pregnancy.'), 'forms' => ['tablet', 'liquid'], 'preg' => ['avoid', __('Can harm the unborn calf (birth defects). Do not give in the first 45 days after the cow is bred (AI or bull), or if she may be pregnant.')],
            'photo' => 'images/docs/albendazole.jpg', 'caption' => __('Example: Tacizol (albendazole) oral suspension'), 'credit' => 'https://commons.wikimedia.org/wiki/File:TACIZOL_ALBENDAZOLE.jpg'],
        ['name' => 'Fenbendazole', 'against' => __('Roundworms, lungworms and tapeworms'), 'note' => __('Safe margin is wide, usually mild.'), 'forms' => ['tablet', 'liquid'], 'preg' => ['ok', __('Usually safe in pregnant cows at the label dose.')]],
        ['name' => 'Ivermectin', 'against' => __('Roundworms, lungworms and lice, mites, ticks'), 'note' => __('Not for fluke. Check milk withdrawal time.'), 'forms' => ['injection', 'tablet', 'liquid'], 'preg' => ['ok', __('Usually safe in pregnant cows at the label dose.')],
            'photo' => 'images/docs/ivermectin.jpg', 'caption' => __('Example: Scabioral (ivermectin) tablets'), 'credit' => 'https://commons.wikimedia.org/wiki/File:Ivermectin_Scabioral.jpg'],
        ['name' => 'Levamisole / Tetramisole', 'against' => __('Roundworms and lungworms'), 'note' => __('Tetramisole is the same drug in a mixed form. Use the exact dose. An overdose is dangerous.'), 'forms' => ['injection', 'liquid', 'tablet'], 'preg' => ['ask', __('Not known to cause birth defects, but the safety margin is small and studies in sheep are mixed. Give only the exact dose for the real weight, and ask the vet for weak, sick or pregnant cows.')]],
        ['name' => 'Tetramisole + Oxyclozanide', 'against' => __('Liver fluke, rumen fluke, roundworms, lungworms and tapeworms'), 'note' => __('Sold as Levanid Vet. A combination bolus.'), 'forms' => ['tablet'], 'preg' => ['avoid', __('Bangladesh label (Levanid Vet): do not give in the first 3 months of pregnancy. Some overseas labels say the first 45 days. Check the pack.')]],
        ['name' => 'Triclabendazole', 'against' => __('Young and adult liver fluke'), 'note' => __('Use in the wet season.'), 'forms' => ['liquid', 'tablet'], 'preg' => ['ok', __('Usually safe in pregnant cows at the label dose. Many labels say not to use it in cows giving milk for people, so read the label.')]],
    ];
    $pregLevels = [
        'avoid' => ['🔴', __('Do not give'), 'border-red-200 bg-red-50 text-red-900'],
        'ask' => ['🟡', __('Ask the vet first'), 'border-amber-200 bg-amber-50 text-amber-900'],
        'ok' => ['🟢', __('Usually safe at the label dose'), 'border-green-200 bg-green-50 text-green-900'],
    ];
    $formLabels = ['tablet' => ['💊', __('Tablet or bolus')], 'liquid' => ['🧴', __('Liquid (drench)')], 'injection' => ['💉', __('Injection')]];
    $cycle = [
        [__('Worm eggs come out in the dung')],
        [__('Eggs become larvae on grass and in water')],
        [__('The cow eats the larvae')],
        [__('Worms grow inside and lay more eggs')],
    ];
    $months = [__('Jan'), __('Feb'), __('Mar'), __('Apr'), __('May'), __('Jun'), __('Jul'), __('Aug'), __('Sep'), __('Oct'), __('Nov'), __('Dec')];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Deworming (krimi)') }}
            </h2>
            <div class="flex items-center gap-4">
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-picker'))" class="rounded-md bg-brand-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-brand-700">🔎 {{ __('Pick my cow') }}</button>
                <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('Worms (krimi) in cattle and how to treat them') }}</h1>
<x-doc-motion :emojis="['🪱','💊','🐄']" />
                <p class="mt-3 text-gray-700">{{ __('Worms live inside the gut, liver and lungs of the cow. They take food and blood from the animal. A cow with many worms grows slowly, gives less milk, gets weak and falls sick easily. Giving a dewormer at the right time is cheap and saves a lot of loss.') }}</p>
            </div>

            <div class="rounded-lg border-2 border-red-400 bg-red-50 p-5 shadow-sm">
                <p class="text-lg font-bold text-red-900">🚫 {{ __('Important for all cattle: no dewormer when the animal is sick') }}</p>
                <p class="mt-2 text-sm text-red-900">{{ __('Do not give a dewormer to a cow or calf that has a fever or diarrhoea. Treat the illness first, as the vet advises, and deworm only after the animal is well again.') }}</p>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-red-900">
                    <li>{{ __('This is for calves, heifers, milking cows, pregnant cows and bulls, all the same.') }}</li>
                    <li>{{ __('A sick, weak or dehydrated animal can be hurt by a dewormer. Levamisole is the most dangerous: calves have died after treatment when they were dehydrated or stressed.') }}</li>
                </ul>
                <div class="mt-3 rounded-md bg-white/70 p-3 text-sm text-red-900">
                    <p class="font-bold">✅ {{ __('Make sure the animal is healthy enough before every dose') }}</p>
                    <ul class="mt-1 list-disc ps-5 space-y-0.5">
                        <li>{{ __('It eats and drinks normally.') }}</li>
                        <li>{{ __('A cow chews the cud.') }}</li>
                        <li>{{ __('The dung is not watery.') }}</li>
                        <li>{{ __('It is alert and stands well, not weak or dull.') }}</li>
                        <li>{{ __('No fever. The normal temperature of cattle is about 38 to 39.3 °C.') }}</li>
                    </ul>
                    <p class="mt-2 font-medium">{{ __('If any one of these is wrong, or you are not sure, do not deworm.') }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Common worms') }}</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($worms as $w)
                        <div class="rounded-lg border border-gray-200 p-4 break-inside-avoid">
                            <svg viewBox="0 0 120 36" class="h-9 w-32" fill="none" stroke="{{ $w['color'] }}" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" role="img" aria-label="{{ $w['name'] }}">
                                @switch($w['key'])
                                    @case('round')
                                        <path d="M6 18 C 18 4, 30 32, 42 18 S 66 4, 78 18 S 102 32, 114 18"/>
                                        @break
                                    @case('fluke')
                                        <path d="M10 18 C 30 2, 70 2, 100 18 C 70 34, 30 34, 10 18 Z" fill="{{ $w['color'] }}" fill-opacity="0.15"/>
                                        <circle cx="28" cy="18" r="3" fill="{{ $w['color'] }}"/>
                                        @break
                                    @case('tape')
                                        @foreach (range(0, 8) as $i)
                                            <rect x="{{ 6 + $i * 12 }}" y="{{ 13 - min($i, 4) * 0 }}" width="9" height="{{ 8 + $i }}" rx="2" fill="{{ $w['color'] }}" fill-opacity="0.18" stroke-width="2"/>
                                        @endforeach
                                        @break
                                    @case('lung')
                                        <path d="M6 18 C 30 12, 50 24, 76 16 S 104 20, 114 14" stroke-width="2.5"/>
                                        @break
                                    @case('eye')
                                        <path d="M14 18 C 34 2, 80 2, 106 18 C 80 34, 34 34, 14 18 Z" stroke-width="2.5" fill="none"/>
                                        <circle cx="60" cy="18" r="7" fill="{{ $w['color'] }}" fill-opacity="0.2" stroke-width="2"/>
                                        <path d="M44 24 C 52 30, 62 30, 70 26 S 82 22, 88 26" stroke-width="2" stroke="#b45309"/>
                                        @break
                                @endswitch
                            </svg>
                            <h3 class="mt-2 font-bold text-gray-900">{{ $w['name'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600"><span class="font-medium text-gray-800">{{ __('Lives in') }}:</span> {{ $w['where'] }}</p>
                            <p class="mt-1 text-sm text-gray-600"><span class="font-medium text-gray-800">{{ __('Sign') }}:</span> {{ $w['sign'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Signs of worms') }}</h2>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ($signs as [$icon, $text])
                        <li class="flex items-center gap-3 rounded-lg border border-gray-200 p-3"><span class="text-2xl">{{ $icon }}</span><span class="text-gray-700">{{ $text }}</span></li>
                    @endforeach
                </ul>
                <p class="mt-3 text-sm text-gray-600">{{ __('Many cows with worms look normal at first. Do not wait for the signs. Deworm on a schedule.') }}
                <p class="mt-2 rounded-md border-s-4 border-amber-500 bg-amber-50 px-3 py-2 text-sm text-amber-900">👁️ {{ __('Watery eyes alone are usually not a sign of gut worms. They can come from an eye worm, but also from pink eye, flies, dust, a thorn or a lack of vitamin A. If the eye is red, cloudy, closed or the tears do not stop, call the vet.') }}</p></p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('How worms spread') }}</h2>
                <svg viewBox="0 0 520 300" class="mt-4 w-full max-w-xl mx-auto" role="img" aria-label="{{ __('How worms spread') }}">
                    <defs><marker id="arr" viewBox="0 0 8 8" refX="6" refY="4" markerWidth="6" markerHeight="6" orient="auto"><path d="M0 0 L8 4 L0 8 Z" fill="#6b7280"/></marker></defs>
                    @php
                        $pos = [[160, 8], [330, 100], [160, 200], [0, 100]];
                    @endphp
                    @foreach ($cycle as $i => [$text])
                        <g>
                            <rect x="{{ $pos[$i][0] }}" y="{{ $pos[$i][1] }}" width="190" height="84" rx="12" fill="#f0f9ec" stroke="#4caf30" stroke-width="2"/>
                            <circle cx="{{ $pos[$i][0] + 20 }}" cy="{{ $pos[$i][1] + 20 }}" r="12" fill="#27591c"/>
                            <text x="{{ $pos[$i][0] + 20 }}" y="{{ $pos[$i][1] + 25 }}" text-anchor="middle" font-size="14" font-weight="700" fill="#fff">{{ Money::digits($i + 1) }}</text>
                            <foreignObject x="{{ $pos[$i][0] + 38 }}" y="{{ $pos[$i][1] + 6 }}" width="146" height="72">
                                <div xmlns="http://www.w3.org/1999/xhtml" style="font-size:13px;line-height:1.35;color:#14301a;display:flex;align-items:center;height:100%">{{ $text }}</div>
                            </foreignObject>
                        </g>
                    @endforeach
                    <path d="M352 56 L388 94" stroke="#6b7280" stroke-width="2.5" fill="none" marker-end="url(#arr)"/>
                    <path d="M388 190 L352 214" stroke="#6b7280" stroke-width="2.5" fill="none" marker-end="url(#arr)"/>
                    <path d="M168 232 L132 196" stroke="#6b7280" stroke-width="2.5" fill="none" marker-end="url(#arr)"/>
                    <path d="M132 96 L168 62" stroke="#6b7280" stroke-width="2.5" fill="none" marker-end="url(#arr)"/>
                </svg>
                <p class="mt-3 text-sm text-gray-600">{{ __('The cycle repeats again and again. So deworming the cow and keeping the shed and water clean must go together.') }}</p>
            </div>

            <div id="calf-plan" class="scroll-mt-4 rounded-lg bg-white p-6 shadow-sm transition">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Calf deworming plan by month') }} ({{ __('Proposed') }})</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('Deworm a calf 3 times: at 5 to 7 days, at 3 months and at 6 months. Start zinc and Amino Vit Plus syrup 3 days after each worm tablet.') }}</p>

                <svg viewBox="0 0 560 130" class="mt-4 w-full" role="img" aria-label="{{ __('Calf deworming plan by month') }}">
                    <path d="M30 60 H530" stroke="#374151" stroke-width="2"/>
                    @foreach (range(0, 9, 3) as $m)
                        <path d="M{{ 30 + $m * 55.5 }} 56 V64" stroke="#374151" stroke-width="1.5"/>
                        <text x="{{ 30 + $m * 55.5 }}" y="92" text-anchor="middle" font-size="11" fill="#374151">{{ Money::digits($m) }}</text>
                    @endforeach
                    @foreach ([[0.2, '#db2777', 'Helmex ×'.Money::digits(1), __('5 to 7 days')], [3, '#2563eb', 'Helmex ×'.Money::digits(2), ''], [6, '#047857', 'LT Vet ×'.Money::digits(1), ''], [9, '#6b7280', __('Adult cow plan'), '']] as [$m, $col, $lab, $sub])
                        <circle cx="{{ 30 + $m * 55.5 }}" cy="60" r="10" fill="{{ $col }}"/>
                        <text x="{{ 30 + $m * 55.5 }}" y="64" text-anchor="middle" font-size="10" fill="#fff">💊</text>
                        <text x="{{ 30 + $m * 55.5 }}" y="38" text-anchor="{{ $m == 9 ? 'end' : 'middle' }}" font-size="10" font-weight="700" fill="{{ $col }}">{{ $lab }}</text>
                        @if ($sub)<text x="{{ 30 + $m * 55.5 }}" y="108" text-anchor="start" font-size="10" fill="#9d174d">{{ $sub }}</text>@endif
                    @endforeach
                    <text x="280" y="124" text-anchor="middle" font-size="11" fill="#6b7280">{{ __('Age in months') }}</text>
                </svg>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-[720px] w-full text-sm border border-gray-200">
                        <thead class="bg-gray-50 text-gray-600"><tr>
                            <th class="px-3 py-2 text-center font-medium">{{ __('Month') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Worm tablet') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Zinc') }}</th>
                            <th class="px-3 py-2 text-start font-medium">Amino Vit Plus {{ __('syrup') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Liver tonic') }}</th>
                        </tr></thead>
                        @foreach ([
                            [__('Age 5 to 7 days'), 'bg-pink-50', 'Helmex ×'.Money::digits(1), [__('250 ml in total'), __('10 ml morning + 10 ml evening')], [__('200 ml in total'), __('10 ml morning + 10 ml evening')], null],
                            [Money::digits(3), 'bg-blue-50', 'Helmex ×'.Money::digits(2), [__('500 ml in total'), __('15 ml morning + 15 ml evening')], [__('500 ml in total'), __('15 ml morning + 15 ml evening')], null],
                            [Money::digits(6), 'bg-green-50', 'LT Vet ×'.Money::digits(1), [__('1 litre in total'), __('25 ml morning + 25 ml evening')], [__('500 ml in total'), __('20 ml morning + 20 ml evening')], [__('200 ml in total'), __('20 ml every morning')]],
                        ] as [$month, $bg, $tablet, $zinc, $amino, $liver])
                            <tr class="border-t border-gray-200 align-top {{ $bg }}">
                                <td class="px-3 py-2 text-center text-lg font-bold text-gray-900">{{ $month }}</td>
                                <td class="px-3 py-2 font-bold text-gray-900 whitespace-nowrap">{{ $tablet }} {{ __('tablet') }}</td>
                                @foreach ([$zinc, $amino, $liver] as $cell)
                                    <td class="px-3 py-2 text-gray-700">@if ($cell)<span class="font-medium text-gray-900">{{ $cell[0] }}</span><span class="block text-xs">{{ $cell[1] }}</span>@else — @endif</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="border-t border-gray-200 bg-gray-50">
                            <td class="px-3 py-2 text-center text-lg font-bold text-gray-900">{{ Money::digits(9) }}+</td>
                            <td colspan="4" class="px-3 py-2 text-gray-700">{{ __('No longer a calf. Follow the adult cow plan below, with tablet and injections.') }}</td>
                        </tr>
                    </table>
                </div>
                <p class="mt-3 rounded-md border-s-4 border-red-600 bg-red-50 px-3 py-2 text-sm font-semibold text-red-900">🚨 {{ __('From 9 months a calf is no longer counted as a calf. From 9 months deworm it like a grown cow, with injections and tablets.') }}</p>
                <p class="mt-3 rounded-md border-s-4 border-red-600 bg-red-50 px-3 py-2 text-sm font-semibold text-red-900">📝 {{ __('Start zinc and Amino Vit Plus syrup together, 3 days after the worm tablet is given.') }}</p>
                <p class="mt-2 text-xs text-gray-500">{{ __('Liver tonic is only for the 6 month dose.') }}</p>

                <h3 class="mt-5 font-bold text-gray-900">💊 {{ __('Suggested medicines') }}</h3>
                <div class="mt-2 grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ([
                        ['Helmex', __('Worm tablet'), __('For the calf at 5 to 7 days (1 tablet) and at 3 months (2 tablets). The active ingredient is not checked here, so read the pack.')],
                        ['LT Vet', __('Worm tablet'), __('For the calf at 6 months (1 tablet). The same tablet is used for the adult cow, 1 for every 40 to 70 kg.')],
                        [__('Zinc'), __('Syrup'), __('Helps the calf recover after the worm tablet. Give it twice a day, morning and evening.')],
                        ['Amino Vit Plus', __('Syrup'), __('A vitamin and amino acid syrup. Give it twice a day, morning and evening.')],
                        [__('Liver tonic'), __('Syrup'), __('Only at the 6 month dose, in the morning. The adult plan uses Hepatolin.')],
                    ] as [$name, $kind, $why])
                        <div class="rounded-lg border border-gray-200 p-3"><p class="font-bold text-gray-900">{{ $name }} <span class="ms-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-600">{{ $kind }}</span></p><p class="mt-1 text-gray-700">{{ $why }}</p></div>
                    @endforeach
                </div>
                <div class="mt-5"
                x-data="{
                    w: '',
                    dose: '',
                    plan: {
                        d7: { helmex: 1, lt: 0, zinc: [250, 10], amino: [200, 10], liver: null },
                        m3: { helmex: 2, lt: 0, zinc: [500, 15], amino: [500, 15], liver: null },
                        m6: { helmex: 0, lt: 1, zinc: [1000, 25], amino: [500, 20], liver: [200, 20] },
                    },
                    get p() { return this.plan[this.dose] || null; },
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    bands: [[10, 20, 0.25], [21, 40, 0.5], [41, 75, 1], [76, 150, 2], [151, 225, 3], [226, 300, 4], [301, 375, 5], [376, 450, 6]],
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    f(v) { return this.num(String(Math.round(v * 10) / 10)); },
                    get kg() { const n = parseFloat(this.w); return n > 0 ? n : null; },
                    get band() {
                        if (!this.kg) return null;
                        const k = Math.round(this.kg);
                        const hit = this.bands.find(b => k >= b[0] && k <= b[1]);
                        return hit ? hit[2] : -1;
                    },
                    fraction(v) { return v === 0.25 ? '¼' : v === 0.5 ? '½' : this.num(v); },
                    syrup(a) { return a ? this.num(a[0]) + ' {{ __('ml') }} (' + this.num(a[1]) + ' + ' + this.num(a[1]) + ')' : '—'; },
                }">
                <div class="rounded-lg border-2 border-brand-300 bg-brand-50 p-4 print:hidden">
                    <h3 class="font-bold text-brand-900">🧮 {{ __('Dose calculator for the calf') }}</h3>
                    <div class="mt-2 flex flex-wrap items-center gap-3 text-sm">
                        <label for="old_calf_w" class="text-brand-900">{{ __('Weight of the calf (kg)') }}</label>
                        <input id="old_calf_w" type="number" min="0" step="0.1" x-model="w" class="w-32 rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 30">
                        <a href="{{ route('docs.cow-weight') }}" class="text-brand-800 underline">{{ __('How to find a cow\'s weight with a tape') }}</a>
                        <label for="calf_dose" class="text-brand-900">{{ __('Which dose?') }}</label>
                        <select id="calf_dose" x-model="dose" class="rounded-md border-gray-300 text-sm">
                            <option value="">— {{ __('Select') }} —</option>
                            <option value="d7">{{ __('Age 5 to 7 days') }}</option>
                            <option value="m3">{{ __('3 months') }}</option>
                            <option value="m6">{{ __('6 months') }}</option>
                        </select>
                    </div>
                    <table class="mt-3 min-w-full text-sm">
                        <tr class="border-b border-brand-200"><td class="py-1.5">Peravet Powder</td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 5) : '—'"></span> {{ __('gram') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">Neotrax Vet {{ __('syrup') }}</td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg * 0.8) : '—'"></span> {{ __('ml') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">Benazol Vet 600 mg</td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 70) : '—'"></span> {{ __('bolus') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">Peraclear 250 mg</td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 33) : '—'"></span> {{ __('bolus') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">Vermic 10 mg/ml {{ __('injection') }}</td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 50) : '—'"></span> {{ __('ml') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">Leva Vet 600 mg ({{ __('levamisole') }})</td><td class="py-1.5 text-end font-bold"><span x-text="band === null ? '—' : (band === -1 ? @js(__('Ask the vet')) : fraction(band))"></span> {{ __('bolus') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">Helmex</td><td class="py-1.5 text-end font-bold"><span x-text="p ? (p.helmex ? num(p.helmex) : '—') : '—'"></span> {{ __('tablet') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">LT Vet</td><td class="py-1.5 text-end font-bold"><span x-text="p ? (p.lt ? num(p.lt) : '—') : '—'"></span> {{ __('tablet') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">{{ __('Zinc') }} <span class="text-xs text-brand-800">({{ __('total, morning + evening') }})</span></td><td class="py-1.5 text-end font-bold" x-text="p ? syrup(p.zinc) : '—'"></td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">Amino Vit Plus {{ __('syrup') }} <span class="text-xs text-brand-800">({{ __('total, morning + evening') }})</span></td><td class="py-1.5 text-end font-bold" x-text="p ? syrup(p.amino) : '—'"></td></tr>
                        <tr><td class="py-1.5">{{ __('Liver tonic') }} <span class="text-xs text-brand-800">({{ __('total, every morning') }})</span></td><td class="py-1.5 text-end font-bold" x-text="p && p.liver ? (num(p.liver[0]) + ' {{ __('ml') }} (' + num(p.liver[1]) + ')') : '—'"></td></tr>
                    </table>
                    <p class="mt-2 text-xs text-brand-900">{{ __('A small calf may need less than one bolus. Ask the vet how to split it, or use the syrup or injection. Never guess the dose.') }}</p>
                    <p class="mt-2 text-xs text-brand-900">{{ __('These amounts depend on the age, not the weight. Start the syrups 3 days after the worm tablet. Liver tonic is only for the 6 month dose.') }}</p>
                </div>
                </div>
                <p class="mt-3 rounded-md border-s-4 border-amber-500 bg-amber-50 px-3 py-2 text-sm text-amber-900">{{ __('Deworm only a healthy calf: no fever, no diarrhoea, and it drinks milk well. Give the right amount with a syringe and ask the vet if you are not sure.') }}</p>
            <details class="mt-6 rounded-lg border-2 border-dashed border-gray-400 p-4 print:hidden">
                <summary class="cursor-pointer font-semibold text-lg text-gray-900">🗂️ {{ __('Another calf plan') }}</summary>
                <p class="mt-2 text-sm text-gray-600">{{ __('This is a different calf plan with other medicines. Follow one plan for a calf, do not mix them.') }}</p>
            <div class="mt-4 rounded-lg border border-gray-300 bg-gray-50 p-4"
                x-data="{
                    w: '',
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    bands: [[10, 20, 0.25], [21, 40, 0.5], [41, 75, 1], [76, 150, 2], [151, 225, 3], [226, 300, 4], [301, 375, 5], [376, 450, 6]],
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    f(v) { return this.num(String(Math.round(v * 10) / 10)); },
                    get kg() { const n = parseFloat(this.w); return n > 0 ? n : null; },
                    get band() {
                        if (!this.kg) return null;
                        const k = Math.round(this.kg);
                        const hit = this.bands.find(b => k >= b[0] && k <= b[1]);
                        return hit ? hit[2] : -1;
                    },
                    fraction(v) { return v === 0.25 ? '¼' : v === 0.5 ? '½' : this.num(v); },
                }">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Heifer calf plan (bokna bachur)') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('Give 2 doses in the first month after birth. After that give one dose every month up to 4 months, and change the medicine group every month.') }}</p>

                <svg viewBox="0 0 560 130" class="mt-4 w-full" role="img" aria-label="{{ __('Heifer calf plan (bokna bachur)') }}">
                    <rect x="30" y="34" width="120" height="34" fill="#fce7f3"/>
                    <text x="90" y="24" text-anchor="middle" font-size="10" font-weight="700" fill="#9d174d">{{ __('First month') }}</text>
                    <path d="M30 51 H510" stroke="#374151" stroke-width="2"/>
                    @foreach (range(0, 4) as $m)
                        <path d="M{{ 30 + $m * 120 }} 47 V55" stroke="#374151" stroke-width="1.5"/>
                        <text x="{{ 30 + $m * 120 }}" y="82" text-anchor="middle" font-size="11" fill="#374151">{{ Money::digits($m) }}</text>
                    @endforeach
                    <circle cx="{{ 30 + 7 / 30 * 120 }}" cy="51" r="9" fill="#db2777"/>
                    <text x="{{ 30 + 7 / 30 * 120 }}" y="55" text-anchor="middle" font-size="10" font-weight="700" fill="#fff">{{ Money::digits(1) }}</text>
                    <circle cx="{{ 30 + 27 / 30 * 120 }}" cy="51" r="9" fill="#db2777"/>
                    <text x="{{ 30 + 27 / 30 * 120 }}" y="55" text-anchor="middle" font-size="10" font-weight="700" fill="#fff">{{ Money::digits(2) }}</text>
                    @foreach ([[2, '#2563eb', __('Benzimidazole')], [3, '#047857', __('Ivermectin')], [4, '#7c3aed', __('Levamisole')]] as [$m, $col, $lab])
                        <circle cx="{{ 30 + $m * 120 }}" cy="51" r="9" fill="{{ $col }}"/>
                        <text x="{{ 30 + $m * 120 }}" y="55" text-anchor="middle" font-size="10" fill="#fff">💊</text>
                        <text x="{{ 30 + $m * 120 }}" y="30" text-anchor="middle" font-size="10" font-weight="700" fill="{{ $col }}">{{ $lab }}</text>
                    @endforeach
                    <text x="270" y="100" text-anchor="middle" font-size="11" fill="#6b7280">{{ __('Age in months') }}</text>
                    <text x="270" y="122" text-anchor="middle" font-size="10" fill="#9d174d">① {{ __('within 7 days') }}   ② {{ __('20 days after the first dose') }}</text>
                </svg>

                <p class="mt-4 text-sm font-semibold text-gray-800">{{ __('Month by month table') }}</p>
                <div class="mt-1 overflow-x-auto">
                    <table class="min-w-[960px] w-full text-sm border border-gray-200">
                        <thead class="bg-gray-50 text-gray-600"><tr>
                            <th class="px-3 py-2 text-center font-medium">{{ __('Month') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Worm medicine') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Dose') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('When') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Zinc') }}</th>
                            <th class="px-3 py-2 text-start font-medium">Amino Vit Plus {{ __('syrup') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Liver tonic') }}</th>
                        </tr></thead>
                        @foreach ([
                            [__('Age 5 to 7 days'), 'bg-pink-50', 'Peravet Powder', __('Piperazine'), __('1 gram per 5 kg'), __('Within 7 days of birth')],
                            [__('Age 5 to 7 days'), 'bg-pink-50', 'Neotrax Vet '.__('syrup'), __('Levamisole'), __('0.8 ml per 1 kg'), __('20 days after the first dose')],
                            [Money::digits(2), 'bg-blue-50', 'Benazol Vet 600 mg '.__('bolus'), __('Albendazole (benzimidazole group)'), __('1 bolus per 70 kg'), __('Once this month')],
                            [Money::digits(3), 'bg-green-50', 'Vermic 10 mg/ml '.__('injection'), __('Ivermectin (a different group)'), __('1 ml per 50 kg, under the skin'), __('Once this month')],
                            [Money::digits(4), 'bg-purple-50', 'Leva Vet 600 mg '.__('bolus').' '.__('or').' Neotrax Vet '.__('syrup'), __('Levamisole'), __('Bolus by weight band, or 0.8 ml per 1 kg'), __('Once this month')],
                        ] as $i => [$month, $bg, $med, $group, $dose, $when])
                            @php
                                $extra = [
                                    0 => [[__('250 ml in total'), __('10 ml morning + 10 ml evening')], [__('200 ml in total'), __('10 ml morning + 10 ml evening')], null],
                                    2 => [[__('500 ml in total'), __('15 ml morning + 15 ml evening')], [__('500 ml in total'), __('15 ml morning + 15 ml evening')], null],
                                ][$i - ($i === 1 ? 1 : 0) ] ?? null;
                            @endphp
                            <tr class="border-t border-gray-200 align-top {{ $bg }}">
                                @if ($i === 0)
                                    <td rowspan="2" class="px-3 py-2 text-center text-lg font-bold text-gray-900">{{ $month }}</td>
                                @elseif ($i > 1)
                                    <td class="px-3 py-2 text-center text-lg font-bold text-gray-900">{{ $month }}</td>
                                @endif
                                <td class="px-3 py-2 font-bold text-gray-900 whitespace-nowrap">{{ $med }}<span class="block text-xs font-normal text-gray-500">{{ $group }}</span></td>
                                <td class="px-3 py-2 font-medium text-gray-900">{{ $dose }}</td>
                                <td class="px-3 py-2 text-xs text-gray-600">{{ $when }}</td>
                                @if ($i === 0)
                                    @foreach (array_slice($extra, 0, 2) as $cell)
                                        <td rowspan="2" class="px-3 py-2 text-gray-700"><span class="font-medium text-gray-900">{{ $cell[0] }}</span><span class="block text-xs">{{ $cell[1] }}</span></td>
                                    @endforeach
                                @elseif ($i > 1)
                                    @foreach (array_slice($extra ?? [null, null], 0, 2) as $cell)
                                        <td class="px-3 py-2 text-gray-700">@if ($cell)<span class="font-medium text-gray-900">{{ $cell[0] }}</span><span class="block text-xs">{{ $cell[1] }}</span>@else<span class="font-medium text-gray-900">{{ __('Always give') }}</span><span class="block text-xs">{{ __('Start 3 days after the dose. Ask the vet for the amount.') }}</span>@endif</td>
                                    @endforeach
                                @endif
                                @if (in_array($i, [1, 4]))
                                    <td class="px-3 py-2 bg-purple-100 text-purple-900"><span class="font-bold">{{ __('Needed after levamisole') }}</span><span class="block text-xs">{{ __('Start 3 days after the dose. Ask the vet for the amount.') }}</span></td>
                                @else
                                    <td class="px-3 py-2 text-gray-700">—</td>
                                @endif
                            </tr>
                        @endforeach
                    </table>
                </div>
                <p class="mt-2 text-xs text-gray-500">{{ __('The group changes every month: benzimidazole, then ivermectin, then levamisole. After month 4 follow the adult cow plan below.') }}</p>
                <p class="mt-2 rounded-md border-s-4 border-green-600 bg-green-50 px-3 py-2 text-sm text-green-900">💧 {{ __('Zinc and Amino Vit Plus syrup must be given every time, after every worm dose.') }}</p>
                <p class="mt-2 rounded-md border-s-4 border-purple-500 bg-purple-50 px-3 py-2 text-sm text-purple-900">🌿 {{ __('Whenever levamisole is given (Neotrax Vet or Leva Vet), give liver tonic after it.') }}</p>

                <ol class="mt-4 space-y-3 text-sm">
                    <li class="flex gap-3 rounded-lg border border-pink-200 bg-pink-50 p-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-600 font-bold text-white">{{ Money::digits(1) }}</span>
                        <div><p class="font-bold text-pink-900">{{ __('Within 7 days of birth') }}: Peravet Powder</p>
                            <p class="text-pink-900">{{ __('Piperazine powder, 10 gm pack. Dose: 1 gram for every 5 kg body weight.') }}</p></div>
                    </li>
                    <li class="flex gap-3 rounded-lg border border-pink-200 bg-pink-50 p-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-600 font-bold text-white">{{ Money::digits(2) }}</span>
                        <div><p class="font-bold text-pink-900">{{ __('20 days later') }}: Neotrax Vet {{ __('syrup') }}</p>
                            <p class="text-pink-900">{{ __('Levamisole syrup (ACME). Dose: 0.8 ml for every 1 kg body weight (8 mg per kg, the same as the Leva Vet label). The syrup label says 15 ml for 10 to 20 kg. Measure with a syringe and ask the vet to confirm.') }}</p></div>
                    </li>
                    <li class="flex gap-3 rounded-lg border border-blue-200 bg-blue-50 p-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-600 font-bold text-white">{{ Money::digits(3) }}</span>
                        <div><p class="font-bold text-blue-900">{{ __('Month 2 to month 4: one dose every month') }}</p>
                            <p class="text-blue-900">{{ __('Follow the month table above. The group changes every month: month 2 benzimidazole (Benazol Vet), month 3 ivermectin (Vermic), month 4 levamisole (Leva Vet or Neotrax Vet).') }}</p></div>
                    </li>
                    <li class="flex gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-600 font-bold text-white">{{ Money::digits(4) }}</span>
                        <div><p class="font-bold text-gray-900">{{ __('If the calf cannot swallow the tablet') }}</p>
                            <p class="text-gray-700">{{ __('Give the Vermic ivermectin injection under the skin (subcutaneous), in the loose skin in front of or behind the shoulder. Dose: 1 ml for every 50 kg body weight.') }}</p></div>
                    </li>
                </ol>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-100">
                        <thead class="bg-gray-50 text-gray-600"><tr>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Medicine') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Group') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Dose') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Label notes') }}</th>
                        </tr></thead>
                        @foreach ([
                            ['Peravet Powder', 'Piperazine', __('1 gram per 5 kg'), __('Label: cattle 10 to 25 g per 100 kg.')],
                            ['Neotrax Vet syrup', 'Levamisole', __('0.8 ml per 1 kg'), __('Dose lowered to 8 mg per kg. Overdose is dangerous. Ask the vet for weak or sick calves.')],
                            ['Benazol Vet 600 mg bolus', __('Albendazole (benzimidazole group)'), __('1 bolus per 70 kg'), __('Milk 3 to 5 days, meat 8 to 14 days. In pregnancy only after the first month.')],
                            ['Peraclear 250 mg bolus', __('Fenbendazole (benzimidazole group)'), __('1 bolus per 33 kg'), __('Can replace Benazol Vet in month 2 (same group), not both. Milk 3 days, meat 14 days.')],
                            ['Vermic 10 mg/ml injection', __('Ivermectin (a different group)'), __('1 ml per 50 kg, under the skin'), __('Not for breeding-age female dairy cattle (milk withdrawal not set). Not within 35 days of slaughter.')],
                        ] as [$med, $group, $dose, $note])
                            <tr><td class="px-3 py-2 font-bold text-gray-900 whitespace-nowrap">{{ $med }}</td><td class="px-3 py-2 text-gray-700">{{ $group }}</td><td class="px-3 py-2 font-medium text-gray-900">{{ $dose }}</td><td class="px-3 py-2 text-xs text-gray-600">{{ $note }}</td></tr>
                        @endforeach
                    </table>
                </div>
                <p class="mt-3 rounded-md border-s-4 border-amber-500 bg-amber-50 px-3 py-2 text-sm text-amber-900">
                    {{ __('Albendazole and fenbendazole belong to the same group (benzimidazole). Peraclear can replace Benazol Vet in month 2, but never give both one after the other. Months 3 and 4 move to ivermectin and then levamisole.') }}
                </p>

            </div>
            </details>
            </div>

            <div id="adult-plan" class="scroll-mt-4 rounded-lg bg-white p-6 shadow-sm transition">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Adult cow plan') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('This is the step by step schedule for the adult cow. Count the days from the day the worm tablet is given.') }}</p>

                <svg viewBox="0 0 560 130" class="mt-4 w-full" role="img" aria-label="{{ __('Adult cow plan') }}">
                    <path d="M30 60 H530" stroke="#374151" stroke-width="2"/>
                    @foreach (range(9, 21, 3) as $i => $m)
                        <path d="M{{ 30 + $i * 125 }} 56 V64" stroke="#374151" stroke-width="1.5"/>
                        <circle cx="{{ 30 + $i * 125 }}" cy="60" r="11" fill="#db2777"/>
                        <text x="{{ 30 + $i * 125 }}" y="64" text-anchor="middle" font-size="10" fill="#fff">💊</text>
                        <text x="{{ 30 + $i * 125 }}" y="38" text-anchor="{{ $i === 0 ? 'start' : ($i === 4 ? 'end' : 'middle') }}" font-size="10" font-weight="700" fill="#db2777">{{ $i === 0 ? __('Adult cow plan') : __('Repeat the dose') }}</text>
                        <text x="{{ 30 + $i * 125 }}" y="86" text-anchor="middle" font-size="11" fill="#374151">{{ Money::digits($m) }}</text>
                    @endforeach
                    @foreach ([0, 1, 2, 3] as $i)
                        <text x="{{ 92 + $i * 125 }}" y="50" text-anchor="middle" font-size="9" fill="#6b7280">{{ __('3 months') }}</text>
                    @endforeach
                    <text x="280" y="108" text-anchor="middle" font-size="11" fill="#6b7280">{{ __('Age in months') }}</text>
                    <text x="280" y="124" text-anchor="middle" font-size="10" fill="#b45309">{{ __('Every dose: LT Vet, then zinc and liver tonic (day 3), Nitronex (day 10), A-Mectin Plus (day 15).') }}</text>
                </svg>

                <h3 class="mt-4 font-bold text-gray-900">🐄 {{ __('Adult cow') }}</h3>
                <ol class="mt-2 space-y-3 text-sm">
                    @foreach ([
                        [0, __('Day 0'), 'LT Vet ' . __('tablet'), __('1 tablet for every 40 to 70 kg body weight. The tablet clears the worms in the stomach and gut.'), 'border-pink-200 bg-pink-50 text-pink-900', 'bg-pink-600'],
                        [1, __('From day 3'), __('Liver tonic and zinc'), __('Liver tonic: 500 ml in total, 30 to 50 ml every morning. Zinc: 1 litre in total, 50 ml in the morning and 50 ml in the evening.'), 'border-brand-200 bg-brand-50 text-brand-900', 'bg-brand-600'],
                        [2, __('Day 10'), 'Nitronex ' . __('injection'), __('1.5 ml for every 50 kg, under the skin. For liver fluke only: give it if the cow has liver fluke, otherwise it is not needed.'), 'border-blue-200 bg-blue-50 text-blue-900', 'bg-blue-600'],
                        [3, __('Day 15'), 'A-Mectin Plus ' . __('injection'), __('1 ml for every 50 kg, under the skin. Works on inside worms, roundworms of the stomach and gut, lungworms, some blood-sucking worms, lice, mange mites and some flies and other skin parasites.'), 'border-green-200 bg-green-50 text-green-900', 'bg-green-700'],
                    ] as [$i, $day, $title, $text, $box, $dot])
                        <li class="flex gap-3 rounded-lg border p-3 {{ $box }}">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full font-bold text-white {{ $dot }}">{{ Money::digits($i + 1) }}</span>
                            <div><p class="font-bold">{{ $day }}: {{ $title }}</p><p>{{ $text }}</p></div>
                        </li>
                    @endforeach
                </ol>
                <p class="mt-4 rounded-md border-s-4 border-red-600 bg-red-50 px-3 py-2 text-sm font-semibold text-red-900">🚨 {{ __('After a cow is bred (AI or bull), do not give a dewormer in the first 3 months of pregnancy and after 7 months of pregnancy.') }}</p>

                <div class="mt-4 rounded-lg border border-gray-200 p-4 text-sm">
                    <p class="font-bold text-gray-900">✅ {{ __('What each medicine does') }}</p>
                    <ul class="mt-2 space-y-3 text-gray-700">
                        <li><span class="font-bold text-pink-900">💊 LT Vet {{ __('tablet') }}:</span> {{ __('Clears the worms in the stomach and gut.') }}</li>
                        <li><span class="font-bold text-blue-900">💉 Nitronex {{ __('injection') }}:</span> {{ __('Treats liver fluke. Give it only if the cow has liver fluke, otherwise it is not needed.') }}</li>
                        <li><span class="font-bold text-green-900">💉 A-Mectin Plus {{ __('injection') }}:</span> {{ __('Works on:') }}
                            <ul class="mt-1 list-disc ps-5 space-y-0.5">
                                @foreach ([__('Inside worms'), __('Roundworms of the stomach and gut'), __('Lungworms'), __('Some blood-sucking worms'), __('Lice'), __('Mange mites'), __('Some flies and other skin parasites')] as $target)
                                    <li>{{ $target }}</li>
                                @endforeach
                            </ul>
                        </li>
                    </ul>
                </div>

                <div class="mt-3 rounded-lg border border-blue-200 bg-blue-50 p-3 text-sm text-blue-900">
                    <p class="font-bold">🔍 {{ __('How to know if a cow has liver fluke (for the Nitronex injection)') }}</p>
                    <ul class="mt-1 list-disc ps-5 space-y-1">
                        <li>{{ __('The hair from the back up to the head stands up, and the cow looks as if it is cold or shivering.') }}</li>
                        <li>{{ __('Also look for weakness, pale eyes and gums, swelling under the jaw (bottle jaw) and less milk.') }}</li>
                        <li>{{ __('If you are not sure, ask the vet. A dung test can confirm liver fluke.') }}</li>
                    </ul>
                </div>
                <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('Repeat the full deworming every 3 months.') }}</li>
                    <li class="font-medium text-amber-900">{{ __('When you deworm a cow 15 days after calving, give the tablet only. Do not give the injections.') }}</li>
                    <li>{{ __('Before every dose, check the animal is healthy, as written at the top of this page.') }}</li>
                </ul>

                <div class="mt-5 rounded-lg border-2 border-brand-300 bg-brand-50 p-4 print:hidden"
                    x-data="{
                        w: '',
                        bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                        num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                        f(v) { return this.num(String(Math.round(v * 10) / 10)); },
                        get kg() { const n = parseFloat(this.w); return n > 0 ? n : null; },
                    }">
                    <h3 class="font-bold text-brand-900">🧮 {{ __('Dose calculator for the adult cow') }}</h3>
                    <div class="mt-2 flex flex-wrap items-center gap-3 text-sm">
                        <label for="class_adult_w" class="text-brand-900">{{ __('Weight of the cow (kg)') }}</label>
                        <input id="class_adult_w" type="number" min="0" step="1" x-model="w" class="w-32 rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 350">
                        <a href="{{ route('docs.cow-weight') }}" class="text-brand-800 underline">{{ __('How to find a cow\'s weight with a tape') }}</a>
                    </div>
                    <table class="mt-3 min-w-full text-sm">
                        <tr class="border-b border-brand-200"><td class="py-1.5">{{ __('Day 0') }} · LT Vet <span class="text-xs text-brand-800">({{ __('1 tablet per 40 to 70 kg') }})</span></td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 70) + ' – ' + f(kg / 40) : '—'"></span> {{ __('tablet') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">{{ __('From day 3') }} · {{ __('Zinc') }} <span class="text-xs text-brand-800">({{ __('total, morning + evening') }})</span></td><td class="py-1.5 text-end font-bold">{{ Money::digits(1) }} {{ __('litre') }} ({{ Money::digits(50) }} + {{ Money::digits(50) }} {{ __('ml') }})</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">{{ __('From day 3') }} · {{ __('Liver tonic') }} <span class="text-xs text-brand-800">({{ __('total, every morning') }})</span></td><td class="py-1.5 text-end font-bold">{{ Money::digits(500) }} {{ __('ml') }} ({{ Money::digits(30) }}/{{ Money::digits(50) }})</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">{{ __('Day 10') }} · Nitronex <span class="text-xs text-brand-800">({{ __('only for liver fluke') }})</span></td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 50 * 1.5) : '—'"></span> {{ __('ml') }}</td></tr>
                        <tr><td class="py-1.5">{{ __('Day 15') }} · A-Mectin Plus</td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 50) : '—'"></span> {{ __('ml') }}</td></tr>
                    </table>
                    <p class="mt-2 text-xs text-brand-900">{{ __('The tablet count is a range because the page gives 1 tablet for every 40 to 70 kg. Ask the vet which number to give. Both injections go under the skin. After calving, 15 days later, give the tablet only.') }}</p>
                </div>

            <details class="mt-6 rounded-lg border-2 border-dashed border-gray-400 p-4 print:hidden">
                <summary class="cursor-pointer font-semibold text-lg text-gray-900">🗂️ {{ __('Another adult cow plan') }} (A, B, C)</summary>
                <p class="mt-2 text-sm text-gray-600">{{ __('This is a different plan with other medicines. Follow one plan for a cow, do not mix them.') }}</p>
            <div class="mt-4 rounded-lg border border-gray-300 bg-gray-50 p-4"
                x-data="{
                    w: '',
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    bands: [[10, 20, 0.25], [21, 40, 0.5], [41, 75, 1], [76, 150, 2], [151, 225, 3], [226, 300, 4], [301, 375, 5], [376, 450, 6]],
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    f(v) { return this.num(String(Math.round(v * 10) / 10)); },
                    get kg() { const n = parseFloat(this.w); return n > 0 ? n : null; },
                    get band() {
                        if (!this.kg) return null;
                        const k = Math.round(this.kg);
                        const hit = this.bands.find(b => k >= b[0] && k <= b[1]);
                        return hit ? hit[2] : -1;
                    },
                    fraction(v) { return v === 0.25 ? '¼' : v === 0.5 ? '½' : this.num(v); },
                    get renadex() {
                        if (!this.kg) return null;
                        const k = Math.round(this.kg);
                        if (k >= 41 && k <= 75) return 1;
                        if (k >= 76 && k <= 150) return 2;
                        return -1;
                    },
                }">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Adult cow plan') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('This plan uses only medicines that are safe in pregnancy: by the label (Trilev-Vet, Peraclear, A-Mectin Plus Vet) or by your farm note (LT-Vet, Renadex Vet, Double Dex Vet, Vermic Plus). So every cow (open, bred, pregnant or milking) gets the same plan. Give one dose every 4 months in the order A, B, C and then A again, so the medicine changes each time.') }}</p>

                <svg viewBox="0 0 560 120" class="mt-4 w-full" role="img" aria-label="{{ __('Adult cow plan') }}">
                    <path d="M30 50 H530" stroke="#374151" stroke-width="2"/>
                    @foreach ([[0, 'A', '#db2777'], [4, 'B', '#2563eb'], [8, 'C', '#047857'], [12, 'A', '#db2777']] as [$m, $letter, $col])
                        <circle cx="{{ 30 + $m * 41.6 }}" cy="50" r="13" fill="{{ $col }}"/>
                        <text x="{{ 30 + $m * 41.6 }}" y="55" text-anchor="middle" font-size="13" font-weight="700" fill="#fff">{{ $letter }}</text>
                        <text x="{{ 30 + $m * 41.6 }}" y="84" text-anchor="middle" font-size="11" fill="#374151">{{ Money::digits($m) }}</text>
                    @endforeach
                    @foreach ([2, 6, 10] as $m)
                        <text x="{{ 30 + $m * 41.6 }}" y="40" text-anchor="middle" font-size="10" fill="#6b7280">{{ __('4 months') }}</text>
                    @endforeach
                    <text x="280" y="108" text-anchor="middle" font-size="11" fill="#6b7280">{{ __('Months from the last dose') }}</text>
                </svg>

                <ol class="mt-3 space-y-3 text-sm">
                    <li class="flex gap-3 rounded-lg border border-pink-200 bg-pink-50 p-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-600 font-bold text-white">A</span>
                        <div><p class="font-bold text-pink-900">Trilev-Vet, LT-Vet, Renadex Vet, Double Dex Vet ({{ __('triclabendazole 900 mg + levamisole 600 mg') }})</p>
                            <p class="text-pink-900">{{ __('Kills liver fluke, roundworms and lungworm. Use any one of the four in round A. The Trilev-Vet label says it is safe in pregnancy and lactation. For LT-Vet, Renadex Vet and Double Dex Vet it is your farm note, because the pages we read do not say it. Dose for Trilev-Vet and LT-Vet: 1 bolus for every 75 kg body weight. The calculator below gives the count from the label bands. Salivation is common. Overdose is dangerous.') }}</p>
                            <p class="mt-1 font-medium text-pink-900">⚠️ {{ __('Farm advice: it is better not to give it in the first 3 months and the last 3 months of pregnancy.') }}</p></div>
                    </li>
                    <li class="flex gap-3 rounded-lg border border-blue-200 bg-blue-50 p-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-600 font-bold text-white">B</span>
                        <div><p class="font-bold text-blue-900">Peraclear ({{ __('fenbendazole') }})</p>
                            <p class="text-blue-900">{{ __('Kills roundworms, lungworm and tapeworm. Label: may be used in pregnancy and lactation, the vet weighs risk and need. Hold the milk 3 days and the meat 14 days. The 250 mg bolus is 1 per 33 kg, which is many boluses for a big cow. The Peraclear liquid label says 1 ml per 25 kg for cattle. Ask the vet which pack to use.') }}</p></div>
                    </li>
                    <li class="flex gap-3 rounded-lg border border-green-200 bg-green-50 p-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-green-700 font-bold text-white">C</span>
                        <div><p class="font-bold text-green-900">{{ __('Injection') }}: A-Mectin Plus Vet, Vermic Plus ({{ __('ivermectin 10 mg + clorsulon 100 mg per ml') }})</p>
                            <p class="text-green-900">{{ __('Kills roundworms, lungworm, adult liver fluke, lice and mites. Dose: 1 ml for every 50 kg body weight, under the skin only (in front of or behind the shoulder), as a single dose. The A-Mectin Plus Vet leaflet says that at the recommended level it had no effect on breeding performance. Meat must not be eaten for 28 days.') }}</p>
                            <p class="mt-1 font-medium text-red-800">⚠️ {{ __('The leaflet says it is better to avoid it in animals producing milk for human consumption (milk time not known). Ask the vet before using it on a milking cow.') }}</p></div>
                    </li>
                </ol>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-[760px] w-full text-sm divide-y divide-gray-100">
                        <thead class="bg-gray-50 text-gray-600"><tr>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Medicine') }}</th>
                            <th class="px-3 py-2 text-start font-medium">{{ __('Dose') }}</th>
                            <th class="px-3 py-2 text-start font-medium">🤰 {{ __('Pregnancy (label)') }}</th>
                            <th class="px-3 py-2 text-start font-medium">🥛 {{ __('Milk and meat') }}</th>
                        </tr></thead>
                        @foreach ([
                            ['Trilev-Vet bolus (Square)', __('1 bolus per 75 kg'), true, __('Safe in pregnancy and lactation. No effect on the unborn calf at the recommended dose.'), __('Milk 10 days, meat 28 days')],
                            ['LT-Vet bolus (ACME)', __('1 bolus per 75 kg'), false, __('Farm note: safe in pregnancy. The page we read does not say so.'), __('Not on the page. Read the leaflet.')],
                            ['Renadex Vet tablet (Renata)', __('41 to 75 kg: 1 tablet. 76 to 150 kg: 2 tablets.'), false, __('Farm note: safe in pregnancy. The insert does not say so.'), __('Not stated. Read the pack.')],
                            ['Double Dex Vet', __('Not checked. Read the pack for the dose.'), false, __('Farm note: safe in pregnancy. No product page found.'), __('Not checked. Read the pack.')],
                        ] as [$medName, $doseText, $checked, $pregText, $milkText])
                            <tr>
                                <td class="px-3 py-2 align-top"><span class="me-1 inline-block rounded bg-pink-600 px-1.5 text-xs font-bold text-white">A</span><span class="font-bold text-gray-900">{{ $medName }}</span><span class="block text-xs text-gray-500">{{ __('Triclabendazole 900 mg + levamisole 600 mg') }}</span></td>
                                <td class="px-3 py-2 align-top font-medium text-gray-900">{{ $doseText }}</td>
                                <td class="px-3 py-2 align-top {{ $checked ? 'bg-green-50 text-green-900' : 'bg-lime-50 text-lime-900' }}">🟢 {{ $pregText }}</td>
                                <td class="px-3 py-2 align-top text-gray-800">{{ $milkText }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="px-3 py-2 align-top"><span class="me-1 inline-block rounded bg-blue-600 px-1.5 text-xs font-bold text-white">B</span><span class="font-bold text-gray-900">Peraclear 250 mg bolus</span><span class="block text-xs text-gray-500">{{ __('Fenbendazole 250 mg') }}</span></td>
                            <td class="px-3 py-2 align-top font-medium text-gray-900">{{ __('1 bolus per 33 kg (7.5 mg per kg)') }}</td>
                            <td class="px-3 py-2 align-top bg-green-50 text-green-900">🟢 {{ __('May be used in pregnancy and lactation. The vet weighs risk and need.') }}</td>
                            <td class="px-3 py-2 align-top text-gray-800">{{ __('Milk 3 days, meat 14 days') }}</td>
                        </tr>
                        @foreach ([
                            ['A-Mectin Plus Vet SC injection (ACME)', __('Ivermectin 10 mg + clorsulon 100 mg per ml'), __('1 ml per 50 kg, under the skin'), true, __('Leaflet: no effect on breeding performance at the recommended level.'), __('Meat 28 days. Milk time not known. Better to avoid in milk-producing animals.')],
                            ['Vermic Plus SC injection (Techno Drugs)', __('Clorsulon 500 mg + ivermectin 50 mg per 5 ml'), __('1 ml per 50 kg, under the skin (farm dose)'), false, __('Farm note: safe in pregnancy. No product page found. Same ingredients and strength as A-Mectin Plus Vet.'), __('Not stated. Treat it like A-Mectin Plus Vet.')],
                        ] as [$medName, $contains, $doseText, $checked, $pregText, $milkText])
                            <tr>
                                <td class="px-3 py-2 align-top"><span class="me-1 inline-block rounded bg-green-700 px-1.5 text-xs font-bold text-white">C</span><span class="font-bold text-gray-900">{{ $medName }}</span><span class="block text-xs text-gray-500">{{ $contains }}</span></td>
                                <td class="px-3 py-2 align-top font-medium text-gray-900">{{ $doseText }}</td>
                                <td class="px-3 py-2 align-top {{ $checked ? 'bg-green-50 text-green-900' : 'bg-lime-50 text-lime-900' }}">🟢 {{ $pregText }}</td>
                                <td class="px-3 py-2 align-top bg-red-50 text-red-900">🔴 {{ $milkText }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                <p class="mt-3 text-xs text-gray-500">{{ __('The Trilev-Vet label says the safety margin of levamisole is only about 3 times the dose, so use the real body weight and never a guess. Renadex Vet only gives a dose up to 150 kg, and Double Dex Vet has no checked dose, so read their packs.') }}</p>

                <div class="mt-5 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                    <p class="font-bold">📝 {{ __('Note for pregnant cows') }}</p>
                    <p class="mt-1">{{ __('It is better not to give these dewormers (boluses or injection) in the first 3 months and the last 3 months of pregnancy. This is farm advice, it is not written on the pages we read.') }}</p>
                </div>

                <details class="mt-4 rounded-lg border border-gray-200 p-4 text-sm">
                    <summary class="cursor-pointer font-bold text-gray-900">{{ __('Not in this plan, and why') }}</summary>
                    <table class="mt-3 min-w-full text-xs">
                        @foreach ([
                            ['Levanid Vet', __('Label: not in the first 3 months of pregnancy. The page says nothing about later months. Farm note: loose motion is possible.')],
                            ['Tremacid', __('Product page not found and the dose is not checked.')],
                            ['Benazol Vet (albendazole)', __('Label: only after the first month of pregnancy.')],
                            ['Vermic 10 mg/ml (ivermectin injection)', __('Safe in pregnancy, but the label says not for breeding-age female dairy cattle (no milk time set).')],
                            ['Leva Vet (levamisole)', __('The page says nothing about pregnancy, and the margin of safety is small.')],
                            ['Endex', __('Product page not found, and it is not in your safe list.')],
                        ] as [$med, $why])
                            <tr class="border-t border-gray-100"><td class="py-1.5 pe-3 font-bold text-gray-900 whitespace-nowrap align-top">{{ $med }}</td><td class="py-1.5 text-gray-600">{{ $why }}</td></tr>
                        @endforeach
                    </table>
                </details>

                <div class="mt-5 rounded-lg border-2 border-brand-300 bg-brand-50 p-4 print:hidden">
                    <h3 class="font-bold text-brand-900">🧮 {{ __('Dose calculator for the adult cow') }}</h3>
                    <div class="mt-2 flex flex-wrap items-center gap-3 text-sm">
                        <label for="old_adult_w" class="text-brand-900">{{ __('Weight of the cow (kg)') }}</label>
                        <input id="old_adult_w" type="number" min="0" step="1" x-model="w" class="w-32 rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 350">
                        <a href="{{ route('docs.cow-weight') }}" class="text-brand-800 underline">{{ __('How to find a cow\'s weight with a tape') }}</a>
                    </div>
                    <table class="mt-3 min-w-full text-sm">
                        <tr class="border-b border-brand-200"><td class="py-1.5">A · Renadex Vet ({{ __('tablet') }})</td><td class="py-1.5 text-end font-bold"><span x-text="renadex === null ? '—' : (renadex === -1 ? @js(__('Ask the vet')) : num(renadex))"></span> {{ __('tablet') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">A · Trilev-Vet / LT-Vet ({{ __('1 per 75 kg') }})</td><td class="py-1.5 text-end font-bold"><span x-text="band === null ? '—' : (band === -1 ? @js(__('Ask the vet')) : fraction(band))"></span> {{ __('bolus') }}</td></tr>
                        <tr class="border-b border-brand-200"><td class="py-1.5">B · Peraclear 250 mg</td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 33) : '—'"></span> {{ __('bolus') }}</td></tr>
                        <tr><td class="py-1.5">C · A-Mectin Plus Vet / Vermic Plus</td><td class="py-1.5 text-end font-bold"><span x-text="kg ? f(kg / 50) : '—'"></span> {{ __('ml') }}</td></tr>
                    </table>
                    <p class="mt-2 text-xs text-brand-900">{{ __('The Trilev-Vet and LT-Vet bands stop at 450 kg, so ask the vet for a heavier cow. Renadex Vet only has a dose for 41 to 150 kg on its page, so a heavier cow shows Ask the vet. Double Dex Vet is not checked, so read its pack. For a big cow the number of Peraclear boluses is large, so ask the vet about the liquid.') }}</p>
                </div>
            </div>
            </details>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('How to give the dewormer: on an empty stomach') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('The dewormer should be given when the cow has an empty stomach.') }}</p>

                <ol class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4 text-sm">
                    @foreach ([
                        ['🌅', __('Before'), __('First make sure the cow is healthy enough: no fever, no diarrhoea. Do not feed the cow first. Give the dewormer on an empty stomach, for example in the morning before feeding.')],
                        ['💊', __('Give'), __('Give the right dose for the real weight. Be calm and gentle, do not pull the head up high or force it.')],
                        ['💧', __('1 hour after the dose'), __('After giving the medicine, do not give any other feed for 1 hour. Only water is needed. You can mix sugar or molasses (chitagur) in the water.')],
                        ['🌾', __('After'), __('After that give the normal feed again, and watch if the cow eats well.')],
                    ] as $i => [$icon, $title, $text])
                        <li class="rounded-lg border border-gray-200 p-4">
                            <span class="text-2xl">{{ $icon }}</span>
                            <p class="mt-2 font-bold text-gray-900">{{ Money::digits($i + 1) }}. {{ $title }}</p>
                            <p class="mt-1 text-gray-700">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>

                <p class="mt-4 rounded-md border-s-4 border-brand-500 bg-brand-50 px-3 py-2 text-sm text-brand-900">
                    🍯 {{ __('The Levanid Vet and LT-Vet pages say the bolus can be given with water, mixed with feed such as molasses, or wrapped in a banana leaf. So sugar or molasses (chitagur) in the water fits the labels.') }}
                </p>
                <p class="mt-2 text-xs text-gray-500">{{ __('Give plenty of clean drinking water after the dose, as Levanid Vet advises.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('After deworming: if the cow eats less') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('After a dewormer some cows eat less for a day or so. This is what we do on the farm.') }}</p>

                <div class="mt-4 rounded-xl border-2 border-brand-600 bg-brand-50 p-5 text-sm text-brand-900 shadow-sm">
                    <span class="inline-block rounded-full bg-brand-600 px-3 py-0.5 text-xs font-bold text-white">{{ __('Recommended') }}</span>
                    <p class="mt-2 text-base font-bold">🌿 {{ __('Two days after deworming: liver tonic and zinc') }}</p>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-lg bg-white p-3"><p class="text-xl">🌅</p><p class="font-bold">{{ __('Morning: liver tonic') }}</p><p>Hepatolin</p></div>
                        <div class="rounded-lg bg-white p-3"><p class="text-xl">🌇</p><p class="font-bold">{{ __('Evening: zinc') }}</p><p>Xinc Care</p></div>
                    </div>
                    <ul class="mt-3 list-disc ps-5 space-y-1">
                        <li>{{ __('Two days after the dewormer, start the liver tonic (Hepatolin) in the morning and zinc (Xinc Care) in the evening.') }}</li>
                        <li>{{ __('Straight into the mouth is best. If the cow will not take it, mix it into the concentrate feed.') }}</li>
                    </ul>
                    <a href="{{ route('docs.cow-liver-zinc') }}" class="mt-3 inline-block font-semibold text-brand-800 underline print:hidden">{{ __('See the amount for a small and a big cow') }} ↗</a>
                </div>

                <div class="mt-6 rounded-lg border border-dashed border-gray-300 p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-gray-500">{{ __('Optional') }}</p>
                    <p class="mt-1 text-sm text-gray-600">{{ __('If you do not want to use the liver tonic and zinc, or the cow still eats less, you can use these two products in drinking water instead.') }}</p>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div class="rounded-lg border border-gray-200 p-4">
                        <p class="text-2xl">🥣</p>
                        <h3 class="mt-1 font-bold text-gray-900">Digestive P ({{ __('powder') }})</h3>
                        <p class="text-xs text-gray-500">Gentry Pharmaceuticals Ltd · 100 g, 500 g, 1000 g</p>
                        <p class="mt-2 text-sm text-gray-700">{{ __('An appetizer for livestock and poultry. Each gram has sodium propionate 500 mg, calcium propionate 300 mg, salt 170 mg, gentian 25 mg and small amounts of copper, cobalt, iron, manganese, zinc and molybdenum.') }}</p>
                        <p class="mt-2 text-sm text-gray-700"><span class="font-medium">{{ __('Label says it is for') }}:</span> {{ __('indigestion, gastritis, bloat, stomachache and loss of appetite.') }}</p>
                        <a href="https://gentrypharma.com/product/digestive-p-powder/" target="_blank" rel="noopener" class="mt-2 inline-block text-sm text-brand-700 hover:underline print:hidden">🔗 {{ __('Product page') }} ↗</a>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4">
                        <p class="text-2xl">🧫</p>
                        <h3 class="mt-1 font-bold text-gray-900">Biogut Vet</h3>
                        <p class="mt-2 text-sm text-gray-700">{{ __('Used on the farm together with Digestive P. We could not find a veterinary page for Biogut Vet. The human Biogut capsule is a probiotic yeast (Saccharomyces boulardii) from Drug International. Read the Biogut Vet pack to see what it contains and how much to use.') }}</p>
                    </div>
                </div>

                <ol class="mt-4 space-y-2 text-sm text-gray-700">
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ Money::digits(1) }}</span><span>{{ __('Mix Biogut Vet and Digestive P in clean drinking water.') }}</span></li>
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ Money::digits(2) }}</span><span>{{ __('Give it to the cow as a drink. Use the amount written on the packs or told by the vet.') }}</span></li>
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ Money::digits(3) }}</span><span>{{ __('Keep clean water and fresh green fodder in front of the cow, and let it rest.') }}</span></li>
                </ol>

                <p class="mt-3 text-xs text-gray-500">{{ __('The Digestive P page gives no dose for cattle, and neither page says the two can be mixed in the same water. If you are not sure, ask the maker or the vet.') }}</p>

                </div>

                <div class="mt-4 rounded-lg border-2 border-red-300 bg-red-50 p-4 text-sm text-red-900">
                    <p class="font-bold">⚠️ {{ __('Call the vet if') }}</p>
                    <ul class="mt-1 list-disc ps-5 space-y-1">
                        <li>{{ __('The cow does not eat or chew the cud for more than 1 to 2 days.') }}</li>
                        <li>{{ __('There is a lot of saliva or froth, muscle tremor, or the cow cannot stand. This can be a sign of overdose, especially with levamisole.') }}</li>
                        <li>{{ __('The belly is swollen (bloat), or there is severe or bloody diarrhoea.') }}</li>
                        <li>{{ __('The cow is very weak, or a calf stops drinking milk.') }}</li>
                    </ul>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('When to give the dewormer') }}</h2>

                <table class="mt-4 min-w-full text-sm divide-y divide-gray-100">
                    <thead class="bg-gray-50 text-gray-600"><tr><th class="px-3 py-2 text-start font-medium">{{ __('Group') }}</th><th class="px-3 py-2 text-start font-medium">{{ __('How often') }}</th></tr></thead>
                    @foreach ($groups as [$group, $rule])
                        <tr><td class="px-3 py-2 font-medium text-gray-900 align-top whitespace-nowrap">{{ $group }}</td><td class="px-3 py-2 text-gray-700">{{ $rule }}</td></tr>
                    @endforeach
                </table>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Common medicines') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('The medicine is named by its active ingredient. Ask the shop or vet for the product with that ingredient.') }}</p>
                <h3 class="mt-4 font-bold text-gray-900">📦 {{ __('Medicines used in the plans above') }}</h3>
                <div class="mt-2 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['helmex-vet', 'Helmex Vet', __('Worm tablet'), __('Albendazole USP. For the calf at 5 to 7 days and at 3 months.')],
                        ['lt-vet', 'LT-Vet', __('Worm tablet'), __('Levamisole and triclabendazole bolus. For the calf at 6 months and the adult cow.')],
                        ['nitronex-vet', 'Nitronex Vet', __('Injection'), __('Nitroxynil BP injection, 30 ml. For liver fluke only.')],
                        ['a-mectin-plus-vet', 'A-Mectin Plus Vet', __('Injection'), __('Ivermectin and clorsulon, 30 ml. Under the skin.')],
                        ['soluzinc-vet', 'Soluzinc Vet', __('Zinc'), __('Zinc solution, 3 litre pack.')],
                        ['xinc-b-vet', 'Xinc B Vet', __('Zinc'), __('Zinc and vitamin B complex oral solution, 500 ml.')],
                        ['aminovit-plus-vet', 'Aminovit Plus Vet', __('Syrup'), __('Nutritional supplement.')],
                        ['restoliv-vet', 'Restoliv Vet', __('Liver tonic'), __('Liver solution, 1 litre.')],
                        ['liver-on', 'Liver On', __('Liver tonic'), __('Liver syrup.')],
                    ] as [$file, $name, $kind, $about])
                        <div class="overflow-hidden rounded-lg border border-gray-200 break-inside-avoid">
                            <div class="flex h-44 items-center justify-center bg-white"><img src="{{ asset('images/docs/deworming/'.$file.'.jpg') }}" data-zoom alt="{{ $name }}" class="max-h-44 w-full object-contain" loading="lazy"></div>
                            <div class="border-t border-gray-100 p-3">
                                <p class="font-bold text-gray-900">{{ $name }} <span class="ms-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-600">{{ $kind }}</span></p>
                                <p class="mt-1 text-sm text-gray-700">{{ $about }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-gray-500">{{ __('Brands may look different in your shop. Always match the name and the ingredient on the pack.') }}</p>

                <div class="mt-4 rounded-lg border-2 border-pink-300 bg-pink-50 p-4">
                    <h3 class="font-bold text-pink-900">🤰 {{ __('Pregnant cows and cows being bred') }}</h3>
                    <div class="mt-3 grid gap-3 sm:grid-cols-3 text-sm">
                        @foreach (['avoid', 'ask', 'ok'] as $level)
                            <div class="rounded-md border p-3 {{ $pregLevels[$level][2] }}">
                                <p class="font-bold">{{ $pregLevels[$level][0] }} {{ $pregLevels[$level][1] }}</p>
                                <p class="mt-1">{{ collect($medicines)->filter(fn ($m) => $m['preg'][0] === $level)->pluck('name')->implode(', ') }}</p>
                            </div>
                        @endforeach
                    </div>
                    <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-pink-900">
                        <li>{{ __('If you are not sure whether a cow is pregnant, treat her as pregnant. Get her checked by a vet or an AI worker first.') }}</li>
                        <li>{{ __('A cow that was just bred (AI or bull) may already be pregnant. Do not give albendazole in the first 45 days.') }}</li>
                        <li>{{ __('Brands and labels differ. Read the label and ask the vet before giving any medicine to a pregnant cow.') }}</li>
                    </ul>
                </div>

                <div class="mt-4 grid items-start gap-4 sm:grid-cols-2">
                    @foreach ($medicines as $m)
                        <div class="overflow-hidden rounded-lg border border-gray-200 break-inside-avoid">
                            @if (isset($m['photo']))
                                <div class="bg-gray-50">
                                    <img src="{{ asset($m['photo']) }}" data-zoom alt="{{ $m['caption'] }}" class="h-48 w-full object-cover" loading="lazy">
                                    <p class="px-3 py-1 text-xs text-gray-500">{{ $m['caption'] }} · <a href="{{ $m['credit'] }}" target="_blank" rel="noopener" class="underline">Wikimedia Commons</a></p>
                                </div>
                            @else
                                <div class="flex h-44 items-center justify-center gap-5 bg-gray-50 text-black">
                                    <svg viewBox="0 0 120 120" class="h-28 w-28" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" role="img" aria-label="{{ $m['name'] }}">
                                        <rect x="38" y="14" width="30" height="12" rx="3"/>
                                        <path d="M42 26 V36 C42 40 34 42 34 52 V100 C34 106 38 108 44 108 H62 C68 108 72 106 72 100 V52 C72 42 64 40 64 36 V26"/>
                                        <path d="M34 62 H72 M34 82 H72" stroke-width="2"/>
                                        <g transform="rotate(-35 92 40)"><rect x="76" y="30" width="34" height="16" rx="8"/><path d="M93 30 V46"/></g>
                                    </svg>
                                </div>
                                <p class="px-3 py-1 text-xs text-gray-500">{{ __('Drawing. The real pack depends on the brand.') }}</p>
                            @endif
                            <div class="p-4">
                                <h3 class="font-bold text-gray-900">{{ $m['name'] }}</h3>
                                <p class="mt-1 text-sm text-gray-700">{{ $m['against'] }}</p>
                                <p class="mt-1 text-sm text-gray-500">{{ $m['note'] }}</p>
                                <div class="mt-3 rounded-md border p-2 text-sm {{ $pregLevels[$m['preg'][0]][2] }}">
                                    <p class="font-semibold">🤰 {{ __('Pregnant or just-bred cow') }}: {{ $pregLevels[$m['preg'][0]][0] }} {{ $pregLevels[$m['preg'][0]][1] }}</p>
                                    <p class="mt-0.5 text-xs">{{ $m['preg'][1] }}</p>
                                </div>
                                <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                    @foreach ($m['forms'] as $form)
                                        <span class="rounded-full bg-gray-100 px-2 py-1 text-gray-700">{{ $formLabels[$form][0] }} {{ $formLabels[$form][1] }}</span>
                                    @endforeach
                                </div>
                                <a href="https://www.google.com/search?tbm=isch&q={{ urlencode($m['name'].' cattle veterinary medicine') }}" target="_blank" rel="noopener" class="mt-3 inline-block text-sm text-brand-700 hover:underline print:hidden">🔎 {{ __('See product pictures') }} ↗</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-gray-500">{{ __('The photos show example packs of the active ingredient, some made for people. Cattle products look different in each brand, so always match the ingredient name on the label, not the picture.') }}</p>

                <p class="mt-4 rounded-md border-s-4 border-brand-500 bg-brand-50 px-3 py-2 text-sm text-brand-900">
                    ⚖️ {{ __('The dose depends on the weight of the cow, so find the weight first.') }}
                    <a href="{{ route('docs.cow-weight') }}" class="font-semibold underline">{{ __('How to find a cow\'s weight with a tape') }}</a>
                </p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Use the medicine safely') }}</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ([
                        ['📖', __('Read the label. Give the exact dose for the weight, never less. A low dose makes worms strong against the medicine.')],
                        ['🥛', __('Check the withdrawal time on the label. Do not sell the milk or meat before it is over.')],
                        ['🔄', __('Change the type of medicine from time to time, as the vet advises.')],
                        ['🌡️', __('Never deworm an animal with fever or diarrhoea. Wait until it is well and ask the vet.')],
                        ['🧹', __('Remove dung from the shed every day and keep the floor dry.')],
                        ['💧', __('Give clean drinking water. Keep cattle off wet, low ground and stagnant ponds.')],
                        ['🐄', __('Deworm the whole herd together, not one cow only.')],
                    ] as [$icon, $text])
                        <li class="flex gap-3 rounded-lg border border-gray-200 p-3"><span class="text-xl">{{ $icon }}</span><span class="text-gray-700">{{ $text }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-amber-50 p-6 shadow-sm sm:rounded-lg border border-amber-200">
                <h2 class="font-semibold text-lg text-amber-900">⚠️ {{ __('Keep in mind') }}</h2>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-amber-900">
                    <li>{{ __('This page is a general guide, not a prescription. Ask a vet or the Upazila livestock office for the medicine and dose for your cow.') }}</li>
                    <li>{{ __('See a vet at once if the cow is very weak, has severe diarrhoea, bloody dung or a swollen jaw.') }}</li>
                    <li>{{ __('Pregnant and very sick cows need extra care. Do not give any medicine without advice.') }}</li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Use it in CowCare') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('Open the cow and press "Add record" in Health records. Choose Deworming, write the medicine and the date. CowCare sets the next dose for 3 months later and shows "due soon" or "overdue" in the cow\'s reminders.') }}</p>
                <a href="{{ route('cows.index') }}" class="mt-3 inline-block px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Cows') }}</a>
            </div>
        </div>
    </div>

    <div x-data="{
            open: true,
            cows: @js($cowOptions),
            cowId: '',
            age: '',
            unit: 'months',
            bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
            num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
            get cow() { return this.cows.find(c => String(c.id) === String(this.cowId)) || null; },
            get months() {
                if (this.cow) return this.cow.months;
                const n = parseFloat(this.age);
                if (!(n >= 0) || this.age === '') return null;
                return this.unit === 'years' ? n * 12 : n;
            },
            get target() { return this.months === null ? null : (this.months < 9 ? 'calf-plan' : 'adult-plan'); },
            go() {
                if (!this.target) return;
                const id = this.target;
                this.open = false;
                this.$nextTick(() => {
                    const el = document.getElementById(id);
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    el.classList.add('ring-4', 'ring-brand-400');
                    setTimeout(() => el.classList.remove('ring-4', 'ring-brand-400'), 3500);
                });
            },
        }"
        x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 print:hidden"
        @keydown.escape.window="open = false"
        @open-picker.window="open = true">
        <div class="w-full max-w-lg max-h-[92vh] overflow-y-auto rounded-xl bg-white shadow-xl">
            <div class="flex items-start justify-between gap-3 px-6 pt-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">🐄 {{ __('Which cattle is this for?') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Do either one: pick a cow from CowCare, or just type the age. One is enough.') }}</p>
                </div>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600" aria-label="{{ __('Close') }}">✕</button>
            </div>

            <div class="space-y-5 px-6 py-5">
                <div>
                    <p class="text-sm font-semibold text-gray-800">{{ __('Option 1: Choose a cow from CowCare') }}</p>
                    <p class="mt-0.5 text-xs text-gray-500">{{ __('We find its age from the birth date and take you to the right plan.') }}</p>
                    @if (count($cowOptions))
                        <select x-model="cowId" @change="if (cowId) age = ''" class="mt-2 block w-full rounded-md border-gray-300 text-sm">
                            <option value="">— {{ __('Select a cow') }} —</option>
                            <template x-for="c in cows" :key="c.id">
                                <option :value="c.id" x-text="c.label + ' · ' + c.age"></option>
                            </template>
                        </select>
                    @else
                        <p class="mt-2 rounded-md bg-gray-50 p-3 text-sm text-gray-500">{{ __('No cows are listed in CowCare yet. Use the age below.') }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-3 text-xs text-gray-400"><span class="h-px flex-1 bg-gray-200"></span>{{ __('or') }}<span class="h-px flex-1 bg-gray-200"></span></div>

                <div>
                    <p class="text-sm font-semibold text-gray-800">{{ __('Option 2: Just type the age') }}</p>
                    <p class="mt-0.5 text-xs text-gray-500">{{ __('You do not need to pick a cow. Typing only the age is enough.') }}</p>
                    <div class="mt-2 flex gap-2">
                        <input type="number" min="0" step="0.5" x-model="age" @input="cowId = ''" placeholder="{{ __('e.g.') }} 3" class="w-32 rounded-md border-gray-300 text-sm">
                        <select x-model="unit" class="rounded-md border-gray-300 text-sm">
                            <option value="months">{{ __('Months') }}</option>
                            <option value="years">{{ __('Years') }}</option>
                        </select>
                    </div>
                </div>

                <div x-show="target" x-cloak class="rounded-lg p-3 text-sm" :class="target === 'calf-plan' ? 'bg-pink-50 text-pink-900' : 'bg-blue-50 text-blue-900'">
                    <p class="font-bold" x-text="target === 'calf-plan' ? @js('🐮 '.__('Calf plan (up to 9 months)')) : @js('🐄 '.__('Adult cow plan (9 months and older)'))"></p>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 border-t bg-gray-50 px-6 py-4 rounded-b-xl">
                <button type="button" @click="open = false" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Show the whole page') }}</button>
                <button type="button" @click="go()" :disabled="!target" class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-40">{{ __('Go to my plan') }} →</button>
            </div>
        </div>
    </div>
</x-app-layout>
