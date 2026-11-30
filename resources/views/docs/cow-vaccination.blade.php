@use('App\Support\Money')
@php
    $n = 0;
    $vaccines = collect([
        [
            'icon' => '🦶', 'name' => __('FMD (kurarog)'), 'id' => 'vaccine-fmd', 'bg' => 'bg-amber-50',
            'about' => __('Foot and mouth disease. Blisters in the mouth and on the hooves, drooling, milk drops.'),
            'first' => __('From 4 months'),
            'repeat' => __('Every 4 to 6 months'),
            'dose' => __('Government vaccine: cow 6 ml, calf 3 ml, under the skin.'),
            'price' => __('Government: 400 taka for a vial of 16 doses.'),
            'products' => [__('KhuraVax (KhuraVax Vet): vials of 5 or 10 doses, about 400 to 700 taka. Our note: 2 ml into the muscle. Always follow the label of the vaccine you buy.')],
            'preg' => [true, __('Pregnant cows: no problem.')],
        ],
        [
            'icon' => '🔴', 'name' => __('Lumpy skin disease (LSD)'), 'id' => 'vaccine-lsd', 'bg' => 'bg-red-50',
            'about' => __('Hard lumps on the skin all over the body, fever, swollen legs, and milk drops. Spread by flies, mosquitoes and ticks.'),
            'first' => __('From 3 months (our farm)'),
            'repeat' => __('Once every year (our farm)'),
            'dose' => __('Government vaccine: 1 ml under the skin. For the vaccine you buy, read the dose written on its label.'),
            'price' => __('Government: 250 taka for a vial of 5 doses.'),
            'products' => [__('Lumpyvax (Bovilis, MSD), 10 doses: about 2350 taka. Under the skin.'), __('Boviline LSD-L, 20 ml: about 2600 taka.')],
            'preg' => [false, __('Better not to give to a pregnant cow.')],
            'image' => ['lsd-vaccines.png', __('LSD vaccines'), __('LSD vaccines in the market: LSD-NDOLL, Bovivax LSD, Boviline LSD-L, Lumpyvax. Read the label of the one you buy.')],
        ],
        [
            'icon' => '🦠', 'name' => __('Anthrax (tarka)'), 'id' => 'vaccine-anthrax', 'bg' => 'bg-red-50',
            'about' => __('Sudden death, bleeding from the nose and mouth. It can spread to people. Never open a cow that died suddenly. Since about 2010 it has been most common in Sirajganj, Pabna and Kushtia.'),
            'first' => __('From 6 months. It can be given from 4 months.'),
            'repeat' => __('Once every year'),
            'dose' => __('Cow: 1 ml under the skin.'),
            'price' => __('Government: 80 taka for a vial of 100 doses.'),
            'products' => [__('Only the government vaccine is available (Livestock Research Institute, Mohakhali). Private anthrax vaccine is not sold.')],
            'preg' => [false, __('Do not give to a pregnant cow. It can cause abortion.')],
            'image' => ['anthrax-vaccine.png', __('Anthrax vaccine bottle'), __('Government anthrax vaccine (100 ml). The label dose for a cow is 1.0 ml, under the skin. Keep at 4 to 8 °C. Shake the bottle well before use.')],
        ],
        [
            'icon' => '💪', 'name' => __('Black quarter (badla)'), 'id' => 'vaccine-black-quarter', 'bg' => 'bg-purple-50',
            'about' => __('Hot painful swelling on the thigh or shoulder, then sudden death. Mostly young cattle.'),
            'first' => __('From 6 months (government list). Our farm gives it from 4 months.'),
            'repeat' => __('Every 6 months. Not needed after 2 years of age, because older cattle rarely get it (our note). The government list covers 6 months to 3 years.'),
            'dose' => __('Cow: 5 ml under the skin.'),
            'price' => __('Government: 40 taka for a vial of 20 doses.'),
            'products' => [],
            'preg' => [true, __('Pregnant cows: no problem.')],
        ],
        [
            'icon' => '🫁', 'name' => __('Haemorrhagic septicaemia (galafola)'), 'id' => 'vaccine-hs', 'bg' => 'bg-blue-50',
            'about' => __('Swollen throat, fever, hard breathing. Comes mostly in the rainy season.'),
            'first' => __('Better from 6 months'),
            'repeat' => __('Every 6 months. In disease-prone areas a calf of 6 months gets half the dose.'),
            'dose' => __('Cow: 2 ml under the skin.'),
            'price' => __('Government: 50 taka for a vial of 50 doses.'),
            'products' => [],
            'preg' => [true, __('Pregnant cows: no problem.')],
        ],
        [
            'icon' => '🩸', 'name' => __('Brucellosis'), 'id' => 'vaccine-brucellosis', 'bg' => 'bg-pink-50',
            'about' => __('Abortion in the last months. Only for female cattle (bokna and gabi), never for bulls. It can infect people. The NDDB guide gives it to female calves at 4 to 8 months, so ask the livestock office before you give it to an adult or pregnant cow. It is not on the government price list.'),
            'first' => __('Female cattle only'),
            'repeat' => __('Once in a lifetime'),
            'dose' => null, 'price' => null, 'products' => [], 'preg' => null,
        ],
    ]);
    $timeline = [
        [__('3 months'), __('LSD')],
        [__('4 months'), __('FMD first dose')],
        [__('6 months'), __('Anthrax and haemorrhagic septicaemia (one per month, keep the gap)')],
        [__('7 months'), __('Black quarter')],
        [__('8 to 10 months'), __('FMD again (4 to 6 months after the first)')],
        [__('After that'), __('FMD every 4 to 6 months. Black quarter and haemorrhagic septicaemia every 6 months. LSD and anthrax once a year.')],
    ];
    $yearPlan = [1 => ['FMD', 'bg-amber-500'], 2 => ['LSD', 'bg-red-600'], 6 => ['FMD', 'bg-amber-500'], 11 => ['FMD', 'bg-amber-500']];
    $months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
    $safe = [
        ['🧾', __('Check the expiry date'), __('Look at the expiry date before you buy the vaccine.')],
        ['🧊', __('Take an ice box when you go to buy'), __('Carry a box with ice to the shop and bring the vaccine home in it. Keep it in the cold box until the moment you use it.')],
        ['☀️', __('Keep it away from sun and light'), __('If the vaccine stays in sunlight or heat, it is spoiled and will not protect the cow.')],
        ['🫙', __('Shake the bottle'), __('Shake the bottle well before you draw the vaccine.')],
        ['🌅', __('Morning or evening'), __('Vaccinate in the morning or in the evening. Never in the strong sun or the heat of midday.')],
        ['⏱️', __('Use within 2 hours of opening'), __('Use the vaccine within 2 hours after you open the bottle. Throw away what is left.')],
        ['💉', __('Use a clean needle'), __('Use a new needle and syringe for each animal, or at least boil them.')],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ __('Vaccination (tika)') }}
            </h2>
            <button type="button" onclick="window.print()" class="text-sm text-gray-700 hover:underline">{{ __('Print') }}</button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('Vaccination (tika) for cattle') }}</h1>
