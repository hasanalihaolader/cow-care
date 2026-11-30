@use('App\Support\Money')
@php
    $n = 0;
    $signs = [
        ['🌡️', __('Fever'), __('High fever for 2 to 3 days, then the animal stops eating.')],
        ['💧', __('Drooling'), __('Thick, stringy saliva hangs from the mouth. The animal smacks its lips.')],
        ['👅', __('Blisters in the mouth'), __('Blisters on the tongue, gums and lips. They burst and leave raw sores.')],
        ['🦶', __('Sore feet'), __('Blisters between the toes and on the hoof edge. The animal limps or will not stand.')],
        ['🥛', __('Less milk'), __('Milk drops fast. Blisters can also come on the teats.')],
        ['🐮', __('Calves'), __('Young calves can die suddenly, even before the blisters show.')],
    ];
    $washes = [
        [__('Citric acid (1%)'), __('10 g in 1 litre of clean water'), __('Mouth and feet')],
        [__('Alum (fitkiri)'), __('10 g in 1 litre of clean water'), __('Mouth')],
        [__('Potassium permanganate (very weak)'), __('Only enough to make the water pale pink (about 1 g in 10 litres)'), __('Mouth and feet')],
    ];
    $feed = [
        ['🌿', __('Soft green grass, cut small')],
        ['🥣', __('Soft mash or rice gruel, a little at a time')],
        ['🍯', __('Molasses (chitagur) in clean water for energy')],
        ['💦', __('Plenty of clean drinking water')],
    ];
    $callVet = [
        __('The animal does not drink water.'),
        __('A calf is weak or has stopped drinking milk.'),
        __('Maggots, a bad smell or pus in the foot sores.'),
        __('A pregnant cow aborts or a cow gets very weak.'),
        __('The fever does not go down after 3 days.'),
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>
                <a href="{{ route('docs.treatment') }}" class="text-gray-400 hover:text-gray-600">{{ __('Treatment (chikitsha)') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('FMD (kurarog)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('FMD (kurarog): treatment and care') }}</h1>
<x-doc-motion :emojis="['🐄','🦠','🩺']" />
                <p class="mt-3 text-gray-700">{{ __('Foot and mouth disease is caused by a virus. It is a serious disease that spreads very fast between cattle, goats and sheep.') }}</p>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">{{ __('There is no medicine for the FMD virus') }}</h2>
                <p class="mt-2 text-sm text-red-900">{{ __('It is a virus disease, so no medicine cures it. The disease needs 20 to 25 days to finish. Treatment is care: keep the sores clean, treat the fever, give soft food and water, and stop the disease spreading.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg border-s-4 border-amber-500">
                <h2 class="font-semibold text-lg text-gray-900">🏚️ {{ __('The real picture on a farm') }}</h2>
                <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('When a cow gets FMD, her milk can fall to about half. It does not come back to what it was before.') }}</li>
                    <li>{{ __('Farm note: a calf has only about a 10 to 20 percent chance to survive this disease.') }}</li>
                    <li>{{ __('So prevention matters most. If your cows do not have FMD yet, give the FMD vaccine now.') }}
                        <a href="{{ route('docs.cow-vaccination') }}#vaccine-fmd" class="font-semibold text-brand-700 underline">{{ __('FMD vaccine: dose, price and when') }} ↗</a></li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Signs of FMD') }}</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ($signs as [$icon, $title, $text])
                        <li class="rounded-lg border border-gray-200 p-4"><span class="text-2xl">{{ $icon }}</span>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p></li>
                    @endforeach
                </ul>
                @include('docs.treatment._fmd-figures')
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('First steps, today') }}</h2>
                <ol class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ([
                        __('Separate the sick animal at once, in a shaded, dry place away from the others. If needed, hang a mosquito net (mosari) over it.'),
                        __('Stop all movement of animals, people and vehicles in and out of the farm.'),
                        __('Take the sick cow out to a separate place. Then wash the cowshed (goal ghor) well with potash (potassium permanganate) water and clean it.'),
                        __('Use separate buckets, tools and boots for the sick animals. Handle the healthy ones first.'),
                        __('Keep mosquitoes and flies away: spray Finish around the animal\'s place and keep it on dry ground.'),
                        __('Give clean water and soft feed (see below).'),
                    ] as $i => $step)
                        <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ Money::digits($i + 1) }}</span><span>{{ $step }}</span></li>
                    @endforeach
                </ol>
                <p class="mt-3 text-sm"><a href="{{ route('docs.farm-flies') }}" class="font-semibold text-brand-700 underline">🪰 {{ __('How to drive flies and mosquitoes out of the farm') }} ↗</a></p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Watch the fever') }}</h2>
                <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('Check if the cow has a fever every day.') }}</li>
                    <li>{{ __('If there is a fever, treat the fever quickly. Farm note: then the sores are much less likely to come.') }}</li>
                    <li>{{ __('If the cow cannot eat tablets because of the mouth sores, give an injection through the vet.') }}</li>
                </ul>
                <a href="{{ route('docs.treatment-fever') }}" class="mt-3 inline-flex items-center gap-2 rounded-md bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600 print:hidden">🌡️ {{ __('How to check and treat fever') }} ↗</a>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Mouth sores') }}</h2>
                <ol class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ([
                        __('Wash the mouth with baking soda (khabar soda) mixed in water.'),
                        __('Then put medicine on the sores: crush a Riboson tablet to a fine powder and put it on, or put Apthocare on.'),
                        __('Wash and put the medicine 3 to 4 times a day.'),
                    ] as $i => $step)
                        <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ Money::digits($i + 1) }}</span><span>{{ $step }}</span></li>
                    @endforeach
                </ol>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div class="rounded-lg border border-gray-200 p-4">
                        <img src="{{ asset('images/docs/riboson.jpg') }}" data-zoom alt="Riboson" class="mx-auto h-40 w-auto cursor-zoom-in rounded" loading="lazy">
                        <h3 class="mt-2 font-bold text-gray-900">Riboson 5 mg {{ __('tablet') }}</h3>
                        <p class="text-xs text-gray-500">Jayson Pharmaceuticals Ltd.</p>
                        <p class="mt-2 text-sm text-gray-700">{{ __('Riboflavin (vitamin B2) 5 mg. It is a human tablet. Its label is for vitamin B2 deficiency, such as sore corners of the mouth and a sore tongue. Farm note: people use the same medicine for mouth sores, so we put the crushed tablet on the sore.') }}</p>
                        <a href="https://medex.com.bd/brands/13614/riboson-5-mg-tablet" target="_blank" rel="noopener" class="mt-2 inline-block text-sm text-brand-700 hover:underline print:hidden">🔗 {{ __('Product page') }} ↗</a>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4">
                        <img src="{{ asset('images/docs/apthocare.jpg') }}" data-zoom alt="Apthocare" class="mx-auto h-40 w-auto cursor-zoom-in rounded" loading="lazy">
                        <h3 class="mt-2 font-bold text-gray-900">Apthocare {{ __('powder') }}</h3>
                        <p class="text-xs text-gray-500">{{ __('Marketed by Square Pharmaceuticals, Agrovet Division · 100 g') }}</p>
                        <p class="mt-2 text-sm text-gray-700">{{ __('Each 100 g has vitamin C 200 mg, potassium iodate 100 mg and glutamic acid 50 mg. The pack says it is for mouth sores (aphthous lesions), drooling, and the after effects of FMD that lead to infertility and panting.') }}</p>
                        <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-gray-700">
                            <li>{{ __('By mouth: 25 g, three times a day, for 5 to 7 days (cattle).') }}</li>
                            <li>{{ __('For tongue sores: put it gently on the surface of the tongue, three times a day.') }}</li>
                            <li>{{ __('Withdrawal period: nil. Store below 30 °C, dry, away from light.') }}</li>
                        </ul>
                        <a href="https://www.squarepharma.com.bd/product-details.php?pid=469" target="_blank" rel="noopener" class="mt-2 inline-block text-sm text-brand-700 hover:underline print:hidden">🔗 {{ __('Product page') }} ↗</a>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Foot sores') }}</h2>
                <ol class="mt-3 space-y-2 text-sm text-gray-700">
                    @foreach ([
                        __('Mix potassium permanganate in water until it is pale pink, and wash the foot very well.'),
                        __('Put Nebanol powder on the sore, or spray Protex-G.'),
                        __('Then spray Finish around the sore, so that flies and mosquitoes do not sit on it.'),
                        __('Wash and put the medicine 3 to 4 times a day.'),
                    ] as $i => $step)
                        <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ Money::digits($i + 1) }}</span><span>{{ $step }}</span></li>
                    @endforeach
                </ol>
                <p class="mt-3 text-sm"><a href="{{ route('docs.farm-flies') }}" class="font-semibold text-brand-700 underline">🪰 {{ __('How to drive flies and mosquitoes out of the farm') }} ↗</a></p>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div class="rounded-lg border border-gray-200 p-4">
                        <img src="{{ asset('images/docs/nebanol.jpg') }}" data-zoom alt="Nebanol" class="mx-auto h-40 w-auto cursor-zoom-in rounded" loading="lazy">
                        <h3 class="mt-2 font-bold text-gray-900">Nebanol {{ __('powder') }}</h3>
                        <p class="text-xs text-gray-500">Square Pharmaceuticals PLC · 10 g</p>
                        <p class="mt-2 text-sm text-gray-700">{{ __('Neomycin 5 mg + bacitracin zinc 250 IU in each gram. An antibiotic dusting powder for the skin, a human product. The label says a light dusting up to 4 times a day, and not for large open wounds.') }}</p>
                        <a href="https://medex.com.bd/brands/18058/nebanol-5-mg-topical-powder" target="_blank" rel="noopener" class="mt-2 inline-block text-sm text-brand-700 hover:underline print:hidden">🔗 {{ __('Product page') }} ↗</a>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4">
                        <img src="{{ asset('images/docs/protex-g.jpg') }}" data-zoom alt="Protex-G" class="mx-auto h-40 w-auto cursor-zoom-in rounded" loading="lazy">
                        <h3 class="mt-2 font-bold text-gray-900">Protex-G {{ __('spray') }}</h3>
                        <p class="text-xs text-gray-500">{{ __('Marketed by Geevet Remedies, Gujarat, India') }}</p>
                        <p class="mt-2 text-sm text-gray-700">{{ __('The can says: wound healing antiseptic spray with fly repellent properties. It is a veterinary ayurvedic (herbal) product. The ingredients and the dose are not on the front of the can, so read the back of the pack.') }}</p>
                    </div>
                </div>

                <p class="mt-4 rounded-md border-s-4 border-amber-500 bg-amber-50 px-3 py-2 text-sm text-amber-900">⚠️ {{ __('Finish is a household insect spray, not a wound medicine. Spray it around the sore from a distance, not into the mouth or eyes, and not so much that the sore gets wet with it. If the sore looks worse after the spray, stop and ask the vet.') }}
                    <a href="{{ route('docs.farm-flies') }}" class="font-semibold underline">{{ __('Other ways to drive flies and mosquitoes away') }} ↗</a></p>
                <p class="mt-3 rounded-md border-s-4 border-red-500 bg-red-50 px-3 py-2 text-sm text-red-900">⚠️ {{ __('Do not make the potassium permanganate strong. One page says 1%, which is far too strong and burns the sores. The water should be only pale pink.') }}</p>

                <details class="mt-4 text-sm">
                    <summary class="cursor-pointer font-semibold text-gray-700">{{ __('Other washes from other sources') }}</summary>
                    <table class="mt-3 min-w-full divide-y divide-gray-100">
                        <thead class="text-gray-500">
                            <tr>
                                <th class="py-2 text-start font-medium">{{ __('Solution') }}</th>
                                <th class="py-2 text-start font-medium">{{ __('How to make it') }}</th>
                                <th class="py-2 text-start font-medium">{{ __('Use for') }}</th>
                            </tr>
                        </thead>
                        @foreach ($washes as [$name, $how, $use])
                            <tr>
                                <td class="py-2 pe-3 font-semibold text-gray-900">{{ $name }}</td>
                                <td class="py-2 pe-3 text-gray-700">{{ $how }}</td>
                                <td class="py-2 text-gray-700">{{ $use }}</td>
                            </tr>
                        @endforeach
                    </table>
                </details>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Feeding a sick animal') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('The mouth is sore, so hard dry straw and grain hurt. Give soft food, a little and often.') }}</p>
                <ul class="mt-3 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
                    @foreach ($feed as [$icon, $text])
                        <li class="rounded-lg border border-gray-200 p-3 text-center"><span class="text-3xl">{{ $icon }}</span><p class="mt-1 text-gray-700">{{ $text }}</p></li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Milk from a sick cow') }}</h2>
                <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('Milk the sick cow last, and wash your hands after.') }}</li>
                    <li>{{ __('Boil the milk well before anyone drinks it, and do not give it raw to calves.') }}</li>
                    <li>{{ __('Be gentle with sore teats. Ask the vet if the teats have blisters.') }}</li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Stop it spreading') }}</h2>
                <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('Wash the shed floor, feeding troughs and tools with a washing soda solution (4 kg in 100 litres of water) or a citric acid solution (200 g in 100 litres). Wash off the mud and dung first.') }}</li>
                    <li>{{ __('Every day, wash the shed floor with potash (potassium permanganate) water until the FMD outbreak is over.') }}</li>
                    <li>{{ __('Bury or burn the old bedding and leftover feed of the sick animals.') }}</li>
                    <li>{{ __('Wash your hands, clothes and boots after you touch a sick animal.') }}</li>
                </ul>
                <p class="mt-3 text-xs text-gray-500">{{ __('These are common guidance amounts. Confirm them with the Upazila Livestock Office.') }}</p>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">⚠️ {{ __('Call the vet at once if') }}</h2>
                <ul class="mt-2 list-disc ps-5 space-y-1 text-sm text-red-900">
                    @foreach ($callVet as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('After it is over') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('Sores heal in about 1 to 2 weeks, but the cow stays weak and gives less milk for a while. A cow can catch FMD again, so vaccinate the healthy animals on time. Never vaccinate a sick animal.') }}</p>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('docs.cow-vaccination') }}#vaccine-fmd" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Vaccination (tika) for cattle') }}</a>
                    <a href="{{ route('docs.farm-flies') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Flies and mosquitoes on the farm') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
