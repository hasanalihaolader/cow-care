@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Reports') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('reports._tabs')
            @include('reports._range', ['from' => $from, 'to' => $to])

            <p class="text-sm text-gray-600">{{ __('Period') }}: {{ \App\Support\Money::digits(\Illuminate\Support\Carbon::parse($from)->translatedFormat('d M Y')) }} – {{ \App\Support\Money::digits(\Illuminate\Support\Carbon::parse($to)->translatedFormat('d M Y')) }}</p>

            <div class="grid gap-4 sm:grid-cols-3">
                <x-stat :label="__('Total Income')" :value="Money::format($totals['income'])" tone="green" />
                <x-stat :label="__('Total Expense')" :value="Money::format($totals['expense'])" tone="red" />
                <x-stat :label="$totals['net'] >= 0 ? __('Profit') : __('Loss')" :value="Money::format(abs($totals['net']))" :tone="$totals['net'] >= 0 ? 'green' : 'red'" />
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @foreach ([['Income by category', $income, 'bg-brand-500', $totals['income']], ['Expense by category', $expense, 'bg-red-400', $totals['expense']]] as [$title, $rows, $bar, $sum])
                    <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                        <h3 class="font-semibold text-gray-800 mb-4">{{ __($title) }}</h3>
                        @forelse ($rows as $row)
                            <div class="mb-3">
                                <div class="flex justify-between text-sm">
                                    <span>{{ $row['name'] }} <span class="text-gray-400">({{ Money::digits($row['count']) }})</span></span>
                                    <span>{{ Money::format($row['total']) }} · {{ Money::digits($row['percent']) }}%</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded mt-1"><div class="h-2 {{ $bar }} rounded" style="width: {{ $row['percent'] }}%"></div></div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">{{ __('No entries yet.') }}</p>
                        @endforelse
                        <div class="mt-4 pt-3 border-t flex justify-between font-semibold text-sm"><span>{{ __('Total') }}</span><span>{{ Money::format($sum) }}</span></div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold text-gray-800 mb-4">{{ __('Account Balances') }} <span class="text-xs font-normal text-gray-500">({{ __('as of today') }})</span></h3>
                <table class="min-w-full text-sm">
                    @foreach ($balances as $row)
                        <tr class="border-b border-gray-100"><td class="py-2">{{ __($row['account']->name) }}</td><td class="py-2 text-end">{{ Money::format($row['balance']) }}</td></tr>
                    @endforeach
                    <tr class="font-semibold"><td class="pt-3">{{ __('Total Balance') }}</td><td class="pt-3 text-end">{{ Money::format($balances->sum('balance')) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
