@props(['from', 'to', 'extra' => null])

@php
    $presets = [
        __('This month') => [now()->startOfMonth(), now()->endOfMonth()],
        __('Last month') => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
        __('This year') => [now()->startOfYear(), now()->endOfYear()],
    ];
@endphp

<form method="GET" class="bg-white p-4 shadow-sm sm:rounded-lg flex flex-wrap items-end gap-3 text-sm print:hidden">
    <div><label class="block text-gray-600 mb-1">{{ __('From') }}</label><input type="date" name="from" value="{{ $from }}" class="rounded-md border-gray-300"></div>
    <div><label class="block text-gray-600 mb-1">{{ __('To') }}</label><input type="date" name="to" value="{{ $to }}" class="rounded-md border-gray-300"></div>
    {!! $extra !!}
    <x-primary-button>{{ __('Show') }}</x-primary-button>
    <div class="flex gap-3 ms-auto">
        @foreach ($presets as $label => [$f, $t])
            <a class="text-brand-700 hover:underline" href="{{ request()->url() }}?from={{ $f->toDateString() }}&to={{ $t->toDateString() }}">{{ $label }}</a>
        @endforeach
        <button type="button" onclick="window.print()" class="text-gray-700 hover:underline">{{ __('Print') }}</button>
    </div>
</form>
