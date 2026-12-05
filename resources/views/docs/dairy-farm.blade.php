@use('App\Support\Money')
@php
    $ft = fn ($v) => Money::digits($v).' '.__('ft');
    $inch = fn ($v) => Money::digits($v).' '.__('inch');
    $steps = [
        ['📍', __('Choose the place'), __('Make the farm on high ground where water does not stand. Let plenty of light and air come in.'), []],
        ['🧭', __('Direction of the shed'), __('It is best to build the shed facing north to south. Then less direct sun comes in and the cows stay comfortable.'), []],
        ['🐄', __('Space for each milking cow'), __('A grown milking cow needs a stall of at least 4 ft wide and 13 ft long.'), [__('Width') => $ft(4), __('Length') => $ft(13)]],
        ['🥣', __('Size of the feed manger'), __('The bottom of the manger must have no corners. Make it round (curved), so that it is easy to clean.'), [__('Length') => $ft(4), __('Width') => $ft('2.5'), __('Depth') => $ft('1.5'), __('Height') => $ft(2)]],
        ['🛤️', __('Walking lanes'), __('Keep the lane behind the cows at least 2 ft wide. Keep a lane 3 ft wide in front of the manger to carry the feed.'), [__('Behind the cows') => $ft(2), __('In front of the manger') => $ft(3)]],
        ['🏠', __('Height of the roof'), __('The roof of the farm must be at least 12 ft high.'), [__('Height') => $ft(12)]],
        ['📐', __('Slope of the floor'), __('Keep a slope of 5 inch, so that urine and water run easily into the drain.'), [__('Slope') => $inch(5)]],
        ['🚰', __('Drainage'), __('It is good to keep the drain 8 inch wide and 3 inch deep.'), [__('Width') => $inch(8), __('Depth') => $inch(3)]],
        ['🐮', __('A separate pen for calves'), __('Keep a space of 3 ft by 6 ft beside the cows for each calf.'), [__('Width') => $ft(3), __('Length') => $ft(6)]],
        ['🌬️', __('Surroundings of the farm'), __('Keep all sides of the farm open, so that the wind can come and go.'), []],
    ];
    $cols = ['border-brand-200 bg-brand-50', 'border-amber-200 bg-amber-50', 'border-sky-200 bg-sky-50', 'border-rose-200 bg-rose-50', 'border-violet-200 bg-violet-50'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Build a dairy farm to the right size') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('Build a dairy farm to the right size') }}</h1>
                <x-doc-motion :emojis="['🏠','🐄','📐']" />
                <p class="mt-3 text-gray-700">{{ __('The right place and the right measures make the cows comfortable, keep the shed clean and dry, and make the daily work easier. These are the sizes for a dairy cow farm.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">📐 {{ __('The shed seen from above') }}</h2>
                <svg viewBox="0 0 600 250" class="mt-4 w-full" role="img" aria-label="{{ __('The shed seen from above') }}">
                    @php $u = 26; $x0 = 20; $y0 = 60; $h = 4 * $u; @endphp
                    <rect x="{{ $x0 }}" y="{{ $y0 }}" width="{{ 3 * $u }}" height="{{ $h }}" fill="#f3f4f6" stroke="#9ca3af"/>
                    <rect x="{{ $x0 + 3 * $u }}" y="{{ $y0 }}" width="{{ 2.5 * $u }}" height="{{ $h }}" fill="#fde68a" stroke="#b45309" stroke-width="2"/>
                    <rect x="{{ $x0 + 5.5 * $u }}" y="{{ $y0 }}" width="{{ 13 * $u }}" height="{{ $h }}" fill="#ecfccb" stroke="#4caf30" stroke-width="2"/>
                    <rect x="{{ $x0 + 18.5 * $u }}" y="{{ $y0 }}" width="{{ 2 * $u }}" height="{{ $h }}" fill="#f3f4f6" stroke="#9ca3af"/>
                    <text x="{{ $x0 + 12 * $u }}" y="{{ $y0 + 66 }}" text-anchor="middle" font-size="40">🐄</text>
                    <text x="{{ $x0 + 1.5 * $u }}" y="{{ $y0 + 50 }}" text-anchor="middle" font-size="11" fill="#374151">{{ __('Feed lane') }}</text>
                    <text x="{{ $x0 + 4.25 * $u }}" y="{{ $y0 + 50 }}" text-anchor="middle" font-size="11" fill="#92400e">{{ __('Manger') }}</text>
                    <text x="{{ $x0 + 19.5 * $u }}" y="{{ $y0 + 50 }}" text-anchor="middle" font-size="11" fill="#374151">{{ __('Back lane') }}</text>
                    @foreach ([[0, 3, $ft(3)], [3, 2.5, $ft('2.5')], [5.5, 13, $ft(13)], [18.5, 2, $ft(2)]] as [$from, $len, $label])
                        <path d="M{{ $x0 + $from * $u + 2 }} {{ $y0 - 12 }} H{{ $x0 + ($from + $len) * $u - 2 }}" stroke="#374151" stroke-width="1.5"/>
                        <path d="M{{ $x0 + $from * $u + 2 }} {{ $y0 - 17 }} v10 M{{ $x0 + ($from + $len) * $u - 2 }} {{ $y0 - 17 }} v10" stroke="#374151" stroke-width="1.5"/>
                        <text x="{{ $x0 + ($from + $len / 2) * $u }}" y="{{ $y0 - 22 }}" text-anchor="middle" font-size="12" font-weight="700" fill="#111827">{{ $label }}</text>
                    @endforeach
                    <path d="M{{ $x0 + 21 * $u + 14 }} {{ $y0 + 2 }} v{{ $h - 4 }}" stroke="#374151" stroke-width="1.5"/>
                    <path d="M{{ $x0 + 21 * $u + 9 }} {{ $y0 + 2 }} h10 M{{ $x0 + 21 * $u + 9 }} {{ $y0 + $h - 2 }} h10" stroke="#374151" stroke-width="1.5"/>
                    <text x="{{ $x0 + 21 * $u + 24 }}" y="{{ $y0 + $h / 2 + 4 }}" font-size="12" font-weight="700" fill="#111827">{{ $ft(4) }}</text>
                    <text x="300" y="{{ $y0 + $h + 34 }}" text-anchor="middle" font-size="11" fill="#6b7280">{{ __('One stall for one milking cow. The picture is not exactly to scale.') }}</text>
                </svg>
            </div>

            @foreach ($steps as $i => [$icon, $title, $text, $sizes])
                <div class="rounded-xl border-2 p-5 shadow-sm {{ $cols[$i % count($cols)] }}">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-600 font-bold text-white">{{ Money::digits($i + 1) }}</span>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-bold text-gray-900">{{ $title }}</h2>
                            @if ($text)<p class="mt-1 text-sm text-gray-800">{{ $text }}</p>@endif
                            @if ($sizes)
                                <div class="mt-2 flex flex-wrap gap-2 text-sm">
                                    @foreach ($sizes as $label => $value)
                                        <span class="rounded-lg bg-white px-3 py-1.5 shadow-sm"><span class="text-gray-500">{{ $label }}:</span> <span class="font-bold text-gray-900">{{ $value }}</span></span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <span class="text-3xl" aria-hidden="true">{{ $icon }}</span>
                    </div>
                </div>
            @endforeach

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">📋 {{ __('All the measures at a glance') }}</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-100">
                        <thead class="text-gray-500"><tr>
                            <th class="py-2 text-start font-medium">{{ __('Part') }}</th>
                            <th class="py-2 text-start font-medium">{{ __('Measure') }}</th>
                        </tr></thead>
                        @foreach ([
                            [__('Stall for one milking cow'), $ft(4).' × '.$ft(13)],
                            [__('Feed manger'), __('Length').' '.$ft(4).', '.__('Width').' '.$ft('2.5').', '.__('Depth').' '.$ft('1.5').', '.__('Height').' '.$ft(2)],
                            [__('Lane behind the cows'), $ft(2)],
                            [__('Lane in front of the manger'), $ft(3)],
                            [__('Roof height'), __('At least').' '.$ft(12)],
                            [__('Floor slope'), $inch(5)],
                            [__('Drain'), __('Width').' '.$inch(8).', '.__('Depth').' '.$inch(3)],
                            [__('Pen for one calf'), $ft(3).' × '.$ft(6)],
                        ] as [$part, $measure])
                            <tr><td class="py-2 pe-3 font-semibold text-gray-900">{{ $part }}</td><td class="py-2 text-gray-700">{{ $measure }}</td></tr>
                        @endforeach
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Related guides') }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('docs.cow-care') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Care of the dairy cow (gabi)') }}</a>
                    <a href="{{ route('docs.farm-flies') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Flies and mosquitoes on the farm') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
