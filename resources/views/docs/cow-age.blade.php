@use('App\Support\Money')
@php
    $n = 0;
    $stages = config('cows.teeth_stages');
    $fmt = fn ($n) => Money::digits(rtrim(rtrim(number_format($n, 1), '0'), '.'));
    $range = fn ($st) => $st['max'] === null ? __(':from+ years', ['from' => $fmt($st['min'])]) : __(':from – :to years', ['from' => $fmt($st['min']), 'to' => $fmt($st['max'])]);
    $descriptions = [
        __('Small, thin, white milk teeth. No big permanent tooth has come yet.'),
        __('The middle pair of milk teeth has fallen and 2 big permanent teeth have come. The rest are small milk teeth.'),
        __('Two pairs of big permanent teeth. The outer two pairs are still small milk teeth.'),
        __('Three pairs are permanent. Only the outermost pair is still a small milk tooth.'),
        __('All 8 teeth are big and permanent. The edges are sharp and the row is complete.'),
        __('The teeth are worn short and flat, with a dark spot on top and gaps between them.'),
    ];
    $events = [
        __('Heifers (bokna) come into heat at this stage.'),
        __('The first calving usually happens during this stage.'),
        __('The second calving usually happens during this stage.'),
        null,
        null,
        null,
    ];
    $chips = [__('In heat'), __('1st calving'), __('2nd calving'), null, null, null];
    $colors = ['#bfdbfe', '#bbf7d0', '#86efac', '#4ade80', '#22c55e', '#a16207'];
    $x = fn ($years) => 30 + min($years, 8) * 65;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Cow age from teeth') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('How to find a cow\'s age from its teeth') }}</h1>
