@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Reports') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('reports._tabs')

            <form method="GET" class="bg-white p-4 shadow-sm sm:rounded-lg flex flex-wrap items-end gap-3 text-sm print:hidden" x-data="{ mode: '{{ $mode }}' }">
                <div>
                    <label class="block text-gray-600 mb-1">{{ __('Report type') }}</label>
                    <select name="mode" x-model="mode" class="rounded-md border-gray-300">
                        <option value="monthly">{{ __('Monthly') }}</option>
                        <option value="yearly">{{ __('Yearly') }}</option>
                        <option value="all">{{ __('All time') }}</option>
                    </select>
                </div>
                <div x-show="mode !== 'all'">
                    <label class="block text-gray-600 mb-1">{{ __('Year') }}</label>
                    <select name="year" class="rounded-md border-gray-300">
                        @foreach (range(now()->year + 1, now()->year - 6) as $y)
                            <option value="{{ $y }}" @selected($y === $year)>{{ Money::digits($y) }}</option>
                        @endforeach
                    </select>
                </div>
                <div x-show="mode === 'monthly'">
                    <label class="block text-gray-600 mb-1">{{ __('Month') }}</label>
                    <select name="month" class="rounded-md border-gray-300">
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" @selected($m === $month)>{{ \Illuminate\Support\Carbon::create(2000, $m, 1)->translatedFormat('F') }}</option>
                        @endforeach
                    </select>
                </div>
                <x-primary-button>{{ __('Show') }}</x-primary-button>
                <button type="button" onclick="window.print()" class="ms-auto text-gray-700 hover:underline">{{ __('Print') }}</button>
            </form>

            <div class="hidden print:block statement-head">
                <h1>{{ __('Category Report') }}</h1>
                <p class="company">{{ config('app.name') }}</p>
                <p>{{ $title }}</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-3 print:hidden">
                <x-stat :label="__('Total Income')" :value="Money::format($breakdown['income']['sum'])" tone="green" />
                <x-stat :label="__('Total Expense')" :value="Money::format($breakdown['expense']['sum'])" tone="red" />
                <x-stat :label="$net >= 0 ? __('Profit') : __('Loss')" :value="Money::format(abs($net))" :tone="$net >= 0 ? 'green' : 'red'" />
            </div>

            <p class="text-sm text-gray-600 print:hidden">{{ __('Period') }}: <span class="font-medium">{{ $title }}</span></p>

            <div class="statement bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-start font-medium">{{ __('Category') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Entries') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Income') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Expense') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Share') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach (['income' => __('Income Categories'), 'expense' => __('Expense Categories')] as $type => $heading)
                            <tr class="opening-row bg-gray-50 font-semibold"><td colspan="5" class="px-4 py-2">{{ $heading }}</td></tr>
                            @foreach ($breakdown[$type]['rows'] as $row)
                                <tr class="{{ $row['count'] === 0 ? 'text-gray-400' : '' }}">
                                    <td class="px-4 py-2 ps-8">{{ $row['name'] }}</td>
                                    <td class="px-4 py-2 text-end">{{ Money::digits($row['count']) }}</td>
                                    <td class="px-4 py-2 text-end text-brand-700">{{ $type === 'income' ? Money::format($row['total']) : '' }}</td>
                                    <td class="px-4 py-2 text-end text-red-600">{{ $type === 'expense' ? Money::format($row['total']) : '' }}</td>
                                    <td class="px-4 py-2 text-end">{{ Money::digits($row['percent']) }}%</td>
                                </tr>
                            @endforeach
                            <tr class="total-row bg-gray-50 font-semibold">
                                <td class="px-4 py-2">{{ __('Total') }}</td>
                                <td class="px-4 py-2 text-end">{{ Money::digits($breakdown[$type]['count']) }}</td>
                                <td class="px-4 py-2 text-end">{{ $type === 'income' ? Money::format($breakdown[$type]['sum']) : '' }}</td>
                                <td class="px-4 py-2 text-end">{{ $type === 'expense' ? Money::format($breakdown[$type]['sum']) : '' }}</td>
                                <td></td>
                            </tr>
                        @endforeach
                        <tr class="grand-row bg-gray-50 font-semibold">
                            <td colspan="4" class="px-4 py-3">{{ $net >= 0 ? __('Profit') : __('Loss') }}</td>
                            <td class="px-4 py-3 text-end whitespace-nowrap">{{ Money::format(abs($net)) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if ($matrix)
                <div class="statement bg-white shadow-sm sm:rounded-lg overflow-x-auto" style="break-before: page">
                    <h3 class="font-semibold text-gray-800 p-4 pb-2">{{ __('Month-by-month by category') }} — {{ $title }}</h3>
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2 text-start font-medium">{{ __('Category') }}</th>
                                @foreach (range(1, 12) as $m)
                                    <th class="px-3 py-2 text-end font-medium">{{ \Illuminate\Support\Carbon::create(2000, $m, 1)->translatedFormat('M') }}</th>
                                @endforeach
                                <th class="px-3 py-2 text-end font-medium">{{ __('Total') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach (['income' => __('Income Categories'), 'expense' => __('Expense Categories')] as $type => $heading)
                                <tr class="opening-row bg-gray-50 font-semibold"><td colspan="14" class="px-3 py-2">{{ $heading }}</td></tr>
                                @foreach ($matrix[$type] as $row)
                                    <tr class="{{ $row['total'] == 0 ? 'text-gray-400' : '' }}">
                                        <td class="px-3 py-1.5 ps-6 whitespace-nowrap">{{ $row['name'] }}</td>
                                        @foreach ($row['months'] as $v)
                                            <td class="px-3 py-1.5 text-end">{{ $v ? Money::digits(number_format($v)) : '–' }}</td>
                                        @endforeach
                                        <td class="px-3 py-1.5 text-end font-semibold">{{ Money::digits(number_format($row['total'])) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="total-row bg-gray-50 font-semibold">
                                    <td class="px-3 py-1.5">{{ __('Total') }}</td>
                                    @foreach (range(0, 11) as $i)
                                        <td class="px-3 py-1.5 text-end">{{ Money::digits(number_format($matrix[$type]->sum(fn ($r) => $r['months'][$i]))) }}</td>
                                    @endforeach
                                    <td class="px-3 py-1.5 text-end">{{ Money::digits(number_format($matrix[$type]->sum('total'))) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
