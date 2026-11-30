@use('App\Support\Money')
@php
    $parts = [
        ['🌾', __('Dry feed'), __('Rice straw (khor), dry grass. This is the base of the feed.'), 'bg-amber-50 border-amber-200', null],
        ['🌿', __('Green grass'), __('Napier, para or other fresh grass. Cut it small. Do not feed it wet.'), 'bg-lime-50 border-lime-200', null],
        ['🌽', __('Concentrate (dana)'), __('Wheat bran, rice polish, oil cake (khoil), maize, broken rice. This gives energy and protein for milk.'), 'bg-orange-50 border-orange-200', 'docs.cow-concentrate'],
        ['💧', __('Clean water'), __('Clean water must always be in front of the cow. A milking cow drinks a lot.'), 'bg-sky-50 border-sky-200', null],
    ];
    $rules = [
        __('Change the feed slowly, over 7 to 10 days.'),
        __('Give dry straw before you give fresh green grass. Do not feed wet grass. It can cause gas.'),
        __('Divide the concentrate into 2 or 3 meals. Do not give it all at once.'),
        __('Do not give foods that make fat, such as rice starch water (bhater mar) or rice porridge (jau).'),
        __('Give a little salt and a mineral mix with the concentrate.'),
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Regular feed for cattle (khabar)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="overflow-hidden bg-gradient-to-br from-amber-500 to-orange-600 p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-white">🌾 {{ __('Regular feed for cattle: what to give and how much') }}</h1>
<x-doc-motion :emojis="['🌾','🌿','🌽','💧']" />
                <p class="mt-2 text-amber-50">{{ __('A good daily feed has four parts: dry feed, green grass, concentrate, and clean water. Salt and minerals go with the concentrate.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(1) }}. {{ __('The 4 parts of daily feed') }}</h2>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4 text-center text-sm">
                    @foreach ($parts as [$icon, $title, $text, $tone, $ref])
                        <div class="rounded-lg border p-3 {{ $tone }}">
                            <p class="text-4xl">{{ $icon }}</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p>
                            @if ($ref)
                                <a href="{{ route($ref) }}" class="mt-2 inline-block text-xs font-semibold text-orange-700 underline print:hidden">{{ __('How to make it on the farm') }} ↗</a>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 rounded-lg bg-gray-50 p-4 text-sm text-gray-700">
                    <p class="font-semibold text-gray-900">❓ {{ __('What does dry feed mean?') }}</p>
                    <p class="mt-1">{{ __('Dry feed is the feed with very little water in it, such as straw. Green grass has a lot of water. So 1 kg of dry straw feeds the cow much more than 1 kg of fresh grass.') }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden scroll-mt-4" x-ref="plan"
                x-data="{
                    w: '',
                    modal: true,
                    milking: 'no',
                    milk: '',
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    kg(v) { return this.num((Math.round(v * 10) / 10).toString()); },
                    g(v) { return this.num(Math.round(v).toString()); },
                    amt(v) {
                        const grams = Math.round(v * 1000 / 50) * 50;
                        const k = Math.floor(grams / 1000), r = grams % 1000;
                        const kgW = @js(__('kg')), gW = @js(__('g'));
                        if (k === 0) return this.num(r) + ' ' + gW;
                        return this.num(k) + ' ' + kgW + (r ? ' ' + this.num(r) + ' ' + gW : '');
                    },
                    submitModal() {
                        if (this.weight === null) { this.$refs.modalWeight.focus(); return; }
                        this.modal = false;
                        this.$nextTick(() => this.$refs.plan.scrollIntoView({ behavior: 'smooth', block: 'start' }));
                    },
                    get weight() { const v = parseFloat(this.w); return v > 0 ? v : null; },
                    get litres() { return this.milking === 'yes' ? (parseFloat(this.milk) || 0) : 0; },
                    get dmBody() { return this.weight * 0.02; },
                    get dmMilk() { return this.litres * 0.33; },
                    get dmNeed() { return this.dmBody + this.dmMilk; },
                    get protBody() { return this.weight; },
                    get protMilk() { return this.litres * 90; },
                    get protNeed() { return this.protBody + this.protMilk; },
                    get straw() { return this.dmBody / 2 / 0.8; },
                    get grassBase() { return this.dmBody / 2 / 0.2; },
                    get conc() { return this.dmMilk / 0.9; },
                    get protBase() { return this.straw * 4 + this.grassBase * 20 + this.conc * 200; },
                    get protGap() { return Math.max(0, this.protNeed - this.protBase); },
                    get grassExtra() { return this.protGap / 20; },
                    get grass() { return this.grassBase + this.grassExtra; },
                    get protGot() { return this.straw * 4 + this.grass * 20 + this.conc * 200; },
                    get dmGot() { return this.straw * 0.8 + this.grass * 0.2 + this.conc * 0.9; },
                    get caNeed() { return this.weight * 0.031 + this.litres * 1.22; },
                    get caStraw() { return this.straw * 0.8 * 2.9; },
                    get caGrass() { return this.grass * 0.2 * 3.6; },
                    get caConc() { return this.conc * 0.9 * 1.4; },
                    get caFeed() { return this.caStraw + this.caGrass + this.caConc; },
                    get caGap() { return Math.max(0, (this.caNeed - this.caFeed * 0.5) / 0.5); },
                    get water() { return this.dmNeed * 6 + this.litres; },
                    get meals() {
                        if (this.milking === 'yes') {
                            return [
                                { icon: '🌅', name: @js(__('After Fajr')), straw: 1/3, grass: 1/2, conc: 1/2, steps: [@js(__('Wash the cow first.')), @js(__('Milk the cow.')), @js(__('Give the concentrate.')), @js(__('Then give the green grass and the straw.'))] },
                                { icon: '🌤️', name: @js(__('Noon')), straw: 0, grass: 0, conc: 0, steps: [@js(__('Do not give any feed.'))] },
                                { icon: '🌇', name: @js(__('Afternoon')), straw: 1/3, grass: 1/2, conc: 1/2, steps: [@js(__('Milk the cow again.')), @js(__('Give the concentrate.')), @js(__('When the concentrate is finished, give the green grass and the straw.'))] },
                                { icon: '🌙', name: @js(__('Dusk')), straw: 1/3, grass: 0, conc: 0, steps: [@js(__('Give the straw.'))] },
                            ];
                        }
                        return [
                            { icon: '☀️', name: @js(__('7 in the morning')), straw: 1/3, grass: 1/3, conc: 1/2, steps: [@js(__('Concentrate, straw and green grass.'))] },
                            { icon: '🌤️', name: @js(__('Noon')), straw: 1/3, grass: 1/3, conc: 0, steps: [@js(__('Straw and green grass.'))] },
                            { icon: '🌙', name: @js(__('Evening (Maghrib time)')), straw: 1/3, grass: 1/3, conc: 1/2, steps: [@js(__('Concentrate, straw and green grass.'))] },
                        ];
                    },
                }">
                <div x-show="modal" x-cloak @keydown.escape.window="modal = false" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                    <div class="absolute inset-0 bg-gray-900/60" @click="modal = false"></div>
                    <form @submit.prevent="submitModal()" class="relative w-full max-w-md rounded-lg bg-white p-6 shadow-xl space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">🐄 {{ __('Tell us about your cow') }}</h3>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">{{ __('Weight (kg)') }}</label>
                            <input type="number" min="0" step="1" x-model="w" x-ref="modalWeight" required class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 400">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">{{ __('Is she giving milk?') }}</label>
                            <select x-model="milking" class="w-full rounded-md border-gray-300">
                                <option value="no">{{ __('No') }}</option>
                                <option value="yes">{{ __('Yes') }}</option>
                            </select>
                        </div>
                        <div x-show="milking === 'yes'">
                            <label class="block text-sm text-gray-600 mb-1">{{ __('Milk a day (litres)') }}</label>
                            <input type="number" min="0" step="0.5" x-model="milk" class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 15">
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="modal = false" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Close') }}</button>
                            <button type="submit" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Show the plan') }}</button>
                        </div>
                    </form>
                </div>

                <h2 class="font-semibold text-lg text-gray-900">🧮 {{ Money::digits(2) }}. {{ __('Daily feed plan for your cow') }}</h2>
                <p class="mt-1 text-sm text-gray-600">{{ __('Type the weight. A milking cow, an adult heifer (bakna) and a calf eating solid feed all use the same method.') }}</p>

                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('Weight (kg)') }}</label>
                        <input type="number" min="0" step="1" x-model="w" class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 400">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('Is she giving milk?') }}</label>
                        <select x-model="milking" class="w-full rounded-md border-gray-300">
                            <option value="no">{{ __('No') }}</option>
                            <option value="yes">{{ __('Yes') }}</option>
                        </select>
                    </div>
                    <template x-if="milking === 'yes'">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">{{ __('Milk a day (litres)') }}</label>
                            <input type="number" min="0" step="0.5" x-model="milk" class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 15">
                        </div>
                    </template>
                </div>

                <template x-if="weight === null">
                    <p class="mt-4 rounded-lg bg-gray-50 p-4 text-center text-sm text-gray-600">{{ __('Type the weight to see the plan.') }}</p>
                </template>

                <template x-if="weight !== null">
                    <div class="mt-4 space-y-5">
                        <p x-show="weight < 100" class="rounded-md border-s-4 border-amber-500 bg-amber-50 px-3 py-2 text-sm text-amber-900">⚠️ {{ __('A young calf still drinks milk as its main feed. Use this plan only for the solid feed, and ask the vet how much milk to give.') }}</p>

                        <div>
                            <h3 class="font-semibold text-gray-900">{{ __('The plan for one day') }}</h3>
                            <div class="mt-2 grid grid-cols-2 gap-3 text-center text-sm sm:grid-cols-4">
                                <div class="rounded-lg bg-amber-50 p-3"><p class="text-3xl">🌾</p><p class="font-semibold text-gray-900">{{ __('Dry straw') }}</p><p class="text-xl font-bold text-amber-800" x-text="amt(straw)"></p></div>
                                <div class="rounded-lg bg-lime-50 p-3"><p class="text-3xl">🌿</p><p class="font-semibold text-gray-900">{{ __('Green grass') }}</p><p class="text-xl font-bold text-lime-800" x-text="amt(grass)"></p></div>
                                <div class="rounded-lg bg-orange-50 p-3" x-show="conc > 0"><p class="text-3xl">🌽</p><p class="font-semibold text-gray-900">{{ __('Concentrate') }}</p><p class="text-xl font-bold text-orange-800" x-text="amt(conc)"></p>
                                    <a href="{{ route('docs.cow-concentrate') }}" class="mt-1 inline-block text-xs font-semibold text-orange-700 underline">{{ __('How to make it on the farm') }} ↗</a></div>
                                <div class="rounded-lg bg-sky-50 p-3"><p class="text-3xl">💧</p><p class="font-semibold text-gray-900">{{ __('Water') }}</p><p class="text-xl font-bold text-sky-800"><span x-text="g(water)"></span> {{ __('litres') }}</p></div>
                            </div>
                            <p class="mt-1 text-center text-xs text-gray-500">{{ __('More water in hot weather.') }}</p>
                            <p x-show="grass > 25" class="mt-2 rounded-md border-s-4 border-amber-500 bg-amber-50 px-3 py-2 text-xs text-amber-900">⚠️ {{ __('This is a lot of green grass. If the cow cannot eat it all, ask the vet about a protein-rich concentrate, such as oil cake.') }}</p>
                        </div>

                        <details class="rounded-lg border border-gray-200 p-3">
                            <summary class="cursor-pointer font-semibold text-gray-900">🧮 {{ __('Full calculation: dry matter, protein, calcium') }}</summary>
                            <p class="mt-1 text-sm text-gray-600">{{ __('You do not need to focus on this calculation. Look at the plan for one day above.') }}</p>
                            <div class="mt-2 overflow-x-auto rounded-lg border border-gray-200">
                                <table class="w-full min-w-[620px] text-sm">
                                    <thead class="bg-gray-50 text-gray-600">
                                        <tr>
                                            <th class="px-3 py-2 text-start font-semibold"></th>
                                            <th class="px-3 py-2 text-end font-semibold">{{ __('Working') }}</th>
                                            <th class="px-3 py-2 text-end font-semibold">{{ __('Feed amount') }} ({{ __('kg') }})</th>
                                            <th class="px-3 py-2 text-end font-semibold">🌾 {{ __('Dry matter (DM)') }} ({{ __('kg') }})</th>
                                            <th class="px-3 py-2 text-end font-semibold">🥩 {{ __('Protein') }} ({{ __('g') }})</th>
                                            <th class="px-3 py-2 text-end font-semibold">🦴 {{ __('Calcium') }} ({{ __('g') }})</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <tr class="bg-sky-50"><td class="px-3 py-1.5 font-bold text-sky-900" colspan="6">{{ __('What the cow needs each day') }}</td></tr>
                                        <tr>
                                            <td class="px-3 py-2">{{ __('For the body') }}</td>
                                            <td class="px-3 py-2 text-end text-xs text-gray-600">2% · 1 {{ __('g') }} · 0.031 {{ __('g') }} × <span x-text="num(weight)"></span> {{ __('kg') }}</td>
                                            <td class="px-3 py-2"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(dmBody)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(protBody)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(weight * 0.031)"></td>
                                        </tr>
                                        <tr x-show="litres > 0">
                                            <td class="px-3 py-2">{{ __('For the milk') }}</td>
                                            <td class="px-3 py-2 text-end text-xs text-gray-600">0.33 kg · 90 {{ __('g') }} · 1.22 {{ __('g') }} × <span x-text="num(litres)"></span> {{ __('litres') }}</td>
                                            <td class="px-3 py-2"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(dmMilk)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(protMilk)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(litres * 1.22)"></td>
                                        </tr>
                                        <tr class="bg-sky-50/60 font-bold">
                                            <td class="px-3 py-2">{{ __('Total needed') }}</td>
                                            <td class="px-3 py-2"></td>
                                            <td class="px-3 py-2"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(dmNeed)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(protNeed)"></td>
                                            <td class="px-3 py-2 text-end"><span x-text="g(caNeed)"></span>*</td>
                                        </tr>

                                        <tr class="bg-amber-50"><td class="px-3 py-1.5 font-bold text-amber-900" colspan="6">{{ __('Fill it with feed') }}</td></tr>
                                        <tr>
                                            <td class="px-3 py-2 font-semibold">🌾 {{ __('Dry straw') }} <span class="text-xs font-normal text-gray-500">({{ Money::digits(80) }}% DM)</span></td>
                                            <td class="px-3 py-2 text-end text-xs text-gray-600"><span x-text="kg(dmBody / 2)"></span> ÷ 0.8</td>
                                            <td class="px-3 py-2 text-end font-bold" x-text="kg(straw)"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(straw * 0.8)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(straw * 4)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(caStraw)"></td>
                                        </tr>
                                        <tr>
                                            <td class="px-3 py-2 font-semibold">🌿 {{ __('Green grass') }} <span class="text-xs font-normal text-gray-500">({{ Money::digits(20) }}% DM)</span></td>
                                            <td class="px-3 py-2 text-end text-xs text-gray-600"><span x-text="kg(dmBody / 2)"></span> × 5</td>
                                            <td class="px-3 py-2 text-end font-bold" x-text="kg(grassBase)"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(grassBase * 0.2)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(grassBase * 20)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(grassBase * 0.2 * 3.6)"></td>
                                        </tr>
                                        <tr x-show="conc > 0">
                                            <td class="px-3 py-2 font-semibold">🌽 {{ __('Concentrate') }} <span class="text-xs font-normal text-gray-500">({{ Money::digits(90) }}% DM)</span></td>
                                            <td class="px-3 py-2 text-end text-xs text-gray-600"><span x-text="kg(dmMilk)"></span> ÷ 0.9</td>
                                            <td class="px-3 py-2 text-end font-bold" x-text="kg(conc)"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(conc * 0.9)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(conc * 200)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(caConc)"></td>
                                        </tr>
                                        <tr x-show="grassExtra > 0">
                                            <td class="px-3 py-2 font-semibold">➕ {{ __('Extra green grass for protein') }}</td>
                                            <td class="px-3 py-2 text-end text-xs text-gray-600"><span x-text="g(protGap)"></span> {{ __('g') }} ÷ 20</td>
                                            <td class="px-3 py-2 text-end font-bold" x-text="kg(grassExtra)"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(grassExtra * 0.2)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(grassExtra * 20)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(grassExtra * 0.2 * 3.6)"></td>
                                        </tr>
                                        <tr class="bg-amber-50/60 font-bold">
                                            <td class="px-3 py-2">{{ __('Total in the plan') }}</td>
                                            <td class="px-3 py-2"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(straw + grass + conc)"></td>
                                            <td class="px-3 py-2 text-end" x-text="kg(dmGot)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(protGot)"></td>
                                            <td class="px-3 py-2 text-end" x-text="g(caFeed)"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">* {{ __('The cow takes in only about half of the calcium in feed, so the need in the feed is double.') }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ __('1 kg of green grass has 20 g of protein, 1 kg of straw 4 g, and 1 kg of concentrate 200 g. The extra green grass is added to fill the protein, so the total dry matter is a little more than the cow needs.') }}</p>
                            <p x-show="caGap > 0" class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-900">🦴 {{ __('About') }} <b x-text="g(caGap)"></b> {{ __('g more calcium is needed in the feed. Ask the vet whether to give a calcium supplement, and how much.') }}</p>
                        </details>

                        <div>
                            <h3 class="font-semibold text-gray-900">🕒 <span x-text="milking === 'yes' ? @js(__('Daily routine of a milking cow')) : @js(__('Daily routine of a cow that is not milking'))"></span></h3>
                            <div class="mt-2 overflow-x-auto rounded-lg border border-gray-200">
                                <table class="w-full min-w-[520px] text-sm">
                                    <thead class="bg-gray-50 text-gray-600">
                                        <tr>
                                            <th class="px-3 py-2 text-start font-semibold">{{ __('Feed') }}</th>
                                            <template x-for="m in meals" :key="m.name">
                                                <th class="px-3 py-2 text-end font-semibold"><span x-text="m.icon"></span> <span x-text="m.name"></span></th>
                                            </template>
                                            <th class="px-3 py-2 text-end font-semibold">{{ __('Day total') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <tr>
                                            <td class="px-3 py-2 font-semibold text-gray-900">🌾 {{ __('Dry straw') }}</td>
                                            <template x-for="m in meals" :key="m.name"><td class="px-3 py-2 text-end" x-text="m.straw ? amt(straw * m.straw) : '–'"></td></template>
                                            <td class="px-3 py-2 text-end font-bold" x-text="amt(straw)"></td>
                                        </tr>
                                        <tr>
                                            <td class="px-3 py-2 font-semibold text-gray-900">🌿 {{ __('Green grass') }}</td>
                                            <template x-for="m in meals" :key="m.name"><td class="px-3 py-2 text-end" x-text="m.grass ? amt(grass * m.grass) : '–'"></td></template>
                                            <td class="px-3 py-2 text-end font-bold" x-text="amt(grass)"></td>
                                        </tr>
                                        <tr x-show="conc > 0">
                                            <td class="px-3 py-2 font-semibold text-gray-900">🌽 {{ __('Concentrate') }}</td>
                                            <template x-for="m in meals" :key="m.name"><td class="px-3 py-2 text-end" x-text="m.conc ? amt(conc * m.conc) : '–'"></td></template>
                                            <td class="px-3 py-2 text-end font-bold" x-text="amt(conc)"></td>
                                        </tr>
                                        <tr>
                                            <td class="px-3 py-2 font-semibold text-gray-900">💧 {{ __('Water') }} ({{ __('litres') }})</td>
                                            <td class="px-3 py-2 text-center text-gray-500" :colspan="meals.length">{{ __('Clean water, all day.') }}</td>
                                            <td class="px-3 py-2 text-end font-bold" x-text="g(water)"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3 grid gap-3" :class="meals.length === 4 ? 'sm:grid-cols-4' : 'sm:grid-cols-3'">
                                <template x-for="m in meals" :key="m.name">
                                    <div class="rounded-lg border border-gray-200 p-3 text-sm">
                                        <p class="font-semibold text-gray-900"><span x-text="m.icon"></span> <span x-text="m.name"></span></p>
                                        <ol class="mt-2 list-decimal space-y-1 ps-5 text-gray-700">
                                            <template x-for="(t, k) in m.steps" :key="k"><li x-text="t"></li></template>
                                        </ol>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <details class="rounded-lg border border-gray-200 p-3 text-sm text-gray-700">
                            <summary class="cursor-pointer font-semibold text-gray-900">🔎 {{ __('How it is worked out') }}</summary>
                            <ul class="mt-3 space-y-1">
                                <li>🥩 {{ __('1 kg of green grass has 20 g of protein, 1 kg of straw 4 g, and 1 kg of concentrate 200 g.') }}</li>
                                <li x-show="protGap > 0">➕ {{ __('Short by') }} <b x-text="g(protGap)"></b> {{ __('g') }}. {{ __('Add green grass to fill it:') }} <b><span x-text="g(protGap)"></span> ÷ 20 = <span x-text="kg(grassExtra)"></span> {{ __('kg') }}</b></li>
                                <li>💧 {{ __('Water: 6 litres for each kg of dry matter, plus 1 litre for each litre of milk.') }} <b><span x-text="kg(dmNeed)"></span> × 6 + <span x-text="num(litres)"></span> = <span x-text="g(water)"></span> {{ __('litres') }}</b></li>
                                <li>🦴 {{ __('Calcium in each kg of dry matter: green grass 3.6 g, straw 2.9 g, concentrate 1.4 g (like wheat bran).') }}</li>
                                <li>🦴 {{ __('The feed gives') }} <b x-text="g(caFeed)"></b> {{ __('g') }}. {{ __('The cow takes in only about half of the calcium in feed, so the need in the feed is double.') }} <b x-text="g(caNeed / 0.5)"></b> {{ __('g') }}.</li>
                            </ul>
                            <p x-show="caGap > 0" class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-amber-900">🦴 {{ __('About') }} <b x-text="g(caGap)"></b> {{ __('g more calcium is needed in the feed. Ask the vet whether to give a calcium supplement, and how much.') }}</p>
                            <p class="mt-2 text-xs text-gray-500">{{ __('Rough guide. The calcium in feed changes a lot. Do not add extra calcium in the last month before calving without asking the vet.') }}</p>
                        </details>
                    </div>
                </template>

                <p class="mt-3 text-xs text-gray-500">{{ __('Method: dry matter 2% of the weight, plus 0.33 kg for each litre of milk. Protein 1 g for each kg of weight, plus 90 g for each litre of milk. Straw is 80% dry matter, green grass 20%, concentrate about 90%. Water is 6 litres for each kg of dry matter plus 1 litre for each litre of milk (an ILRI rule of thumb). Add a little salt and mineral mix with the concentrate, as on the pack. Ask the vet to adjust it for your cow.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(3) }}. {{ __('Feed rules') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ($rules as $line)
                        <li class="flex gap-3 rounded-lg bg-gray-50 p-3"><span class="text-brand-700">✔</span><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('docs.cow-care') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Care of the dairy cow (gabi)') }}</a>
                    <a href="{{ route('docs.cow-concentrate') }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-md text-sm font-semibold">🌽 {{ __('Make your own concentrate') }}</a>
                    <a href="{{ route('docs.treatment-bloat') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Gas and bloat (pet fapha)') }}</a>
                    <a href="{{ route('docs.cow-dry-period') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Rules for stopping milk of a cow') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