<x-doc-motion :emojis="['🐄','🦷','🔍']" />
                <p class="mt-3 text-gray-700">{{ __('Many people do not know the birth date of a cow. The teeth can tell the age. A cow has 8 front teeth in the lower jaw. They have no upper front teeth, only a hard pad. Small milk teeth fall and big permanent teeth come in pairs, starting from the middle. Counting the big teeth gives the age.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Milk teeth and permanent teeth') }}</h2>
                <p class="mt-3 text-gray-700">{{ __('A cow always has teeth. A calf is born with a few teeth, and within about a month all 8 front teeth are there. These first teeth are called milk teeth. Later they fall one pair at a time and big permanent teeth take their place. So the first thing to learn is how to tell a milk tooth from a permanent tooth.') }}</p>

                <svg viewBox="0 28 320 114" class="mt-4 w-full max-w-xl mx-auto" role="img" aria-label="{{ __('Milk teeth and permanent teeth') }}">
                    @foreach ([30, 80, 130] as $cx)
                        <g transform="translate({{ $cx }} 114) scale(2)">
                            <path d="{{ \App\Support\ToothShape::path(15, 24) }}" fill="#eef2f8" stroke="#94a3b8" stroke-width="0.8" stroke-linejoin="round"/>
                        </g>
                    @endforeach
                    @foreach ([185, 235, 285] as $cx)
                        <g transform="translate({{ $cx }} 114) scale(2)">
                            <path d="{{ \App\Support\ToothShape::path(24, 40) }}" fill="#fffdf5" stroke="#111" stroke-width="1.3" stroke-linejoin="round"/>
                        </g>
                    @endforeach
                    <path d="M0 108 Q78 98 156 108 V140 H0 Z" fill="#f4a9a9" stroke="#d47c7c" stroke-width="1.5"/>
                    <path d="M164 108 Q242 98 320 108 V140 H164 Z" fill="#f4a9a9" stroke="#d47c7c" stroke-width="1.5"/>
                </svg>
                <div class="mx-auto grid max-w-xl grid-cols-2 gap-4 text-center text-sm">
                    <p class="font-bold text-slate-600">{{ __('Milk tooth') }}<span class="block text-xs font-normal text-gray-500">{{ __('small, thin, with gaps') }}</span></p>
                    <p class="font-bold text-gray-900">{{ __('Permanent tooth') }}<span class="block text-xs font-normal text-gray-500">{{ __('big, wide, tightly set') }}</span></p>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-100">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2 text-start font-medium"></th>
                                <th class="px-3 py-2 text-start font-medium">{{ __('Milk tooth') }}</th>
                                <th class="px-3 py-2 text-start font-medium">{{ __('Permanent tooth') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ([
                                [__('Size'), __('Small and short.'), __('Big. About 2 times wider than a milk tooth.')],
                                [__('Shape'), __('Thin and narrow, a little pointed.'), __('Broad and flat like a spade.')],
                                [__('Colour'), __('Bright white, a little bluish.'), __('Cream or light yellow.')],
                                [__('Gaps'), __('Gaps can be seen between the teeth.'), __('Set close together, side by side.')],
                                [__('Strength'), __('Thin and soft. It falls out when the time comes.'), __('Thick and hard. It does not fall; it only wears down with age.')],
                            ] as [$label, $milk, $perm])
                                <tr>
                                    <td class="px-3 py-2 font-medium text-gray-900 whitespace-nowrap">{{ $label }}</td>
                                    <td class="px-3 py-2 text-gray-700">{{ $milk }}</td>
                                    <td class="px-3 py-2 text-gray-700">{{ $perm }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="mt-4 rounded-md bg-brand-50 border-s-4 border-brand-500 px-3 py-2 text-sm text-brand-900">
                    {{ __('Easy trick: look at the whole row. The biggest, widest teeth in the middle are the permanent teeth. The small thin ones on the sides are still milk teeth.') }}
                </p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Where to look') }}</h2>
                <div class="mt-4 grid gap-6 md:grid-cols-2 items-center">
                    <x-teeth :permanent="8" :numbers="true" class="max-w-sm mx-auto" />
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li>{{ __('The pink band on top is the upper pad. There are no upper front teeth.') }}</li>
                        <li>{{ __('The 8 teeth below are the lower front teeth. Look at only these.') }}</li>
                        <li>{{ __('The numbers 1 to 4 show the pairs. Pair 1 is in the middle and changes first. Pair 4 is on the corners and changes last.') }}</li>
                    </ul>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('How to check') }}</h2>
                <ol class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 text-sm">
                    @foreach ([__('Keep the cow calm and hold its head still.'), __('Gently lift or lower the lip to see the lower front teeth.'), __('Count the big, dark-edged permanent teeth in the middle.'), __('Match with the pictures below and note the age range.')] as $i => $text)
                        <li class="rounded-lg border border-gray-200 p-4">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-white font-bold">{{ Money::digits($i + 1) }}</span>
                            <p class="mt-2 text-gray-700">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Age timeline') }}</h2>
                <svg viewBox="0 0 580 150" class="mt-4 w-full" role="img" aria-label="{{ __('Age timeline') }}">
                    @foreach ($stages as $i => $st)
                        @php($end = $st['max'] ?? 8)
                        <rect x="{{ $x($st['min']) }}" y="40" width="{{ $x($end) - $x($st['min']) - 2 }}" height="34" rx="4" fill="{{ $colors[$i] }}"/>
                        <text x="{{ ($x($st['min']) + $x($end)) / 2 }}" y="62" text-anchor="middle" font-size="12" font-weight="700" fill="#14301a">{{ $st['worn'] ? '✕' : Money::digits($st['permanent']) }}</text>
                        @if ($chips[$i])
                            <text x="{{ ($x($st['min']) + $x($end)) / 2 }}" y="32" text-anchor="middle" font-size="10" font-weight="700" fill="#9d174d">{{ $chips[$i] }}</text>
                            <path d="M{{ ($x($st['min']) + $x($end)) / 2 }} 36 V40" stroke="#9d174d" stroke-width="1.5"/>
                        @endif
                    @endforeach
                    <text x="30" y="14" font-size="10" fill="#4b5563">{{ __('Permanent teeth') }} ({{ __('number in the bar') }})</text>
                    <path d="M30 90 H550" stroke="#374151" stroke-width="1.5"/>
                    @foreach (range(0, 8) as $y)
                        <path d="M{{ $x($y) }} 86 V94" stroke="#374151" stroke-width="1.5"/>
                        <text x="{{ $x($y) }}" y="110" text-anchor="middle" font-size="11" fill="#374151">{{ Money::digits($y) }}</text>
                    @endforeach
                    <text x="290" y="132" text-anchor="middle" font-size="11" fill="#4b5563">{{ __('Age in years') }}</text>
                </svg>
                <p class="mt-1 text-xs text-gray-500">{{ __('✕ means the teeth are worn down.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Teeth by age') }}</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($stages as $i => $st)
                        <div class="rounded-lg border border-gray-200 p-4 break-inside-avoid">
                            <x-teeth :permanent="$st['permanent']" :worn="$st['worn']" class="h-24 mx-auto max-w-xs" />
                            <div class="mt-3 flex items-start justify-between gap-2">
                                <h3 class="font-bold text-gray-900">{{ __($st['label']) }}</h3>
                                <span class="shrink-0 rounded px-2 py-0.5 text-xs font-bold text-gray-900" style="background: {{ $colors[$i] }}">{{ $range($st) }}</span>
                            </div>
                            <p class="mt-1 text-sm text-gray-600">{{ $descriptions[$i] }}</p>
                            @if ($events[$i])
                                <p class="mt-2 rounded-md bg-pink-50 border-s-4 border-pink-400 px-3 py-1.5 text-sm font-medium text-pink-900">🐄 {{ $events[$i] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Quick rule') }}</h2>
                <div class="mt-4 rounded-lg bg-brand-50 p-4 text-center">
                    <p class="text-lg font-bold text-brand-900">{{ __('Age (years) ≈ permanent teeth ÷ 2 + 1') }}</p>
                    <p class="mt-1 text-sm text-brand-800">{{ __('Example: 4 permanent teeth → 4 ÷ 2 + 1 = 3 years') }}</p>
                </div>
                <table class="mt-4 min-w-full text-sm divide-y divide-gray-100">
                    <thead class="text-gray-500"><tr><th class="py-2 text-start font-medium">{{ __('Permanent teeth') }}</th><th class="py-2 text-start font-medium">{{ __('Age (years) ≈') }}</th></tr></thead>
                    @foreach ([2, 4, 6, 8] as $n)
                        <tr><td class="py-2">{{ Money::digits($n) }}</td><td class="py-2 font-medium">{{ Money::digits($n / 2 + 1) }}</td></tr>
                    @endforeach
                </table>
            </div>

            <div class="bg-amber-50 p-6 shadow-sm sm:rounded-lg border border-amber-200">
                <h2 class="font-semibold text-lg text-amber-900">{{ __('Keep in mind') }}</h2>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-amber-900">
                    <li>{{ __('This is only an estimate. It can be 6 months more or less.') }}</li>
                    <li>{{ __('Deshi cattle may get permanent teeth a little later than Friesian or Jersey. Good feed makes teeth come earlier.') }}</li>
                    <li>{{ __('After the teeth are fully grown, the age is guessed from how worn they are, so ask a vet for old cattle.') }}</li>
                    <li>{{ __('If the cow was bought, ask the seller for the age too.') }}</li>
                    <li>{{ __('Heat and calving times are only a general guide. They change with breed, feed and care.') }}</li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Use it in CowCare') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('When you add a cow, click "Do not know the birth date?" under the birth date. Choose the picture that matches the teeth and CowCare fills in an estimated birth date and marks it as estimated.') }}</p>
                <a href="{{ route('cows.create') }}" class="mt-3 inline-block px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">+ {{ __('Add Cow') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>
