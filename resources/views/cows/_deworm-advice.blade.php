@php
    $tone = match ($advice['status']) {
        'overdue' => ['border-red-300 bg-red-50', 'text-red-900', 'bg-red-600'],
        'soon' => ['border-amber-300 bg-amber-50', 'text-amber-900', 'bg-amber-500'],
        default => ['border-brand-300 bg-brand-50', 'text-brand-900', 'bg-brand-600'],
    };
    $days = abs($advice['days']);
    $when = match (true) {
        $advice['days'] < 0 => __('Overdue by :days days', ['days' => \App\Support\Money::digits($days)]),
        $advice['days'] === 0 => __('Due today'),
        default => __('Due in :days days', ['days' => \App\Support\Money::digits($days)]),
    };
@endphp

<div class="rounded-xl border-2 p-5 shadow-sm {{ $tone[0] }}">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="font-semibold {{ $tone[1] }}">💊 {{ __('Deworming suggestion') }}</h3>
        <span class="rounded-full px-3 py-0.5 text-xs font-bold text-white {{ $tone[2] }}">{{ $when }}</span>
    </div>

    <p class="mt-2 text-sm {{ $tone[1] }}">
        {{ $cow->name }}: {{ $cow->ageLabel() }} ·
        <span class="font-semibold">{{ $advice['stage'] === 'calf' ? __('Heifer calf plan (bokna bachur)') : __('Adult cow plan') }}</span>
    </p>

    @if ($advice['no_record'])
        <p class="mt-2 text-sm {{ $tone[1] }}">{{ __('There is no dewormer record yet, so this is the first step of the plan.') }}</p>
    @elseif ($advice['last'])
        <p class="mt-2 text-sm {{ $tone[1] }}">{{ __('Last dose') }}: {{ \App\Support\Money::digits($advice['last']->date->translatedFormat('d M Y')) }} ({{ $advice['last']->title }})</p>
    @endif

    <div class="mt-3 rounded-lg bg-white p-4 text-sm">
        <p class="font-bold text-gray-900">{{ __('Next') }}: {{ $advice['title'] }} <span class="font-normal text-gray-500">· {{ __('on or about') }} {{ \App\Support\Money::digits($advice['due']->translatedFormat('d M Y')) }}</span></p>
        <ul class="mt-2 space-y-1">
            @foreach ($advice['medicines'] as [$name, $dose])
                <li class="flex justify-between gap-3"><span class="text-gray-700">{{ $name }}</span><span class="font-semibold text-gray-900">{{ $dose ?? '—' }}</span></li>
            @endforeach
        </ul>
        @if ($advice['weight'])
            <p class="mt-2 text-xs text-gray-500">{{ __('Dose is worked out from the weight on file: :kg kg. Weigh again if it is old.', ['kg' => \App\Support\Money::digits($advice['weight'] + 0)]) }}</p>
        @else
            <p class="mt-2 text-xs text-gray-500">{{ __('Add the cow\'s weight to see the dose.') }}</p>
        @endif
        @if ($advice['note'])
            <p class="mt-2 text-xs text-amber-700">{{ $advice['note'] }}</p>
        @endif
    </div>

    <p class="mt-3 text-xs {{ $tone[1] }}">⚠️ {{ __('Give it only if the cow is healthy: it eats, drinks, chews cud and has no fever. After the dose, add it in "Add record" below.') }}</p>
    <a href="{{ route('docs.cow-deworming') }}#{{ $advice['anchor'] }}" target="_blank" rel="noopener" class="mt-2 inline-block text-sm font-semibold underline {{ $tone[1] }}">{{ __('See the full plan') }} ↗</a>
</div>
