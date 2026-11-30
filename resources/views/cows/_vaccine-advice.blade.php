@php
    $fmt = fn ($d) => \App\Support\Money::digits($d->translatedFormat('d M Y'));
    $digits = fn ($n) => \App\Support\Money::digits($n);
    $info = [
        'fmd' => [
            'name' => __('FMD (kurarog)'),
            'icon' => '🦶',
            'dose' => __('Government vaccine: cow 6 ml, calf 3 ml, under the skin. For KhuraVax or any other, read the dose on its label.'),
            'note' => null,
        ],
        'lsd' => [
            'name' => __('Lumpy skin disease (LSD)'),
            'icon' => '🔴',
            'dose' => __('Government vaccine: 1 ml under the skin. For the vaccine you buy, read the dose written on its label.'),
            'note' => __('Better not to give to a pregnant cow.'),
        ],
    ];
@endphp

@if (count($advice['actionable']))
<div class="rounded-xl border-2 border-gray-200 bg-white p-5 shadow-sm">
    <h3 class="font-semibold text-gray-900">💉 {{ __('Vaccination suggestion') }}</h3>
    <p class="mt-1 text-sm text-gray-600">{{ $cow->name }}: {{ $cow->ageLabel() }} · {{ __('FMD and LSD') }}</p>

    @if ($advice['wait_until'])
        <p class="mt-3 rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-900">
            ⏳ {{ __('A vaccine was given on :date (:title). Keep a gap of 1 month: wait until :until for the next one.', ['date' => $fmt($advice['last_any']->date), 'title' => $advice['last_any']->title, 'until' => $fmt($advice['wait_until'])]) }}
        </p>
    @endif

    <div class="mt-4 grid gap-4 md:grid-cols-2">
        @foreach ($advice['actionable'] as $item)
            @php
                $meta = $info[$item['key']];
                $tone = match ($item['status']) {
                    'overdue' => ['border-red-300 bg-red-50', 'bg-red-600', 'text-red-900'],
                    'soon' => ['border-amber-300 bg-amber-50', 'bg-amber-500', 'text-amber-900'],
                    default => ['border-brand-300 bg-brand-50', 'bg-brand-600', 'text-brand-900'],
                };
                $late = $item['end'] ? (int) $item['end']->diffInDays(now()->startOfDay()) : abs($item['days']);
                $badge = match (true) {
                    $item['status'] === 'overdue' => __('Late by :days days', ['days' => $digits($late)]),
                    $item['first'] && $item['days'] <= 0 => __('Give now'),
                    $item['days'] <= 0 => __('Due now'),
                    default => __('Due in :days days', ['days' => $digits($item['days'])]),
                };
            @endphp
            <div class="rounded-lg border p-4 {{ $tone[0] }}">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-bold {{ $tone[2] }}">{{ $meta['icon'] }} {{ $meta['name'] }}</p>
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-bold text-white {{ $tone[1] }}">{{ $badge }}</span>
                </div>

                <div class="mt-2 space-y-1 text-sm {{ $tone[2] }}">
                    @if ($item['last'])
                        <p>{{ __('Last dose') }}: {{ $fmt($item['last']->date) }} ({{ $item['last']->title }})</p>
                        <p>{{ __('Next') }}: {{ $fmt($item['due']) }}@if ($item['end']) – {{ $fmt($item['end']) }}@endif</p>
                    @elseif ($item['days'] > 0)
                        <p>{{ __('No record yet. The first dose is from :months months of age, about :date.', ['months' => $digits($item['first_months']), 'date' => $fmt($item['due'])]) }}</p>
                    @else
                        <p>{{ __('No record yet. If this vaccine was never given, it is time to give it.') }}</p>
                    @endif

                    @if ($item['suggested']->gt(now()->startOfDay()) && $item['suggested']->gt($item['due']))
                        <p class="font-semibold">⏳ {{ __('Give it on or after :date, to keep 1 month from the other vaccine.', ['date' => $fmt($item['suggested'])]) }}</p>
                    @endif
                </div>

                <div class="mt-3 rounded-md bg-white p-3 text-xs text-gray-700">
                    <p>💉 {{ $meta['dose'] }}</p>
                    @if ($meta['note'])
                        <p class="mt-1 font-semibold text-red-700">🚫 {{ $meta['note'] }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <p class="mt-4 text-xs text-gray-600">⚠️ {{ __('Vaccinate only a healthy cow, in the morning or evening, with the vaccine kept cold. After the dose, add it in "Add record" below: choose Vaccination and the disease it is for, so this page can check it.') }}</p>
    <p class="mt-2 text-sm text-gray-700">{{ __('Other vaccines (anthrax, black quarter, haemorrhagic septicaemia, brucellosis):') }}
        <a href="{{ route('docs.cow-vaccination') }}" target="_blank" rel="noopener" class="font-semibold text-brand-700 underline">{{ __('See the vaccine guide') }} ↗</a></p>
</div>
@endif
