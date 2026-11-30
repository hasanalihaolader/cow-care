@props(['data'])

@php($max = max(1, $data->max(fn ($m) => max($m['income'], $m['expense']))))

<div class="flex items-end gap-2 h-48">
    @foreach ($data as $m)
        <div class="flex-1 flex flex-col items-center justify-end h-full min-w-0">
            <div class="flex items-end gap-0.5 w-full h-full justify-center">
                <div class="w-1/2 max-w-4 bg-brand-500 rounded-t" style="height: {{ $m['income'] / $max * 100 }}%" title="{{ __('Income') }}: {{ \App\Support\Money::format($m['income']) }}"></div>
                <div class="w-1/2 max-w-4 bg-red-400 rounded-t" style="height: {{ $m['expense'] / $max * 100 }}%" title="{{ __('Expense') }}: {{ \App\Support\Money::format($m['expense']) }}"></div>
            </div>
            <span class="mt-1 text-xs text-gray-500 truncate">{{ $m['label'] }}</span>
        </div>
    @endforeach
</div>
<div class="mt-3 flex gap-4 text-xs text-gray-600">
    <span class="flex items-center gap-1"><i class="inline-block w-3 h-3 rounded bg-brand-500"></i>{{ __('Income') }}</span>
    <span class="flex items-center gap-1"><i class="inline-block w-3 h-3 rounded bg-red-400"></i>{{ __('Expense') }}</span>
</div>
