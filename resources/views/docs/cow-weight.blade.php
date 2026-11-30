@use('App\Support\Money')
@php
    $n = 0;
    $examples = collect([[60, 50], [65, 55], [70, 60], [75, 65], [80, 68]])->map(fn ($e) => [
        'girth' => $e[0],
        'length' => $e[1],
        'kg' => $e[0] ** 2 * $e[1] / 660,
    ]);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Cow weight with a tape') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('How to find a cow\'s weight with a tape') }}</h1>
<x-doc-motion :emojis="['🐄','📏','⚖️']" />
                <p class="mt-3 text-gray-700">{{ __('Most farms do not have a scale big enough for a cow. The weight can still be found fairly well with just a measuring tape. You measure two things, the chest round and the body length, and put them in a formula.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('What you need') }}</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-3 text-sm">
                    @foreach ([['📏', __('A soft measuring tape (in inches or cm).')], ['🐄', __('A calm cow standing straight on flat ground, head up.')], ['🌅', __('Measure in the morning, before feeding and drinking.')]] as [$icon, $text])
                        <li class="rounded-lg border border-gray-200 p-4"><span class="text-2xl">{{ $icon }}</span><p class="mt-2 text-gray-700">{{ $text }}</p></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Where to measure') }}</h2>

                <svg viewBox="0 14 240 126" class="mt-4 w-full max-w-lg mx-auto text-black" role="img" aria-label="{{ __('Where to measure') }}">
                    <defs><marker id="a" viewBox="0 0 6 6" refX="3" refY="3" markerWidth="3.2" markerHeight="3.2" orient="auto-start-reverse"><path d="M0 0 L6 3 L0 6 Z" fill="#2563eb"/></marker></defs>
                    <x-cow-line x="16" y="22" width="200" height="116" />
                    <ellipse cx="108" cy="73" rx="7" ry="31" fill="none" stroke="#db2777" stroke-width="2.5" stroke-dasharray="5 3"/>
                    <circle cx="108" cy="118" r="8" fill="#db2777"/>
                    <text x="108" y="121.5" text-anchor="middle" font-size="10" font-weight="700" fill="#fff">{{ Money::digits(1) }}</text>
                    <path d="M70 54 V30 M188 70 V30" fill="none" stroke="#2563eb" stroke-width="1.5" stroke-dasharray="3 3"/>
                    <path d="M72 30 H186" stroke="#2563eb" stroke-width="2.5" marker-start="url(#a)" marker-end="url(#a)"/>
                    <circle cx="129" cy="30" r="8" fill="#2563eb"/>
                    <text x="129" y="33.5" text-anchor="middle" font-size="10" font-weight="700" fill="#fff">{{ Money::digits(2) }}</text>
                </svg>

                <div class="mt-4 grid gap-4 md:grid-cols-2 text-sm">
                    <div class="rounded-lg border-s-4 border-pink-500 bg-pink-50 p-4">
                        <p class="font-bold text-pink-900">{{ Money::digits(1) }}. {{ __('Chest round (heart girth)') }}</p>
                        <p class="mt-1 text-pink-900">{{ __('Wrap the tape once around the chest, just behind the front legs and the shoulder. The tape should be snug and flat, not tight.') }}</p>
                    </div>
                    <div class="rounded-lg border-s-4 border-blue-600 bg-blue-50 p-4">
                        <p class="font-bold text-blue-900">{{ Money::digits(2) }}. {{ __('Body length') }}</p>
                        <p class="mt-1 text-blue-900">{{ __('Measure in a straight line from the front point of the shoulder to the end of the rump (the pin bone at the back).') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('The formula') }}</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div class="rounded-lg bg-brand-50 p-4 text-center">
                        <p class="text-xs font-semibold text-brand-800">{{ __('Measured in inches') }}</p>
                        <p class="mt-2 text-lg font-bold text-brand-900">{{ __('Weight (kg) = chest² × length ÷ 660') }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-4 text-center">
                        <p class="text-xs font-semibold text-gray-600">{{ __('Measured in cm') }}</p>
                        <p class="mt-2 text-lg font-bold text-gray-900">{{ __('Weight (kg) = chest² × length ÷ 10,840') }}</p>
                    </div>
                </div>
                <div class="mt-4 rounded-lg border border-gray-200 p-4 text-sm text-gray-700">
                    <p class="font-semibold text-gray-900">{{ __('Example') }}</p>
                    <p class="mt-1">{{ __('Chest round 70 inch, length 60 inch:') }}</p>
                    <p class="mt-1 font-mono">{{ Money::digits('70 × 70 × 60 ÷ 660') }} = {{ Money::digits('294,000 ÷ 660') }} ≈ <strong>{{ Money::digits('445') }} {{ __('kg') }}</strong></p>
                </div>
                <p class="mt-3 text-sm text-gray-600">{{ __('1 maund (মণ) = 40 kg. So 445 kg is about 11 maund.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden"
                x-data="{
                    unit: 'in',
                    girth: '',
                    length: '',
                    bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                    num(v) { const s = String(v); return this.bn ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s; },
                    get kg() {
                        const g = parseFloat(this.girth), l = parseFloat(this.length);
                        if (!(g > 0) || !(l > 0)) return null;
                        return (g * g * l) / (this.unit === 'in' ? 660 : 10840);
                    },
                }">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Weight calculator') }}</h2>

                <div class="mt-4 flex gap-4 text-sm">
                    <label class="inline-flex items-center gap-2"><input type="radio" value="in" x-model="unit" class="text-brand-600 focus:ring-brand-500"> {{ __('Inches') }}</label>
                    <label class="inline-flex items-center gap-2"><input type="radio" value="cm" x-model="unit" class="text-brand-600 focus:ring-brand-500"> {{ __('cm') }}</label>
                </div>

                <div class="mt-3 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('Chest round (heart girth)') }}</label>
                        <input type="number" min="0" step="0.1" x-model="girth" class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 70">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">{{ __('Body length') }}</label>
                        <input type="number" min="0" step="0.1" x-model="length" class="w-full rounded-md border-gray-300" placeholder="{{ __('e.g.') }} 60">
                    </div>
                </div>

                <div class="mt-4 rounded-lg bg-brand-50 p-4 text-center">
                    <template x-if="kg === null"><p class="text-sm text-brand-800">{{ __('Enter both measurements to see the weight.') }}</p></template>
                    <template x-if="kg !== null">
                        <div>
                            <p class="text-3xl font-bold text-brand-900"><span x-text="num(Math.round(kg))"></span> {{ __('kg') }}</p>
                            <p class="mt-1 text-sm text-brand-800">≈ <span x-text="num((kg / 40).toFixed(1))"></span> {{ __('maund (মণ)') }}</p>
                        </div>
                    </template>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Examples') }}</h2>
                <table class="mt-3 min-w-full text-sm divide-y divide-gray-100">
                    <thead class="text-gray-500">
                        <tr>
                            <th class="py-2 text-start font-medium">{{ __('Chest round') }}</th>
                            <th class="py-2 text-start font-medium">{{ __('Body length') }}</th>
                            <th class="py-2 text-end font-medium">{{ __('Weight') }}</th>
                        </tr>
                    </thead>
                    @foreach ($examples as $e)
                        <tr>
                            <td class="py-2">{{ Money::digits($e['girth']) }} {{ __('inch') }} <span class="text-gray-400">({{ Money::digits(round($e['girth'] * 2.54)) }} {{ __('cm') }})</span></td>
                            <td class="py-2">{{ Money::digits($e['length']) }} {{ __('inch') }} <span class="text-gray-400">({{ Money::digits(round($e['length'] * 2.54)) }} {{ __('cm') }})</span></td>
                            <td class="py-2 text-end font-semibold">{{ Money::digits(round($e['kg'])) }} {{ __('kg') }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>

            <div class="bg-amber-50 p-6 shadow-sm sm:rounded-lg border border-amber-200">
                <h2 class="font-semibold text-lg text-amber-900">{{ __('Keep in mind') }}</h2>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-amber-900">
                    <li>{{ __('This is an estimate. It is usually within 5 to 10 percent of the real weight.') }}</li>
                    <li>{{ __('Measure the same way every time, so the weights can be compared month to month.') }}</li>
                    <li>{{ __('A full stomach or a pregnant cow reads heavier. Calves and very thin or very fat cattle are less exact.') }}</li>
                    <li>{{ __('If you can, check once with a real scale and see how close the formula is.') }}</li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Use it in CowCare') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('Type the weight you found in "Current weight" when you add a cow. For a cow already on the farm, add the new weight in "Weight history" on its page. CowCare keeps every weight with its date.') }}</p>
                <a href="{{ route('cows.create') }}" class="mt-3 inline-block px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">+ {{ __('Add Cow') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>