<x-doc-motion :emojis="['💉','🐄','🛡️']" />
                <p class="mt-3 text-gray-700">{{ __('A vaccine teaches the body to fight a disease before it comes. It is the cheapest way to protect the herd, because most of these diseases have no good cure once the cow is sick.') }}</p>
            </div>

            <div class="bg-amber-50 p-6 shadow-sm sm:rounded-lg border border-amber-200">
                <h2 class="font-semibold text-lg text-amber-900">{{ __('About this schedule') }}</h2>
                <p class="mt-2 text-sm text-amber-900">{{ __('The doses, ages and prices below come from the government vaccine list of the Tahirpur Upazila Livestock Office, Sunamganj (updated 31 October 2026), together with our farm notes. Prices change and vaccines are given only while stock lasts, so call the office first. The dose and the time must be set for the animal\'s age and health, on the advice of the livestock officer.') }}
                    <a href="https://dls.tahirpur.sunamganj.gov.bd/pages/static-pages/vaccine-name-and-price-list-iffk06-6ae5e37ee15f5648148c342b" target="_blank" rel="noopener" class="font-semibold underline print:hidden">{{ __('Government list') }} ↗</a></p>
            </div>

            <div class="bg-red-50 p-6 shadow-sm sm:rounded-lg border border-red-200">
                <h2 class="font-semibold text-lg text-red-900">{{ __('Vaccinate only a healthy animal') }}</h2>
                <p class="mt-2 text-sm text-red-900">{{ __('Do not vaccinate a cow or calf that has fever, diarrhoea or is weak. The vaccine will not work well and the animal may get worse. Wait until it is well.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Which vaccines, and when') }}</h2>
                @foreach ([[__('Most important in Bangladesh'), $vaccines->take(2), true], [__('Other vaccines'), $vaccines->skip(2), false]] as [$label, $list, $top])
                    <p class="mt-5 text-sm font-bold {{ $top ? 'text-red-700' : 'text-gray-700' }}">{{ $top ? '⭐ ' : '' }}{{ $label }}</p>
                    <div class="mt-2 space-y-3">
                        @foreach ($list as $v)
                            <div id="{{ $v['id'] }}" class="scroll-mt-4 rounded-lg p-4 {{ $v['bg'] }} {{ $top ? 'border-2 border-red-400' : 'border border-gray-200' }}">
                                <div class="flex items-start gap-3">
                                    <span class="text-3xl">{{ $v['icon'] }}</span>
                                    <div class="min-w-0">
                                        <p class="font-bold text-gray-900">{{ $v['name'] }}</p>
                                        <p class="mt-1 text-sm text-gray-700">{{ $v['about'] }}</p>
                                        <dl class="mt-3 space-y-1 text-sm">
                                            <div class="flex flex-wrap gap-x-2"><dt class="text-gray-500">{{ __('First dose') }}:</dt><dd class="font-semibold text-gray-900">{{ $v['first'] }}</dd></div>
                                            <div class="flex flex-wrap gap-x-2"><dt class="text-gray-500">{{ __('Repeat') }}:</dt><dd class="font-semibold text-gray-900">{{ $v['repeat'] }}</dd></div>
                                            @if ($v['dose'])
                                                <div class="flex flex-wrap gap-x-2"><dt class="text-gray-500">💉 {{ __('Dose') }}:</dt><dd class="font-semibold text-gray-900">{{ $v['dose'] }}</dd></div>
                                            @endif
                                            @if ($v['price'])
                                                <div class="flex flex-wrap gap-x-2"><dt class="text-gray-500">💰 {{ __('Price') }}:</dt><dd class="text-gray-900">{{ $v['price'] }}</dd></div>
                                            @endif
                                        </dl>
                                        @foreach ($v['products'] as $product)
                                            <p class="mt-2 rounded-md bg-white/70 px-3 py-2 text-sm text-gray-700">🏷️ {{ $product }}</p>
                                        @endforeach
                                        @if ($v['preg'])
                                            <p class="mt-2 text-sm font-semibold {{ $v['preg'][0] ? 'text-brand-800' : 'text-red-700' }}">{{ $v['preg'][0] ? '✅' : '🚫' }} {{ $v['preg'][1] }}</p>
                                        @endif
                                        @isset($v['image'])
                                            <figure class="mt-3 rounded-lg bg-white p-3">
                                                <img src="{{ asset('images/docs/'.$v['image'][0]) }}" data-zoom alt="{{ $v['image'][1] }}" class="mx-auto max-h-72 w-auto cursor-zoom-in rounded" loading="lazy">
                                                <figcaption class="mt-2 text-xs text-gray-600">{{ $v['image'][2] }}</figcaption>
                                            </figure>
                                        @endisset
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Where to get the vaccines') }}</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    <li class="flex gap-3 rounded-lg border border-brand-300 bg-brand-50 p-3"><span class="text-2xl">🏛️</span><span class="text-brand-900"><span class="font-bold">{{ __('Upazila Livestock Office') }}</span>: {{ __('You will get the vaccines here.') }}</span></li>
                    <li class="flex gap-3 rounded-lg border border-gray-200 p-3"><span class="text-2xl">🏪</span><span class="text-gray-700"><span class="font-bold">{{ __('Vet pharmacy') }}</span>: {{ __('You may not find them in a vet pharmacy.') }}</span></li>
                    <li class="flex gap-3 rounded-lg border border-gray-200 p-3"><span class="text-2xl">🤝</span><span class="text-gray-700"><span class="font-bold">{{ __('AI worker') }}</span>: {{ __('You can also talk to the local AI worker (artificial insemination worker) and ask.') }}</span></li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Do not give all vaccines together') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('Keep a gap of at least 1 month between one vaccine and the next. Do not give two different vaccines on the same day or in the same week. A combined vaccine could be given together, but a combined vaccine is not available in Bangladesh.') }}</p>

                <p class="mt-4 text-sm font-semibold text-gray-800">{{ __('Example of one year') }}</p>
                <div class="mt-3 overflow-x-auto pb-2">
                    <div class="relative grid min-w-[640px] grid-cols-12 text-center">
                        <div class="absolute inset-x-0 top-[3.25rem] h-1 rounded bg-gray-200"></div>
                        @foreach ($months as $i => $name)
                            @php($hit = $yearPlan[$i + 1] ?? null)
                            <div class="relative flex flex-col items-center">
                                <div class="flex h-10 items-end">
                                    @if ($hit)
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold text-white {{ $hit[1] }}">{{ $hit[0] }}</span>
                                    @endif
                                </div>
                                <span class="mt-1 h-5 w-5 rounded-full border-4 border-white {{ $hit ? $hit[1] : 'bg-gray-300' }}"></span>
                                <span class="mt-1 text-xs {{ $hit ? 'font-bold text-gray-900' : 'text-gray-500' }}">{{ $name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">{{ __('This is only an example. FMD is repeated every 4 to 6 months and LSD once a year. Start from the month that suits your farm and keep the 1 month gap.') }}</p>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('A calf\'s vaccine line') }}</h2>
                <ol class="mt-3 space-y-0">
                    @foreach ($timeline as $i => [$age, $what])
                        <li class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ Money::digits($i + 1) }}</span>
                                @unless ($loop->last)<span class="w-0.5 grow bg-brand-200"></span>@endunless
                            </div>
                            <div class="pb-5">
                                <p class="font-bold text-gray-900">{{ $age }}</p>
                                <p class="text-sm text-gray-700">{{ $what }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('How to give a vaccine safely') }}</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ($safe as [$icon, $title, $text])
                        <li class="rounded-lg border border-gray-200 p-4"><span class="text-2xl">{{ $icon }}</span>
                            <p class="mt-1 font-semibold text-gray-900">{{ $title }}</p>
                            <p class="text-gray-700">{{ $text }}</p></li>
                    @endforeach
                </ul>

                <div class="mt-4 rounded-lg border-2 border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
                    <p class="font-bold">👀 {{ __('More than one cow? Give one first') }}</p>
                    <ol class="mt-2 list-decimal ps-5 space-y-1">
                        <li>{{ __('Vaccinate only 1 cow first.') }}</li>
                        <li>{{ __('Wait 20 minutes and watch if the cow has any bad reaction.') }}</li>
                        <li>{{ __('If the cow is fine, vaccinate all the other cows.') }}</li>
                    </ol>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('After the vaccine') }}</h2>
                <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('A small swelling at the place of the injection and a little tiredness for a day or two are normal.') }}</li>
                    <li>{{ __('Give the cow rest, shade and clean water. Do not work or transport it for a few days.') }}</li>
                    <li>{{ __('Milk may drop a little for a day.') }}</li>
                    <li>{{ __('A large swelling, high fever, shaking, trouble breathing or the cow lying down: call the vet at once.') }}</li>
                    <li>{{ __('The cow is only fully protected about 2 to 3 weeks after the dose.') }}</li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-lg text-gray-900">{{ Money::digits(++$n) }}. {{ __('Pregnant cows and other points') }}</h2>
                <ul class="mt-3 list-disc ps-5 space-y-1 text-sm text-gray-700">
                    <li>{{ __('Pregnant cows can be vaccinated with FMD, black quarter and haemorrhagic septicaemia. Do not give anthrax to a pregnant cow, because it can cause abortion. It is better not to give the LSD vaccine in pregnancy either.') }}</li>
                    <li>{{ __('Brucellosis is only for female cattle. Never give it to a bull.') }}</li>
                    <li>{{ __('It is common advice to deworm 1 to 2 weeks before vaccination, so the cow can build good protection. This is a common farm practice, not a strict rule.') }}</li>
                    <li>{{ __('Vaccinate the whole herd together, so the disease cannot come in through one unvaccinated animal.') }}</li>
                </ul>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg print:hidden">
                <h2 class="font-semibold text-lg text-gray-900">{{ __('Keep the record in CowCare') }}</h2>
                <p class="mt-2 text-sm text-gray-700">{{ __('Open the cow\'s page, press "Add record" and choose Vaccination. Write the vaccine name and the date, so you know when the next one is due.') }}</p>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('cows.index') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Cows') }}</a>
                    <a href="{{ route('docs.cow-deworming') }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-sm font-semibold text-gray-700">{{ __('Worms (krimi) in cattle and how to treat them') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
